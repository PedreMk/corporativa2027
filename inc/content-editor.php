<?php
/**
 * Panel dedicado "Pedregosa 3.0 -> Contenidos Web" y esquema compartido con Páginas -> Editar.
 */
if (!defined('ABSPATH')) {
    exit;
}

add_action('admin_menu', function () {
    add_menu_page(
        'Pedregosa 3.0',
        'Pedregosa 3.0',
        'edit_pages',
        'pedregosa-contenidos',
        'pedregosa_render_content_editor_page',
        'dashicons-building',
        3
    );

    add_submenu_page(
        'pedregosa-contenidos',
        'Contenidos Web',
        'Contenidos Web',
        'edit_pages',
        'pedregosa-contenidos',
        'pedregosa_render_content_editor_page'
    );

    add_submenu_page(
        'pedregosa-contenidos',
        'Personalizar Plantilla',
        'Personalizar Plantilla',
        'customize',
        'customize.php'
    );

    if (function_exists('pedregosa_render_demo_importer_page')) {
        add_submenu_page(
            'pedregosa-contenidos',
            'Demos Pedregosa 3.0',
            '⚡ Demos Pedregosa 3.0',
            'manage_options',
            'pedregosa-demo-importer',
            'pedregosa_render_demo_importer_page'
        );
    }
});

function pedregosa_get_editable_service_tabs() {
    return [
        'quienes-somos'                         => 'Quiénes Somos',
        'acuerdos-licitaciones'                 => 'Licitaciones Administración',
        'ventajas-b2b'                          => 'Ventajas Empresas',
        'coste-por-copia'                       => 'Servicios Gestionados de Impresión',
        'catalogos'                             => 'Catálogos para Empresas',
        'mobiliario-de-oficina'                 => 'Mobiliario de Oficina',
        'contacto'                              => 'Contacto',
        'artes-graficas-y-regalos'              => 'Artes Gráficas y Regalos',
        'audiovisuales'                         => 'Audiovisuales',
        'informatica'                           => 'Informática IT',
        'consumibles-e-impresoras'              => 'Consumibles e Impresoras',
        'mobiliario-e-instalaciones-de-oficina' => 'Mobiliario (División)',
        'equipos-educat'                        => 'Tecnología Educativa',
    ];
}

