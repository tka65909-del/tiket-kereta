<?php

namespace App\Database;

use Illuminate\Database\Connectors\PostgresConnector;
use PDO;

class NeonConnector extends PostgresConnector
{
    public function connect(array $config): PDO
    {
        // Build DSN dengan endpoint ID untuk Neon SNI workaround
        $endpointId = $config['neon_endpoint'] ?? null;

        if ($endpointId) {
            $dsn = sprintf(
                'pgsql:host=%s;port=%d;dbname=%s;sslmode=require;options=endpoint%%3D%s',
                $config['host'],
                $config['port'] ?? 5432,
                $config['database'],
                $endpointId
            );

            $options = $this->getOptions($config);

            return $this->createConnection($dsn, $config, $options);
        }

        return parent::connect($config);
    }
}
