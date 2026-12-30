@php
    $email = 'ermayaphysio@ermayaphysio.id';

    $subject = 'Pengajuan Kerjasama Event';

    $body =
        "Halo, kami ingin mengajukan KOLABORASI!\n" .
        "\nMohon isi data di bawah ini dengan benar dan teliti untuk pengajuan kolaborasi: \n" .
        "\n=== DATA INSTANSI ===\n" .
        "Nama Instansi: \n" .
        "Alamat Lengkap Instansi: \n" .
        "\n=== DATA ACARA ===\n" .
        "Nama Acara: \n" .
        "Alamat Lengkap Acara: \n" .
        "\n=== PERIODE ACARA ===\n" .
        "Tanggal Mulai (Contoh: DD/MM/YYYY): \n" .
        "Tanggal Selesai (Contoh: DD/MM/YYYY): \n" .
        "\n=== WAKTU OPERASIONAL ACARA ===\n" .
        "Waktu Mulai (Contoh: HH:MM): \n" .
        "Waktu Selesai (Contoh: HH:MM): \n" .
        "\nTerima kasih, kami menunggu konfirmasi dari Anda.";

    $gmailUrl =
        'https://mail.google.com/mail/?view=cm&fs=1' .
        '&to=' .
        urlencode($email) .
        '&su=' .
        urlencode($subject) .
        '&body=' .
        urlencode($body);
@endphp

<footer
    class="bg-(--color-b1) pt-20 pb-10 px-[max(1.5rem,calc((100%-72rem)/2))] overflow-x-hidden text-white text-[14px] flex flex-col">
    <div class="w-full flex flex-col items-start justify-start gap-5 lg:flex-row lg:justify-between">
        <div class="flex flex-col justify-start gap-5 items-start w-full lg:w-[50%]">
            <div class="flex flex-col items-start justify-start gap-3">
                {{-- Logo --}}
                <a href="{{ route('beranda') }}" class="flex flex-row items-center justify-start gap-2">

                    <div
                        class="flex items-center justify-center
                bg-(--color-b1) text-white
                py-2 rounded-md">

                        <img src="{{ asset('images/logo/logo-ermaya-light.png') }}" alt="Logo Ermaya Physio"
                            class="w-12 h-12 shrink-0 object-contain" />

                    </div>

                    <h1 class="font-bold text-[20px] text-white font-fraunces">
                        Ermaya Physio
                    </h1>
                </a>

                {{-- Text --}}
                <span class="text-white text-[14px]">
                    Menghadirkan fisioterapis dan tenaga kesehatan berpengalaman langsung ke rumah Anda, tanpa antre
                    dan tanpa ribet.
                </span>

                {{-- Social Media --}}
                <div class="flex flex-row items-center justify-center gap-4.5">
                    <a href="https://www.instagram.com/fisioawan?bqrl=MWY5NXk4cHZ2ZzhsYg==" target="_blank"
                        class=" border border-white rounded-full p-2 hover:bg-white hover:text-(--color-b1) transition-all duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1.25em" height="1.25em" viewBox="0 0 1024 1024">
                            <path d="M0 0h1024v1024H0z" fill="none" />
                            <path fill="currentColor"
                                d="M512 306.9c-113.5 0-205.1 91.6-205.1 205.1S398.5 717.1 512 717.1S717.1 625.5 717.1 512S625.5 306.9 512 306.9m0 338.4c-73.4 0-133.3-59.9-133.3-133.3S438.6 378.7 512 378.7S645.3 438.6 645.3 512S585.4 645.3 512 645.3m213.5-394.6c-26.5 0-47.9 21.4-47.9 47.9s21.4 47.9 47.9 47.9s47.9-21.3 47.9-47.9a47.84 47.84 0 0 0-47.9-47.9M911.8 512c0-55.2.5-109.9-2.6-165c-3.1-64-17.7-120.8-64.5-167.6c-46.9-46.9-103.6-61.4-167.6-64.5c-55.2-3.1-109.9-2.6-165-2.6c-55.2 0-109.9-.5-165 2.6c-64 3.1-120.8 17.7-167.6 64.5C132.6 226.3 118.1 283 115 347c-3.1 55.2-2.6 109.9-2.6 165s-.5 109.9 2.6 165c3.1 64 17.7 120.8 64.5 167.6c46.9 46.9 103.6 61.4 167.6 64.5c55.2 3.1 109.9 2.6 165 2.6c55.2 0 109.9.5 165-2.6c64-3.1 120.8-17.7 167.6-64.5c46.9-46.9 61.4-103.6 64.5-167.6c3.2-55.1 2.6-109.8 2.6-165m-88 235.8c-7.3 18.2-16.1 31.8-30.2 45.8c-14.1 14.1-27.6 22.9-45.8 30.2C695.2 844.7 570.3 840 512 840s-183.3 4.7-235.9-16.1c-18.2-7.3-31.8-16.1-45.8-30.2c-14.1-14.1-22.9-27.6-30.2-45.8C179.3 695.2 184 570.3 184 512s-4.7-183.3 16.1-235.9c7.3-18.2 16.1-31.8 30.2-45.8s27.6-22.9 45.8-30.2C328.7 179.3 453.7 184 512 184s183.3-4.7 235.9 16.1c18.2 7.3 31.8 16.1 45.8 30.2c14.1 14.1 22.9 27.6 30.2 45.8C844.7 328.7 840 453.7 840 512s4.7 183.2-16.2 235.8" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="flex flex-col items-start justify-start gap-5 ">
            <h1 class="font-bold text-white">
                Halaman
            </h1>
            <div class="flex flex-col items-start justify-start gap-2 lg:gap-5">
                <a href="{{ route('beranda') }}" class="text-white hover:text-(--color-b5) transition-all duration-300">
                    Beranda
                </a>
                <a href="{{ route('layanan') }}" class="text-white hover:text-(--color-b5) transition-all duration-300">
                    Layanan Kami
                </a>
                <a href="{{ route('event') }}" class="text-white hover:text-(--color-b5) transition-all duration-300">
                    Event & Kolaborasi
                </a>
                <a href="{{ route('testimoni') }}"
                    class="text-white hover:text-(--color-b5) transition-all duration-300">
                    Testimoni
                </a>
            </div>
        </div>

        <div class="flex flex-col items-start justify-start gap-5 ">
            <h1 class="font-bold text-white">
                Kontak
            </h1>
            <div class="flex flex-col items-start justify-start gap-2 lg:gap-5">
                <span class="text-white">
                    {{ '0' . substr(config('services.whatsapp.number'), 2) }}
                </span>
                {{-- <span class="text-white">
                    ermayaphysio@ermayaphysio.id
                </span> --}}
                <div class="flex flex-row">
                    <span>Email:</span>
                    <a href="{{ $gmailUrl }}" target="_blank" rel="noopener noreferrer"
                        class="text-white hover:text-(--color-b5) transition-all duration-300 ml-1">
                        ermayaphysio@ermayaphysio.id
                    </a>
                </div>
                <span class="text-white">
                    Jl. Cicukang Barat, Katapang, Kabupaten Bandung
                </span>
            </div>
        </div>
    </div>

    <div class="w-full flex flex-col items-start justify-start gap-5 border-t border-b2 mt-6 pt-5">
        <span class="text-white">
            &copy; 2026 Ermaya Physio. Seluruh hak cipta dilindungi.
        </span>
    </div>
</footer>
