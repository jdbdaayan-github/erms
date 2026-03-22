<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Access extends Model
{
    protected $table = "accesses";
    protected $primaryKey = "access_id";
    protected $fillable = ["access_name", "access_desc", "created_by", "updated_by", "deleted"];

    public function users()
{
    // Assuming your users table has an 'access_id' foreign key
    return $this->hasMany(User::class, 'access_id', 'access_id'); 
}

    public function creator()
{
    return $this->belongsTo(User::class, 'created_by', 'user_id');
}
}
