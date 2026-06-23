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
        $users = User::with('weddings')->latest()->paginate(10);
        $totalUsers = User::count();
        $totalWeddings = Wedding::count();
        $publishedWeddings = Wedding::where('is_published', true)->count();
        $totalPayments = Wedding::where('payment_status', 'success')->count();
        $totalRevenue = $totalPayments * 5000;
        
        $recentWeddings = Wedding::with('user')->latest()->take(5)->get();
        
        return view('admin.home', compact('users', 'totalUsers', 'totalWeddings', 'publishedWeddings', 'totalPayments', 'totalRevenue', 'recentWeddings'));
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

    public function weddings(Request $request)
    {
        $search = $request->input('search');

        $weddings = Wedding::with('user')
            ->when($search, function ($query, $search) {
                $query->where('bride_name', 'like', "%{$search}%")
                      ->orWhere('groom_name', 'like', "%{$search}%")
                      ->orWhere('wedding_name', 'like', "%{$search}%")
                      ->orWhere('state', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        $weddings->appends(['search' => $search]);
        
        $totalWeddings = Wedding::count();
        $publishedCount = Wedding::where('is_published', true)->count();
        $unpublishedCount = Wedding::where('is_published', false)->count();

        return view('admin.weddings.index', compact('weddings', 'totalWeddings', 'publishedCount', 'unpublishedCount'));
    }

    public function singleWedding(Wedding $wedding)
    {
        $wedding->load(['user', 'events', 'gallery', 'weddingColor', 'coupleDetails']);
        return view('admin.weddings.show', compact('wedding'));
    }

    public function updateWeddingDetails(Request $request, Wedding $wedding)
    {
        $request->validate([
            'bride_name' => 'required|string|max:255',
            'groom_name' => 'required|string|max:255',
            'wedding_date' => 'required|date',
            'state' => 'required|string',
            'is_published' => 'required|boolean',
            'white_venue' => 'nullable|string|max:255',
            'trad_venue' => 'nullable|string|max:255',
            'slogan' => 'nullable|string|max:255',
        ]);

        $wedding->update($request->all());

        return redirect()->back()->with('success', 'Wedding details updated successfully');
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

    public function payments(Request $request)
    {
        $search = $request->input('search');

        $payments = Wedding::with('user')
            ->where('payment_status', 'success')
            ->when($search, function ($query, $search) {
                $query->where('bride_name', 'like', "%{$search}%")
                      ->orWhere('groom_name', 'like', "%{$search}%")
                      ->orWhere('wedding_name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        $payments->appends(['search' => $search]);

        $totalRevenue = Wedding::where('payment_status', 'success')->count() * 5000;
        $pendingRevenue = Wedding::where('payment_status', 'pending')->count() * 5000;
        $totalTransactions = Wedding::where('payment_status', 'success')->count();

        return view('admin.payments.index', compact('payments', 'totalRevenue', 'pendingRevenue', 'totalTransactions'));
    }
}
