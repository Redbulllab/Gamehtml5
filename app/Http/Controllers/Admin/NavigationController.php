<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\LogsAdminActions;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\SiteNavigation;
use App\Support\SiteSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NavigationController extends Controller
{
    use LogsAdminActions;

    public function index(Request $request): View
    {
        $section = $request->query('section', 'main');
        abort_unless(isset(SiteNavigation::SECTIONS[$section]), 404);

        return view('admin.navigation', [
            'section' => $section,
            'items' => SiteNavigation::items($section, SiteSettings::current()),
            'categories' => Category::orderBy('sort_order')->withCount(['games' => fn ($q) => $q->published()])->get(),
        ]);
    }

    public function save(Request $request): RedirectResponse
    {
        return $this->change($request);
    }

    public function destroy(Request $request, string $item): RedirectResponse
    {
        return $this->change($request, $item);
    }

    private function change(Request $request, ?string $remove = null): RedirectResponse
    {
        $request->validate([
            'section' => ['required', Rule::in(array_keys(SiteNavigation::SECTIONS))],
            'item' => ['nullable', 'string', 'max:64'],
        ]);
        $section = $request->input('section');
        $id = $remove ?? $request->input('item');
        DB::transaction(function () use ($request, $remove, $id, $section) {
            $row = DB::table('site_settings')->where('id', 1);
            $settings = json_decode($row->lockForUpdate()->value('settings'), true, 512, JSON_THROW_ON_ERROR);
            $item = SiteNavigation::items($section, $settings)->get($id);
            abort_if($id !== null && ! $item, 404);
            if ($remove !== null) {
                abort_if(isset($item['route']), 403);
                unset($settings['navigation'][$section][$id]);
            } else {
                $path = ['required', 'string', 'max:500', 'regex:~\A/(?!/)[\pL\pN._%/?&=+#,-]*\z~u'];
                $rules = [
                    'label_vi' => ['required', 'string', 'max:80'],
                    'label_en' => ['required', 'string', 'max:80'],
                    'sort_order' => ['required', 'integer', 'between:0,999'],
                    'icon' => ['nullable', 'string', 'max:20'],
                    'visible' => ['required', 'boolean'],
                ];
                if (! isset($item['route'])) {
                    $rules += ['path_vi' => $path, 'path_en' => $path];
                }
                $data = $request->validate($rules, ['regex' => 'Hãy nhập đường dẫn nội bộ bắt đầu bằng một dấu /.']);
                $data['visible'] = $request->boolean('visible');
                $data['icon'] = $data['icon'] ?? '';
                $id ??= 'link-'.Str::uuid();
                $settings['navigation'][$section][$id] = $data;
            }
            $row->update(['settings' => json_encode($settings, JSON_THROW_ON_ERROR)]);
            $this->logAction($request, $remove ? 'navigation.delete' : 'navigation.save', null, ['section' => $section, 'item' => $id]);
        });

        return redirect()->route('admin.navigation.index', ['section' => $section])
            ->with('success', $remove ? 'Đã xóa liên kết.' : 'Đã lưu danh mục website.');
    }
}
