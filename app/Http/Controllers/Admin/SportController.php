<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Sport;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SportController extends Controller
{
    /**
     * Display sports list page
     */
    public function index()
    {
        return view('admin.sports.list');
    }

    /**
     * DataTables AJAX data
     */
    public function data(Request $request)
    {
        $sports = Sport::query();

        return DataTables::of($sports)
            ->addColumn('action', function ($sport) {
                return '
                    <a href="'.route('admin.sports.edit', $sport->id).'"
                       class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i>
                    </a>

                    <form action="'.route('admin.sports.destroy', $sport->id).'"
                          method="POST"
                          style="display:inline-block">
                        '.csrf_field().method_field('DELETE').'
                        <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm(\'Are you sure?\')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('admin.sports.add');
    }

    /**
     * Store new sport
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|unique:sports,name',
            'description' => 'nullable|string'
        ]);

        Sport::create($request->only('name', 'description'));

        return redirect()->route('admin.sports.index')
            ->with('success', 'Sport created successfully');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $sport = Sport::findOrFail($id);
        return view('admin.sports.edit', compact('sport'));
    }

    /**
     * Update sport
     */
    public function update(Request $request, $id)
    {
        $sport = Sport::findOrFail($id);

        $request->validate([
            'name'        => 'required|unique:sports,name,' . $sport->id,
            'description' => 'nullable|string'
        ]);

        $sport->update($request->only('name', 'description'));

        return redirect()->route('admin.sports.index')
            ->with('success', 'Sport updated successfully');
    }

    /**
     * Delete sport
     */
    public function destroy($id)
    {
        Sport::findOrFail($id)->delete();

        return back()->with('success', 'Sport deleted successfully');
    }
}
