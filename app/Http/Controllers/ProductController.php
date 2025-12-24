<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Unit;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{



    public function welcome()
{
    
    $products = Product::latest()->get();

    return view('welcome', compact('products'));
}


    
   public function index()
{
    
    $paginateData = DB::table('products')
        ->select('id', 'image', 'category_id', 'unit_id', 'name', 'status')
        ->orderBy('id', 'desc')
        ->paginate(4);

    
    $products = $paginateData->getCollection()->map(function ($item) {
        return (array) $item;
    });
    
    $paginateData->setCollection($products);

    return view('admin.pages.products.index', ['products' => $paginateData]);
}


   
    public function create()
    {

        $category = Category::all();
        $units = Unit::all();
        return view('admin.pages.products.create',compact('category','units'));
    }

//    
  public function store(Request $request)
{
    $request->validate([
        'image' => ['nullable', 'image', 'mimes:jpg,png,jpeg', 'max:3500'],
        'category_id' => 'required|integer',
        'unit_id' => 'required|integer',
        'name' => 'required|string|max:100',
        'code' => 'required|string|max:50|unique:products',
        'cost_price' => 'required|numeric',
        'sale_price' => 'required|numeric',
        'stock_qty' => 'required|numeric',
        'alert_qty' => 'nullable|numeric',
        'status' => 'required|boolean',
    ]);

    $data = $request->all();

    if ($request->hasFile('image')) {
        $photo = $request->file('image')->store('products', 'public');
        $data['image'] = $photo;
    }

    Product::create($data);

    return redirect()->route('products.index')->with('success', 'Product created successfully.');
}


 public function show($id)
{
    $productData = DB::table('products')
        ->join('categories', 'products.category_id', '=', 'categories.id')
        ->join('units', 'products.unit_id', '=', 'units.id')
        ->select(
            'products.id',
            'products.image',
            'categories.name as category_name',
            'units.name as unit_name',
            'products.name',
            'products.code',
            'products.cost_price',
            'products.sale_price',
            'products.stock_qty',
            'products.alert_qty',
            'products.status'
        )
        ->where('products.id', $id)
        ->first();

    
    $product = (array) $productData;

    return view('admin.pages.products.show', [
        'p' => $product
    ]);
}


 


    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        $units = Unit::all();

        return view('admin.pages.products.edit', compact('product', 'categories', 'units'));
    }

   
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'image' => ['nullable', 'image', 'mimes:jpg,png,jpeg'],
            'category_id' => 'required|integer',
            'unit_id' => 'required|integer',
            'name' => 'required|string|max:100',
            'code' => 'required|string|max:50|unique:products,code,' . $id,
            'cost_price' => 'required|numeric',
            'sale_price' => 'required|numeric',
            'stock_qty' => 'required|numeric',
            'alert_qty' => 'nullable|numeric',
            'status' => 'required|in:0,1',

        ]);

        $data = $request->only([
            'category_id', 'unit_id', 'name', 'code', 'cost_price', 'sale_price', 'stock_qty', 'alert_qty', 'status'
        ]);

       
        if ($request->hasFile('image')) {
            
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }


    
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
