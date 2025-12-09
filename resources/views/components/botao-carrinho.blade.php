<div class="flex absolute left-0 z-20">
    <button onclick="window.location.href='{{route('cart.index')}}'" class="material-icons-outlined mdc-top-app-bar__action-item mdc-icon-button pr-3" aria-label="Carrinho">shopping_cart</button>
    <div class="w-6 h-6 py-3">
        <div class="absolute w-6 h-6 -ml-2 bg-white rounded-full flex justify-center">
            <span class="text-sm text-primary self-center font-bold">
                {{Cart::getTotalQuantity()}}
            </span>
        </div>
    </div>
</div>