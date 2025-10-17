<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Raporlama filtre formunu gösterir.
     */
    public function index()
    {
        $branches = Branch::orderBy('name')->get();
        return view('admin.reports.index', compact('branches'));
    }

    /**
     * Filtrelenmiş sipariş verilerini PDF olarak indirir.
     */
    public function downloadPDF(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'branch_id' => 'nullable|exists:branches,id',
        ]);

        $query = Order::with(['branch', 'products']);

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        $orders = $query->latest()->get();

        $pdf = Pdf::loadView('pdf.order-report', compact('orders', 'request'));
        
        return $pdf->download('siparis-raporu-'.now()->format('d-m-Y').'.pdf');
    }
}