<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'account_type',
        'seller_type',
        'phone',
        'is_active',
        'is_admin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'is_admin' => 'boolean',
        ];
    }

    public function companyProfile()
    {
        return $this->hasOne(CompanyProfile::class);
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function wishlistVehicles()
    {
        return $this->hasManyThrough(Vehicle::class, Wishlist::class, 'user_id', 'id', 'id', 'vehicle_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'buyer_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'seller_id');
    }

    public function getUnreadMessagesCount()
    {
        $messages = Message::where(function ($query) {
            $query->where('buyer_id', $this->id)
                ->orWhere('seller_id', $this->id);
        })
            ->where('status', '!=', 'closed')
            ->get();

        $unreadCount = 0;
        foreach ($messages as $message) {
            $unreadCount += $message->getUnreadCountForUser($this->id);
        }

        return $unreadCount;
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'seller_id');
    }

    public function givenReviews()
    {
        return $this->hasMany(Review::class, 'reviewer_id');
    }

    public function isSeller()
    {
        return $this->account_type === 'seller';
    }

    public function isBuyer()
    {
        return $this->account_type === 'buyer';
    }

    public function isCompanySeller()
    {
        return $this->account_type === 'seller' && $this->seller_type === 'company';
    }

    public function isIndividualSeller()
    {
        return $this->account_type === 'seller' && $this->seller_type === 'individual';
    }

    public function isAdmin()
    {
        return $this->is_admin;
    }

    /**
     * Get the company logo URL for API responses
     */
    public function getCompanyLogoAttribute()
    {
        if ($this->isCompanySeller() && $this->companyProfile?->logo) {
            return asset('storage/logos/'.$this->companyProfile->logo);
        }

        return null;
    }

    /**
     * Add company seller info to array output
     */
    public function toArray()
    {
        $array = parent::toArray();
        $array['is_company_seller'] = $this->isCompanySeller();
        $array['company_logo'] = $this->company_logo;

        return $array;
    }
}
