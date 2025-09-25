<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TestDBConnection extends Command
{
    protected $signature = 'test:db-connection';
    protected $description = 'Probar la conexión a la base de datos';

    public function handle()
    {
        try {
            DB::connection()->getPdo();
            $this->info('✅ Conexión a la base de datos exitosa.');
        } catch (\Exception $e) {
            $this->error('❌ Error al conectar: ' . $e->getMessage());
        }
    }
}
