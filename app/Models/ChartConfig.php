<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChartConfig extends Model
{
    protected $fillable = [

        'dataset_template_id',

        'chart_type',

        'position',

        'judul_chart',

        'sumbu_x',

        'sumbu_y',

        'is_active',

    ];

    protected $casts = [

        'sumbu_y' => 'array',

        'is_active' => 'boolean',

    ];

    public function template()
    {
        return $this->belongsTo(
            DatasetTemplate::class,
            'dataset_template_id'
        );
    }
}