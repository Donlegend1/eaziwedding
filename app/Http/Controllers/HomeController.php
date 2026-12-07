<?php

namespace App\Http\Controllers;

use App\Models\Rsvp;
use App\Models\Wedding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.home');
        }
        $weddingQuery = Wedding::where('user_id', auth()->id());
        $weddingCount = (clone $weddingQuery)->count();
        $thisMonth = (clone $weddingQuery)->whereMonth('created_at', date('m'))->count();
        $recentWeddings = (clone $weddingQuery)->latest()->take(5)->get();
        $rsvpCount = Rsvp::whereHas('wedding', function ($query) {
            $query->where('user_id', auth()->id());
        })->count();

        return view('home', compact('weddingCount', 'thisMonth', 'recentWeddings', 'rsvpCount')); 
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password); 
        }

        $user->save();

        return redirect('/home')->with('success', 'Profile updated.');
    }

    public function destroy()
    {
        $user = Auth::user();
        $user->delete();

        return redirect('/')->with('success', 'Account deleted.');
    }

}
