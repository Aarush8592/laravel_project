<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class batman extends Model
{
    protected $fillable=['name','skill','bio','special_weapon_id'];
    /** @use HasFactory<\Database\Factories\BatmanFactory> */
    use HasFactory;
    public function specialWeapon(){
        return $this->belongsTo(SpecialWeapon::class);
    }
}
