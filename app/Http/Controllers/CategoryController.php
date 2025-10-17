<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::paginate(2);
        return view('admin.category.ListCategory', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = DB::table('categories')->get();
        return view('admin.category.CreateCategory', compact( 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
  public function store(Request $request)
{
    // 1. Validate dữ liệu
    $validated = $request->validate([
        'name' => 'required|string|max:255|unique:categories,name',
    ], [
        'name.required' => 'Vui lòng nhập tên danh mục.',
        'name.unique'   => 'Tên danh mục này đã tồn tại.',
        'name.max'      => 'Tên danh mục không được quá 255 ký tự.',
    ]);

    // 2. Lưu vào DB bằng Eloquent
    Category::create($validated);

    // 3. Chuyển hướng về danh sách với thông báo
    return redirect()
        ->route('category.index')
        ->with('success', 'Thêm danh mục thành công!');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
 public function edit(string $id)
{
    $category = DB::table('categories')->where('id', $id)->first();
    $songs = DB::table('songs')->get();
    return view('admin.category.EditCategory', compact('category', 'songs'));
}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
     {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        DB::table('categories')->where('id', $id)->update([
            'name' => $request->name,
        ]);

        return redirect()->route('category.index')->with('success', 'Cập nhật danh mục thành công');
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(string $id)
{
    // Kiểm tra xem danh mục có bài hát nào không
    $songCount = DB::table('songs')->where('category_id', $id)->count();

    if ($songCount > 0) {
        return redirect()
            ->route('category.index')
            ->with('error', 'Không thể xóa danh mục vì vẫn còn bài hát thuộc danh mục này.');
    }

    // Nếu không có bài hát thì xóa
    DB::table('categories')->where('id', $id)->delete();

    return redirect()
        ->route('category.index')
        ->with('success', 'Xóa danh mục thành công!');
}

}
