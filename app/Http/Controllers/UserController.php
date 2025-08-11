<?php

namespace App\Http\Controllers;

use App\Models\User;

use Illuminate\Http\Request;
use App\Repositories\UserRepository;

class UserController extends Controller
{
    protected $userRepo;

    public function __construct(UserRepository $userRepo)
    {
        $this->userRepo = $userRepo;
    }
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'role' => 'required|string',
        ]);

        $this->userRepo->update($user, $validated);

        return redirect()->back()->with('success', 'User updated successfully.');
    }

    public function toggleStatus(Request $request, User $user)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:active,inactive',
        ]);

        $this->userRepo->updateStatus($user, ['status' => $validated['status']]);

        return redirect()->back()->with('success', 'User status updated successfully.');
    }
}
