<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstalmentCar extends Model
{
public $guarded = [];


    public function available_month() {
        return $this->hasMany(CarMonth::class, 'car_id');
    }

    public function application(){
        return $this->hasOne(Aplication::class, 'car_id');
    }
}
