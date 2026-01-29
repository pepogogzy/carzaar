<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'buyer_id',
        'seller_id',
        'message',
        'status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function replies()
    {
        return $this->hasMany(MessageReply::class);
    }

    public function unreadReplies()
    {
        return $this->hasMany(MessageReply::class)->where('is_read', false);
    }

    public function getUnreadCountForUser($userId)
    {
        return $this->replies()
            ->where('user_id', '!=', $userId)
            ->where('is_read', false)
            ->count();
    }

    public function markRepliesAsReadForUser($userId)
    {
        $this->replies()
            ->where('user_id', '!=', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }
}
