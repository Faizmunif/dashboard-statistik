<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Dinas;
use App\Models\DatasetTemplate;
use App\Models\DatasetTahunan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDinas = Dinas::count();

        $totalDataset = DatasetTemplate::count();

        $pendingApproval = DatasetTahunan::where(
            'status',
            'pending'
        )->count();

        // sementara masih 0
        $totalDownload = 0;

        return view(
            'super-admin.dashboard',
            compact(
                'totalDinas',
                'totalDataset',
                'pendingApproval',
                'totalDownload'
            )
        );
    }
}