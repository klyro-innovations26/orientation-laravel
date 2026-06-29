<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdmin extends Command
{
    /**
     * Nom de la commande
     */
    protected $signature = 'admin:create';

    /**
     * Description
     */
    protected $description = 'Créer un administrateur par défaut';

    /**
     * Exécution
     */
    public function handle()
    {
        // Vérifier que le rôle admin existe
        $role = Role::where('name', 'admin')->first();

        if (!$role) {
            $this->error("Le rôle 'admin' n'existe pas.");
            return Command::FAILURE;
        }

        // Vérifier si l'admin existe déjà
        $user = User::where('email', 'admin@example.com')->first();

        if ($user) {
            $this->warn('L’administrateur existe déjà.');

            // Associer le rôle si besoin
            if (!$user->roles()->where('role_id', $role->id)->exists()) {
                $user->roles()->attach($role->id);
            }

            return Command::SUCCESS;
        }

        // Création de l'admin
        $user = User::create([
            'fullname' => 'Administrateur',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password123'),
        ]);

        // Attribution du rôle admin
        $user->roles()->attach($role->id);

        $this->info('Administrateur créé avec succès.');
        $this->line('-----------------------------------');
        $this->line('Email    : admin@example.com');
        $this->line('Mot de passe : password123');
        $this->line('-----------------------------------');

        return Command::SUCCESS;
    }
}