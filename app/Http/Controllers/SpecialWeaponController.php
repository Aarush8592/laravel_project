<?php

namespace App\Http\Controllers;

use App\Models\SpecialWeapon;
use Illuminate\Http\Request;

class SpecialWeaponController extends Controller
{
    //
    public function index(){
        $specialWeapons=SpecialWeapon::orderBy('created_at','desc')->paginate(10);
        return view('weapon.index',['specialWeapons'=>$specialWeapons]);
    }
    public function edit(SpecialWeapon $weapon){
        return view('weapon.update',['weapon'=>$weapon]);
    }
    public function update(Request $request,SpecialWeapon $weapon){
        $validated = $request->validate([
        'name' => 'required|string|max:255|unique:special_weapons,name,' . $weapon->id,
        'description' => 'required|string|min:10|max:2000',
        'damage' => 'required|integer|min:1|max:100',
    ]);
    $weapon->update($validated);
    return redirect()->route('weapon.index')->with('success', 'Weapon updated successfully!');
    }
    public function create(){
        return view('weapon.create');
    }
    public function store(Request $request){
        $validated = $request->validate([
        'name' => 'required|string|max:255|unique:special_weapons,name',
        'description' => 'required|string|min:10|max:2000',
        'damage' => 'required|integer|min:1|max:100',
    ]);
    SpecialWeapon::create($validated);
    return redirect()->route('weapon.index')->with('success','Weapon Created!');
    }
    public function show(SpecialWeapon $weapon){
        return view('weapon.show',['weapon'=>$weapon]);
    }
    public function delete(SpecialWeapon $weapon){
        $weapon->delete();
        return redirect()->route('weapon.index')->with('success','Weapon Deleted!');
    }

}
