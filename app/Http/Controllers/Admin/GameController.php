<?php

namespace App\Http\Controllers\Admin;

use App\Enums\GameStatus;
use App\Enums\VersionStatus;
use App\Http\Controllers\Admin\Concerns\LogsAdminActions;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GameRequest;
use App\Models\Category;
use App\Models\Game;
use App\Models\GameScreenshot;
use App\Models\Tag;
use App\Services\Games\GameVersionManager;
use App\Services\Games\InvalidGamePackageException;
use App\Services\Media\ImageProcessor;
use App\Services\Media\PreviewVideoStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GameController extends Controller
{
    use LogsAdminActions;

    private const SCORE_MIN_SECONDS = 5;

    public function __construct(
        private readonly ImageProcessor $images,
        private readonly GameVersionManager $versions,
        private readonly PreviewVideoStore $previews,
    ) {}

    public function index(Request $request): View
    {
        $games = Game::withCount('versions')
            ->with('currentVersion')
            ->when($request->query('q'), fn ($q, $term) => $q->where(fn ($w) => $w->where('slug', 'like', "%{$term}%")->orWhere('search_text', 'like', "%{$term}%")))
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->orderByDesc('updated_at')
            ->paginate(30)
            ->withQueryString();

        return view('admin.games.index', compact('games'));
    }

    public function create(Request $request): View
    {
        $game = new Game([
            'status' => GameStatus::Draft, 'orientation' => 'landscape', 'aspect_width' => 16, 'aspect_height' => 9,
            'is_mobile_friendly' => true, 'leaderboard_enabled' => false, 'score_sort' => 'desc', 'score_format' => 'number',
            'score_min_seconds' => self::SCORE_MIN_SECONDS,
        ]);

        // Tạo từ ZIP: điền sẵn form để quản trị viên xem lại.
        $import = null;
        $token = (string) $request->query('import');
        if ($token !== '' && ($data = $request->session()->get("game_import.{$token}"))) {
            $import = $this->prefillFromManifest($game, $data, $token);
        }

        return view('admin.games.form', $this->formData($game, $import));
    }

    public function store(GameRequest $request): RedirectResponse
    {
        $token = (string) $request->input('import_token');
        $import = $token !== '' ? $request->session()->get("game_import.{$token}") : null;

        if ($token !== '' && (! $import || ! Storage::disk(GameImportController::DISK)->exists($import['zip']))) {
            return redirect()->route('admin.games.import')->with('error', 'Phiên nhập đã hết hạn. Vui lòng chọn lại tệp ZIP.');
        }
        if (! $import && ! $request->filled('embed_url') && $request->input('status') !== 'draft') {
            return back()->withInput()->with('error', 'Hãy thêm nguồn iframe, nhập từ ZIP hoặc lưu nháp để tải phiên bản sau.');
        }

        $game = DB::transaction(function () use ($request, $import) {
            $game = new Game($request->gameAttributes() + ['score_min_seconds' => self::SCORE_MIN_SECONDS]);
            $request->applyPublication($game);
            $game->save();
            $this->syncRelations($game, $request);
            if ($import) {
                $this->importExtras($game, $request, $import['manifest']);
            }

            return $game;
        });
        $this->storeMedia($game, $request);
        $this->logAction($request, 'game.create', $game, $import ? ['from_zip' => $import['file_name']] : []);

        if ($game->embed_url) {
            return redirect()->route('admin.games.edit', $game->id)
                ->with('success', $this->publicationMessage($game));
        }

        if (! $import) {
            return redirect()->route('admin.games.versions.index', $game->id)
                ->with('success', 'Đã tạo game. Hãy tải lên phiên bản đầu tiên (ZIP).');
        }

        // Ảnh trong ZIP (khi admin không tự chọn ảnh khác) + ZIP làm phiên bản đầu tiên
        $this->storeImportMedia($game, $request, $import);
        $disk = Storage::disk(GameImportController::DISK);
        try {
            $version = $this->versions->createFromZip(
                $game,
                $disk->path($import['zip']),
                $request->user(),
                $import['manifest']['version'],
                $import['manifest']['changelog'],
                activateWhenReady: true,
            );
            if ($version->refresh()->status === VersionStatus::Failed) {
                return redirect()->route('admin.games.versions.index', $game->id)
                    ->with('error', 'Xử lý ZIP thất bại. Game đã được lưu nháp.');
            }
            $message = "Đã nhận phiên bản #{$version->version_number}. ".$this->publicationMessage($game->refresh());
        } catch (InvalidGamePackageException $e) {
            $game->setPublication(GameStatus::Draft);
            $game->save();
            return redirect()->route('admin.games.versions.index', $game->id)
                ->with('error', 'Đã lưu nháp nhưng không tạo được phiên bản: '.$e->getMessage());
        } finally {
            $disk->deleteDirectory($import['dir']);
            $request->session()->forget("game_import.{$token}");
        }

        return redirect()->route('admin.games.versions.index', $game->id)->with('success', $message);
    }

    public function edit(Game $game): View
    {
        return view('admin.games.form', $this->formData($game->load(['categories', 'tags', 'screenshots'])));
    }

    public function update(GameRequest $request, Game $game): RedirectResponse
    {
        $game = DB::transaction(function () use ($game, $request) {
            $game = Game::lockForUpdate()->findOrFail($game->id);
            $game->fill($request->gameAttributes());
            $status = GameStatus::from($request->validated('status'));
            if (in_array($status, [GameStatus::Published, GameStatus::Scheduled], true)
                && ! $game->current_version_id && ! $game->embed_url
                && ! $game->versions()->where('status', VersionStatus::Processing)->exists()) {
                return null;
            }

            $request->applyPublication($game);
            $game->save();
            $this->syncRelations($game, $request);

            return $game;
        });
        if (! $game) {
            return back()->withInput()->with('error', 'Cần nhập nguồn iframe hoặc kích hoạt một phiên bản ZIP trước khi xuất bản.');
        }
        $this->storeMedia($game, $request);
        $this->logAction($request, 'game.update', $game);

        return back()->with('success', $this->publicationMessage($game));
    }

    public function destroy(Request $request, Game $game): RedirectResponse
    {
        $game->delete(); // soft delete: giữ điểm, phiên chơi, file phiên bản
        $this->logAction($request, 'game.delete', $game);

        return redirect()->route('admin.games.index')->with('success', 'Đã xóa game (có thể khôi phục trong CSDL).');
    }

    public function updateStatus(Request $request, Game $game): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:draft,published,hidden']]);
        $status = GameStatus::from($data['status']);

        if ($status === GameStatus::Published && ! $game->current_version_id && ! $game->embed_url) {
            return back()->with('error', 'Cần nhập nguồn iframe hoặc kích hoạt một phiên bản ZIP trước khi xuất bản.');
        }

        $game->setPublication($status);
        $game->save();
        $this->logAction($request, 'game.status', $game, ['status' => $status->value]);

        return back()->with('success', 'Đã cập nhật trạng thái.');
    }

    public function destroyScreenshot(Request $request, GameScreenshot $screenshot): RedirectResponse
    {
        $this->images->delete($screenshot->path);
        $screenshot->delete();

        return back()->with('success', 'Đã xóa ảnh.');
    }

    // ------------------------------------------------------------------

    private function publicationMessage(Game $game): string
    {
        return match ($game->status) {
            GameStatus::Scheduled => $game->published_at->isFuture()
                ? 'Đã lên lịch xuất bản lúc '.$game->published_at->timezone(Game::PUBLICATION_TIMEZONE)->format('H:i d/m/Y').' (giờ Việt Nam).'
                : 'Game sẽ tự xuất bản khi ZIP được kích hoạt thành công.',
            GameStatus::Published => 'Đã lưu và xuất bản game.',
            GameStatus::Draft => 'Đã lưu nháp. Game chưa hiển thị công khai.',
            GameStatus::Hidden => 'Đã ẩn game.',
        };
    }

    private function formData(Game $game, ?array $import = null): array
    {
        return [
            'game' => $game,
            'import' => $import,
            'categories' => Category::orderBy('sort_order')->get(),
            'tags' => Tag::orderBy('slug')->get(),
            'selectedCategories' => old('categories', $game->exists ? $game->categories->pluck('id')->all() : ($import['category_ids'] ?? [])),
            'primaryCategory' => (int) old('primary_category', $game->exists ? $game->primaryCategory()?->id : ($import['primary_category_id'] ?? 0)),
            'selectedTags' => old('tags', $game->exists ? $game->tags->pluck('id')->all() : ($import['tag_ids'] ?? [])),
        ];
    }

    /** Điền thông tin từ ZIP và trả về dữ liệu phụ cho form. */
    private function prefillFromManifest(Game $game, array $data, string $token): array
    {
        $m = $data['manifest'];
        $warnings = $data['warnings'];
        $tr = fn (array $v) => array_filter($v, fn ($x) => filled($x));

        $game->fill([
            'slug' => $m['slug'],
            'name' => $tr($m['name']),
            'description' => $tr($m['description']) ?: null,
            'instructions' => $tr($m['instructions']) ?: null,
            'meta_title' => $tr($m['meta_title']) ?: null,
            'meta_description' => $tr($m['meta_description']) ?: null,
            'orientation' => $m['orientation'],
            'aspect_width' => $m['aspect_width'],
            'aspect_height' => $m['aspect_height'],
            'is_mobile_friendly' => $m['mobile'],
            'video_url' => $m['video_url'],
            'leaderboard_enabled' => $m['leaderboard']['enabled'],
            'score_sort' => $m['leaderboard']['sort'],
            'score_format' => $m['leaderboard']['format'],
            'score_max' => $m['leaderboard']['max'],
            'score_max_per_second' => $m['leaderboard']['max_per_second'],
            'score_min_seconds' => $m['leaderboard']['min_seconds'],
        ]);

        $categories = Category::whereIn('slug', $m['categories'])->pluck('id', 'slug');
        if ($missing = array_diff($m['categories'], $categories->keys()->all())) {
            $known = Category::orderBy('sort_order')->pluck('slug')->implode(', ');
            foreach ($missing as $slug) {
                $warnings[] = "Danh mục \"{$slug}\" không tồn tại – có: {$known}.";
            }
        }
        if ($categories->isEmpty()) {
            $warnings[] = 'Chưa chọn được danh mục nào – hãy chọn ở tab "Phân loại & hiển thị".';
        }

        $tagSlugs = array_column($m['tags'], 'slug');
        $existingTags = Tag::whereIn('slug', $tagSlugs)->pluck('id', 'slug');

        return [
            'token' => $token,
            'file_name' => $data['file_name'],
            'version' => $m['version'],
            'warnings' => $warnings,
            'category_ids' => $categories->values()->all(),
            'primary_category_id' => $categories->get((string) $m['primary_category']) ?? $categories->first(),
            'tag_ids' => $existingTags->values()->all(),
            'new_tags' => array_values(array_filter($m['tags'], fn ($t) => ! $existingTags->has($t['slug']))),
            'thumbnail_url' => $data['thumbnail'] ? route('admin.games.import.image', [$token, basename($data['thumbnail'])]) : null,
            'screenshot_urls' => array_map(fn ($p) => route('admin.games.import.image', [$token, basename($p)]), $data['screenshots']),
            'preview_video_url' => ($data['preview_video'] ?? null) ? route('admin.games.import.image', [$token, basename($data['preview_video'])]) : null,
        ];
    }

    /** Tag mới từ wg-game.json (admin tick chọn trên form) */
    private function importExtras(Game $game, GameRequest $request, array $manifest): void
    {
        $wanted = (array) $request->input('import_new_tags', []);
        $newTagIds = [];
        foreach ($manifest['tags'] as $t) {
            if (in_array($t['slug'], $wanted, true)) {
                $tag = Tag::firstOrCreate(['slug' => $t['slug']], ['name' => array_filter(['vi' => $t['vi'], 'en' => $t['en']])]);
                $newTagIds[] = $tag->id;
            }
        }
        if ($newTagIds) {
            $game->tags()->syncWithoutDetaching($newTagIds);
        }

        $game->touch();
    }

    /** Ảnh bìa + ảnh chụp lấy từ ZIP (chỉ khi admin không tự tải ảnh khác) */
    private function storeImportMedia(Game $game, GameRequest $request, array $import): void
    {
        $disk = Storage::disk(GameImportController::DISK);
        $asUpload = fn (string $rel) => new UploadedFile($disk->path($rel), basename($rel), null, null, true);

        if (! $request->hasFile('thumbnail') && $import['thumbnail'] && $request->boolean('import_thumbnail', true)) {
            $game->forceFill(['thumbnail_path' => $this->images->cover($asUpload($import['thumbnail']), "games/{$game->id}", 640, 640)])->save();
        }
        if (! $request->hasFile('preview_video') && ($import['preview_video'] ?? null) && $request->boolean('import_preview_video', true)) {
            $this->previews->store($game, $disk->path($import['preview_video']));
        }
        if ($request->boolean('import_screenshots', true)) {
            $order = (int) $game->screenshots()->max('sort_order');
            foreach ($import['screenshots'] as $rel) {
                $game->screenshots()->create([
                    'path' => $this->images->fit($asUpload($rel), "games/{$game->id}/screens", 1280, 1280),
                    'sort_order' => ++$order,
                ]);
            }
        }
    }

    private function syncRelations(Game $game, GameRequest $request): void
    {
        $primary = (int) $request->input('primary_category');
        $game->categories()->sync(
            collect($request->input('categories'))->mapWithKeys(fn ($id) => [(int) $id => ['is_primary' => (int) $id === $primary]])
        );
        $game->tags()->sync($request->input('tags', []));
        $game->touch(); // cập nhật search_text & làm mới cache danh mục
    }

    private function storeMedia(Game $game, GameRequest $request): void
    {
        if ($request->hasFile('thumbnail')) {
            $old = $game->thumbnail_path;
            $game->forceFill(['thumbnail_path' => $this->images->cover($request->file('thumbnail'), "games/{$game->id}", 640, 640)])->save();
            $this->images->delete($old);
        }

        if ($request->hasFile('preview_video')) {
            $this->previews->store($game, $request->file('preview_video')->getRealPath());
        } elseif ($request->boolean('remove_preview_video')) {
            $this->previews->remove($game);
        }

        $order = (int) $game->screenshots()->max('sort_order');
        foreach ($request->file('screenshots', []) as $file) {
            $game->screenshots()->create([
                'path' => $this->images->fit($file, "games/{$game->id}/screens", 1280, 1280),
                'sort_order' => ++$order,
            ]);
        }
    }
}
