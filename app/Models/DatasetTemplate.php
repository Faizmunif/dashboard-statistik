<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\ChartConfig;

class DatasetTemplate extends Model
{
    protected $fillable = [
        'dinas_id',
        'created_by',
        'nama_dataset',
        'deskripsi',
        'kolom_template',
        'template_file_path',
        'sumber_data',
        'is_active'
    ];

    protected $casts = [
        'kolom_template' => 'array',
        'is_active' => 'boolean'
    ];

    public function dinas()
    {
        return $this->belongsTo(Dinas::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function tahunans()
    {
        return $this->hasMany(DatasetTahunan::class);
    }

    public function chartConfigs()
    {
        return $this->hasMany(
            ChartConfig::class,
            'dataset_template_id'
        );
    }
}