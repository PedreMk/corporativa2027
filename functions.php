<?php
/**
 * Funciones y definiciones del tema - Pedregosa Corporativa 3.0
 * Desarrollado por CHRISTOPHE PALMIERO (www.infopixel.es - info@infopixel.es)
 * Versión: 3.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

define('PEDREGOSA_THEME_VERSION', '3.0.0');
define('PEDREGOSA_THEME_DIR', get_template_directory());
define('PEDREGOSA_THEME_URI', get_template_directory_uri());

/**
 * Soporte de características de WordPress
 */
function pedregosa_theme_setup() {
    // Título dinámico en <head>
    add_theme_support('title-tag');

    // Imágenes destacadas
    add_theme_support('post-thumbnails');

    // Logotipo personalizable
    add_theme_support('custom-logo', [
        'height'      => 80,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ]);

    // Soporte HTML5
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);

    // Registro de menús
    register_nav_menus([
        'primary-menu' => __('Menú Principal B2B', 'pedregosa-corporate'),
        'footer-menu'  => __('Menú Pie de Página', 'pedregosa-corporate'),
    ]);
}
add_action('after_setup_theme', 'pedregosa_theme_setup');

/**
 * Encolar estilos y scripts
 */
function pedregosa_enqueue_scripts() {
    // Estilos del tema
    wp_enqueue_style('pedregosa-style', get_stylesheet_uri(), [], PEDREGOSA_THEME_VERSION);
}
add_action('wp_enqueue_scripts', 'pedregosa_enqueue_scripts');

/**
 * Cargar módulos internos de arquitectura
 */
require_once PEDREGOSA_THEME_DIR . '/inc/template-tags.php';
require_once PEDREGOSA_THEME_DIR . '/inc/service-defaults.php';
require_once PEDREGOSA_THEME_DIR . '/inc/content-editor.php';
require_once PEDREGOSA_THEME_DIR . '/inc/customizer.php';
require_once PEDREGOSA_THEME_DIR . '/inc/demo-importer.php';


/**
 * Favicon oficial Pedregosa
 */
function pedregosa_custom_favicon() {
    $favicon = get_template_directory_uri() . '/assets/img/favicon.png';
    $ico = home_url('/favicon.ico');
    echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url($favicon) . '">' . "\n";
    echo '<link rel="shortcut icon" href="' . esc_url($ico) . '">' . "\n";
    echo '<link rel="apple-touch-icon" href="' . esc_url($favicon) . '">' . "\n";
}
add_action('wp_head', 'pedregosa_custom_favicon', 1);
add_action('login_head', 'pedregosa_custom_favicon', 1);
add_action('admin_head', 'pedregosa_custom_favicon', 1);


/**
 * Filtro de seguridad para limpiar shortcodes obsoletos de temas antiguos (Enfold/Avia)
 */
add_filter('the_content', function($content) {
    if (empty($content)) return $content;
    // Eliminar shortcodes [av_...] y [/av_...]
    $content = preg_replace('/\[\/?av_[^\]]*\]/', '', $content);
    return $content;
}, 5);

/**
 * Campos editables en WordPress (Páginas -> Editar) sincronizados con Contenidos Web
 */
function pedregosa_is_managed_content_page($post_id) {
    if (!$post_id) return false;
    $slug = get_post_field('post_name', $post_id);
    $tabs = pedregosa_get_editable_service_tabs();
    $tpl = get_page_template_slug($post_id);
    return (isset($tabs[$slug]) || $tpl === 'page-servicios.php');
}

add_action('add_meta_boxes', function($post_type, $post) {
    if ($post_type !== 'page' || !$post || !pedregosa_is_managed_content_page($post->ID)) return;
    remove_post_type_support('page', 'editor');
    add_meta_box(
        'pedregosa_service_fields',
        'Contenido Editable de la Página (Pedregosa)',
        'pedregosa_render_service_meta_box',
        'page',
        'normal',
        'high'
    );
}, 10, 2);

function pedregosa_render_service_meta_box($post) {
    wp_nonce_field('pedregosa_save_service_meta', 'pedregosa_service_nonce');
    $slug = $post ? $post->post_name : '';
    $fields = pedregosa_get_page_field_schema($slug);
    echo '<p style="color:#475569;margin-bottom:12px;">Sincronizado con <strong>Pedregosa 3.0 → Contenidos Web</strong>. Edita directamente aquí y pulsa <strong>Actualizar</strong>.</p>';
    pedregosa_render_fields_table($post->ID, $fields);
}

add_action('save_post_page', function($post_id) {
    if (!isset($_POST['pedregosa_service_nonce']) || !wp_verify_nonce($_POST['pedregosa_service_nonce'], 'pedregosa_save_service_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    $slug = get_post_field('post_name', $post_id);
    pedregosa_save_schema_fields($post_id, pedregosa_get_page_field_schema($slug));
});

/**
 * Endpoint AJAX unificado para formularios B2B con identificación de origen
 */
function pedregosa_handle_ajax_lead() {
    $empresa  = isset($_POST['empresa']) ? sanitize_text_field(wp_unslash($_POST['empresa'])) : '';
    $nombre   = isset($_POST['nombre']) ? sanitize_text_field(wp_unslash($_POST['nombre'])) : '';
    $telefono = isset($_POST['telefono']) ? sanitize_text_field(wp_unslash($_POST['telefono'])) : '';
    $email    = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $mensaje  = isset($_POST['mensaje']) ? sanitize_textarea_field(wp_unslash($_POST['mensaje'])) : '';
    $origen   = isset($_POST['origen_formulario']) ? sanitize_text_field(wp_unslash($_POST['origen_formulario'])) : 'Web Corporativa';
    $url      = isset($_POST['origen_url']) ? esc_url_raw(wp_unslash($_POST['origen_url'])) : home_url('/');

    if (empty($nombre) && empty($empresa)) {
        wp_send_json_error(['message' => 'Por favor, indique su nombre o empresa.'], 400);
    }

    $to = (stripos($origen, 'licita') !== false || stripos($origen, 'acuerdo') !== false)
        ? 'concurso@pedregosa.es'
        : 'pedidos@pedregosa.es';

    $subject = sprintf('[Web Pedregosa · %s] Nueva solicitud de %s', $origen, $empresa ?: $nombre);
    $body = "ORIGEN DEL FORMULARIO: {$origen}\n"
          . "URL: {$url}\n"
          . "----------------------------------------\n"
          . "Empresa / Organismo: {$empresa}\n"
          . "Persona de contacto: {$nombre}\n"
          . "Teléfono: {$telefono}\n"
          . "Email: {$email}\n"
          . "----------------------------------------\n"
          . "Mensaje / Requerimiento:\n{$mensaje}\n";

    $headers = ['Content-Type: text/plain; charset=UTF-8'];
    if (!empty($email) && is_email($email)) {
        $headers[] = 'Reply-To: ' . ($nombre ?: $empresa) . ' <' . $email . '>';
    }

    wp_mail($to, $subject, $body, $headers);
    wp_send_json_success(['message' => 'Solicitud enviada correctamente. Nuestro equipo de Pedregosa le responderá en menos de 24h laborables.']);
}
add_action('wp_ajax_pedregosa_send_lead', 'pedregosa_handle_ajax_lead');
add_action('wp_ajax_nopriv_pedregosa_send_lead', 'pedregosa_handle_ajax_lead');
