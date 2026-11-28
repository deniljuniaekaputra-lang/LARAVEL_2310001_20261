<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Services\ProfilePhotoService;

class ProfileController extends Controller
{
    protected $photoService;

    public function __construct(ProfilePhotoService $photoService)
    {
        $this->photoService = $photoService;
    }

    /**
     * Update profile data (name, email, no_hp)
     */
    public function updateProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $request->user()->id,
            'no_hp' => 'required|string|max:15',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->no_hp = $request->no_hp;
        $user->save();

        // Add photo_url to response
        $userData = $user->toArray();
        $userData['photo_url'] = $user->photo ? url('storage/' . $user->photo) : null;

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui',
            'user' => $userData
        ]);
    }

    /**
     * Update password with current password verification
     */
    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password' => 'required|string|min:8',
            'new_password_confirmation' => 'required|same:new_password',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();

        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password saat ini tidak sesuai'
            ], 422);
        }

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diperbarui'
        ]);
    }

    /**
     * Upload and process profile photo
     */
    public function updatePhoto(Request $request)
    {
        // Debug logging
        \Log::info('Photo upload attempt', [
            'has_file' => $request->hasFile('photo'),
            'all_files' => $request->allFiles(),
            'all_input' => array_keys($request->all()),
            'content_type' => $request->header('Content-Type'),
            'user_id' => $request->user()?->id,
        ]);

        $validator = Validator::make($request->all(), [
            'photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120', // max 5MB
        ]);

        if ($validator->fails()) {
            \Log::warning('Photo validation failed', [
                'errors' => $validator->errors()->toArray(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = $request->user();
            
            // Process and save photo
            $photoPath = $this->photoService->processAndSave(
                $request->file('photo'),
                $user->photo
            );

            // Update user photo path
            $user->photo = $photoPath;
            $user->save();

            // Prepare response with full photo URL
            $userData = $user->toArray();
            $userData['photo_url'] = url('storage/' . $photoPath);

            return response()->json([
                'success' => true,
                'message' => 'Foto profil berhasil diperbarui',
                'user' => $userData
            ]);
        } catch (\Exception $e) {
            // Log detailed error information for debugging
            \Log::error('Profile Photo Upload Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'user_id' => $request->user()->id ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses foto: ' . $e->getMessage()
            ], 500);
        }
    }
}
