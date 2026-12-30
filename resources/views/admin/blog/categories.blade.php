@extends('layouts.admin')

@section('title', 'Danh mục blog')

@section('content')
    <a class="text-sm text-slate-400 hover:text-white" href="{{ route('admin.blog.index') }}">← Bài viết blog</a>
    <h1 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">Danh mục blog</h1>
    <p class="mt-2 mb-6 text-sm leading-relaxed text-slate-400">Mỗi danh mục có tên tiếng Việt và tiếng Anh. Danh mục có bài đã xuất bản sẽ hiện trên trang Blog.</p>
    @include('admin.catalog.labels', ['items' => $categories, 'resource' => 'blog-categories', 'label' => 'danh mục', 'unit' => 'bản'])
    <p class="mt-4 text-xs leading-relaxed text-slate-400">Số bản tính riêng từng ngôn ngữ, kể cả bản nháp, bài hẹn giờ và bài trong thùng rác. Bạn có thể đổi tên bất cứ lúc nào. Chỉ đổi slug hoặc xóa khi danh mục trống.</p>
@endsection