function pedregosa_get_page_field_schema($slug) {
    $img_def = pedregosa_get_option('ped_slide1_img', get_template_directory_uri() . '/assets/img/tecnico-impresora-encuadrado.jpg');

    if ($slug === 'quienes-somos') {
        return [
            '_ped_qs_title'      => ['Título principal (H1)', 'text', '39 años equipando con rigor a empresas e instituciones públicas'],
            '_ped_qs_subtitle'   => ['Descripción principal', 'textarea', 'Pedregosa S.L. nació con una clara vocación de servicio: aportar agilidad, solvencia técnica y asesoramiento cercano a organizaciones que necesitan operar sin interrupciones. Hoy somos un referente en el suministro integral de consumibles de impresión, equipamiento informático, mobiliario de oficina, tecnología educativa, regalos de empresa y servicios gestionados.'],
            '_ped_qs_hero_image' => ['Foto principal (misma que portada por defecto)', 'image', $img_def],
        ];
    }
    if ($slug === 'acuerdos-licitaciones') {
        return [
            '_ped_lic_badge'      => ['Etiqueta superior', 'text', 'Homologación Oficial • Sector Público'],
            '_ped_lic_title'      => ['Título principal (H1)', 'text', 'Solvencia técnica, rigor normativo y suministro homologado para la Administración Pública'],
            '_ped_lic_subtitle'   => ['Descripción principal', 'textarea', '39 años aportando cumplimiento estricto de pliegos técnicos, tramitación administrativa ágil con códigos DIR3 y logística capilar descentralizada para universidades, consejerías, agencias públicas y corporaciones locales en casi toda la península ibérica.'],
            '_ped_lic_card_title' => ['Título tarjeta lateral', 'text', 'Unidad de Contratación'],
            '_ped_lic_card_desc'  => ['Texto tarjeta lateral', 'textarea', 'Asesoría técnica para redacción de pliegos, memorias valoradas, muestras homologadas y consultas de expedientes.'],
        ];
    }
    if ($slug === 'ventajas-b2b') {
        return [
            '_ped_b2b_badge'      => ['Etiqueta superior', 'text', 'Cuentas para Empresas • PYMES y Grandes Empresas'],
            '_ped_b2b_title'      => ['Título principal (H1)', 'text', 'Un único proveedor estratégico para centralizar las compras de su empresa.'],
            '_ped_b2b_subtitle'   => ['Descripción principal', 'textarea', 'Diseñado para departamentos de compras, gerencias y responsables de IT que buscan agilidad, precios netos competitivos y cero fricciones administrativas. Unifique informática, impresión gestionada, mobiliario y papelería bajo una sola cuenta profesional.'],
            '_ped_b2b_hero_image' => ['Imagen principal', 'image', $img_def],
            '_ped_b2b_sec2_title' => ['Título sección 6 ventajas', 'text', '6 ventajas clave para departamentos de compras y empresas'],
            '_ped_b2b_sec2_desc'  => ['Subtítulo sección 6 ventajas', 'textarea', 'Elimine la dispersión de facturas y proveedores pequeños. Centralizamos todo el equipamiento de su oficina con trato directo y condiciones de gran cuenta.'],
        ];
    }
    if ($slug === 'coste-por-copia') {
        return [
            '_ped_cpc_badge'    => ['Etiqueta superior', 'text', 'División Técnica MPS • Pago por Página Impresa'],
            '_ped_cpc_title'    => ['Título principal (H1)', 'text', 'Impresión empresarial sin sorpresas: los Servicios Gestionados de Impresión.'],
            '_ped_cpc_subtitle' => ['Descripción principal', 'textarea', 'Reduzca hasta un 30% el gasto documental de su empresa, centro educativo u organismo público. Olvídese de comprar tóner suelto, tambores o asumir facturas imprevistas de reparación: pague únicamente por lo que imprime con mantenimiento integral in situ.'],
        ];
    }
    if ($slug === 'catalogos') {
        return [
            '_ped_cat_badge'    => ['Etiqueta superior', 'text', 'Catálogos Oficiales Disponibles para Descarga'],
            '_ped_cat_title'    => ['Título principal (H1)', 'text', 'Catálogos de Producto en PDF'],
            '_ped_cat_subtitle' => ['Descripción principal', 'textarea', 'Acceda a la biblioteca completa de catálogos técnicos y comerciales de Pedregosa S.L. Puede consultar y descargar directamente en formato PDF o visualizador online cada una de nuestras divisiones.'],
        ];
    }
    if ($slug === 'mobiliario-de-oficina') {
        return [
            '_ped_mob_title'    => ['Título principal (H1)', 'text', 'Mesas de trabajo, mobiliario operativo y espacios de dirección.'],
            '_ped_mob_subtitle' => ['Descripción principal', 'textarea', 'Suministramos muebles para oficinas, salas de reuniones y espacios multiusos que potencian la comodidad y productividad. Mesas operativas, despachos de dirección, sillería ergonómica y montaje propio según zona.'],
        ];
    }
    if ($slug === 'contacto') {
        return [
            '_ped_con_badge'    => ['Etiqueta superior', 'text', 'Atención Comercial Empresas y Administración'],
            '_ped_con_title'    => ['Título principal (H1)', 'text', 'Contacta con el equipo de Pedregosa'],
            '_ped_con_subtitle' => ['Descripción principal', 'textarea', 'Atendemos presupuestos de equipamiento IT, licitaciones públicas, acuerdos marco, impresión gestionada y mobiliario de oficina para empresas y organismos de toda España.'],
        ];
    }

    // Resto: páginas de servicio basadas en inc/service-defaults.php
    $def = pedregosa_get_service_defaults($slug);
    $fields = [
        '_ped_srv_badge'        => ['Etiqueta superior', 'text', $def['badge']],
        '_ped_srv_title'        => ['Título principal (H1)', 'text', $def['title']],
        '_ped_srv_subtitle'     => ['Subtítulo / Descripción principal', 'textarea', $def['subtitle']],
        '_ped_srv_highlight'    => ['Frase destacada verde', 'text', $def['highlight_stat']],
        '_ped_srv_catalog_text' => ['Texto del botón secundario', 'text', $def['catalog_text']],
        '_ped_srv_catalog_link' => ['Enlace del botón secundario', 'text', $def['catalog_link']],
        '_ped_srv_hero_image'   => ['Imagen de cabecera', 'image', $def['hero_image']],
    ];
    for ($fi = 1; $fi <= 4; $fi++) {
        $fields["_ped_srv_f{$fi}_title"] = ["Tarjeta {$fi} - Título", 'text', $def['features'][$fi - 1]['title'] ?? ''];
        $fields["_ped_srv_f{$fi}_desc"]  = ["Tarjeta {$fi} - Descripción", 'textarea', $def['features'][$fi - 1]['desc'] ?? ''];
    }
    return $fields;
}

