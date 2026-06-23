<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\Factories\HasFactory;

class ChartConfig extends Model
{
    protected $fillable = [
        'dataset_template_id',
        'chart_type',
        'position',
        'judul_chart',
        'sumbu_x',
        'sumbu_y'
    ];

    public function template()
    {
        return $this->belongsTo(DatasetTemplate::class, 'dataset_template_id');
    }
}