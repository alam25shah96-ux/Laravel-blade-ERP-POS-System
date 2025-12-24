<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $gallery = Gallery::getGallery();

        return view('admin.pages.gallery.index',[

            "image" => $gallery
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $gallery = Gallery::getGallery();

        return view('admin.pages.gallery.create',[

            "image" => $gallery
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $requests)
{
    
    
     
    foreach($requests->file('image') as $image){

        $photo = $image->store('gallery','public');

    
     Gallery::create([
        'user_id' => auth()->user()->id,
        'image' => $photo,
        
    ]);


}
    return redirect()->route('gallery.index')->with('success', 'Image created successfully!');
}
    /**
     * Display the specified resource.
     */
    public function show(Gallery $gallery)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gallery $gallery)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gallery $gallery)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gallery $gallery)
    {
        $gallery = Gallery::findOrfail($id);
        if($gallery->image){
            Storage::disk('public')->delete($gallery->image);
        }
        $gallery->delete();

         return redirect()->route('gallery.index')->with('success', 'Image Deleted successfully!');
    }
}
