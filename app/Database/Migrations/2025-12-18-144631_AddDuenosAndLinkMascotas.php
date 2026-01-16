<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDuenosAndLinkMascotas extends Migration
{
    public function up()
    {
        // Table duenos
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nombre' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'apellido' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'telefono' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'null'       => true,
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'direccion' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('duenos');

        // Add dueno_id to mascotas
        $fields = [
            'dueno_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'id',
            ],
        ];
        $this->forge->addColumn('mascotas', $fields);
        
        // Add Foreign Key (optional but good practice, doing it via SQL if forge usage is complex for FKs in addColumn)
        // $this->db->query('ALTER TABLE mascotas ADD CONSTRAINT fk_mascotas_duenos FOREIGN KEY (dueno_id) REFERENCES duenos(id) ON DELETE SET NULL ON UPDATE CASCADE');
    }

    public function down()
    {
        $this->forge->dropColumn('mascotas', 'dueno_id');
        $this->forge->dropTable('duenos');
    }
}
