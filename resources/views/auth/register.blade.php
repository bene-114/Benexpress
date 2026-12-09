@extends('layouts.app')

@section('content')
<div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden max-w-5xl mx-auto my-8">
    <div class="grid grid-cols-1 md:grid-cols-12">
        
        <!-- Columna Izquierda: Mensaje Dinámico -->
        <div class="md:col-span-5 bg-gray-50 p-8 flex flex-col justify-center border-r border-gray-200">
            <div class="w-20 h-20 bg-emerald-100 rounded-2xl flex items-center justify-center text-brand-green mb-6 mx-auto md:mx-0">
                <i id="banner-icon" class="fa-solid fa-user-plus text-3xl"></i>
            </div>
            
            <h2 id="banner-title" class="text-2xl font-extrabold text-gray-900 mb-2 text-center md:text-left">Únete a BENEXPRESS</h2>
            <p id="banner-subtitle" class="text-gray-600 text-sm mb-6 text-center md:text-left">Crea tu cuenta y comienza a comprar en tu comunidad de forma fácil y segura.</p>
            
            <div class="space-y-4 text-sm text-gray-700">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-check text-brand-green w-5"></i>
                    <span id="feat-1">Crea tu cuenta en pocos minutos</span>
                </div>
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-bag-shopping text-brand-green w-5"></i>
                    <span id="feat-2">Compra o vende a más clientes</span>
                </div>
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-truck text-brand-green w-5"></i>
                    <span>Entrega local en tu domicilio</span>
                </div>
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-shield text-brand-green w-5"></i>
                    <span>Plataforma segura</span>
                </div>
            </div>
        </div>

        <!-- Columna Derecha: Formulario de Registro con Tabs -->
        <div class="md:col-span-7 p-8 md:p-10">
            <h1 class="text-2xl font-bold text-gray-900 mb-1">Crear cuenta</h1>
            <p class="text-xs text-gray-500 mb-6">Regístrate para comprar o vender en BENEXPRESS.</p>

            <!-- TAB SWITCHER: Cliente vs Proveedor (Ventanas 3 y 4) -->
            <div class="grid grid-cols-2 gap-2 bg-gray-100 p-1 rounded-xl mb-6">
                <button type="button" id="tab-cliente" onclick="setRole('cliente')" class="py-2 text-xs font-bold rounded-lg transition bg-white text-gray-800 shadow-sm">
                    <i class="fa-solid fa-user mr-1"></i> Cliente
                </button>
                <button type="button" id="tab-proveedor" onclick="setRole('proveedor')" class="py-2 text-xs font-bold rounded-lg transition text-gray-500 hover:text-gray-800">
                    <i class="fa-solid fa-store mr-1"></i> Proveedor
                </button>
            </div>

            <form action="{{ route('register.process') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="role" id="role_input" value="cliente">

                <!-- 1. Información Personal -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Nombre completo</label>
                        <input type="text" name="name" placeholder="Ingresa tu nombre completo" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-brand-green">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Correo electrónico</label>
                        <input type="email" name="email" placeholder="ejemplo@correo.com" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-brand-green">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Teléfono</label>
                        <input type="tel" name="phone" placeholder="Ingresa tu teléfono" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-brand-green">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Contraseña</label>
                        <input type="password" name="password" placeholder="Crea una contraseña" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-brand-green">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Confirmar contraseña</label>
                        <input type="password" name="password_confirmation" placeholder="Confirma contraseña" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-brand-green">
                    </div>
                </div>

                <!-- Carga de Identificación Oficial (INE) -->
                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Identificación oficial (INE)</label>
                    <p class="text-[11px] text-gray-500 mb-2">Sube una foto o escanea tu INE para verificar tu identidad.</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="border-2 border-dashed border-gray-300 rounded-xl p-3 text-center cursor-pointer hover:border-brand-green transition flex flex-col items-center justify-center">
                            <i class="fa-solid fa-image text-brand-green text-xl mb-1"></i>
                            <span class="text-xs font-bold text-gray-700">Subir imagen</span>
                            <span class="text-[10px] text-gray-400">JPG o PNG (máx. 5 MB)</span>
                            <input type="file" name="ine_image" accept="image/*" class="hidden">
                        </label>
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-3 text-center opacity-60 flex flex-col items-center justify-center">
                            <i class="fa-solid fa-camera text-gray-500 text-xl mb-1"></i>
                            <span class="text-xs font-bold text-gray-700">Tomar foto del INE</span>
                            <span class="text-[10px] text-gray-400">Usa la cámara del dispositivo</span>
                        </div>
                    </div>
                </div>

                <!-- SECCIÓN PROVEEDOR (Desplegable dinámicamente - Ventana 4) -->
                <div id="vendor-section" class="hidden border-t border-gray-200 pt-4 mb-6">
                    <h3 class="text-sm font-bold text-brand-green mb-3">Información de tu negocio</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nombre de la tienda o negocio</label>
                            <input type="text" name="store_name" placeholder="Ej. Creaciones Hernández"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-brand-green">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Categoría principal</label>
                            <select name="category_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-brand-green">
                                <option value="">Selecciona una categoría</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-bold text-gray-700 mb-1">Descripción de tu negocio (opcional)</label>
                        <textarea name="description" rows="2" placeholder="Cuéntanos brevemente sobre tu negocio, tus productos y lo que me ofreces..."
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-brand-green"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Clave interbancaria (CLABE)</label>
                        <input type="text" name="clabe" placeholder="Ingresa la CLABE de 18 dígitos" maxlength="18"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-brand-green">
                    </div>
                </div>

                <!-- Términos y condiciones BENEXPRESS -->
