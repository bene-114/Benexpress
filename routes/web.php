<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\VendorProductController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\VendorOrderController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ContactController;

// Ventana 1: Página Principal
Route::get('/', [HomeController::class, 'index'])->name('home');

use App\Http\Controllers\AuthController;

// Ventana 2: Inicio de Sesión
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');


// Ventana 3 y 4: Registro de Usuario / Proveedor
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'processRegister'])->name('register.process');

// Ventana 5: Catálogo de Productos
Route::get('/productos', [CatalogController::class, 'index'])->name('catalog.index');
//ventana 6: detalle del producto
Route::get('/productos/{id}', [CatalogController::class, 'show'])->name('catalog.show');

// Rutas Protegidas (Exigen inicio de sesión obligatorio)
Route::middleware('auth')->group(function () {

// Favoritos del cliente
Route::middleware('role:cliente')->group(function () {
    Route::get('/favoritos', [FavoriteController::class, 'index'])
        ->name('favorites.index');

    Route::post('/favoritos/{product}/toggle', [FavoriteController::class, 'toggle'])
        ->name('favorites.toggle');
});
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Proceso de Compra (Ventanas 7 y 8)
    Route::get('/comprar/{product}', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/comprar', [OrderController::class, 'store'])->name('checkout.store');
    
    // Seguimiento de Compras (Ventana 10)
    Route::get('/mis-compras', [OrderController::class, 'index'])->name('orders.index');
//rutas del carrito protegidos
    Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
    Route::post('/carrito/agregar', [CartController::class, 'add'])->name('cart.add');
    Route::post('/carrito/eliminar/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/carrito/vaciar', [CartController::class, 'clear'])->name('cart.clear');
    
    Route::middleware(['role:proveedor' ,'vendor.approved'])->group(function(){
    //rutas del proveedor 
    Route::get('/mi-negocio', [VendorProductController::class, 'index'])->name('vendor.dashboard');
    Route::get('/mi-negocio/productos/crear', [VendorProductController::class, 'create'])->name('vendor.products.create');
    Route::post('/mi-negocio/productos', [VendorProductController::class, 'store'])->name('vendor.products.store');
    Route::post('/mi-negocio/productos/eliminar/{id}', [VendorProductController::class, 'destroy'])->name('vendor.products.destroy');
    Route::get('/mi-negocio/productos/editar/{id}', [VendorProductController::class, 'edit'])->name('vendor.products.edit');
    Route::post('/mi-negocio/productos/actualizar/{id}', [VendorProductController::class, 'update'])->name('vendor.products.update');
    // Gestión de pedidos del proveedor
    Route::get('/mi-negocio/pedidos', [VendorOrderController::class, 'index'])->name('vendor.orders.index');
    Route::get('/mi-negocio/pedidos/{id}', [VendorOrderController::class, 'show'])->name('vendor.orders.show');
    Route::patch('/mi-negocio/pedidos/{id}/estado', [VendorOrderController::class, 'updateStatus'])->name('vendor.orders.status');
    });

    Route::middleware('role:admin')->group(
        function(){

        
    //rutas del admin
    Route::get('/admin/ventas', [AdminController::class, 'sales'])->name('admin.sales');
    Route::get('/admin/categorias', [AdminController::class, 'categories'])->name('admin.categories');
    Route::patch('/admin/categorias/{id}', [AdminController::class, 'updateCategory'])->name('admin.categories.update');
    Route::get('/admin/productos', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/admin/proveedores',[AdminController::class, 'vendors'])->name('admin.vendors');
    Route::patch('/admin/usuarios/{id}/rol', [AdminController::class, 'updateUserRole'])->name('admin.users.role');
    Route::delete('/admin/usuarios/{id}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    Route::patch('/admin/proveedores/{id}/solicitud', [AdminController::class, 'reviewVendorRequest'])->name('admin.vendors.review');
    Route::get('/admin/usuarios', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/categorias', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::delete('/admin/categorias/{id}', [AdminController::class, 'destroyCategory'])->name('admin.categories.destroy');
    Route::post('/admin/proveedores/{id}/estado', [AdminController::class, 'updateVendorStatus'])->name('admin.vendors.status');
    });
});


// Ventana: Directorio de Tiendas y Perfil de Tienda
Route::get('/tiendas', [StoreController::class, 'index'])->name('stores.index');
Route::get('/tiendas/{id}', [StoreController::class, 'show'])->name('stores.show');
// Rutas Informativas Estáticas
Route::view('/nosotros', 'pages.about')->name('about');
Route::get('/contacto', [ContactController::class, 'show'])
    ->name('contact');

Route::post('/contacto', [ContactController::class, 'send'])
    ->middleware('throttle:5,1')
    ->name('contact.send');


// Rutas de Recuperación de Contraseña
Route::get('/forgot-password', [PasswordResetController::class, 'create'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'store'])->name('password.email');

Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');