function pedregosa_render_fields_table($post_id, $fields) {
    wp_enqueue_media();
    echo '<table class="form-table"><tbody>';
    foreach ($fields as $key => [$label, $type, $default_val]) {
        $saved = $post_id ? get_post_meta($post_id, $key, true) : '';
        $val = ($saved !== '') ? $saved : $default_val;
        echo '<tr><th scope="row"><label for="' . esc_attr($key) . '">' . esc_html($label) . '</label></th><td>';
        if ($type === 'textarea') {
            echo '<textarea id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" rows="3" class="large-text">' . esc_textarea($val) . '</textarea>';
        } elseif ($type === 'image') {
            echo '<div style="display:flex;gap:8px;align-items:center;margin-bottom:8px;">';
            echo '<input type="text" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" value="' . esc_attr($val) . '" class="large-text ped-img-input" />';
            echo '<button type="button" class="button button-secondary ped-pick-img-btn">Elegir de la Galería</button>';
            echo '</div>';
            echo '<img class="ped-img-preview" src="' . esc_url($val) . '" style="max-height:100px;border-radius:8px;border:1px solid #cbd5e1;" />';
        } else {
            echo '<input type="text" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" value="' . esc_attr($val) . '" class="large-text" />';
        }
        echo '</td></tr>';
    }
    echo '</tbody></table>';
    echo '<script>
    jQuery(function($){
      $(".ped-pick-img-btn").off("click.ped").on("click.ped", function(e){
        e.preventDefault();
        var td = $(this).closest("td");
        var frame = wp.media({ title: "Elegir imagen", button: { text: "Usar esta imagen" }, multiple: false });
        frame.on("select", function(){
          var att = frame.state().get("selection").first().toJSON();
          td.find(".ped-img-input").val(att.url);
          td.find(".ped-img-preview").attr("src", att.url);
        });
        frame.open();
      });
    });
    </script>';
}

function pedregosa_save_schema_fields($post_id, $fields) {
    foreach ($fields as $k => [$label, $type, $default_val]) {
        if (isset($_POST[$k])) {
            $clean = ($type === 'textarea')
                ? sanitize_textarea_field(wp_unslash($_POST[$k]))
                : sanitize_text_field(wp_unslash($_POST[$k]));
            update_post_meta($post_id, $k, $clean);
        }
    }
}

function pedregosa_render_content_editor_page() {
    if (!current_user_can('edit_pages')) {
        return;
    }

    $tabs = pedregosa_get_editable_service_tabs();
    $current_slug = isset($_GET['tab']) ? sanitize_title(wp_unslash($_GET['tab'])) : 'quienes-somos';
    if (!isset($tabs[$current_slug])) {
        $current_slug = 'quienes-somos';
    }

    $page_obj = get_page_by_path($current_slug);
    $pid = $page_obj ? $page_obj->ID : 0;
    $fields = pedregosa_get_page_field_schema($current_slug);

    $saved_notice = false;
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ped_ce_nonce']) && wp_verify_nonce($_POST['ped_ce_nonce'], 'ped_ce_save_' . $current_slug)) {
        if ($pid && current_user_can('edit_post', $pid)) {
            pedregosa_save_schema_fields($pid, $fields);
            $saved_notice = true;
        }
    }
    ?>
    <div class="wrap">
      <h1 style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
        <span>Editor de Contenidos — Pedregosa</span>
        <?php if ($pid) : ?>
          <a href="<?php echo esc_url(get_permalink($pid)); ?>" target="_blank" class="page-title-action">Ver página en vivo ↗</a>
          <a href="<?php echo esc_url(get_edit_post_link($pid)); ?>" class="page-title-action">Abrir en Páginas WP</a>
        <?php endif; ?>
      </h1>

      <p style="color:#475569;margin-top:0;">Todas las páginas conectadas aquí están sincronizadas al 100% con <strong>Páginas → Editar</strong>. Puedes editar desde cualquiera de los dos sitios.</p>

      <?php if ($saved_notice) : ?>
        <div class="notice notice-success is-dismissible"><p><strong>Cambios guardados.</strong> Publicados en <a href="<?php echo esc_url(get_permalink($pid)); ?>" target="_blank"><?php echo esc_html($tabs[$current_slug]); ?></a>.</p></div>
      <?php endif; ?>

      <h2 class="nav-tab-wrapper" style="margin-bottom:20px;display:flex;flex-wrap:wrap;gap:4px;">
        <?php foreach ($tabs as $slug => $label) :
          $url = admin_url('admin.php?page=pedregosa-contenidos&tab=' . $slug);
          $active = ($slug === $current_slug) ? ' nav-tab-active' : '';
        ?>
          <a href="<?php echo esc_url($url); ?>" class="nav-tab<?php echo esc_attr($active); ?>"><?php echo esc_html($label); ?></a>
        <?php endforeach; ?>
      </h2>

      <?php if (!$pid) : ?>
        <div class="notice notice-warning"><p>La página <code>/<?php echo esc_html($current_slug); ?>/</code> aún no está creada en <strong>Páginas</strong> de WordPress.</p></div>
      <?php else : ?>
        <form method="post" style="background:#fff;border:1px solid #cbd5e1;border-radius:10px;padding:20px 24px;max-width:980px;">
          <?php wp_nonce_field('ped_ce_save_' . $current_slug, 'ped_ce_nonce'); ?>
          <?php pedregosa_render_fields_table($pid, $fields); ?>
          <p class="submit" style="margin-top:20px;">
            <button type="submit" class="button button-primary button-large">Guardar cambios de <?php echo esc_html($tabs[$current_slug]); ?></button>
          </p>
        </form>
      <?php endif; ?>
    </div>
    <?php
}
