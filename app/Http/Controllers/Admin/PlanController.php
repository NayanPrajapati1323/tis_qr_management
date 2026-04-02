<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Repositories\PlanRepository;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    /**
     * Display a listing of the plans.
     */
    public function index()
    {
        $plans = Plan::query()->paginate(20);
        return view('admin.plan.index', compact('plans'));
    }

    /**
     * create new plan
     */
    public function create()
    {
        return view('admin.plan.create');
    }

    /**
     * store a new plan
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'duration' => 'required|integer',
        ]);

        PlanRepository::storeByRequest($request);

        return to_route('admin.plan.index')->withSuccess('Plan created successfully');
    }

    /**
     * edit a plan
     */
    public function edit(Plan $plan)
    {
        return view('admin.plan.edit', compact('plan'));
    }

    /**
     * update a plan
     */
    public function update(Request $request, Plan $plan)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'duration' => 'required|integer',
        ]);

        PlanRepository::updateByRequest($plan, $request);

        return to_route('admin.plan.index')->withSuccess('Plan updated successfully');
    }

    /**
     * destroy a plan
     */
    public function destroy(Plan $plan)
    {
        $plan->delete(); // Or Repository::destroy($plan) if inherited

        return to_route('admin.plan.index')->withSuccess('Plan deleted successfully');
    }

    public function statusToggle(Plan $plan)
    {
        $plan->update(['status' => !$plan->status]);

        return back()->withSuccess('Status updated successfully');
    }
}
