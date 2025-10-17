<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // API Login
    public function login(Request $request)
    {
        // Validate dữ liệu
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);

        // Tìm user theo email
        $user = User::where('email', $request->email)->first();

        // Nếu không đúng email hoặc sai password
        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email hoặc mật khẩu không chính xác!'],
            ]);
        }

        // Tạo token đăng nhập (Sanctum)
        $token = $user->createToken('login_token')->plainTextToken;

        // Trả về JSON cho FE
        return response()->json([
            'message' => 'Đăng nhập thành công',
            'token' => $token,
            'user' => $user
        ], 200);
    }
    public function logout(Request $request)
{
    // Xóa token hiện tại của user đang đăng nhập
    $request->user()->currentAccessToken()->delete();
    // Nếu bạn muốn xóa tất cả các thiết bị
    //$request->user()->tokens()->delete();
    return response()->json([
        'status' => true,
        'message' => 'Đăng xuất thành công'
    ], 200);
}

}