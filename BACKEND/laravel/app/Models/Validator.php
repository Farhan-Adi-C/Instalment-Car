<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Validator extends Model
{

public $guarded = [];

    public function validation() {
        return $this->hasMany(Validation::class);
    }
}
