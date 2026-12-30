<?php

return [

    'notice' => [
        'missing_key' => 'No hay clave de lectura. Cree una en los ajustes del proyecto, en Quiet Guard, y póngala en MONITOR_READ_KEY.',
        'refused' => 'Quiet Guard ha rechazado la clave de lectura. Compruebe que sigue existiendo, que es una clave de lectura y no la que envía los errores, y que su plan de Quiet Guard es de pago.',
        'unavailable' => 'Quiet Guard no responde en este momento. Próximo intento dentro de un minuto como mínimo.',
        'address' => 'No se encuentra Quiet Guard en esta dirección. Compruebe MONITOR_URL: empieza por https:// y lleva al servidor, o se deja vacía para quietguard.dev.',
        'later' => 'Aún sin leer: Quiet Guard va lento, o ya se le está preguntando. Vuelva a cargar la página en un momento.',
        'old' => 'Leído :age.',
        'old_unavailable' => 'Quiet Guard no responde en este momento. Leído :age.',
    ],

    'nothing_to_show' => 'Nada que mostrar',
    'empty_page' => 'Esta página está vacía',

    'status' => [
        'heading' => 'Estado',
        'unknown' => 'Desconocido',
        'checked' => 'Comprobado :age',
        'uptime' => [
            'label' => 'Disponibilidad',
            'up' => 'En línea',
            'down' => 'Fuera de línea',
            'maintenance' => 'Mantenimiento',
            'stale' => 'Sin comprobación reciente',
            'pending' => 'Aún sin comprobar',
            'not_monitored' => 'Sin vigilancia',
        ],
        'issues' => [
            'label' => 'Incidencias abiertas',
            'none' => 'Nada que tratar',
            'some' => 'Por tratar',
        ],
        'vulnerabilities' => [
            'label' => 'Vulnerabilidades',
            'none' => 'Ninguna conocida en las dependencias',
            'some' => 'En las dependencias',
            'off' => 'No incluido en su plan',
        ],
        'exposures' => [
            'label' => 'Archivos expuestos',
            'none' => 'Ninguno encontrado',
            'some' => 'Legibles por cualquiera',
            'off' => 'Búsqueda desactivada',
        ],
        'heartbeats' => [
            'label' => 'Tareas programadas con retraso',
            'none' => 'Ninguna con retraso',
            'some' => 'Sin señal a tiempo',
        ],
        'certificate' => ['label' => 'Caducidad del certificado'],
        'domain' => ['label' => 'Caducidad del dominio'],
        'backups' => [
            'label' => 'Última copia de seguridad',
            'none' => 'Ninguna por ahora',
            'off' => 'No incluido en su plan',
        ],
    ],

    'issues' => [
        'heading' => 'Incidencias abiertas',
        'class' => 'Incidencia',
        'times_seen' => 'Ocurrencias',
        'first_seen_at' => 'Primera vez',
        'last_seen_at' => 'Última vez',
        'none' => 'Ninguna incidencia abierta',
    ],

    'vulnerabilities' => [
        'heading' => 'Vulnerabilidades',
        'package' => 'Paquete',
        'installed_version' => 'Versión instalada',
        'severity' => 'Gravedad',
        'title' => 'Vulnerabilidad',
        'cve' => 'CVE',
        'detected_at' => 'Encontrada el',
        'none' => 'Ninguna vulnerabilidad conocida',
        'not_scanned' => 'Su plan de Quiet Guard no busca vulnerabilidades',
        'none_listed' => 'Ninguna vulnerabilidad en la lista',
    ],

    'severity' => [
        'critical' => 'Crítica',
        'high' => 'Alta',
        'medium' => 'Media',
        'low' => 'Baja',
        'unknown' => 'Sin evaluar',
    ],

    'backups' => [
        'heading' => 'Copias de seguridad',
        'name' => 'Nombre',
        'type' => 'Contenido',
        'size_bytes' => 'Tamaño',
        'created_at' => 'Fecha',
        'types' => [
            'database' => 'Base de datos',
            'files' => 'Archivos',
        ],
        'units' => 'B|kB|MB|GB|TB',
        'none' => 'Ninguna copia por ahora',
        'not_included' => 'Su plan de Quiet Guard no incluye copias de seguridad',
    ],

];
