<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lib_Record_Series extends Model
{
    protected $primaryKey = 'series_id';
    protected $table = "lib_record_series";
    protected $fillable = ['series_name', 'class_id', 'deleted', 'created_by', 'modified_by'];

    public function classification(){
        return $this->belongsTo(Lib_Record_Series::class,'class_id','class_id');
    }
}
