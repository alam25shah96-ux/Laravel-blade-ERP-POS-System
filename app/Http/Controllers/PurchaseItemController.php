<?php

namespace App\Http\Controllers;

use App\Models\PurchaseItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */ 
public function index()
{
    $paginateData = DB::table('purchase_items')
        ->select('id', 'purchase_id', 'product_id', 'qty', 'unit_price', 'subtotal')
        ->paginate(4);

    $purchase_item = $paginateData->getCollection()->map(function ($item) {
        return (array) $item;
    });

  
    $paginateData->setCollection($purchase_item);

  
    return view('admin.pages.purchaseItems.index', ['purchase_item' => $paginateData]);
}


    /**
     * Show the form for creating a new resource.
     */
//     public function create()
//     {

//         $purchases = DB::table('purchases')
//         ->select('id', 'supplier_id', 'invoice_no', 'purchase_date', 'total_amount', 'paid_amount','due_amount','created_by')
//         ->get();
//         return view('admin.pages.purchases.create',compact('purchases'));
//     }


//      public function itemindex()
//     {
       
//         return view('admin.pages.purchaseItems.index',[

//         ]);
       
//     }

//     /**
//      * Store a newly created resource in storage.
//      */
//     public function store(Request $request)
//     {
//         //
//     }

//     /**
//      * Display the specified resource.
//      */
//     public function show(Purchase $purchase)
//     {
//         //
//     }

//     /**
//      * Show the form for editing the specified resource.
//      */
//     public function edit(Purchase $purchase)
//     {
//         //
//     }

//     /**
//      * Update the specified resource in storage.
//      */
//     public function update(Request $request, Purchase $purchase)
//     {
//         //
//     }

//     /**
//      * Remove the specified resource from storage.
//      */
//     public function destroy(Purchase $purchase)
//     {
//         //
//     }
}
