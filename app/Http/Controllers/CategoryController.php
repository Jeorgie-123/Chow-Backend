<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    //ALL CATEGORY
    public function index(){
        if (Auth::check()) {
            $categories = Category::all();
        } else {
            return redirect()->route('admin.login');
        }
        return view('admin.allCat', compact('categories'));
    }

    //ADD CATEGORY
    public function create(){
        return view('admin.addCat');
    }

    public function store(Request $req){
        if(!Auth::check()){
            return redirect()->route('admin.login');
        }

        $req->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
            'description' => 'nullable|string'
        ]);

        $imagePath = null;
        if ($req->hasFile('image')) {
            $imagePath = $req->file('image')->store('categories', 'public');
        }

        Category::create([
            'name' => $req->name,
            'image' => $imagePath,
            'description' => $req->description
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category created success');
    }

    //DELETE CATEGORY
    public function destroy(Category $category){

         if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }

    //SHOW EDIT CATEGORY
    public function showEditCategory(string $id){
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        $cat = Category::findOrFail($id);
        return view('admin.editCat', compact('cat'));
    }

    //UPDATE CATEGORY
    public function update(Request $request, string $id){
        if(!Auth::check()){
            return redirect()->route('admin.login');
        }

        $cat = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:23',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'required|string'
        ]);

        $cat->name = $request->name;
        $cat->description = $request->description;

        if ($request->hasFile('image')) {
            if ($cat->image && Storage::exists('public/'.$cat->image)) {
                Storage::delete('public/'.$cat->image);
            }
            $cat->image = $request->file('image')->store('categories', 'public');
        }

        $cat->save();

        return redirect()->route('admin.categories.index')->with('success', 'Category successfully updated');

    }

    public function getCategories(){
        $ddd = Category::all();
        return response()->json($ddd); //ddd variable in PHP that you send as JSON.
    }


}
