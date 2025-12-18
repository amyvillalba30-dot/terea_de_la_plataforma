<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class UserAdminController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        // Statistics for cards
        $stats = [
            'users' => User::count(),
            'products' => Product::count(),
            'categories' => Category::count(),
        ];

        // List of users for the table
        $users = User::orderBy('created_at', 'desc')->paginate(10);

        return view('admin.dashboard', compact('stats', 'users'));
    }
}
