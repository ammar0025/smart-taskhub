<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Attachment extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'filename',
        'original_name',
        'mime_type',
        'size',
        'path',
        'attachable_type',
        'attachable_id',
        'user_id',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['filename', 'original_name'])
            ->dontSubmitEmptyLogs();
    }

    // Relationships
    public function attachable()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper methods
    public function getSizeInKb(): float
    {
        return round($this->size / 1024, 2);
    }

    public function getSizeInMb(): float
    {
        return round($this->size / (1024 * 1024), 2);
    }
}

