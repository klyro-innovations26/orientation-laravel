<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;

    protected $fillable = ['institution_id','name','description','image'];

    public function institutions()
    {
        return $this->belongsToMany(
            Institution::class,
            'institution_section'
        );
    }

    public function filieres()
    {
        return $this->hasMany(Filiere::class);
    }
}