<div class="border border-gray-200 rounded-xl p-4 mb-5 bg-gray-50">

    <div class="flex items-center gap-2 mb-3">
        <i class="fa-solid fa-file-contract text-brand-green text-xl"></i>
        <h3 class="font-bold text-gray-800 text-sm">
            Términos y Condiciones de BENEXPRESS
        </h3>
    </div>

    <p class="text-xs text-gray-500 mb-3">
        Lee las condiciones que regulan el uso de nuestra plataforma.
    </p>

    <details class="group">
        <summary class="cursor-pointer text-sm font-bold text-brand-green hover:underline">
            Leer los 10 apartados de los términos y condiciones
        </summary>

        <div class="mt-3 bg-white border border-gray-200 rounded-lg p-4 max-h-72 overflow-y-auto text-xs text-gray-700 space-y-4">

            <div>
                <h4 class="font-bold text-gray-900 mb-1">1. Objeto y aceptación de los términos</h4>
                <p>El presente documento establece las condiciones generales que regulan el acceso y uso de BENEXPRESS, así como las responsabilidades de las personas que utilizan sus servicios. Al registrarse o utilizar la plataforma, el usuario manifiesta su conocimiento y aceptación de las disposiciones aquí establecidas.</p>
            </div>

            <div>
                <h4 class="font-bold text-gray-900 mb-1">2. Registro y administración de cuentas</h4>
                <p>Los usuarios deberán proporcionar información verídica y actualizada durante el proceso de registro. Cada cuenta será de uso personal y su titular será responsable de mantener la confidencialidad de sus credenciales de acceso, así como de las actividades realizadas mediante ella.</p>
            </div>

            <div>
                <h4 class="font-bold text-gray-900 mb-1">3. Condiciones de uso para los clientes</h4>
                <p>Los clientes podrán consultar los productos y tiendas disponibles, agregar artículos al carrito y realizar pedidos mediante las opciones habilitadas en la plataforma. Antes de confirmar una compra, deberán revisar la información del producto, su precio, la tienda correspondiente y las condiciones de entrega y pago disponibles.</p>
            </div>

            <div>
                <h4 class="font-bold text-gray-900 mb-1">4. Condiciones de uso para los proveedores</h4>
                <p>Los proveedores serán responsables de la información registrada en sus tiendas, incluyendo los datos de los productos, precios, descripciones y disponibilidad. Asimismo, deberán mantener actualizada dicha información y atender los pedidos recibidos de acuerdo con las condiciones establecidas para su operación.</p>
            </div>

            <div>
                <h4 class="font-bold text-gray-900 mb-1">5. Pedidos, pagos y entregas</h4>
                <p>La realización de pedidos estará sujeta a la disponibilidad de los productos y a las condiciones establecidas por cada tienda. Las compras de productos pertenecientes a diferentes tiendas se gestionarán de manera independiente. Los usuarios deberán seleccionar las opciones de pago y entrega disponibles para cada compra.</p>
            </div>

            <div>
                <h4 class="font-bold text-gray-900 mb-1">6. Protección y tratamiento de la información</h4>
                <p>BENEXPRESS utilizará la información proporcionada por los usuarios para llevar a cabo las operaciones relacionadas con el registro, administración de cuentas, gestión de tiendas, productos y pedidos. Su tratamiento deberá realizarse conforme al aviso de privacidad y a las disposiciones legales aplicables en materia de protección de datos personales.</p>
            </div>

            <div>
                <h4 class="font-bold text-gray-900 mb-1">7. Uso permitido de la plataforma</h4>
                <p>Los usuarios deberán utilizar BENEXPRESS de manera responsable y exclusivamente para los fines establecidos por la plataforma. Queda prohibido proporcionar información falsa, realizar actividades fraudulentas, intentar acceder a cuentas ajenas o efectuar acciones que comprometan la seguridad, disponibilidad o funcionamiento del sistema.</p>
            </div>

            <div>
                <h4 class="font-bold text-gray-900 mb-1">8. Responsabilidad y disponibilidad del servicio</h4>
                <p>La plataforma podrá presentar interrupciones temporales debido a actividades de mantenimiento, actualizaciones o situaciones técnicas relacionadas con su infraestructura de alojamiento. Se procurará mantener la disponibilidad del servicio y restablecer su funcionamiento cuando se presenten inconvenientes técnicos.</p>
            </div>

            <div>
                <h4 class="font-bold text-gray-900 mb-1">9. Propiedad intelectual</h4>
                <p>El diseño, código fuente, estructura y demás elementos que conforman BENEXPRESS pertenecen a sus respectivos autores o titulares de derechos. Su reproducción, distribución, modificación o utilización con fines comerciales por terceros requerirá la autorización correspondiente.</p>
            </div>

            <div>
                <h4 class="font-bold text-gray-900 mb-1">10. Modificaciones de los términos y condiciones</h4>
                <p>Los presentes términos y condiciones podrán actualizarse cuando se incorporen nuevas funcionalidades o se realicen cambios en el funcionamiento de BENEXPRESS. Las modificaciones deberán darse a conocer a los usuarios mediante los medios disponibles en la plataforma.</p>
            </div>

        </div>
    </details>

    <div class="mt-4 pt-3 border-t border-gray-200">
        <label class="flex items-start gap-3 cursor-pointer">
            <input
                type="checkbox"
                name="terms_accepted"
                value="1"
                required
                {{ old('terms_accepted') ? 'checked' : '' }}
                class="mt-1 w-4 h-4 accent-green-600"
            >

            <span class="text-xs text-gray-700">
                He leído y acepto los
                <strong class="text-brand-green">
                    Términos y Condiciones de BENEXPRESS
                </strong>.
                Esta aceptación es obligatoria para crear mi cuenta.
            </span>
        </label>

        @error('terms_accepted')
            <p class="text-red-600 text-xs mt-2">
                {{ $message }}
            </p>
        @enderror
    </div>

