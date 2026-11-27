<?php

function rupiah($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function table_count($conn, $table)
{
    if (!$conn) {
        return 0;
    }

    $allowed = ['produk', 'pesanan', 'pelanggan', 'keuangan'];
    if (!in_array($table, $allowed, true)) {
        return 0;
    }

    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM {$table}");
    if (!$result) {
        return 0;
    }

    return (int) mysqli_fetch_assoc($result)['total'];
}

function money_sum($conn, $query)
{
    if (!$conn) {
        return 0;
    }

    $result = mysqli_query($conn, $query);
    if (!$result) {
        return 0;
    }

    return (float) mysqli_fetch_assoc($result)['total'];
}
