<?php

namespace App\Http\Controllers;
use App\Models\Unit;

use Illuminate\Http\Request;
class UnitController extends Controller
{
     public function index()
    {
        $Units = Unit::getAllUnit();
        return view('admin.pages.units.index',[

            "unit" => $Units
        ]);
       
    }

     public function show($id)
{
     $Units = Unit::find($id);
      return view('admin.pages.units.show',[

            "unit" => $Units
        ]);

    }

      public function create(){

     return view('admin.pages.units.create');

    }

        public function store(Request $requests)
{
   
   $requests->validate([
        'name' => 'required|string|min:3|max:20',
       
    ]);
     
  

    $unit = Unit::create([
        'name' => $requests->name,

    ]);

    return redirect()->route('units.index')->with('success', 'Unit created successfully!');
}

public function edit($id)
    {
        $units = Unit::find($id);

        return view('admin.pages.units.edit', compact('units'));
    }

       public function update(Request $request, $id)
    {
        $unit = Unit::find($id);

        $request->validate([
            'name' => 'required|string|max:255',
           
        ]);

        
        $data = [
            'name' => $request->name,
          
        ];

        $unit->update($data);

        return redirect()->route('units.index')->with('success', 'Unit updated successfully!');
    }
     public function destroy($id){

      $unit = Unit::find($id);
      $unit->delete();
    //   dd('Delete');
    return redirect()->route('units.index')->with('success','Unit Deleted successed');

    }

}
