<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaseExtension extends Model
{
    use HasFactory;

    protected $fillable = [
        'lease_id',
        'old_end_date',
        'new_end_date',
        'reason',
        'created_by',
    ];

    protected $casts = [
        'old_end_date' => 'date',
        'new_end_date' => 'date',
    ];

    public function lease()
    {
        return $this->belongsTo(Lease::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
