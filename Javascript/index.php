<?php
require 'conexion.php';
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acopio de ayuda - CBTIS103.org</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        emergencia: '#dc2626',
                        ayuda: '#0f766e',
                        oscuro: '#172033'
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gray-100 text-gray-800">

    <div class="bg-red-600 text-white text-center py-3 px-4 font-semibold">
        🚨 EMERGENCIA ACTIVA — Ayúdanos a apoyar a las comunidades afectadas
    </div>

    <header class="bg-slate-900 text-white shadow-lg">
        <nav class="max-w-7xl mx-auto px-6 py-5 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="bg-red-600 w-11 h-11 rounded-full flex items-center justify-center text-xl">
                    ❤️
                </div>
                <div>
                    <h1 class="font-bold text-xl">
                        Ayuda Solidaria - cbtis103.org
                    </h1>
                    <p class="text-gray-400 text-sm">
                        Juntos después del desastre
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-6 text-sm">
                <a href="#inicio" class="hover:text-red-400 transition">Inicio</a>
                <a href="#ayuda" class="hover:text-red-400 transition">¿A quién ayudamos?</a>
                <a href="#donar" class="hover:text-red-400 transition">Donar</a>
                <a href="#contacto" class="hover:text-red-400 transition">Contacto</a>

                <?php if (isset($_SESSION['rol'])): ?>
                    <div class="flex items-center gap-3 bg-slate-800 px-4 py-2 rounded-xl border border-slate-700">
                        <span class="text-xs text-gray-300">👤 <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong> (<?php echo strtoupper($_SESSION['rol']); ?>)</span>
                        <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg text-xs font-bold transition">Cerrar Sesión</a>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl font-bold transition">🔐 Iniciar Sesión</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <?php if (isset($_SESSION['rol'])): ?>
        <section class="bg-slate-950 text-white py-10 border-b border-slate-800">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-red-500">📊 Panel de Control y Gestión Interna</h2>
                    <span class="text-xs bg-slate-800 px-3 py-1 rounded-full text-slate-300">Sesión Activa</span>
                </div>

                <?php 
                $rol = $_SESSION['rol'];
                $id_centro_usuario = isset($_SESSION['id_centro']) ? $_SESSION['id_centro'] : 1;
                $id_usuario = $_SESSION['user_id'];
                ?>

                <?php if ($rol == 'coordinador'): ?>
                    <div class="grid md:grid-cols-3 gap-6">
                        <div class="bg-slate-900 p-6 rounded-2xl border border-slate-800">
                            <h3 class="font-bold text-lg mb-3 text-red-400">Centros de Acopio</h3>
                            <?php
                            $res = $conexion->query("SELECT * FROM centros");
                            while($c = $res->fetch_assoc()) {
                                $estado = $c['activo'] ? '<span class="text-emerald-400">Activo</span>' : '<span class="text-red-400">Inactivo</span>';
                                echo "<p class='text-sm mb-2'>• <strong>{$c['nombre']}</strong> ({$c['ubicacion']}) - $estado</p>";
                            }
                            ?>
                        </div>

                        <div class="bg-slate-900 p-6 rounded-2xl border border-slate-800">
                            <h3 class="font-bold text-lg mb-3 text-red-400">Campañas de Emergencia</h3>
                            <?php
                            $res_camp = $conexion->query("SELECT * FROM campanas");
                            while($ca = $res_camp->fetch_assoc()) {
                                $est_camp = $ca['activa'] ? '<span class="text-emerald-400">Activa</span>' : '<span class="text-gray-400">Finalizada</span>';
                                echo "<p class='text-sm mb-2'>• <strong>{$ca['nombre']}</strong> - $est_camp</p>";
                            }
                            ?>
                        </div>

                        <div class="bg-slate-900 p-6 rounded-2xl border border-slate-800 md:col-span-3">
                            <h3 class="font-bold text-lg mb-3 text-red-400">Historial de Movimientos Globales</h3>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-sm text-gray-300">
                                    <thead class="bg-slate-800 text-white">
                                        <tr>
                                            <th class="p-3">Fecha</th>
                                            <th class="p-3">Tipo</th>
                                            <th class="p-3">Artículo</th>
                                            <th class="p-3">Cantidad</th>
                                            <th class="p-3">Usuario</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $movs = $conexion->query("SELECT m.*, u.usuario FROM movimientos m JOIN usuarios u ON m.id_usuario = u.id ORDER BY m.fecha DESC LIMIT 5");
                                        while($m = $movs->fetch_assoc()) {
                                            echo "<tr class='border-b border-slate-800'><td class='p-3'>{$m['fecha']}</td><td class='p-3'>{$m['tipo_movimiento']}</td><td class='p-3'>{$m['articulo']}</td><td class='p-3'>{$m['cantidad']}</td><td class='p-3'>{$m['usuario']}</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($rol == 'encargado' || $rol == 'voluntario'): ?>
                    <div class="bg-slate-900 p-6 rounded-2xl border border-slate-800">
                        <h3 class="font-bold text-lg mb-3 text-red-400">Inventario Actual de tu Centro</h3>
                        <div class="grid md:grid-cols-3 gap-4 mb-6">
                            <?php
                            $stmt = $conexion->prepare("SELECT articulo, cantidad FROM inventario WHERE id_centro = ?");
                            $stmt->bind_param("i", $id_centro_usuario);
                            $stmt->execute();
                            $inv = $stmt->get_result();
                            while($i = $inv->fetch_assoc()) {
                                echo "<div class='bg-slate-800 p-4 rounded-xl'><strong>{$i['articulo']}</strong>: <span class='text-emerald-400'>{$i['cantidad']} un.</span></div>";
                            }
                            $stmt->close();
                            ?>
                        </div>

                        <h3 class="font-bold text-lg mb-3 text-red-400">Acciones de Gestión Permitidas</h3>
                        <div class="flex flex-wrap gap-4">
                            <a href="transaccion.php?tipo=recepcion" class="bg-emerald-600 hover:bg-emerald-700 px-4 py-2 rounded-xl text-sm font-bold transition">📥 Registrar Recepción</a>
                            <a href="transaccion.php?tipo=entrega" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-xl text-sm font-bold transition">📤 Registrar Entrega</a>
                            <?php if ($rol == 'encargado'): ?>
                                <a href="transaccion.php?tipo=merma" class="bg-amber-600 hover:bg-amber-700 px-4 py-2 rounded-xl text-sm font-bold transition">⚠️ Registrar Merma</a>
                                <a href="transaccion.php?tipo=transferencia" class="bg-purple-600 hover:bg-purple-700 px-4 py-2 rounded-xl text-sm font-bold transition">🔄 Registrar Transferencia</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($rol == 'institucion'): ?>
                    <div class="bg-slate-900 p-6 rounded-2xl border border-slate-800">
                        <h3 class="font-bold text-lg mb-3 text-red-400">Entregas Canalizadas a tu Institución</h3>
                        <?php
                        $entregas = $conexion->query("SELECT * FROM entregas_instituciones WHERE id_institucion = '$id_centro_usuario'");
                        if($entregas && $entregas->num_rows > 0) {
                            while($e = $entregas->fetch_assoc()) {
                                echo "<p class='mb-2'>• <strong>Detalle:</strong> {$e['detalle']} | <strong>Estado:</strong> {$e['estado']} | <a href='confirmar_entrega.php?id={$e['id']}' class='text-emerald-400 underline'>Confirmar Recibido</a></p>";
                            }
                        } else {
                            echo "<p class='text-gray-400 text-sm'>No hay entregas pendientes.</p>";
                        }
                        ?>
                    </div>
                <?php endif; ?>

            </div>
        </section>
    <?php endif; ?>

    <section id="inicio" class="bg-slate-800 text-white">
        <div class="max-w-7xl mx-auto px-6 py-24 grid md:grid-cols-2 gap-12 items-center">
            <div>
                <span class="inline-block bg-red-600 px-4 py-2 rounded-full text-sm font-semibold mb-6">
                    🆘 CBTIS 103 - AYUDA HUMANITARIA
                </span>
                <h2 class="text-4xl md:text-6xl font-black leading-tight">
                    Una pequeña ayuda puede cambiar una vida.
                </h2>
                <p class="mt-6 text-gray-300 text-lg leading-relaxed">
                    Apoyamos a familias afectadas por huracanes, inundaciones, terremotos y otros desastres naturales.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="#donar" class="bg-red-600 hover:bg-red-700 px-7 py-4 rounded-xl font-bold transition shadow-lg">
                        ❤️ Donar para apoyar
                    </a>
                    <a href="#ayuda" class="border border-gray-500 hover:bg-white hover:text-slate-900 px-7 py-4 rounded-xl font-semibold transition">
                        Conocer nuestro trabajo
                    </a>
                </div>
            </div>

            <div class="bg-white text-gray-800 rounded-3xl p-8 shadow-2xl">
                <div class="flex items-center gap-4 mb-6">
                    <div class="bg-red-100 text-red-600 w-14 h-14 rounded-2xl flex items-center justify-center text-2xl">
                        🚨
                    </div>
                    <div>
                        <h3 class="font-bold text-xl">
                            Necesitamos tu ayuda
                        </h3>
                        <p class="text-gray-500">
                            Emergencia actual
                        </p>
                    </div>
                </div>

                <div class="mb-6">
                    <div class="flex justify-between mb-2 text-sm">
                        <span>Meta de ayuda</span>
                        <strong>$75,000 MXN</strong>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-4">
                        <div class="bg-red-600 h-4 rounded-full" style="width: 25%"></div>
                    </div>
                    <p class="mt-2 text-sm text-gray-500">
                        $18,750 MXN recaudados
                    </p>
                </div>

                <a href="#donar" class="block text-center bg-emerald-600 hover:bg-emerald-700 text-white py-4 rounded-xl font-bold transition">
                    💚 Quiero ayudar
                </a>
            </div>
        </div>
    </section>

    <section class="bg-white py-14">
        <div class="max-w-6xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <p class="text-4xl font-black text-red-600">1,250+</p>
                <p class="text-gray-500 mt-2">Familias apoyadas</p>
            </div>
            <div>
                <p class="text-4xl font-black text-emerald-600">18</p>
                <p class="text-gray-500 mt-2">Comunidades</p>
            </div>
            <div>
                <p class="text-4xl font-black text-blue-600">42</p>
                <p class="text-gray-500 mt-2">Toneladas de ayuda</p>
            </div>
            <div>
                <p class="text-4xl font-black text-orange-500">96%</p>
                <p class="text-gray-500 mt-2">Donativos destinados a ayuda</p>
            </div>
        </div>
    </section>

    <section id="ayuda" class="py-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <span class="text-red-600 font-bold">NUESTRA MISIÓN</span>
                <h2 class="text-4xl font-black mt-2">¿A quién ayudamos?</h2>
                <p class="text-gray-500 mt-4 max-w-2xl mx-auto">
                    Trabajamos para llevar alimentos, agua, medicamentos, refugio y artículos básicos a las zonas afectadas.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition">
                    <div class="h-40 bg-sky-600 flex items-center justify-center text-7xl">
                        🌀
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold">Huracanes</h3>
                        <p class="text-gray-500 mt-3">
                            Apoyo para familias que perdieron sus hogares o pertenencias debido a huracanes.
                        </p>
                    </div>
                </article>

                <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition">
                    <div class="h-40 bg-blue-600 flex items-center justify-center text-7xl">
                        🌊
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold">Inundaciones</h3>
                        <p class="text-gray-500 mt-3">
                            Entregamos agua potable, alimentos y artículos de primera necesidad.
                        </p>
                    </div>
                </article>

                <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:-translate-y-2 transition">
                    <div class="h-40 bg-orange-500 flex items-center justify-center text-7xl">
                        🏚️
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold">Terremotos</h3>
                        <p class="text-gray-500 mt-3">
                            Ayudamos a reconstruir hogares y proporcionar suministros esenciales.
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section id="donar" class="bg-slate-900 text-white py-20">
        <div class="max-w-5xl mx-auto px-6">
            <div class="text-center">
                <span class="text-red-400 font-bold">DONATIVOS</span>
                <h2 class="text-4xl md:text-5xl font-black mt-2">Ayuda a una familia hoy</h2>
                <p class="text-gray-400 mt-5 max-w-2xl mx-auto">
                    Tu donativo puede convertirse en alimentos, agua, cobijas, medicamentos y artículos de primera necesidad.
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-8 max-w-2xl mx-auto mt-10">
                <div class="bg-white text-gray-800 rounded-3xl p-8 flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-center">Donar con PayPal</h3>
                        <p class="text-gray-500 text-center text-sm mt-2 mb-6">
                            Transacción segura mediante plataforma digital.
                        </p>
                    </div>
                    <a target="_blank" rel="noopener noreferrer" class="block w-full bg-[#0070ba] hover:bg-[#005ea6] text-white text-center py-4 rounded-xl font-bold transition">
                        💳 PayPal
                    </a>
                </div>

                <div class="bg-white text-gray-800 rounded-3xl p-8 flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-center">PayPal.Me</h3>
                        <p class="text-gray-500 text-center text-sm mt-2 mb-6">
                            Enlace directo para apoyo rápido.
                        </p>
                    </div>
                    <a href="https://paypal.me/Apoyoscbtis103" target="_blank" rel="noopener noreferrer" class="block w-full bg-red-600 hover:bg-red-700 text-white text-center py-4 rounded-xl font-bold transition">
                        ❤️ PayPal.Me
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="contacto" class="bg-red-600 text-white py-16">
        <div class="max-w-5xl mx-auto px-6 text-center">
            <h2 class="text-4xl font-black">¿Necesitas ayuda?</h2>
            <p class="mt-4 text-red-100">
                Si tú o tu comunidad fueron afectados por un desastre, comunícate con nosotros.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="tel:+528333419079" class="bg-white text-red-600 px-6 py-3 rounded-xl font-bold">
                    📞 +52 833 341 9079
                </a>
                <a href="mailto:ayudacbtis103@gmail.com" class="border border-white px-6 py-3 rounded-xl font-bold">
                    ✉️ Enviar correo
                </a>
            </div>
        </div>
    </section>

    <footer class="bg-slate-950 text-gray-400">
        <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col md:flex-row justify-between gap-6">
            <div>
                <h3 class="text-white font-bold text-xl">❤️ Ayuda Cbtis103</h3>
                <p class="mt-2 text-sm">Juntos podemos ayudar a reconstruir comunidades.</p>
            </div>
            <div class="text-sm">
                <p>© 2026 Ayuda Cbtis103.</p>
                <p class="mt-2">Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

</body>
</html>
