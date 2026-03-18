<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars = Car::latest()->get();
        return view('car.index', compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('car.create');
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
    public function show(Car $car)
    {
        return view('car.detail', compact('car'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Car $car)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Car $car)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        //
    }

    public function searchSerial(Request $request)
    {
        $keyword = $request->keyword;

        $cars = Car::with('carBrand:id,name')
            ->where('id', 'LIKE', $keyword . '%')
            ->limit(10)
            ->get([
                'id',
                'name',
                'brand_id',
                'engine_number',
                'chassis_number',
                'payload',
                'sale_price'
            ])
            ->map(function ($car) {
                return [
                    'id' => $car->id,
                    'name' => $car->name,
                    'brand_name' => optional($car->carBrand)->name,
                    'engine_number' => $car->engine_number,
                    'chassis_number' => $car->chassis_number,
                    'payload' => $car->payload,
                    'sale_price' => $car->sale_price,
                ];
            });

        return response()->json($cars);
    }
}
