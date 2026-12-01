<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrackingEvent extends Model
{
    use HasFactory;

    protected $table = 'tracking_events';

    protected $guarded = ['id'];

    public function setEventTypeAttribute($value)
    {
        $this->attributes['event_type'] = $value;
        $this->attributes['status'] = $value;
    }

    public function setStatusAttribute($value)
    {
        $this->attributes['status'] = $value;
        $this->attributes['event_type'] = $value;
    }

    public function getEventTypeAttribute($value)
    {
        return $value ?? ($this->attributes['status'] ?? null);
    }

    public function getStatusAttribute($value)
    {
        return $value ?? ($this->attributes['event_type'] ?? null);
    }

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}