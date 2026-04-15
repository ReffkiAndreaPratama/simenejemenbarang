<?php

namespace App\Models;

// use Spatie\ActivityLog\Traits\LogsActivity; // Disabled: package not installed
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    // use LogsActivity; // Disabled: package not installed

    protected $table = 'activity_log';

    protected $fillable = [
        'log_name',
        'description',
        'subject_type',
        'subject_id',
        'causer_type',
        'causer_id',
        'properties',
        'batch_uuid',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'properties' => 'json',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the causer (user) who made the activity
     */
    public function causer()
    {
        return $this->morphTo();
    }

    /**
     * Get the subject (model) that was affected
     */
    public function subject()
    {
        return $this->morphTo();
    }
}
