<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\GameVersion;
use App\Models\User;
use App\Support\SiteSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Once;
use Tests\TestCase;

/** Tài nguyên PWA và giao diện công khai. */
class PwaTest extends TestCase
{
    use RefreshDatabase;

    private function configureFavicon(): void
    {
        Storage::fake('public');
        $path = UploadedFile::fake()->image('custom.png', 48, 54)->store('branding', 'public');
        DB::table('site_settings')->where('id', 1)->update(['settings' => json_encode(['favicon' => $path])]);
    }

    public function test_manifest_is_valid_and_localized(): void
    {
        $this->configureFavicon();
        $en = $this->get('/manifest.webmanifest?lang=en')->assertOk();
        $this->assertStringStartsWith('application/manifest+json', $en->headers->get('Content-Type'));
        $m = $en->json();

        $this->assertSame(config('app.name'), $m['name']);
        $this->assertSame('standalone', $m['display']);
        $this->assertSame('/', $m['scope']);
        $this->assertSame('/?source=pwa', $m['start_url']);
        // Đủ biểu tượng 192 + 512, có loại maskable (Android), file tồn tại thật
        $sizes = collect($m['icons'])->map(fn ($i) => $i['sizes'].'/'.$i['purpose'])->all();
        $this->assertEqualsCanonicalizing(['192x192/any', '512x512/any', '192x192/maskable', '512x512/maskable'], $sizes);
        foreach ($m['icons'] as $icon) {
            $png = $this->get($icon['src'])->assertOk()->assertHeader('Content-Type', 'image/png');
            [$width, $height] = getimagesizefromstring($png->getContent());
            $this->assertSame($icon['sizes'], "{$width}x{$height}");
        }

        $vi = $this->get('/manifest.webmanifest?lang=vi')->json();
        $this->assertSame('vi', $vi['lang']);
        $this->assertSame('/vi?source=pwa', $vi['start_url']);
        // Ngôn ngữ lạ => mặc định (tiếng Anh)
        $this->assertSame('en', $this->get('/manifest.webmanifest?lang=xx')->json('lang'));
    }

    public function test_pages_link_manifest_and_icons(): void
    {
        $this->configureFavicon();
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('rel="manifest" href="'.e(route('manifest', ['lang' => 'en', 'v' => SiteSettings::iconVersion()])).'"', $html);
        $this->assertStringContainsString('rel="apple-touch-icon"', $html);
        $this->assertStringContainsString('apple-mobile-web-app-capable', $html);

        $this->assertFileExists(public_path('sw.js'));
        $this->assertFileExists(public_path('offline.html'));
        $this->get('/icons/apple-touch-icon.png')->assertOk()->assertHeader('Content-Type', 'image/png');
    }

    public function test_configured_favicon_drives_both_languages_and_install_icons(): void
    {
        $this->configureFavicon();
        $icon = SiteSettings::iconPath('favicon.ico');
        foreach (['/', '/vi'] as $page) {
            $this->get($page)->assertOk()->assertSee(asset($icon), false)
                ->assertSee(asset(SiteSettings::iconPath('icons/apple-touch-icon.png')), false);
        }

        $ico = $this->get($icon)->assertOk()->assertHeader('Content-Type', 'image/x-icon')->getContent();
        $this->assertSame(pack('vvv', 0, 1, 4), substr($ico, 0, 6));
        $this->assertSame($ico, $this->get('/favicon.ico')->assertOk()->getContent());
        $url = $this->get('/manifest.webmanifest?lang=vi')->assertOk()->json('icons.0.src');
        $this->assertSame(SiteSettings::iconPath('icons/icon-192.png'), $url);
        $png = $this->get($url)->assertOk()->getContent();
        $this->assertSame([192, 192], array_slice(getimagesizefromstring($png), 0, 2));
        $this->assertSame(0, imagecolorat(imagecreatefromstring($png), 96, 96) & 0xffffff);
    }

    public function test_admin_changes_refresh_the_static_litespeed_icon(): void
    {
        $disk = Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());
        $this->post(route('admin.settings.update'), [
            'favicon' => UploadedFile::fake()->image('icon.png', 128, 128),
        ])->assertSessionHasNoErrors();

        Once::flush();
        $firstUrl = SiteSettings::iconPath('icons/favicon-32.png');
        $this->get($firstUrl)->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->post(route('admin.settings.update'), [
            'favicon' => UploadedFile::fake()->image('replacement.png', 96, 96),
        ])->assertSessionHasNoErrors();
        Once::flush();
        $this->assertNotSame($firstUrl, SiteSettings::iconPath('icons/favicon-32.png'));
        $uploaded = $disk->get('site-favicon.ico');
        $this->assertSame(pack('vvv', 0, 1, 4), substr($uploaded, 0, 6));
        $this->post(route('admin.settings.update'), ['remove_favicon' => 1])->assertSessionHasNoErrors();
        Once::flush();
        $disk->assertMissing('site-favicon.ico');
        $this->get('/favicon.ico')->assertNoContent();
        $this->get($firstUrl)->assertNoContent();
        $this->get('/manifest.webmanifest')->assertJsonCount(0, 'icons');
        $this->get('/')->assertDontSee('rel="icon"', false)->assertDontSee('icons/icon-512.png');
    }

    public function test_public_pages_omit_the_install_dialog_and_footer_trigger(): void
    {
        $game = Game::factory()->published()->create();
        $v = GameVersion::create(['game_id' => $game->id, 'version_number' => 1, 'disk' => 'games', 'path' => 'x', 'status' => 'ready']);
        $game->forceFill(['current_version_id' => $v->id])->save();

        foreach (['/', route('login'), $game->fresh()->url()] as $url) {
            $this->get($url)->assertOk()->assertDontSee('installApp(', false)->assertDontSee('wg:install', false);
        }
    }
}
