<?php

namespace App\Http\Controllers;

use App\Models\UserAdmin;
use Illuminate\Http\Request;

class UserAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userAdmins = UserAdmin::latest()->get();
        return view('user-admins.index', compact('userAdmins'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user-admins.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => 'required|email|unique:user_admins,correo|max:255',
            'rol' => 'required|string|max:255',
        ]);

        UserAdmin::create($validated);

        return redirect()->route('user-admins.index')
            ->with('success', 'Usuario interno creado exitosamente.');
    }
}

