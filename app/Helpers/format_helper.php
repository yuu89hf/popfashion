<?php

if (! function_exists('format_rupiah')) {
    function format_rupiah(int|float|string $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('order_status_badge')) {
    function order_status_badge(string $status): array
    {
        return match ($status) {
            'pending'    => ['label' => 'Menunggu', 'class' => 'pf-badge-amber'],
            'processing' => ['label' => 'Diproses', 'class' => 'pf-badge-teal'],
            'shipped'    => ['label' => 'Dikirim', 'class' => 'pf-badge-info'],
            'completed'  => ['label' => 'Selesai', 'class' => 'pf-badge-success'],
            'cancelled'  => ['label' => 'Dibatalkan', 'class' => 'pf-badge-danger'],
            default      => ['label' => ucfirst($status), 'class' => 'pf-badge-muted'],
        };
    }
}

if (! function_exists('payment_status_badge')) {
    function payment_status_badge(string $status): array
    {
        return match ($status) {
            'paid'   => ['label' => 'Lunas', 'class' => 'pf-badge-success'],
            'unpaid' => ['label' => 'Belum Dibayar', 'class' => 'pf-badge-amber'],
            default  => ['label' => ucfirst($status), 'class' => 'pf-badge-muted'],
        };
    }
}

if (! function_exists('product_image_url')) {
    function product_image_url(?string $filename): string
    {
        if (! $filename) {
            return base_url('uploads/products/clasp-lock-heavyweight-hoodie-heather-grey.webp');
        }

        return base_url('uploads/products/' . rawurlencode($filename));
    }
}
