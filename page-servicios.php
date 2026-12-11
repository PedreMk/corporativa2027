<?php
/**
 * Template Name: Página de Servicio B2B (Pedregosa Corporativa 3.0)
 * Desarrollado por CHRISTOPHE PALMIERO (www.infopixel.es - info@infopixel.es)
 */
if (!defined('ABSPATH')) exit;

// Determinamos qué página es mediante el slug o ID
global $post;
$slug = $post ? $post->post_name : '';
$post_id = $post ? $post->ID : 0;

// Configuración de contenidos por servicio (centralizada en inc/service-defaults.php)
$data = pedregosa_get_service_defaults($slug);
$pid = get_the_ID();

if ($pid) {
    $map_fields = [
        'badge'          => '_ped_srv_badge',
        'title'          => '_ped_srv_title',
        'subtitle'       => '_ped_srv_subtitle',
        'highlight_stat' => '_ped_srv_highlight',
        'catalog_text'   => '_ped_srv_catalog_text',
        'catalog_link'   => '_ped_srv_catalog_link',
        'hero_image'     => '_ped_srv_hero_image',
    ];
    foreach ($map_fields as $dkey => $mkey) {
        $m_val = get_post_meta($pid, $mkey, true);
        if ($m_val !== '') {
            $data[$dkey] = $m_val;
        }
    }
    for ($fi = 1; $fi <= 4; $fi++) {
        $ft = get_post_meta($pid, "_ped_srv_f{$fi}_title", true);
        $fd = get_post_meta($pid, "_ped_srv_f{$fi}_desc", true);
        if ($ft !== '') $data['features'][$fi - 1]['title'] = $ft;
        if ($fd !== '') $data['features'][$fi - 1]['desc']  = $fd;
    }
}
get_header();
?>