</div>

                <!-- Botón de Envío Dinámico -->
                <button type="submit" id="submit-btn" class="w-full bg-brand-dark hover:bg-gray-800 text-white font-bold py-3 rounded-lg text-sm transition shadow mb-4">
                    Crear cuenta
                </button>

                <p class="text-center text-xs text-gray-600">
                    ¿Ya tienes una cuenta? <a href="{{ route('login') }}" class="font-bold text-brand-green hover:underline">Iniciar sesión</a>
                </p>
            </form>
        </div>

    </div>
</div>

<!-- Lógica JS para cambiar entre Cliente y Proveedor -->
<script>
    function setRole(role) {
        document.getElementById('role_input').value = role;
        
        const tabCliente = document.getElementById('tab-cliente');
        const tabProveedor = document.getElementById('tab-proveedor');
        const vendorSection = document.getElementById('vendor-section');
        const submitBtn = document.getElementById('submit-btn');

        const bannerTitle = document.getElementById('banner-title');
        const bannerSubtitle = document.getElementById('banner-subtitle');

        if (role === 'proveedor') {
            tabProveedor.className = "py-2 text-xs font-bold rounded-lg transition bg-brand-dark text-white shadow-sm";
            tabCliente.className = "py-2 text-xs font-bold rounded-lg transition text-gray-500 hover:text-gray-800";
            vendorSection.classList.remove('hidden');
            submitBtn.textContent = "Crear cuenta de proveedor";

            bannerTitle.textContent = "Sé proveedor en BENEXPRESS";
            bannerSubtitle.textContent = "Vende tus productos en tu comunidad y llega a más clientes.";
        } else {
            tabCliente.className = "py-2 text-xs font-bold rounded-lg transition bg-white text-gray-800 shadow-sm";
            tabProveedor.className = "py-2 text-xs font-bold rounded-lg transition text-gray-500 hover:text-gray-800";
            vendorSection.classList.add('hidden');
            submitBtn.textContent = "Crear cuenta";

            bannerTitle.textContent = "Únete a BENEXPRESS";
            bannerSubtitle.textContent = "Crea tu cuenta y comienza a comprar en tu comunidad de forma fácil y segura.";
        }
    }
</script>
@endsection