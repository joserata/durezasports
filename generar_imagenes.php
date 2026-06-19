<?php
// generar_imagenes.php - Genera imágenes con alias/numero/talla sobre una prenda base y devuelve base64 JSON
// -----------------------------------------------------------------------------
// Recomendación: mientras depures mantén display_errors=1, luego ponlo en 0 en producción.
// -----------------------------------------------------------------------------

// Capturar cualquier salida no intencional para no romper el JSON
ob_start();

// Cabecera JSON (se enviará al final)
header('Content-Type: application/json; charset=utf-8');

// Mostrar errores durante pruebas (cambiar a 0 en producción)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Comprueba que GD está disponible
if (!function_exists('imagecreatefromjpeg') || !function_exists('imagettftext')) {
    ob_end_clean();
    echo json_encode([
        'success' => false,
        'images'  => [],
        'error'   => 'La extensión GD (o FreeType) no está habilitada en PHP.'
    ]);
    exit;
}

// Incluye conexión (asegúrate que $conn queda definido)
include 'conexion.php';

// Método POST requerido
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_end_clean();
    echo json_encode([
        'success' => false,
        'images'  => [],
        'error'   => 'Método no permitido. Use POST.'
    ]);
    exit;
}

// Validar datos
if (
    !isset($_POST['prenda_id'], $_POST['alias'], $_POST['numero'], $_POST['talla']) ||
    !is_array($_POST['alias']) ||
    !is_array($_POST['numero']) ||
    !is_array($_POST['talla'])
) {
    ob_end_clean();
    echo json_encode([
        'success' => false,
        'images'  => [],
        'error'   => 'Datos incompletos. Envíe prenda_id, alias[], numero[], talla[].'
    ]);
    exit;
}

$prenda_id = intval($_POST['prenda_id']);
$aliases   = $_POST['alias'];
$numeros   = $_POST['numero'];
$tallas    = $_POST['talla'];

// Obtener imagen base desde BD
$stmt = $conn->prepare("SELECT imagen FROM prendas WHERE id = ?");
if (!$stmt) {
    ob_end_clean();
    echo json_encode(['success' => false, 'images' => [], 'error' => 'Error en consulta (prepare).']);
    exit;
}
$stmt->bind_param("i", $prenda_id);
$stmt->execute();
$result = $stmt->get_result();
if (!$result || $result->num_rows === 0) {
    ob_end_clean();
    echo json_encode(['success' => false, 'images' => [], 'error' => 'Prenda no encontrada.']);
    exit;
}
$prenda = $result->fetch_assoc();
$stmt->close();

$raw_path = $prenda['imagen'] ?? '';
if (empty($raw_path)) {
    ob_end_clean();
    echo json_encode(['success' => false, 'images' => [], 'error' => 'Ruta de imagen no encontrada en la BD.']);
    exit;
}

// Resolver ruta: si es URL remota, descargarla temporalmente; si es relativa, convertir a absoluta
function obtain_image_data(string $path) {
    // Si es URL absoluta
    if (preg_match('#^https?://#i', $path)) {
        // intenta obtener contenido remoto
        $ctx = stream_context_create([
            'http' => ['timeout' => 5]
        ]);
        $data = @file_get_contents($path, false, $ctx);
        return $data !== false ? $data : null;
    }

    // Si es ruta absoluta del servidor
    if ($path[0] === '/' || preg_match('/^[A-Z]:\\\\/i', $path)) {
        $abs = $path;
    } else {
        // Ruta relativa al directorio actual del script
        $abs = __DIR__ . '/' . ltrim($path, '/');
    }

    if (file_exists($abs) && is_readable($abs)) {
        return @file_get_contents($abs);
    }

    return null;
}

$image_data = obtain_image_data($raw_path);
if ($image_data === null) {
    ob_end_clean();
    echo json_encode(['success' => false, 'images' => [], 'error' => 'No se pudo leer la imagen base: ' . $raw_path]);
    exit;
}

// Crear recurso de imagen desde cadena (soporta PNG/JPEG/GIF)
$base_image = @imagecreatefromstring($image_data);
if (!$base_image) {
    ob_end_clean();
    echo json_encode(['success' => false, 'images' => [], 'error' => 'La imagen base no es válida o formato no soportado.']);
    exit;
}

