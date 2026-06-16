<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pawon Jayengrasa — Luxury Nusantara Culinary</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap');
        
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif-luxury { font-family: 'Playfair Display', serif; }
        
        /* Custom Scrollbar for Luxury Aesthetic */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f5f5f4; }
        ::-webkit-scrollbar-thumb { background: #d6d3d1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #78716c; }

        /* Star Rating Micro-Animation */
        .star-rating { display: flex; flex-direction: row-reverse; justify-content: flex-end; gap: 0.25rem; }
        .star-rating input { display: none; }
        .star-rating label { font-size: 2.2rem; color: #e7e5e4; cursor: pointer; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .star-rating label:hover, .star-rating label:hover ~ label, .star-rating input:checked ~ label {
            color: #fbbf24; text-shadow: 0 0 15px rgba(251, 191, 36, 0.4); transform: scale(1.1);
        }
    </style>
</head>
<body class="bg-stone-50/60 text-stone-800 antialiased min-h-screen flex flex-col justify-between">

    <div class="bg-stone-900 text-amber-200 text-center py-2 px-4 text-xs font-medium tracking-widest uppercase z-50 relative">
        ✨ Saben Suapan, Ana Crita — Nikmati Kemudahan Pesan Antar & Dine-In Sekarang
    </div>

    <header class="relative min-h-[460px] flex items-center justify-center text-center px-4 overflow-hidden shadow-2xl">
        <div class="absolute inset-0 bg-neutral-950/70 z-10"></div>
        <div class="absolute inset-0 bg-cover bg-center scale-105 transition-transform duration-[10s] auto-blur" style="background-image: url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=1400&auto=format&fit=crop&q=80');"></div>
        
        <div class="max-w-4xl mx-auto relative z-20 space-y-6 px-2">
            <span class="inline-block border border-amber-400/40 text-amber-300 text-xs tracking-[0.3em] uppercase font-semibold px-5 py-2 rounded-full bg-white/5 backdrop-blur-md animate-pulse">
                Premium Javanese Dining
            </span>
            <h1 class="text-5xl md:text-7xl font-bold tracking-tight text-white font-serif-luxury drop-shadow-xl">
                Pawon Jayengrasa
            </h1>
            <p class="text-stone-300 text-lg md:text-xl font-light max-w-xl mx-auto italic font-serif-luxury tracking-wide">
                "Warisan Rasa, Kehangatan Nusantara."
            </p>
            <div class="pt-4">
                <a href="https://maps.google.com/?q=Jl.+Tirto+Mulyo+3,+Sri+Mulyo,+Kec.+Belitang+Mulya,+Kabupaten+Ogan+Komering+Ulu+Timur,+Sumatera+Selatan+32383" target="_blank" class="inline-flex items-center gap-3 bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/20 text-xs md:text-sm px-6 py-3 rounded-full transition-all duration-300 transform hover:-translate-y-0.5 text-stone-100 shadow-xl group">
                    <span class="text-base group-hover:animate-bounce">📍</span>
                    <span class="font-medium tracking-wide">Desa Srimulyo, Belitang Mulya, OKU Timur</span>
                    <span class="text-amber-300 text-[10px] uppercase font-bold bg-amber-950/80 px-2.5 py-1 rounded-full border border-amber-500/30">Peta ↗</span>
                </a>
            </div>
        </div>
    </header>

    <nav class="sticky top-0 z-40 bg-white/80 backdrop-blur-xl border-b border-stone-200/60 shadow-sm transition-all">
        <div class="max-w-5xl mx-auto flex items-center justify-between p-3 px-4">
            <div class="hidden md:block font-serif-luxury text-xl font-bold text-stone-900 tracking-wide">
                Pawon<span class="text-amber-700">.JR</span>
            </div>

            <div class="flex bg-stone-100 p-1 rounded-2xl w-full md:w-auto shadow-inner border border-stone-200/30">
                <button id="btn-tab-menu" onclick="gantiTab('menu')" class="flex-1 md:flex-none inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl font-semibold text-xs md:text-sm cursor-pointer transition-all duration-300 bg-white text-stone-950 shadow-sm">
                    🍽️ Menu
                </button>
                <button id="btn-tab-about" onclick="gantiTab('about')" class="flex-1 md:flex-none inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl font-semibold text-xs md:text-sm cursor-pointer transition-all duration-300 text-stone-500 hover:text-stone-900">
                    📜 Cerita Kami
                </button>
                <button id="btn-tab-order" onclick="gantiTab('order')" class="flex-1 md:flex-none inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl font-semibold text-xs md:text-sm cursor-pointer transition-all duration-300 text-stone-500 hover:text-stone-900">
                    💼 Billing Kasir
                </button>
            </div>

            <button onclick="toggleKeranjangSidebar()" class="relative bg-stone-950 hover:bg-amber-900 text-white p-3 rounded-xl transition-all duration-300 shadow-md flex items-center justify-center cursor-pointer transform hover:scale-105">
                <span>🛒</span>
                <span id="badge_floating" class="absolute -top-1.5 -right-1.5 bg-amber-600 text-white text-[10px] font-extrabold w-5 h-5 flex items-center justify-center rounded-full border-2 border-white scale-0 transition-transform duration-300">0</span>
            </button>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 md:px-6 py-12 flex-1 w-full">
        
        <div id="tab-konten-menu" class="space-y-12 animate-fade-in">
            
            <div class="bg-white p-6 rounded-3xl border border-stone-200/60 shadow-sm flex flex-col md:flex-row gap-4 items-center justify-between">
                <div class="relative w-full md:w-96">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-stone-400 text-sm">🔍</span>
                    <input type="text" id="menuSearch" onkeyup="filterCariMenu()" placeholder="Cari hidangan tradisional kesukaanmu..." class="w-full pl-11 pr-4 py-3 bg-stone-50 border border-stone-200 rounded-2xl text-sm outline-none focus:bg-white focus:ring-2 focus:ring-amber-700/20 focus:border-amber-700 transition-all">
                </div>
                <div class="flex gap-2 overflow-x-auto w-full md:w-auto pb-1 md:pb-0 scrollbar-none">
                    <button onclick="filterKategori('Semua')" class="btn-kat active bg-stone-950 text-white text-xs px-4 py-2.5 rounded-xl font-medium transition-all whitespace-nowrap cursor-pointer">✨ Semua Menu</button>
                    <button onclick="filterKategori('Makanan')" class="btn-kat bg-stone-50 hover:bg-stone-100 text-stone-600 text-xs px-4 py-2.5 rounded-xl font-medium transition-all whitespace-nowrap cursor-pointer">🍲 Makanan</button>
                    <button onclick="filterKategori('Minuman')" class="btn-kat bg-stone-50 hover:bg-stone-100 text-stone-600 text-xs px-4 py-2.5 rounded-xl font-medium transition-all whitespace-nowrap cursor-pointer">🥤 Minuman</button>
                    <button onclick="filterKategori('Camilan')" class="btn-kat bg-stone-50 hover:bg-stone-100 text-stone-600 text-xs px-4 py-2.5 rounded-xl font-medium transition-all whitespace-nowrap cursor-pointer">🍡 Kudapan</button>
                    <button onclick="filterKategori('Paket')" class="btn-kat bg-stone-50 hover:bg-stone-100 text-stone-600 text-xs px-4 py-2.5 rounded-xl font-medium transition-all whitespace-nowrap cursor-pointer">🍱 Paket Hemat</button>
                </div>
            </div>
            
            <div id="grid-menu-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                // TAUTAN FOTO TETAP ASLI DAN TIDAK BERUBAH SAMA SEKALI
                $foto_akurat = [
                    'Nasi Gudeg Komplit' => 'https://i.pinimg.com/1200x/04/c5/ae/04c5ae01f5ae97af44b4c4b5fe3fb460.jpg',
                    'Nasi Liwet Solo' => 'https://i.pinimg.com/736x/cd/5e/57/cd5e57d2a158dfa9e91bac950aeb5cfa.jpg',
                    'Nasi Pecel Madiun' => 'https://i.pinimg.com/736x/5a/22/88/5a2288ad53b44a8c7ad71d2e4534b837.jpg',
                    'Ayam Goreng Kampung' => 'https://i.pinimg.com/736x/66/79/81/667981afea0c0f3c20e6734c53c555e6.jpg',
                    'Ayam Bakar Madu Jawa' => 'https://i.pinimg.com/736x/72/53/54/725354368510a97cf26479d70aaeb065.jpg',
                    'Bebek Goreng Kremes' => 'https://i.pinimg.com/736x/20/8d/45/208d454ec75984469e61b31fcb9086da.jpg',
                    'Rawon Daging Premium' => 'https://i.pinimg.com/736x/23/d1/a3/23d1a301acf559a9abf52c88545a5114.jpg',
                    'Soto Ayam Kampung' => 'https://images.unsplash.com/photo-1669286884693-db8da790ca4a?w=500&auto=format&fit=crop&q=80',
                    'Empal Gentong' => 'https://images.unsplash.com/photo-1655112521194-6db37998b671?w=500&auto=format&fit=crop&q=80',
                    'Garang Asem Ayam' => 'https://images.unsplash.com/photo-1541518763669-27fef04b14ea?w=500&auto=format&fit=crop&q=80',
                    'Paket Pelajar (Nasi + Ayam + Es Teh)' => 'https://i.pinimg.com/736x/9b/9e/ab/9b9eabb42e2b2dec97415899495e4f39.jpg',
                    'Paket Keluarga (4 Orang)' => 'https://i.pinimg.com/736x/45/2b/29/452b29e3d66826ec56a2df4758fbef92.jpg',
                    'Paket Komplit Pawon' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=500&auto=format&fit=crop&q=80',
                    'Paket Spesial Jayengrasa' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=500&auto=format&fit=crop&q=80',
                    'Tempe Goreng' => 'https://i.pinimg.com/736x/33/77/f1/3377f1c3ec7f05515d1036a8a8311cd0.jpg',
                    'Tahu Bacem' => 'https://images.unsplash.com/photo-1546833999-b9f581a1996d?w=500&auto=format&fit=crop&q=80',
                    'Telur Bacem' => 'https://images.unsplash.com/photo-1529193591184-b1d58069ecdd?w=500&auto=format&fit=crop&q=80',
                    'Sate Usus' => 'https://i.pinimg.com/736x/ad/14/79/ad147911fc303315d79de7e15bd593db.jpg',
                    'Sate Ati Ampela' => 'https://images.unsplash.com/photo-1529193591184-b1d58069ecdd?w=500&auto=format&fit=crop&q=80',
                    'Perkedel Kentang' => 'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?w=500&auto=format&fit=crop&q=80',
                    'Sayur Asem' => 'https://i.pinimg.com/736x/ee/8a/95/ee8a954d6d8fd19d72258c76b0be394a.jpg',
                    'Urap Sayur' => 'https://images.unsplash.com/photo-1709424843232-a5676db7a177?w=500&auto=format&fit=crop&q=80',
                    'Tumis Kangkung' => 'https://images.unsplash.com/photo-1698379435865-c34304ff2b9a?w=500&auto=format&fit=crop&q=80',
                    'Cah Tauge' => 'https://images.unsplash.com/photo-1698379435865-c34304ff2b9a?w=500&auto=format&fit=crop&q=80',
                    'Pecel Sayur' => 'https://images.unsplash.com/photo-1709424843232-a5676db7a177?w=500&auto=format&fit=crop&q=80',
                    'Es Dawet Ayu' => 'https://i.pinimg.com/736x/49/4a/b6/494ab6325e687b39a275ddbe7c2fbc0d.jpg',
                    'Es Cendol Durian' => 'https://i.pinimg.com/1200x/30/7b/59/307b599bb8414ca1edaef1e6eae21b7d.jpg',
                    'Klepon Isi Gula Aren' => 'https://images.unsplash.com/photo-1563227812-0ea4c22e6cc8?w=500&auto=format&fit=crop&q=80',
                    'Cenil Tradisional' => 'https://images.unsplash.com/photo-1563227812-0ea4c22e6cc8?w=500&auto=format&fit=crop&q=80',
                    'Lupis Ketan' => 'https://images.unsplash.com/photo-1563227812-0ea4c22e6cc8?w=500&auto=format&fit=crop&q=80',
                    'Puding Gula Jawa' => 'https://images.unsplash.com/photo-1563227812-0ea4c22e6cc8?w=500&auto=format&fit=crop&q=80',
                    'Es Teh Manis' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=500&auto=format&fit=crop&q=80',
                    'Teh Hangat' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=500&auto=format&fit=crop&q=80',
                    'Jeruk Panas' => 'https://images.unsplash.com/photo-1613478223719-2ab802602423?w=500&auto=format&fit=crop&q=80',
                    'Es Jeruk' => 'https://images.unsplash.com/photo-1613478223719-2ab802602423?w=500&auto=format&fit=crop&q=80',
                    'Wedang Jahe' => 'https://images.unsplash.com/photo-1594631252845-29fc4cc8cde9?w=500&auto=format&fit=crop&q=80',
                    'Wedang Uwuh' => 'https://images.unsplash.com/photo-1594631252845-29fc4cc8cde9?w=500&auto=format&fit=crop&q=80',
                    'Kopi Tubruk Jawa' => 'https://images.unsplash.com/photo-1541167760496-1628856ab772?w=500&auto=format&fit=crop&q=80',
                    'Es Kopi Gula Aren' => 'https://i.pinimg.com/736x/ec/d8/9e/ecd89e371f16b98b2469f46db8f85abd.jpg',
                    'Air Mineral' => 'https://images.unsplash.com/photo-1608885898957-a599fb18de37?w=500&auto=format&fit=crop&q=80'
                ];

                $query = mysqli_query($conn, "SELECT * FROM menus");
                if(mysqli_num_rows($query) > 0) {
                    while($menu = mysqli_fetch_assoc($query)) {
                        $nama_menu_key = $menu['nama_menu'];
                        $gambar = isset($foto_akurat[$nama_menu_key]) ? $foto_akurat[$nama_menu_key] : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop&q=80';
                        
                        // Kategori di-inject ke data-kategori untuk dibaca mesin filter js secara presisi
                        echo '
                        <div class="card-item bg-white rounded-3xl shadow-[0_4px_20px_rgba(0,0,0,0.02)] border border-stone-200/50 overflow-hidden flex flex-col justify-between transition-all duration-500 hover:shadow-[0_20px_40px_rgba(139,92,26,0.08)] transform hover:-translate-y-2 group" data-nama="'.strtolower($menu['nama_menu']).'" data-kategori="'.strtolower(trim($menu['kategori'])).'">
                            <div class="h-64 bg-stone-100 relative overflow-hidden">
                                <img src="'.$gambar.'" alt="'.$menu['nama_menu'].'" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-stone-950/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                <span class="absolute top-4 left-4 bg-white/90 backdrop-blur-md text-stone-950 text-[10px] uppercase font-bold tracking-widest px-3.5 py-1.5 rounded-xl shadow-sm border border-stone-200/20">'.$menu['kategori'].'</span>
                            </div>
                            <div class="p-6 flex-1 flex flex-col justify-between space-y-6">
                                <div class="space-y-2">
                                    <h3 class="text-xl font-bold text-stone-900 group-hover:text-amber-800 transition-colors duration-300 font-serif-luxury leading-snug">'.$menu['nama_menu'].'</h3>
                                    <p class="text-stone-500 text-xs font-light leading-relaxed line-clamp-2">'.$menu['deskripsi'].'</p>
                                </div>
                                <div class="flex justify-between items-center pt-4 border-t border-stone-100">
                                    <div class="flex flex-col">
                                        <span class="text-[10px] uppercase tracking-wider text-stone-400 font-medium">Harga Bersahabat</span>
                                        <span class="text-stone-950 font-extrabold text-lg tracking-tight">Rp '.number_format($menu['harga'], 0, ',', '.').'</span>
                                    </div>
                                    <button onclick="tambahKeKeranjang('.$menu['id'].', \''.addslashes($menu['nama_menu']).'\', '.$menu['harga'].')" class="bg-stone-900 hover:bg-amber-800 text-white text-xs font-semibold px-5 py-3 rounded-xl transition-all duration-300 shadow-md cursor-pointer flex items-center gap-2 transform active:scale-95">
                                        <span>➕</span> Keranjang
                                    </button>
                                </div>
                            </div>
                        </div>';
                    }
                } else {
                    echo '<div class="col-span-full text-center py-16 bg-white rounded-3xl border border-dashed border-stone-300"><p class="text-stone-400 italic text-base">Menu hidangan belum ter-upload.</p></div>';
                }
                ?>
            </div>

            <div class="bg-stone-900 text-white p-8 md:p-12 rounded-[2rem] shadow-xl space-y-8 max-w-4xl mx-auto relative overflow-hidden">
                <div class="absolute -right-16 -bottom-16 opacity-5 pointer-events-none transform rotate-12 scale-150">
                    <span class="text-[18rem] font-serif-luxury">Taste</span>
                </div>
                <div class="max-w-xl space-y-2">
                    <span class="text-amber-400 text-xs uppercase tracking-widest font-semibold block">Suara Pelanggan Setia</span>
                    <h2 class="text-3xl md:text-4xl font-semibold font-serif-luxury text-white">Bagikan Cerita Rasa Anda 🌿</h2>
                    <p class="text-stone-400 text-xs font-light leading-relaxed">Masukan Anda membangun kesempurnaan cita rasa warisan kami. Sampaikan kritik & ulasan langsung melalui integrasi WhatsApp.</p>
                </div>
                
                <div class="space-y-6 pt-2 border-t border-white/10">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="block text-[11px] font-medium uppercase tracking-wider text-stone-400">Nama Anda</label>
                            <input type="text" id="rate_nama" placeholder="Ex: Sri Wahyuni" class="w-full p-3.5 bg-white/5 border border-white/10 rounded-xl outline-none text-sm text-white focus:bg-white/10 focus:ring-1 focus:ring-amber-400 focus:border-amber-400 transition-all">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-[11px] font-medium uppercase tracking-wider text-stone-400">Skala Penilaian Rasa</label>
                            <div class="star-rating pt-1">
                                <input type="radio" id="star5" name="rating" value="5"><label for="star5">★</label>
                                <input type="radio" id="star4" name="rating" value="4"><label for="star4">★</label>
                                <input type="radio" id="star3" name="rating" value="3"><label for="star3">★</label>
                                <input type="radio" id="star2" name="rating" value="2"><label for="star2">★</label>
                                <input type="radio" id="star1" name="rating" value="1"><label for="star1">★</label>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[11px] font-medium uppercase tracking-wider text-stone-400">Ulasan Pengalaman Kuliner</label>
                        <textarea id="rate_pesan" rows="3" placeholder="Tuliskan pengalaman kelezatan rasa atau kenyamanan pelayanan kami..." class="w-full p-3.5 bg-white/5 border border-white/10 rounded-xl outline-none text-sm text-white focus:bg-white/10 focus:ring-1 focus:ring-amber-400 focus:border-amber-400 transition-all"></textarea>
                    </div>
                    <button onclick="kirimRatingWhatsApp()" class="inline-flex items-center gap-3 bg-amber-700 hover:bg-amber-600 text-white text-xs font-bold px-8 py-4 rounded-xl transition-all shadow-lg cursor-pointer transform hover:-translate-y-0.5">
                        <span>💬</span> Kirim Kritik & Saran ke WhatsApp
                    </button>
                </div>
            </div>
        </div>

        <div id="tab-konten-about" class="hidden max-w-4xl mx-auto space-y-12 animate-fade-in">
            <div class="bg-white p-8 md:p-14 rounded-[2.5rem] shadow-sm border border-stone-200/50 space-y-8 relative overflow-hidden">
                <div class="absolute -right-6 -top-12 text-stone-100 select-none pointer-events-none font-serif-luxury text-[16rem]">“</div>
                
                <div class="text-center max-w-xl mx-auto space-y-2">
                    <span class="text-[10px] uppercase tracking-[0.3em] font-extrabold text-amber-800 bg-amber-50 px-4 py-1.5 rounded-full inline-block">Profil Filosofi</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-stone-950 font-serif-luxury">Selamat Datang di Pawon Jayengrasa</h2>
                    <p class="text-amber-800 italic text-xs font-serif-luxury">"Saben Suapan, Ana Crita" — Setiap suapan, ada cerita. 🍃</p>
                </div>
                
                <div class="w-12 h-[2px] bg-amber-800/40 mx-auto"></div>
                
                <div class="text-stone-600 space-y-5 text-justify leading-relaxed text-sm font-light">
                    <p><strong class="text-stone-950 font-medium">Pawon Jayengrasa</strong> adalah restoran yang menghadirkan cita rasa autentik masakan Jawa dengan sentuhan pelayanan modern. Berdiri atas kecintaan terhadap warisan kuliner Nusantara, kami berkomitmen untuk menyajikan hidangan yang tidak hanya lezat, tetapi juga membawa kehangatan dan kenangan akan masakan rumahan yang penuh makna.</p>
                    <p>Kata <em class="font-serif-luxury text-stone-900 font-medium">"Pawon"</em> dalam bahasa Jawa berarti dapur, tempat lahirnya berbagai hidangan yang menyatukan keluarga dan menciptakan kebersamaan. Sementara <em class="font-serif-luxury text-stone-900 font-medium">"Jayengrasa"</em> berasal dari kata <strong class="text-stone-900">jayeng</strong> yang berarti unggul atau berjaya, dan <strong class="text-stone-900">rasa</strong> yang melambangkan cita rasa. Nama ini mencerminkan harapan kami untuk menghadirkan pengalaman kuliner dengan rasa terbaik yang dapat dinikmati oleh semua kalangan.</p>
                    <p>Setiap hidangan dibuat menggunakan bahan-bahan pilihan yang segar dan berkualitas. Kami mengolah resep-resep tradisional Jawa yang diwariskan dari generasi ke generasi, dipadukan dengan standar kebersihan dan pelayanan yang profesional. Mulai dari Gudeg, Nasi Liwet, Rawon, hingga berbagai minuman tradisional, setiap menu disiapkan dengan penuh perhatian untuk menjaga keaslian rasa.</p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-stone-200/50 space-y-4">
                <div class="flex items-center justify-between px-2 flex-wrap gap-2">
                    <div class="space-y-0.5">
                        <h3 class="text-lg font-bold font-serif-luxury text-stone-950">📍 Titik Presisi Google Maps</h3>
                        <p class="text-xs text-stone-500 font-light">Jl. Tirto Mulyo 3, Sri Mulyo, Kec. Belitang Mulya, OKU Timur, Sumatera Selatan</p>
                    </div>
                    <a href="https://maps.google.com/?q=Jl.+Tirto+Mulyo+3,+Sri+Mulyo,+Kec.+Belitang+Mulya,+Kabupaten+Ogan+Komering+Ulu+Timur,+Sumatera+Selatan+32383" target="_blank" class="bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-semibold px-4 py-2 rounded-xl transition-all">
                        Navigasi Rute ↗
                    </a>
                </div>
                <div class="w-full h-80 rounded-2xl overflow-hidden border border-stone-200 shadow-inner bg-stone-100 relative">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3981.654854581299!2d104.7214569!3d-3.6658914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zM8KwMzknNTcuMiJTIDEwNMKwNDMnMTcuMiJF!5e0!3m2!1sid!2sid!4v1710000000000!5m2!1sid!2sid" 
                        class="w-full h-full border-0 grayscale-[20%] contrast-[110%]" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>

        <div id="tab-konten-order" class="hidden max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-8 animate-fade-in">
            <div class="bg-white p-8 rounded-3xl border border-stone-200/60 shadow-sm space-y-6">
                <div class="border-b border-stone-100 pb-4">
                    <h2 class="text-2xl font-bold font-serif-luxury text-stone-950">Informasi Pemesan</h2>
                    <p class="text-xs text-stone-400">Harap lengkapi data administratif pengiriman dengan valid.</p>
                </div>
                <div class="space-y-4">
                    <div class="space-y-1.5">
                        <label class="block text-[11px] font-semibold text-stone-500 uppercase tracking-wider">Nama Penerima</label>
                        <input type="text" id="cust_nama" required placeholder="Ex: Bagus Pramono" class="w-full p-3.5 bg-stone-50 border border-stone-200 rounded-xl outline-none text-sm focus:bg-white focus:ring-2 focus:ring-stone-900/10 focus:border-stone-950 transition-all">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-[11px] font-semibold text-stone-500 uppercase tracking-wider">No. WhatsApp Aktif</label>
                        <input type="tel" id="cust_telepon" required placeholder="Ex: 08584043xxxx" class="w-full p-3.5 bg-stone-50 border border-stone-200 rounded-xl outline-none text-sm focus:bg-white focus:ring-2 focus:ring-stone-900/10 focus:border-stone-950 transition-all">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-[11px] font-semibold text-stone-500 uppercase tracking-wider">Metode Pemesanan</label>
                        <select id="cust_metode" onchange="aturOpsiSistem()" class="w-full p-3.5 bg-stone-50 border border-stone-200 rounded-xl outline-none text-sm focus:bg-white cursor-pointer font-medium">
                            <option value="Dine In">Dine In (Makan di Tempat)</option>
                            <option value="Take Away">Take Away (Bawa Pulang)</option>
                            <option value="Delivery">Delivery (Antar Mandiri)</option>
                        </select>
                    </div>
                    <div id="box_delivery" class="hidden space-y-4 border-l-2 border-stone-900 pl-4 py-1 animate-fade-in">
                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-semibold text-stone-500 uppercase tracking-wider">Zonasi Radius Ongkir</label>
                            <select id="cust_ongkir" onchange="hitungUlangTotal()" class="w-full p-3.5 bg-stone-50 border border-stone-200 rounded-xl outline-none text-sm cursor-pointer">
                                <option value="5000">Jarak Dekat (0-3 KM) — Rp 5.000</option>
                                <option value="7000">Jarak Jauh (>3 KM) — Rp 7.000</option>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-semibold text-stone-500 uppercase tracking-wider">Alamat Lengkap Rumah</label>
                            <textarea id="cust_alamat" rows="2" placeholder="Nama jalan, nomor blok rumah, rujukan patokan lokasi..." class="w-full p-3.5 bg-stone-50 border border-stone-200 rounded-xl outline-none text-sm focus:bg-white"></textarea>
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-[11px] font-semibold text-stone-500 uppercase tracking-wider">Metode Pembayaran</label>
                        <select id="cust_pembayaran" onchange="aturOpsiSistem()" class="w-full p-3.5 bg-stone-50 border border-stone-200 rounded-xl outline-none text-sm focus:bg-white cursor-pointer">
                            <option value="Transfer Bank">Transfer Bank Virtual (BRI)</option>
                            <option value="DANA">E-Wallet Link (DANA)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="bg-white p-8 rounded-3xl border border-stone-200/60 shadow-sm space-y-6">
                <div class="border-b border-stone-100 pb-4 flex justify-between items-center">
                    <div>
                        <h2 class="text-xl font-bold font-serif-luxury text-stone-950">Ringkasan Invoice</h2>
                        <p class="text-xs text-stone-400">Total belanja keseluruhan item kuliner Anda</p>
                    </div>
                    <span id="badge_jumlah" class="bg-stone-950 text-white text-xs font-bold px-3 py-1.5 rounded-xl shadow-sm">0 Item</span>
                </div>
                
                <div id="list_keranjang_tab" class="divide-y divide-stone-100 max-h-60 overflow-y-auto pr-1"></div>
                
                <div id="info_rekening" class="bg-stone-50 p-4 rounded-xl border border-stone-200/50 text-xs text-stone-700"></div>
                
                <div class="border-t border-stone-200 pt-4 space-y-2.5 text-xs">
                    <div class="flex justify-between text-stone-500">
                        <span>Subtotal Makanan & Minuman</span>
                        <span id="txt_subtotal" class="font-medium text-stone-900">Rp 0</span>
                    </div>
                    <div id="row_ongkir" class="flex justify-between text-stone-500 hidden">
                        <span>Biaya Pengantaran Courier</span>
                        <span id="txt_ongkir" class="font-medium text-stone-900">Rp 0</span>
                    </div>
                    <div class="flex justify-between font-extrabold text-stone-950 text-lg pt-3 border-t border-stone-100">
                        <span>Total Pembayaran</span>
                        <span id="txt_total" class="text-amber-800 text-xl font-bold">Rp 0</span>
                    </div>
                </div>
                
                <button onclick="kirimKeWhatsApp()" class="w-full bg-stone-950 hover:bg-amber-900 text-white font-bold py-4 rounded-xl transition-all shadow-md flex items-center justify-center gap-2 text-sm tracking-wider uppercase cursor-pointer transform active:scale-95">
                    🚀 Validasi & Kirim via WhatsApp
                </button>
            </div>
        </div>
    </main>

    <div id="sidebar-keranjang" class="fixed inset-0 z-50 overflow-hidden pointer-events-none hidden" role="dialog" aria-modal="true">
        <div class="absolute inset-0 overflow-hidden">
            <div id="sidebar-overlay" onclick="toggleKeranjangSidebar()" class="absolute inset-0 bg-stone-900/40 backdrop-blur-sm transition-opacity opacity-0 pointer-events-auto"></div>
            
            <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                <div id="sidebar-panel" class="pointer-events-auto w-screen max-w-md transform translate-x-full transition-transform duration-500 ease-in-out bg-white shadow-2xl flex flex-col">
                    <div class="flex-1 overflow-y-auto py-6 px-4 sm:px-6">
                        <div class="flex items-start justify-between border-b border-stone-100 pb-5">
                            <h2 class="text-lg font-bold font-serif-luxury text-stone-900">Tas Belanja Anda🛒</h2>
                            <button onclick="toggleKeranjangSidebar()" class="text-stone-400 hover:text-stone-600 p-1 cursor-pointer">✕</button>
                        </div>
                        <div id="list_sidebar_keranjang" class="divide-y divide-stone-100 mt-4"></div>
                    </div>
                    <div class="border-t border-stone-100 py-6 px-4 sm:px-6 bg-stone-50 space-y-4">
                        <div class="flex justify-between text-base font-bold text-stone-950">
                            <span>Estimasi Subtotal:</span>
                            <span id="sidebar_subtotal">Rp 0</span>
                        </div>
                        <p class="text-[11px] text-stone-400 font-light">Metode pembayaran & pengiriman dihitung pada tab Billing Kasir.</p>
                        <button onclick="bukaKasirDariSidebar()" class="w-full text-center bg-stone-950 hover:bg-amber-800 text-white font-semibold py-3.5 rounded-xl text-xs tracking-wider uppercase shadow-md transition-all cursor-pointer block">
                            Lanjutkan Ke Checkout
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-stone-950 text-stone-500 text-center py-12 text-xs border-t border-stone-900">
        <div class="max-w-4xl mx-auto px-4 space-y-4">
            <h3 class="text-2xl font-bold font-serif-luxury text-white">Pawon Jayengrasa</h3>
            <p class="text-amber-400/60 italic max-w-md mx-auto">"Saben Suapan, Ana Crita — Warisan Rasa Restoran Keluarga yang Kaya Tradisi."</p>
            <div class="w-12 h-[1px] bg-stone-800 mx-auto"></div>
            <p class="text-stone-400 font-medium">Founder / Executive Owner: <span class="text-stone-100">Dendi Vinanda Saputra</span></p>
            <div class="text-stone-600 text-[10px] pt-4">
                © 2026 Pawon Jayengrasa. Crafted with Pride. All Rights Reserved.
            </div>
        </div>
    </footer>

    <script>
        let nomorWA = "6285840432548"; 
        let keranjang = [];

        // ADVANCED SEARCH FILTER CONTROLLER
        function filterCariMenu() {
            let input = document.getElementById("menuSearch").value.toLowerCase().trim();
            let cards = document.querySelectorAll(".card-item");
            
            cards.forEach(card => {
                let nama = card.getAttribute("data-nama");
                if(nama.includes(input)) {
                    card.style.display = "flex";
                } else {
                    card.style.display = "none";
                }
            });
        }

        // PERBAIKAN LOGIKA ENGINE FILTER MAKANAN / MINUMAN / SEMUA (FIXED)
        function filterKategori(kat) {
            // Mengatur Gaya Tombol yang Aktif
            let buttons = document.querySelectorAll(".btn-kat");
            buttons.forEach(btn => {
                btn.className = "btn-kat bg-stone-50 hover:bg-stone-100 text-stone-600 text-xs px-4 py-2.5 rounded-xl font-medium transition-all whitespace-nowrap cursor-pointer";
            });
            event.currentTarget.className = "btn-kat bg-stone-950 text-white text-xs px-4 py-2.5 rounded-xl font-medium transition-all whitespace-nowrap cursor-pointer";

            let targetKategori = kat.toLowerCase().trim();
            let cards = document.querySelectorAll(".card-item");
            
            cards.forEach(card => {
                let kategoriCard = card.getAttribute("data-kategori");
                
                // Jika klik 'Semua' atau kategori card mengandung kata kunci filter (makanan/minuman/camilan/paket)
                if(kat === 'Semua' || kategoriCard.includes(targetKategori)) {
                    card.style.display = "flex";
                } else {
                    card.style.display = "none";
                }
            });
        }

        // SIDEBAR INTERACTION
        function toggleKeranjangSidebar() {
            let sidebar = document.getElementById("sidebar-keranjang");
            let overlay = document.getElementById("sidebar-overlay");
            let panel = document.getElementById("sidebar-panel");

            if(sidebar.classList.contains("hidden")) {
                sidebar.classList.remove("hidden");
                setTimeout(() => {
                    overlay.classList.replace("opacity-0", "opacity-100");
                    panel.classList.replace("translate-x-full", "translate-x-0");
                }, 10);
            } else {
                overlay.classList.replace("opacity-100", "opacity-0");
                panel.classList.replace("translate-x-0", "translate-x-full");
                setTimeout(() => {
                    sidebar.classList.add("hidden");
                }, 500);
            }
        }

        function bukaKasirDariSidebar() {
            toggleKeranjangSidebar();
            gantiTab('order');
        }

        // NAVIGATION TABS SWITCHER
        function gantiTab(target) {
            let contents = [document.getElementById("tab-konten-menu"), document.getElementById("tab-konten-about"), document.getElementById("tab-konten-order")];
            let buttons = [document.getElementById("btn-tab-menu"), document.getElementById("btn-tab-about"), document.getElementById("btn-tab-order")];

            contents.forEach(c => c.classList.add("hidden"));
            buttons.forEach(b => b.className = "flex-1 md:flex-none inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl font-semibold text-xs md:text-sm cursor-pointer transition-all duration-300 text-stone-500 hover:text-stone-900");

            if(target === 'menu') {
                contents[0].classList.remove("hidden");
                buttons[0].className = "flex-1 md:flex-none inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl font-semibold text-xs md:text-sm cursor-pointer transition-all duration-300 bg-white text-stone-950 shadow-sm";
            } else if(target === 'about') {
                contents[1].classList.remove("hidden");
                buttons[1].className = "flex-1 md:flex-none inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl font-semibold text-xs md:text-sm cursor-pointer transition-all duration-300 bg-white text-stone-950 shadow-sm";
            } else if(target === 'order') {
                contents[2].classList.remove("hidden");
                buttons[2].className = "flex-1 md:flex-none inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl font-semibold text-xs md:text-sm cursor-pointer transition-all duration-300 bg-white text-stone-950 shadow-sm";
            }
            window.scrollTo({ top: 400, behavior: 'smooth' });
        }

        // CART DATA CALCULATION ENGINE
        function tambahKeKeranjang(id, nama, harga) {
            let index = keranjang.findIndex(item => item.id === id);
            if(index > -1) {
                keranjang[index].jumlah += 1;
            } else {
                keranjang.push({ id: id, nama: nama, harga: harga, jumlah: 1 });
            }
            perbaruiSistemKeranjang();
            
            let badge = document.getElementById("badge_floating");
            badge.classList.remove("scale-0");
            badge.classList.add("scale-100");
        }

        function ubahJumlah(id, aksi) {
            let index = keranjang.findIndex(item => item.id === id);
            if(index > -1) {
                if(aksi === 'tambah') keranjang[index].jumlah += 1;
                if(aksi === 'kurang') {
                    keranjang[index].jumlah -= 1;
                    if(keranjang[index].jumlah <= 0) keranjang.splice(index, 1);
                }
            }
            perbaruiSistemKeranjang();
        }

        function perbaruiSistemKeranjang() {
            let sideContainer = document.getElementById("list_sidebar_keranjang");
            let tabContainer = document.getElementById("list_keranjang_tab");
            let totalJumlah = 0;
            let subtotal = 0;

            keranjang.forEach(item => {
                totalJumlah += item.jumlah;
                subtotal += (item.harga * item.jumlah);
            });

            document.getElementById("badge_floating").innerText = totalJumlah;
            document.getElementById("badge_jumlah").innerText = totalJumlah + " Item";
            if(totalJumlah === 0) document.getElementById("badge_floating").classList.replace("scale-100", "scale-0");

            if(keranjang.length === 0) {
                sideContainer.innerHTML = `<p class="text-xs text-stone-400 italic text-center py-12">Keranjang belanja kosong.</p>`;
                tabContainer.innerHTML = `<p class="text-xs text-stone-400 italic text-center py-6">Pilih menu di tab kuliner lebih dulu.</p>`;
            } else {
                sideContainer.innerHTML = "";
                tabContainer.innerHTML = "";

                keranjang.forEach(item => {
                    let insideHTML = `
                        <div class="flex justify-between items-center py-4 text-xs gap-2">
                            <div class="flex-1">
                                <h4 class="font-bold text-stone-900">${item.nama}</h4>
                                <p class="text-stone-400 mt-0.5">Rp ${item.harga.toLocaleString('id-ID')} / porsi</p>
                            </div>
                            <div class="flex items-center gap-2.5 bg-stone-100 px-3 py-1.5 rounded-lg">
                                <button onclick="ubahJumlah(${item.id}, 'kurang')" class="font-bold text-stone-500 cursor-pointer text-sm hover:text-stone-900">-</button>
                                <span class="font-bold text-stone-950">${item.jumlah}</span>
                                <button onclick="ubahJumlah(${item.id}, 'tambah')" class="font-bold text-stone-500 cursor-pointer text-sm hover:text-stone-900">+</button>
                            </div>
                        </div>
                    `;
                    sideContainer.innerHTML += insideHTML;
                    tabContainer.innerHTML += insideHTML;
                });
            }

            document.getElementById("sidebar_subtotal").innerText = "Rp " + subtotal.toLocaleString('id-ID');
            document.getElementById("txt_subtotal").innerText = "Rp " + subtotal.toLocaleString('id-ID');
            
            hitungUlangTotal();
        }

        function aturOpsiSistem() {
            let metode = document.getElementById("cust_metode").value;
            let pembayaran = document.getElementById("cust_pembayaran").value;

            document.getElementById("box_delivery").style.display = (metode === "Delivery") ? "block" : "none";
            document.getElementById("row_ongkir").style.display = (metode === "Delivery") ? "flex" : "none";

            let infoBox = document.getElementById("info_rekening");
            if(pembayaran === "Transfer Bank") {
                infoBox.innerHTML = `💳 <strong>Kirim Bank BRI:</strong> 5614-0104-5627-530 <br> Atas Nama: <strong class="text-stone-950">DENDI VINANDA SAPUTRA</strong>`;
            } else {
                infoBox.innerHTML = `📱 <strong>Link Saldo DANA:</strong> 085840432548 <br> Atas Nama: <strong class="text-stone-950">Dendi Vinanda Saputra</strong>`;
            }
            hitungUlangTotal();
        }

        function hitungUlangTotal() {
            let subtotal = 0;
            keranjang.forEach(i => subtotal += (i.harga * i.jumlah));

            let metode = document.getElementById("cust_metode").value;
            let ongkir = (metode === "Delivery") ? parseInt(document.getElementById("cust_ongkir").value) || 0 : 0;
            
            document.getElementById("txt_ongkir").innerText = "Rp " + ongkir.toLocaleString('id-ID');
            document.getElementById("txt_total").innerText = "Rp " + (subtotal + ongkir).toLocaleString('id-ID');
        }

        function kirimKeWhatsApp() {
            let nama = document.getElementById("cust_nama").value.trim();
            let tlp = document.getElementById("cust_telepon").value.trim();
            let metode = document.getElementById("cust_metode").value;
            let bayar = document.getElementById("cust_pembayaran").value;

            if(!nama || !tlp) { alert("Harap isi Nama dan Nomor WhatsApp!"); return; }
            if(keranjang.length === 0) { alert("Keranjang pesanan masih kosong!"); return; }

            let text = `*NOTA DISPATCH RESMI — PAWON JAYENGRASA*\n==============================\n*Identitas Pemesan:*\n• Penerima: ${nama}\n• Telepon: ${tlp}\n• Hubungan Layanan: ${metode}\n\n*Rincian Belanja Tradisional:*\n`;
            let sub = 0;
            keranjang.forEach((item, i) => {
                let subItem = item.harga * item.jumlah;
                sub += subItem;
                text += `${i+1}. ${item.nama} (${item.jumlah}x) = Rp ${subItem.toLocaleString('id-ID')}\n`;
            });

            let ongkir = 0;
            if(metode === "Delivery") {
                ongkir = parseInt(document.getElementById("cust_ongkir").value);
                text += `\n*Koordinat Pengiriman Delivery:*\n• Alamat: ${document.getElementById("cust_alamat").value}\n`;
            }

            text += `==============================\n*Subtotal:* Rp ${sub.toLocaleString('id-ID')}\n`;
            if(ongkir > 0) text += `*Courier Delivery:* Rp ${ongkir.toLocaleString('id-ID')}\n`;
            text += `*Total Tagihan:* Rp ${(sub + ongkir).toLocaleString('id-ID')}\n==============================\n*Metode Pembayaran Terpilih:*\n• ${bayar}\n\nMohon ditunggu, admin kami akan segera mengonfirmasi pesanan Anda. Terima kasih!`;

            window.open("https://api.whatsapp.com/send?phone=" + nomorWA + "&text=" + encodeURIComponent(text), '_blank');
        }

        function kirimRatingWhatsApp() {
            let nama = document.getElementById("rate_nama").value.trim();
            let pesan = document.getElementById("rate_pesan").value.trim();
            let checkedStar = document.querySelector('input[name="rating"]:checked');

            if(!nama || !checkedStar) { alert("Nama dan Penilaian Bintang wajib diisi!"); return; }
            let starValue = checkedStar.value;
            let visual = "⭐".repeat(starValue);

            let text = `*FEEDBACK EXPERIENCE — PAWON JAYENGRASA*\n==============================\n• Pengulas: ${nama}\n• Rating: ${starValue} / 5 ${visual}\n==============================\n*Catatan Kritikan & Pujian:*\n_"${pesan ? pesan : 'Hidangan yang sangat autentik dan memuaskan!'}"_`;
            window.open("https://api.whatsapp.com/send?phone=" + nomorWA + "&text=" + encodeURIComponent(text), '_blank');
        }

        window.onload = function() { aturOpsiSistem(); };
    </script>
</body>
</html>