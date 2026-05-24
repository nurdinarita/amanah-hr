<?php

namespace App\Models\Package;

use Illuminate\Database\Eloquent\Model;
use App\Models\Package\Feature;

class Package extends Model
{
    protected $guarded = [];

    public function features()
    {
        return $this->belongsToMany(Feature::class, 'package_features');
    }
}
