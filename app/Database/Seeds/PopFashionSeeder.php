<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PopFashionSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        // 1. Seed Users (Admin + Demo Customer)
        if ($this->db->table('users')->countAllResults() === 0) {
            $this->db->table('users')->insertBatch([
                [
                    'name'          => 'Admin Pop Fashion',
                    'email'         => 'admin@popfashion.id',
                    'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                    'phone'         => '0812-3456-7890',
                    'address'       => 'Jl. Kemang Raya No. 76, Jakarta Selatan',
                    'role'          => 'admin',
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
                [
                    'name'          => 'Raka Pratama',
                    'email'         => 'customer@popfashion.id',
                    'password_hash' => password_hash('customer123', PASSWORD_DEFAULT),
                    'phone'         => '0813-9876-5432',
                    'address'       => 'Jl. Braga No. 42, Bandung, Jawa Barat 40111',
                    'role'          => 'customer',
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
            ]);
        }

        // 2. Seed Categories
        if ($this->db->table('categories')->countAllResults() === 0) {
            $this->db->table('categories')->insertBatch([
                [
                    'name'        => 'Zip-Up Hoodies',
                    'slug'        => 'zip-up-hoodies',
                    'description' => 'Boxy & heavyweight full-zip hoodies dengan detail jahitan arsitektural.',
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'name'        => 'Y2K Graphic Series',
                    'slug'        => 'y2k-graphic-series',
                    'description' => 'Siluet streetwear Y2K bermotif bintang dan garis kontras tinggi.',
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'name'        => 'Heavyweight Essentials',
                    'slug'        => 'heavyweight-essentials',
                    'description' => 'Outerwear katun fleece 420–440 GSM dengan hardware metal & potongan boxy.',
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'name'        => 'Limited Drop',
                    'slug'        => 'limited-drop',
                    'description' => 'Koleksi edisi terbatas Pop Fashion dengan stok eksklusif.',
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
            ]);
        }

        $catRows = $this->db->table('categories')->get()->getResultArray();
        $catMap  = [];
        foreach ($catRows as $row) {
            $catMap[$row['slug']] = (int) $row['id'];
        }

        // 3. Seed Products with clean semantic WebP filenames
        if ($this->db->table('products')->countAllResults() === 0) {
            $products = [
                [
                    'category_id'     => $catMap['zip-up-hoodies'],
                    'name'            => 'Orbit Star Balaclava Zip Hoodie — Ash Grey',
                    'slug'            => 'orbit-star-balaclava-zip-hoodie-ash-grey',
                    'sku'             => 'PF-ZIP-001',
                    'description'     => 'Hoodie full-zip potongan boxy dengan tudung balaclava terintegrasi, panel saku lengkung ergonomis, dan bordir bintang Orbit di dada kiri. Bahan cotton fleece 400 GSM yang hangat dan tetap breathable.',
                    'price'           => 429000,
                    'stock'           => 18,
                    'image'           => 'orbit-star-zip-hoodie-ash-grey.webp',
                    'secondary_image' => 'orbit-star-zip-hoodie-ash-grey-balaclava.webp',
                    'gallery_images'  => json_encode([
                        'orbit-star-zip-hoodie-ash-grey.webp',
                        'orbit-star-zip-hoodie-ash-grey-balaclava.webp',
                        'orbit-star-zip-hoodie-ash-grey-back.webp',
                    ]),
                    'sizes'           => 'S,M,L,XL,2XL',
                    'is_featured'     => 1,
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ],
                [
                    'category_id'     => $catMap['limited-drop'],
                    'name'            => 'Orbit Star Balaclava Zip Hoodie — Dusty Rose',
                    'slug'            => 'orbit-star-balaclava-zip-hoodie-dusty-rose',
                    'sku'             => 'PF-LTD-002',
                    'description'     => 'Edisi terbatas warna Dusty Rose dengan resleting balaclava tinggi penutup wajah dan bordir bintang kuning kontras. Nyaman untuk cuaca dingin maupun gaya streetwear modern.',
                    'price'           => 469000,
                    'stock'           => 12,
                    'image'           => 'orbit-star-balaclava-hoodie-dusty-rose.webp',
                    'secondary_image' => 'orbit-star-balaclava-hoodie-dusty-rose-detail.webp',
                    'gallery_images'  => json_encode([
                        'orbit-star-balaclava-hoodie-dusty-rose.webp',
                        'orbit-star-balaclava-hoodie-dusty-rose-detail.webp',
                        'orbit-star-balaclava-hoodie-dusty-rose-back.webp',
                    ]),
                    'sizes'           => 'S,M,L,XL,2XL',
                    'is_featured'     => 1,
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ],
                [
                    'category_id'     => $catMap['heavyweight-essentials'],
                    'name'            => 'Clasp Lock Heavyweight Hoodie — Heather Grey',
                    'slug'            => 'clasp-lock-heavyweight-hoodie-heather-grey',
                    'sku'             => 'PF-HVY-003',
                    'description'     => 'Hoodie heavyweight 440 GSM dengan 3 pengait metal industrial (fireman clasp) di bagian depan dan rib lebar. Potongan cropped-boxy yang rapi di pinggang.',
                    'price'           => 519000,
                    'stock'           => 15,
                    'image'           => 'clasp-lock-heavyweight-hoodie-heather-grey.webp',
                    'secondary_image' => 'clasp-lock-heavyweight-hoodie-heather-grey-flatlay.webp',
                    'gallery_images'  => json_encode([
                        'clasp-lock-heavyweight-hoodie-heather-grey.webp',
                        'clasp-lock-heavyweight-hoodie-heather-grey-flatlay.webp',
                    ]),
                    'sizes'           => 'S,M,L,XL,2XL',
                    'is_featured'     => 1,
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ],
                [
                    'category_id'     => $catMap['y2k-graphic-series'],
                    'name'            => 'Nova Star Stripe Zip Hoodie — Monochrome',
                    'slug'            => 'nova-star-stripe-zip-hoodie-monochrome',
                    'sku'             => 'PF-Y2K-004',
                    'description'     => 'Zip hoodie bergaya Y2K grunge dengan motif garis hitam-abu dan cetak bintang distressed di seluruh badan serta tudung. Cocok dipadukan dengan baggy denim.',
                    'price'           => 389000,
                    'stock'           => 22,
                    'image'           => 'nova-star-stripe-hoodie-monochrome-hood.webp',
                    'secondary_image' => 'nova-star-stripe-hoodie-monochrome-front.webp',
                    'gallery_images'  => json_encode([
                        'nova-star-stripe-hoodie-monochrome-hood.webp',
                        'nova-star-stripe-hoodie-monochrome-front.webp',
                        'nova-star-stripe-hoodie-monochrome-open.webp',
                    ]),
                    'sizes'           => 'S,M,L,XL,2XL',
                    'is_featured'     => 1,
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ],
                [
                    'category_id'     => $catMap['y2k-graphic-series'],
                    'name'            => 'Nova Star Stripe Zip Hoodie — Cosmic Purple',
                    'slug'            => 'nova-star-stripe-zip-hoodie-cosmic-purple',
                    'sku'             => 'PF-Y2K-005',
                    'description'     => 'Varian warna Cosmic Purple dari seri Nova Star Stripe. Bahan fleece lembut bagian dalam dengan rib manset elastis dan potongan relaxed unisex.',
                    'price'           => 389000,
                    'stock'           => 16,
                    'image'           => 'nova-star-stripe-hoodie-cosmic-purple.webp',
                    'secondary_image' => null,
                    'gallery_images'  => json_encode([
                        'nova-star-stripe-hoodie-cosmic-purple.webp',
                    ]),
                    'sizes'           => 'S,M,L,XL,2XL',
                    'is_featured'     => 0,
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ],
                [
                    'category_id'     => $catMap['heavyweight-essentials'],
                    'name'            => 'Core Two-Way Boxy Zip Hoodie — Jet Black',
                    'slug'            => 'core-two-way-boxy-zip-hoodie-jet-black',
                    'sku'             => 'PF-HVY-006',
                    'description'     => 'Hoodie hitam pekat esensial dengan resleting metal dua arah (two-way zipper), saku kangguru dalam, dan tudung double-layer yang kokoh tanpa tali.',
                    'price'           => 399000,
                    'stock'           => 25,
                    'image'           => 'core-two-way-boxy-hoodie-jet-black-front.webp',
                    'secondary_image' => 'core-two-way-boxy-hoodie-jet-black-back.webp',
                    'gallery_images'  => json_encode([
                        'core-two-way-boxy-hoodie-jet-black-front.webp',
                        'core-two-way-boxy-hoodie-jet-black-back.webp',
                    ]),
                    'sizes'           => 'S,M,L,XL,2XL',
                    'is_featured'     => 0,
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ],
            ];

            $this->db->table('products')->insertBatch($products);
        }

        // 4. Seed 1 Sample Completed Order
        if ($this->db->table('orders')->countAllResults() === 0) {
            $customer = $this->db->table('users')->where('email', 'customer@popfashion.id')->get()->getRowArray();
            $product  = $this->db->table('products')->where('sku', 'PF-ZIP-001')->get()->getRowArray();

            if ($customer && $product) {
                $this->db->table('orders')->insert([
                    'order_code'       => 'PF-20261203-1001',
                    'user_id'          => (int) $customer['id'],
                    'recipient_name'   => $customer['name'],
                    'recipient_phone'  => $customer['phone'],
                    'shipping_address' => $customer['address'],
                    'shipping_method'  => 'Reguler (2-4 hari)',
                    'shipping_cost'    => 15000,
                    'payment_method'   => 'QRIS / E-Wallet',
                    'payment_status'   => 'paid',
                    'order_status'     => 'completed',
                    'subtotal'         => (int) $product['price'],
                    'total_amount'     => (int) $product['price'] + 15000,
                    'notes'            => 'Tolong packing aman ya kak.',
                    'paid_at'          => $now,
                    'created_at'       => $now,
                    'updated_at'       => $now,
                ]);

                $orderId = $this->db->insertID();

                $this->db->table('order_items')->insert([
                    'order_id'     => $orderId,
                    'product_id'   => (int) $product['id'],
                    'product_name' => $product['name'],
                    'size'         => 'L',
                    'unit_price'   => (int) $product['price'],
                    'quantity'     => 1,
                    'line_total'   => (int) $product['price'],
                    'created_at'   => $now,
                ]);
            }
        }
    }
}
