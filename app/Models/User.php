<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'dinas_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function datasetTemplates()
    {
        return $this->hasMany(DatasetTemplate::class, 'created_by');
    }

    public function uploadedDatasets()
    {
        return $this->hasMany(DatasetTahunan::class, 'uploaded_by');
    }

    public function reviewedDatasets()
    {
        return $this->hasMany(
            DatasetTahunan::class,
            'reviewed_by'
        );
    }

    public function dinas()
    {
        return $this->belongsTo(Dinas::class);
    }
}