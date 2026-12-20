<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $myProducts = Product::with('category')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $avgRating = round($user->reviewsReceived()->avg('rating') ?? 0, 1);
        $totalReviews = $user->reviewsReceived()->count();

        return view('profile.index', compact('user', 'myProducts', 'avgRating', 'totalReviews'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'min:6', 'confirmed'],
        ]);

        $updateData = [
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}