<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Admin\Expert;
use App\Models\User;
use App\Models\admin\Sport; // Make sure you have a Sports model
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard page with dynamic counts.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Dynamic counts
        $adminCount   = Admin::count(); // Total admins
        $userCount    = User::count();  // Total users
        $expertCount  = Expert::count(); // Experts only
        $sportCount   = Sport::count(); // Total sports

        // Pass counts to the view
        return view('admin.dashboard', compact(
            'adminCount',
            'userCount',
            'expertCount',
            'sportCount'
        ));
    }
}
