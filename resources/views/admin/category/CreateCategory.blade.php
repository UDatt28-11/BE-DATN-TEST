@extends('layouts.AdminLayout')

@section('content')
    <div class="container mt-4">
        <h2>Thêm Danh Mục</h2>
        <a href="{{ route('category.index') }}" class="btn btn-secondary mb-3">← Quay lại</a>

        <form action="{{ route('category.store') }}" method="POST">
            @csrf

            {{-- Tên danh mục --}}
            <div class="mb-3">
                <label for="name" class="form-label">Tên danh mục</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}">
                @error('name')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Thêm</button>
        </form>
    </div>
@endsection
