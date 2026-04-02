<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ModRequestController extends Controller
{
    public function index(Request $request)
    {
        $modRequests = collect([])->paginate(20);

        return view('admin.mod-request.index', compact('modRequests'));
    }

    public function create()
    {
        return view('admin.mod-request.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        // Store logic here

        return to_route('admin.mod-request.index')->withSuccess(__('Mod Request created successfully'));
    }

    public function edit($id)
    {
        return view('admin.mod-request.edit');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        // Update logic here

        return to_route('admin.mod-request.index')->withSuccess(__('Mod Request updated successfully'));
    }

    public function destroy($id)
    {
        // Delete logic here

        return back()->withSuccess(__('Mod Request deleted successfully'));
    }

    public function approve($id)
    {
        // Approve logic here

        return back()->withSuccess(__('Mod Request approved successfully'));
    }

    public function reject($id)
    {
        // Reject logic here

        return back()->withSuccess(__('Mod Request rejected successfully'));
    }
}
