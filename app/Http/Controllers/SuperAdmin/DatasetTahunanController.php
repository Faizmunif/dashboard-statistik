<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\DatasetTahunan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DatasetTahunanController extends Controller
{
    public function index()
    {
        $datasets = DatasetTahunan::with([
            'template.dinas',
            'uploader'
        ])
        ->latest()
        ->get();

        return view(
            'super-admin.dataset-tahunan.index',
            compact('datasets')
        );
    }

    public function show(
        DatasetTahunan $datasetTahunan
    )
    {
        $datasetTahunan->load([
            'template.dinas',
            'datasetIsis',
            'uploader',
        ]);

        return view(
            'super-admin.dataset-tahunan.show',
            compact('datasetTahunan')
        );
    }       

    public function approve(
        DatasetTahunan $datasetTahunan
    )
    {
        if ($datasetTahunan->status !== 'pending') {

            return back()->with(
                'error',
                'Hanya dataset Pending yang dapat disetujui.'
            );

        }

        $datasetTahunan->update([
            'status' => 'approved',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'catatan_reviewer' => null,
        ]);

        return redirect()
            ->route(
                'dataset-tahunan.show',
                $datasetTahunan
            )
            ->with(
                'success',
                'Dataset berhasil disetujui.'
            );
    }

    public function reject(
        Request $request,
        DatasetTahunan $datasetTahunan
    )
    {
        if ($datasetTahunan->status !== 'pending') {

            return back()->with(
                'error',
                'Hanya dataset Pending yang dapat ditolak.'
            );

        }
        $request->validate([
            'catatan_reviewer' =>
                'required|string|max:1000',
        ]);

        $datasetTahunan->update([
            'status' => 'rejected',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
            'catatan_reviewer' =>
                $request->catatan_reviewer,
        ]);

        return redirect()
            ->route(
                'dataset-tahunan.show',
                $datasetTahunan
            )
            ->with(
                'success',
                'Dataset berhasil ditolak.'
            );
    }   

    public function publish(
        DatasetTahunan $datasetTahunan
    )
    {
        /*
        |--------------------------------------------------
        | Hanya dataset Approved yang boleh dipublish
        |--------------------------------------------------
        */

        if ($datasetTahunan->status !== 'approved') {

            return back()->with(
                'error',
                'Hanya dataset berstatus Approved yang dapat dipublish.'
            );

        }

        /*
        |--------------------------------------------------
        | Ubah status menjadi Published
        |--------------------------------------------------
        */

        $datasetTahunan->update([

            'status' => 'published',

            'published_at' => now(),

        ]);

        return redirect()
            ->route(
                'dataset-tahunan.show',
                $datasetTahunan
            )
            ->with(
                'success',
                'Dataset berhasil dipublish.'
            );
    }
}