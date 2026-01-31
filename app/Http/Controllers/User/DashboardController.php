<?php

namespace App\Http\Controllers\User;

use App\Models\TopUp;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Mutation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display home dashboard
     */
    public function home()
    {
        $user = Auth::user();

        // Calculate balance dari saldo user
        $balance = $user->saldo ?? 0;

        // Get recent top ups
        $recentTopUps = TopUp::where('user_id', $user->id)
            ->where('payment_status', 'success')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Get active ads count (ads account dari order yang sudah paid atau process)
        $activeAdsCount = OrderDetail::whereHas('order', function ($query) use ($user) {
            $query->where('user_id', $user->id)
                ->whereIn('status', ['paid', 'process']);
        })
            ->where('item_name', 'like', 'Ads Account%')
            ->sum('quantity');

        // Get low balance ads (ads account yang durasinya tersisa kurang dari 30 hari)
        $lowBalanceAds = OrderDetail::whereHas('order', function ($query) use ($user) {
            $query->where('user_id', $user->id)
                ->whereIn('status', ['paid', 'process'])
                ->where(function ($q) {
                    $q->where('expired_at', '<=', Carbon::now()->addDays(30))
                        ->where('expired_at', '>', Carbon::now());
                });
        })
            ->where('item_name', 'like', 'Ads Account%')
            ->sum('quantity');

        // Get almost expired ads (ads account yang akan expired dalam 7 hari)
        $almostExpiredAds = OrderDetail::whereHas('order', function ($query) use ($user) {
            $query->where('user_id', $user->id)
                ->whereIn('status', ['paid', 'process'])
                ->where(function ($q) {
                    $q->where('expired_at', '<=', Carbon::now()->addDays(7))
                        ->where('expired_at', '>', Carbon::now());
                });
        })
            ->where('item_name', 'like', 'Ads Account%')
            ->sum('quantity');

        // Get total spending (topup success + order yang sudah paid)
        // $totalTopUp = TopUp::where('user_id', $user->id)
        //     ->where('payment_status', 'success')
        //     ->sum('amount');

        // $totalOrder = Order::where('user_id', $user->id)
        //     ->where('status', 'paid')
        //     ->with('details')
        //     ->get()
        //     ->sum(function ($order) {
        //         return $order->details->sum('total_price');
        //     });

        $totalMutation = Mutation::where('user_id', $user->id)
            ->where('type', 'debit')
            ->sum('amount');

        $totalSpending = $totalMutation;

        return view('user.dashboard.home', compact(
            'user',
            'balance',
            'recentTopUps',
            'activeAdsCount',
            'lowBalanceAds',
            'almostExpiredAds',
            'totalSpending'
        ));
    }

    /**
     * Display account page
     */
    public function account()
    {
        $user = Auth::user();
        return view('user.dashboard.account', compact('user'));
    }

    /**
     * Display transaction page
     */
    public function transaction()
    {
        $user = Auth::user();
        return view('user.transaction.index', compact('user'));
    }



    /**
     * Display buy ads page
     */
    public function buyAds()
    {
        $user = Auth::user();

        // Get active products for ads account
        $products = \App\Models\Product::where('status', 'active')->get();

        return view('user.buyads', compact('user', 'products'));
    }
}
