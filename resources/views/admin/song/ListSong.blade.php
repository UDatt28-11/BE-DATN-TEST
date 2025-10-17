@extends('layouts.AdminLayout')

@section('content')
    <div class="container mt-4">
        <h2>
            {{ $titlePage }}
        </h2>
        <h1 class="mb-4 text-primary">Danh sách bài hát</h1>
        <a href="{{ route('song.create') }}" class="btn btn-success mb-3">+ Thêm</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>STT</th>
                        <th>Tiêu Đề</th>
                        <th>Ca Sĩ</th>
                        <th>Album</th>
                        <th>Danh Mục ID</th>
                        <th>Trang Thái</th>
                        <th>Ảnh</th>
                        <th>Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($songs as $index => $song)
                        <tr class="text-center">
                            <th>{{ $index + 1 }}</th>
                            <td>{{ $song->title }}</td>
                            <td>{{ $song->artist }}</td>
                            <td>{{ $song->album }}</td>
                            <td>{{ $song->categories_name }}</td>
                            <td>
                                @if ($song->is_active == 1)
                                    <span class="badge bg-success">Hiển Thị</span>
                                @else
                                    <span class="badge bg-secondary">Ẩn</span>
                                @endif
                            </td>
                            <td>
                                @if ($song->image)
                                    <img src="{{ asset($song->image) }}" alt="{{ $song->title }}" class="song-img"
                                        width="100px">
                                @else
                                    <span class="text-muted">Không Có Ảnh</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('song.show', $song->id) }}" class="btn btn-primary btn-sm me-2">Chi
                                    Tiết</a>
                                <a href="{{ route('song.edit', $song->id) }}" class="btn btn-info btn-sm me-2">Sửa</a>

                                {{-- Form Xóa --}}
                                <form action="{{ route('song.destroy', $song->id) }}" method="POST"
                                    style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Bạn có chắc chắn xóa sản phẩm này không?')">
                                        Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-3">
                {{ $songs->links() }}
            </div>
        </div>
    </div>
@endsection
