<?php
/**
 * Template Name: Contacto B2B (Pedregosa Corporativa 3.0)
 * Página específica de contacto comercial y licitaciones para Pedregosa S.L.
 */
get_header();
?>

<main class="flex-1 pt-24 sm:pt-28 bg-white">
  <section class="py-12 md:py-16 bg-gradient-to-b from-slate-50 to-white border-b border-slate-border">
    <div class="max-w-[1440px] mx-auto px-4 md:px-8">
      <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-6">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-primary">Inicio</a>
        <span>/</span>
        <span class="text-primary font-bold">Contacto</span>
      </nav>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <?php
        $con_id = get_the_ID();
        $con_val = function($k, $d) use ($con_id) {
            $v = $con_id ? get_post_meta($con_id, $k, true) : '';
            return ($v !== '') ? $v : $d;
        };
        ?>
        <!-- Columna Izquierda: Canales Directos -->
        <div class="lg:col-span-5 space-y-6">
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-50 border border-red-200 text-primary text-xs font-bold uppercase tracking-wider">
            <span class="w-2 h-2 rounded-full bg-primary"></span>
            <span><?php echo esc_html($con_val('_ped_con_badge', 'Atención Comercial Empresas y Administración')); ?></span>
          </div>

          <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
            <?php echo esc_html($con_val('_ped_con_title', 'Contacta con el equipo de Pedregosa')); ?>
          </h1>

          <p class="text-sm md:text-base text-slate-600 leading-relaxed">
            <?php echo esc_html($con_val('_ped_con_subtitle', 'Atendemos presupuestos de equipamiento IT, licitaciones públicas, acuerdos marco, impresión gestionada y mobiliario de oficina para empresas y organismos de toda España.')); ?>
          </p>

          <div class="space-y-3">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-start gap-3">
              <span class="material-symbols-outlined text-primary text-xl mt-0.5">call</span>
              <div>
                <div class="text-xs font-bold text-slate-500 uppercase">Teléfonos Directos</div>
                <div class="flex flex-wrap items-center gap-3 mt-1 text-sm font-extrabold">
                  <a href="<?php echo pedregosa_phone_link(); ?>" class="text-slate-900 hover:text-primary"><?php echo pedregosa_phone(); ?></a>
                  <span class="text-slate-300">|</span>
                  <a href="<?php echo pedregosa_mobile_link(); ?>" class="text-emerald-700 hover:text-emerald-800"><?php echo pedregosa_mobile(); ?></a>
                </div>
              </div>
            </div>

            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-start gap-3">
              <span class="material-symbols-outlined text-primary text-xl mt-0.5">mail</span>
              <div>
                <div class="text-xs font-bold text-slate-500 uppercase">Correos Corporativos</div>
                <div class="mt-1 space-y-1 text-sm font-bold">
                  <div>Pedidos y Presupuestos: <a href="mailto:<?php echo pedregosa_email(); ?>" class="text-primary hover:underline"><?php echo pedregosa_email(); ?></a></div>
                  <div>Licitaciones y Concursos: <a href="mailto:<?php echo pedregosa_email_concurso(); ?>" class="text-slate-900 hover:underline"><?php echo pedregosa_email_concurso(); ?></a></div>
                </div>
              </div>
            </div>

            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-start gap-3">
              <span class="material-symbols-outlined text-emerald-600 text-xl mt-0.5">schedule</span>
              <div>
                <div class="text-xs font-bold text-slate-500 uppercase">Horario de Atención</div>
                <div class="text-sm font-bold text-slate-900 mt-1"><?php echo pedregosa_schedule(); ?></div>
                <div class="text-xs text-slate-500 mt-0.5">Atención telefónica y online en toda España (sin oficina abierta al público).</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Columna Derecha: Formulario Específico de Contacto -->
        <div class="lg:col-span-7">
          <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-xl">
            <h2 class="text-xl font-extrabold text-slate-900 mb-1">Envíanos tu consulta o solicitud</h2>
            <p class="text-xs text-slate-500 mb-6">Respuesta garantizada en menos de 24 horas laborables.</p>

            <form class="pedregosa-ajax-form space-y-4">
              <input type="hidden" name="origen_formulario" value="Página de Contacto General"/>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Empresa u Organismo *</label>
                  <input type="text" name="empresa" required placeholder="Nombre de empresa o entidad" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-primary"/>
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Persona de Contacto *</label>
                  <input type="text" name="nombre" required placeholder="Nombre y apellidos" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-primary"/>
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Teléfono *</label>
                  <input type="tel" name="telefono" required placeholder="Ej: 624 82 58 68" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-primary"/>
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Email Corporativo *</label>
                  <input type="email" name="email" required placeholder="nombre@empresa.es" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-primary"/>
                </div>
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Mensaje o Necesidad *</label>
                <textarea name="mensaje" rows="4" required placeholder="Cuéntanos qué equipos, consumibles, proyecto o licitación necesitas..." class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-primary"></textarea>
              </div>

              <div class="ped-form-feedback hidden p-3 rounded-xl text-xs font-bold text-center"></div>

              <button type="submit" class="w-full py-3.5 rounded-xl bg-primary hover:bg-primary-container text-white font-bold text-sm shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer">
                <span class="material-symbols-outlined text-[18px]">send</span>
                <span>Enviar Consulta a Pedregosa</span>
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php
get_footer();
