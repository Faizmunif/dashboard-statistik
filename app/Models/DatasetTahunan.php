<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\Factories\HasFactory;

class DatasetTahunan extends Model
{
    protected $fillable = [
        'dataset_template_id',
        'uploaded_by',
        'tahun',
        'file_excel_path',
        'status',
        'catatan_reviewer',
        'reviewed_by',
        'reviewed_at',
        'published_at'
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'published_at' => 'datetime'
    ];

    public function template()
    {
        return $this->belongsTo(DatasetTemplate::class, 'dataset_template_id');
    }

    public function datasetIsis()
    {
        return $this->hasMany(DatasetIsi::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function rows()
    {
        return $this->hasMany(DatasetIsi::class, 'dataset_tahunan_id');
    }

    public function datasetTemplate()
    {
        return $this->belongsTo(DatasetTemplate::class);
    }
}