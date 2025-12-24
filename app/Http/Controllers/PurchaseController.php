<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
      public function index()
{
    
    $paginateData = DB::table('purchases')
        ->select('id', 'supplier_id', 'invoice_no', 'purchase_date', 'total_amount', 'paid_amount','due_amount','created_by')
        ->paginate(4);

    
    $purchases = $paginateData->getCollection()->map(function ($item) {
        return (array) $item;
    });
    
    $paginateData->setCollection($purchases);

    return view('admin.pages.purchases.index', ['purchases' => $paginateData]);
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $purchases = DB::table('purchases')
        ->select('id', 'supplier_id', 'invoice_no', 'purchase_date', 'total_amount', 'paid_amount','due_amount','created_by')
        ->get();
        return view('admin.pages.purchases.create',compact('purchases'));
    }


    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Purchase $purchase)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Purchase $purchase)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Purchase $purchase)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Purchase $purchase)
    {
        //
    }
}
