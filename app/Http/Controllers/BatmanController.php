<?php

namespace App\Http\Controllers;

use App\Models\batman;
use App\Models\SpecialWeapon;
use Illuminate\Http\Request;

class BatmanController extends Controller
{
    //
    public function index(){
        //route -> /batman
        // $batmans=batman::all();// used to get all the entries inside the model
        // $batmans=batman::orderBy('created_at','desc')->get(); // for retreiving the full entries 
        $batmans=batman::with('SpecialWeapon')->orderBy('created_at','desc')->paginate(10);
        return view('batman.index',["batman"=>$batmans]);
    }
    public function create(){
        $specialweapons=SpecialWeapon::all();
        return view('batman.create',['SpecialWeapons'=>$specialweapons]);
    }
    public function show(batman $batman ){
        //route-> /batman/{id}
        $batman->load('SpecialWeapon');
        // $batman=batman::with('SpecialWeapon')->findOrFail($id);// findOrFail method automatically handles the case where it is not able to find the entry and returns the 404 error.
        return view('batman.show',["batman"=>$batman]);
    }
    public function store(Request $request){
        // route-> /batman post request
        $validated=$request->validate([
            'name'=>'required|string|max:255',
            'skill'=>'required|integer|min:0|max:100',
            'bio'=>'required|string|min:20|max:1000',
            'special_weapon_id'=>'required|exists:special_weapons,id',
        ]);
        batman::create($validated);
        return redirect()->route('batman.index')->with('success','Batman Created!');
    }
    public function delete(batman $batman){
        $batman->delete();
        return redirect()->route('batman.index')->with('success','Batman Deleted!');
    }
    public function edit(batman $batman){
        $specialweapons=SpecialWeapon::all();
        return view('batman.update',['batman'=>$batman,'SpecialWeapons'=>$specialweapons]);
    }
    public function update(Request $request,batman $batman){
        $validated = $request->validate([
        'name' => 'required|string|max:255',
        'skill' => 'required|integer|min:0|max:100',
        'bio' => 'required|string|min:20|max:1000',
        'special_weapon_id' => 'required|exists:special_weapons,id',
    ]);
    $batman->update($validated);
    return redirect()->route('batman.index')->with('success', 'Batman Updated!');
    }
}
