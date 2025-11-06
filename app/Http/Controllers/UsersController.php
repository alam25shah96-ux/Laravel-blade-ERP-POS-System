<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Users;
use App\Models\role;

class UserController extends Controller
{


    public function index(){

//    $userss = Users::select('users.id', 'users.name', 'users.role_id', 'roles.name as role_name')
//     ->join('roles', 'users.role_id', '=', 'roles.id')
//     // ->where('users.role_id', 3)
//     ->orderBy('users.id', 'desc')
//     // ->paginate(3);
//     ->skip(5)
//     ->take(PHP_INT_MAX)
//     ->get();

   $userss = Users::select('users.id', 'users.name', 'users.role_id','users.photo', 'roles.name as role_name')
    ->join('roles', 'users.role_id', '=', 'roles.id')
    // ->where('users.role_id', 3)
    ->orderBy('users.id', 'desc')
    ->paginate(3);



    
    // ->skip(5)
    // ->take(PHP_INT_MAX)
    // ->get();

// dd($userss);

 return view('admin.pages.users.index',[

    'user' => $userss
 ]);

    }

    public function show($id)
    {
    $userss = Users::select('users.id', 'users.name', 'users.role_id','users.photo', 'roles.name as role_name')
    ->join('roles', 'users.role_id', '=', 'roles.id')
    // ->where('users.role_id', 3)
    ->orderBy('users.id', 'desc')
    ->get();

      return view('admin.pages.users.show',[

            "user" => $userss
        ]);

    }


    public function destroy($id){

      $user = Users::find($id);
      $user->delete();
    //   dd('Delete');
    return redirect()->route('users.index')->with('success','User Deleted successed');

    }
    public function create(){

        $roles = role::all();
     return view('admin.pages.users.create', compact('roles'));

    }
    public function store(Request $requests)
{
    //   dd($requests->file('photo'));
   $requests->validate([
        'name' => 'required|string|min:3|max:20',
        'email' => 'required|email|unique:users,email',
        'role_id' => 'required|exists:roles,id',
        'photo' => ['image','mimes:jpg,png,jpeg','image','max:3500','dimensions:ratio=1/1,width=6000,height=6000'],
        'password' => 'required|string|min:6|max:50',
    ],[

        'photo.mimes' => 'Image must be jpg,jpeg or png',
        'photo.dimensions' => 'Image dimension must be width:6000 and height:6000',
    ]);
     
    if($requests->hasFile('photo')){

        $photo = $requests->file('photo')->store('users','public');

        // dd('photo Ok');
    }else{
       $photo=null;
    }
    //  dd($photo);
    $user = Users::create([
        'name' => $requests->name,
        'email' => $requests->email,
        'role_id' => $requests->role_id,
        'photo' => $photo,
        'password' => bcrypt($requests->password),
    ]);

    return redirect()->route('users.index')->with('success', 'User created successfully!');
}


  public function edit($id)
    {
        $user = Users::findOrFail($id);
        $roles = role::all();
        $page = request('page',1);

        return view('admin.pages.users.edit', compact('user', 'roles','page'));
    }

    public function update(Request $request, $id)
    {
        $user = Users::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role_id' => 'required|exists:roles,id',
            'photo' => ['image','mimes:jpg,png,jpeg','image','max:3500','dimensions:ratio=1/1,width=6000,height=6000'],
        ]);

         if($request->hasFile('photo')){

        $photo = $request->file('photo')->store('users','public');

        // dd('photo Ok');
            }else{
               $photo=null;
            }
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'photo' => $photo,
        ];

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'required|min:6',
            ]);
            $data['password'] = $request->password;
        }

        $user->update($data);

        return redirect()->route('users.index',['page'=>$request->page])->with('success', 'User updated successfully!');
    }

   

}