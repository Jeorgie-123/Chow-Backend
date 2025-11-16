<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DishController extends Controller
{
    public function index(){
        $dishes = Dish::with('category')->get(); 
        return view('admin.allDish', compact('dishes'));
    }

    public function create(){
        $categories = Category::all(); 
        return view('admin.addDish', compact('categories'));
    }

    //ADD DISH
    public function store(Request $req){
        $req->validate([
            'name' => 'required|string|max:23',
            'description' => 'nullable|string|max:500',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'category_id' => 'required|exists:categories,id',
        ]);

        $imagePath = null;
        if ($req->hasFile('image')) {
            $imagePath = $req->file('image')->store('categories', 'public');
        }

        Dish::create([
            'name' => $req->name,
            'description' => $req->description,
            'price' => $req->price,
            'category_id' => $req->category_id,
            'image' =>  $imagePath
        ]);

        return redirect()->route('admin.dishes.index')->with('success', 'Dish added successfully!');
    }

    //DELETE DISH
    public function destroy(Dish $id){
        if(!Auth::check()){
            return redirect()->route('admin.login');
        }

        $id->delete();
        return back()->with('success', 'Dish deleted successfully!'); 
    }

    //SHOW EDIT DISH
    public function showEditDish(string $id){
        $dish = Dish::findOrFail($id);
        $categories = Category::all();
        return view('admin.editDish', compact('dish', 'categories'));
    }

    //EDIT UPDATE DISH
    public function updateDish(Request $req, string $id){
        $dish = Dish::findOrFail($id);

        $req->validate([
            'name' => 'required|string|max:23',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
            'category_id' => 'required|exists:categories,id',
        ]);

        $dish->name = $req->name;
        $dish->description = $req->description;
        $dish->price = $req->price;
        $dish->category_id = $req->category_id;

        if ($req->hasFile('image')) {
            if ($dish->image && Storage::exists('public/'.$dish->image)) {
                Storage::delete('public/'.$dish->image);
            }
            $dish->image = $req->file('image')->store('dishes', 'public');
        }

        $dish->save();
        return redirect()->route('admin.dishes.index')->with('success', 'Dishes updated successfully!');
    }

    //API
    public function getDishes(){
        $ddd = Dish::with('category')->get();
        return response()->json($ddd); //ddd variable in PHP that you send as JSON.
    }

    // Search dishes
    public function search(Request $req)
    {
        $query = $req->input('query');

        $dishes = Dish::with('category')
            ->when($query, function($q) use ($query) {
                $q->where(function($q2) use ($query) {
                    $q2->where('name', 'LIKE', "%{$query}%")
                       ->orWhere('description', 'LIKE', "%{$query}%");
                });
            })
            ->get();

        return response()->json($dishes);
    }



}
