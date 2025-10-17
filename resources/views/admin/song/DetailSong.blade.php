@extends('layouts.AdminLayout')

@section('content')
    <div class="container mt-4">
        <h1 class="mb-4 text-primary">{{ $song->title }}</h1>

        <div class="card">
            <div class="card-body">
                <p><strong>Ca sĩ:</strong> {{ $song->artist }}</p>
                <p><strong>Album:</strong> {{ $song->album ?? 'Không có' }}</p>
                <p><strong>Danh mục:</strong> {{ $song->category->name }}</p>
                <p><strong>Trạng thái:</strong> {{ $song->is_active ? 'Hiển thị' : 'Ẩn' }}</p>

                @if ($song->image)
                    <p><strong>Ảnh:</strong></p>
                    <img src="{{ asset($song->image) }}" alt="Ảnh bài hát" width="300">
                @endif
            </div>
        </div>

        <a href="{{ route('song.index') }}" class="btn btn-secondary mt-3">← Quay lại</a>
    </div>
@endsection
