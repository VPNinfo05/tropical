<div class="flex-none min-w-44 w-44 bg-gradient-to-r from-secondary700 to-primary shadow-inner border-r-4 border-secondary">
    <ul>
        <li class="h-36 w-36 m-auto rounded-full my-3 flex items-center" style="background: rgb(255 255 255 / 20%)">
            <img class="m-auto adm-sidebar-logo" src="{{asset('images/home/logo-tropical.png')}}" alt="">
        </li>
        @foreach ([
                'Home' => route('adm.home'),
                'Clientes' => route('adm.clientes.index'),
                'Produtos' => route('adm.produtos.index'),
                'Pedidos' => route('adm.pedidos.index'),
                'Usuários' => route('adm.users.index'),
                'Configurações' => route('adm.configuracoes.index'),
                'Estoque' => route('adm.estoques.index'),
                'Estoque Manual' => "#",
            ] as $label => $link)

            <li class="py-2 pl-3 uppercase tracking-wide text-sm" style="">
                <a href="{{$link}}" class="adm-nav-link {{substr(url()->current(), 0, strlen($link)) == $link ? 'active' : ''}}">{{$label}}</a>
            </li>

        @endforeach

        <li class="py-2 pl-3">

            <a href="#" onclick="$('#admFormLogout').submit();" class="adm-nav-link  uppercase tracking-wide text-sm" >Sair</a>

            <form id="admFormLogout" action="{{route('logout')}}" method="post">
                @csrf
            </form>

        </li>
    </ul>
</div>
