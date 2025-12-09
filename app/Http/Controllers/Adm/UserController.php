<?php

namespace App\Http\Controllers\Adm;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Adm\StoreUserRequest;
use App\Http\Requests\Adm\UpdateUserRequest;
use App\Models\User;
use App\Models\Funcionario;
use App\Models\Cliente;
use App\Models\Loja;
use Auth;
use DB;

class UserController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth.adm');
        
    }

    public function index(Request $request)
    {
        if($request->has('search')){
            $users = $this->search($request->input('search'));
        }else{
            $users = User::whereHas('funcionario')->paginate(15);
        }
        return view('adm.users.index', compact('users'));
    }

    public function create()
    {
        return view('adm.users.create', [
            'user' => new User,
            'lojas' => Loja::all()
        ]);
    }

    public function store(StoreUserRequest $request)
    {
        try {
            $validated = $request->validated();
            DB::beginTransaction();
            // Cria o usuário
            $user = User::create([
                'name' => $validated['nome'],
                'email' => $validated['email'],
                'password' => bcrypt($validated['senha']),
            ]);
            // Cria o cliente que também armazena as informações do funcionário
            $cliente = Cliente::create([
                'user_id' => $user->id,
                'nome' => $user->name,
                'telefone' => $validated['telefone'],
                'celular' => $validated['celular'],
                'status' => $validated['status'],
                'e_cliente_vip' => $validated['e_cliente_vip'],
                'e_grupo_deposito' => $validated['e_grupo_deposito']
            ]);
            // Cria o funcionário
            $funcionario = Funcionario::create([
                'user_id' => $user->id,
                'loja_id' => $validated['loja'],
                'perfil'  => 'admin'
            ]);
            DB::commit();
            return redirect()->route('adm.users.edit', ['user' => $user])->with('success', 'Criado com sucesso!');
        } catch (Exception $e) {
            DB::rollback();
            return back()->withInput()->with('msg_error', 'Falha ao criar usuário');
        }
    }

    public function show(User $user)
    {
        return redirect()->route('adm.users.edit', ['user' => $user]);
    }

    public function edit(User $user)
    {
        return view('adm.users.edit',[
            'user' => $user,
            'lojas' => Loja::all()
        ]);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        try{
            $validated = $request->validated();
            DB::beginTransaction();

            $user->update([
                'name' => $validated['nome'],
                'email' => $validated['email'],
                'password' => $validated['senha']? bcrypt($validated['senha']) : $user->password,
            ]);
        
            $user->cliente->update([
                'nome' => $user->name,
                'telefone' => $validated['telefone'],
                'celular' => $validated['celular'],
                'status' => $validated['status'],
                'e_cliente_vip' => $validated['e_cliente_vip'],
                'e_grupo_deposito' => $validated['e_grupo_deposito']
            ]);

            $user->funcionario->update([
                'loja_id' => $validated['loja']
            ]);
    
            DB::commit();
            return redirect()->route('adm.users.edit', [
                'user' => $user,
                'lojas' => Loja::all()
            ])->with('success', 'Atualizado com Sucesso!');
        }catch(Exception $e){
            DB::rollback();
            return back()->withInput()->with('msg_error', 'Falha ao atualizar o usuário');
        }

    }

    public function destroy(User $user)
    {

    }

    private function search($dados){
        $query = User::query();

        $query->whereHas('funcionario');
        
        $query->where('name', 'like', "%{$dados['nome']}%");

        $query->where('email', 'like', "%{$dados['email']}%");
            
        // if($dados['cpf'])
        // {
        //     $query->whereHas('cliente', function ($q) use($dados){
        //             $q->where('documento', 'like', "%{$dados['cpf']}%");
        //     });
        // }

        return $query->paginate(15);
            
    }
}
