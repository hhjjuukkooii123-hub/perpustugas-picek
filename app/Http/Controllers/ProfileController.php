<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Upload foto profil (jika digunakan terpisah)
     */
    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();

        // Hapus foto lama
        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }

        // Simpan foto baru
        $path = $request->file('photo')->store('avatars', 'public');
        $user->update(['photo' => $path]);

        return response()->json([
            'success'   => true,
            'photo_url' => asset('storage/' . $path),
        ]);
    }

    /**
     * Update profil (nama, email, password, lokasi, foto)
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'     => 'required|string|min:3|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
            'location' => 'nullable|string|max:255',
            'photo'    => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Siapkan data yang akan diupdate
        $data = [
            'name'     => $request->name,
            'email'    => $request->email,
            'location' => $request->location,
        ];

        // Jika password diisi, hash dan masukkan ke data
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Jika ada file foto yang diunggah
        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            // Simpan foto baru
            $path = $request->file('photo')->store('avatars', 'public');
            $data['photo'] = $path;
        }

        // Update user
        $user->update($data);

        // Siapkan response
        $response = ['success' => true];
        if (isset($data['photo'])) {
            $response['photo_url'] = asset('storage/' . $data['photo']);
        }

        return response()->json($response);
    }
}