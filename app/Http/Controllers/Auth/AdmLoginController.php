<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Adm\LoginRequest;
use App\Models\User;
use Exception;
use Auth;

class AdmLoginController extends Controller
{
    public function index()
    {
        try{
            
            if( Auth::check() )
                if( $this->is_user_adm( Auth::user() ) )
                    return redirect()->route('adm.home');
    
            return view('adm.index'); 

        }catch(Exception $e){
            return view('adm.index')->with('msg_error', $e->getMessage() );
        }
    }

    public function login(LoginRequest $request)
    {
        try { 
           
            $validated = $request->validated();
            $user = User::whereEmail($validated['email'])->first();
            $this->is_validated_user_adm( $validated, $user);
            
            Auth::login($user);

            return redirect()->route('adm.home');

        } catch (Exception $e) {
            return view('adm.index')->withInput($validated)->with('msg_error', $e->getMessage() );
        }
    }

    private function is_validated_user_adm(array $validated, User $user = null )
    {
        try{

            if( $user == null ) throw new Exception("Usuário ou senha incorretos", 1);
            if( Hash::check( $validated['password'], $user->password ) == false ) throw new Exception("Usuário ou senha incorretos", 1);
            
            return $this->is_user_adm($user);

        }catch(Exception $e){
            throw $e;
        }
    }

    private function is_user_adm(User $user)
    {
        try{

            if( $user->funcionario == null ) throw new Exception("User $user->name sem permissão a área administrativa", 1);    
            return true;

        }catch(Exception $e){
            throw $e;
        }
    }
}
