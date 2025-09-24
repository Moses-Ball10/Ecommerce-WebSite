<?php

namespace App\Http\Controllers;

use App\Models\users;
use Illuminate\Support\Facades\DB;
class AdminController extends Controller
{
    public function index()
    {
        $users = DB::table('users')->get();
        // return a view or do something with $users
        return view('admin_home_page', compact('users'));
    }

    public function destroy(users $user)
    {
        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully!');
    }
}
