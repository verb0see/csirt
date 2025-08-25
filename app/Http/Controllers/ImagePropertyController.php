<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use Illuminate\Support\Str;
use App\Models\ImageProperty;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreImagePropertyRequest;
use App\Http\Requests\UpdateImagePropertyRequest;
use Illuminate\Http\Request;

class ImagePropertyController extends Controller
{
    public function index()
    {
        return view('dashboard.properties.index', [
            'profils' => Profil::latest()->get(),
            'properties' => ImageProperty::latest()->get(),
        ]);
    }

    public function create()
    {
        return view('dashboard.properties.create', [
            'profils' => Profil::latest()->get(),
            'properties' => ImageProperty::where('property', 'Logo')->latest()->get()
        ]);
    }

    public function store(StoreImagePropertyRequest $request)
    {
        $validatedData = $request->validate([
            'property' => 'required|max:255',
            'name' => 'required|max:255|unique:image_properties',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        if ($request->file('image')) {
            $validatedData['image'] = $request->file('image')->store('image-property', 'public');
        }

        $validatedData['slug'] = Str::slug($validatedData['name'], '-');

        ImageProperty::create($validatedData);

        return redirect('/dashboard/properties')->with('success', 'New Property has been added!');
    }

    public function show(ImageProperty $imageProperty)
    {
        // Optional: implement if needed
    }

    public function edit(ImageProperty $property)
    {
        return view('dashboard.properties.edit', [
            'profils' => Profil::latest()->get(),
            'property' => $property,
            'properties' => ImageProperty::where('property', 'Logo')->latest()->get()
        ]);
    }

    public function update(UpdateImagePropertyRequest $request, ImageProperty $property)
    {
        $rules = [
            'property' => 'required|max:255',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ];

        if ($request->name != $property->name) {
            $rules['name'] = 'required|max:255|unique:image_properties';
        }

        $validatedData = $request->validate($rules);

        if ($request->file('image')) {
            if ($property->image) {
                Storage::disk('public')->delete($property->image);
            }
            $validatedData['image'] = $request->file('image')->store('image-property', 'public');
        }

        $validatedData['slug'] = Str::slug($request->name, '-');

        ImageProperty::where('id', $property->id)->update($validatedData);

        return redirect('/dashboard/properties')->with('success', 'Property has been updated!');
    }

    public function destroy(ImageProperty $property)
    {
        if ($property->image) {
            Storage::disk('public')->delete($property->image);
        }

        ImageProperty::destroy($property->id);

        return redirect('/dashboard/properties')->with('success', 'Property has been deleted!');
    }
}
