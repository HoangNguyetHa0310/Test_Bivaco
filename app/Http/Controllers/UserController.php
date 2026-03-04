<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display all distributors (NPP)
     */
    public function index()
    {
        $users = User::with('parent', 'children')->get();
        return view('users.index', compact('users'));
    }

    /**
     * Show create distributor form
     */
    public function create()
    {
        $parents = User::where('status', 'active')->get();
        return view('users.create', compact('parents'));
    }

    /**
     * Store new distributor
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'npp_code' => 'required|string|unique:users',
            'parent_id' => 'nullable|exists:users,id',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        User::create($validated);

        return redirect()->route('users.index')->with('success', 'Tạo nhà phân phối thành công!');
    }

    /**
     * Show distributor details
     */
    public function show(User $user)
    {
        $user->load('parent', 'children', 'orders', 'bonuses');
        $currentMonth = now()->month;
        $currentYear = now()->year;

        $personalRevenue = $user->orders()
            ->whereMonth('created_at', $currentMonth)
            ->whereYear('created_at', $currentYear)
            ->where('status', 'completed')
            ->sum('total_amount');

        $qualifiedBranches = $user->children()
            ->get()
            ->filter(function ($child) use ($currentMonth, $currentYear) {
                $branchRevenue = $child->orders()
                    ->whereMonth('created_at', $currentMonth)
                    ->whereYear('created_at', $currentYear)
                    ->where('status', 'completed')
                    ->sum('total_amount');
                return $branchRevenue >= 250000000;
            })->count();

        return view('users.show', compact('user', 'personalRevenue', 'qualifiedBranches'));
    }

    /**
     * Edit distributor
     */
    public function edit(User $user)
    {
        $parents = User::where('status', 'active')->where('id', '!=', $user->id)->get();
        return view('users.edit', compact('user', 'parents'));
    }

    /**
     * Update distributor
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'npp_code' => 'required|string|unique:users,npp_code,' . $user->id,
            'parent_id' => 'nullable|exists:users,id',
            'status' => 'required|in:active,inactive',
        ]);

        $user->update($validated);

        return redirect()->route('users.show', $user)->with('success', 'Cập nhật nhà phân phối thành công!');
    }
}
