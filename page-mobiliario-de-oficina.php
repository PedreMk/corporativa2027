<?php
/**
 * Template Name: División Mobiliario de Oficina
 * Template Post Type: page
 * 
 * Pedregosa Corporativa 3.0
 */
get_header();
?>
<main class="pt-[116px]">
    
    <!-- =========================================================================
         HERO EDITORIAL: DIVISIÓN MOBILIARIO & MESAS DE TRABAJO (ESTILO EMOBOK)
         ========================================================================= -->
    <section class="relative py-12 md:py-16 bg-gradient-to-b from-slate-50 via-white to-slate-50/50 border-b border-slate-200 pattern-grid overflow-hidden">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-6">
          <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-primary transition-colors">Inicio</a>
          <span class="text-slate-300">/</span>
          <a href="<?php echo esc_url(home_url('/#divisiones')); ?>" class="hover:text-primary transition-colors">Divisiones</a>
          <span class="text-slate-300">/</span>
          <span class="text-primary font-bold">Mobiliario de Oficina &amp; Mesas de Trabajo</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
          
          <!-- Columna Textos Hero -->
          <div class="lg:col-span-7 space-y-6">
            <div class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-100 text-xs font-bold uppercase tracking-widest text-emerald-800 shadow-xs">
              <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
              <span>Distribuidor Oficial Emobok &bull; Diseño y proyecto a medida</span>
            </div>

            <?php
            $mob_id = get_the_ID();
            $mob_val = function($k, $d) use ($mob_id) {
                $v = $mob_id ? get_post_meta($mob_id, $k, true) : '';
                return ($v !== '') ? $v : $d;
            };
            ?>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-950 tracking-tight leading-[1.14]">
              <?php echo esc_html($mob_val('_ped_mob_title', 'Mesas de trabajo, mobiliario operativo y espacios de dirección.')); ?>
            </h1>

            <p class="text-base sm:text-lg text-slate-600 leading-relaxed font-normal">
              <?php echo esc_html($mob_val('_ped_mob_subtitle', 'Suministramos muebles para oficinas, salas de reuniones y espacios multiusos que potencian la comodidad y productividad. Mesas operativas, despachos de dirección, sillería ergonómica y montaje propio según zona.')); ?>
            </p>

            <!-- Badges de Solvencia -->
            <div class="flex flex-wrap items-center gap-2 pt-1 text-xs font-bold text-slate-700">
              <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-slate-200 shadow-xs">
                <span class="material-symbols-outlined text-emerald-600 text-[17px]">architecture</span>
                <span>Diseño y proyecto a medida</span>
              </span>
              <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-slate-200 shadow-xs">
                <span class="material-symbols-outlined text-emerald-600 text-[17px]">handyman</span>
                <span>Montaje propio según zona</span>
              </span>
              <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-slate-200 shadow-xs">
                <span class="material-symbols-outlined text-emerald-600 text-[17px]">meeting_room</span>
                <span>Oficinas, Reuniones y Multiusos</span>
              </span>
              <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-slate-200 shadow-xs">
                <span class="material-symbols-outlined text-emerald-600 text-[17px]">verified</span>
                <span>Fabricación Nacional</span>
              </span>
            </div>

            <!-- Botones de Acción -->
            <div class="flex flex-wrap items-center gap-4 pt-2">
              <a href="#solicitud-proyecto" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded bg-primary-container hover:bg-crimson-deep text-white font-bold text-sm shadow-sm hover:shadow transition-all">
                <span class="material-symbols-outlined text-[19px]">assignment</span>
                <span>Solicitar Presupuesto de Mobiliario</span>
              </a>
              <a href="https://pedregosa.es/wp-content/uploads/2026/CATALOGOS/EMOBOK_MAGAZINE_2026.pdf" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm shadow-sm transition-all">
                <span class="material-symbols-outlined text-[19px]">picture_as_pdf</span>
                <span>Descargar Catálogo Emobok PDF</span>
              </a>
            </div>
          </div>

          <!-- Columna Imagen Hero -->
          <div class="lg:col-span-5">
            <div class="relative rounded-2xl overflow-hidden border border-slate-200 shadow-2xl bg-slate-900 aspect-[4/3] group">
              <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?php echo esc_url(home_url('/wp-content/uploads/2022/06/mobiliario-1.jpg')); ?>" alt="Muebles para oficinas y salas de reuniones Emobok"/>
              <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/20 to-transparent pointer-events-none"></div>
              <div class="absolute bottom-4 left-4 right-4 bg-slate-900/90 backdrop-blur-md p-4 rounded-xl border border-white/15 text-white">
                <div class="text-[11px] font-bold text-emerald-400 uppercase tracking-wider mb-1 flex items-center gap-1.5">
                  <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                  <span>COLECCIÓN EMOBOK MAGAZINE 2026</span>
                </div>
                <div class="text-sm font-bold text-white">Muebles para oficinas, salas de reuniones y multiusos</div>
                <div class="text-xs text-slate-300 mt-1">Suministro directo de fabricante con montaje propio según zona</div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- =========================================================================
         SELECTOR / FILTROS DE CATEGORÍA DE MOBILIARIO
         ========================================================================= -->
    <section class="py-6 bg-slate-900 text-white sticky top-[116px] z-30 shadow-md">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-4 overflow-x-auto no-scrollbar py-1">
          <span class="text-xs font-bold uppercase tracking-wider text-slate-400 whitespace-nowrap hidden sm:inline">Filtrar Colecciones:</span>
          <div class="flex items-center gap-2 overflow-x-auto no-scrollbar text-xs font-semibold">
            <button type="button" onclick="filterFurniture('all')" class="filter-btn active px-3.5 py-1.5 rounded-lg border border-slate-700 hover:border-slate-500 transition whitespace-nowrap cursor-pointer">Todas las Categorías</button>
            <button type="button" onclick="filterFurniture('operativas')" class="filter-btn px-3.5 py-1.5 rounded-lg bg-slate-800 text-slate-300 border border-slate-700 hover:border-slate-500 hover:text-white transition whitespace-nowrap cursor-pointer">Mesas Operativas</button>
            <button type="button" onclick="filterFurniture('direccion')" class="filter-btn px-3.5 py-1.5 rounded-lg bg-slate-800 text-slate-300 border border-slate-700 hover:border-slate-500 hover:text-white transition whitespace-nowrap cursor-pointer">Dirección</button>
            <button type="button" onclick="filterFurniture('reunion')" class="filter-btn px-3.5 py-1.5 rounded-lg bg-slate-800 text-slate-300 border border-slate-700 hover:border-slate-500 hover:text-white transition whitespace-nowrap cursor-pointer">Salas de Reuniones</button>
            <button type="button" onclick="filterFurniture('recepcion')" class="filter-btn px-3.5 py-1.5 rounded-lg bg-slate-800 text-slate-300 border border-slate-700 hover:border-slate-500 hover:text-white transition whitespace-nowrap cursor-pointer">Recepción y Multiusos</button>
            <button type="button" onclick="filterFurniture('silleria')" class="filter-btn px-3.5 py-1.5 rounded-lg bg-slate-800 text-slate-300 border border-slate-700 hover:border-slate-500 hover:text-white transition whitespace-nowrap cursor-pointer">Sillería</button>
            <button type="button" onclick="filterFurniture('almacenaje')" class="filter-btn px-3.5 py-1.5 rounded-lg bg-slate-800 text-slate-300 border border-slate-700 hover:border-slate-500 hover:text-white transition whitespace-nowrap cursor-pointer">Almacenaje</button>
          </div>
          <a href="#solicitud-proyecto" class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-primary text-white text-xs font-bold whitespace-nowrap hover:bg-crimson-bright transition">
            <span class="material-symbols-outlined text-[15px]">call</span>
            <span>Asesor: 954 36 80 11</span>
          </a>
        </div>
      </div>
    </section>

    <!-- =========================================================================
         CATÁLOGO DE SERIES Y MODELOS DE MESAS DE TRABAJO (ESTILO EMOBOK)
         ========================================================================= -->
    <section class="py-16 sm:py-20 bg-white border-b border-slate-200" id="catalogo-mobiliario">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-12">
          <span class="text-xs font-extrabold uppercase tracking-widest text-primary">Colecciones Oficiales Emobok</span>
          <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-950 mt-1 tracking-tight">
            Muebles para oficinas, salas de reuniones y espacios multiusos
          </h2>
          <p class="text-slate-600 mt-2 text-sm leading-relaxed">
            Suministro de mobiliario profesional adaptado a cada entorno de trabajo, con planos orientativos y montaje propio según zona.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="furniture-grid">
          <article class="furniture-card bg-white border border-slate-200 rounded-2xl overflow-hidden hover:border-slate-400 hover:shadow-xl transition-all duration-300 flex flex-col justify-between group" data-category="operativas">
            <div>
              <div class="relative h-60 overflow-hidden bg-slate-100">
                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?php echo esc_url(home_url('/wp-content/uploads/2022/06/cabecera-mesas-oficina.jpg')); ?>" alt="Mesas operativas de oficina"/>
              </div>
              <div class="p-6">
                <h3 class="text-xl font-black text-slate-950">Mesas Operativas</h3>
                <p class="text-xs text-slate-600 mt-2 leading-relaxed">Puestos individuales, configuraciones dobles y soluciones modulares para zonas de trabajo diario en oficinas y administraciones.</p>
              </div>
            </div>
            <div class="px-6 pb-6 pt-3 border-t border-slate-100">
              <a href="#solicitud-proyecto" onclick="selectSeries('Mesas Operativas')" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-primary text-white font-bold text-xs flex items-center justify-center gap-2 transition"><span>Solicitar Presupuesto</span></a>
            </div>
          </article>

          <article class="furniture-card bg-white border border-slate-200 rounded-2xl overflow-hidden hover:border-slate-400 hover:shadow-xl transition-all duration-300 flex flex-col justify-between group" data-category="direccion">
            <div>
              <div class="relative h-60 overflow-hidden bg-slate-100">
                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/emobok-gea.png'); ?>" alt="Despachos de dirección Emobok Gea"/>
              </div>
              <div class="p-6">
                <h3 class="text-xl font-black text-slate-950">Despachos de Dirección</h3>
                <p class="text-xs text-slate-600 mt-2 leading-relaxed">Mesas ejecutivas, alas auxiliares y conjuntos de dirección con acabados en madera y metal adaptados a su espacio.</p>
              </div>
            </div>
            <div class="px-6 pb-6 pt-3 border-t border-slate-100">
              <a href="#solicitud-proyecto" onclick="selectSeries('Despachos de Dirección')" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-primary text-white font-bold text-xs flex items-center justify-center gap-2 transition"><span>Solicitar Presupuesto</span></a>
            </div>
          </article>

          <article class="furniture-card bg-white border border-slate-200 rounded-2xl overflow-hidden hover:border-slate-400 hover:shadow-xl transition-all duration-300 flex flex-col justify-between group" data-category="reunion">
            <div>
              <div class="relative h-60 overflow-hidden bg-slate-100">
                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/emobok-reuniones.png'); ?>" alt="Salas de reuniones y multiusos Emobok"/>
              </div>
              <div class="p-6">
                <h3 class="text-xl font-black text-slate-950">Salas de Reuniones y Multiusos</h3>
                <p class="text-xs text-slate-600 mt-2 leading-relaxed">Mesas de juntas, formación y salas polivalentes en distintos formatos y capacidades para empresas y centros públicos.</p>
              </div>
            </div>
            <div class="px-6 pb-6 pt-3 border-t border-slate-100">
              <a href="#solicitud-proyecto" onclick="selectSeries('Mesas Multiusos y Salas de Reuniones')" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-primary text-white font-bold text-xs flex items-center justify-center gap-2 transition"><span>Solicitar Presupuesto</span></a>
            </div>
          </article>

          <article class="furniture-card bg-white border border-slate-200 rounded-2xl overflow-hidden hover:border-slate-400 hover:shadow-xl transition-all duration-300 flex flex-col justify-between group" data-category="recepcion">
            <div>
              <div class="relative h-60 overflow-hidden bg-slate-100">
                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/emobok-recepcion.jpg'); ?>" alt="Recepción y zonas comunes Emobok"/>
              </div>
              <div class="p-6">
                <h3 class="text-xl font-black text-slate-950">Recepción y Zonas Comunes</h3>
                <p class="text-xs text-slate-600 mt-2 leading-relaxed">Mostradores de recepción, bancadas de espera y mobiliario auxiliar para entradas y zonas de atención.</p>
              </div>
            </div>
            <div class="px-6 pb-6 pt-3 border-t border-slate-100">
              <a href="#solicitud-proyecto" onclick="selectSeries('Recepción y Zonas Comunes')" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-primary text-white font-bold text-xs flex items-center justify-center gap-2 transition"><span>Solicitar Presupuesto</span></a>
            </div>
          </article>

          <article class="furniture-card bg-white border border-slate-200 rounded-2xl overflow-hidden hover:border-slate-400 hover:shadow-xl transition-all duration-300 flex flex-col justify-between group" data-category="silleria">
            <div>
              <div class="relative h-60 overflow-hidden bg-slate-100">
                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?php echo esc_url(home_url('/wp-content/uploads/2021/11/silla-operativa.png')); ?>" alt="Sillería de oficina"/>
              </div>
              <div class="p-6">
                <h3 class="text-xl font-black text-slate-950">Sillería de Oficina</h3>
                <p class="text-xs text-slate-600 mt-2 leading-relaxed">Sillas operativas ergonómicas, sillones de dirección, confidentes y sillería apilable para aulas o salas de espera.</p>
              </div>
            </div>
            <div class="px-6 pb-6 pt-3 border-t border-slate-100">
              <a href="#solicitud-proyecto" onclick="selectSeries('Sillería de Oficina')" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-primary text-white font-bold text-xs flex items-center justify-center gap-2 transition"><span>Solicitar Presupuesto</span></a>
            </div>
          </article>

          <article class="furniture-card bg-white border border-slate-200 rounded-2xl overflow-hidden hover:border-slate-400 hover:shadow-xl transition-all duration-300 flex flex-col justify-between group" data-category="almacenaje">
            <div>
              <div class="relative h-60 overflow-hidden bg-slate-100">
                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?php echo esc_url(home_url('/wp-content/uploads/2022/06/mobiliario-almacenaje.jpg')); ?>" alt="Armarios y almacenaje de oficina"/>
              </div>
              <div class="p-6">
                <h3 class="text-xl font-black text-slate-950">Armarios y Almacenaje</h3>
                <p class="text-xs text-slate-600 mt-2 leading-relaxed">Armarios metálicos y de melamina, cajoneras con cerradura, estanterías y soluciones de archivo para oficina.</p>
              </div>
            </div>
            <div class="px-6 pb-6 pt-3 border-t border-slate-100">
              <a href="#solicitud-proyecto" onclick="selectSeries('Armarios y Almacenaje')" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-primary text-white font-bold text-xs flex items-center justify-center gap-2 transition"><span>Solicitar Presupuesto</span></a>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- =========================================================================
         EL MÉTODO PEDREGOSA: PROYECTOS INTEGRALES DE MOBILIARIO
         ========================================================================= -->
    <section class="py-16 sm:py-20 bg-slate-50 border-b border-slate-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-3xl mx-auto mb-14">
          <span class="text-xs font-extrabold uppercase tracking-widest text-primary">Metodología de Trabajo</span>
          <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-950 mt-1 tracking-tight">
            Cómo gestionamos su proyecto de mobiliario de principio a fin
          </h2>
          <p class="text-slate-600 mt-2 text-sm leading-relaxed">
            Eliminamos cualquier incertidumbre con nuestro servicio integral de interiorismo corporativo y montaje propio en Andalucía.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          
          <!-- Paso 1 -->
          <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
              <div class="w-12 h-12 rounded-xl bg-red-50 text-primary flex items-center justify-center font-black text-lg mb-4">
                01
              </div>
              <h3 class="text-base font-extrabold text-slate-900 mb-2">Medición In Situ</h3>
              <p class="text-xs text-slate-600 leading-relaxed">
                Nos desplazamos a su sede en Sevilla o cualquier punto de Andalucía para tomar cotas exactas, revisar tomas eléctricas, pasos y luz natural.
              </p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] font-bold text-slate-400">
              Sin compromiso
            </div>
          </div>

          <!-- Paso 2 -->
          <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
              <div class="w-12 h-12 rounded-xl bg-red-50 text-primary flex items-center justify-center font-black text-lg mb-4">
                02
              </div>
              <h3 class="text-base font-extrabold text-slate-900 mb-2">Planos 2D &amp; Renders 3D</h3>
              <p class="text-xs text-slate-600 leading-relaxed">
                Elaboramos una propuesta de distribución óptima con infografías 3D fotorrealistas para que visualice su oficina antes de fabricar nada.
              </p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] font-bold text-slate-400">
              Estudio fotorrealista gratuito
            </div>
          </div>

          <!-- Paso 3 -->
          <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
              <div class="w-12 h-12 rounded-xl bg-red-50 text-primary flex items-center justify-center font-black text-lg mb-4">
                03
              </div>
              <h3 class="text-base font-extrabold text-slate-900 mb-2">Fabricación Nacional</h3>
              <p class="text-xs text-slate-600 leading-relaxed">
                Producción nacional Emobok con acabados resistentes y tableros certificados para uso profesional intensivo.
              </p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] font-bold text-slate-400">
              Plazos de fabricación ajustados
            </div>
          </div>

          <!-- Paso 4 -->
          <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
              <div class="w-12 h-12 rounded-xl bg-red-50 text-primary flex items-center justify-center font-black text-lg mb-4">
                04
              </div>
              <h3 class="text-base font-extrabold text-slate-900 mb-2">Montaje Propio según Zona</h3>
              <p class="text-xs text-slate-600 leading-relaxed">
                Realizamos suministro directo de mobiliario y, según ubicación geográfica, ofrecemos montaje propio en sus instalaciones.
              </p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] font-bold text-slate-400">
              Suministro y montaje según zona
            </div>
          </div>

        </div>

      </div>
    </section>

    <!-- =========================================================================
         BANNER DESCARGA CATÁLOGO EMOBOK PDF
         ========================================================================= -->
    <section class="py-12 bg-slate-900 text-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-slate-950 to-slate-900 border border-slate-800 p-8 sm:p-10 rounded-2xl flex flex-col md:flex-row items-center justify-between gap-8">
          <div class="flex items-center gap-6">
            <div class="w-20 h-28 flex-shrink-0 bg-white rounded-lg p-1 shadow-lg hidden sm:block">
              <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/portada-emobok.jpg'); ?>" alt="Catálogo Emobok Magazine" class="w-full h-full object-cover rounded"/>
            </div>
            <div>
              <span class="text-xs font-bold uppercase tracking-wider text-red-400">Documentación Oficial de Fabricante</span>
              <h3 class="text-xl sm:text-2xl font-extrabold text-white mt-1">Emobok Magazine 2026 &bull; Catálogo Completo</h3>
              <p class="text-slate-300 text-xs sm:text-sm mt-1 max-w-xl">
                Descubra todas las medidas, acabados, cartas de color y soluciones de mobiliario disponibles en PDF.
              </p>
            </div>
          </div>
          <div class="flex-shrink-0">
            <a href="https://pedregosa.es/wp-content/uploads/2026/CATALOGOS/EMOBOK_MAGAZINE_2026.pdf" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-primary-container hover:bg-crimson-bright text-white font-bold text-xs tracking-wide shadow-lg transition-all">
              <span class="material-symbols-outlined text-[18px]">download</span>
              <span>Descargar Catálogo Mobiliario PDF (48 MB)</span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================================================================
         FORMULARIO DE SOLICITUD DE PROYECTO / ASESORÍA 3D
         ========================================================================= -->
    <section class="py-16 sm:py-20 bg-white border-b border-slate-200" id="solicitud-proyecto">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
          
          <!-- Columna Información -->
          <div class="lg:col-span-5 space-y-6">
            <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-primary">
              <span class="w-2 h-2 rounded-full bg-primary-container"></span>
              <span>Atención Técnica Directa</span>
            </div>
            
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-950 tracking-tight">
              Solicite estudio de mobiliario y distribución 3D sin coste
            </h2>

            <p class="text-sm text-slate-600 leading-relaxed font-normal">
              Indíquenos las necesidades de su organización o el tipo de espacio a acondicionar. Un asesor especialista en mobiliario de oficina contactará con usted en menos de 24 horas laborables.
            </p>

            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-xl mt-0.5">apartment</span>
                <div>
                  <div class="text-xs font-bold text-slate-900">Atención Comercial Empresas</div>
                  <div class="text-xs text-slate-600">Sevilla &bull; Proyectos y envíos a toda España</div>
                </div>
              </div>
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-xl mt-0.5">call</span>
                <div>
                  <div class="text-xs font-bold text-slate-900">Teléfono Directo de Mobiliario</div>
                  <a href="tel:954368011" class="text-xs font-extrabold text-primary hover:underline">954 36 80 11</a>
                </div>
              </div>
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-xl mt-0.5">mail</span>
                <div>
                  <div class="text-xs font-bold text-slate-900">Correo Electrónico de Proyectos</div>
                  <a href="mailto:pedidos@pedregosa.es" class="text-xs text-slate-700 hover:text-primary">pedidos@pedregosa.es</a>
                </div>
              </div>
            </div>

            <div class="flex items-center gap-2 text-xs text-slate-500">
              <span class="material-symbols-outlined text-emerald-600 text-base">verified</span>
              <span>Suministro para universidades, empresas privadas y organismos públicos.</span>
            </div>
          </div>

          <!-- Columna Formulario -->
          <div class="lg:col-span-7">
            <div class="bg-slate-50 border border-slate-200 p-6 sm:p-8 rounded-2xl shadow-xs">
              <h3 class="text-lg font-bold text-slate-900 mb-1">Formulario de Presupuesto y Asesoría 3D</h3>
              <p class="text-xs text-slate-500 mb-6">Complete los campos para que podamos preparar una propuesta a medida:</p>

              <form id="furniture-project-form" onsubmit="handleFurnitureSubmit(event)" class="space-y-4">
                
                <!-- Tipo de Espacio -->
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Tipo de Proyecto / Espacio *</label>
                  <select id="form-space-type" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs bg-white text-slate-900 focus:outline-none focus:border-primary">
                    <option value="Oficina Completa / Proyecto Integral">Oficina Completa / Proyecto Integral</option>
                    <option value="Mesas Operativas">Mesas Operativas</option>
                    <option value="Mesas Multiusos y Salas de Reuniones">Mesas Multiusos y Salas de Reuniones</option>
                    <option value="Despachos de Dirección">Despachos de Dirección</option>
                    <option value="Recepción y Zonas Comunes">Recepción y Zonas Comunes</option>
                    <option value="Sillería de Oficina">Sillería de Oficina</option>
                    <option value="Armarios y Almacenaje">Armarios y Almacenaje</option>
                  </select>
                </div>

                <!-- Nº de puestos estimados -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nº estimado de puestos *</label>
                    <select id="form-seats-count" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs bg-white text-slate-900 focus:outline-none focus:border-primary">
                      <option value="1 a 5 puestos">1 a 5 puestos</option>
                      <option value="6 a 15 puestos">6 a 15 puestos</option>
                      <option value="16 a 50 puestos">16 a 50 puestos</option>
                      <option value="Más de 50 puestos">Más de 50 puestos (Gran Proyecto / Flota)</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Plazo previsto de instalación</label>
                    <select id="form-timeframe" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs bg-white text-slate-900 focus:outline-none focus:border-primary">
                      <option value="Inmediato (menos de 1 mes)">Inmediato (menos de 1 mes)</option>
                      <option value="A corto plazo (1 a 3 meses)">A corto plazo (1 a 3 meses)</option>
                      <option value="Fase de estudio / Licitación futura">Fase de estudio / Licitación futura</option>
                    </select>
                  </div>
                </div>

                <!-- Datos Personales -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nombre y Apellidos *</label>
                    <input type="text" id="form-name" required placeholder="Ej: Carmen Gómez" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs bg-white text-slate-900 focus:outline-none focus:border-primary"/>
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Empresa u Organismo *</label>
                    <input type="text" id="form-company" required placeholder="Ej: Consultores Asociados S.L." class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs bg-white text-slate-900 focus:outline-none focus:border-primary"/>
                  </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Teléfono Directo *</label>
                    <input type="tel" id="form-phone" required placeholder="Ej: 600 000 000" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs bg-white text-slate-900 focus:outline-none focus:border-primary"/>
                  </div>
                  <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Correo Electrónico *</label>
                    <input type="email" id="form-email" required placeholder="Ej: c.gomez@empresa.com" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs bg-white text-slate-900 focus:outline-none focus:border-primary"/>
                  </div>
                </div>

                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Detalles del proyecto o espacio (Medidas aproximadas, ubicación, etc.)</label>
                  <textarea id="form-comments" rows="3" placeholder="Indíquenos si dispone de plano, dimensiones del espacio, preferencias de acabado o si necesita visita técnica..." class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs bg-white text-slate-900 focus:outline-none focus:border-primary"></textarea>
                </div>

                <div class="pt-2">
                  <label class="flex items-start gap-2 cursor-pointer text-xs text-slate-600">
                    <input type="checkbox" required class="mt-0.5 rounded border-slate-300 text-primary focus:ring-primary"/>
                    <span>Acepto la <a href="<?php echo esc_url(home_url('/politica-privacidad/')); ?>" target="_blank" class="text-primary underline">política de privacidad</a> para la gestión de este presupuesto.</span>
                  </label>
                </div>

                <div class="pt-2">
                  <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-primary-container hover:bg-crimson-deep text-white font-bold text-sm shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer">
                    <span class="material-symbols-outlined text-[19px]">send</span>
                    <span>Enviar Solicitud de Proyecto</span>
                  </button>
                </div>

              </form>
            </div>
          </div>

        </div>

      </div>
    </section>

  </main>
<?php get_footer(); ?>