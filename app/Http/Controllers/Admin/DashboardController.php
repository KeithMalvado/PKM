<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fertilizer;
use App\Models\PurchaseRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $statistics = [
            'total_fertilizers' => Fertilizer::count(),
            'total_farmers' => User::where('role', 'petani')->count(),
            'pending_requests' => PurchaseRequest::where('status', 'pending')->count(),
        ];

        // Get fertilizer transaction data for chart
        $fertilizerTransactions = Fertilizer::leftJoin('stock_transactions', 'fertilizers.id', '=', 'stock_transactions.fertilizer_id')
            ->select(
                'fertilizers.name',
                DB::raw('COALESCE(SUM(CASE WHEN stock_transactions.type = "in" THEN stock_transactions.quantity END), 0) as incoming_stock'),
                DB::raw('COALESCE(ABS(SUM(CASE WHEN stock_transactions.type = "out" THEN stock_transactions.quantity END)), 0) as outgoing_stock')
            )
            ->groupBy('fertilizers.id', 'fertilizers.name')
            ->get();

        return view('admin.dashboard', compact('statistics', 'fertilizerTransactions'));
    }
}