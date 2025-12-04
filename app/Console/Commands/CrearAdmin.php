<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CrearAdmin extends Command
{
    /**
     * Nombre del comando que se ejecutará en consola.
     */
    protected $signature = 'crear:admin';

    /**
     * Descripción del comando.
     */
    protected $description = 'Crear un nuevo usuario administrador';

    /**
     * Ejecutar el comando.
     */
    public function handle()
    {
        $this->info('Creación de usuario administrador');
        $this->info('--------------------------------');

        // Pedir datos
        $name = $this->ask('Nombre del administrador');
        $email = $this->ask('Email del administrador');
        $password = $this->secret('Contraseña del administrador (oculta)');

        // Crear usuario
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin'
        ]);

        $this->info('');
        $this->info('✔ Usuario administrador creado correctamente');
        $this->info("ID: {$user->id}");
        $this->info("Email: {$user->email}");
        $this->info("Rol: {$user->role}");
    }
}
