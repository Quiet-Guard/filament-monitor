<?php

return [

    'notice' => [
        'missing_key' => 'No read key. Create one in the settings of the project in Quiet Guard, then put it in MONITOR_READ_KEY.',
        'refused' => 'Quiet Guard refused the read key. Check that it still exists, that it is a read key and not the one that sends errors, and that your Quiet Guard plan is a paid one.',
        'unavailable' => 'Quiet Guard does not answer right now. The next try is in a minute at the earliest.',
        'address' => 'Quiet Guard was not found at this address. Check MONITOR_URL: it starts with https:// and leads to the server, or is left empty for quietguard.dev.',
        'later' => 'Not read yet: Quiet Guard is slow, or already being asked. Reload the page in a moment.',
        'old' => 'Read :age.',
        'old_unavailable' => 'Quiet Guard does not answer right now. Read :age.',
    ],

    'nothing_to_show' => 'Nothing to show',
    'empty_page' => 'This page is empty',

    'status' => [
        'heading' => 'State',
        'unknown' => 'Unknown',
        'checked' => 'Checked :age',
        'uptime' => [
            'label' => 'Uptime',
            'up' => 'Online',
            'down' => 'Offline',
            'maintenance' => 'Maintenance',
            'stale' => 'No recent check',
            'pending' => 'Not checked yet',
            'not_monitored' => 'Not monitored',
        ],
        'issues' => [
            'label' => 'Open issues',
            'none' => 'Nothing to handle',
            'some' => 'To handle',
        ],
        'vulnerabilities' => [
            'label' => 'Vulnerabilities',
            'none' => 'None known in the dependencies',
            'some' => 'In the dependencies',
            'off' => 'Not in your plan',
        ],
        'exposures' => [
            'label' => 'Exposed files',
            'none' => 'None found',
            'some' => 'Readable by anyone',
            'off' => 'Check switched off',
        ],
        'heartbeats' => [
            'label' => 'Late scheduled tasks',
            'none' => 'None is late',
            'some' => 'Did not report in time',
        ],
        'certificate' => ['label' => 'Certificate expires'],
        'domain' => ['label' => 'Domain expires'],
        'backups' => [
            'label' => 'Last backup',
            'none' => 'None yet',
            'off' => 'Not in your plan',
        ],
    ],

    'issues' => [
        'heading' => 'Open issues',
        'class' => 'Issue',
        'times_seen' => 'Occurrences',
        'first_seen_at' => 'First seen',
        'last_seen_at' => 'Last seen',
        'none' => 'No open issue',
    ],

    'vulnerabilities' => [
        'heading' => 'Vulnerabilities',
        'package' => 'Package',
        'installed_version' => 'Installed',
        'severity' => 'Severity',
        'title' => 'Vulnerability',
        'cve' => 'CVE',
        'detected_at' => 'Found',
        'none' => 'No known vulnerability',
        'not_scanned' => 'Your Quiet Guard plan does not look for vulnerabilities',
        'none_listed' => 'No vulnerability listed',
    ],

    'severity' => [
        'critical' => 'Critical',
        'high' => 'High',
        'medium' => 'Medium',
        'low' => 'Low',
        'unknown' => 'Not rated',
    ],

    'backups' => [
        'heading' => 'Backups',
        'name' => 'Name',
        'type' => 'Content',
        'size_bytes' => 'Size',
        'created_at' => 'Date',
        'types' => [
            'database' => 'Database',
            'files' => 'Files',
        ],
        'units' => 'B|KB|MB|GB|TB',
        'none' => 'No backup yet',
        'not_included' => 'Your Quiet Guard plan has no backups',
    ],

];
