<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\DatasetTahunan;
use App\Models\Dinas;
use Illuminate\Support\Facades\DB;

class MonitoringController extends Controller
{
    public function index()
    {
        $totalDataset = DatasetTahunan::count();

        $pending = DatasetTahunan::where(
            'status',
            'pending'
        )->count();

        $approved = DatasetTahunan::where(
            'status',
            'approved'
        )->count();

        $published = DatasetTahunan::where(
            'status',
            'published'
        )->count();

        $rejected = DatasetTahunan::where(
            'status',
            'rejected'
        )->count();

        /*
        |--------------------------------------------------------------------------
        | Dataset per Dinas
        |--------------------------------------------------------------------------
        */

        $datasetPerDinas = Dinas::leftJoin(
            'dataset_templates',
            'dinas.id',
            '=',
            'dataset_templates.dinas_id'
        )
        ->leftJoin(
            'dataset_tahunans',
            'dataset_templates.id',
            '=',
            'dataset_tahunans.dataset_template_id'
        )
        ->select(
            'dinas.nama_dinas',
            DB::raw('COUNT(dataset_tahunans.id) as total')
        )
        ->groupBy(
            'dinas.id',
            'dinas.nama_dinas'
        )
        ->orderByDesc('total')
        ->get();

        /*
        |--------------------------------------------------------------------------
        | Upload per Tahun
        |--------------------------------------------------------------------------
        */

        $uploadPerTahun = DatasetTahunan::select(
                'tahun',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('tahun')
            ->orderBy('tahun')
            ->get();

        $tahunLabels = $uploadPerTahun
            ->pluck('tahun');

        $tahunTotals = $uploadPerTahun
            ->pluck('total');

        $labels = $datasetPerDinas
            ->pluck('nama_dinas');

        $totals = $datasetPerDinas
            ->pluck('total');

        $statusLabels = [
            'Pending',
            'Approved',
            'Published',
            'Rejected',
        ];

        $statusData = [
            $pending,
            $approved,
            $published,
            $rejected,
        ];

        return view(
            'super-admin.monitoring.index',
            compact(
                'totalDataset',
                'pending',
                'approved',
                'published',
                'rejected',
                'datasetPerDinas',
                'labels',
                'totals',
                'statusLabels',
                'statusData',
                'tahunLabels',
                'tahunTotals'
            )
        );
    }
}