<?php

function hitung_biaya_admin($total_harga)
{
    return ($total_harga > 20000000) ? (0.75 / 100 * $total_harga) : (0.5 / 100 * $total_harga);
}

function hitung_diskon_kupon($total_harga, $kupon_code)
{
    $code = strtoupper(trim($kupon_code));
    $coupons = ['HEMAT' => 0.15, 'SUPER' => 0.20];
    return isset($coupons[$code]) ? ($coupons[$code] * $total_harga) : 0;
}

function hitung_cashback($total_harga)
{
    return ($total_harga > 10000000) ? (0.02 * $total_harga) : 0;
}
