<?php

namespace App\Models\Package;

use Illuminate\Database\Eloquent\Model;
use App\Models\Package\Package;

class Feature extends Model
{
    protected $guarded = [];

    public function packages()
    {
        return $this->belongsToMany(Package::class, 'package_features');
    }
}
