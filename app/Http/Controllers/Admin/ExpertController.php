<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Expert;
use App\Models\Admin\Sport;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;

class ExpertController extends Controller
{
    public function index()
    {
        return view('admin.experts.list');
    }

    public function data()
    {
        $experts = Expert::with('sport');

        return DataTables::of($experts)
            ->addColumn('sport', fn($e) => $e->sport->name)
            ->addColumn('avatar', fn($e) => $e->avatar ? '<img src="'.Storage::url($e->avatar).'" width="50" class="rounded-circle">': '')
            ->addColumn('action', function ($e) {
                return '
                    <a href="'.route('admin.experts.edit', $e->id).'" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                    <form action="'.route('admin.experts.destroy', $e->id).'" method="POST" style="display:inline-block">
                        '.csrf_field().method_field('DELETE').'
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure?\')"><i class="fas fa-trash"></i></button>
                    </form>
                ';
            })
            ->rawColumns(['avatar','action'])
            ->make(true);
    }

    public function create()
    {
        $sports = Sport::all();
        return view('admin.experts.add', compact('sports'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'expert_name' => 'required|string|max:255',
            'sport_id'    => 'required|exists:sports,id',
            'experience'  => 'required|integer|min:0',
            'ratings'     => 'nullable|numeric|min:0|max:5',
            'avatar'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'about'       => 'nullable|string',
            'address'     => 'nullable|string',
            'available_time' => 'nullable|array'
        ]);

        $data = $request->only([
            'expert_name','sport_id','experience','ratings','about','address','available_time'
        ]);

        // Avatar upload
        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('experts','public');
        }

        Expert::create($data);

        return redirect()->route('admin.experts.index')->with('success','Expert created successfully');
    }

    public function edit($id)
    {
        $expert = Expert::findOrFail($id);
        $sports = Sport::all();
        return view('admin.experts.edit', compact('expert','sports'));
    }

    public function update(Request $request, $id)
    {
        $expert = Expert::findOrFail($id);

        $request->validate([
            'expert_name' => 'required|string|max:255',
            'sport_id'    => 'required|exists:sports,id',
            'experience'  => 'required|integer|min:0',
            'ratings'     => 'nullable|numeric|min:0|max:5',
            'avatar'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'about'       => 'nullable|string',
            'address'     => 'nullable|string',
            'available_time' => 'nullable|array'
        ]);

        $data = $request->only([
            'expert_name','sport_id','experience','ratings','about','address','available_time'
        ]);

        // Avatar update
        if ($request->hasFile('avatar')) {
            if ($expert->avatar) {
                $data['avatar'] = $request->file('avatar')->store('experts','public');
            }

        }

        $expert->update($data);

        return redirect()->route('admin.experts.index')->with('success','Expert updated successfully');
    }

    public function destroy($id)
    {
        $expert = Expert::findOrFail($id);
        if ($expert->avatar) {
            Storage::disk('public')->delete($expert->avatar);
        }
        $expert->delete();

        return back()->with('success','Expert deleted successfully');
    }
}
