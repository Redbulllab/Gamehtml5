<?php

namespace App\Http\Controllers\Web;

use App\Enums\CommentStatus;
use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Rating;
use App\Services\Content\ContentRepository;
use App\Services\Leaderboard\LeaderboardService;
use App\Support\CatalogCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Trang chơi game */
class GameController extends Controller
{
    public function show(Request $request, Game $game, LeaderboardService $boards): View
    {
        // Admin xem được game nháp có phiên bản (để duyệt trước khi xuất bản)
        $canView = $game->isPlayable() && $game->published_at <= now()
            || ($request->user()?->isAdmin() && ($game->current_version_id || $game->embed_url));
        abort_unless($canView, 404);

        $game->load(['categories', 'tags', 'screenshots', 'currentVersion']);

        $user = $request->user();

        // Bình luận đã duyệt + bình luận đang chờ duyệt của chính người xem
        $visible = fn (Builder $q) => $q->where(fn ($w) => $w->where('status', CommentStatus::Approved)
            ->when($user, fn ($w) => $w->orWhere(fn ($own) => $own->where('user_id', $user->id)->where('status', CommentStatus::Pending))));

        return view('pages.games.show', [
            'game' => $game,
            'primaryCategory' => $game->primaryCategory(),
            'related' => $this->related($game),
            'posts' => app(ContentRepository::class)->postsForGame($game->slug, 3),
            // Render sẵn tab "tuần" (SEO + không nhấp nháy); đổi tab qua JSON
            'leaderboard' => $game->leaderboard_enabled ? $boards->top($game, 'week', 10) : collect(),
            'myPosition' => $user && $game->leaderboard_enabled ? $boards->position($game, $user->id, 'week') : null,
            'comments' => $game->comments()->whereNull('parent_id')->tap($visible)
                ->with(['user', 'replies' => fn ($q) => $q->tap($visible)->with('user')->oldest()])
                ->latest()->limit(30)->get(),
            'isFavorite' => $user ? $user->favoriteGames()->whereKey($game->id)->exists() : false,
            'myRating' => $user ? (int) Rating::where('user_id', $user->id)->where('game_id', $game->id)->value('stars') : 0,
        ]);
    }

    /** Ưu tiên hai game liền kề để mọi game đều nhận liên kết, sau đó theo độ phổ biến. */
    private function related(Game $game, int $limit = 12)
    {
        $categoryIds = $game->categories->pluck('id');
        $ids = CatalogCache::remember('related-order', 600, fn () => Game::published()
            ->leftJoin('category_game as cg', fn ($join) => $join->on('games.id', '=', 'cg.game_id')->where('cg.is_primary', true))
            ->orderBy('cg.category_id')->orderBy('games.slug')
            ->pluck('games.id')->unique()->values()->all());

        $index = array_search($game->id, $ids, true);
        $count = count($ids);
        $neighbors = $index === false ? [] : [$ids[($index + $count - 1) % $count], $ids[($index + 1) % $count]];

        $related = Game::published()
            ->whereKeyNot($game->id)
            ->where(fn ($q) => $q->whereIn('games.id', $neighbors)
                ->orWhereHas('categories', fn ($c) => $c->whereIn('categories.id', $categoryIds)))
            ->when($neighbors, fn ($q) => $q->orderByRaw('CASE WHEN games.id IN (?, ?) THEN 0 ELSE 1 END', $neighbors))
            ->orderByDesc('plays_count')->orderBy('id')
            ->limit($limit)
            ->get();

        if ($related->count() < $limit) {
            $related = $related->concat(
                Game::published()
                    ->whereKeyNot($game->id)
                    ->whereNotIn('id', $related->pluck('id'))
                    ->orderByDesc('plays_count')
                    ->limit($limit - $related->count())
                    ->get()
            );
        }

        return $related;
    }
}
