<?php

return [

    'notice' => [
        'missing_key' => 'Aucune clé de lecture. Créez-en une dans les réglages du projet, sur Quiet Guard, puis placez-la dans MONITOR_READ_KEY.',
        'refused' => 'Quiet Guard a refusé la clé de lecture. Vérifiez qu’elle existe encore et que c’est bien une clé de lecture, pas celle qui envoie les erreurs, et que votre forfait Quiet Guard est payant.',
        'unavailable' => 'Quiet Guard ne répond pas pour le moment. Prochain essai dans une minute au plus tôt.',
        'address' => 'Quiet Guard est introuvable à cette adresse. Vérifiez MONITOR_URL : elle commence par https:// et mène au serveur, ou reste vide pour quietguard.dev.',
        'later' => 'Pas encore lu : Quiet Guard est lent, ou déjà interrogé. Rechargez la page dans un instant.',
        'old' => 'Lu :age.',
        'old_unavailable' => 'Quiet Guard ne répond pas pour le moment. Lu :age.',
    ],

    'nothing_to_show' => 'Rien à afficher',
    'empty_page' => 'Cette page est vide',

    'status' => [
        'heading' => 'État',
        'unknown' => 'Inconnu',
        'checked' => 'Vérifié :age',
        'uptime' => [
            'label' => 'Disponibilité',
            'up' => 'En ligne',
            'down' => 'Hors ligne',
            'maintenance' => 'Maintenance',
            'stale' => 'Pas de contrôle récent',
            'pending' => 'Pas encore contrôlé',
            'not_monitored' => 'Non surveillé',
        ],
        'issues' => [
            'label' => 'Anomalies ouvertes',
            'none' => 'Rien à traiter',
            'some' => 'À traiter',
        ],
        'vulnerabilities' => [
            'label' => 'Vulnérabilités',
            'none' => 'Aucune connue dans les dépendances',
            'some' => 'Dans les dépendances',
            'off' => 'Absent de votre forfait',
        ],
        'exposures' => [
            'label' => 'Fichiers exposés',
            'none' => 'Aucun trouvé',
            'some' => 'Lisibles par n’importe qui',
            'off' => 'Recherche désactivée',
        ],
        'heartbeats' => [
            'label' => 'Tâches planifiées en retard',
            'none' => 'Aucune en retard',
            'some' => 'Pas de signal à temps',
        ],
        'certificate' => ['label' => 'Expiration du certificat'],
        'domain' => ['label' => 'Expiration du domaine'],
        'backups' => [
            'label' => 'Dernière sauvegarde',
            'none' => 'Aucune pour l’instant',
            'off' => 'Absent de votre forfait',
        ],
    ],

    'issues' => [
        'heading' => 'Anomalies ouvertes',
        'class' => 'Anomalie',
        'times_seen' => 'Occurrences',
        'first_seen_at' => 'Première fois',
        'last_seen_at' => 'Dernière fois',
        'none' => 'Aucune anomalie ouverte',
    ],

    'vulnerabilities' => [
        'heading' => 'Vulnérabilités',
        'package' => 'Paquet',
        'installed_version' => 'Version installée',
        'severity' => 'Gravité',
        'title' => 'Vulnérabilité',
        'cve' => 'CVE',
        'detected_at' => 'Trouvée le',
        'none' => 'Aucune vulnérabilité connue',
        'not_scanned' => 'Votre forfait Quiet Guard ne recherche pas les vulnérabilités',
        'none_listed' => 'Aucune vulnérabilité listée',
    ],

    'severity' => [
        'critical' => 'Critique',
        'high' => 'Élevée',
        'medium' => 'Moyenne',
        'low' => 'Faible',
        'unknown' => 'Non évaluée',
    ],

    'backups' => [
        'heading' => 'Sauvegardes',
        'name' => 'Nom',
        'type' => 'Contenu',
        'size_bytes' => 'Taille',
        'created_at' => 'Date',
        'types' => [
            'database' => 'Base de données',
            'files' => 'Fichiers',
        ],
        'units' => 'o|ko|Mo|Go|To',
        'none' => 'Aucune sauvegarde pour l’instant',
        'not_included' => 'Votre forfait Quiet Guard ne comprend pas les sauvegardes',
    ],

];
