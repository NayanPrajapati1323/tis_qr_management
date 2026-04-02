<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ReferralSetting;
use Illuminate\Support\Facades\Auth;

class ReferralController extends Controller
{
    public function index()
    {
        $setting = ReferralSetting::firstOrCreate([], ['discount_percentage' => 2.00]);
        return view('admin.referral.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'discount_percentage' => 'required|numeric|min:0|max:100',
            'terms_conditions' => 'nullable|string',
        ]);

        $setting = ReferralSetting::first();
        if (!$setting) {
            $setting = new ReferralSetting();
        }

        $setting->discount_percentage = $request->discount_percentage;
        $setting->terms_conditions = $request->terms_conditions;
        $setting->role_id = Auth::user()->role_id;
        $setting->save();

        return back()->with('success', 'Referral settings updated successfully.');
    }

    public function getTerms()
    {
        $setting = ReferralSetting::first();
        return response()->json([
            'terms' => $setting ? $setting->terms_conditions : 'No terms and conditions defined.'
        ]);
    }

    public function rewards()
    {
        $user = Auth::user();
        $query = \App\Models\ReferralReward::with(['user', 'sourceUser'])->latest();

        if ($user->role_id == 3) {
            $query->where('user_id', $user->id);
        }

        $rewards = $query->paginate(20);

        // Calculate total earned
        $totalEarned = 0;
        $referredUsers = collect();

        if ($user->role_id == 3) {
            $totalEarned = \App\Models\ReferralReward::where('user_id', $user->id)->sum('amount');

            // Get list of users who used this user's referral code
            // Query through user_referrals table
            $referredUsers = \App\Models\User::whereHas('referralRecord', function ($query) use ($user) {
                $query->where('referrer_id', $user->id);
            })
                ->with(['company'])
                ->withCount(['referralsMade']) // Count how many people each referred user has referred
                ->get()
                ->map(function ($referredUser) use ($user) {
                    // Calculate total commission earned from this specific referred user
                    $commission = \App\Models\ReferralReward::where('user_id', $user->id)
                        ->where('source_user_id', $referredUser->id)
                        ->sum('amount');

                    $referredUser->total_commission = $commission;
                    return $referredUser;
                });
        }


        return view('admin.referral.rewards', compact('rewards', 'totalEarned', 'referredUsers'));
    }
}
