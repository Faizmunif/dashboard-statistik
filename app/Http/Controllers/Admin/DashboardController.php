<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DatasetTemplate;
use App\Models\DatasetTahunan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $dinasId = Auth::user()->dinas_id;

        $totalDataset = DatasetTemplate::where(
            'dinas_id',
            $dinasId
        )->count();

        $totalDataTahunan = DatasetTahunan::whereHas(
            'datasetTemplate',
            function ($query) use ($dinasId) {
                $query->where('dinas_id', $dinasId);
            }
        )->count();

        $latestDatasets = DatasetTemplate::where(
            'dinas_id',
            $dinasId
        )
        ->latest()
        ->take(5)
        ->get();

        return view(
            'admin.dashboard',
            compact(
                'totalDataset',
                'totalDataTahunan',
                'latestDatasets'
            )
        );
    }
}