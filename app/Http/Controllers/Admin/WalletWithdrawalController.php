<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WalletWithdrawal;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WalletWithdrawalController extends Controller
{
    const MINIMUM_WITHDRAWAL_AMOUNT = 1500;

    public function index()
    {
        $user = Auth::user();
        $query = WalletWithdrawal::with(['user', 'wallet', 'approvedBy'])->latest();

        // Filter based on role
        if ($user->role_id == 3) {
            $query->where('user_id', $user->id);
        }

        $withdrawals = $query->paginate(20);
        $minimumAmount = self::MINIMUM_WITHDRAWAL_AMOUNT;

        return view('admin.wallet-withdrawals.index', compact('withdrawals', 'minimumAmount'));
    }

    public function create()
    {
        $user = Auth::user();
        $wallet = $user->wallet;

        if (!$wallet) {
            return redirect()->back()->with('error', __('You do not have a wallet yet.'));
        }

        $minimumAmount = self::MINIMUM_WITHDRAWAL_AMOUNT;
        $availableBalance = $wallet->balance;

        return view('admin.wallet-withdrawals.create', compact('minimumAmount', 'availableBalance'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $wallet = $user->wallet;

        if (!$wallet) {
            return redirect()->back()->with('error', __('You do not have a wallet.'));
        }

        $request->validate([
            'amount' => 'required|numeric|min:' . self::MINIMUM_WITHDRAWAL_AMOUNT,
            'upi_id' => 'required|string|max:255',
        ]);

        $amount = $request->amount;

        // Check if user has sufficient balance
        if ($wallet->balance < $amount) {
            return redirect()->back()
                ->withInput()
                ->with('error', __('Insufficient wallet balance. Your current balance is ₹:balance', ['balance' => number_format($wallet->balance, 2)]));
        }

        // Check if amount meets minimum requirement
        if ($amount < self::MINIMUM_WITHDRAWAL_AMOUNT) {
            return redirect()->back()
                ->withInput()
                ->with('error', __('Minimum withdrawal amount is ₹:amount', ['amount' => number_format(self::MINIMUM_WITHDRAWAL_AMOUNT, 2)]));
        }

        DB::beginTransaction();
        try {
            // Create withdrawal request
            WalletWithdrawal::create([
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'amount' => $amount,
                'upi_id' => $request->upi_id,
                'status' => 'pending',
            ]);

            // Update user's UPI ID if provided
            if ($request->upi_id && $user->upi_id != $request->upi_id) {
                $user->update(['upi_id' => $request->upi_id]);
            }

            DB::commit();

            return redirect()->route('admin.wallet-withdrawals.index')
                ->with('success', __('Withdrawal request submitted successfully. It will be processed by the admin.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', __('Failed to submit withdrawal request. Please try again.'));
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $withdrawal = WalletWithdrawal::findOrFail($id);

        $request->validate([
            'status' => 'required|in:approved,rejected,completed',
            'remarks' => 'nullable|string',
            'transaction_reference' => 'nullable|string',
        ]);

        $status = $request->status;

        DB::beginTransaction();
        try {
            // If approving or completing, deduct from wallet
            if (($status === 'approved' || $status === 'completed') && $withdrawal->status === 'pending') {
                $wallet = $withdrawal->wallet;

                if ($wallet->balance < $withdrawal->amount) {
                    return redirect()->back()->with('error', __('User has insufficient wallet balance.'));
                }

                // Deduct from wallet
                $wallet->decrement('balance', $withdrawal->amount);
            }

            // If rejecting after approval, refund to wallet
            if ($status === 'rejected' && in_array($withdrawal->status, ['approved', 'completed'])) {
                $wallet = $withdrawal->wallet;
                $wallet->increment('balance', $withdrawal->amount);
            }

            // Update withdrawal status
            $withdrawal->update([
                'status' => $status,
                'remarks' => $request->remarks,
                'transaction_reference' => $request->transaction_reference,
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);

            DB::commit();

            return redirect()->back()->with('success', __('Withdrawal status updated to :status', ['status' => ucfirst($status)]));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', __('Failed to update withdrawal status. Please try again.'));
        }
    }

    public function destroy($id)
    {
        $withdrawal = WalletWithdrawal::findOrFail($id);

        // Only allow deletion if status is pending or rejected
        if (!in_array($withdrawal->status, ['pending', 'rejected'])) {
            return redirect()->back()->with('error', __('Cannot delete withdrawal request with status: :status', ['status' => $withdrawal->status]));
        }

        $withdrawal->delete();

        return redirect()->back()->with('success', __('Withdrawal request deleted successfully.'));
    }
}
