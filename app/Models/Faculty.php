<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    use HasFactory;

    protected $fillable = ['institution_id','name','description','image'];

    public function institutions()
    {
        return $this->belongsToMany(
            Institution::class,
            'institution_faculty'
        );
    }

    public function departments()
    {
        return $this->hasMany(Department::class);
    }
}