<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shop;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Withdraw;
use App\Repositories\FlashSaleRepository;
use App\Models\CompanyTest;
use App\Models\PaymentOrder;
use App\Models\CropMaster;
use App\Models\QrTransfer;

class DashboardController extends Controller
{
    /**
     * Show the application dashboard.
     */
    public function index()
    {
        $generaleSetting = generaleSetting('setting');
        $authUser = auth()->user();
        $roleId = $authUser->role_id;
        $isAdminCompany = $authUser->is_admin_company ?? 0;

        // $totalCustomer = Customer::count();
        $totalCustomer = 0;

        $totalRider = User::count();

        // Apply role-based filtering
        if ($roleId == 1) {
            // Super Admin - sees all data
            $totalUser = User::whereIn('role_id', [2, 3])->count();
            $totalCompany = CompanyTest::count();
            $totalPaymentOrder = PaymentOrder::count();
            $totalQr = CropMaster::count();
            $totalProduct = Product::count();
            $availableQr = 0;

        } elseif ($roleId == 2) {
            // Admin Company - sees role 2 and 3 data
            $totalUser = User::whereIn('role_id', [2, 3])->count();
            $totalCompany = CompanyTest::count();
            $totalPaymentOrder = PaymentOrder::whereHas('user', function ($q) {
                $q->whereIn('role_id', [2, 3]);
            })->count();
            $totalQr = CropMaster::whereHas('user', function ($q) {
                $q->whereIn('role_id', [2, 3]);
            })->count();
            $totalProduct = Product::count();
            $availableQr = 0;

        }
        // elseif ($roleId == 2) {
        //     // Regular Role 2 User - sees only data they created
        //     $totalUser = User::where('created_by_id', $authUser->id)->whereIn('role_id', [2, 3])->count();
        //     $totalCompany = CompanyTest::where('created_by', $authUser->name)->count();
        //     $totalPaymentOrder = PaymentOrder::whereHas('user', function ($q) use ($authUser) {
        //         $q->where('created_by_id', $authUser->id);
        //     })->count();
        //     $totalQr = CropMaster::whereHas('user', function ($q) use ($authUser) {
        //         $q->where('created_by_id', $authUser->id);
        //     })->count();
        //     $totalProduct = Product::count();
        //     $availableQr = 0;

        // } 
        elseif ($roleId == 3) {
            // End User - sees only their own data
            $totalUser = 0;
            $totalCompany = 0;
            $totalPaymentOrder = PaymentOrder::where('user_id', $authUser->id)->count();
            $totalQr = CropMaster::where('user_id', $authUser->id)->count();
            $totalProduct = Product::count();
            $availableQr = $authUser->available_qr;

        } else {
            // Fallback for any other role
            $totalUser = 0;
            $totalCompany = 0;
            $totalPaymentOrder = 0;
            $totalQr = 0;
            $totalProduct = 0;
            $availableQr = 0;
        }

        $shop = null;

        if (!$generaleSetting) {
            // $totalShop = Shop::count();
            $totalShop = 0;
            // $totalOrder = Order::count();
            $totalOrder = 0;
            $totalProduct = Product::count();
            $totalCategories = Category::count();
        } else {
            $shop = generaleSetting('shop');
            $totalShop = 0;
            // $totalOrder = Order::where('shop_id', $shop?->id)->count();
            $totalOrder = 0;
            $totalProduct = Product::count();
            $totalCategories = Category::count();
        }

        $orderStatuses = OrderStatus::cases();

        // $topCustomers = Customer::withCount('orders')->orderBy('orders_count', 'desc')->limit(8)->get();
        $topCustomers = 0;

        $productObject = Product::when($shop, function ($query) use ($shop) {
            return $query->where('shop_id', $shop?->id);
        });

        // $topSellingProducts = (clone $productObject)->withCount('orders')->orderBy('orders_count', 'desc')->limit(8)->get();
        $topSellingProducts = 0;

        // $topReviewProducts = (clone $productObject)->withAvg('reviews as average_rating', 'rating')->orderBy('average_rating', 'desc')->limit(8)->get();
        $topReviewProducts = 0;

        // $topShops = Shop::withCount('orders')->orderBy('orders_count', 'desc')->withAvg('reviews as average_rating', 'rating')->orderBy('average_rating', 'desc')->limit(8)->get();
        $topShops = 0;

        // $latestOrders = Order::when($shop, function ($query) use ($shop) {
        //     return $query->where('shop_id', $shop?->id);
        // })->latest('id')->limit(6)->get();

        $latestOrders = 0;

        // $topFavorites  = (clone $productObject)->whereHas('favorites')->withCount('favorites')->orderBy('favorites_count', 'desc')->limit(8)->get();
        $topFavorites = 0;

        // $pendingWithdraw = Withdraw::where('status', 'pending')->sum('amount');
        // $alreadyWithdraw = Withdraw::where('status', 'approved')->sum('amount');
        // $deniedWithdraw = Withdraw::where('status', 'denied')->sum('amount');

        $pendingWithdraw = 0;
        $alreadyWithdraw = 0;
        $deniedWithdraw = 0;

        // $totalCommission = Transaction::where('is_commission', true)->sum('amount');
        $totalCommission = 0;

        // $flashSale = FlashSaleRepository::getIncoming()->first();
        $flashSale = 0;

        // QR Selling Stats
        $sellQrListingsCount = QrTransfer::whereNull('to_company_id')->where('status', 'pending')->count();
        $latestSellListings = QrTransfer::with('fromCompany')->whereNull('to_company_id')->latest()->limit(5)->get();

        return view('admin.dashboard', compact('totalShop', 'totalPaymentOrder', 'totalOrder', 'totalCustomer', 'totalProduct', 'orderStatuses', 'topCustomers', 'topSellingProducts', 'topReviewProducts', 'topShops', 'latestOrders', 'topFavorites', 'pendingWithdraw', 'alreadyWithdraw', 'deniedWithdraw', 'totalCommission', 'totalCategories', 'flashSale', 'totalRider', 'totalUser', 'totalCompany', 'totalPaymentOrder', 'totalQr', 'availableQr', 'sellQrListingsCount', 'latestSellListings'));
    }

