<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DatasetTahunan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | Card Statistik
        |--------------------------------------------------------------------------
        */

        $totalDataset = DatasetTahunan::where(
            'uploaded_by',
            $user->id
        )->count();

        $pending = DatasetTahunan::where(
            'uploaded_by',
            $user->id
        )
        ->where(
            'status',
            'pending'
        )
        ->count();

        $published = DatasetTahunan::where(
            'uploaded_by',
            $user->id
        )
        ->where(
            'status',
            'published'
        )
        ->count();

        $rejected = DatasetTahunan::where(
            'uploaded_by',
            $user->id
        )
        ->where(
            'status',
            'rejected'
        )
        ->count();

        /*
        |--------------------------------------------------------------------------
        | Dataset Saya per Tahun
        |--------------------------------------------------------------------------
        */

        $datasetPerTahun = DatasetTahunan::where(
                'uploaded_by',
                $user->id
            )
            ->select(
                'tahun',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('tahun')
            ->orderBy('tahun')
            ->get();

        $tahunLabels = $datasetPerTahun
            ->pluck('tahun');

        $tahunTotals = $datasetPerTahun
            ->pluck('total');

        /*
        |--------------------------------------------------------------------------
        | Upload Terakhir Saya
        |--------------------------------------------------------------------------
        */

        $uploadTerbaru = DatasetTahunan::with('template')
            ->where(
                'uploaded_by',
                $user->id
            )
            ->latest()
            ->take(5)
            ->get();
            
        return view(
            'admin.dashboard',
            compact(
                'totalDataset',
                'pending',
                'published',
                'rejected',
                'tahunLabels',
                'tahunTotals',
                'uploadTerbaru'
            )
        );
    }
}