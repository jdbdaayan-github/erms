<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    protected $table = "regions";
    protected $primaryKey = "region_id";
    protected $fillable = ["region_code", "region_name", "created_by","updated_by","deleted"];

    public function offices()
{
    // I-link natin ang Region sa Office gamit ang region_id
    return $this->hasMany(Office::class, 'region_id', 'region_id');
}
}
