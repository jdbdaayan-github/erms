<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Office extends Model
{
    protected $table = "offices";
    protected $primaryKey = "office_id";
    protected $fillable = ["office_code","office_name","region_id", "created_by","updated_by", "deleted"];

    public function region(){
        return $this->belongsTo(Region::class, "region_id", "region_id");
    }
}
