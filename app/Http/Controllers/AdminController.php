<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Wedding;
use App\Models\Subscription;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::with('weddings')->paginate(10);
        $totalUsers = User::count();
        $totalWeddings = Wedding::count();
        $totalPayments = Wedding::where('payment_status', 'success')->count();
        return view('admin.home', compact('users', 'totalUsers', 'totalWeddings', 'totalPayments'));
    }

    public function users(Request $request)
    {
        $search = $request->input('search');

        $users = User::withCount('weddings')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            })
            ->paginate(10);

        $users->appends(['search' => $search]);
        $weddingCount = Wedding::count();
        $usersWithWedding = $users->where('weddings_count', '>', 0)->count();
        $usersWithoutWedding = $users->where('weddings_count', 0)->count();
    // dd($users);
        return view('admin.users.index', compact('users', 'weddingCount', 'usersWithWedding', 'usersWithoutWedding'));
    }

    public function singleUser(User $user)
    {
        $user = User::with('weddings')->find($user->id);
        $weddings = Wedding::where('user_id', $user->id)->get();
        return view('admin.users.show', compact('user', 'weddings'));
    }

    public function editUser(User $user)
    {
        return redirect()->route('admin.users.show', $user->id);
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'role' => 'required|string',
        ]);

        $user->update($request->only('name', 'email', 'role'));

        return redirect()->back()->with('success', 'User updated successfully');
    }

    public function updateWedding(Request $request, Wedding $wedding)
    {
        $request->validate([
            'wedding_name' => 'required|string|max:255',
            'wedding_date' => 'required|date',
            'state' => 'required|string',
        ]);

        $wedding->update($request->only('wedding_name', 'wedding_date', 'state'));

        return redirect()->back()->with('success', 'Wedding updated successfully');
    }

    public function deleteWedding(Wedding $wedding)
    {
        $wedding->delete();
        return redirect()->back()->with('success', 'Wedding deleted successfully');
    }

    public function deleteUser(User $user)
    {
        $user->weddings()->delete();
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User and associated weddings deleted successfully');
    }
}
