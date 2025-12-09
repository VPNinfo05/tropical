<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Endereco;
use Illuminate\Http\Request;
use Socialite;
use App\Models\User;
use Exception;
use Auth;

class SocialLoginController extends Controller
{
    public function redirect_social_media($driver)
    {
        return Socialite::driver($driver)->redirect();
    }

    public function callback_social_media(Request $request, $driver)
    {
        try {

            $socialite = Socialite::driver($driver)->stateless()->user();

            $user = User::register(['email' => $socialite->getEmail() , 'name' => $socialite->getName(), 'password' => 'password']);

            Auth::login($user);

            // Caso user logado vai setar já o valor mínimo
            $this->setValorMinimo($request, new Endereco);

            return redirect('/cardapio');

        } catch (Exception $e) {
            throw $e;
        }
    }
}
