<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DatasetTemplate;
use Illuminate\Support\Facades\Auth;
use App\Exports\DatasetTemplateExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;

class DatasetTemplateAdmin extends Controller
{
    public function index()
    {
        $templates = DatasetTemplate::where(
                'dinas_id',
                Auth::user()->dinas_id
            )
            ->latest()
            ->get();

        return view(
            'admin.dataset-template.index',
            compact('templates')
        );
    }

    public function download(DatasetTemplate $datasetTemplate)
    {
        if (
            $datasetTemplate->dinas_id !== Auth::user()->dinas_id
        ) {
            abort(403);
        }

        $columns = $datasetTemplate->kolom_template;

        $fileName = Str::slug(
            $datasetTemplate->nama_dataset
        ) . '.xlsx';

        return Excel::download(
            new DatasetTemplateExport($columns),
            $fileName
        );
    }
}