<main class="flex-1 pt-32">
  <section class="relative py-12 md:py-16 bg-gradient-to-b from-surface-container to-surface border-b border-slate-border overflow-hidden">
    <div class="max-w-[1440px] mx-auto px-4 md:px-8">
      
      <!-- Breadcrumbs -->
      <nav class="flex items-center gap-2 text-xs font-semibold text-on-surface-variant mb-6">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:underline">Inicio</a>
        <span class="text-slate-border">/</span>
        <span class="text-primary font-bold"><?php echo esc_html($data['title']); ?></span>
      </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
          
          <!-- Columna Izquierda: Títulos y Propuesta -->
          <div class="lg:col-span-7 space-y-6">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider text-white <?php echo esc_attr($data['badge_color']); ?>">
              <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
              <?php echo esc_html($data['badge']); ?>
            </div>

            <h1 class="text-3xl md:text-5xl font-extrabold text-on-surface tracking-tight leading-tight">
              <?php echo esc_html($data['title']); ?>
            </h1>

            <p class="text-base md:text-lg text-on-surface-variant leading-relaxed max-w-2xl font-normal">
              <?php echo esc_html($data['subtitle']); ?>
            </p>

            <div class="flex items-center gap-2 text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3.5 py-2 rounded-lg w-fit">
              <span class="material-symbols-outlined text-[18px]">verified</span>
              <span><?php echo esc_html($data['highlight_stat']); ?></span>
            </div>

            <!-- Botones de Acción -->
            <div class="flex flex-wrap items-center gap-4 pt-2">
              <a href="#contacto-b2b" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-primary-container hover:bg-crimson-deep text-white font-bold text-sm shadow-md hover:shadow-lg transition-all">
                <span class="material-symbols-outlined text-[18px]">request_quote</span>
                <span>Solicitar Oferta / Licitación</span>
              </a>

              <a href="<?php echo esc_url($data['catalog_link']); ?>" target="_blank" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-white hover:bg-slate-50 text-on-surface border border-slate-border font-bold text-sm shadow-xs transition-all">
                <span><?php echo esc_html($data['catalog_text']); ?></span>
                <span class="material-symbols-outlined text-[18px]">open_in_new</span>
              </a>
            </div>

            <!-- Teléfono Directo -->
            <div class="flex flex-wrap items-center gap-2 text-xs text-on-surface-variant pt-2">
              <span class="material-symbols-outlined text-primary-container text-base">support_agent</span>
              <span>Asesoramiento técnico inmediato:</span>
              <a href="<?php echo pedregosa_phone_link(); ?>" class="text-primary font-bold hover:underline"><?php echo pedregosa_phone(); ?></a>
              <span class="text-slate-border">/</span>
              <a href="<?php echo pedregosa_mobile_link(); ?>" class="text-emerald-700 font-bold hover:underline"><?php echo pedregosa_mobile(); ?></a>
              <span class="text-slate-border">•</span>
              <span><?php echo pedregosa_schedule(); ?></span>
            </div>
          </div>

          <!-- Columna Derecha: Foto de Servicio Anclada en Esquina Inferior Derecha -->
          <div class="lg:col-span-5">
            <div class="relative rounded-2xl overflow-hidden border border-slate-border shadow-xl bg-inverse-surface aspect-[4/3] group">
              <img id="service-hero-img" class="w-full h-full object-cover img-right-bottom group-hover:scale-105 transition-transform duration-700" style="object-position: right bottom !important; object-fit: cover !important;" src="<?php echo esc_url($data['hero_image']); ?>" alt="<?php echo esc_attr($data['title']); ?>"/>
              <div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/80 via-transparent to-transparent pointer-events-none"></div>
              <div class="absolute bottom-4 left-4 right-4 bg-inverse-surface/85 backdrop-blur-md p-3.5 rounded-xl border border-white/10 text-white">
                <div class="text-[11px] font-bold text-primary-fixed uppercase tracking-wider mb-0.5">División Especializada</div>
                <div class="text-sm font-bold truncate"><?php echo esc_html($data['title']); ?></div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ==========================================
         PILARESS Y CAPACIDADES TÉCNICAS
         ========================================== -->
    <section class="py-16 bg-white border-b border-slate-border">
      <div class="max-w-[1440px] mx-auto px-4 md:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
          <span class="text-xs font-bold uppercase tracking-widest text-primary">Capacidades & Especialización</span>
          <h2 class="text-2xl md:text-3xl font-extrabold text-on-surface mt-2"><?php echo ($slug === 'equipos-educat' || (isset($data['title']) && $data['title'] === 'Tecnología Educativa')) ? '¿Qué material informático y audiovisual necesita realmente un centro educativo?' : '¿Qué incluye nuestro servicio en ' . esc_html($data['title']) . '?'; ?></h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          <?php foreach ($data['features'] as $f): ?>
            <div class="bg-surface rounded-2xl p-6 border border-slate-border shadow-xs hover:shadow-md hover:border-primary/40 transition-all flex flex-col justify-between group">
              <div>
                <div class="w-12 h-12 rounded-xl bg-white border border-slate-border flex items-center justify-center text-primary-container mb-4 group-hover:bg-primary-container group-hover:text-white transition-colors shadow-2xs">
                  <span class="material-symbols-outlined text-2xl"><?php echo esc_html($f['icon']); ?></span>
                </div>
                <h3 class="text-base font-bold text-on-surface mb-2 leading-snug"><?php echo esc_html($f['title']); ?></h3>
                <p class="text-xs md:text-sm text-on-surface-variant leading-relaxed font-normal"><?php echo esc_html($f['desc']); ?></p>
              </div>
              <div class="mt-4 pt-3 border-t border-slate-border/50 text-xs font-bold text-primary flex items-center gap-1">
                <span>Garantía Oficial</span>
                <span class="material-symbols-outlined text-[15px]">check_circle</span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ==========================================
         FORMULARIO DE CONTACTO Y SOLICITUD B2B
         ========================================== -->
    <section class="py-16 bg-white" id="contacto-b2b">
      <div class="max-w-4xl mx-auto px-4 md:px-8">
        <div class="bg-surface rounded-2xl p-8 md:p-10 border border-slate-border shadow-lg">
          <div class="text-center max-w-xl mx-auto mb-8">
            <span class="text-xs font-bold uppercase tracking-widest text-primary">Atención Comercial Directa</span>
            <h2 class="text-2xl font-extrabold text-on-surface mt-2">Solicitar Presupuesto o Asesoramiento</h2>
            <p class="text-xs md:text-sm text-on-surface-variant mt-2">Indíquenos qué necesita para <?php echo esc_html($data['title']); ?> y nuestro equipo de Sevilla contactará en menos de 24 horas laborables.</p>
          </div>

          <form class="pedregosa-ajax-form space-y-4">
            <input type="hidden" name="origen_formulario" value="Servicio: <?php echo esc_attr($data['title']); ?>"/>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-bold text-on-surface mb-1">Empresa u Organismo *</label>
                <input type="text" name="empresa" required placeholder="Nombre de la empresa o entidad" class="w-full px-4 py-2.5 rounded-xl border border-slate-border bg-white text-sm focus:outline-none focus:border-primary"/>
              </div>
              <div>
                <label class="block text-xs font-bold text-on-surface mb-1">Persona de Contacto *</label>
                <input type="text" name="nombre" required placeholder="Nombre y apellidos" class="w-full px-4 py-2.5 rounded-xl border border-slate-border bg-white text-sm focus:outline-none focus:border-primary"/>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-bold text-on-surface mb-1">Teléfono Directo *</label>
                <input type="tel" name="telefono" required placeholder="Ej: 954 00 00 00" class="w-full px-4 py-2.5 rounded-xl border border-slate-border bg-white text-sm focus:outline-none focus:border-primary"/>
              </div>
              <div>
                <label class="block text-xs font-bold text-on-surface mb-1">Correo Electrónico *</label>
                <input type="email" name="email" required placeholder="contacto@empresa.com" class="w-full px-4 py-2.5 rounded-xl border border-slate-border bg-white text-sm focus:outline-none focus:border-primary"/>
              </div>
            </div>

            <div>
              <label class="block text-xs font-bold text-on-surface mb-1">Descripción del requerimiento o pliego</label>
              <textarea name="mensaje" rows="3" placeholder="Indique volumen estimado, equipos, referencias o especificaciones técnicas..." class="w-full px-4 py-2.5 rounded-xl border border-slate-border bg-white text-sm focus:outline-none focus:border-primary"></textarea>
            </div>

            <div class="ped-form-feedback hidden p-3 rounded-xl text-xs font-bold text-center"></div>

            <div class="pt-2 text-center">
              <button type="submit" class="w-full sm:w-auto px-8 py-3.5 bg-primary-container hover:bg-crimson-deep text-white font-bold text-sm rounded-xl shadow-md transition-all inline-flex items-center justify-center gap-2 cursor-pointer">
                <span class="material-symbols-outlined text-[18px]">send</span>
                <span>Enviar Solicitud de Presupuesto</span>
              </button>
            </div>
          </form>

        </div>
      </div>
    </section>

    <!-- ==========================================
         CLIENTES INSTITUCIONALES QUE CONFÍAN EN ESTA DIVISIÓN
         ========================================== -->
    <section class="py-12 bg-surface-container-low border-t border-b border-slate-border">
      <div class="max-w-[1440px] mx-auto px-4 md:px-8">
        <div class="text-center mb-8">
          <p class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Organismos e instituciones suministradas por Pedregosa S.L.</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-6 items-center justify-items-center opacity-85">
          <img src="/wp-content/uploads/2026/09/LOGO-BANCO-ESPANA.jpg" alt="Banco de España" class="h-16 w-auto object-contain hover:scale-105 transition-all">
          <img src="/wp-content/uploads/2026/09/LOGO-MINISTERIO-DE-DEFENSA.jpg" alt="Ministerio de Defensa" class="h-16 w-auto object-contain hover:scale-105 transition-all">
          <img src="/wp-content/uploads/2026/09/LOGO-HEINEKEN.jpg" alt="Heineken España" class="h-16 w-auto object-contain hover:scale-105 transition-all">
          <img src="/wp-content/uploads/2026/09/LOGO-EMASESA.jpg" alt="Emasesa Metropolitana" class="h-16 w-auto object-contain hover:scale-105 transition-all">
          <img src="/wp-content/uploads/2026/09/LOGO-PUERTO-BARCELONA.jpg" alt="Puerto de Barcelona" class="h-16 w-auto object-contain hover:scale-105 transition-all">
          <img src="/wp-content/uploads/2026/09/LOGO-GOB-VASCO.jpg" alt="Gobierno Vasco" class="h-16 w-auto object-contain hover:scale-105 transition-all">
        </div>
      </div>
    </section>

    <!-- ==========================================
         ENLACES RÁPIDOS AL RESTO DE SECCIONES
         ========================================== -->
    <section class="py-12 bg-surface-container border-t border-slate-border">
      <div class="max-w-[1440px] mx-auto px-4 md:px-8">
        <h3 class="text-sm font-bold uppercase tracking-wider text-on-surface-variant text-center mb-6">Explorar el resto de Divisiones de Pedregosa</h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 text-center text-xs font-bold">
          <a href="/audiovisuales/" class="p-3 rounded-xl bg-white border border-slate-border hover:border-primary hover:text-primary transition-all">Audiovisuales</a>
          <a href="/consumibles-e-impresoras/" class="p-3 rounded-xl bg-white border border-slate-border hover:border-primary hover:text-primary transition-all">Consumibles</a>
          <a href="/informatica/" class="p-3 rounded-xl bg-white border border-slate-border hover:border-primary hover:text-primary transition-all">Informática IT</a>
          <a href="/mobiliario-e-instalaciones-de-oficina/" class="p-3 rounded-xl bg-white border border-slate-border hover:border-primary hover:text-primary transition-all">Mobiliario</a>
          <a href="/equipos-educat/" class="p-3 rounded-xl bg-white border border-slate-border hover:border-primary hover:text-primary transition-all">Tecnología Educativa</a>
          <a href="/artes-graficas-y-regalos/" class="p-3 rounded-xl bg-white border border-slate-border hover:border-primary hover:text-primary transition-all">Regalos</a>
        </div>
      </div>
    </section>

  </main>

<?php
get_footer();
