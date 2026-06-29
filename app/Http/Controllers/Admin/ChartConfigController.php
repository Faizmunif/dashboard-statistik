<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DatasetTemplate;
use Illuminate\Support\Facades\Auth;
use App\Models\ChartConfig;
use Illuminate\Http\Request;

class ChartConfigController extends Controller
{
    public function index()
    {
        $templates = DatasetTemplate::with('chartConfigs')
            ->where(
                'dinas_id',
                Auth::user()->dinas_id
            )
            ->orderBy('nama_dataset')
            ->get();

        return view(
            'admin.chart-config.index',
            compact('templates')
        );
    }

    public function create(
        DatasetTemplate $datasetTemplate
    )
    {
        abort_unless(
            $datasetTemplate->dinas_id ==Auth::user()->dinas_id,
            403
        );

        $columns = collect(
            $datasetTemplate->kolom_template
        )->map(function ($item) {

            return [

                'key' => $item['key'],

                'label' => $item['label']

            ];

        });

        return view(
            'admin.chart-config.create',
            compact(
                'datasetTemplate',
                'columns'
            )
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'dataset_template_id' => 'required|exists:dataset_templates,id',
            'judul_chart' => 'required|string|max:255',
            'chart_type' => 'required',
            'position' => 'required',
            'sumbu_x' => 'required',
            'sumbu_y' => ['required','array','min:1',],
            'sumbu_y.*' => ['string']
        ]);

        $template = DatasetTemplate::findOrFail(
            $request->dataset_template_id
        );

        abort_unless(
            $template->dinas_id == Auth::user()->dinas_id,
            403
        );

        ChartConfig::updateOrCreate(

            [
                'dataset_template_id' => $template->id,
            ],

            [
                'judul_chart' => $request->judul_chart,
                'chart_type' => $request->chart_type,
                'position' => $request->position,
                'sumbu_x' => $request->sumbu_x,
                'sumbu_y' => $request->sumbu_y,
                'is_active' => $request->boolean('is_active'),
            ]

        );

        return redirect()
            ->route('admin.chart-config.index')
            ->with(
                'success',
                'Konfigurasi chart berhasil disimpan.'
            );
    }

    public function edit(ChartConfig $chartConfig)
    {
        $chartConfig->load('template');

        $columns = $chartConfig
            ->template
            ->kolom_template;

        return view(
            'admin.chart-config.edit',
            compact(
                'chartConfig',
                'columns'
            )
        );
    }

    public function update(
        Request $request,
        ChartConfig $chartConfig
    )
    {
        $request->validate([

            'judul_chart' => [
                'required',
                'string',
                'max:255'
            ],

            'chart_type' => [
                'required'
            ],

            'position' => [
                'required'
            ],

            'sumbu_x' => [
                'required'
            ],

            'sumbu_y' => [
                'required',
                'array',
                'min:1'
            ],

            'sumbu_y.*' => [
                'string'
            ],

        ]);

        $chartConfig->update([

            'judul_chart' => $request->judul_chart,

            'chart_type' => $request->chart_type,

            'position' => $request->position,

            'sumbu_x' => $request->sumbu_x,

            'sumbu_y' => $request->sumbu_y,

            'is_active' => $request->has('is_active'),

        ]);

        return redirect()
            ->route('admin.chart-config.index')
            ->with(
                'success',
                'Konfigurasi berhasil diperbarui.'
            );
    }
}