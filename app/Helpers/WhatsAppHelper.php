<?php

if(! function_exists('wa_chat_template')) {
    function wa_chat_template(?string $packageName = null): string
    {
        $package = $packageName
        ? "*{$packageName}*"
        : "*Isi nama paket Anda!*";

        $message =
            "Halo, saya tertarik dengan paket *{$package}*\n" .
            "\nMohon isi data diri di bawah ini dengan benar dan teliti untuk pemesanan: \n" .
            "Nama Lengkap: \n" .
            "Tanggal Lahir: \n" .
            "Alamat Lengkap: \n" .
            "Jam Visit: \n" .
            "Keluhan: \n" .
            "\nTerima kasih, saya menunggu konfirmasi dari Anda.";
        $whatsappUrl = 'https://wa.me/' . config('services.whatsapp.number') . '?text=' . urlencode($message);
        
        return $whatsappUrl;
    }
}