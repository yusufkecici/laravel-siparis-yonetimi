<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Şube ana panelini, son siparişlerle birlikte gösterir.
     */
    public function index()
    {
        // Giriş yapmış şubeye ait son 5 siparişi çekiyoruz.
        $recentOrders = Order::where('branch_id', Auth::user()->branch_id)
                             ->latest()
                             ->take(5)
                             ->get();
                             
        return view('branch.dashboard.index', compact('recentOrders'));
    }
}