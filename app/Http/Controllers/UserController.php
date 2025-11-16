<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function showUsers(){

        $users = User::orderBy('created_at', 'desc')->get();//latest first
        return view('admin.allUsers', compact('users'));
    }

    public function destroy($id){
        $user = User::findOrFail($id);

        //prevent accidental self-deete of admin
        if($user->role === 'admin'){
            return redirect()->back()->with('error', 'Cannot delete an admin');
        }

        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }
}
