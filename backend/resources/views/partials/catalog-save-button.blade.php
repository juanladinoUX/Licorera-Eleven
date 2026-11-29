@auth
    @if(auth()->user()->Rol_User === 'Cliente' && (bool) auth()->user()->estado)
        <button type="button"
                class="eleven-save-trigger"
                data-eleven-save
                data-item-id="{{ (int) $product->ID_Product }}"
                data-item-name="{{ $product->Nombre_Product }}"
                data-item-image="{{ $product->imageUrl() }}"
                aria-label="Guardar {{ $product->Nombre_Product }} en mi lista"
                aria-pressed="false"
                title="Guardar en mi lista de productos">
            <i class="fa-solid fa-cart-plus" aria-hidden="true"></i>
        </button>
    @endif
@else
    <a class="eleven-save-trigger" href="{{ route('login') }}"
       aria-label="Iniciar sesión para guardar {{ $product->Nombre_Product }}"
       title="Inicia sesión para guardar en tu lista">
        <i class="fa-solid fa-cart-plus" aria-hidden="true"></i>
    </a>
@endauth
