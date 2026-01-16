<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PopulateSeeder extends Seeder
{
    public function run()
    {
        // 1. Add More Types
        $newTypes = [
            ['nombre' => 'Conejo'],
            ['nombre' => 'Ratón'],
            ['nombre' => 'Gato'],
            ['nombre' => 'Perro'],
            ['nombre' => 'Loro'],
            ['nombre' => 'Pez'],
        ];
      
        $this->db->table('tipo de enfermedad')->ignore(true)->insertBatch($newTypes);

        // Get Type IDs for reference
        $types = $this->db->table('tipo de enfermedad')->get()->getResultArray();
        
        // 2. Add More Users
        $faker = \Faker\Factory::create('es_ES');
        $users = [];
        for ($i = 0; $i < 10; $i++) {
            $users[] = [
                'name'      => $faker->name,
                'email'     => $faker->unique()->email,
                'create_at' => date('Y-m-d H:i:s'),
            ];
        }
        $this->db->table('users')->insertBatch($users);

        // 3. Add Vehicles
        $vehicles = [];
        foreach($types as $type) {
            // Add 2 vehicles per type
            for ($j=0; $j<2; $j++) { 
                $vehicles[] = [
                    'matricula' => strtoupper($faker->bothify('???-####')),
                    'capacidad' => $faker->numberBetween(1000, 25000),
                    'tipo_id'   => $type['id'],
                ];
            }
        }
        $this->db->table('vehiculos')->ignore(true)->insertBatch($vehicles);
        
        // Get Vehicle IDs and Status IDs
        $vehicleIds = $this->db->table('vehiculos')->select('id')->get()->getResultArray();
        $statusIds = $this->db->table('estados_viaje')->select('id')->get()->getResultArray();

        // 4. Add Trips
        $trips = [];
        if (!empty($vehicleIds) && !empty($statusIds)) {
            for ($k=0; $k < 15; $k++) {
                $trips[] = [
                    'origen'      => $faker->city,
                    'destino'     => $faker->city,
                    'fecha'       => $faker->dateTimeBetween('-1 month', '+1 month')->format('Y-m-d H:i:s'),
                    'vehiculo_id' => $vehicleIds[array_rand($vehicleIds)]['id'],
                    'estado_id'   => $statusIds[array_rand($statusIds)]['id'],
                ];
            }
            $this->db->table('viajes')->insertBatch($trips);
        }
    }
}
