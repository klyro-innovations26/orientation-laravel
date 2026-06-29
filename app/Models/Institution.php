<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Institution extends Model
{
    use HasFactory;

    protected $fillable = [
        'name','description','address','website','image','highlights','type'
    ];

    public function faculties()
    {
        return $this->belongsToMany(
            Faculty::class,
            'institution_faculty'
        );
    }

    public function sections()
    {
        return $this->belongsToMany(
            Section::class,
            'institution_section'
        );
    }
}
