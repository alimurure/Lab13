<?php

namespace App\Console\Commands;

use App\Models\Album;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ImportarAlbumsExternos extends Command
{
    /**
     * El nombre y la firma del comando en la consola.
     * Se ejecuta como: php artisan albums:importar --user=ID
     */
    protected $signature = 'albums:importar {--user=1}';

    /**
     * La descripción del comando.
     */
    protected $description = 'Importa álbumes desde la API externa de JSONPlaceholder';

    /**
     * Ejecuta el comando de consola.
     */
    public function handle()
    {
        $userId = $this->option('user');
        
        // Busca al usuario en la base de datos; si no existe, frena con un error
        $user = User::find($userId);

        if (!$user) {
            $this->error("No se encontró ningún usuario con el ID: {$userId}");
            return Command::FAILURE;
        }

        $this->info("Importando álbumes para el usuario: {$user->name}...");

        // Petición GET a la API externa simulando parámetros de consulta
        $response = Http::get('https://jsonplaceholder.typicode.com/albums', [
            'userId' => 1, // Primer usuario de la API de pruebas
            '_limit' => 5,  // Limita el resultado a solo 5 álbumes
        ]);

        if ($response->failed()) {
            $this->error('No se pudo conectar con la API externa.');
            return Command::FAILURE;
        }

        // Recorre los elementos del JSON e inserta solo si no existen previamente
        foreach ($response->json() as $item) {
            Album::firstOrCreate(
                ['title' => $item['title'], 'user_id' => $user->id],
                ['description' => 'Importado desde JSONPlaceholder']
            );
        }

        $this->info('¡Importación completada con éxito!');
        return Command::SUCCESS;
    }
}