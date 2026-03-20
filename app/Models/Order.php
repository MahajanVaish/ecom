<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
 protected $fillable = [
    'name',
    'email',
    'phone',
    'address',
    'country_id',
    'state_id',
    'city_id',
    'gender',
    'hobbbies',
    'total_amount', 
    'status'
];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function city()
    {
        return $this->belongsTo(Cities::class);
    }
}
