@extends('layouts.AdminLayout')

@section('content')
    <div class="container mt-4">
        <h2>Sửa Bài Hát</h2>
        <a href="{{ route('song.index') }}" class="btn btn-secondary mb-3">← Quay lại</a>

        <form action="{{ route('song.update', $song->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Tiêu đề --}}
            <div class="mb-3">
                <label for="title" class="form-label">Tiêu đề bài hát</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title', $song->title) }}">
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Ca sĩ --}}
            <div class="mb-3">
                <label for="artist" class="form-label">Ca sĩ</label>
                <input type="text" name="artist" class="form-control @error('artist') is-invalid @enderror"
                    value="{{ old('artist', $song->artist) }}">
                @error('artist')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Album --}}
            <div class="mb-3">
                <label for="album" class="form-label">Album</label>
                <input type="text" name="album" class="form-control @error('album') is-invalid @enderror"
                    value="{{ old('album', $song->album) }}">
                @error('album')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Thể loại --}}
            <div class="mb-3">
                <label for="category_id" class="form-label">Thể loại</label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                    <option value="" disabled>-- Chọn thể loại --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $song->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Trạng thái --}}
            <div class="mb-3">
                <label for="is_active" class="form-label">Trạng thái</label>
                <select name="is_active" class="form-select @error('is_active') is-invalid @enderror">
                    <option value="1" {{ old('is_active', $song->is_active) == 1 ? 'selected' : '' }}>Hiển thị
                    </option>
                    <option value="0" {{ old('is_active', $song->is_active) == 0 ? 'selected' : '' }}>Ẩn</option>
                </select>
                @error('is_active')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Ảnh --}}
            <div class="mb-3">
                <label for="image" class="form-label">Ảnh bài hát</label>
                @if ($song->image)
                    <div class="mb-2">
                        <img src="{{ asset($song->image) }}" alt="{{ $song->title }}" width="120">
                    </div>
                @endif
                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                    accept="image/*">
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Cập nhật</button>
        </form>
    </div>
@endsection
