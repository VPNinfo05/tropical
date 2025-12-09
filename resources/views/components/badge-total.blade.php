<div class="flex flex-col text-right absolute right-0 pr-3">
    <span class="text-xs tracking-wider leading-4">TOTAL</span>
    <span class="text-xs tracking-wider truncate leading-4">
        R$ {{number_format(Cart::getSubTotal(), 2, ',', '.')}}
    </span>
</div>