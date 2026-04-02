<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyTest;
use App\Models\PaymentOrder;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Repositories\MediaRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentOrderController extends Controller
{
    public function index(Request $request)
    {
        $authUser = auth()->user();
        $roleId = $authUser->role_id;
        $isAdminCompany = $authUser->is_admin_company ?? 0;
        $companies = CompanyTest::all();


        $query = PaymentOrder::with(['user', 'company', 'plan']);

        // Apply role-based filtering
        if ($roleId == 1) {
            // Super Admin - sees all payment orders
            // No additional filtering needed
        } elseif ($roleId == 2) {
            // Admin Company - sees all payment orders from role 2 and 3 users
            $query->whereHas('user', function ($q) {
                $q->whereIn('role_id', [2, 3]);
            });
        } elseif ($roleId == 2) {
            // Regular Role 2 User - sees only orders from users they created
            $query->whereHas('user', function ($q) use ($authUser) {
                $q->where('created_by_id', $authUser->id);
            });
        } elseif ($roleId == 3) {
            // End User - sees only their own orders
            $query->where('user_id', $authUser->id);
        } else {
            // No access for other roles
            $query->where('id', 0);
        }

        // Apply filters
        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($subQ) use ($search) {
                    $subQ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
                    ->orWhereHas('company', function ($subQ) use ($search) {
                        $subQ->where('name', 'like', "%{$search}%");
                    })
                    ->orWhere('transaction_id', 'like', "%{$search}%");
            });
        }

        $orders = $query->latest()->paginate(20);
        return view('admin.payment_orders.index', compact('orders', 'companies'));
    }

    public function create()
    {
        $authUser = auth()->user();
        $roleId = $authUser->role_id;
        $isAdminCompany = $authUser->is_admin_company ?? 0;

        // Filter users based on role
        if ($roleId == 3) {
            // End User - only see themselves
            $users = User::with(['company', 'wallet'])->where('id', $authUser->id)->get();
        } elseif ($roleId == 1) {
            // Super Admin - sees all role 2 and 3 users
            $users = User::with(['company', 'wallet'])->whereIn('role_id', [2, 3])->get();
        } elseif ($roleId == 2) {
            // Admin Company - sees all role 2 and 3 users
            $users = User::with(['company', 'wallet'])->whereIn('role_id', [2, 3])->get();
        } elseif ($roleId == 3) {
            // Regular Role 2 - sees only users they created
            $users = User::with(['company', 'wallet'])->where('created_by_id', $authUser->id)->whereIn('role_id', [2, 3])->get();
        } else {
            $users = collect(); // Empty collection
        }

        $companies = CompanyTest::all();
        $plans = SubscriptionPlan::all();
        return view('admin.payment_orders.create', compact('users', 'companies', 'plans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'company_id' => 'required|exists:companies_test,id',
            'plan_id' => 'required|exists:subscription_plans,id',
            'quantity' => 'required|integer|min:0',
            'total_amount' => 'required|numeric|min:0',
            'discount_amount' => in_array(auth()->user()->role_id, [1, 2]) ? 'nullable|numeric|min:0' : 'nullable|numeric|min:0',
            'proof_of_payment' => auth()->user()->role_id == 3 ? 'required|file|mimes:jpg,jpeg,png,pdf' : 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'payment_mode' => 'required|string|in:online,cash',
            'use_wallet' => 'nullable|boolean',
        ]);

        $plan = SubscriptionPlan::findOrFail($request->plan_id);
        $subTotal = $plan->price * $request->quantity;

        $manualDiscount = $request->input('discount_amount', 0) ?? 0;
        $walletDiscount = 0;

        if ($request->use_wallet) {
            $user = User::findOrFail($request->user_id);
            $wallet = $user->wallet;
            if ($wallet) {
                // Determine max wallet usage (up to remaining total after manual discount)
                $remainingAmount = max(0, $subTotal - $manualDiscount);
                $walletDiscount = min($wallet->balance, $remainingAmount);
            }
        }

        $totalDiscount = $manualDiscount + $walletDiscount;

        if ($totalDiscount > $subTotal) {
            // This might happen if frontend calculation is bypassed
            // We cap it at subtotal
            $totalDiscount = $subTotal;

            // If validation really needed:
            // return back()->withErrors(['discount_amount' => __('Total discount amount cannot be greater than the subtotal amount.')])->withInput();
        }

        // Deduct from wallet if used
        if ($walletDiscount > 0) {
            $user = User::findOrFail($request->user_id);
            $user->wallet->decrement('balance', $walletDiscount);

            // Log Transaction?
            /*
            \App\Models\Transaction::create([
                'wallet_id' => $user->wallet->id,
                'amount' => -$walletDiscount,
                'type' => 'debit',
                'description' => 'Used for order #' . 'CKT...',
            ]);
            */
        }

        // Final total calculation for record
        $finalTotal = $subTotal - $totalDiscount;

        // Security check for frontend tampering of total_amount
        // We trust our backend calculation more than frontend input for critical payment logic if online payment integration existed.
        // But here we just record it. Let's start using calculated total.
        // $request->total_amount is passed but we calculated everything.
        // If "online" payment, we should probably initiate payment gateway here.

        $proofPath = null;
        if ($request->hasFile('proof_of_payment')) {
            $media = MediaRepository::storeByRequest(
                $request->file('proof_of_payment'),
                'payment_proofs',
                'image'
            );
            $proofPath = 'storage/' . $media->src;
        }

        PaymentOrder::create([
            'user_id' => $request->user_id,
            'company_id' => $request->company_id,
            'plan_id' => $request->plan_id,
            'quantity' => $request->quantity,
            'total_amount' => $finalTotal, // Use backend calculated/verified total
            'discount_amount' => $totalDiscount, // Store total discount (manual + wallet)
            'proof_of_payment' => $proofPath,
            'status' => 'pending',
            'payment_mode' => $request->payment_mode,
            'transaction_id' => 'CKT' . strtoupper(\Illuminate\Support\Str::random(12)),
            'ip_address' => $request->ip(),
            'order_date' => now(),
        ]);

        return to_route('admin.payment_orders.index')->withSuccess(__('Payment Order Created Successfully'));
    }

    public function edit($id)
    {
        $order = PaymentOrder::findOrFail($id);

        $authUser = auth()->user();
        $roleId = $authUser->role_id;
        $isAdminCompany = $authUser->is_admin_company ?? 0;

        // Filter users based on role (same as create)
        if ($roleId == 1) {
            $users = User::with('company')->whereIn('role_id', [2, 3])->get();
        } elseif ($roleId == 2) {
            $users = User::with('company')->whereIn('role_id', [2, 3])->get();
        } elseif ($roleId == 3) {
            $users = User::with('company')->where('created_by_id', $authUser->id)->whereIn('role_id', [2, 3])->get();
        } else {
            $users = User::with('company')->where('role_id', 3)->get();
        }

        $companies = CompanyTest::all();
        $plans = SubscriptionPlan::all();
        return view('admin.payment_orders.edit', compact('order', 'users', 'companies', 'plans'));
    }

    public function update(Request $request, $id)
    {
        $order = PaymentOrder::findOrFail($id);

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'company_id' => 'required|exists:companies_test,id',
            'plan_id' => 'required|exists:subscription_plans,id',
            'quantity' => 'required|integer|min:0',
            'total_amount' => 'required|numeric|min:0',
            'proof_of_payment' => 'nullable|file',
            'payment_mode' => 'nullable|string|in:online,cash',
        ]);

        $proofPath = $order->proof_of_payment;
        if ($request->hasFile('proof_of_payment')) {
            if ($proofPath) {
                $oldPath = str_replace('storage/', '', $proofPath);
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
            $media = MediaRepository::storeByRequest(
                $request->file('proof_of_payment'),
                'payment_proofs',
                'image'
            );
            $proofPath = 'storage/' . $media->src;
        }

        $data = [
            'user_id' => $request->user_id,
            'company_id' => $request->company_id,
            'plan_id' => $request->plan_id,
            'quantity' => $request->quantity,
            'total_amount' => $request->total_amount,
            'proof_of_payment' => $proofPath,
        ];

        if ($request->payment_mode) {
            $data['payment_mode'] = $request->payment_mode;
        }

        $order->update($data);

        return to_route('admin.payment_orders.index')->withSuccess(__('Payment Order Updated Successfully'));
    }

    public function destroy($id)
    {
        $order = PaymentOrder::findOrFail($id);
        if ($order->proof_of_payment) {
            $oldPath = str_replace('storage/', '', $order->proof_of_payment);
            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        }
        $order->delete();
        return back()->withSuccess(__('Payment Order Deleted Successfully'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = PaymentOrder::findOrFail($id);
        $status = $request->status;

        $request->validate([
            'remarks' => 'required|string',
        ]);

        // Allow 'approve' alias for 'complete' if desired, or assume 'approve' is the new status.
        // User requested 'approve', 'reject', 'pending', 'inProcess'.
        // My migration updated enum to include these.

        $validStatuses = ['pending', 'complete', 'failed', 'approve', 'reject', 'inProcess'];

        if (in_array($status, $validStatuses)) {
            $updateData = [
                'status' => $status,
                'remarks' => $request->remarks
            ];

            if ($status === 'approve' || $status === 'complete') {
                if (!in_array($order->status, ['approve', 'complete'])) {
                    $user = $order->user;
                    if ($user) {
                        $user->increment('available_qr', $order->quantity);
                        $user->increment('total_qr', $order->quantity);

                        // Referral Reward Logic
                        // Check if user has a referrer through user_referrals table
                        $referralRecord = \App\Models\UserReferral::where('user_id', $user->id)->first();

                        if ($referralRecord) {
                            $referrer = User::find($referralRecord->referrer_id);
                            if ($referrer) {
                                $setting = \App\Models\ReferralSetting::first();
                                $discountPercentage = $setting ? $setting->discount_percentage : 2.00;
                                $rewardAmount = ($order->total_amount * $discountPercentage) / 100;

                                // Credit referrer's wallet
                                $wallet = \App\Models\Wallet::firstOrCreate(['user_id' => $referrer->id]);
                                $wallet->increment('balance', $rewardAmount);

                                // Record Reward
                                \App\Models\ReferralReward::create([
                                    'user_id' => $referrer->id,
                                    'source_user_id' => $user->id,
                                    'amount' => $rewardAmount,
                                    'purchase_amount' => $order->total_amount,
                                    'status' => 'approved',
                                ]);
                            }
                        }

                    }

                    $order->update([
                        'status' => $status,
                        'remarks' => $request->remarks,
                        'approved_by' => auth()->id(),
                        'approved_at' => now(),
                    ]);
                } else {
                    // Already approved/completed, maybe just updating remarks?
                    // But typically status shouldn't change from complete to complete again with reward calculation.
                    // If just updating remarks, we can allow it but skip reward logic.
                    $order->update([
                        'status' => $status,
                        'remarks' => $request->remarks,
                    ]);
                }
            } else {
                $order->update([
                    'status' => $status,
                    'remarks' => $request->remarks,
                ]);
            }

            return back()->withSuccess(__('Order status updated to ' . ucfirst($status)));
        }

        return back()->withError(__('Invalid status selected'));
    }
}
