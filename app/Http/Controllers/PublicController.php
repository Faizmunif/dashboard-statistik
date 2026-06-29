<?php

namespace App\Http\Controllers;

use App\Models\DatasetTahunan;
use App\Models\DatasetTemplate;
use App\Models\Dinas;
use Illuminate\Support\Facades\DB;


class PublicController extends Controller
{
    public function index()
    {
        $query = DatasetTahunan::with([
            'template.chartConfigs',
            'template.dinas',
            'datasetIsis'
        ])
        ->where('status', 'published');

        /*
        |--------------------------------------------------------------------------
        | Filter Keyword
        |--------------------------------------------------------------------------
        */

        if (request()->filled('keyword')) {

            $keyword = request('keyword');

            $query->whereHas('template', function ($q) use ($keyword) {

                $q->where('nama_dataset', 'like', "%{$keyword}%")
                  ->orWhere('deskripsi', 'like', "%{$keyword}%");

            });

        }

        /*
        |--------------------------------------------------------------------------
        | Filter Dinas
        |--------------------------------------------------------------------------
        */

        if (request()->filled('dinas')) {

            $query->whereHas('template', function ($q) {

                $q->where(
                    'dinas_id',
                    request('dinas')
                );

            });

        }

        $datasets = $query
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $dinas = Dinas::where('is_active', true)
            ->orderBy('nama_dinas')
            ->get();

        $totalDataset = DatasetTemplate::count();

        $totalDinas = Dinas::where('is_active', true)->count();

        $totalPublished = DatasetTahunan::where(
            'status',
            'published'
        )->count();

        $latestDatasets = DatasetTahunan::with([
            'template.dinas'
        ])
        ->where('status', 'published')
        ->latest('published_at')
        ->take(6)
        ->get();

        $topDinas = DB::table('dataset_tahunans')
        ->join(
            'dataset_templates',
            'dataset_tahunans.dataset_template_id',
            '=',
            'dataset_templates.id'
        )
        ->join(
            'dinas',
            'dataset_templates.dinas_id',
            '=',
            'dinas.id'
        )
        ->where('dataset_tahunans.status', 'published')
        ->select(
            'dinas.nama_dinas',
            DB::raw('COUNT(dataset_tahunans.id) as total_dataset')
        )
        ->groupBy('dinas.id', 'dinas.nama_dinas')
        ->orderByDesc('total_dataset')
        ->limit(5)
        ->get();
        
        return view(
            'public.index',
            compact(
                'datasets',
                'dinas',
                'totalDataset',
                'totalDinas',
                'totalPublished',
                'latestDatasets',
                'topDinas'
            )
        );
    }

    public function show(DatasetTahunan $datasetTahunan)
    {
        $datasetTahunan->load([
            'template.dinas',
            'template.chartConfigs',
            'datasetIsis'
        ]);

        // Ambil konfigurasi chart yang aktif
        $chartConfig = $datasetTahunan
            ->template
            ->chartConfigs
            ->where('is_active', true)
            ->first();

        return view(
            'public.show',
            compact(
                'datasetTahunan',
                'chartConfig'
            )
        );
    }
}