// Preparar fuente (ruta absoluta)
$font_path = __DIR__ . '/fonts/Roboto-Regular.ttf';
if (!file_exists($font_path)) {
    // intentar fuente alternativa del sistema
    $possible = [
        __DIR__ . '/fonts/arial.ttf',
        '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf'
    ];
    $found = false;
    foreach ($possible as $p) {
        if (file_exists($p)) { $font_path = $p; $found = true; break; }
    }
    if (!$found) {
        imagedestroy($base_image);
        ob_end_clean();
        echo json_encode(['success' => false, 'images' => [], 'error' => 'No se encontró la fuente TTF en fonts/.']);
        exit;
    }
}

// Cantidad de imágenes a generar (basado en aliases)
$count = count($aliases);
$generated_images = [];

// Recorre cada alias y genera imagen
for ($i = 0; $i < $count; $i++) {
    $alias = trim($aliases[$i] ?? '');
    $numero = trim($numeros[$i] ?? '');
    $talla = trim($tallas[$i] ?? '');

    // Clonar la imagen base para no modificar el original
    $image = imagecreatetruecolor(imagesx($base_image), imagesy($base_image));
    // Mantener alfa si PNG
    imagealphablending($image, true);
    imagesavealpha($image, true);
    // Rellenar con transparencia
    $transparent = imagecolorallocatealpha($image, 0, 0, 0, 127);
    imagefilledrectangle($image, 0, 0, imagesx($image), imagesy($image), $transparent);
    // Copiar la base sobre el clon
    imagecopy($image, $base_image, 0, 0, 0, 0, imagesx($base_image), imagesy($base_image));

    $width  = imagesx($image);
    $height = imagesy($image);

    // Colores (ajustables)
    $text_color   = imagecolorallocate($image, 255, 255, 255); // blanco
    $border_color = imagecolorallocate($image, 0, 0, 0);       // negro
    $shadow_alpha = imagecolorallocatealpha($image, 0, 0, 0, 60);

    // Tamaños de fuente calculados (mínimos/ máximos)
    $alias_size  = max(10, min(80, $width / 25));
    $numero_size = max(16, min(160, $width / 8));
    $talla_size  = max(10, min(60, $width / 15));

    // Función para ajustar posición X centrado dado texto y tamaño
    $center_x = function($size, $text) use ($font_path, $width) {
        if ($text === '') return $width * 0.05; // fallback
        $box = imagettfbbox($size, 0, $font_path, $text);
        $text_w = abs($box[2] - $box[0]);
        return max(0, ($width - $text_w) / 2);
    };

    // Posiciones Y relativas (ajustables según plantilla）
    $alias_x = $center_x($alias_size, $alias);
    $alias_y = (int) ($height * 0.35);

    $numero_x = $center_x($numero_size, $numero);
    $numero_y = (int) ($height * 0.62);

    $talla_x = (int) ($width * 0.82);
    $talla_y = (int) ($height * 0.50);

    // Dibujar borde/halo para mejorar legibilidad
    $draw_text_with_border = function($img, $size, $angle, $x, $y, $text, $font, $fg_color, $border_color) {
        if ($text === '') return;
        // borde: dibujar varias sombras
        for ($ox = -2; $ox <= 2; $ox++) {
            for ($oy = -2; $oy <= 2; $oy++) {
                imagettftext($img, $size, $angle, $x + $ox, $y + $oy, $border_color, $font, $text);
            }
        }
        // texto principal
        imagettftext($img, $size, $angle, $x, $y, $fg_color, $font, $text);
    };

    // Dibujar alias
    $draw_text_with_border($image, $alias_size, 0, (int)$alias_x, (int)$alias_y, $alias, $font_path, $text_color, $border_color);
    // Dibujar numero
    $draw_text_with_border($image, $numero_size, 0, (int)$numero_x, (int)$numero_y, $numero, $font_path, $text_color, $border_color);
    // Dibujar talla (pequeño)
    $draw_text_with_border($image, $talla_size, 0, (int)$talla_x, (int)$talla_y, $talla, $font_path, $text_color, $border_color);

    // Opcional: añadir pequeña sombra por detrás si quieres (descomentarlo)
    // imagettftext($image, 12, 0, 10, $height - 10, $shadow_alpha, $font_path, 'DUREZA');

    // Convertir a PNG en memoria
    ob_start();
    imagepng($image);
    $img_content = ob_get_clean();

    // Liberar recurso
    imagedestroy($image);

    // Añadir a la lista en formato data-uri
    $generated_images[] = 'data:image/png;base64,' . base64_encode($img_content);
}

// Liberar base_image
imagedestroy($base_image);

// Limpiar salida previa (evitar warnings impresos)
ob_end_clean();

// Responder JSON
echo json_encode([
    'success' => true,
    'images'  => $generated_images
]);

exit;
