<?php

use App\Enums\GameStatus;
use App\Models\Game;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

/*
| Lịch chạy định kỳ – cần cron: * * * * * php /path/artisan schedule:run (Giai đoạn 7)
*/

// Chỉ chuyển trạng thái khi có nguồn chơi. Lưu qua model để làm mới danh mục và sitemap.
Artisan::command('games:publish-due', function () {
    DB::transaction(function () {
        Game::where('status', GameStatus::Scheduled)->where('published_at', '<=', now())
            ->where(fn ($q) => $q->whereNotNull('current_version_id')->orWhereNotNull('embed_url'))
            ->lockForUpdate()->eachById(function (Game $game) {
                $game->status = GameStatus::Published;
                $game->save();
            });
    });
})->purpose('Xuất bản game đến lịch')->everyMinute();

// Trao huy hiệu Nhà vô địch tuần: 00:05 sáng thứ Hai giờ Việt Nam
Schedule::command('leaderboard:award-weekly')
    ->weeklyOn(1, '00:05')
    ->timezone(config('worldgame.leaderboard.timezone'))
    ->withoutOverlapping();

// Tổng hợp thống kê ngày hôm qua (và cập nhật retention D1/D7)
Schedule::command('stats:aggregate')
    ->dailyAt('00:20')
    ->timezone(config('worldgame.leaderboard.timezone'))
    ->withoutOverlapping();

// Dọn token đặt lại mật khẩu hết hạn
Schedule::command('auth:clear-resets')->daily();
