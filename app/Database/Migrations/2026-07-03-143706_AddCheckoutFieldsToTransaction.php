<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCheckoutFieldsToTransaction extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        
        if (!$db->fieldExists('biaya_admin', 'transaction')) {
            $this->forge->addColumn('transaction', [
                'biaya_admin' => [
                    'type' => 'DOUBLE',
                    'null' => TRUE,
                    'after' => 'ongkir'
                ],
                'kupon_code' => [
                    'type' => 'VARCHAR',
                    'constraint' => 20,
                    'null' => TRUE,
                    'after' => 'biaya_admin'
                ],
                'diskon_kupon' => [
                    'type' => 'DOUBLE',
                    'null' => TRUE,
                    'after' => 'kupon_code'
                ],
                'cashback' => [
                    'type' => 'DOUBLE',
                    'null' => TRUE,
                    'after' => 'diskon_kupon'
                ],
            ]);
        }
    }

    public function down()
    {
        $db = \Config\Database::connect();
        
        if ($db->fieldExists('biaya_admin', 'transaction')) {
            $this->forge->dropColumn('transaction', ['biaya_admin', 'kupon_code', 'diskon_kupon', 'cashback']);
        }
    }
}
