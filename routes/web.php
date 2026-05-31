<?php
 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Models\Categoria;
use App\Models\Producto;
 
// ──────────────────────────────────────────────────────────────────────
// RUTAS PÚBLICAS
// ──────────────────────────────────────────────────────────────────────
Route::get('/', function () {
    return view('home', [
        'totalCategorias' => Categoria::count(),
        'totalProductos'  => Producto::count(),
    ]);
})->name('home');
 
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
 
// ──────────────────────────────────────────────────────────────────────
// RUTAS PROTEGIDAS (Middleware Auth)
// ──────────────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
 
    Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
    Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
    Route::get('/galeria', [ProductoController::class, 'galeria'])->name('productos.galeria');
    Route::get('/productos/{id}', [ProductoController::class, 'show'])->name('productos.show');
     
    // Rutas del Carrito
    Route::get('/carrito',                 [CarritoController::class, 'index'])->name('carrito.index');
    Route::post('/carrito/agregar/{id}',   [CarritoController::class, 'agregar'])->name('carrito.agregar');
    Route::post('/carrito/quitar/{id}',    [CarritoController::class, 'quitar'])->name('carrito.quitar');
    Route::post('/carrito/vaciar',         [CarritoController::class, 'vaciar'])->name('carrito.vaciar');
 
    // ── [RETO FINAL MODIFICADO]: CONFIRMACIÓN Y DESCUENTO DE STOCK REAL ──
    Route::get('/carrito/confirmacion', function () {
        // Tu sesión guarda los datos de esta forma: [ id_producto => cantidad ]
        $carrito = session()->get('carrito', []);

        foreach ($carrito as $idProducto => $cantidad) {
            if ($idProducto) {
                // Buscamos el producto utilizando el ID (que es la clave del arreglo)
                $productoModel = Producto::find($idProducto);
                
                // Fallback manual en caso de que no encuentre por clave primaria estándar
                if (!$productoModel) {
                    $productoModel = Producto::where('id_producto', $idProducto)->first();
                }

                if ($productoModel) {
                    // Restamos la cantidad comprada directamente del stock actual
                    $nuevoStock = $productoModel->stock - $cantidad;
                    
                    // Aseguramos que el stock no baje de 0
                    $productoModel->stock = $nuevoStock < 0 ? 0 : $nuevoStock;
                    
                    // Guardamos la actualización directamente en la Base de Datos
                    $productoModel->save();
                }
            }
        }

        // Una vez actualizado el stock real de todos los productos, vaciamos el carrito
        session()->forget('carrito'); 
        
        // Retornamos la vista del reto 4
        return view('carrito.confirmacion');
    })->name('carrito.confirmacion');
 
});