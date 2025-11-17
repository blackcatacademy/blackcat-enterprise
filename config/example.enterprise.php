<?php

declare(strict_types=1);

return [
    'bundles' => [
        [
            'id' => 'zero-trust',
            'name' => 'Zero Trust Suite',
            'features' => ['saml', 'mesh', 'observability'],
            'modules' => ['blackcat-auth', 'blackcat-mesh', 'blackcat-observability'],
        ],
        [
            'id' => 'regulated',
            'name' => 'Regulated Compliance Suite',
            'features' => ['pci', 'gdpr', 'audit'],
            'modules' => ['blackcat-governance', 'blackcat-security', 'blackcat-compliance'],
        ],
    ],
];
