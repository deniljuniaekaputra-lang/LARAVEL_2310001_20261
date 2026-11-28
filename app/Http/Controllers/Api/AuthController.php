<?php 


namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'no_hp' => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar, silakan gunakan email lain.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'password.min' => 'Kata sandi minimal terdiri dari 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
            'password' => Hash::make($validated['password']),
        ]);

        $token = base64_encode($user->email . '|' . time() . '|' . uniqid());

        // Add photo_url to response
        $userData = $user->toArray();
        $userData['photo_url'] = $user->photo ? url('storage/' . $user->photo) : null;

        return response()->json([
            'success' => true,
            'message' => 'Registrasi akun berhasil.',
            'token' => $token,
            'user' => $userData,
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau kata sandi yang Anda masukkan salah.',
            ], 401);
        }

        $token = base64_encode($user->email . '|' . time() . '|' . uniqid());

        // Add photo_url to response
        $userData = $user->toArray();
        $userData['photo_url'] = $user->photo ? url('storage/' . $user->photo) : null;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'token' => $token,
            'user' => $userData,
        ], 200);
    }

    public function profile(Request $request)
    {
        $user = $request->user();
        
        // Add photo_url to response
        $userData = $user->toArray();
        $userData['photo_url'] = $user->photo ? url('storage/' . $user->photo) : null;

        return response()->json([
            'success' => true,
            'data' => $userData,
        ], 200);
    }

    public function logout(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
        ], 200);
    }
}
