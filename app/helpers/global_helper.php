<?php

use App\Models\Metadata;

if (!function_exists('get_metadata')) {
    function get_metadata($meta_key)
    {
        $data = Metadata::where('meta_key', $meta_key)->first();
        return $data ? $data->meta_value : null;
    }
}

if (!function_exists('set_about_nama')) {
    function set_about_nama($nama)
    {
        $arr = explode(' ', trim($nama));

        if (count($arr) === 1) {
            return "<span class='text-primary'>{$nama}</span>";
        }

        $kataAkhir = array_pop($arr);
        $namaAwal  = implode(' ', $arr);

        return $namaAwal . " <span class='text-primary'>{$kataAkhir}</span>";
    }
}

if (!function_exists('set_list_award')) {
    function set_list_award($isi)
    {
        $isi = str_replace("<ul>", '<ul class="fa-ul mb-0">', $isi);
        $isi = str_replace("<li>", "<li><span class='fa-li'><i class='fas fa-trophy text-warning'></i></span>", $isi);
        return $isi;
    }
}

if (!function_exists('set_list_workflow')) {
    function set_list_workflow($isi)
    {
        $isi = str_replace("<ul>", '<ul class="fa-ul mb-0">', $isi);
        $isi = str_replace("<li>", "<li><span class='fa-li'><i class='fas fa-check'></i></span>", $isi);
        return $isi;
    }
}
