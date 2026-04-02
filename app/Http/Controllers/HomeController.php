<?php

namespace App\Http\Controllers;

use App\Models\GeneraleSetting;
use App\Models\Product;
use App\Models\CropMaster;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the application landing page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $generaleSetting = GeneraleSetting::first();

        // Fetch active companies (users with company profile or role_id 3)
        $companiesRow1 = User::where('role_id', 3)
            ->where('is_active', 1)
            ->with('company')
            ->latest()
            ->take(20)
            ->get();

        // Fetch recent Generated QRs (CropMaster)
        $qrsRow1 = CropMaster::with(['user', 'category'])
            ->latest()
            ->take(20)
            ->get();

        $plans = SubscriptionPlan::where('is_active', 1)->orderBy('price')->get();

        return view('landing', compact('generaleSetting', 'companiesRow1', 'qrsRow1', 'plans'));
    }

    public function allProducts(Request $request)
    {
        $search = $request->input('search');
        $qrs = CropMaster::with(['category', 'user'])
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('frontend.public_qrs.index', compact('qrs', 'search'));
    }

    public function showProduct($id)
    {
        $product = Product::isActive()
            ->with(['shop', 'shop.user', 'brand', 'createdBy', 'categories', 'cropLanguages.language'])
            ->findOrFail($id);
        return view('frontend.public_qrs.show', compact('product'));
    }

    public function allClients(Request $request)
    {
        $search = $request->input('search');
        $clients = User::where('role_id', 3)
            ->where('is_active', 1)
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('frontend.clients.index', compact('clients', 'search'));
    }

    public function clientProducts(Request $request, $id)
    {
        // Try decoding base64 ID or find by username
        $decoded = base64_decode($id, true);
        if ($decoded !== false && is_numeric($decoded)) {
            $clientId = $decoded;
        } else {
            $userByUsername = User::where('role_id', 3)->where('username', $id)->first();
            $clientId = $userByUsername ? $userByUsername->id : $id;
        }

        $client = User::where('role_id', 3)->findOrFail($clientId);
        $search = $request->input('search');

        // Fetch generated QRs for this client:
        $qrs = CropMaster::where('user_id', $client->id)
            ->with(['category', 'user'])
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('frontend.clients.show', compact('client', 'qrs', 'search'));
    }

    public function searchSuggestions(Request $request)
    {
        $query = $request->input('query');
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $clients = User::where('role_id', 3)
            ->where('is_active', 1)
            ->where('name', 'like', "%{$query}%")
            ->with(['company', 'media'])
            ->take(5)
            ->get()
            ->map(function ($client) {
                return [
                    'id' => $client->id,
                    'name' => $client->name,
                    'type' => 'client',
                    'url' => route('client.public_qrs', $client->username ?? base64_encode($client->id)),
                    'image' => $client->thumbnail ?? asset('default/default.jpg')
                ];
            });

        $qrs = CropMaster::where('name', 'like', "%{$query}%")
            ->take(5)
            ->get()
            ->map(function ($qr) {
                return [
                    'id' => $qr->id,
                    'name' => $qr->name,
                    'type' => 'qr',
                    'url' => route('qr.show', $qr->uuid ?? $qr->id),
                    'image' => $qr->thumbnailUrl()
                ];
            });

        return response()->json([
            'clients' => $clients,
            'products' => $qrs
        ]);
    }

    public function features()
    {
        return view('frontend.features');
    }

    public function pricing()
    {
        $plans = SubscriptionPlan::where('is_active', 1)->orderBy('price')->get();
        return view('frontend.pricing', compact('plans'));
    }

    public function about()
    {
        return view('frontend.about');
    }

    /**
     * Public user landing page: domain.com/{username}
     */
    public function userLanding(string $username)
    {
        $user = User::where('username', $username)
            ->where('role_id', 3)
            ->where('website_active', true)
            ->with(['landingPage', 'company', 'media'])
            ->firstOrFail();

        $products = Product::isActive()
            ->where(function ($q) use ($user) {
                $q->whereHas('shop', fn($sq) => $sq->where('user_id', $user->id))
                    ->orWhere('created_by', $user->id);
            })
            ->with(['shop', 'shop.user', 'brand', 'createdBy'])
            ->latest()
            ->take(8)
            ->get();

        $page = $user->landingPage;
        $generaleSetting = \App\Models\GeneraleSetting::first();

        return view('frontend.user-landing', compact('user', 'products', 'page', 'generaleSetting'));
    }
}
