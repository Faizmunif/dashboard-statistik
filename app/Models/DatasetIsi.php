<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\Factories\HasFactory;

class DatasetIsi extends Model
{
    protected $fillable = [
        'dataset_tahunan_id',
        'row_data',
        'urutan'
    ];

    protected $casts = [
        'row_data' => 'array'
    ];

    public function datasetTahunan()
    {
        return $this->belongsTo(DatasetTahunan::class);
    }
}