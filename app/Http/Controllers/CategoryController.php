<?php

namespace App\Http\Controllers;
use App\Models\Category;

use Illuminate\Http\Request;
class CategoryController extends Controller
{
     public function index()
    {
        $categorys = Category::getAllCategory();
        return view('admin.pages.Categories.index',[

            "cate" => $categorys
        ]);
       
    }

     public function show($id)
{
     $categorys = Category::find($id);
      return view('admin.pages.Categories.show',[

            "cate" => $categorys
        ]);

    }

      public function create(){

     return view('admin.pages.Categories.create');

    }

        public function store(Request $requests)
{
   
   $requests->validate([
        'name' => 'required|string|min:3|max:20',
       
    ]);
     
  

    $cate = Category::create([
        'name' => $requests->name,

    ]);

    return redirect()->route('categories.index')->with('success', 'Category created successfully!');
}

public function edit($id)
    {
        $cate = Category::find($id);

        return view('admin.pages.Categories.edit', compact('cate'));
    }

       public function update(Request $request, $id)
    {
        $cate = Category::find($id);

        $request->validate([
            'name' => 'required|string|max:255',
           
        ]);

        
        $data = [
            'name' => $request->name,
          
        ];

        $cate->update($data);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully!');
    }
     public function destroy($id){

      $cate = Category::find($id);
      $cate->delete();
    //   dd('Delete');
    return redirect()->route('categories.index')->with('success','Category Deleted successed');

    }

}
