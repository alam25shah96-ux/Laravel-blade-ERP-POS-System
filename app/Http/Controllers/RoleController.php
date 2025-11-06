<?php

namespace App\Http\Controllers;
use App\Models\role;

use Illuminate\Http\Request;
class RoleController extends Controller
{
     public function index()
    {
        $roless = role::getRoles();
        return view('admin.pages.roles.index',[

            "role" => $roless
        ]);
       
    }

     public function show($id)
{
      $roless = role::find($id);
      return view('admin.pages.roles.show',[

            "role" => $roless
        ]);

    }

      public function create(){

     return view('admin.pages.roles.create');

    }

        public function store(Request $requests)
{
   
   $requests->validate([
        'name' => 'required|string|min:3|max:20',
       
    ]);
     
  

    $roles = role::create([
        'name' => $requests->name,

    ]);

    return redirect()->route('roles.index')->with('success', 'roles created successfully!');
}

public function edit($id)
    {
        $roles = role::findOrFail($id);

        return view('admin.pages.roles.edit', compact('roles'));
    }

       public function update(Request $request, $id)
    {
        $role = role::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
           
        ]);

        
        $data = [
            'name' => $request->name,
          
        ];

        $role->update($data);

        return redirect()->route('roles.index')->with('success', 'User updated successfully!');
    }
     public function destroy($id){

      $role = role::find($id);
      $role->delete();
    //   dd('Delete');
    return redirect()->route('roles.index')->with('success','role Deleted successed');

    }

}
