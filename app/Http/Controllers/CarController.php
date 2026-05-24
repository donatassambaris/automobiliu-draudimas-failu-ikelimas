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
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'reg_number' => 'required|regex:/^[A-Z]{3}[0-9]{3}$/',
            'brand' => 'required|min:2|max:50',
            'model' => 'required|min:1|max:50',
            'owner_id' => 'required|exists:owners,id',
        ], [
            'reg_number.required' => __('messages.required'),
            'reg_number.regex' => __('messages.reg_validation'),

            'brand.required' => __('messages.required'),
            'brand.min' => __('messages.min'),
            'brand.max' => __('messages.max'),

            'model.required' => __('messages.required'),
            'model.min' => __('messages.min'),
            'model.max' => __('messages.max'),

            'owner_id.required' => __('messages.required'),
        ]);

        Car::create($request->all());

        return redirect()->route('owners.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Car $car)
    {
        //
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
        $request->validate([
            'reg_number' => 'required|regex:/^[A-Z]{3}[0-9]{3}$/',
            'brand' => 'required|min:2|max:50',
            'model' => 'required|min:1|max:50',
            'owner_id' => 'required|exists:owners,id',
        ], [
            'reg_number.required' => __('messages.required'),
            'reg_number.regex' => __('messages.reg_validation'),

            'brand.required' => __('messages.required'),
            'brand.min' => __('messages.min'),
            'brand.max' => __('messages.max'),

            'model.required' => __('messages.required'),
            'model.min' => __('messages.min'),
            'model.max' => __('messages.max'),

            'owner_id.required' => __('messages.required'),
        ]);

        $car->update($request->all());

        return redirect()->route('owners.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        //
    }
}
