<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarPhoto;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function edit(Car $car)
    {
        $car->load('photos');

        return view('cars.edit', compact('car'));
    }

    public function update(Request $request, Car $car)
    {
        $request->validate([
            'reg_number' => 'required|regex:/^[A-Z]{3}[0-9]{3}$/',
            'brand' => 'required|min:2|max:50',
            'model' => 'required|min:1|max:50',
            'photos.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'reg_number.required' => __('messages.required'),
            'reg_number.regex' => __('messages.reg_validation'),

            'brand.required' => __('messages.required'),
            'brand.min' => __('messages.min'),
            'brand.max' => __('messages.max'),

            'model.required' => __('messages.required'),
            'model.min' => __('messages.min'),
            'model.max' => __('messages.max'),
        ]);

        $car->reg_number = $request->reg_number;
        $car->brand = $request->brand;
        $car->model = $request->model;
        $car->save();

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('car_photos', 'public');

                CarPhoto::create([
                    'car_id' => $car->id,
                    'photo' => $path,
                ]);
            }
        }

        return redirect()->route('owners.index');
    }
}
