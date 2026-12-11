<?php
/**
 * Textos e imágenes predeterminadas de las páginas de Servicios (Pedregosa Corporativa 3.0)
 */
if (!defined('ABSPATH')) {
    exit;
}

function pedregosa_get_service_defaults($slug = '') {
    $theme_uri = get_template_directory_uri();
    $servicios = [
        'audiovisuales' => [
            'badge' => 'División Audiovisual & Colaboración',
            'badge_color' => 'bg-badge-accent-blue',
            'title' => 'Audiovisuales e Integración Multimedia',
            'subtitle' => 'Diseño e integración de salas ejecutivas, sistemas de videoconferencia Microsoft Teams y Zoom Rooms, pantallas táctiles y cartelería digital para administraciones públicas y empresas.',
            'hero_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBQUIEobhZtr4BoI6HCihb221vwQwVdQrAzrFFy2Q8oD4oQreo7YsTFGr8XlG8kWOxYuhRsRM2qqEH9S6d2TQVT7CLu3kDf9BWL4JwSv8-qWgAuLJuXOoeOOhDFniWvrmdU-4-SrdYbH-RwHVfO6sg1ptdReUmbpwLR5umZ5QTAcIdr6d-UwpBcs6ybtgPuKPzb9s8U5n_cpz2jyvFuvEg3yx8XojfihMkMYR4kuEcIA9w71DilGBRAYQ',
            'highlight_stat' => 'Más de 350 salas integradas',
            'features' => [
                [
                    'icon' => 'videocam',
                    'title' => 'Salas de Reuniones & Videoconferencia',
                    'desc' => 'Sistemas homologados con cámaras 4K PTZ, micrófonos con cancelación de ruido ambiental por IA y altavoces de sala integrados.'
                ],
                [
                    'icon' => 'tv',
                    'title' => 'Cartelería Digital & Gran Formato',
                    'desc' => 'Tótems interactivos, pantallas de recepción y software centralizado para difusión de contenidos dinámicos en sedes y edificios públicos.'
                ],
                [
                    'icon' => 'touch_app',
                    'title' => 'Monitores Interactivos Táctiles',
                    'desc' => 'Paneles táctiles multitoque de 65", 75" y 86" con resolución 4K y herramientas colaborativas de anotación en tiempo real.'
                ],
                [
                    'icon' => 'build_circle',
                    'title' => 'Instalación y Puesta en Marcha Llave en Mano',
                    'desc' => 'Equipo propio de instaladores certificados. Cableado estructurado oculto, configuración de red y soporte técnico posterior.'
                ]
            ],
            'catalog_link' => '#contacto-b2b',
            'catalog_text' => 'Solicitar Consultoría Técnica'
        ],
        'consumibles-e-impresoras' => [
            'badge' => 'Especialidad Histórica Homologada',
            'badge_color' => 'bg-primary-container',
            'title' => 'Consumibles, Impresoras y Servicios Gestionados de Impresión',
            'subtitle' => 'El mayor catálogo de tóner, tinta y consumibles en Andalucía. Especialistas en flotas gestionadas HP Managed y Xerox con ahorro demostrado de hasta un 30% en costes de impresión.',
            'hero_image' => $theme_uri . '/assets/img/tecnico-impresora-encuadrado.jpg',
            'highlight_stat' => 'Stock permanente de +10.000 referencias',
            'features' => [
                [
                    'icon' => 'print',
                    'title' => 'Tóner y Tinta Original Homologada',
                    'desc' => 'Garantía oficial de los principales fabricantes del mercado: HP, Brother, Epson, Xerox, Kyocera y Canon con entrega inmediata.'
                ],
                [
                    'icon' => 'recycling',
                    'title' => 'Línea Compatible & Remanufacturada ISO 14001',
                    'desc' => 'Cartuchos sostenibles de alto rendimiento con certificación europea de calidad, garantizando cero fallos y coste por página reducido.'
                ],
                [
                    'icon' => 'contract',
                    'title' => 'Servicio Gestionado Pago por Copia (PPU)',
                    'desc' => 'Monitorización automática de niveles de tinta. Le enviamos los consumibles antes de que se agoten e incluimos mantenimiento in situ.'
                ],
                [
                    'icon' => 'inventory_2',
                    'title' => 'Tambores, Fusores y Kits de Mantenimiento',
                    'desc' => 'Repuestos originales para alargar el ciclo de vida de sus equipos de impresión corporativos e industriales.'
                ]
            ],
            'catalog_link' => 'https://oficina.pedregosa.es',
            'catalog_text' => 'Ir a Tienda de Consumibles'
        ],
        'informatica' => [
            'badge' => 'División Tecnología IT',
            'badge_color' => 'bg-badge-accent-blue',
            'title' => 'Informática Profesional y Puestos de Trabajo',
            'subtitle' => 'Renovación integral de parques informáticos para empresas y organismos: portátiles profesionales, equipos de sobremesa, almacenamiento, redes y software estándar.',
            'hero_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBb4ypWCBlBsscQRESZ_4mOkbnmmPQmu0Hx6sXj4G0cy3okxN35Jp5LJpzZKDxO9bIoqj72bqH9ayXUFQGsacXE3hs6NMxUYLI7zHRQPP9IVx5mLIV_ecBuCR_G44bDeE84nEC_vqaPC7tgjagDoZZBr36VjPZUa9H3AKnL7Ez9dBrbPW1LTOUNldlXHSU_Y3Azdf5AvqtxH-CM7gUZrwzBOXjuVgZRjNoKW-aml_37Afowy3mn9X8pWw',
            'highlight_stat' => 'Adjudicatarios en Gobiernos y Grandes Empresas',
            'features' => [
                [
                    'icon' => 'laptop_mac',
                    'title' => 'Puestos de Trabajo Fijos y Portátiles',
                    'desc' => 'Equipos para trabajo híbrido y movilidad empresarial: portátiles ultraligeros, estaciones de trabajo y periféricos ergonómicos.'
                ],
                [
                    'icon' => 'hard_drive',
                    'title' => 'Almacenamiento y Periféricos IT',
                    'desc' => 'Unidades SSD, discos externos, memorias, monitores profesionales, webcams y accesorios homologados para puestos de oficina.'
                ],
                [
                    'icon' => 'hub',
                    'title' => 'Conectividad, Switches y WiFi',
                    'desc' => 'Equipamiento de red profesional, puntos de acceso WiFi, cableado estructurado y electrónica de red para oficinas y centros.'
                ],
                [
                    'icon' => 'apps',
                    'title' => 'Software Estándar y Ofimática',
                    'desc' => 'Suministro de software estándar, sistemas operativos y suites ofimáticas listas para despliegue en equipos nuevos.'
                ]
            ],
            'catalog_link' => 'https://tienda.pedregosa.es',
            'catalog_text' => 'Ir a Tienda de Informática'
        ],
        'mobiliario-e-instalaciones-de-oficina' => [
            'badge' => 'Arquitectura de Espacios & Ergonomía',
            'badge_color' => 'bg-badge-accent-emerald',
            'title' => 'Muebles para oficinas y salas de reuniones o multiusos',
            'subtitle' => 'Diseño de espacios de trabajo colaborativos y saludables. Suministro y montaje de muebles para oficinas, salas de reuniones o multiusos, despachos de dirección y sillería técnica con proyección 3D.',
            'hero_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDDC9Yv0jdhrFPBbqvmUx8dQvSEzFFQDRmyOTt75d_axJzi8sudpSaiD27EGMQX0b97blxW_aO6t9KwNBGMAdaLSh3_3fshzOvcdUbPn1zV9XIs3ufIxWMduEo96lTvmXCMZU9r6pOVFqrnUJgMx0hhqKgA-6mSGRk8nm6vw9Fd7gY8iPX6AszjjTRDNvEK74aHEzr4WL4vkg78ZQZJw25fdUt3l9nz1V6K8aeIykYSB1dMQUBwC88DIA',
            'highlight_stat' => 'Montaje propio y mediciones in situ sin coste',
            'features' => [
                [
                    'icon' => 'table_restaurant',
                    'title' => 'Mesas Operativas y Sistemas Modulares',
                    'desc' => 'Programas de mesas individuales, islas de trabajo banco (bench) y mesas regulables en altura para bienestar laboral.'
                ],
                [
                    'icon' => 'chair',
                    'title' => 'Sillería Ergonómica Certificada',
                    'desc' => 'Sillas de oficina con mecanismos sincro, soporte lumbar regulable y tapicerías transpirables para uso intensivo de 8 horas.'
                ],
                [
                    'icon' => 'meeting_room',
                    'title' => 'Salas de Dirección y Juntas Ejecutivas',
                    'desc' => 'Mobiliario de alta gama con pasacables integrados, acabados en maderas nobles y electrificación para conferencias.'
                ],
                [
                    'icon' => 'domain',
                    'title' => 'Mamparas, Separadores y Cabinas Acústicas',
                    'desc' => 'Zonificación de oficinas sin obra para mejorar la concentración, privacidad telefónica y confort acústico.'
                ]
            ],
            'catalog_link' => 'https://oficina.pedregosa.es',
            'catalog_text' => 'Catálogo de Mobiliario'
        ],
        'equipos-educat' => [
            'badge' => 'División Tecnología Educativa',
            'badge_color' => 'bg-badge-accent-amber',
            'title' => 'Tecnología Educativa',
            'subtitle' => 'Transformación digital de centros escolares, institutos, academias y universidades. Pantallas interactivas táctiles de última generación, portátiles para alumnos y carros de carga inteligentes.',
            'hero_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBfZsx4QUnwvzOG3Dg_H5h2Rl90sfUPbq5_rD0idGUaQcYPiOckWtJ7WH79fjyHJdYL5tsMB05oa3GfevE6kDBYU-P7wXlRe8X1zhzV8agve7iNcQ-KnCkbYtQ_WuEbjiRReULyaK0IxsTXgFgJeqb1gfO1oelBpwRUIPfUmcd_H-KfXtCy0Gvlkid7XhGh5QYoVzDkRW5EdhX2_ErFgZnn1JL69_z_KV_vBqLpksNHjYNF4mp-syxqQw',
            'highlight_stat' => 'Aulas Digitales & Entornos Educativos',
            'features' => [
                [
                    'icon' => 'co_present',
                    'title' => 'Paneles Interactivos Táctiles',
                    'desc' => 'Pantallas interactivas multitoque antirreflejos con Android integrado, doble lápiz de precisión y conectividad inalámbrica para alumnos.'
                ],
                [
                    'icon' => 'school',
                    'title' => 'Dispositivos Portátiles para Estudiantes',
                    'desc' => 'Ordenadores ajustados a las necesidades de profesores y estudiantes.'
                ],
                [
                    'icon' => 'charging_station',
                    'title' => 'Carros de Carga Seguros e Inteligentes',
                    'desc' => 'Mobiliario móvil blindado con cerradura de seguridad y regletas con temporizador inteligente para carga simultánea de 24 a 36 equipos.'
                ],
                [
                    'icon' => 'cast_for_education',
                    'title' => 'Equipamiento Multimedia y Didáctico',
                    'desc' => 'Escáner y cámaras documentales, pizarras interactivas rotulables, visualizadores 4K para aulas, microscopios educativos, kit de podcast, e iluminación.'
                ]
            ],
            'catalog_link' => '#contacto-b2b',
            'catalog_text' => 'Solicitar Demo para Centro Educativo'
        ],
        'artes-graficas-y-regalos' => [
            'badge' => 'Identidad de Marca & Merchandising',
            'badge_color' => 'bg-primary-container',
            'title' => 'Artes Gráficas, Rotulación y Regalos Publicitarios',
            'subtitle' => 'Impulsa la visibilidad de tu marca con impresión publicitaria de calidad profesional, catálogos, packaging corporativo, rotulación de sedes y más de 10.000 artículos promocionales personalizables.',
            'hero_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuARqgbe3vklYrj5rUrFrDDoQtVHXI_Lf1xVR3VJecsUUiPDzXZpyHfQJF8GKjE1TqdTgXzHTSWgyf76aVQ6V45VNSqT1g015PjPNDNm9Y-5fD0262f3H1aSYz2I5JNvRUyVhUAuy4adUu0Z2RTdokRjorkm5Bt8e_UgvoqADjTJEnzoaRnA4aVbjfb2zH2EmsOGcC-SpiozBMKV8xYxlJyF4Xm3zySrzgHDIipZy3vqW2IlMnUW80p23w',
            'highlight_stat' => 'Talleres propios de marcaje y serigrafía',
            'features' => [
                [
                    'icon' => 'draw',
                    'title' => 'Impresión Digital, Offset y Papelería Corporativa',
                    'desc' => 'Carpetas con solapa, tarjetas de visita con acabados especiales, folletos, trípticos y catálogos de producto con encuadernación profesional.'
                ],
                [
                    'icon' => 'card_giftcard',
                    'title' => 'Regalos Publicitarios y Merchandising',
                    'desc' => 'Bolígrafos de marca, botellas térmicas, memorias USB, textil corporativo bordado y bienvenida para empleados (welcome packs).'
                ],
                [
                    'icon' => 'calendar_month',
                    'title' => 'Agendas Ejecutivas y Calendarios',
                    'desc' => 'Producción estacional de calendarios de pared y mesa, agendas personalizadas con grabado en seco o serigrafía a todo color.'
                ],
                [
                    'icon' => 'storefront',
                    'title' => 'Rotulación, Roll-ups y Señalética',
                    'desc' => 'Vinilos para escaparates, lonas de gran formato, roll-ups para ferias y congresos, y placas corporativas para entradas de edificios.'
                ]
            ],
            'catalog_link' => '#contacto-b2b',
            'catalog_text' => 'Solicitar Catálogo de Regalos'
        ]
    ];

    return isset($servicios[$slug]) ? $servicios[$slug] : $servicios['consumibles-e-impresoras'];
}
