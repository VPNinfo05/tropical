<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];
    protected static $logFillable = true;

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function cliente()
    {
        return $this->hasOne(Cliente::class);
    }
    public function funcionario(){
        return $this->hasOne(Funcionario::class);
    }
    public function enderecos(){
        return $this->hasMany(Endereco::class);
    }
    
    public function has_endereco_ativo()
    {
        return $this->enderecos()->where("status", 1)->count() > 0;
    }

    public static function register($data)
    {
        /**
         * Usando FirstOrCreate caso o cliente já tenha feito cadastro via Redes Sociais. 
         * Exemplo:
         * Register via facebook -> email@exemplo.com   [Create]
         * Register via google -> email@exemplo.com     [First]
         * Register via e-mail -> email@exemplo.com     [First]
         */
        $user = User::firstOrCreate(
            ['email' => $data['email'] ], 
            ['name' => $data['name'], 'password' => bcrypt($data['password'])]
        );

        $cliente = Cliente::firstOrCreate(
            ['user_id' => $user->id ],
            ['nome' => $user->name,
            'documento' =>  null,
            'celular' => null,
            'telefone' => null,
            'status' => 1,
            'e_cliente_vip' => 0 ,
            'e_grupo_deposito' => 0
        ]);
        
        return $user;
    }

    public function first_name(){
        
        if( strlen($this->name) )
            foreach(explode(" ", $this->name) as $item)
                return $item;

        return $this->name;
    }
}
