@extends('layouts.admin')

@section('title', 'Danh mục & tag')

@section('content')
    <h1 class="text-3xl font-bold tracking-tight">Danh mục & tag</h1>
    <p class="mt-1 text-sm text-slate-400">Tên và mô tả hiện trên website theo ngôn ngữ người xem. Bấm vào một dòng để sửa.</p>

    <section class="mt-6" aria-labelledby="categories-title">
        <h2 id="categories-title" class="text-lg font-semibold">Danh mục <span class="text-slate-500 tabular-nums">{{ $categories->count() }}</span></h2>
        <div class="mt-3 space-y-2">
            @foreach ($categories->push(null) as $category)
                @include('admin.catalog.category')
            @endforeach
        </div>
    </section>

    <section class="mt-10" aria-labelledby="tags-title">
        <h2 id="tags-title" class="text-lg font-semibold">Tag <span class="text-slate-500 tabular-nums">{{ $tags->count() }}</span></h2>
        <p class="mt-1 text-sm text-slate-400">Chỉ xóa được tag không còn game nào (gỡ tag trong form sửa game).</p>

        @include('admin.catalog.labels', ['items' => $tags, 'resource' => 'tags', 'label' => 'tag', 'unit' => 'game'])
    </section>
@endsection
