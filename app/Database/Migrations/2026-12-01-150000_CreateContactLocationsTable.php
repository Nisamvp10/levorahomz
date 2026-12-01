<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateContactLocationsTable extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('contact_locations')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'brand_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                ],
                'title' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                ],
                'location' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                ],
                'contact_number' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                ],
                'address' => [
                    'type' => 'TEXT',
                ],
                'address_id' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'default'    => null,
                ],
                'status' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                    'comment'    => '1=Active, 0=Inactive',
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);

            $this->forge->addKey('id', true);
            $this->forge->addKey('status');
            $this->forge->createTable('contact_locations', true);
        }

        // Preserve existing Contact Us showroom cards as initial active records when table is empty
        if ($this->db->table('contact_locations')->countAllResults() === 0) {
            $now = date('Y-m-d H:i:s');
            $defaultLocations = [
                [
                    'brand_name'     => 'Levora',
                    'title'          => 'Thodupuzha',
                    'location'       => 'Thodupuzha',
                    'contact_number' => '+91 8113905557',
                    'address'        => 'Suite 305, Metro Plaza, Edappally, Kochi 682024, India',
                    'address_id'     => null,
                    'status'         => 1,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ],
                [
                    'brand_name'     => 'Levora',
                    'title'          => 'Trippunithura',
                    'location'       => 'Trippunithura',
                    'contact_number' => '+91 8086017775',
                    'address'        => 'Suite 305, Metro Plaza, Edappally, Kochi 682024, India',
                    'address_id'     => null,
                    'status'         => 1,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ],
                [
                    'brand_name'     => 'Levora',
                    'title'          => 'Koothattukulam',
                    'location'       => 'Koothattukulam',
                    'contact_number' => '+91 9539122022',
                    'address'        => 'Suite 305, Metro Plaza, Edappally, Kochi 682024, India',
                    'address_id'     => null,
                    'status'         => 1,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ],
                [
                    'brand_name'     => 'Levora',
                    'title'          => 'Mala',
                    'location'       => 'Mala',
                    'contact_number' => '+91 9048134377',
                    'address'        => 'Suite 305, Metro Plaza, Edappally, Kochi 682024, India',
                    'address_id'     => null,
                    'status'         => 1,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ],
            ];
            $this->db->table('contact_locations')->insertBatch($defaultLocations);
        }

        // Safely register Admin Panel permissions for Contact Locations
        if ($this->db->tableExists('permissions') && $this->db->tableExists('role_permissions')) {
            $permissionNames = [
                'view_contact_locations',
                'create_contact_locations',
                'delete_contact_locations',
            ];

            $roleIds = [1, 2]; // Super Admin & Admin
            foreach ($permissionNames as $permName) {
                $existing = $this->db->table('permissions')
                    ->where('permission_name', $permName)
                    ->get()
                    ->getRowArray();

                if ($existing) {
                    $permId = (int) $existing['id'];
                } else {
                    $this->db->table('permissions')->insert(['permission_name' => $permName]);
                    $permId = (int) $this->db->insertID();
                }

                foreach ($roleIds as $roleId) {
                    $assigned = $this->db->table('role_permissions')
                        ->where('role_id', $roleId)
                        ->where('permission_id', $permId)
                        ->get()
                        ->getRowArray();

                    if (!$assigned) {
                        $this->db->table('role_permissions')->insert([
                            'role_id'       => $roleId,
                            'permission_id' => $permId,
                        ]);
                    }
                }
            }
        }
    }

    public function down()
    {
        if ($this->db->tableExists('permissions') && $this->db->tableExists('role_permissions')) {
            $permissionNames = [
                'view_contact_locations',
                'create_contact_locations',
                'delete_contact_locations',
            ];

            $rows = $this->db->table('permissions')
                ->whereIn('permission_name', $permissionNames)
                ->get()
                ->getResultArray();

            if (!empty($rows)) {
                $ids = array_column($rows, 'id');
                $this->db->table('role_permissions')->whereIn('permission_id', $ids)->delete();
                $this->db->table('permissions')->whereIn('id', $ids)->delete();
            }
        }

        $this->forge->dropTable('contact_locations', true);
    }
}
