{{-- resources/views/carrito/index.blade.php --}}
@extends('layouts.app')
@section('titulo', 'Mi Carrito')
 
@section('contenido')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem">
    <h1 style="color:var(--primary-dk); margin:0; font-weight:800;">Mi Carrito de Compras</h1>
    <a href="{{ route('productos.galeria') }}" class="btn btn-outline btn-sm">
        &larr; Seguir comprando
    </a>
</div>
 
@if(empty($productos))
    <div class="card" style="text-align:center; padding:3rem">
        <p style="font-size:1.1rem; color:var(--text-light); margin-bottom:1.5rem">
            Tu carrito está vacío.
        </p>
        <a href="{{ route('productos.galeria') }}" class="btn btn-primary">
            Ver galería de productos
        </a>
    </div>
@else
    <div class="card">
        <table>
            <thead>
                <tr>
                    <th style="width:80px">Imagen</th>
                    <th>Producto</th>
                    <th>Precio unit.</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($productos as $item)
                <tr>
                    <td>
                        @if($item['producto']->foto && file_exists(public_path('img/productos/' . $item['producto']->foto)))
                            <img src="{{ asset('img/productos/' . $item['producto']->foto) }}"
                                 style="width:60px; height:60px; object-fit:cover; border-radius:6px">
                        @else
                            <div style="width:60px;height:60px;background:#eee;border-radius:6px; display:flex; align-items:center; justify-content:center; font-size:1.5rem;">📸</div>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $item['producto']->nombre }}</strong><br>
                        <span style="color:var(--text-light);font-size:.85rem">{{ $item['producto']->marca }}</span>
                    </td>
                    <td>S/. {{ number_format($item['producto']->precio, 2) }}</td>
                    <td>
                        <div style="display:flex; align-items:center; gap:.5rem">
                            <form action="{{ route('carrito.quitar', $item['producto']->id_producto) }}" method="POST" style="margin:0;">
                                @csrf
                                <button class="btn btn-danger btn-sm">-</button>
                            </form>
                            <strong>{{ $item['cantidad'] }}</strong>
                            <form action="{{ route('carrito.agregar', $item['producto']->id_producto) }}" method="POST" style="margin:0;">
                                @csrf
                                <button class="btn btn-success btn-sm">+</button>
                            </form>
                        </div>
                    </td>
                    <td><strong>S/. {{ number_format($item['subtotal'], 2) }}</strong></td>
                    <td>
                        <form action="{{ route('carrito.quitar', $item['producto']->id_producto) }}" method="POST" style="margin:0;">
                            @csrf
                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('¿Quitar este producto del carrito?')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
 
        {{-- Resumen y acciones --}}
        <div style="display:flex; justify-content:flex-end; margin-top:1.5rem; gap:1rem; align-items:center; flex-wrap:wrap;">
            <form action="{{ route('carrito.vaciar') }}" method="POST" style="margin:0;">
                @csrf
                <button class="btn btn-outline" onclick="return confirm('¿Vaciar el carrito?')">
                    Vaciar carrito
                </button>
            </form>
            
            <div style="font-size:1.3rem; font-weight:700; color:var(--primary)">
                Total: S/. {{ number_format($total, 2) }}
            </div>
            
            <a href="{{ route('carrito.confirmacion') }}" class="btn btn-success" style="font-weight:700;">
                🚀 Confirmar Compra y Pagar
            </a>
        </div>
    </div>
@endif
@endsection