<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DatasetTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DatasetTahunan;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Models\DatasetIsi;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
// use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DatasetTahunanController extends Controller
{
    public function index()
    {
        $dataTahunan = DatasetTahunan::with([
                'template',
                'datasetIsis'
            ])
            ->whereHas('template', function ($query) {

                $query->where(
                    'dinas_id',
                    Auth::user()->dinas_id
                );
            })
            ->latest()
            ->get();

        return view(
            'admin.dataset-tahunan.index',
            compact('dataTahunan')
        );
    }

    public function create()
    {
        $templates = DatasetTemplate::where(
            'dinas_id',
            Auth::user()->dinas_id
        )
        ->where('is_active', true)
        ->orderBy('nama_dataset')
        ->get();

        return view(
            'admin.dataset-tahunan.create',
            compact('templates')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'dataset_template_id' => [
                'required',
                'exists:dataset_templates,id'
            ],
            'tahun' => [
                'required',
                'digits:4'
            ],
            'file_excel' => [
                'required',
                'file',
                'mimes:xlsx,xls'
            ],
        ]);

        $template = DatasetTemplate::findOrFail(
            $request->dataset_template_id
        );

        /*
        |--------------------------------------------------
        | Keamanan
        |--------------------------------------------------
        */

        if (
            $template->dinas_id !== Auth::user()->dinas_id
        ) {
            abort(403);
        }

        /*
        |--------------------------------------------------
        | Cek dataset tahun yang sama
        |--------------------------------------------------
        */

        $existing = DatasetTahunan::where(
            'dataset_template_id',
            $request->dataset_template_id
        )
        ->where(
            'tahun',
            $request->tahun
        )
        ->first();

        if (
            $existing &&
            $existing->status !== 'rejected'
        ) {

            return back()
                ->withInput()
                ->withErrors([
                    'tahun' =>
                    'Data tahun tersebut sudah pernah diupload.'
                ]);

        }

        /*
        |--------------------------------------------------
        | Simpan file excel asli
        |--------------------------------------------------
        */

        $path = $request
            ->file('file_excel')
            ->store(
                'dataset-tahunan',
                'public'
            );

        /*
        |--------------------------------------------------
        | Validasi Header Excel
        |--------------------------------------------------
        */

        $spreadsheet = IOFactory::load(
            $request->file('file_excel')->getPathname()
        );

        $worksheet = $spreadsheet->getActiveSheet();

        $highestColumn = $worksheet->getHighestColumn();

        $headerRow = $worksheet->rangeToArray(
            "A1:{$highestColumn}1",
            null,
            true,
            true,
            true
        );

        $uploadedHeaders = array_values(
            $headerRow[1]
        );

        $uploadedHeaders = array_filter(
            $uploadedHeaders,
            fn($item) => trim((string)$item) !== ''
        );

        $uploadedHeaders = array_values(
            $uploadedHeaders
        );

        $uploadedHeaders = array_map(
            fn($item) => trim((string)$item),
            $uploadedHeaders
        );

        $templateHeaders = array_map(
            fn($item) => trim($item['label']),
            $template->kolom_template
        );
        // dd([
        //     'excel' => $uploadedHeaders,
        //     'template' => $templateHeaders,
        // ]);
        
        if ($uploadedHeaders !== $templateHeaders) {

            return back()
                ->withInput()
                ->withErrors([
                    'file_excel' =>
                    'Format kolom Excel tidak sesuai.'
                ]);
        }
        /*
        |--------------------------------------------------
        | Simpan / Update Dataset Tahunan
        |--------------------------------------------------
        */

        if (
            $existing &&
            $existing->status === 'rejected'
        ) {

            /*
            |------------------------------------------
            | Hapus seluruh isi dataset lama
            |------------------------------------------
            */

            $existing->datasetIsis()->delete();

            /*
            |------------------------------------------
            | Hapus file excel lama
            |------------------------------------------
            */

            if (
                $existing->file_excel_path &&
                Storage::disk('public')->exists(
                    $existing->file_excel_path
                )
            ) {

                Storage::disk('public')->delete(
                    $existing->file_excel_path
                );

            }
            /*
            |------------------------------------------
            | Update dataset
            |------------------------------------------
            */

            $existing->update([

                'uploaded_by' => Auth::id(),

                'file_excel_path' => $path,

                'status' => 'pending',

                'catatan_reviewer' => null,

                'reviewed_by' => null,

                'reviewed_at' => null,

                'published_at' => null,

            ]);

            $datasetTahunan = $existing;

        } else {

            $datasetTahunan = DatasetTahunan::create([

                'dataset_template_id' =>
                    $request->dataset_template_id,

                'uploaded_by' =>
                    Auth::id(),

                'tahun' =>
                    $request->tahun,

                'file_excel_path' =>
                    $path,

                'status' =>
                    'pending',

            ]);

        }

        /*
        |--------------------------------------------------------------------------
        | Ambil seluruh data excel
        |--------------------------------------------------------------------------
        */

        $rows = $worksheet->toArray();

            // hapus header
            array_shift($rows);

            $keys = array_column(
                $template->kolom_template,
                'key'
            );

            foreach ($rows as $index => $row) {

                // skip baris kosong
                if (
                    collect($row)
                        ->filter(
                            fn($v) =>
                            $v !== null &&
                            $v !== ''
                        )
                        ->isEmpty()
                ) {
                    continue;
                }

                $rowData = [];

                foreach ($keys as $keyIndex => $key) {

                    $rowData[$key] =
                        $row[$keyIndex] ?? null;
                }

                DatasetIsi::create([
                    'dataset_tahunan_id' =>
                        $datasetTahunan->id,

                    'row_data' =>
                        $rowData,

                    'urutan' =>
                        $index + 1,
                ]);
            }

            return redirect()
                ->route('admin.upload-data.create')
                ->with(
                    'success',
                    'File berhasil diupload.'
                );
        }

    public function download(
        DatasetTahunan $datasetTahunan
    )
    {
        $path = storage_path(
            'app/public/' .
            $datasetTahunan->file_excel_path
        );

        $fileName =
            Str::slug($datasetTahunan->template->nama_dataset)
            . '_'
            . $datasetTahunan->tahun
            . '.xlsx';

        return response()->download(
            $path,
            $fileName
        );
    }

    public function destroy(DatasetTahunan $datasetTahunan)
    {
        // hapus file excel
        if (
            $datasetTahunan->file_excel_path &&
            Storage::disk('public')->exists(
                $datasetTahunan->file_excel_path
            )
        ) {
            Storage::disk('public')->delete(
                $datasetTahunan->file_excel_path
            );
        }

        // hapus isi dataset
        $datasetTahunan
            ->datasetIsis()
            ->delete();

        // hapus dataset utama
        $datasetTahunan->delete();

        return redirect()
            ->route('admin.dataset-tahunan.index')
            ->with(
                'success',
                'Dataset berhasil dihapus.'
            );
    }

    public function show(
        DatasetTahunan $datasetTahunan
    )
    {
        $datasetTahunan->load([
            'template',
            'datasetIsis',
            'reviewer',
        ]);

        return view(
            'admin.dataset-tahunan.show',
            compact('datasetTahunan')
        );
    }
}