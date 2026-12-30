<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->json('name');
            $table->timestamps();
        });

        foreach ([
            'guides' => ['Hướng dẫn chơi game', 'Game guides'],
            'tips' => ['Mẹo và thủ thuật', 'Tips and tricks'],
            'top-games' => ['Top game hay', 'Top games'],
            'news' => ['Tin tức game', 'Gaming news'],
            'reviews' => ['Đánh giá game', 'Game reviews'],
        ] as $slug => [$vi, $en]) {
            DB::table('blog_categories')->insert(['slug' => $slug, 'name' => json_encode(compact('vi', 'en'))]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_categories');
    }
};
