<?php

namespace App\Models\Package;

use Illuminate\Database\Eloquent\Model;
use App\Models\Package\Feature;

class PackageFeature extends Model
{
    protected $fillable = ['package_id', 'feature_id', 'value'];

    public function feature()
    {
        return $this->belongsTo(Feature::class);
    }
}
