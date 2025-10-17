<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SongResource;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SongController extends Controller
{

    public function index()
    {
        $titlePage = 'Quản lý Nhạc';

        // Lấy tất cả bài hát với relationship category
        $songs = Song::with('category')
            ->orderBy('id', 'desc')
            ->paginate(2);

        return SongResource::collection($songs);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // dd("Đã vào được thêm song");
        $titlePage = 'Quản lý Nhạc';
        // Lấy toàn bộ danh sách category
        $categories = DB::table('categories')->get();
        return view('admin.song.CreateSong', compact( 'titlePage','categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    // 1. Validate dữ liệu
    $validated = $request->validate([
        'title'       => 'required|string|max:255',
        'artist'      => 'required|string|max:255',
        'album'       => 'nullable|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'is_active'   => 'required|boolean',
        'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // tối đa 2MB
    ]);

    // 2. Xử lý upload ảnh (nếu có)
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $imageName = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/songs'), $imageName);

        // Lưu đường dẫn đầy đủ
        $validated['image'] = 'uploads/songs/' . $imageName;
    }

    // 3. Lưu vào DB
    $song = Song::create($validated);

    // 4. Trả về JSON response
    return response()->json([
        'data' => new SongResource($song)
    ], 201);
}

    /**
     * Display the specified resource.
     */
   public function show($id)
{
    $song = Song::with('category')->findOrFail($id);

    return response()->json([
        "data" => new SongResource($song)
    ], 200);
}


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
    $song = Song::findOrFail($id); // Lấy bài hát theo id
    $categories = DB::table('categories')->get(); // Lấy tất cả danh mục

    return view('admin.song.EditSong', compact('song', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
{
    $validated = $request->validate([
        'title'       => 'required|string|max:255',
        'artist'      => 'required|string|max:255',
        'album'       => 'nullable|string|max:255',
        'category_id' => 'required|exists:categories,id',
        // cho phép không gửi is_active khi update
        'is_active'   => 'sometimes|boolean',
        'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $song = Song::findOrFail($id);

    // nếu không gửi is_active thì giữ giá trị cũ
    if (! $request->has('is_active')) {
        $validated['is_active'] = $song->is_active;
    } else {
        $validated['is_active'] = (bool) $request->input('is_active');
    }

    if ($request->hasFile('image')) {
        if ($song->image && file_exists(public_path($song->image))) {
            unlink(public_path($song->image));
        }
        $file = $request->file('image');
        $imageName = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/songs'), $imageName);
        $validated['image'] = 'uploads/songs/' . $imageName;
    }

    $song->update($validated);

    return response()->json([
        'data' => new SongResource($song)
    ], 200);
}




    /**
     * Remove the specified resource from storage.
     */
   public function destroy($id)
{
    $song = Song::find($id);
    if (!$song) {
        return response()->json([
            "message" => "Không tìm thấy bài hát!"
        ], 404);
    }

    if ($song->image && file_exists(public_path($song->image))) {
        unlink(public_path($song->image));
    }

    $song->delete();

    return response()->json([
        "message" => "Xóa bài hát thành công!"
    ], 200);
}

}
