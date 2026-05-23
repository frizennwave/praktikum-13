<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $profiles = Profile::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('profiles.index', compact('profiles'));
    }

    public function create()
    {
        $users = User::doesntHave('profile')->orderBy('username')->get();

        return view('profiles.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'   => 'required|exists:users,id|unique:profiles,user_id',
            'phone'     => 'nullable|string|max:20',
            'address'   => 'nullable|string',
            'birthdate' => 'nullable|date|before:today',
        ]);

        Profile::create($validated);

        return redirect()->route('profiles.index')
            ->with('success', 'Profile berhasil dibuat.');
    }

    public function show(Profile $profile)
    {
        $profile->load([
            'user',
            'user.orders',
            'user.orders.orderItems.product',
        ]);

        $stats = [
            'total_orders'   => $profile->user->orders->count(),
            'total_spent'    => $profile->user->orders->sum('total_price'),
            'orders_done'    => $profile->user->orders->where('status', 'done')->count(),
            'orders_pending' => $profile->user->orders->where('status', 'pending')->count(),
        ];

        $recentOrders = $profile->user->orders
            ->sortByDesc('created_at')
            ->take(5)
            ->values();

        return view('profiles.show', compact('profile', 'stats', 'recentOrders'));
    }

    public function edit(Profile $profile)
    {
        $profile->load('user');

        return view('profiles.edit', compact('profile'));
    }

    public function update(Request $request, Profile $profile)
    {
        $validated = $request->validate([
            'phone'     => 'nullable|string|max:20',
            'address'   => 'nullable|string',
            'birthdate' => 'nullable|date|before:today',
        ]);

        $profile->update($validated);

        return redirect()->route('profiles.show', $profile)
            ->with('success', 'Profile berhasil diperbarui.');
    }

    public function destroy(Profile $profile)
    {
        $profile->delete();

        return redirect()->route('profiles.index')
            ->with('success', 'Profile berhasil dihapus.');
    }
}
