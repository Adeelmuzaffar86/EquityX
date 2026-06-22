<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
class PropertyController extends Controller
{
    function index() {
        $properties = Property::get();
        return view('admin.property.listing',compact('properties'));
    }
    function add_property() {
        return view('admin.property.add');
    }
    function add_property_post(Request $request) {
        // dd(pathinfo($request->image, PATHINFO_EXTENSION));
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'image' => 'required',
        ]);
        $imageName = '';
        if ($request->image) {
            $imageName = 'property_images/'.time().'.'.$request->image->extension();
            $request->image->move(public_path('property_images'), $imageName);
        }
        Property::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $imageName,
        ]);
        return redirect()->route('properties')->with(['success' => 'Property added successfully!']);
    }
    function edit_property(Request $request,$id) {
        $property = Property::findOrFail($id);
        // dd($property);
        return view('admin.property.edit',compact('property'));
    }
    function edit_property_post(Request $request,$id) {
        $property = Property::findOrFail($id);
        $imageName = $property->image;
        // call.fullstack.developer.29
        // Akmal+12345
        if ($request->image) {
            unlink($property->image);
            $imageName = 'property_images/'.time().'.'.$request->image->extension();
            $request->image->move(public_path('property_images'), $imageName);
        }
        $property->update([
            'name' => $request->name ? $request->name : $property->name, 
            'price' => $request->price ? $request->price : $property->price, 
            'description' => $request->description ? $request->description : $property->description, 
            'image' => $imageName, 
        ]);
        return redirect()->route('properties')->with(['success' => 'Property updated successfully!']);

    }
    function delete_property(Request $request,$id) {
        $property = Property::findOrFail($id);
        // dd($property);
        unlink($property->image);
        $property->delete();
        return redirect()->route('properties')->with(['success' => 'Property deleted successfully!']);
    }
    function details_property(Request $request,$id) {
        $property = Property::findOrFail($id);
        return view('admin.property.detail',compact('property'));
    }
}
