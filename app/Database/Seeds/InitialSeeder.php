<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        // Users
        $users = [
            ['name' => 'rodrigo', 'email' => 'rodrigo@gmail.com'],
            ['name' => 'rodrigo2', 'email' => 'rodrigo2@gmail.com'],
        ];
        $this->db->table('users')->insertBatch($users);

        // Tipos
        $tipos = [
            ['nombre' => 'Camión'],
            ['nombre' => 'Furgoneta'],
            ['nombre' => 'Moto'],
        ];
        $this->db->table('tipos_vehiculo')->insertBatch($tipos);

        // Estados
        $estados = [
            ['nombre' => 'Pendiente'],
            ['nombre' => 'En Ruta'],
            ['nombre' => 'Finalizado'],
        ];
        $this->db->table('estados_viaje')->insertBatch($estados);
    }
}
