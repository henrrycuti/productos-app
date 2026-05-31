<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'ProductosApp') | DAI</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ── Variables CSS con Paleta Vibrante, Alegre y Enérgica ── */
        :root {
            --primary:      #FF007A; /* Rosa Neón / Fucsia Eléctrico */
            --primary-glow: rgba(255, 0, 122, 0.15);
            --secondary:    #7000FF; /* Morado Eléctrico */
            --gradient:     linear-gradient(135deg, #FF007A 0%, #7000FF 100%);
            --accent:       #00F5D4; /* Turquesa Neón muy vivo */
            --bg:           #F0F3F9; /* Fondo claro pero con matiz azulado alegre */
            --card-bg:      #FFFFFF; 
            --text:         #1E1B4B; /* Azul nocturno profundo (evita el negro aburrido) */
            --text-light:   #6366F1; /* Indigo alegre para textos secundarios */
            --border:       #E0E7FF; /* Bordes con tinte lila suave */
            --radius:       16px;    /* Esquinas más redondeadas y modernas */
            --shadow:       0 10px 25px -5px rgba(112, 0, 255, 0.08), 0 8px 16px -6px rgba(255, 0, 122, 0.05);
            --transition:   all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); /* Animaciones con rebote alegre */
        }
 
        /* ── Reset y base ── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Outfit', sans-serif; 
            background: var(--bg);
            color: var(--text); 
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }
        a { color: var(--primary); text-decoration: none; transition: var(--transition); }
        a:hover { color: var(--secondary); }
 
        /* ── Navbar con Degradado Lleno de Energía ── */
        .navbar {
            background: var(--gradient);
            padding: 1.2rem 2.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 30px rgba(112, 0, 255, 0.2);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .navbar .brand { 
            color: #FFF; 
            font-size: 1.6rem; 
            font-weight: 800; 
            letter-spacing: -0.5px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.15);
        }
        .navbar .brand span { 
            color: var(--accent); 
        }
        .navbar nav { display: flex; align-items: center; }
        .navbar nav a {
            color: rgba(255, 255, 255, 0.9); 
            margin-left: 1.6rem;
            font-size: 1rem; 
            font-weight: 600; 
            position: relative;
            padding: 0.2rem 0;
        }
        .navbar nav a::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; width: 0; height: 3px;
            background: var(--accent);
            border-radius: 4px;
            transition: var(--transition);
        }
        .navbar nav a:hover { color: #FFF; text-decoration: none; }
        .navbar nav a:hover::after { width: 100%; }
        
        /* Botón de Carrito Luminoso */
        .navbar .carrito-btn {
            background: #FFF; 
            color: var(--secondary); 
            border: none;
            padding: .6rem 1.4rem; 
            border-radius: 50px; 
            cursor: pointer;
            font-size: .95rem; 
            font-weight: 700; 
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }
        .navbar .carrito-btn:hover { 
            background: var(--accent);
            color: var(--text);
            transform: scale(1.05) translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 245, 212, 0.4);
        }
        .navbar .carrito-badge {
            background: var(--primary);
            color: #FFF;
            padding: 0.2rem 0.5rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 800;
            box-shadow: 0 2px 6px rgba(255, 0, 122, 0.3);
        }

        /* Botón Navbar Especial para Cerrar Sesión sin romper estilos en línea */
        .navbar .btn-nav-logout {
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.4);
            color: #FFF;
            margin-left: 1.5rem;
        }
        .navbar .btn-nav-logout:hover {
            background: #FFF;
            color: var(--primary);
            border-color: #FFF;
            transform: translateY(-2px);
        }
 
        /* ── Contenido principal ── */
        .main-content { max-width: 1200px; margin: 3rem auto; padding: 0 1.5rem; }
 
        /* ── Tarjetas con Bordes de Color Suave ── */
        .card {
            background: var(--card-bg); 
            border-radius: var(--radius);
            border: 2px solid var(--border);
            box-shadow: var(--shadow); 
            padding: 2.5rem;
            margin-bottom: 2rem;
        }
 
        /* ── Botones Súper Vistosos ── */
        .btn {
            display: inline-flex; 
            align-items: center;
            justify-content: center;
            padding: .7rem 1.6rem;
            border-radius: 12px; 
            font-weight: 700; 
            font-size: .95rem;
            cursor: pointer; 
            border: none; 
            transition: var(--transition);
        }
        .btn-primary { 
            background: var(--gradient); 
            color: #fff; 
            box-shadow: 0 6px 20px rgba(112, 0, 255, 0.25); 
        }
        .btn-primary:hover { 
            transform: translateY(-3px); 
            box-shadow: 0 8px 25px rgba(255, 0, 122, 0.35); 
        }
        .btn-success { 
            background: linear-gradient(135deg, #00F5D4 0%, #10B981 100%); 
            color: #0F172A; 
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.25); 
        }
        .btn-success:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0, 245, 212, 0.4); }
        .btn-danger  { background: #FF4A4A; color: #fff; }
        .btn-danger:hover { background: #E03535; transform: translateY(-1px); }
        
        .btn-outline { 
            background: transparent; 
            border: 2.5px solid var(--primary); 
            color: var(--primary); 
        }
        .btn-outline:hover { 
            background: var(--primary-glow); 
            transform: translateY(-2px); 
            text-decoration: none; 
        }
        .btn-sm { padding: .45rem 1.1rem; font-size: .85rem; border-radius: 8px; }
 
        /* ── Grid Divertido de la Galería ── */
        .galeria-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 2.5rem;
            margin-top: 2rem;
        }
        .producto-card {
            background: var(--card-bg); 
            border-radius: var(--radius);
            border: 2px solid var(--border);
            box-shadow: var(--shadow); 
            overflow: hidden;
            transition: var(--transition);
            display: flex; 
            flex-direction: column;
            position: relative;
        }
        .producto-card:hover { 
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 35px rgba(112, 0, 255, 0.15);
            border-color: var(--primary);
        }
        .producto-card img {
            width: 100%; height: 220px; object-fit: cover;
            transition: var(--transition);
        }
        .producto-card:hover img { transform: scale(1.05); }
        .producto-card .no-foto {
            width: 100%; height: 220px; background: linear-gradient(135deg, #EEF2F6 0%, #E0E7FF 100%);
            display: flex; align-items: center; justify-content: center;
            color: var(--text-light); font-size: .95rem; font-weight: 600;
        }
        .producto-card .card-body {
            padding: 1.5rem; flex-grow: 1; display: flex; flex-direction: column;
        }
        .producto-card .card-body h3 { font-size: 1.15rem; font-weight: 800; margin-bottom: .4rem; letter-spacing: -0.3px; }
        .producto-card .card-body .marca { color: var(--text-light); font-size: .9rem; font-weight: 500; margin-bottom: 1rem; }
        .producto-card .card-body .precio {
            font-size: 1.5rem; font-weight: 800; color: var(--secondary); margin-top: auto;
        }
        .producto-card .card-footer {
            padding: 1.2rem 1.5rem; 
            border-top: 2px solid var(--border);
            background: #FAFBFE;
            display: flex; gap: .5rem; justify-content: space-between; align-items: center;
        }
        
        /* Badges Llenos de Color */
        .badge-categoria {
            background: #F4EFFF; color: var(--secondary); padding: .35rem .9rem;
            border-radius: 30px; font-size: .8rem; font-weight: 700;
            border: 1px solid #E4D5FF;
        }
        .badge-stock-ok   { background: #D1FAE5; color: #065F46; font-weight: 700; }
        .badge-stock-warn { background: #FEF3C7; color: #92400E; font-weight: 700; }
        .badge-stock-low  { background: #FEE2E2; color: #991B1B; font-weight: 700; }
 
        /* ── Tablas con Encabezados Coloridos ── */
        table { width: 100%; border-collapse: collapse; margin-top: 1.5rem; border-radius: var(--radius); overflow: hidden; border: 2px solid var(--border); }
        th { background: #EEF2F6; color: var(--text); padding: 1.1rem 1.4rem; text-align: left; font-size: .9rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid var(--border); }
        td { padding: 1.1rem 1.4rem; border-bottom: 1px solid var(--border); font-size: 1rem; color: var(--text); background: #FFF; }
        tr:hover td { background: #FAFBFE; }
 
        /* ── Alertas Estilizadas ── */
        .alert { padding: 1.2rem 1.5rem; border-radius: var(--radius); margin-bottom: 2rem; font-size: 1rem; font-weight: 600; display: flex; align-items: center; gap: 0.5rem; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
        .alert-success { background: #D1FAE5; color: #065F46; border: 2px solid #A7F3D0; }
        .alert-danger  { background: #FEE2E2; color: #991B1B; border: 2px solid #FCA5A5; }
        .alert-info    { background: #E0F2FE; color: #0369A1; border: 2px solid #BAE6FD; }
 
        /* ── Formularios ── */
        .form-group { margin-bottom: 1.6rem; }
        .form-group label { display: block; font-weight: 700; margin-bottom: .5rem; font-size: .95rem; color: var(--text); }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%; padding: .8rem 1.1rem; border: 2px solid var(--border);
            border-radius: 12px; font-size: 1rem; color: var(--text); transition: var(--transition); background: #FFF;
        }
        .form-group input:focus, .form-group select:focus {
            outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px var(--primary-glow);
        }
        .form-error { color: #FF4A4A; font-size: .85rem; margin-top: .4rem; font-weight: 600; }
 
        /* ── site-footer Alegre ── */
        .site-footer {
            text-align: center; padding: 2.5rem; margin-top: 5rem;
            color: var(--text-light); font-size: .9rem; font-weight: 600;
            border-top: 2px solid var(--border); background: #FFF;
        }
    </style>
    @stack('styles')
</head>
<body>
 
<div class="navbar">
    <a href="{{ route('home') }}" class="brand">Productos<span>App</span> 🚀</a>
    
    <nav>
        @auth
            <a href="{{ route('productos.galeria') }}">Galería</a>
            <a href="{{ route('productos.index') }}">Productos</a>
            <a href="{{ route('categorias.index') }}">Categorías</a>
            
            <a href="{{ route('carrito.index') }}" class="carrito-btn">
                🎉 Carrito
                @if(session('carrito') && count(session('carrito')) > 0)
                    <span class="carrito-badge">{{ count(session('carrito')) }}</span>
                @endif
            </a>
            
            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-nav-logout">
                    Salir
                </button>
            </form>
            
        @else
            <a href="{{ route('login') }}" class="carrito-btn">Iniciar sesión</a>
        @endauth
    </nav>
</div>
 
<div class="main-content">
 
    {{-- Mensajes flash de sesión animados con Emojis --}}
    @if(session('success'))
        <div class="alert alert-success">🔥 {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">💥 {{ session('error') }}</div>
    @endif
    @if(session('info'))
        <div class="alert alert-info">✨ {{ session('info') }}</div>
    @endif
 
    @yield('contenido')
</div>
 
<div class="site-footer">
    Desarrollo de Aplicaciones en Internet &bull; Ciclo III &bull; {{ date('Y') }}
</div>
 
@stack('scripts')
</body>
</html>