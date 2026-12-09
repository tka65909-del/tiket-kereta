<?php

namespace App\Database;

use Illuminate\Database\Connectors\PostgresConnector;
use PDO;

class NeonConnector extends PostgresConnector
{
    public function connect(array $config): PDO
    {
        $endpointId = $config['neon_endpoint']
            ?? getenv('NEON_ENDPOINT_ID')
            ?: null;

        if ($endpointId) {
            // Set PGOPTIONS tepat sebelum PDO dibuat
            // libpq membaca env var ini saat membuka koneksi
            putenv('PGOPTIONS=endpoint=' . $endpointId);
            $_ENV['PGOPTIONS'] = 'endpoint=' . $endpointId;
        }

        return parent::connect($config);
    }
}
