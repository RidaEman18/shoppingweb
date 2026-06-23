<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total_amount',
        'status',
        'full_name',
        'address',
        'email',
        'work_phone',
        'cell_phone',
        'dob',
        'category_remarks',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'dob' => 'date',
    ];

    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
