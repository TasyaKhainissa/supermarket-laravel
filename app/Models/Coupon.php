<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'type', 'value', 'min_order', 'max_usage',
        'used', 'valid_from', 'valid_until', 'is_active'
    ];

    public function isValid()
    {
        $today = now()->toDateString();

        return $this->is_active &&
            ($this->valid_from == null || $this->valid_from <= $today) &&
            ($this->valid_until == null || $this->valid_until >= $today) &&
            ($this->max_usage == null || $this->used < $this->max_usage);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

}
