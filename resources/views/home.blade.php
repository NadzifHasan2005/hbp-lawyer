@vite(['resources/css/app.css', 'resources/js/app.js'])
<x-layout>
    <x-slot:title>Beranda</x-slot:title>
        <div id="header-grup">
            <div class="header-grup">
                <div class="header-logo-nama">                
                    <h1 class="logo-h1">
                        <span class="logo-h1-1">HBP</span><span class="logo-h1-2">.</span>
                    </h1>
                    <p>Hasan Bisri and Partners</p>
                </div>
                <div class="header-deskripsi-logo">
                    <h1 class="yellow-word">Partner anda dalam mendapatkan  keadilan</h1>
                    <p>Dengan pengalaman dan dedikasi kami, kami siap membantu Anda dalam setiap langkah proses hukum.</p>
                    <a href="https://wa.link/27qw5h" target="_blank"><button>Hubungi Kami</button></a>
                </div>
            </div>
            
        </div>
        <div id="about_us">
            <div class="about_us-header">
                <h2>Tentang Kami</h2>
            </div>
            <div class="about_us-paragraph">
                <p><b>Hasan Bisri and Partners</b> didirikan oleh Hasan Bisri, S.H., M.Kn. sejak tahun 2002, setelah mendapatkan izin praktek pengacara dari Pengadilan Tinggi Bandung. Dulu berkantor di Kota Cirebon. Dalam perjalananya sebagai profesional lawyer, HBP dipercaya untuk menjadi lawyer di beberapa perusahaan, yang bergerak di bidak industri manufaktur, perdagangan, kontraktor, lembaga keuangan, dan pertambangan.</p>
            </div>
        </div>
        <div id="services">
            <div class="services">
                <div class="services-left">
                    <div class="services-label">Layanan Kami</div>
                    <h2 class="services-title">Apa yang Kami<br>Tawarkan</h2>
                    <div class="services-divider"></div>
                    <p class="services-desc">Kami melayani berbagai kebutuhan hukum Anda dengan profesional, untuk melindungi hak dan mendapatkan keadilan yang Anda layak dapatkan.</p>
                    <a href="{{ route('services') }}" class="services-button-b">Baca Selengkapnya →</a>
                </div>
                <div class="services-right">
                    @forelse($services->take(2) as $service)
                        <div class="service-card">
                            @if($service->image)
                                <div class="service-card-image">
                                    <img src="{{ Storage::url($service->image) }}" alt="{{ $service->title }}">
                                </div>
                            @else
                                <div class="service-card-image service-card-image--empty">
                                    <span>&#9878;</span>
                                </div>
                            @endif
                            <div class="service-card-body">
                                <h3>{{ $service->title }}</h3>
                            </div>
                        </div>
                    @empty
                        <div class="services-empty">
                            <p>Belum ada layanan yang ditambahkan.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>


        <div id="team">
            <div class="team">
                <h2 class="team-header">Team</h2>
                <p class="team-p">Guna memenuhi jasa bantuan hukum kepada klien-klien, HBP didukung oleh lawyer dan konsultan yang mempunyai kualita, kapabilitas, dan kompetensi dibidangnya masing-masing, juga memiliki integritas yang tinggi dalam menjalankan tugas dan tanggung jawabnya.</p>
                <a href="{{ route('team') }}" class="services-button-t">Baca Selengkapnya</a>
            </div>
        </div>

        <div id="client">
            <div class="client">
                <h2 class="client-header">Klien Kami</h2>
                <div class="client-list">
                    @forelse($clients as $client)
                        <div class="client-card">
                            @if($client->image)
                                <img src="{{ Storage::url($client->image) }}" alt="{{ $client->title }}">
                            @endif
                            <p>{{ $client->title }}</p>
                        </div>
                    @empty
                        <p style="color: rgba(255,255,255,0.4);">Belum ada klien.</p>
                    @endforelse
                </div>
                <a href="{{ route('client') }}" class="services-button-t">Lihat Semua →</a>
            </div>
        </div>





        <style>
            #header-grup{
                background: #1e2e4f; 
                display: flex;
                justify-content: center;
                align-items: center;
                /* padding: 2cm 2cm;   */
                padding: 2cm 5%;
                margin: 0 auto; 
            }
            .header-grup{
                display: flex;
                justify-content: center;
                align-items: center; 
                justify-content: center;
                background: #162238bb;
                padding: 0.2cm 2cm;
                border-radius: 16px;
                gap: 3em;
                
            }
            
            .header-logo-nama {
                padding: 0;
            }
            .logo-h1{
                font-family: var(--opensans-font);
                font-size: 3em;
            }
            .logo-h1-1{
                color: var(--text-color);
            }
            .logo-h1-2{
                color: var(--gold-color-2);
            }
            .header-logo-nama p{
                color: var(--text-color);
                font-family: var(--inria-font);
            }
            .header-deskripsi-logo{
                display:flex;
                flex-direction: column;
                color: var(--text-color);
                font-family: var(--inria-font);
                margin: 8.9em 1em;
                margin-left: 1cm;
                padding-left: 2cm;
                width: 10cm;
                gap:1cm;

                border-left: white 3px solid;
            }
            .header-deskripsi-logo p{
                font-family: var(--inria-font);
                line-height: 1.5;
                margin-top: 1em; 
            } 
            .header-deskripsi-logo button{
                font-family: var(--inria-font);
                background: var(--gold-color-2);
                color: black;
                padding: 0.5em 1.5em;
                border: none;
                border-radius: 3px;
                transition: 0.3s;
                top: 12%;
            }
            .header-deskripsi-logo button:hover{
                content: "";
                font-family: var(--inria-font);
                background: rgb(0, 0,0, 0.1);
                color: white;
                padding: 0.5em 1.5em;
                border: none;
                border-radius: 3px;
            }
            #about_us{
                justify-content: center;
                justify-items: center;
                display: flex;
                flex-direction: column;
                text-align: center;
                padding: 2cm 3cm;
                gap: 1cm;
            }
            .about_us-header h2{
                color: var(--gold-color-2);
                font-size: 2em;
                font-family: var(--inria-font);
            }
            .about_us-paragraph p{
                font-size: 1em;
            }
            #services {
                /* Hapus top: 12cm jika ingin menggunakan margin auto untuk posisi tengah */
                margin: 0 auto; 
                
                display: flex;
                flex-direction: row;
                justify-content: center; /* Menengahkan isi secara horizontal */
                align-items: center;     /* Menengahkan isi secara vertikal */
                
                padding: 4em 4em;
                gap: 3em;
                
                /* Opsional: Tentukan lebar maksimal agar terlihat rapi di layar lebar */
                max-width: 1200px; 
                width: 100%;
            }
            .services{
                display: flex;
                justify-content: center;
                align-items: center; 
                justify-content: center;
                padding: 0.2cm 2cm;
                border-radius: 16px;
                gap: 10em;
                
            }
            .services-left {
                flex: 0 0 280px;
                display: flex;
                flex-direction: column;
                gap: 1em;
                padding-top: 0.5em;
            }
            .services-label {
                font-family: var(--inria-font);
                font-size: 0.85em;
                color: var(--gold-color-2);
                letter-spacing: 0.15em;
                text-transform: uppercase;
                font-weight: bold;
            }
            .services-title {
                font-family: var(--opensans-font);
                font-size: 2em;
                color: #2b2c60ff;
                line-height: 1.3;
                margin: 0;
            }
            .services-divider {
                width: 48px;
                height: 3px;
                background: var(--gold-color-2);
                border-radius: 2px;
                
            }
            .services-desc {
                font-family: var(--inria-font);
                font-size: 0.95em;
                line-height: 1.7;
                margin: 0;
            }
            .services-right {
                display: flex;
                flex-direction: row;
                gap: 1.5em;
                align-items: flex-start;
            }
            .services-empty {
                color: rgba(100, 100, 100, 0.6);
                font-family: var(--inria-font);
                font-size: 0.9em;
                padding: 2em 0;
            }
            .service-card {
                background: #1e2e4f;
                border-radius: 12px;
                width: 200px;
                display: flex;
                flex-direction: column;
                overflow: hidden;
                border: 1px solid rgba(255, 255, 255, 0.06);
                transition: transform 0.2s, box-shadow 0.2s;
            }
            .service-card:hover {
                transform: translateY(-4px);
                box-shadow: 0 8px 24px rgba(2, 0, 106, 0.35);
            }
            .service-card-image {
                width: 100%;
                height: 200px;
                overflow: hidden;
                background: #162238;
            }
            .service-card-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }
            .service-card-image--empty {
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 3.5em;
                color: rgba(255, 255, 255, 0.15);
            }
            .service-card-body {
                padding: 1em  1.2em;
                display: flex;
                flex-direction: column;
                gap: 0.5em;
            }
            .service-card-body h3 {
                font-family: var(--opensans-font);
                text-align: center;
                font-size: 0.95em;
                font-weight: 600;
                color: var(--gold-color-2);
                margin: 0;
            }
            .service-card-body p {
                font-family: var(--inria-font);
                font-size: 0.82em;
                color: rgba(238, 238, 238, 0.7);
                line-height: 1.6;
                margin: 0;
            }
            .services-button-b {
                display: inline-flex;
                align-items: center;
                align-self: center;
                white-space: nowrap;
                font-family: var(--inria-font);
                font-size: 0.9em;
                font-weight: 600;
                color: var(--gold-color-2);
                border: 2px solid var(--gold-color-2);
                background: transparent;
                margin-left: -2.5cm;
                padding: 0.6em 1.4em;
                border-radius: 6px;
                text-decoration: none;
                transition: background 0.2s, color 0.2s;
                cursor: pointer;
            }
            .services-button-b:hover {
                background: var(--gold-color-2);
                color: #1e2e4f;
            }



            #team {
                /* Hapus top: 12cm jika ingin menggunakan margin auto untuk posisi tengah */
                margin: 0 auto; 
                margin-top: 1cm;
                
                display: flex;
                flex-direction: row;
                justify-content: center; /* Menengahkan isi secara horizontal */
                align-items: center;     /* Menengahkan isi secara vertikal */
                
                padding: 4em 4em;
                gap: 1em;
                
                /* Opsional: Tentukan lebar maksimal agar terlihat rapi di layar lebar */
                max-width: 1200px; 
                width: 100%;

                background: #fffbdf5d;
                border-radius: 12px;
            }
            .team{
                display:flex;
                flex-direction:column;
                gap:1cm;
            }
            .team-header{
                font-family: var(--inria-font);
                color: var(--gold-color-2);
                letter-spacing: 0.15em;
                font-size: 2em;
                text-transform: uppercase;
                font-weight: bold;
                text-align:center;
                gap: 1cm
            }
            .team-p{
                text-align:center;
            }
            .services-button-t {
                display: block;
                width: fit-content;
                margin: 0 auto;
                white-space: nowrap;
                font-family: var(--inria-font);
                font-size: 0.9em;
                font-weight: 600;
                color: var(--gold-color-2);
                border: 2px solid var(--gold-color-2);
                background: transparent;
                padding: 0.6em 1.4em;
                border-radius: 6px;
                text-decoration: none;
                transition: background 0.2s, color 0.2s;
                cursor: pointer;
            }
            .services-button-t:hover {
                background: var(--gold-color-2);
                color: #1e2e4f;
            }
            
            


            #client {
                /* Hapus top: 12cm jika ingin menggunakan margin auto untuk posisi tengah */
                margin: 0 auto; 
                margin-top: 1cm;
                
                display: flex;
                flex-direction: row;
                justify-content: center; /* Menengahkan isi secara horizontal */
                align-items: center;     /* Menengahkan isi secara vertikal */
                
                padding: 4em 4em;
                gap: 1em;

                background: #1e2e4f;
            }
            .client{
                display:flex;
                flex-direction:column;
                gap:1cm;
            }
            .client-header{
                font-family: var(--inria-font);
                color: var(--gold-color-2);
                letter-spacing: 0.15em;
                font-size: 2em;
                text-transform: uppercase;
                font-weight: bold;
                text-align:center;
                gap: 1cm;

                border-bottom: 1px solid var(--gold-color-2);
                width= fit-content;
            }
            .client-p{
                text-align:center;
                color: black;
            }  
            .client-list {
                display: flex;
                flex-direction: row;
                flex-wrap: wrap;
                gap: 1.5em;
                justify-content: center;
            }
            .client-card {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0.5em;
                background: rgba(255, 255, 255, 1);
                border-radius: 10px;
                padding: 1em;
                width: 150px;
            }
            .client-card img {
                width: 100%;
                height: 90px;
                object-fit: contain;
                border-radius: 6px;
            }
            .client-card p {
                font-family: var(--inria-font);
                font-size: 0.82em;
                color: black;
                text-align: center;
                margin: 0;
            }
       
        </style>
</x-layout>