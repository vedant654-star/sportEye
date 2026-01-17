<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.list');
    }

    public function data(Request $request)
    {
        $users = User::where('role', '!=', 'admin');

        return DataTables::of($users)
            ->addColumn('role', fn ($user) => ucfirst($user->role))
            ->addColumn('action', function ($user) {
                return '
                <a href="'.route('admin.users.edit', $user->id).'" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i>
                </a>

                <form action="'.route('admin.users.destroy', $user->id).'" method="POST"
                    style="display:inline-block">
                    '.csrf_field().method_field('DELETE').'
                    <button type="submit" class="btn btn-danger btn-sm"
                        onclick="return confirm(\'Are you sure?\')">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        return view('admin.users.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users',
            'role'  => 'required|in:user,expert'
        ]);

        User::create($request->only('name','email','role'));

        return redirect()->route('admin.users.index')
            ->with('success','User created successfully');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'role'  => 'required|in:user,expert'
        ]);

        $user->update($request->only('name','email','role'));

        return redirect()->route('admin.users.index')
            ->with('success','User updated successfully');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return back()->with('success','User deleted');
    }
}

