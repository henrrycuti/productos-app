{{-- resources/views/carrito/confirmacion.blade.php --}}
@extends('layouts.app')
@section('titulo', 'Pedido Confirmado')
 
@section('contenido')
<div class="card" style="max-width: 600px; margin: 3rem auto; text-align: center; padding: 3rem; border-radius: 16px; box-shadow: var(--shadow);">
    <div style="font-size: 4rem; margin-bottom: 1rem;">🎉</div>
    <h1 style="color: var(--success); margin-bottom: 0.5rem; font-weight: 800;">¡Pedido Confirmado Exitosamente!</h1>
    <p style="color: var(--text-light); font-size: 1.1rem; margin-bottom: 2rem;">Tu orden ha sido procesada y el stock ha sido actualizado.</p>
    
    <div style="background: #F3F4F6; padding: 1.5rem; border-radius: 12px; text-align: left; margin-bottom: 2rem; border: 1px solid var(--border);">
        <p style="margin: 0 0 0.6rem 0; font-size: 1rem;"><strong>👤 Cliente:</strong> {{ Auth::user()->name }}</p>
        <p style="margin: 0; font-size: 1rem;"><strong>📅 Fecha y Hora de Compra:</strong> {{ now()->format('d/m/Y h:i A') }}</p>
    </div>

    <a href="{{ route('productos.galeria') }}" class="btn btn-primary" style="width: 100%; font-weight: 700; padding: 0.8rem;">
        🛒 Volver a la Galería
    </a>
</div>
@endsection