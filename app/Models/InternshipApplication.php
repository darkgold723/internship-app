<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternshipApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_name',
        'position',
        'state',
        'apply_date',
        'remarks',
        'status',
        'reject_reason'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}