<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;


class Dinas extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_dinas',
        'deskripsi',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function datasetTemplates()
    {
        return $this->hasMany(DatasetTemplate::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}