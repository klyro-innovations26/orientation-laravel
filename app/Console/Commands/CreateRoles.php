<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Role;

class CreateRoles extends Command
{
    /**
     * Nom de la commande
     */
    protected $signature = 'roles:create';

    /**
     * Description
     */
    protected $description = 'Créer les rôles par défaut';

    /**
     * Exécution
     */
    public function handle()
    {
        $roles = [
            'admin',
            'student',
        ];

        foreach ($roles as $role) {

            Role::firstOrCreate([
                'name' => $role,
            ]);

            $this->info("Rôle '{$role}' créé ou déjà existant.");
        }

        $this->info('Tous les rôles ont été créés avec succès.');

        return Command::SUCCESS;
    }
}