{{-- resources/views/home.blade.php --}}
@extends('layouts.app')

@section('titulo', 'Panel de Control')

@section('contenido')

@auth
    <div class="alert alert-success">
        🚀 ¡Hola de nuevo, <strong>{{ Auth::user()->name }}</strong>! Has ingresado correctamente al sistema.
    </div>
@endauth

<div class="card">
    <h1 style="color: var(--primary); margin-bottom: .5rem; font-weight: 800;">Panel de Administración</h1>
    <p style="color: var(--text-light); margin-bottom: 2.5rem; font-weight: 500;">
        Resumen general y estado actual del catálogo de productos de DAI.
    </p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
        
        <div style="background: var(--gradient); color: #fff; border-radius: var(--radius); padding: 2rem; text-align: center; box-shadow: 0 8px 25px rgba(255, 0, 122, 0.25);">
            <div style="font-size: 3.5rem; font-weight: 800; line-height: 1;">{{ $totalCategorias ?? 0 }}</div>
            <div style="margin-top: .5rem; font-weight: 700; opacity: .9; letter-spacing: 0.5px; text-transform: uppercase; font-size: 0.85rem;">Categorías Creadas</div>
        </div>

        <div style="background: var(--secondary); color: #fff; border-radius: var(--radius); padding: 2rem; text-align: center; box-shadow: 0 8px 25px rgba(112, 0, 255, 0.25);">
            <div style="font-size: 3.5rem; font-weight: 800; line-height: 1;">{{ $totalProductos ?? 9 }}</div>
            <div style="margin-top: .5rem; font-weight: 700; opacity: .9; letter-spacing: 0.5px; text-transform: uppercase; font-size: 0.85rem;">Productos en Catálogo</div>
        </div>
        
    </div>

    <hr style="border: none; height: 2px; background: var(--border); margin-bottom: 2.5rem;">

    <h3 style="color: var(--text); margin-bottom: 1rem; font-weight: 800;">🔒 Opciones de Inicio de Sesión</h3>
    
    <div style="background: #FAFBFE; border: 2px solid var(--border); border-radius: var(--radius); padding: 1.5rem;">
        <table style="width: 100%; border-collapse: collapse; border: none; margin-top: 0;">
            <tbody>
                <tr>
                    <td style="padding: .8rem; font-weight: 700; color: var(--text-light); width: 40%; border: none; background: transparent;">Usuario Autenticado:</td>
                    <td style="padding: .8rem; font-weight: 600; color: var(--text); border: none; background: transparent;">
                        @auth {{ Auth::user()->name }} @else Invitado @endauth
                    </td>
                </tr>
                <tr>
                    <td style="padding: .8rem; font-weight: 700; color: var(--text-light); border: none; background: transparent;">Correo Electrónico:</td>
                    <td style="padding: .8rem; font-weight: 600; color: var(--text); border: none; background: transparent;">
                        @auth {{ Auth::user()->email }} @else N/A @endauth
                    </td>
                </tr>
                <tr>
                    <td style="padding: .8rem; font-weight: 700; color: var(--text-light); border: none; background: transparent;">Estado de Sesión:</td>
                    <td style="padding: .8rem; border: none; background: transparent;">
                        @auth
                            <span style="background: #D1FAE5; color: #065F46; padding: .3rem .8rem; border-radius: 30px; font-size: .85rem; font-weight: 700;">Activa y Conectada</span>
                        @else
                            <span style="background: #FEE2E2; color: #991B1B; padding: .3rem .8rem; border-radius: 30px; font-size: .85rem; font-weight: 700;">Inactiva</span>
                        @endauth
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection