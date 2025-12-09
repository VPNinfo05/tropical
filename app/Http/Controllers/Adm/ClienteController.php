<?php

namespace App\Http\Controllers\Adm;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\ClienteRepository;
use App\Http\Requests\Adm\StoreClienteRequest;
use App\Http\Requests\Adm\UpdateClienteRequest;
use App\Models\User;
use App\Models\Cliente;
use Auth;
use DB;

class ClienteController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(ClienteRepository $repository)
    {
        $this->middleware('auth.adm');
        $this->repository = $repository;
    }

    public function index(Request $request)
    {
        if($request->has('search'))
        {
            $clientes = $this->search($request->input('search'));
        }
        else
        {
            $clientes = Cliente::whereDoesntHave('user', function($userQuery){
                $userQuery->has('funcionario');
            })->paginate(15);
        }
        return view('adm.clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('adm.clientes.create', [
            'cliente' => new Cliente,
        ]);
    }

    public function store(StoreClienteRequest $request)
    {
        try {
            $validated = $request->validated();
            DB::beginTransaction();
            $user = User::create([
                'name' => $validated['nome'],
                'email' => $validated['email'],
                'password' => bcrypt($validated['senha']),
            ]);
            $cliente = Cliente::create([
                'user_id' => $user->id,
                'nome' => $user->name,
                'telefone' => $validated['telefone'],
                'celular' => $validated['celular'],
                'status' => $validated['status'],
                'e_cliente_vip' => $validated['e_cliente_vip'],
                'e_grupo_deposito' => $validated['e_grupo_deposito']
            ]);
            DB::commit();
            return redirect()->route('adm.clientes.edit', ['cliente' => $cliente]);
        } catch (\Exception $e) {
            DB::rollback();
        }
    }

    public function show(Cliente $cliente)
    {
        return redirect()->route('adm.clientes.edit', ['cliente' => $cliente]);
    }

    public function edit(Cliente $cliente)
    {
        return view('adm.clientes.edit', [
            'cliente' => $cliente,
            'enderecos' => $cliente->user->enderecos
        ]);
    }

    public function update(UpdateClienteRequest $request, Cliente $cliente)
    {
        $validated = $request->validated();

        try{
            $validated = $request->validated();
            DB::beginTransaction();
            $cliente->user->update([
                'name' => $validated['nome'],
                'email' => $validated['email'],
                'password' => $validated['senha']? bcrypt($validated['senha']) : $cliente->user->password,
            ]);
            $cliente->update([
                'nome' => $validated['nome'],
                'telefone' => $validated['telefone'],
                'celular' => $validated['celular'],
                'status' => $validated['status'],
                'e_cliente_vip' => $validated['e_cliente_vip'],
                'e_grupo_deposito' => $validated['e_grupo_deposito']
            ]);
            DB::commit();

            return view('adm.clientes.edit', [
                'cliente' => $cliente,
                'enderecos' => $cliente->user->enderecos
            ])->with('success', 'Atualizado com Sucesso!');

        }catch(\Exception $e){

            DB::rollback();
            return back()->withInput()->with('msg_error', $e->getMessage());
        }

    }

    public function destroy(Cliente $cliente)
    {

    }
    private function search($dados)
    {
        $query = Cliente::query();

        $query->whereDoesntHave('user', function($query){
            $query->has('funcionario');
        });

        if(isset($dados['nome'])){
            $query->where('nome', 'like', "%{$dados['nome']}%");
        }

        if(isset($dados['email'])){
            $query->whereHas('user', function ($q) use($dados){
                    $q->where('email', 'like', "%{$dados['email']}%");
            });
        }

        // if($dados['cpf'])
        // {
        //     $query->whereHas('cliente', function ($q) use($dados){
        //             $q->where('documento', 'like', "%{$dados['cpf']}%");
        //     });
        // }

        return $query->paginate(15);

    }
}
