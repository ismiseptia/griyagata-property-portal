<?php

namespace App\Controllers;

class Properti extends BaseController
{
    private function getMasterProperties()
    {
        return [
            [
                'id' => 1,
                'harga' => 1850000000,
                'judul' => 'Rumah Minimalis Modern Dekat Galaxy Mall',
                'lokasi' => 'Mulyorejo, Surabaya Timur',
                'kamar_tidur' => 3,
                'kamar_mandi' => 2,
                'luas_tanah' => 90,
                'luas_bangunan' => 120,
                'gambar' => 'https://images.unsplash.com/photo-1600585154340-be6199f7d009?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Hunian minimalis modern yang terletak sangat dekat dengan Galaxy Mall Surabaya. Rumah ini memiliki pencahayaan alami yang luar biasa, sirkulasi udara yang baik, serta berada di lingkungan perumahan yang tenang dan aman dengan security 24 jam.',
                'fasilitas' => ['Keamanan 24 Jam', 'Dekat Galaxy Mall', 'Carport 2 Mobil', 'Taman Depan', 'Akses MERR'],
                'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.7818451121045!2d112.78018287588382!3d-7.265675492741164!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7f97f7f9fd8ad%3A0xe5cd6b5fa775d710!2sGalaxy%20Mall%20Surabaya!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid',
                'agen_nama' => 'Mangku',
                'agen_telepon' => '6281234567890'
            ],
            [
                'id' => 2,
                'harga' => 3200000000,
                'judul' => 'Hunian Eksklusif Citraland Cluster Northwest',
                'lokasi' => 'Sambikerep, Surabaya Barat',
                'kamar_tidur' => 4,
                'kamar_mandi' => 3,
                'luas_tanah' => 150,
                'luas_bangunan' => 200,
                'gambar' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Rumah mewah eksklusif di cluster Northwest Citraland, Surabaya Barat. Mengusung konsep modern tech dengan sistem smart home terintegrasi. Lokasi sangat prestisius, bebas banjir, dekat dengan sekolah internasional dan pusat kuliner Citraland.',
                'fasilitas' => ['Smart Home System', 'Club House', 'Swimming Pool', 'Security 24/7', 'Green Area'],
                'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.734261765874!2d112.63750057588387!3d-7.270921892735914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fcf7ff987ad1%3A0xe5cd6b5fa775d711!2sCitraLand%20Surabaya!5e0!3m2!1sid!2sid!4v1700000000001!5m2!1sid!2sid',
                'agen_nama' => 'Chelsie',
                'agen_telepon' => '6281234567891'
            ],
            [
                'id' => 3,
                'harga' => 950000000,
                'judul' => 'Rumah Nyaman Dekat Akses Tol Gunungsari',
                'lokasi' => 'Jambangan, Surabaya Selatan',
                'kamar_tidur' => 2,
                'kamar_mandi' => 1,
                'luas_tanah' => 72,
                'luas_bangunan' => 60,
                'gambar' => 'https://images.unsplash.com/photo-1582268611958-ebfd161ef9cf?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Rumah minimalis siap huni yang berlokasi strategis di Jambangan, Surabaya Selatan. Sangat dekat dengan akses Gerbang Tol Gunungsari memudahkan mobilitas Anda. Bebas banjir dan berada di kawasan pemukiman yang asri.',
                'fasilitas' => ['Akses Tol Dekat', 'Bebas Banjir', 'PDAM Lancar', 'Listrik 2200W', 'SHM Ready'],
                'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.345261765874!2d112.71250057588387!3d-7.310921892735914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fbc7ff987ad1%3A0xe5cd6b5fa775d712!2sJambangan%20Surabaya!5e0!3m2!1sid!2sid!4v1700000000002!5m2!1sid!2sid',
                'agen_nama' => 'Budi',
                'agen_telepon' => '6281234567892'
            ],
            [
                'id' => 4,
                'harga' => 2400000000,
                'judul' => 'Apartemen Mewah Loft View City Center',
                'lokasi' => 'Tegalsari, Surabaya Pusat',
                'kamar_tidur' => 1,
                'kamar_mandi' => 1,
                'luas_tanah' => 0,
                'luas_bangunan' => 84,
                'gambar' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Apartemen berkonsep loft dua lantai yang sangat mewah di pusat kota Surabaya (Tegalsari). Menawarkan pemandangan menakjubkan garis langit kota Surabaya (City Skyline View) dengan akses lift pribadi langsung dan fasilitas bintang lima.',
                'fasilitas' => ['Private Lift', 'Sky Lounge', 'Infinite Pool', 'Fitness Center', 'Akses Plaza'],
                'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.915261765874!2d112.73850057588387!3d-7.260921892735914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7f9c7ff987ad1%3A0xe5cd6b5fa775d713!2sTegalsari%20Surabaya!5e0!3m2!1sid!2sid!4v1700000000003!5m2!1sid!2sid',
                'agen_nama' => 'Dewi',
                'agen_telepon' => '6281234567893'
            ],
            [
                'id' => 5,
                'harga' => 1500000000,
                'judul' => 'Rumah Baru Minimalis Rungkut Mapan',
                'lokasi' => 'Rungkut, Surabaya Timur',
                'kamar_tidur' => 3,
                'kamar_mandi' => 2,
                'luas_tanah' => 96,
                'luas_bangunan' => 110,
                'gambar' => 'https://images.unsplash.com/photo-1600585154340-be6199f7d009?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Rumah baru berdesain minimalis modern di kawasan perumahan elit Rungkut Mapan. Sangat dekat dengan akses MERR dan Transmart Rungkut. Material bangunan premium dengan lantai granit dan saniter berkualitas tinggi.',
                'fasilitas' => ['Dekat MERR', 'Lantai Granit', 'One Gate System', 'Taman Cantik', 'Siap Huni'],
                'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.545261765874!2d112.78250057588387!3d-7.320921892735914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fbd7ff987ad1%3A0xe5cd6b5fa775d714!2sRungkut%20Surabaya!5e0!3m2!1sid!2sid!4v1700000000004!5m2!1sid!2sid',
                'agen_nama' => 'Mangku',
                'agen_telepon' => '6281234567890'
            ],
            [
                'id' => 6,
                'harga' => 4500000000,
                'judul' => 'Woodland Citraland Luxury Mansion',
                'lokasi' => 'Sambikerep, Surabaya Barat',
                'kamar_tidur' => 5,
                'kamar_mandi' => 4,
                'luas_tanah' => 180,
                'luas_bangunan' => 250,
                'gambar' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Mansion mewah bergaya modern tropis di cluster eksklusif Woodland Citraland Surabaya Barat. Memiliki 5 kamar tidur luas, area keluarga lapang, dapur basah dan kering, serta pemandangan taman asri di halaman belakang.',
                'fasilitas' => ['Garasi 2 Mobil', 'Dapur Kering & Basah', 'Kawasan Elit', 'Akses Kolam', 'SHM Ready'],
                'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.734261765874!2d112.63750057588387!3d-7.270921892735914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fcf7ff987ad1%3A0xe5cd6b5fa775d711!2sCitraLand%20Surabaya!5e0!3m2!1sid!2sid!4v1700000000001!5m2!1sid!2sid',
                'agen_nama' => 'Chelsie',
                'agen_telepon' => '6281234567891'
            ],
            [
                'id' => 7,
                'harga' => 1200000000,
                'judul' => 'Rumah Asri Dekat Kampus UINSA',
                'lokasi' => 'Wonocolo, Surabaya Selatan',
                'kamar_tidur' => 3,
                'kamar_mandi' => 2,
                'luas_tanah' => 84,
                'luas_bangunan' => 90,
                'gambar' => 'https://images.unsplash.com/photo-1582268611958-ebfd161ef9cf?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Rumah asri 2 lantai siap huni di Wonocolo, Surabaya Selatan. Berada sangat dekat dengan kampus UIN Sunan Ampel Surabaya, menjadikannya pilihan investasi kos-kosan atau hunian keluarga yang sangat bernilai tinggi.',
                'fasilitas' => ['Dekat Kampus UINSA', 'Cocok untuk Kos', 'Jalan Paving Lebar', 'PDAM & Sumur', 'SHM Ready'],
                'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.445261765874!2d112.75250057588387!3d-7.310921892735914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fbe7ff987ad1%3A0xe5cd6b5fa775d715!2sWonocolo%20Surabaya!5e0!3m2!1sid!2sid!4v1700000000005!5m2!1sid!2sid',
                'agen_nama' => 'Budi',
                'agen_telepon' => '6281234567892'
            ],
            [
                'id' => 8,
                'harga' => 1750000000,
                'judul' => 'Ruko Strategis Raya Kertajaya',
                'lokasi' => 'Gubeng, Surabaya Timur',
                'kamar_tidur' => 0,
                'kamar_mandi' => 2,
                'luas_tanah' => 75,
                'luas_bangunan' => 150,
                'gambar' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Rumah Toko (Ruko) sangat strategis terletak di pinggir Jalan Raya Kertajaya, Gubeng. Lokasi emas komersial Surabaya dengan lalu lintas ramai, cocok untuk kantor, kafe, butik, salon, ataupun minimarket.',
                'fasilitas' => ['Pinggir Jalan Raya', 'Parkir Luas', 'Kawasan Komersial', 'Listrik 4400W', 'Akses MERR'],
                'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.815261765874!2d112.76850057588387!3d-7.270921892735914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7f9f7ff987ad1%3A0xe5cd6b5fa775d716!2sKertajaya%20Surabaya!5e0!3m2!1sid!2sid!4v1700000000006!5m2!1sid!2sid',
                'agen_nama' => 'Dewi',
                'agen_telepon' => '6281234567893'
            ],
            [
                'id' => 9,
                'harga' => 2800000000,
                'judul' => 'Kondominium Mewah Graha Family Tower A',
                'lokasi' => 'Wiyung, Surabaya Barat',
                'kamar_tidur' => 3,
                'kamar_mandi' => 2,
                'luas_tanah' => 0,
                'luas_bangunan' => 115,
                'gambar' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Kondominium berkelas di kawasan eksklusif Graha Family, Wiyung, Surabaya Barat. Menawarkan privasi maksimal, lift langsung, pemandangan padang golf yang menakjubkan, dan sistem keamanan berlapis bintang lima.',
                'fasilitas' => ['Private Lift', 'Golf Course View', 'Swimming Pool', 'Security 24/7', 'Fitness Center'],
                'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.6534261765874!2d112.67850057588387!3d-7.280921892735914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fdc7ff987ad1%3A0xe5cd6b5fa775d717!2sGraha%20Famili%20Surabaya!5e0!3m2!1sid!2sid!4v1700000000007!5m2!1sid!2sid',
                'agen_nama' => 'Chelsie',
                'agen_telepon' => '6281234567891'
            ],
            [
                'id' => 10,
                'harga' => 1400000000,
                'judul' => 'Modern Minimalis Cluster Kenjeran Boulevard',
                'lokasi' => 'Kenjeran, Surabaya Timur',
                'kamar_tidur' => 3,
                'kamar_mandi' => 2,
                'luas_tanah' => 90,
                'luas_bangunan' => 100,
                'gambar' => 'https://images.unsplash.com/photo-1600585154340-be6199f7d009?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Rumah minimalis 2 lantai siap huni di perumahan cluster Kenjeran Boulevard. Lokasi strategis dekat dengan pantai Kenjeran, pusat kuliner, dan hanya 15 menit dari pusat kota. Sistem satu pintu dengan penjagaan 24 jam.',
                'fasilitas' => ['One Gate System', 'Keamanan 24 Jam', 'Jalan Paving Lebar', 'Taman Bermain', 'PDAM Lancar'],
                'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3958.125261765874!2d112.79850057588387!3d-7.240921892735914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7f8c7ff987ad1%3A0xe5cd6b5fa775d718!2sKenjeran%20Surabaya!5e0!3m2!1sid!2sid!4v1700000000008!5m2!1sid!2sid',
                'agen_nama' => 'Mangku',
                'agen_telepon' => '6281234567890'
            ],
            [
                'id' => 11,
                'harga' => 5200000000,
                'judul' => 'Classic European Villa Dian Istana',
                'lokasi' => 'Wiyung, Surabaya Barat',
                'kamar_tidur' => 5,
                'kamar_mandi' => 5,
                'luas_tanah' => 250,
                'luas_bangunan' => 320,
                'gambar' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Villa megah bergaya klasik Eropa di Dian Istana Wiyung. Dilengkapi pilar-pilar kokoh, marmer impor, taman dalam ruangan (indoor garden), dan kolam air mancur cantik. Kawasan prestisius dengan keamanan super ketat.',
                'fasilitas' => ['Kolam Air Mancur', 'Marmer Impor', 'Indoor Garden', 'Security 24/7', 'Klub Keluarga'],
                'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.6534261765874!2d112.67850057588387!3d-7.280921892735914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fdc7ff987ad1%3A0xe5cd6b5fa775d719!2sDian%20Istana%20Surabaya!5e0!3m2!1sid!2sid!4v1700000000009!5m2!1sid!2sid',
                'agen_nama' => 'Chelsie',
                'agen_telepon' => '6281234567891'
            ],
            [
                'id' => 12,
                'harga' => 2100000000,
                'judul' => 'Townhouse Eksklusif Darmo Harapan',
                'lokasi' => 'Sukomanunggal, Surabaya Barat',
                'kamar_tidur' => 3,
                'kamar_mandi' => 3,
                'luas_tanah' => 120,
                'luas_bangunan' => 150,
                'gambar' => 'https://images.unsplash.com/photo-1582268611958-ebfd161ef9cf?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Townhouse mewah modern berkonsep semi-detached di Darmo Harapan, Sukomanunggal. Dekat dengan sarana olahraga premium, sekolah internasional, dan akses cepat menuju jalan tol satelit. Cocok bagi keluarga muda aktif.',
                'fasilitas' => ['Akses Tol Dekat', 'One Gate System', 'Listrik 3500W', 'Club House', 'SHM Ready'],
                'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.734261765874!2d112.68250057588387!3d-7.270921892735914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fcc7ff987ad1%3A0xe5cd6b5fa775d720!2sDarmo%20Harapan%20Surabaya!5e0!3m2!1sid!2sid!4v1700000000010!5m2!1sid!2sid',
                'agen_nama' => 'Budi',
                'agen_telepon' => '6281234567892'
            ],
            [
                'id' => 13,
                'harga' => 1650000000,
                'judul' => 'Rumah Asri Mulyorejo Baru 2 Lantai',
                'lokasi' => 'Mulyorejo, Surabaya Timur',
                'kamar_tidur' => 4,
                'kamar_mandi' => 3,
                'luas_tanah' => 110,
                'luas_bangunan' => 130,
                'gambar' => 'https://images.unsplash.com/photo-1600585154340-be6199f7d009?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Rumah asri nan luas berlokasi strategis di Mulyorejo, Surabaya Timur. Memiliki tata ruang fungsional dengan taman belakang luas untuk sirkulasi udara optimal. Bebas banjir, dekat dengan RS Unair dan kampus Unair C.',
                'fasilitas' => ['Dekat Kampus UNAIR', 'Bebas Banjir', 'Taman Belakang', 'Carport Mobil', 'Listrik 2200W'],
                'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.7818451121045!2d112.78018287588382!3d-7.265675492741164!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7f97f7f9fd8ad%3A0xe5cd6b5fa775d710!2sGalaxy%20Mall%20Surabaya!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid',
                'agen_nama' => 'Mangku',
                'agen_telepon' => '6281234567890'
            ],
            [
                'id' => 14,
                'harga' => 450000000,
                'judul' => 'Apartemen Studio Educity Pakuwon City',
                'lokasi' => 'Mulyorejo, Surabaya Timur',
                'kamar_tidur' => 1,
                'kamar_mandi' => 1,
                'luas_tanah' => 0,
                'luas_bangunan' => 24,
                'gambar' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Apartemen studio siap huni di Tower Harvard Educity Pakuwon City, Surabaya Timur. Investasi sangat menarik dengan potensi sewa tinggi dari kalangan mahasiswa ITS, Unair, dan Widya Mandala. Furnished lengkap tinggal bawa koper.',
                'fasilitas' => ['Fully Furnished', 'Swimming Pool', 'Food Court', 'Security 24 Jam', 'Dekat ITS'],
                'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.7818451121045!2d112.80218287588382!3d-7.265675492741164!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fa7f7f9fd8ad%3A0xe5cd6b5fa775d721!2sEducity%20Apartment!5e0!3m2!1sid!2sid!4v1700000000011!5m2!1sid!2sid',
                'agen_nama' => 'Dewi',
                'agen_telepon' => '6281234567893'
            ],
            [
                'id' => 15,
                'harga' => 1100000000,
                'judul' => 'Rumah Cozy Cluster Gayungsari Indah',
                'lokasi' => 'Gayungan, Surabaya Selatan',
                'kamar_tidur' => 3,
                'kamar_mandi' => 2,
                'luas_tanah' => 80,
                'luas_bangunan' => 85,
                'gambar' => 'https://images.unsplash.com/photo-1582268611958-ebfd161ef9cf?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Rumah minimalis cozy di lingkungan tenang cluster Gayungsari Indah, Surabaya Selatan. Akses jalan aspal lebar, dekat dengan kantor pemerintahan regional, Masjid Nasional Al-Akbar, dan akses tol waru. Sangat aman dan asri.',
                'fasilitas' => ['Kawasan Asri', 'Dekat Tol Waru', 'One Gate System', 'PDAM Lancar', 'Listrik 2200W'],
                'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.345261765874!2d112.72250057588387!3d-7.330921892735914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fbc7ff987ad1%3A0xe5cd6b5fa775d722!2sGayungsari%20Surabaya!5e0!3m2!1sid!2sid!4v1700000000012!5m2!1sid!2sid',
                'agen_nama' => 'Budi',
                'agen_telepon' => '6281234567892'
            ],
            [
                'id' => 16,
                'harga' => 3800000000,
                'judul' => 'Ruko 3 Lantai Commercial Area Pakuwon Mall',
                'lokasi' => 'Sambikerep, Surabaya Barat',
                'kamar_tidur' => 0,
                'kamar_mandi' => 3,
                'luas_tanah' => 90,
                'luas_bangunan' => 270,
                'gambar' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=600&q=80',
                'deskripsi' => 'Ruko komersial megah 3 lantai terletak strategis di area bisnis luar Pakuwon Mall Surabaya Barat. Parkir luas bersama, kawasan ramai padat pengunjung, sangat cocok untuk ekspansi brand F&B, perbankan, klinik kecantikan, maupun kantor.',
                'fasilitas' => ['Pinggir Jalan Raya', 'Kawasan Bisnis Elit', 'Parkir Bersama Luas', 'Listrik 6600W', 'Keamanan 24 Jam'],
                'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.734261765874!2d112.63750057588387!3d-7.270921892735914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fcf7ff987ad1%3A0xe5cd6b5fa775d711!2sPakuwon%20Mall%20Surabaya!5e0!3m2!1sid!2sid!4v1700000000013!5m2!1sid!2sid',
                'agen_nama' => 'Chelsie',
                'agen_telepon' => '6281234567891'
            ]
        ];
    }

