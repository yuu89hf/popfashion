<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEcommerceTables extends Migration
{
    public function up(): void
    {
        // 1. Users
        $this->forge->addField([
            'id'            => ['type' => 'INTEGER', 'auto_increment' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 160, 'unique' => true],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'phone'         => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'address'       => ['type' => 'TEXT', 'null' => true],
            'role'          => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'customer'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('users', true);

        // 2. Categories
        $this->forge->addField([
            'id'          => ['type' => 'INTEGER', 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'slug'        => ['type' => 'VARCHAR', 'constraint' => 120, 'unique' => true],
            'description' => ['type' => 'TEXT', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('categories', true);

        // 3. Products
        $this->forge->addField([
            'id'              => ['type' => 'INTEGER', 'auto_increment' => true],
            'category_id'     => ['type' => 'INTEGER'],
            'name'            => ['type' => 'VARCHAR', 'constraint' => 160],
            'slug'            => ['type' => 'VARCHAR', 'constraint' => 180, 'unique' => true],
            'sku'             => ['type' => 'VARCHAR', 'constraint' => 60, 'unique' => true],
            'description'     => ['type' => 'TEXT', 'null' => true],
            'price'           => ['type' => 'INTEGER', 'default' => 0],
            'stock'           => ['type' => 'INTEGER', 'default' => 0],
            'image'           => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'secondary_image' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'gallery_images'  => ['type' => 'TEXT', 'null' => true],
            'sizes'           => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'S,M,L,XL,2XL'],
            'is_featured'     => ['type' => 'INTEGER', 'default' => 0],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('products', true);

        // 4. Cart Items
        $this->forge->addField([
            'id'         => ['type' => 'INTEGER', 'auto_increment' => true],
            'user_id'    => ['type' => 'INTEGER'],
            'product_id' => ['type' => 'INTEGER'],
            'size'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'L'],
            'quantity'   => ['type' => 'INTEGER', 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('cart_items', true);

        // 5. Orders
        $this->forge->addField([
            'id'               => ['type' => 'INTEGER', 'auto_increment' => true],
            'order_code'       => ['type' => 'VARCHAR', 'constraint' => 40, 'unique' => true],
            'user_id'          => ['type' => 'INTEGER'],
            'recipient_name'   => ['type' => 'VARCHAR', 'constraint' => 120],
            'recipient_phone'  => ['type' => 'VARCHAR', 'constraint' => 30],
            'shipping_address' => ['type' => 'TEXT'],
            'shipping_method'  => ['type' => 'VARCHAR', 'constraint' => 60],
            'shipping_cost'    => ['type' => 'INTEGER', 'default' => 0],
            'payment_method'   => ['type' => 'VARCHAR', 'constraint' => 60],
            'payment_status'   => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'unpaid'],
            'order_status'     => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
            'subtotal'         => ['type' => 'INTEGER', 'default' => 0],
            'total_amount'     => ['type' => 'INTEGER', 'default' => 0],
            'notes'            => ['type' => 'TEXT', 'null' => true],
            'paid_at'          => ['type' => 'DATETIME', 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('orders', true);

        // 6. Order Items
        $this->forge->addField([
            'id'           => ['type' => 'INTEGER', 'auto_increment' => true],
            'order_id'     => ['type' => 'INTEGER'],
            'product_id'   => ['type' => 'INTEGER', 'null' => true],
            'product_name' => ['type' => 'VARCHAR', 'constraint' => 160],
            'size'         => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'L'],
            'unit_price'   => ['type' => 'INTEGER', 'default' => 0],
            'quantity'     => ['type' => 'INTEGER', 'default' => 1],
            'line_total'   => ['type' => 'INTEGER', 'default' => 0],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('order_items', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('order_items', true);
        $this->forge->dropTable('orders', true);
        $this->forge->dropTable('cart_items', true);
        $this->forge->dropTable('products', true);
        $this->forge->dropTable('categories', true);
        $this->forge->dropTable('users', true);
    }
}
