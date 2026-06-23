<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\DatasetTemplate;
use App\Models\Dinas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Exports\DatasetTemplateExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;

class DatasetTemplateController extends Controller
{
    public function index()
    {
        $templates = DatasetTemplate::with('dinas')
            ->latest()
            ->get();

        return view('super-admin.dataset-template.index', compact('templates'));
    }

    public function create()
    {
        $dinas = Dinas::all();

        return view('super-admin.dataset-template.create', compact('dinas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dinas_id' => 'required|exists:dinas,id',
            'nama_dataset' => 'required|string',
            'kolom_template' => 'required|array|min:2',
        ]);

        if (count($request->kolom_template) < 2) {
            return back()
                ->withInput()
                ->withErrors([
                    'kolom_template' => 'Minimal harus ada 2 kolom dataset.'
                ]);
        }

        DatasetTemplate::create([
            'dinas_id' => $request->dinas_id,
            'created_by' => Auth::id(),
            'nama_dataset' => $request->nama_dataset,
            'deskripsi' => $request->deskripsi,
            'kolom_template' => array_values($request->kolom_template),
            'sumber_data' => $request->sumber_data,
            'is_active' => true,
        ]);

        return redirect()
            ->route('dataset-template.index')
            ->with('success', 'Template berhasil dibuat');
    }

    public function download(DatasetTemplate $datasetTemplate)
    {
        $columns = $datasetTemplate->kolom_template;

        // sanitize nama file
        $fileName = preg_replace('/[\/\\\\]/', '-', $datasetTemplate->nama_dataset);
        $fileName = str_replace(' ', '_', $fileName);
        $fileName = $fileName . '.xlsx';
        $fileName = Str::slug($datasetTemplate->nama_dataset) . '.xlsx';
        return Excel::download(
            new DatasetTemplateExport($columns),
            $fileName
        );
    }
}