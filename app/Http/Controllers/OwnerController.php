<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function index()
    {
        $owners = Owner::with('cars')->get();

        return view('owners.index', compact('owners'));
    }

    public function create()
    {
        return view('owners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|regex:/^[A-ZĄČĘĖĮŠŲŪŽ][a-ząčęėįšųūž]+$/u|min:2|max:50',
            'surname' => 'required|regex:/^[A-ZĄČĘĖĮŠŲŪŽ][a-ząčęėįšųūž]+$/u|min:2|max:50',
            'phone' => 'required|regex:/^\+3706[0-9]{7}$/',
            'email' => 'required|email|max:100',
            'address' => 'required|min:3|max:100',
        ], [
            'name.required' => __('messages.required'),
            'name.regex' => __('messages.name_capital'),
            'name.min' => __('messages.min'),
            'name.max' => __('messages.max'),

            'surname.required' => __('messages.required'),
            'surname.regex' => __('messages.surname_capital'),
            'surname.min' => __('messages.min'),
            'surname.max' => __('messages.max'),

            'phone.required' => __('messages.required'),
            'phone.regex' => __('messages.phone_lithuanian'),

            'email.required' => __('messages.required'),
            'email.email' => __('messages.email_validation'),
            'email.max' => __('messages.max'),

            'address.required' => __('messages.required'),
            'address.min' => __('messages.min'),
            'address.max' => __('messages.max'),
        ]);

        Owner::create($request->all());

        return redirect()->route('owners.index');
    }

    public function edit(Owner $owner)
    {
        return view('owners.edit', compact('owner'));
    }

    public function update(Request $request, Owner $owner)
    {
        $request->validate([
            'name' => 'required|regex:/^[A-ZĄČĘĖĮŠŲŪŽ][a-ząčęėįšųūž]+$/u|min:2|max:50',
            'surname' => 'required|regex:/^[A-ZĄČĘĖĮŠŲŪŽ][a-ząčęėįšųūž]+$/u|min:2|max:50',
            'phone' => 'required|regex:/^\+3706[0-9]{7}$/',
            'email' => 'required|email|max:100',
            'address' => 'required|min:3|max:100',
        ], [
            'name.required' => __('messages.required'),
            'name.regex' => __('messages.name_capital'),
            'name.min' => __('messages.min'),
            'name.max' => __('messages.max'),

            'surname.required' => __('messages.required'),
            'surname.regex' => __('messages.surname_capital'),
            'surname.min' => __('messages.min'),
            'surname.max' => __('messages.max'),

            'phone.required' => __('messages.required'),
            'phone.regex' => __('messages.phone_lithuanian'),

            'email.required' => __('messages.required'),
            'email.email' => __('messages.email_validation'),
            'email.max' => __('messages.max'),

            'address.required' => __('messages.required'),
            'address.min' => __('messages.min'),
            'address.max' => __('messages.max'),
        ]);

        $owner->update($request->all());

        return redirect()->route('owners.index');
    }

    public function destroy(Owner $owner)
    {
        $owner->delete();

        return redirect()->route('owners.index');
    }
}
