<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecialWeapon extends Model
{
    protected $fillable=['name','description','damage'];
    /** @use HasFactory<\Database\Factories\SpecialWeaponFactory> */
    use HasFactory;
    public function batman(){
        return $this->hasMany(Batman::class);
    }
}
