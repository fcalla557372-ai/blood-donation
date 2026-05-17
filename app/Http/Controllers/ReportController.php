<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blood;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        $total = Blood::count();
        $available = Blood::where('status', 'available')->sum('quantity');
        $used = Blood::where('status', 'used')->sum('quantity');
        $expired = Blood::where('status', 'expired')->sum('quantity');

        $byType = Blood::selectRaw(
            'blood_type,
             sum(quantity) as total,
             sum(case when status = ? then quantity else 0 end) as available,
             sum(case when status = ? then quantity else 0 end) as used,
             sum(case when status = ? then quantity else 0 end) as expired',
            ['available', 'used', 'expired']
        )
        ->groupBy('blood_type')
        ->get();

        return view('reports.index', compact('total', 'available', 'used', 'expired', 'byType'));
    }

    public function exportPdf() {
        $bloods = Blood::all();
        $pdf = Pdf::loadView('reports.pdf', compact('bloods'));
        return $pdf->download('blood-report.pdf');
    }
}