    public function orderStatistics()
    {
        $type = request('type');
        $date = request('date');
        $generaleSetting = generaleSetting('setting');

        $shop = $generaleSetting?->shop_type == 'single' ? generaleSetting('shop') : null;

        if ($type == 'daily') {

            $startDate = now()->startOfWeek();
            $endDate = now()->endOfWeek();

            $datesAndDays = [];

            if ($date) {
                $count = Order::when($shop, function ($query) use ($shop) {
                    return $query->where('shop_id', $shop?->id);
                })->whereDate('created_at', $date)->count();

                $labels = [\Carbon\Carbon::parse($date)->format('l')];
                $values = [$count];

                return $this->json('single day order statistics', [
                    'labels' => $labels,
                    'values' => $values,
                    'total' => array_sum($values),
                ]);
            }

            for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
                $datesAndDays[] = [
                    'date' => $date->toDateString(),
                    'label' => $date->format('l'),
                    'value' => Order::when($shop, function ($query) use ($shop) {
                        return $query->where('shop_id', $shop?->id);
                    })->whereDate('created_at', $date->toDateString())->count(),
                ];
            }

            $labels = array_column($datesAndDays, 'label');
            $values = array_column($datesAndDays, 'value');

            return $this->json('daily order statistics', [
                'labels' => $labels,
                'values' => $values,
                'total' => array_sum($values),
            ]);
        } elseif ($type == 'monthly') {
            $startDate = now()->startOfYear();
            $endDate = now()->endOfYear();

            $datesAndMonths = [];

            for ($date = $startDate; $date->lte($endDate); $date->addMonth()) {
                $datesAndMonths[] = [
                    'date' => $date->toDateString(),
                    'label' => $date->format('M'), // Get the month name
                    'value' => Order::when($shop, function ($query) use ($shop) {
                        return $query->where('shop_id', $shop?->id);
                    })->whereMonth('created_at', $date->month)
                        ->whereYear('created_at', $date->year)
                        ->count(),
                ];
            }

            $labels = array_column($datesAndMonths, 'label');
            $values = array_column($datesAndMonths, 'value');

            $total = array_sum($values);

            return $this->json('monthly order statistics', [
                'labels' => $labels,
                'values' => $values,
                'total' => $total,
            ]);
        } else {

            $datesAndYears = [];

            for ($date = now()->startOfYear(); $date->year >= now()->subYears(6)->year; $date->subYear()) {
                $datesAndYears[] = [
                    'date' => $date->toDateString(),
                    'label' => $date->format('Y'),
                    'value' => Order::when($shop, function ($query) use ($shop) {
                        return $query->where('shop_id', $shop?->id);
                    })->whereYear('created_at', $date->year)->count(),
                ];
            }

            $labels = array_column($datesAndYears, 'label');
            $values = array_column($datesAndYears, 'value');

            $total = array_sum($values);

            return $this->json('yearly order statistics', [
                'labels' => $labels,
                'values' => $values,
                'total' => $total,
            ]);
        }
    }
}
