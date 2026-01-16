<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class InitialSchema extends Migration
{
    public function up()
    {
        // Users
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 255],
            'email' => ['type' => 'VARCHAR', 'constraint' => 255],
            'create_at' => ['type' => 'TIMESTAMP', 'default' => new RawSql('CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users', true);

        // Tipos Vehiculo
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nombre' => ['type' => 'VARCHAR', 'constraint' => 50],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('tipos_vehiculo', true);

        // Estados Viaje
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nombre' => ['type' => 'VARCHAR', 'constraint' => 50],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('estados_viaje', true);

        // Vehiculos
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'matricula' => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true],
            'capacidad' => ['type' => 'INT', 'constraint' => 11],
            'tipo_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('tipo_id', 'tipos_vehiculo', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('vehiculos', true);

        // Viajes
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'origen' => ['type' => 'VARCHAR', 'constraint' => 100],
            'destino' => ['type' => 'VARCHAR', 'constraint' => 100],
            'fecha' => ['type' => 'TIMESTAMP', 'default' => new RawSql('CURRENT_TIMESTAMP')],
            'vehiculo_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'estado_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('vehiculo_id', 'vehiculos', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('estado_id', 'estados_viaje', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('viajes', true);
    }

    public function down()
    {
        $this->forge->dropTable('viajes');
        $this->forge->dropTable('vehiculos');
        $this->forge->dropTable('estados_viaje');
        $this->forge->dropTable('tipos_vehiculo');
        $this->forge->dropTable('users');
    }
}
