{{-- resources/views/productos/galeria.blade.php --}}
@extends('layouts.app')
@section('titulo', 'Galeria de Productos')
 
@section('contenido')
 
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; flex-wrap:wrap; gap:1rem;">
    <h1 style="color:var(--primary-dk); margin:0; font-weight:800;">
        Galería de Productos
        <span style="font-size:1rem; font-weight:normal; color:var(--text-light)">
            ({{ $productos->count() }} productos)
        </span>
    </h1>
    <a href="{{ route('productos.index') }}" class="btn btn-outline btn-sm">Ver como tabla</a>
</div>

<div style="display:flex; gap:1.5rem; margin-bottom:2.5rem; flex-wrap:wrap; align-items:center; background:#FFF; border:2px solid var(--border); padding:1.5rem; border-radius:12px;">
    
    <div class="form-group" style="margin-bottom:0; flex:1; min-width:220px;">
        <label for="filtro-categoria" style="font-weight:700; color:var(--text); margin-bottom:.4rem; display:block;">Filtrar por Categoría:</label>
        <select id="filtro-categoria" onchange="location = this.value;" style="width:100%; padding:.6rem 1rem; border:2px solid var(--border); border-radius:12px; font-weight:600;">
            <option value="{{ route('productos.galeria') }}">✨ Mostrar Todas</option>
            @foreach($categorias ?? \App\Models\Categoria::all() as $cat)
                <option value="{{ route('productos.galeria', ['categoria' => $cat->id_categoria ?? $cat->id]) }}" 
                    {{ request('categoria') == ($cat->id_categoria ?? $cat->id) ? 'selected' : '' }}>
                    📁 {{ $cat->descripcion ?? $cat->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group" style="margin-bottom:0; flex:1; min-width:260px;">
        <label for="buscador-nombre" style="font-weight:700; color:var(--text); margin-bottom:.4rem; display:block;">🔍 Buscar Producto en tiempo real:</label>
        <input type="text" id="buscador-nombre" placeholder="Escribe el nombre del producto..." style="width:100%; padding:.6rem 1rem; border:2px solid var(--border); border-radius:12px;">
    </div>

</div>
 
@if($productos->isEmpty())
    <div class="alert alert-info">No se encontraron productos en esta categoría.</div>
@else
    <div class="galeria-grid" id="contenedor-productos">
        @foreach($productos as $producto)
        <div class="producto-card" data-nombre="{{ strtolower($producto->nombre) }}">
 
            {{-- Imagen del producto --}}
            @if($producto->foto && file_exists(public_path('img/productos/' . $producto->foto)))
                <img src="{{ asset('img/productos/' . $producto->foto) }}" alt="{{ $producto->nombre }}">
            @else
                <div class="no-foto">📸 Sin imagen</div>
            @endif
 
            <div class="card-body">
                <h3 style="font-weight:800; margin-bottom:.3rem;">{{ $producto->nombre }}</h3>
                <p class="marca" style="margin-bottom:.8rem;">{{ $producto->marca }}</p>
 
                {{-- RETO 2: Badge de stock adaptado para incluir Stock == 0 --}}
                @if($producto->stock <= 0)
                    <span class="badge-categoria" style="background:#FEE2E2; color:#991B1B; border-color:#FCA5A5; font-weight:800;">🔴 AGOTADO</span>
                @elseif($producto->stock > 20)
                    <span class="badge-categoria badge-stock-ok">Stock: {{ $producto->stock }}</span>
                @elseif($producto->stock > 5)
                    <span class="badge-categoria badge-stock-warn">Stock: {{ $producto->stock }}</span>
                @else
                    <span class="badge-categoria badge-stock-low">Stock bajo: {{ $producto->stock }}</span>
                @endif
 
                <p class="precio" style="font-weight:800; margin-top:1rem;">S/. {{ number_format($producto->precio, 2) }}</p>
            </div>
 
            <div class="card-footer">
                <span class="badge-categoria" style="max-width:45%; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                    {{ $producto->categoria->descripcion ?? 'Sin cat.' }}
                </span>
                
                <div style="display:flex; gap:.4rem; align-items:center;">
                    <a href="{{ route('productos.show', $producto->id_producto) }}" class="btn btn-outline btn-sm">Ver</a>
                    
                    @if($producto->stock <= 0)
                        <button type="button" class="btn btn-danger btn-sm" style="cursor:not-allowed; opacity:0.65; font-weight:700;" disabled>
                            ❌ Agotado
                        </button>
                    @else
                        <form action="{{ route('carrito.agregar', $producto->id_producto) }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">+ Carrito</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif
 
<script>
    document.addEventListener("DOMContentLoaded", function() {
        let buscador = document.getElementById('buscador-nombre');
        if(buscador) {
            buscador.addEventListener('keyup', function(e) {
                let filtroBusqueda = e.target.value.toLowerCase().trim();
                let tarjetasProductos = document.querySelectorAll('.producto-card');

                tarjetasProductos.forEach(tarjeta => {
                    let nombreActual = tarjeta.getAttribute('data-nombre');
                    if (nombreActual.includes(filtroBusqueda)) {
                        tarjeta.style.display = "flex"; 
                    } else {
                        tarjeta.style.display = "none";
                    }
                });
            });
        }
    });
</script>
 
@endsection