<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->where('is_admin', false);

        if ($search = $request->query('search')) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }

        $users = $query->withCount('bookings')
            ->with(['bookings' => function ($q) {
                $q->latest()->limit(1);
            }])
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load(['bookings' => function ($q) {
            $q->orderByDesc('booking_date');
        }]);

        $totalBookings = $user->bookings()->count();
        $approved = $user->bookings()->where('status', 'Approved')->count();
        $pending = $user->bookings()->where('status', 'Pending')->count();
        $declined = $user->bookings()->where('status', 'Declined')->count();

        return view('admin.users.show', compact('user', 'totalBookings', 'approved', 'pending', 'declined'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'is_admin' => 'sometimes|boolean',
        ]);

        $user->update($data);

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot delete your own admin account.');
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }
}
