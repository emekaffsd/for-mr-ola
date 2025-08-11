<?php

namespace App\Http\Controllers;

use App\Models\User;


use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {
         $query = User::query();

    if ($request->filled('search')) {
        $search = $request->input('search');
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('role', 'like', "%{$search}%");
        });
    }

    $users = $query->latest()->paginate(10);

    return view('users', compact('users'));
    }

}
