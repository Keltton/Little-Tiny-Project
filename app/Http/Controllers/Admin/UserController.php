<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\Fluent\Concerns\Has;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.usuarios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, User $user)
    {
        $validated = $request->validate([
          'nome' => 'required|min:2|max:150' ,  
          'cpf' => 'required|min:11|numeric',   
          'matricula' => 'required|min:2|max:7',
          'password'=> 'required|min:5|max:100'
        ]);

        if ($user->where('cpf', $validated['cpf'])->exists()||$user->where('matricula', $validated['matricula'])->exists()) {
            return redirect()->back()->withInput()->with('status','Cpf ou Matricula já cadastrados!');
        } else {
            $user = $user->fill($validated);
            $user->password = Hash::make($validated['password']);  
            $user->save();       
        }
        return 'usuario cadastrado com sucesso!';
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