    public function index() 
    {
        $q = $this->request->getGet('q') ?? '';
        $lokasi = $this->request->getGet('lokasi') ?? '';
        $tipe = $this->request->getGet('tipe') ?? '';
        $harga = $this->request->getGet('harga') ?? '';

        $db = \Config\Database::connect();
        $builder = $db->table('properti');

        // Auto-seeding if properti table is empty or has < 5 records
        $totalProperti = $builder->countAllResults(false);
        if ($totalProperti < 5) {
            // Clean table
            $db->table('properti')->truncate();
            
            // Insert 16 properties
            $master = $this->getMasterProperties();
            foreach ($master as $m) {
                $db->table('properti')->insert([
                    'id' => $m['id'],
                    'id_penjual' => 3, // Valid seller ID in users table
                    'judul' => $m['judul'],
                    'deskripsi' => $m['deskripsi'],
                    'harga' => $m['harga'],
                    'lokasi' => $m['lokasi'],
                    'luas_tanah' => $m['luas_tanah'],
                    'luas_bangunan' => $m['luas_bangunan'],
                    'kamar_tidur' => $m['kamar_tidur'],
                    'kamar_mandi' => $m['kamar_mandi'],
                    'gambar' => $m['gambar'],
                    'nama_agen' => $m['agen_nama'],
                    'tipe' => 'Dijual',
                    'status_publish' => 'aktif',
                    'created_at' => date('Y-m-d H:i:s')
                ]);
            }
        }

        // Build search query and filters
        $builder = $db->table('properti');
        $builder->where('status_publish', 'aktif');

        // 1. Keyword search (q)
        if (!empty($q)) {
            $builder->groupStart()
                    ->like('judul', $q)
                    ->orLike('lokasi', $q)
                    ->orLike('deskripsi', $q)
                    ->groupEnd();
        }

        // 2. Filter Lokasi
        if (!empty($lokasi)) {
            $builder->like('lokasi', $lokasi);
        }

        // 3. Filter Tipe matching against title (judul)
        if (!empty($tipe)) {
            if ($tipe === 'apartemen') {
                $builder->like('judul', 'apartemen');
            } elseif ($tipe === 'ruko') {
                $builder->like('judul', 'ruko');
            } elseif ($tipe === 'rumah') {
                $builder->notLike('judul', 'apartemen')
                        ->notLike('judul', 'ruko');
            }
        }

        // 4. Filter Harga range
        if (!empty($harga)) {
            $hargaParts = explode('-', $harga);
            if (count($hargaParts) === 2) {
                $min = (float) $hargaParts[0];
                $max = (float) $hargaParts[1];
                $builder->where('harga >=', $min)
                        ->where('harga <=', $max);
            }
        }

        $dbResults = $builder->get()->getResultArray();

        // Map DB results back to master properties to retain rich metadata
        $master = $this->getMasterProperties();
        $masterMap = [];
        foreach ($master as $m) {
            $masterMap[$m['id']] = $m;
        }

        $mappedResults = [];
        foreach ($dbResults as $row) {
            $id = $row['id'];
            
            // Check if gambar is default.jpg or relative, and use master's if available
            $gambar = $row['gambar'];
            if (($gambar === 'default.jpg' || empty($gambar)) && isset($masterMap[$id])) {
                $gambar = $masterMap[$id]['gambar'];
            }
            
            if (isset($masterMap[$id])) {
                $merged = array_merge($masterMap[$id], [
                    'id' => (int)$row['id'],
                    'judul' => $row['judul'],
                    'deskripsi' => $row['deskripsi'],
                    'harga' => (float)$row['harga'],
                    'lokasi' => $row['lokasi'],
                    'luas_tanah' => (int)$row['luas_tanah'],
                    'luas_bangunan' => (int)$row['luas_bangunan'],
                    'kamar_tidur' => (int)$row['kamar_tidur'],
                    'kamar_mandi' => (int)$row['kamar_mandi'],
                    'gambar' => $gambar,
                    'agen_nama' => $row['nama_agen'] ?: $masterMap[$id]['agen_nama'],
                ]);
                $mappedResults[] = $merged;
            } else {
                // Fallback for custom added properties from admin panel
                $mappedResults[] = [
                    'id' => (int)$row['id'],
                    'judul' => $row['judul'],
                    'deskripsi' => $row['deskripsi'] ?: 'Properti premium berlokasi strategis di Surabaya.',
                    'harga' => (float)$row['harga'],
                    'lokasi' => $row['lokasi'],
                    'luas_tanah' => (int)$row['luas_tanah'],
                    'luas_bangunan' => (int)$row['luas_bangunan'],
                    'kamar_tidur' => (int)$row['kamar_tidur'],
                    'kamar_mandi' => (int)$row['kamar_mandi'],
                    'gambar' => $gambar ?: 'default.jpg',
                    'fasilitas' => ['Siap Huni', 'Lokasi Strategis', 'SHM Ready'],
                    'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.915261765874!2d112.73850057588387!3d-7.260921892735914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7f9c7ff987ad1%3A0xe5cd6b5fa775d713!2sTegalsari%20Surabaya!5e0!3m2!1sid!2sid!4v1700000000003!5m2!1sid!2sid',
                    'agen_nama' => $row['nama_agen'] ?: 'Mangku',
                    'agen_telepon' => '6281234567890'
                ];
            }
        }

        $data['properti'] = $mappedResults;
        $data['q'] = $q;
        $data['lokasi'] = $lokasi;
        $data['tipe'] = $tipe;
        $data['harga'] = $harga;
        $data['title'] = 'Katalog Properti | GriyaGata';
        
        return view('properti_view', $data);
    }

