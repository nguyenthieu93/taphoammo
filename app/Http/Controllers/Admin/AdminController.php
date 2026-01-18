<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return Admin::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => ['required'],
            'name' => ['required'],
            'avatar' => ['required'],
            'is_active' => ['required'],
        ]);

        return Admin::create($request->validated());
    }

    public function show(Admin $admin)
    {
        return $admin;
    }

    public function update(Request $request, Admin $admin)
    {
        $request->validate([
            'username' => ['required'],
            'name' => ['required'],
            'avatar' => ['required'],
            'is_active' => ['required'],
        ]);

        $admin->update($request->validated());

        return $admin;
    }

    public function destroy(Admin $admin)
    {
        $admin->delete();

        return response()->json();
    }
}
