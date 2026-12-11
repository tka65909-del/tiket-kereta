<?php

namespace App\Database;

use Illuminate\Database\Connectors\PostgresConnector;
use PDO;

class NeonConnector extends PostgresConnector
{
    public function connect(array $config): PDO
    {
        // Hardcode endpoint ID langsung - tidak bergantung pada env vars
        $endpointId = 'ep-nameless-glitter-bivxhfcb';

        // Set PGOPTIONS - cara ini terbukti bekerja dari test sebelumnya
        putenv('PGOPTIONS=endpoint=' . $endpointId);
        $_ENV['PGOPTIONS']    = 'endpoint=' . $endpointId;
        $_SERVER['PGOPTIONS'] = 'endpoint=' . $endpointId;

        // Log ke stderr untuk debug
        error_log('[NeonConnector] PGOPTIONS set to: endpoint=' . $endpointId);

        return parent::connect($config);
    }
}
