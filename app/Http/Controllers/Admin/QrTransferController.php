<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QrTransfer;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QrTransferController extends Controller
{

    /**
     * Display a listing of sold/transferred QR companies and marketplace.
     */
    public function index()
    {
        $user = Auth::user();

        // 1. My History (Sold, Bought, Transfers) - only completed or cancelled
        $transfers = QrTransfer::with(['fromCompany', 'toCompany'])
            ->where(function ($q) use ($user) {
                // If the user wants to see history of things they were involved in
                $q->where('from_company_id', $user->id)
                    ->orWhere('to_company_id', $user->id);
            })
            ->latest()
            ->paginate(10);

        return view('admin.qr_transfer.index', compact('transfers'));
    }

    /**
     * Show the form for selling/transferring QRs.
     */
    public function create()
    {
        $user = Auth::user();
        // Companies to transfer to (only users referred by this user)
        $companies = $user->referrals()->whereIn('role_id', [2, 3])->get();

        return view('admin.qr_transfer.create', compact('companies'));
    }

    /**
     * Store a newly created listing or transfer.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:transfer,sale',
            'to_company_id' => 'nullable|required_if:type,transfer|exists:users,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $fromUser = Auth::user();
        $quantity = $request->quantity;

        // Check if sender has enough QRs
        if ($fromUser->available_qr < $quantity) {
            return back()->withErrors(['quantity' => "You don't have {$quantity} QR available. You currently have {$fromUser->available_qr}. Please buy more."])->withInput();
        }

        DB::transaction(function () use ($fromUser, $request, $quantity) {
            // Deduct from sender
            $fromUser->decrement('available_qr', $quantity);

            if ($request->type === 'transfer') {
                // Direct Transfer
                User::where('id', $request->to_company_id)->increment('available_qr', $quantity);

                QrTransfer::create([
                    'from_company_id' => $fromUser->id,
                    'to_company_id' => $request->to_company_id,
                    'quantity' => $quantity,
                    'status' => 'completed',
                    'notes' => $request->notes,
                ]);
            } else {
                // Sale Listing (Marketplace)
                QrTransfer::create([
                    'from_company_id' => $fromUser->id,
                    'to_company_id' => null, // No buyer yet
                    'quantity' => $quantity,
                    'price' => $request->price ?? 0,
                    'status' => 'pending',
                    'notes' => $request->notes,
                ]);
            }
        });

        $msg = $request->type === 'sale' ? 'QR Listed for sale successfully.' : 'QR Transfer completed successfully.';
        return redirect()->route('admin.qr_transfer.index')->with('success', $msg);
    }

    /**
     * Cancel a sale listing.
     */
    /**
     * Cancel a sale listing.
     */
    public function cancelListing($id)
    {
        $user = Auth::user();
        $listing = QrTransfer::where('id', $id)
            ->where('from_company_id', $user->id)
            ->whereIn('status', ['pending', 'pending_approval', 'rejected']) // Allow cancel even if pending approval or rejected
            ->firstOrFail();

        // If it was already transferred (completed), we can't cancel.
        // If pending approval, we can cancel, but we should probably refund the buyer... wait, buyer didn't pay yet in system?
        // User logic implies manual payment.

        DB::transaction(function () use ($user, $listing) {
            // Refund QRs to seller
            $user->increment('available_qr', $listing->quantity);

            $listing->update(['status' => 'cancelled']);
        });

        return back()->with('success', 'Listing cancelled and QRs refunded.');
    }

    /**
     * Buy a listing (Request to buy / Upload Proof).
     */
    public function buyListing(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();
        $listing = QrTransfer::where('id', $id)
            ->where(function ($q) use ($user) {
                $q->where('status', 'pending')
                    ->orWhere(function ($sub) use ($user) {
                        // Allow re-upload if rejected and user is the buyer
                        $sub->where('status', 'rejected')
                            ->where('to_company_id', $user->id);
                    });
            })
            ->firstOrFail();

        if ($listing->from_company_id == $user->id) {
            return back()->withErrors(['error' => 'You cannot buy your own listing.']);
        }

        $path = $listing->payment_proof;
        if ($request->hasFile('payment_proof')) {
            $path = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        $listing->update([
            'to_company_id' => $user->id,
            'status' => 'pending_approval',
            'payment_proof' => $path,
            'rejected_reason' => null, // clear rejection reason on re-upload
        ]);

        return back()->with('success', 'Purchase request sent. Waiting for seller approval.');
    }

    /**
     * Approve a purchase request.
     */
    public function approvePurchase($id)
    {
        $user = Auth::user();
        // Seller approves
        $listing = QrTransfer::where('id', $id)
            ->where('from_company_id', $user->id)
            ->where('status', 'pending_approval')
            ->firstOrFail();

        if (!$listing->to_company_id) {
            return back()->withErrors(['error' => 'No buyer associated.']);
        }

        DB::transaction(function () use ($listing) {
            $listing->update(['status' => 'completed']);

            // Add QRs to Buyer
            // Note: Seller QRs were already deducted when listing was created.
            User::where('id', $listing->to_company_id)->increment('available_qr', $listing->quantity);
        });

        return back()->with('success', 'Purchase approved. QRs transferred to buyer.');
    }

    /**
     * Reject a purchase request.
     */
    public function rejectPurchase(Request $request, $id)
    {
        $request->validate([
            'rejected_reason' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        // Seller rejects
        $listing = QrTransfer::where('id', $id)
            ->where('from_company_id', $user->id)
            ->where('status', 'pending_approval')
            ->firstOrFail();

        $listing->update([
            'status' => 'rejected',
            'rejected_reason' => $request->rejected_reason,
            // We keep to_company_id so buyer can re-upload
        ]);

        return back()->with('success', 'Purchase request rejected.');
    }
}
