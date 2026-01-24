<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'reason',
        'seller_name',
        'report_details',
        'listing_id',
        'listing_issue',
        'payment_topic',
        'payment_details',
        'vehicle_make_model',
        'features_requested',
        'subject',
        'other_details',
        'company_name',
        'partnership_type',
        'marketing_message',
        'user_id',
        'user_name',
        'user_email',
        'user_phone',
        'use_different_info',
        'message',
    ];

    protected $casts = [
        'use_different_info' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}