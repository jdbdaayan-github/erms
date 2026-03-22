<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lib_Classification extends Model
{
    protected $table = "lib_classifications";
    protected $primaryKey = 'class_id';
    protected $fillable = ['class_code', 'class_name', 'class_desc', 'deleted'];

    public function series(){
        return $this->hasMany(Lib_Record_Series::class,'class_id', 'class_id');
    }
}
