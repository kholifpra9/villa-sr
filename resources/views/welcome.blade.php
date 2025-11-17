<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sindang Restu — Villa & Glamping</title>
  <!-- Tailwind via CDN (untuk cepat uji-coba). Di proyek Laravel, sebaiknya pakai Vite + @vite('resources/css/app.css') -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: {
              50: '#eef9ff', 100: '#d9f1ff', 200: '#b9e6ff', 300: '#89d6ff', 400: '#52beff', 500: '#1e9fff', 600: '#0f7fe6', 700: '#0d64b8', 800: '#0f5494', 900: '#0f467a'
            },
            accent: '#f59e0b'
          },
          boxShadow: {
            glow: '0 10px 30px rgba(17, 142, 238, 0.25)'
          }
        }
      }
    }
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    html{scroll-behavior:smooth}
    body{font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto}
    .container{max-width:1280px}
  </style>
</head>
<body class="bg-white text-slate-800">
  <!-- Navbar -->
  <header class="sticky top-0 z-50 bg-white/80 backdrop-blur border-b border-slate-100">
    <div class="container mx-auto px-4 py-3 flex items-center justify-between gap-3">
      <a href="#home" class="flex items-center gap-2 font-extrabold text-xl">
        <x-application-logo class="block h-8 w-auto text-[#118EEE] dark:text-[#8FC7FF] fill-current" />
        Sindang Restu
      </a>

      <nav class="hidden md:flex items-center gap-8 text-sm font-medium">
        <a href="#rooms" class="hover:text-primary-700">Katalog</a>
        <a href="#amenities" class="hover:text-primary-700">Fasilitas</a>
        <a href="#gallery" class="hover:text-primary-700">Galeri</a>
        <a href="#location" class="hover:text-primary-700">Lokasi</a>
      </nav>

      <div class="hidden md:flex items-center gap-3">
        {{-- AUTH (Breeze) --}}
        @if (Route::has('login'))
          @auth
            <a
              href="{{ url('/dashboard') }}"
              class="inline-flex items-center px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50"
            >Dashboard</a>
          @else
            <a
              href="{{ route('login') }}"
              class="inline-flex items-center px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-50"
            >Masuk</a>

            @if (Route::has('register'))
              <a
                href="{{ route('register') }}"
                class="inline-flex items-center px-4 py-2 rounded-xl bg-slate-900 text-white hover:bg-slate-800"
              >Daftar</a>
            @endif
          @endauth
        @endif
      </div>

      <button id="menuBtn" class="md:hidden p-2 rounded-lg border border-slate-200" aria-label="Open Menu">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
    </div>

    <!-- Mobile menu -->
    <div id="mobileMenu" class="md:hidden hidden border-t border-slate-100 bg-white">
      <div class="px-4 py-3 flex flex-col gap-3 text-sm">
        <a href="#rooms" class="py-2">Katalog</a>
        <a href="#amenities" class="py-2">Fasilitas</a>
        <a href="#gallery" class="py-2">Galeri</a>
        <a href="#location" class="py-2">Lokasi</a>

        {{-- AUTH (Breeze) - Mobile --}}
        @if (Route::has('login'))
          @auth
            <a
              href="{{ url('/dashboard') }}"
              class="mt-1 inline-flex items-center justify-center px-4 py-2 rounded-xl border border-slate-200"
            >Dashboard</a>
          @else
            <a
              href="{{ route('login') }}"
              class="mt-1 inline-flex items-center justify-center px-4 py-2 rounded-xl border border-slate-200"
            >Masuk</a>

            @if (Route::has('register'))
              <a
                href="{{ route('register') }}"
                class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-900 text-white"
              >Daftar</a>
            @endif
          @endauth
        @endif
      </div>
    </div>
  </header>

  <!-- Hero -->
  <section id="home" class="relative overflow-hidden min-h-[70vh] md:min-h-[80vh] flex items-center">
    <div class="absolute inset-0 -z-10">
      <img src="https://mindtrip.ai/cdn-cgi/image/format=webp,w=1440/https://tcdn.mindtrip.ai/images/329931/14phyk2.png" alt="Sindang Restu hero" class="w-full h-full object-cover" />
      <div class="absolute inset-0 bg-slate-900/50"></div>
    </div>
    <div class="container mx-auto px-4 py-20 md:py-28 text-white">
      <div class="max-w-2xl">
        <span class="inline-block text-xs uppercase tracking-widest bg-white/10 rounded-full px-3 py-1 mb-4">Villa & Glamping • Sindang Restu</span>
        <h1 class="text-4xl md:text-6xl font-extrabold leading-tight">Rasakan Liburan Nyaman di Villa & Glamping</h1>
        <p class="mt-4 md:text-lg text-white/90">Pilihan private villa & tenda glamping untuk keluarga maupun rombongan—udara sejuk, suasana asri, dan akses mudah. Hubungi kami untuk tanggal terbaik.</p>
      </div>
    </div>
  </section>

  <!-- Rooms -->
  <section id="rooms" class="py-16 md:py-24 bg-slate-50">
    <div class="container mx-auto px-4">
      <div class="flex items-end justify-between gap-6 mb-8">
        <div>
          <h2 class="text-2xl md:text-4xl font-extrabold">Villa & Glamping</h2>
          <p class="text-slate-600 mt-2">Akomodasi nyaman untuk keluarga & rombongan.</p>
        </div>
        <a href="#booking" class="hidden md:inline-flex items-center gap-2 text-primary-700 font-semibold">Lihat ketersediaan →</a>
      </div>

      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 auto-rows-fr">
        <article class="bg-white rounded-2xl overflow-hidden shadow border border-slate-100 h-full flex flex-col">
          <img src="https://images.unsplash.com/photo-1505691723518-36a5ac3b2d52?q=80&w=1400&auto=format&fit=crop" alt="Private Villa 2BR" class="w-full aspect-[4/3] object-cover" />
          <div class="p-5 flex-1 flex flex-col">
            <h3 class="font-bold text-lg">Private Villa 2BR</h3>
            <p class="text-sm text-slate-600 mt-1">2 Kamar • Dapur • Teras • Maks 6 tamu</p>
            <ul class="mt-3 text-sm text-slate-700 space-y-1">
              <li>• Parkir privat & ruang tamu</li>
              <li>• Dapur lengkap & BBQ (request)</li>
              <li>• Pemandangan kebun/pedesaan</li>
            </ul>
            <div class="mt-4 flex items-center justify-between mt-auto">
              <span class="font-extrabold text-xl">Mulai Rp850.000</span>
              <button class="bg-slate-900 text-white px-4 py-2 rounded-xl hover:bg-slate-800">Cek Tanggal</button>
            </div>
          </div>
        </article>

        <article class="bg-white rounded-2xl overflow-hidden shadow border border-slate-100 h-full flex flex-col">
          <img src="https://images.unsplash.com/photo-1523217582562-09d0def993a6?q=80&w=1400&auto=format&fit=crop" alt="Private Villa 3BR" class="w-full aspect-[4/3] object-cover" />
          <div class="p-5 flex-1 flex flex-col">
            <h3 class="font-bold text-lg">Private Villa 3BR</h3>
            <p class="text-sm text-slate-600 mt-1">3 Kamar • Dapur • Halaman luas • Maks 10 tamu</p>
            <ul class="mt-3 text-sm text-slate-700 space-y-1">
              <li>• Ruang makan & living room</li>
              <li>• Area api unggun (request)</li>
              <li>• Cocok untuk keluarga besar</li>
            </ul>
            <div class="mt-4 flex items-center justify-between mt-auto">
              <span class="font-extrabold text-xl">Mulai Rp1.300.000</span>
              <button class="bg-slate-900 text-white px-4 py-2 rounded-xl hover:bg-slate-800">Cek Tanggal</button>
            </div>
          </div>
        </article>

        <article class="bg-white rounded-2xl overflow-hidden shadow border border-slate-100 h-full flex flex-col">
          <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=1400&auto=format&fit=crop" alt="Luxury Glamping Tent" class="w-full aspect-[4/3] object-cover" />
          <div class="p-5 flex-1 flex flex-col">
            <h3 class="font-bold text-lg">Luxury Glamping Tent</h3>
            <p class="text-sm text-slate-600 mt-1">Kasur tebal • Listrik • Teras • Maks 4 tamu</p>
            <ul class="mt-3 text-sm text-slate-700 space-y-1">
              <li>• Lampu hangat & stopkontak</li>
              <li>• Akses kamar mandi bersih</li>
              <li>• Lounge area & bean bag</li>
            </ul>
            <div class="mt-4 flex items-center justify-between mt-auto">
              <span class="font-extrabold text-xl">Mulai Rp550.000</span>
              <button class="bg-slate-900 text-white px-4 py-2 rounded-xl hover:bg-slate-800">Cek Tanggal</button>
            </div>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- Amenities -->
  <section id="amenities" class="py-16 md:py-24">
    <div class="container mx-auto px-4">
      <h2 class="text-2xl md:text-4xl font-extrabold text-center">Fasilitas Unggulan</h2>
      <p class="text-slate-600 text-center mt-2">Nikmati area BBQ, api unggun, dan fasilitas glamping/villa yang lengkap.</p>

      <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="p-6 rounded-2xl border border-slate-200 hover:shadow transition">
          <div class="w-12 h-12 rounded-xl bg-primary-100 grid place-items-center">
            <span class="text-primary-700 font-extrabold">BBQ</span>
          </div>
          <h3 class="mt-4 font-bold">BBQ Area & Outdoor Kitchen</h3>
          <p class="text-sm text-slate-600 mt-1">Grill & peralatan (request), cocok untuk gathering.</p>
        </div>
        <div class="p-6 rounded-2xl border border-slate-200 hover:shadow transition">
          <div class="w-12 h-12 rounded-xl bg-primary-100 grid place-items-center">
            <span class="text-primary-700 font-extrabold">🔥</span>
          </div>
          <h3 class="mt-4 font-bold">Api Unggun</h3>
          <p class="text-sm text-slate-600 mt-1">Area campfire untuk malam hangat bersama.</p>
        </div>
        <div class="p-6 rounded-2xl border border-slate-200 hover:shadow transition">
          <div class="w-12 h-12 rounded-xl bg-primary-100 grid place-items-center">
            <span class="text-primary-700 font-extrabold">P</span>
          </div>
          <h3 class="mt-4 font-bold">Parkir Privat</h3>
          <p class="text-sm text-slate-600 mt-1">Aman & luas untuk beberapa kendaraan.</p>
        </div>
        <div class="p-6 rounded-2xl border border-slate-200 hover:shadow transition">
          <div class="w-12 h-12 rounded-xl bg-primary-100 grid place-items-center">
            <span class="text-primary-700 font-extrabold">🎪</span>
          </div>
          <h3 class="mt-4 font-bold">Glamping Facilities</h3>
          <p class="text-sm text-slate-600 mt-1">Tenda nyaman, listrik, kasur tebal, & lounge area.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Gallery -->
  <section id="gallery" class="py-16 md:py-24 bg-slate-50">
    <div class="container mx-auto px-4">
      <div class="flex items-end justify-between gap-6 mb-8">
        <div>
          <h2 class="text-2xl md:text-4xl font-extrabold">Galeri</h2>
          <p class="text-slate-600 mt-2">Sekilas suasana Sindang Restu.</p>
        </div>
      </div>
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <img class="rounded-xl object-cover w-full aspect-[4/3]" src="https://images.getaroom-cdn.com/image/upload/s--gbFKoVld--/c_limit,e_improve,fl_lossy.immutable_cache,h_460,q_auto:good,w_460/v1725341891/78bd2709e8fb1875f4736d4fea2f17bf90b44826?_a=BACAEuDL&atc=e7cd1cfa" alt="Halaman & taman" />
            <img class="rounded-xl object-cover w-full aspect-[4/3]" src="https://content.skyscnr.com/available/2116947739/2116947739_WxH.jpg" alt="Pemandangan alam" />
            <img class="rounded-xl object-cover w-full aspect-[4/3]" src="https://cf.bstatic.com/xdata/images/hotel/max1024x768/492670711.jpg?k=def95670a7efc8c20234252c77b6ec22b64a491b43c31f30ae5555e6645ef4c6&o=" alt="Area glamping" />
            <img class="rounded-xl object-cover w-full aspect-[4/3]" src="https://cf.bstatic.com/xdata/images/hotel/max1024x768/492693997.jpg?k=9554780a1cc53d7fe51993097764933729763e873a6caec713b4e4d191b61b1e&o=" alt="Interior villa" />
            <img class="rounded-xl object-cover w-full aspect-[4/3]" src="https://lbcdn.airpaz.com/hotelimages/293236/alfa-resort-hotel-and-conference-e806d31775b3948c6020f634b8f02511.jpg" alt="Api unggun" />
            <img class="rounded-xl object-cover w-full aspect-[4/3]" src="https://s-light.tiket.photos/t/01E25EBZS3W0FY9GTG6C42E1SE/t_htl-dskt/tix-hotel/images-web/2024/09/07/0b8d9490-d93e-464e-a238-a21cf3834008-1725676512528-c43df402a825b8c7cbc45febb0a0f9af.jpg" alt="Gazebo & outdoor" />
      </div>
    </div>
  </section>

  <!-- Location -->
  <section id="location" class="py-16 md:py-24 bg-slate-50">
    <div class="container mx-auto px-4">
      <div class="grid lg:grid-cols-2 gap-8 items-center">
        <div>
          <h2 class="text-2xl md:text-4xl font-extrabold">Lokasi</h2>
          <p class="mt-2 text-slate-600">Management Office Sindang Restu Villa — klik peta untuk rute terbaik.</p>
          <ul class="mt-4 text-slate-700 space-y-2">
            <li>• Parkir valet & self-parking</li>
            <li>• Antar-jemput bandara (berbayar)</li>
            <li>• Transport lokal on-demand</li>
          </ul>
        </div>
        <div class="rounded-2xl overflow-hidden border border-slate-200">
          <iframe title="Map" src="https://maps.google.com/maps?q=-6.7042436,107.0493604&hl=id&z=19&output=embed" class="w-full h-[400px]"></iframe>
          <div class="p-4 bg-white flex flex-wrap gap-3 items-center justify-between">
            <span class="text-sm text-slate-600">Management Office Sindang Restu Villa</span>
            <a target="_blank" rel="noopener" href="https://www.google.com/maps/place/Management+Office+Sindang+Restu+Villa/@-6.7042436,107.0493604,88m/data=!3m1!1e3!4m9!3m8!1s0x2e69b363aaace619:0xed2306099a83d77e!5m2!4m1!1i2!8m2!3d-6.704231!4d107.0493503!16s%2Fg%2F11hkcnp2s_?entry=ttu" class="inline-flex items-center px-4 py-2 rounded-xl bg-slate-900 text-white hover:bg-slate-800">Buka di Google Maps</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="py-16">
    <div class="container mx-auto px-4">
      <div class="bg-gradient-to-r from-primary-600 to-primary-700 text-white rounded-2xl p-8 md:p-12 flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
          <h3 class="text-2xl md:text-3xl font-extrabold">Siap untuk menginap?</h3>
          <p class="text-white/90 mt-1">Pesan langsung untuk mendapatkan harga terbaik dan benefit eksklusif.</p>
        </div>
        <a href="#booking" class="inline-flex items-center bg-white text-primary-700 font-semibold px-6 py-3 rounded-xl">Pesan Sekarang</a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="border-t border-slate-200 py-10">
    <div class="container mx-auto px-4 grid md:grid-cols-3 gap-8 text-sm">
      <div>
        <div class="flex items-center gap-2 font-extrabold text-lg"><span class="inline-block w-7 h-7 rounded-xl bg-primary-600"></span> Sindang Restu</div>
        <p class="mt-3 text-slate-600">Villa & glamping bernuansa alam untuk liburan tenang bersama keluarga dan teman.</p>
      </div>
      <div>
        <p class="font-semibold">Navigasi</p>
        <ul class="mt-3 space-y-2 text-slate-600">
          <li><a href="#rooms" class="hover:text-primary-700">Katalog</a></li>
          <li><a href="#amenities" class="hover:text-primary-700">Fasilitas</a></li>
          <li><a href="#gallery" class="hover:text-primary-700">Galeri</a></li>
        </ul>
      </div>
      <div>
        <p class="font-semibold">Kontak</p>
        <ul class="mt-3 space-y-2 text-slate-600">
          <li>+62 812-3456-7890</li>
          <li>halo@sindangrestu.id</li>
          <li>IG: @sindangrestu</li>
        </ul>
      </div>
    </div>
    <div class="mt-8 text-center text-xs text-slate-500">© <span id="year"></span> Sindang Restu. All rights reserved.</div>
  </footer>

  <script>
    // Mobile menu toggle
    const btn = document.getElementById('menuBtn');
    const menu = document.getElementById('mobileMenu');
    btn?.addEventListener('click', () => menu.classList.toggle('hidden'));
    // Year
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>
</html>
