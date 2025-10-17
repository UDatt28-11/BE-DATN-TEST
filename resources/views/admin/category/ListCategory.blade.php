@extends('layouts.AdminLayout')

@section('content')
    <div class="container mt-4">
        <h1 class="mb-4 text-primary">Danh sách danh mục</h1>
        <a href="{{ route('category.create') }}" class="btn btn-success mb-3">+ Thêm</a>

        {{-- Thông báo --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">STT</th>
                        <th scope="col">Tên Danh Mục</th>
                        <th scope="col" class="text-center">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $index => $category)
                        <tr>
                            <th scope="row">{{ $index + 1 }}</th>
                            <td>{{ $category->name }}</td>
                            <td class="text-center">
                                <a href="#" class="btn btn-primary btn-sm me-2">Chi Tiết</a>
                                <a href="{{ route('category.edit', $category->id) }}"
                                    class="btn btn-info btn-sm me-2">Sửa</a>

                                {{-- Form Xóa --}}
                                <form action="{{ route('category.destroy', $category->id) }}" method="POST"
                                    style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Bạn có chắc chắn xóa danh mục này không?')">
                                        Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-3">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
@endsection
