<?php

namespace App\Http\Controllers;

use App\Models\Parst;
use Illuminate\Http\Request;

class ParstController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $parsts = Parst::latest()->get();
        return view('parst.index', compact('parsts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('parst.create');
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
    public function show(Parst $parst)
    {
         return view('parst.detail', compact('parst'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Parst $parsts)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Parst $parsts)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Parst $parsts)
    {
        //
    }

    public function searchSerial(Request $request)
    {
        $keyword = $request->keyword;

        $parsts = Parst::with('parstsCategory:id,name')
            ->where('id', 'LIKE', $keyword . '%')
            ->limit(10)
            ->get([
                'id',
                'name',
                'parst_category_id',
                'item_condition',
                'supplier',
                'quantity',
                'sale_price'
            ])
            ->map(function ($parst) {
                return [
                    'id' => $parst->id,
                    'name' => $parst->name,
                    'category_name' => $parst->parstsCategory?->name,
                    'condition' => $parst->item_condition,
                    'supplier' => $parst->supplier,
                    'quantity' => $parst->quantity,
                    'sale_price' => $parst->sale_price,
                ];
            });
        return response()->json($parsts);
    }
}
