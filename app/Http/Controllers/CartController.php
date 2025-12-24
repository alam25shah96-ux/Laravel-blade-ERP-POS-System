<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sales;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }

        return view('static_demo.demo_cart', compact('cart', 'total'));
    }

    
    public function addToCart($id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
           $cart[$id] = [
              'product_id' => $product->id,
              'name'       => $product->name,
              'price'      => $product->sale_price,
              'qty'        => 1,
];
        }

        session()->put('cart', $cart);

         return back()->with('success', 'Product added to cart!');
    }

    // ❌ Remove single item
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart')->with('success', 'Item removed!');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('welcome.page')->with('success', 'Cart cleared!');

    }

    public function invoice()
{
    $cart = session()->get('cart', []);
    $total = 0;

    foreach ($cart as $item) {
        $total += $item['price'] * $item['qty'];
    }

    return view('static_demo.demo_invoice', compact('cart', 'total'));
}





public function storeInvoice(Request $request)
{
    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return back()->with('error', 'Cart is empty!');
    }


    $total = $request->input('total');
    $paid  = $request->input('paid');
    $due   = $request->input('due');

    


    $sale = \App\Models\Sales::create([
        'invoice_no'     => null,
        'date'           => now(),
        'customer_id'    => 2,
        'customer_phone' => '0123641265',
        'total_amount'   => $total,
        'paid_amount'    => $paid,
        'due_amount'     => $due,
    ]);

    $totalRows = Sales::count();

$sale->update([
    'invoice_no' => $totalRows
]);

    foreach ($cart as $item) {
        \App\Models\SalesItem::create([
            'sales_id'   => $sale->id,
            'product_id' => $item['product_id'],
            'qty'        => $item['qty'],
            'unit_price' => $item['price'],
            'subtotal'   => $item['price'] * $item['qty'],
        ]);
    }


    session()->forget('cart');

    return redirect()->route('sales.show', $sale->id)
                     ->with('success', 'Invoice saved successfully!');
}


public function show($id)
{
    $sale = \App\Models\Sales::with('items.product')->findOrFail($id);

    return view('static_demo.demo_show', compact('sale'));
}


}
