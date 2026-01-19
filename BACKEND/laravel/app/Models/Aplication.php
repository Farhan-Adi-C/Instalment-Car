<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aplication extends Model
{
    public $guarded = [];

    public function instalment() {
        return $this->belongsTo(InstalmentCar::class, 'car_id');
    }
}
