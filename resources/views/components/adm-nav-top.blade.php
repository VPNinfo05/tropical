<div class="">
    <p class="py-3 px-3 bg-white text-primary text-2xl shadow">
        {{ preg_replace( ['/Users/', '/coes/', '/oes/', '/caos/'], ['Usuários','ções','ões', 'ção'], ucwords(str_replace('-',' ',Request::segment(2))))}}
    </p>

    <span class="App__Breadcrumb font-ubuntu font-medium text-xs text-secondary700 flex items-center tracking-wide mx-3 mt-3 uppercase">
            
        <?php $link = "" ?>
        @for($i = 1; $i <= count(Request::segments()); $i++)
            @if($i < count(Request::segments()) & $i > 0)
            <?php $link .= "/" . Request::segment($i); ?>
            <a href="<?= $link ?>">{{ preg_replace( ['/Users/', '/coes/', '/oes/', '/caos/'], ['Usuários','ções','ões', 'ção'], ucwords(str_replace('-',' ',Request::segment($i))))}}</a>&nbsp; /&nbsp;
            @else {{preg_replace( ['/Users/', '/coes/', '/oes/', '/caos/'], ['Usuários','ções','ões', 'ção'], ucwords(str_replace('-',' ',Request::segment($i))))}}
            @endif
        @endfor
    </span>

</div>