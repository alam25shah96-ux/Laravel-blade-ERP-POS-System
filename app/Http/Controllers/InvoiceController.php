<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    
    public function index()
    {
        return view('admin.pages.invoices.index');
    }



   
    public function list()
    {
        $paginateData = DB::table('purchases')
            ->select('id', 'supplier_id', 'invoice_no', 'purchase_date', 'total_amount', 'paid_amount', 'due_amount', 'created_by')
            ->paginate(4);

        $list = $paginateData->getCollection()->map(fn ($item) => (array) $item);

        $paginateData->setCollection($list);

        return view('admin.pages.invoices.list', ['list' => $paginateData]);
    }



   
    public function report()
    {
        $invoices = DB::table('purchases')
            ->select('id', 'supplier_id', 'invoice_no', 'purchase_date', 'total_amount', 'paid_amount', 'due_amount', 'created_by')
            ->orderBy('id', 'desc')
            ->take(3)
            ->get()
            ->map(fn ($item) => (array) $item);

        $totalRows = DB::table('purchases')->count();

        $totals = DB::table('purchases')
            ->selectRaw('
                SUM(total_amount) as total_purchase_amount,
                SUM(paid_amount) as total_paid_amount,
                SUM(due_amount) as total_due_amount
            ')
            ->first();

        return view('admin.pages.invoices.report', [
            'no'        => $invoices,
            'totalRows' => $totalRows,
            'totals'    => $totals
        ]);
    }



   
    public function increment($id)
    {
        $cart = session()->get('cart');
        $cart[$id]['qty'] += 1;
        session()->put('cart', $cart);
        return back();
    }



  
    public function decrement($id)
    {
        $cart = session()->get('cart');

        if ($cart[$id]['qty'] > 1) {
            $cart[$id]['qty'] -= 1;
        } else {
            unset($cart[$id]);
        }

        session()->put('cart', $cart);
        return back();
    }



    public function create()
    {
        $cart = session()->get('cart', []);
        $products = Product::all();
        return view('admin.pages.invoices.create', compact('cart','products'));
    }

public function store(Request $request)
{
    
    $request->validate([
        'purchase_date' => 'required|date',
        'product_id'    => 'required|array',
        'qty'           => 'required|array',
        'unit_price'    => 'required|array',
    ]);

   
    $total_amount = 0;
    foreach ($request->qty as $index => $q) {
        $qty = floatval($q);
        $price = floatval($request->unit_price[$index]);
        $total_amount += ($qty * $price);
    }

    $paid_amount = floatval($request->paid_amount ?? 0);
    $due_amount  = $total_amount - $paid_amount;

   
    $invoice_no = "INV-" . time();

    
    $purchase = Purchase::create([
        'supplier_id'   => $request->supplier_id,  
        'invoice_no'    => $invoice_no,
        'purchase_date' => $request->purchase_date,
        'total_amount'  => $total_amount,
        'paid_amount'   => $paid_amount,
        'due_amount'    => $due_amount,
        'note'          => $request->note,
        'created_by'    => auth()->check() ? auth()->user()->name : 'system',
    ]);

    
    foreach ($request->product_id as $index => $product_id) {
        PurchaseItem::create([
            'purchase_id' => $purchase->id,
            'product_id'  => $product_id,
            'qty'         => $request->qty[$index],
            'unit_price'  => $request->unit_price[$index],
            'subtotal'    => $request->subtotal[$index],
        ]);
    }

    return redirect()->route('invoices.list')
        ->with('success', 'Invoice Created Successfully!');
}

public function show($id)
{
    $invoice = Purchase::with('items.product')->findOrFail($id);

    return view('admin.pages.invoices.show', compact('invoice'));
}


}