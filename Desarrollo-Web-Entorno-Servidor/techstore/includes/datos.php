<?php
/**
 * datos.php — Datos de partida de la aplicación.
 * Aquí viven los usuarios, el catálogo y los textos de la interfaz.
 */

// ---------------------------------------------------------------------------
// USUARIOS (UT3): array asociativo de dos dimensiones.
// La clave exterior es el nombre de usuario; dentro, su contraseña y su rol.
// ---------------------------------------------------------------------------
$usuarios_base = [
    'admin' => [
        'clave'  => '1234',
        'rol'    => 'admin',
        'nombre' => 'Administrador',
    ],
    'usuario' => [
        'clave'  => '1234',
        'rol'    => 'cliente',
        'nombre' => 'Cliente Uno',
    ],
    'editor' => [
        'clave'  => '1234',
        'rol'    => 'cliente',
        'nombre' => 'Editor',
    ],
];

// ---------------------------------------------------------------------------
// CATÁLOGO (UT3): array multidimensional indexado por el ID del producto.
// Cada producto es a su vez un array asociativo con sus cuatro campos.
// 6 productos repartidos en las 3 categorías pedidas.
// ---------------------------------------------------------------------------
$catalogo_base = [
    'P01' => [
        'nombre'    => 'AMD Ryzen 7 7800X3D',
        'categoria' => 'Procesadores',
        'precio'    => 379.90,
        'stock'     => 8,
    ],
    'P02' => [
        'nombre'    => 'Intel Core i5-14600K',
        'categoria' => 'Procesadores',
        'precio'    => 289.95,
        'stock'     => 12,
    ],
    'P03' => [
        'nombre'    => 'NVIDIA GeForce RTX 4070 Super',
        'categoria' => 'Graficas',
        'precio'    => 649.00,
        'stock'     => 4,
    ],
    'P04' => [
        'nombre'    => 'AMD Radeon RX 7800 XT',
        'categoria' => 'Graficas',
        'precio'    => 519.90,
        'stock'     => 6,
    ],
    'P05' => [
        'nombre'    => 'Teclado mecánico Keychron K8',
        'categoria' => 'Perifericos',
        'precio'    => 109.99,
        'stock'     => 20,
    ],
    'P06' => [
        'nombre'    => 'Ratón Logitech G Pro X Superlight',
        'categoria' => 'Perifericos',
        'precio'    => 139.00,
        'stock'     => 15,
    ],
    'P07' => [
        'nombre'    => 'Monitor Dell 27" 165 Hz',
        'categoria' => 'Perifericos',
        'precio'    => 279.00,
        'stock'     => 7,
    ],
    'P08' => [
        'nombre'    => 'AMD Ryzen 5 7600X',
        'categoria' => 'Procesadores',
        'precio'    => 229.00,
        'stock'     => 10,
    ],
];

// ---------------------------------------------------------------------------
// TEXTOS (UT3/UT4): soporte de dos idiomas. Las claves se usan en cabecera.php
// y en el resto de páginas, así el idioma se cambia con una cookie.
// ---------------------------------------------------------------------------
$textos = [
    'es' => [
        'bienvenida' => 'Bienvenido/a',
        'catalogo'   => 'Catálogo',
        'titulo_catalogo' => 'Catálogo de Productos',
        'carrito'    => 'Carrito',
        'admin'      => 'Panel Admin',
        'salir'      => 'Cerrar sesión',
        'visitas'    => 'Visitas a la tienda',
        'idioma'     => 'Idioma',
        'tema'       => 'Tema',
        'reset'      => 'Reset Cookies',
        'filtrar'    => 'Filtrar por categoría',
        'todas'      => 'Todas',
        'precio_iva' => 'Precio (IVA incl.)',
        'stock'      => 'Stock disponible',
        'uds'        => 'uds.',
        'anadir'     => 'Añadir al carrito',
        'agotado'    => 'Sin stock',
        'producto'   => 'Producto',
        'precio_ud'  => 'Precio Unit. (IVA)',
        'cantidad'   => 'Cantidad',
        'subtotal'   => 'Subtotal',
        'total'      => 'Total Pedido',
        'quitar'     => 'Quitar',
        'vaciar'     => 'Vaciar carrito',
        'confirmar'  => 'Confirmar y Pagar Pedido',
        'carrito_vacio' => 'No hay productos en el carrito.',
        'resumen'    => 'Resumen del Carrito',
        'envio'      => 'Tipo de envío',
        'estandar'   => 'Estándar (3,50 €/ud.)',
        'urgente'    => 'Urgente (7,00 €/ud.)',
        'aplicar'    => 'Aplicar envío',
        'gastos_envio' => 'Gastos de envío',
        'total_final'  => 'Total Final',
        'gratis'     => 'GRATIS',
    ],
    'en' => [
        'bienvenida' => 'Welcome',
        'catalogo'   => 'Catalog',
        'titulo_catalogo' => 'Product Catalog',
        'carrito'    => 'Cart',
        'admin'      => 'Admin Panel',
        'salir'      => 'Logout',
        'visitas'    => 'Store visits',
        'idioma'     => 'Language',
        'tema'       => 'Theme',
        'reset'      => 'Reset cookies',
        'filtrar'    => 'Filter by category',
        'todas'      => 'All',
        'precio_iva' => 'Price (VAT incl.)',
        'stock'      => 'Stock available',
        'uds'        => 'units',
        'anadir'     => 'Add to cart',
        'agotado'    => 'Out of stock',
        'producto'   => 'Product',
        'precio_ud'  => 'Unit price (VAT)',
        'cantidad'   => 'Quantity',
        'subtotal'   => 'Subtotal',
        'total'      => 'Order total',
        'quitar'     => 'Remove',
        'vaciar'     => 'Empty cart',
        'confirmar'  => 'Confirm and Pay Order',
        'carrito_vacio' => 'There are no products in the cart.',
        'resumen'    => 'Cart summary',
        'envio'      => 'Shipping type',
        'estandar'   => 'Standard (€3.50/unit)',
        'urgente'    => 'Express (€7.00/unit)',
        'aplicar'    => 'Apply shipping',
        'gastos_envio' => 'Shipping costs',
        'total_final'  => 'Final total',
        'gratis'     => 'FREE',
    ],
];
