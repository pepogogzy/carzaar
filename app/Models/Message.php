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

    public function latestReply()
    {
        return $this->hasOne(MessageReply::class)->latest();
    }

    public function unreadReplies()
    {
        return $this->hasMany(MessageReply::class)->where('is_read', false);
    }

    public function getLatestMessageContent()
    {
        if ($this->latestReply) {
            return $this->latestReply->reply;
        }

        return $this->message;
    }

    public function getLatestMessageTimestamp()
    {
        if ($this->latestReply) {
            return $this->latestReply->created_at;
        }

        return $this->created_at;
    }

    public function getLatestMessageUser()
    {
        if ($this->latestReply) {
            return $this->latestReply->user;
        }

        return $this->buyer;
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

    public function hasUnreadRepliesForUser($userId)
    {
        return $this->replies()
            ->where('user_id', '!=', $userId)
            ->where('is_read', false)
            ->exists();
    }

    public function statusBadgeFor(int $userId): array
    {
        $currentUserIsSender = $userId === $this->buyer_id;

        $displayStatus = 'replied';
        $statusClass = 'bg-blue-900 text-blue-200';

        if ($currentUserIsSender && $this->status === 'new') {
            $displayStatus = 'sent';
            $statusClass = 'bg-green-900 text-green-200';
        } elseif ($this->hasUnreadRepliesForUser($userId)) {
            $displayStatus = 'unread';
            $statusClass = 'bg-red-900 text-red-200';
        } elseif ($this->status === 'new') {
            $displayStatus = 'new';
            $statusClass = 'bg-yellow-900 text-yellow-200';
        } elseif ($this->status === 'closed') {
            $displayStatus = 'closed';
            $statusClass = 'bg-gray-900 text-gray-400';
        }

        return [$displayStatus, $statusClass];
    }

}
