<?php

namespace App\Database;

use Illuminate\Database\Connectors\PostgresConnector;
use PDO;

class NeonConnector extends PostgresConnector
{
    public function connect(array $config): PDO
    {
        // Ambil endpoint ID dari config atau env langsung
        $endpointId = $config['neon_endpoint']
            ?? getenv('NEON_ENDPOINT_ID')
            ?: null;

        if ($endpointId) {
            $host     = $config['host'];
            $port     = $config['port'] ?? 5432;
            $database = $config['database'];
            $username = $config['username'];
            $password = $config['password'];

            // Build DSN dengan options=endpoint untuk Neon SNI workaround
            $dsn = "pgsql:host={$host};port={$port};dbname={$database};sslmode=require;options=endpoint%3D{$endpointId}";

            $options = $this->getOptions($config);

            $pdo = $this->createConnection($dsn, $config, $options);

            // Set timezone dan search_path seperti connector standar
            $pdo->prepare("SET timezone = 'UTC'")->execute();
            $pdo->prepare("SET search_path = 'public'")->execute();

            return $pdo;
        }

        return parent::connect($config);
    }
}
