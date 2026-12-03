<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Product;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'userType',
        'status',
        'password',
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
        ];
    }

    protected $appends = ['status_label'];

    /**
     * Accessor for status label
     */
    protected function statusLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->status ? 'Active' : 'InActive',
        );
    }
    public function products()
    {
        return $this->belongsToMany(Product::class, 'cart_items')
            ->withPivot(['userType', 'quantity']);
    }

    public function isAdmin()
    {
        return $this->userType === 'admin';
    }

    public function isBuyer()
    {
        return $this->userType === 'buyer';
    }

    public function isSeller()
    {
        return $this->userType === 'seller';
    }

    public function order()
    {

        return $this->belongsTo(Order::class, 'buyer_id');


    }
    public function order_item()
    {
        return $this->hasMany(OrderItem::class, 'seller_id');


    }
    public function orders()
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }
}
