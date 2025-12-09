<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\UpdateUserPasswordRequest;

use Illuminate\Http\Request;
use Auth;
use DB;

class UserController extends Controller
{
    public function show()
    {
        return view('users.show', [
            'user' => Auth::user()
        ]);
    }
    public function edit(User $user)
    {
        return view('users.edit', [
            'user' => Auth::user()
        ]);
    }
    public function update(UpdateUserRequest $request)
    {
        try {
            $validated = $request->validated();
            DB::beginTransaction();
            $user = Auth::user();
            $user->update([
                'name'  => $validated['nome'],
                'email' => $validated['email']
            ]);
            $user->cliente->update([
                'nome' => $user->name,
                'celular'  => $validated['celular'],
                'telefone' => $validated['telefone']
            ]);
            DB::commit();
            return redirect()->route('users.edit')->with('success', 'Atualizado com sucesso.');
        } catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Falha ao atualizar cadastro.')->withInput();
        }
    }
    public function editPassword()
    {
        return view('users.edit_password', [
            'user' => Auth::user()
        ]);
    }

    public function updatePassword(UpdateUserPasswordRequest $request)
    {
        try {
            $validated = $request->validated();
            DB::beginTransaction();
            $user = Auth::user();
            $user->update([
                'password' => bcrypt($validated['password'])
            ]);
            DB::commit();
            return redirect()->route('users.edit_password')->with('success', 'Atualizado com sucesso.');
        } catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Falha ao atualizar senha.')->withInput();
        }
    }

}