    public function detail($id)
    {
        $db = \Config\Database::connect();
        $row = $db->table('properti')->where('id', $id)->where('status_publish', 'aktif')->get()->getRowArray();
        
        if (!$row) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Properti tidak ditemukan: ' . $id);
        }

        $master = $this->getMasterProperties();
        $masterMap = [];
        foreach ($master as $m) {
            $masterMap[$m['id']] = $m;
        }

        // Check if gambar is default.jpg or relative, and use master's if available
        $gambar = $row['gambar'];
        if (($gambar === 'default.jpg' || empty($gambar)) && isset($masterMap[$id])) {
            $gambar = $masterMap[$id]['gambar'];
        }

        if (isset($masterMap[$id])) {
            $properti = array_merge($masterMap[$id], [
                'id' => (int)$row['id'],
                'judul' => $row['judul'],
                'deskripsi' => $row['deskripsi'],
                'harga' => (float)$row['harga'],
                'lokasi' => $row['lokasi'],
                'luas_tanah' => (int)$row['luas_tanah'],
                'luas_bangunan' => (int)$row['luas_bangunan'],
                'kamar_tidur' => (int)$row['kamar_tidur'],
                'kamar_mandi' => (int)$row['kamar_mandi'],
                'gambar' => $gambar,
                'agen_nama' => $row['nama_agen'] ?: $masterMap[$id]['agen_nama'],
            ]);
        } else {
            $properti = [
                'id' => (int)$row['id'],
                'judul' => $row['judul'],
                'deskripsi' => $row['deskripsi'] ?: 'Properti premium berlokasi strategis di Surabaya.',
                'harga' => (float)$row['harga'],
                'lokasi' => $row['lokasi'],
                'luas_tanah' => (int)$row['luas_tanah'],
                'luas_bangunan' => (int)$row['luas_bangunan'],
                'kamar_tidur' => (int)$row['kamar_tidur'],
                'kamar_mandi' => (int)$row['kamar_mandi'],
                'gambar' => $gambar ?: 'default.jpg',
                'fasilitas' => ['Siap Huni', 'Lokasi Strategis', 'SHM Ready'],
                'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.915261765874!2d112.73850057588387!3d-7.260921892735914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7f9c7ff987ad1%3A0xe5cd6b5fa775d713!2sTegalsari%20Surabaya!5e0!3m2!1sid!2sid!4v1700000000003!5m2!1sid!2sid',
                'agen_nama' => $row['nama_agen'] ?: 'Mangku',
                'agen_telepon' => '6281234567890'
            ];
        }

        return view('properti_detail', ['properti' => $properti, 'title' => $properti['judul'] . ' | GriyaGata']);
    }

    public function premiumCatalog() 
    {
        $q = $this->request->getGet('q') ?? '';
        $lokasi = $this->request->getGet('lokasi') ?? '';
        $tipe = $this->request->getGet('tipe') ?? '';
        $harga = $this->request->getGet('harga') ?? '';

        $db = \Config\Database::connect();
        $builder = $db->table('properti');
        $builder->where('status_publish', 'aktif');

        // Search & Filters
        if (!empty($q)) {
            $builder->groupStart()
                    ->like('judul', $q)
                    ->orLike('lokasi', $q)
                    ->orLike('deskripsi', $q)
                    ->groupEnd();
        }
        if (!empty($lokasi)) {
            $builder->like('lokasi', $lokasi);
        }
        if (!empty($tipe)) {
            if ($tipe === 'apartemen') {
                $builder->like('judul', 'apartemen');
            } elseif ($tipe === 'ruko') {
                $builder->like('judul', 'ruko');
            } elseif ($tipe === 'rumah') {
                $builder->notLike('judul', 'apartemen')
                        ->notLike('judul', 'ruko');
            }
        }
        if (!empty($harga)) {
            $hargaParts = explode('-', $harga);
            if (count($hargaParts) === 2) {
                $min = (float) $hargaParts[0];
                $max = (float) $hargaParts[1];
                $builder->where('harga >=', $min)
                        ->where('harga <=', $max);
            }
        }

        $dbResults = $builder->get()->getResultArray();

        // Merging with master properties rich details
        $master = $this->getMasterProperties();
        $masterMap = [];
        foreach ($master as $m) {
            $masterMap[$m['id']] = $m;
        }

        $mappedResults = [];
        foreach ($dbResults as $row) {
            $id = $row['id'];
            $gambar = $row['gambar'];
            if (($gambar === 'default.jpg' || empty($gambar)) && isset($masterMap[$id])) {
                $gambar = $masterMap[$id]['gambar'];
            }
            
            if (isset($masterMap[$id])) {
                $merged = array_merge($masterMap[$id], [
                    'id' => (int)$row['id'],
                    'judul' => $row['judul'],
                    'deskripsi' => $row['deskripsi'],
                    'harga' => (float)$row['harga'],
                    'lokasi' => $row['lokasi'],
                    'luas_tanah' => (int)$row['luas_tanah'],
                    'luas_bangunan' => (int)$row['luas_bangunan'],
                    'kamar_tidur' => (int)$row['kamar_tidur'],
                    'kamar_mandi' => (int)$row['kamar_mandi'],
                    'gambar' => $gambar,
                    'agen_nama' => $row['nama_agen'] ?: $masterMap[$id]['agen_nama'],
                ]);
                $mappedResults[] = $merged;
            } else {
                $mappedResults[] = [
                    'id' => (int)$row['id'],
                    'judul' => $row['judul'],
                    'deskripsi' => $row['deskripsi'] ?: 'Properti premium berlokasi strategis di Surabaya.',
                    'harga' => (float)$row['harga'],
                    'lokasi' => $row['lokasi'],
                    'luas_tanah' => (int)$row['luas_tanah'],
                    'luas_bangunan' => (int)$row['luas_bangunan'],
                    'kamar_tidur' => (int)$row['kamar_tidur'],
                    'kamar_mandi' => (int)$row['kamar_mandi'],
                    'gambar' => $gambar ?: 'default.jpg',
                    'fasilitas' => ['Siap Huni', 'Lokasi Strategis', 'SHM Ready'],
                    'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.915261765874!2d112.73850057588387!3d-7.260921892735914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7f9c7ff987ad1%3A0xe5cd6b5fa775d713!2sTegalsari%20Surabaya!5e0!3m2!1sid!2sid!4v1700000000003!5m2!1sid!2sid',
                    'agen_nama' => $row['nama_agen'] ?: 'Mangku',
                    'agen_telepon' => '6281234567890'
                ];
            }
        }

        $data['properti'] = $mappedResults;
        $data['q'] = $q;
        $data['lokasi'] = $lokasi;
        $data['tipe'] = $tipe;
        $data['harga'] = $harga;
        $data['title'] = 'Katalog Properti Premium 👑 | GriyaGata';

        return view('premium_catalog', $data);
    }

    public function premiumDetail($id)
    {
        $db = \Config\Database::connect();
        $row = $db->table('properti')->where('id', $id)->where('status_publish', 'aktif')->get()->getRowArray();
        
        if (!$row) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Properti premium tidak ditemukan: ' . $id);
        }

        $master = $this->getMasterProperties();
        $masterMap = [];
        foreach ($master as $m) {
            $masterMap[$m['id']] = $m;
        }

        $gambar = $row['gambar'];
        if (($gambar === 'default.jpg' || empty($gambar)) && isset($masterMap[$id])) {
            $gambar = $masterMap[$id]['gambar'];
        }

        if (isset($masterMap[$id])) {
            $properti = array_merge($masterMap[$id], [
                'id' => (int)$row['id'],
                'judul' => $row['judul'],
                'deskripsi' => $row['deskripsi'],
                'harga' => (float)$row['harga'],
                'lokasi' => $row['lokasi'],
                'luas_tanah' => (int)$row['luas_tanah'],
                'luas_bangunan' => (int)$row['luas_bangunan'],
                'kamar_tidur' => (int)$row['kamar_tidur'],
                'kamar_mandi' => (int)$row['kamar_mandi'],
                'gambar' => $gambar,
                'sertifikat' => 'SHM - Sertifikat Hak Milik',
                'agen_nama' => $row['nama_agen'] ?: $masterMap[$id]['agen_nama'],
            ]);
        } else {
            $properti = [
                'id' => (int)$row['id'],
                'judul' => $row['judul'],
                'deskripsi' => $row['deskripsi'] ?: 'Properti premium berlokasi strategis di Surabaya.',
                'harga' => (float)$row['harga'],
                'lokasi' => $row['lokasi'],
                'luas_tanah' => (int)$row['luas_tanah'],
                'luas_bangunan' => (int)$row['luas_bangunan'],
                'kamar_tidur' => (int)$row['kamar_tidur'],
                'kamar_mandi' => (int)$row['kamar_mandi'],
                'gambar' => $gambar ?: 'default.jpg',
                'sertifikat' => 'SHM - Sertifikat Hak Milik',
                'fasilitas' => ['Siap Huni', 'Lokasi Strategis', 'SHM Ready'],
                'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.915261765874!2d112.73850057588387!3d-7.260921892735914!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7f9c7ff987ad1%3A0xe5cd6b5fa775d713!2sTegalsari%20Surabaya!5e0!3m2!1sid!2sid!4v1700000000003!5m2!1sid!2sid',
                'agen_nama' => $row['nama_agen'] ?: 'Mangku',
                'agen_telepon' => '6281234567890'
            ];
        }

        return view('premium_detail', ['properti' => $properti, 'title' => $properti['judul'] . ' 👑 | GriyaGata']);
    }
}