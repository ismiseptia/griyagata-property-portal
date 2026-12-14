<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pasang Iklan - GriyaGata</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .step-active { background: #3b82f6; color: white; }
        .step-completed { background: #10b981; color: white; }
        .pricing-card:hover { transform: translateY(-5px); transition: all 0.3s ease; }
        .pricing-popular { border: 2px solid #f59e0b; box-shadow: 0 0 20px rgba(245, 158, 11, 0.3); }
        .upload-area { border: 2px dashed #cbd5e1; border-radius: 8px; transition: all 0.3s ease; }
        .upload-area.dragover { border-color: #3b82f6; background: #eff6ff; }
        .countdown { font-family: monospace; font-size: 2rem; color: #dc2626; }
        .qr-code { max-width: 300px; margin: 0 auto; }
    </style>
</head>
<body class="bg-slate-50 font-sans">

    <!-- Header -->
    <header class="bg-white shadow-sm border-b">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-house-chimney text-2xl text-blue-600"></i>
                <span class="text-xl font-bold text-slate-800">GriyaGata</span>
            </div>
            <a href="<?= base_url('/') ?>" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
    </header>

    <?php if (session()->getFlashdata('success')) : ?>
    <div class="max-w-4xl mx-auto mt-6 px-4">
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4">
            <?= session()->getFlashdata('success') ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Progress Steps -->
    <div class="max-w-4xl mx-auto mt-8 px-4">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center">
                <div id="step-1" class="w-10 h-10 rounded-full bg-slate-300 text-slate-600 flex items-center justify-center font-bold step-active">1</div>
                <span class="ml-3 text-sm font-medium text-slate-700">Biodata</span>
            </div>
            <div class="flex-1 h-1 bg-slate-300 mx-4">
                <div id="progress-1" class="h-1 bg-blue-600 w-0 transition-all duration-500"></div>
            </div>
            <div class="flex items-center">
                <div id="step-2" class="w-10 h-10 rounded-full bg-slate-300 text-slate-600 flex items-center justify-center font-bold">2</div>
                <span class="ml-3 text-sm font-medium text-slate-700">Paket</span>
            </div>
            <div class="flex-1 h-1 bg-slate-300 mx-4">
                <div id="progress-2" class="h-1 bg-blue-600 w-0 transition-all duration-500"></div>
            </div>
            <div class="flex items-center">
                <div id="step-3" class="w-10 h-10 rounded-full bg-slate-300 text-slate-600 flex items-center justify-center font-bold">3</div>
                <span class="ml-3 text-sm font-medium text-slate-700">Pembayaran</span>
            </div>
            <div class="flex-1 h-1 bg-slate-300 mx-4">
                <div id="progress-3" class="h-1 bg-blue-600 w-0 transition-all duration-500"></div>
            </div>
            <div class="flex items-center">
                <div id="step-4" class="w-10 h-10 rounded-full bg-slate-300 text-slate-600 flex items-center justify-center font-bold">4</div>
                <span class="ml-3 text-sm font-medium text-slate-700">Upload</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 pb-16">

        <!-- Step 1: Biodata -->
        <div id="step1" class="step-content">
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <h2 class="text-2xl font-bold text-slate-800 mb-6">Informasi Pengiklan</h2>
                <form id="biodata-form" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap *</label>
                            <input type="text" id="nama" placeholder="Masukkan nama lengkap" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Email *</label>
                            <input type="email" id="email" placeholder="nama@email.com" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Nomor Telepon *</label>
                            <div class="flex">
                                <span class="inline-flex items-center px-3 py-3 border border-r-0 border-slate-300 bg-slate-50 text-slate-500 text-sm rounded-l-xl">+62</span>
                                <input type="tel" id="telepon" placeholder="81234567890" class="flex-1 px-4 py-3 border border-slate-300 rounded-r-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Domisili *</label>
                            <input type="text" id="domisili" placeholder="Kota, Provinsi" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <input type="checkbox" id="syarat" class="mt-1 w-4 h-4 text-blue-600 bg-slate-100 border-slate-300 rounded focus:ring-blue-500" required>
                        <label for="syarat" class="text-sm text-slate-600">
                            Saya menyetujui <a href="#" class="text-blue-600 hover:underline">Syarat dan Ketentuan</a> serta <a href="#" class="text-blue-600 hover:underline">Kebijakan Privasi</a> GriyaGata
                        </label>
                    </div>
                    <div class="flex justify-end">
                        <button type="button" id="next-step1" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-semibold hover:bg-blue-700 transition disabled:bg-slate-400 disabled:cursor-not-allowed" disabled>Selanjutnya</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Step 2: Paket -->
        <div id="step2" class="step-content hidden">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-slate-800 mb-4">Pilih Paket Berlangganan</h2>
                <p class="text-slate-600">Pilih paket yang sesuai dengan kebutuhan Anda</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Silver -->
                <div class="pricing-card bg-white rounded-2xl shadow-lg p-8 border border-slate-200">
                    <div class="text-center mb-6">
                        <h3 class="text-xl font-bold text-slate-800 mb-2">Silver +</h3>
                        <div class="text-3xl font-black text-slate-800 mb-1">Rp2.000.000</div>
                        <div class="text-sm text-slate-500">per paket</div>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center text-sm text-slate-600"><i class="fa-solid fa-check text-green-500 mr-3"></i>150 Kuota Iklan</li>
                        <li class="flex items-center text-sm text-slate-600"><i class="fa-solid fa-check text-green-500 mr-3"></i>FREEkredit 200</li>
                        <li class="flex items-center text-sm text-slate-600"><i class="fa-solid fa-check text-green-500 mr-3"></i>Masa Aktif 60 Hari</li>
                        <li class="flex items-center text-sm text-slate-600"><i class="fa-solid fa-x text-red-500 mr-3"></i>Tanpa Fitur Premium</li>
                    </ul>
                    <button class="w-full bg-slate-600 text-white py-3 rounded-xl font-semibold hover:bg-slate-700 transition paket-btn" data-paket="silver" data-harga="2000000">Pilih Paket</button>
                </div>

                <!-- Gold -->
                <div class="pricing-card bg-white rounded-2xl shadow-lg p-8 border-2 border-yellow-400 pricing-popular relative">
                    <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                        <span class="bg-yellow-400 text-yellow-900 px-4 py-1 rounded-full text-sm font-bold">Most Popular</span>
                    </div>
                    <div class="text-center mb-6">
                        <h3 class="text-xl font-bold text-slate-800 mb-2">Gold</h3>
                        <div class="text-3xl font-black text-slate-800 mb-1">Rp6.000.000</div>
                        <div class="text-sm text-slate-500">per paket</div>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center text-sm text-slate-600"><i class="fa-solid fa-check text-green-500 mr-3"></i>300 Kuota Iklan</li>
                        <li class="flex items-center text-sm text-slate-600"><i class="fa-solid fa-check text-green-500 mr-3"></i>FREEkredit 350</li>
                        <li class="flex items-center text-sm text-slate-600"><i class="fa-solid fa-check text-green-500 mr-3"></i>Masa Aktif 90 Hari</li>
                        <li class="flex items-center text-sm text-slate-600"><i class="fa-solid fa-check text-green-500 mr-3"></i>Fitur Premium</li>
                    </ul>
                    <button class="w-full bg-yellow-500 text-white py-3 rounded-xl font-semibold hover:bg-yellow-600 transition paket-btn" data-paket="gold" data-harga="6000000">Pilih Paket</button>
                </div>

                <!-- Platinum -->
                <div class="pricing-card bg-white rounded-2xl shadow-lg p-8 border border-slate-200">
                    <div class="text-center mb-6">
                        <h3 class="text-xl font-bold text-slate-800 mb-2">Platinum</h3>
                        <div class="text-3xl font-black text-slate-800 mb-1">Rp8.000.000</div>
                        <div class="text-sm text-slate-500">per paket</div>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center text-sm text-slate-600"><i class="fa-solid fa-check text-green-500 mr-3"></i>600 Kuota Iklan</li>
                        <li class="flex items-center text-sm text-slate-600"><i class="fa-solid fa-check text-green-500 mr-3"></i>FREEkredit 600</li>
                        <li class="flex items-center text-sm text-slate-600"><i class="fa-solid fa-check text-green-500 mr-3"></i>Masa Aktif 180 Hari</li>
                        <li class="flex items-center text-sm text-slate-600"><i class="fa-solid fa-check text-green-500 mr-3"></i>Semua Fitur Premium</li>
                    </ul>
                    <button class="w-full bg-slate-600 text-white py-3 rounded-xl font-semibold hover:bg-slate-700 transition paket-btn" data-paket="platinum" data-harga="8000000">Pilih Paket</button>
                </div>
            </div>
            <div class="text-center mt-8">
                <button id="next-step2" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-semibold hover:bg-blue-700 transition hidden">Lanjut ke Checkout</button>
            </div>
        </div>

        <!-- Step 3: Checkout -->
        <div id="step3" class="step-content hidden">
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <h2 class="text-2xl font-bold text-slate-800 mb-6">Checkout & Pembayaran</h2>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-800 mb-4">Ringkasan Pesanan</h3>
                        <div class="bg-slate-50 rounded-xl p-6">
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-slate-600">Paket:</span>
                                <span id="paket-summary" class="font-semibold text-slate-800">Gold</span>
                            </div>
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-slate-600">Harga:</span>
                                <span id="harga-summary" class="font-semibold text-slate-800">Rp2.000.000</span>
                            </div>
                            <hr class="my-4">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-semibold text-slate-800">Total:</span>
                                <span id="total-summary" class="text-lg font-bold text-blue-600">Rp2.000.000</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-8 lg:mt-0 lg:col-span-2">
                        <button id="bayar-btn" class="bg-green-600 text-white px-8 py-4 rounded-xl font-semibold hover:bg-green-700 transition text-lg">Bayar Sekarang</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 4: Upload -->
        <div id="step4" class="step-content hidden">
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <h2 class="text-2xl font-bold text-slate-800 mb-6">Upload Data Properti</h2>
                <form id="upload-form" action="<?= base_url('pasang-iklan/submit') ?>" method="POST" enctype="multipart/form-data" class="space-y-8">
                    <?= csrf_field() ?>
                    <input type="hidden" name="package" id="package-input" value="">
                    <input type="hidden" name="amount" id="amount-input" value="">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Judul Properti *</label>
                            <input type="text" name="title" placeholder="Rumah Minimalis 2 Lantai" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Harga Rumah *</label>
                            <input type="number" name="price" placeholder="500000000" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Lokasi *</label>
                        <input type="text" name="location" placeholder="Jl. Sudirman No. 123, Surabaya" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi</label>
                        <textarea name="description" rows="4" placeholder="Deskripsikan properti Anda..." class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"></textarea>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Kamar Tidur</label>
                            <input type="number" name="bedrooms" placeholder="3" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Kamar Mandi</label>
                            <input type="number" name="bathrooms" placeholder="2" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Luas Tanah (m²)</label>
                            <input type="number" name="land_area" placeholder="200" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Luas Bangunan (m²)</label>
                            <input type="number" name="building_area" placeholder="150" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Jenis Sertifikat</label>
                        <select name="certificate_type" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            <option value="">Pilih jenis sertifikat</option>
                            <option value="shm">SHM - Sertifikat Hak Milik</option>
                            <option value="shgb">SHGB - Sertifikat Hak Guna Bangunan</option>
                            <option value="hpp">HPP - Hak Pakai</option>
                        </select>
                    </div>

                    <!-- Upload Foto -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Foto Properti *</label>
                        <div class="upload-area p-8 text-center cursor-pointer" id="foto-upload">
                            <i class="fa-solid fa-cloud-upload-alt text-4xl text-slate-400 mb-4"></i>
                            <p class="text-slate-600 mb-2">Drag & drop foto properti di sini atau klik untuk memilih</p>
                            <p class="text-sm text-slate-500">Format: JPG, PNG, maksimal 5MB per file</p>
                            <input type="file" id="foto-input" name="property_photos[]" multiple accept="image/*" class="hidden">
                        </div>
                        <div id="foto-preview" class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4"></div>
                    </div>

                    <!-- Upload Identitas -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Identitas Pemilik (KTP) *</label>
                        <div class="upload-area p-6 text-center cursor-pointer" id="ktp-upload">
                            <i class="fa-solid fa-id-card text-3xl text-slate-400 mb-3"></i>
                            <p class="text-slate-600 mb-2">Upload KTP pemilik properti</p>
                            <p class="text-sm text-slate-500">Format: JPG, PNG, maksimal 2MB</p>
                            <input type="file" id="ktp-input" name="ktp_photo" accept="image/*" class="hidden">
                        </div>
                        <div id="ktp-preview" class="mt-4"></div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-green-600 text-white px-8 py-3 rounded-xl font-semibold hover:bg-green-700 transition">Publikasikan Iklan</button>
                    </div>
                </form>
            </div>
        </div>

    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            let currentStep = 1;
            let selectedPaket = null;
            let selectedPrice = 0;
            let countdownInterval = null;

            function getQueryParam(name) {
                const params = new URLSearchParams(window.location.search);
                return params.get(name);
            }

            const initialStepParam = parseInt(getQueryParam('step'));
            const initialPackage = getQueryParam('package');
            const initialAmount = parseInt(getQueryParam('amount'));

            if (initialPackage) {
                selectedPaket = initialPackage;
                selectedPrice = initialAmount || 0;
                $('#paket-summary').text(initialPackage.charAt(0).toUpperCase() + initialPackage.slice(1));
                $('#harga-summary').text('Rp' + (selectedPrice || 0).toLocaleString());
                $('#total-summary').text('Rp' + (selectedPrice || 0).toLocaleString());
            }

            if (initialStepParam >= 1 && initialStepParam <= 4) {
                currentStep = initialStepParam;
            }

            // Step Navigation
            function showStep(step) {
                $('.step-content').addClass('hidden');
                $('#step' + step).removeClass('hidden');
                updateProgress(step);
            }

            function updateProgress(step) {
                for (let i = 1; i <= 4; i++) {
                    if (i < step) {
                        $('#step-' + i).addClass('step-completed').removeClass('step-active');
                    } else if (i === step) {
                        $('#step-' + i).addClass('step-active').removeClass('step-completed');
                    } else {
                        $('#step-' + i).removeClass('step-active step-completed');
                    }
                }
                $('#progress-' + (step - 1)).css('width', '100%');
            }

            // Biodata Validation
            $('#biodata-form input, #biodata-form input[type="checkbox"]').on('input change', function() {
                const nama = $('#nama').val().trim();
                const email = $('#email').val().trim();
                const telepon = $('#telepon').val().trim();
                const domisili = $('#domisili').val().trim();
                const syarat = $('#syarat').is(':checked');

                $('#next-step1').prop('disabled', !(nama && email && telepon && domisili && syarat));
            });

            $('#next-step1').click(function() {
                currentStep = 2;
                showStep(2);
            });

            // Paket Selection
            $('.paket-btn').click(function() {
                $('.paket-btn').removeClass('bg-blue-600').addClass('bg-slate-600');
                $(this).removeClass('bg-slate-600').addClass('bg-blue-600');
                selectedPaket = $(this).data('paket');
                const harga = $(this).data('harga');
                selectedPrice = harga;

                $('#paket-summary').text(selectedPaket.charAt(0).toUpperCase() + selectedPaket.slice(1));
                $('#harga-summary').text('Rp' + harga.toLocaleString());
                $('#total-summary').text('Rp' + harga.toLocaleString());

                $('#next-step2').removeClass('hidden');
            });

            $('#next-step2').click(function() {
                currentStep = 3;
                showStep(3);
            });

            if (currentStep !== 1) {
                showStep(currentStep);
            }

            // Payment
            $('#bayar-btn').click(function() {
                if (!selectedPaket || selectedPrice <= 0) {
                    alert('Pilih paket terlebih dahulu.');
                    return;
                }

                $('#package-input').val(selectedPaket);
                $('#amount-input').val(selectedPrice);

                const url = '<?= base_url('payment') ?>?package=' + encodeURIComponent(selectedPaket) + '&amount=' + selectedPrice;
                window.location.href = url;
            });

            function startCountdown() {
                let timeLeft = 15 * 60; // 15 minutes
                countdownInterval = setInterval(function() {
                    const minutes = Math.floor(timeLeft / 60);
                    const seconds = timeLeft % 60;
                    $('#countdown').text(minutes.toString().padStart(2, '0') + ':' + seconds.toString().padStart(2, '0'));
                    timeLeft--;

                    if (timeLeft < 0) {
                        clearInterval(countdownInterval);
                        $('#status').text('Waktu pembayaran habis').css('color', '#dc2626');
                        $('#sudah-bayar-btn').prop('disabled', true);
                    }
                }, 1000);
            }

            $('#sudah-bayar-btn').click(function() {
                clearInterval(countdownInterval);
                $('#status').text('Memverifikasi pembayaran...').css('color', '#f59e0b');
                $(this).prop('disabled', true);

                // Simulate verification
                setTimeout(function() {
                    $('#status').text('Pembayaran Berhasil!').css('color', '#10b981');
                    setTimeout(function() {
                        currentStep = 4;
                        showStep(4);
                    }, 2000);
                }, 3000);
            });

            // File Upload
            function setupUpload(uploadArea, inputId, previewId, multiple = false) {
                $(uploadArea).on('click', function() {
                    $(inputId).click();
                });

                $(inputId).on('change', function() {
                    handleFiles(this.files, previewId, multiple);
                });

                $(uploadArea).on('dragover', function(e) {
                    e.preventDefault();
                    $(this).addClass('dragover');
                });

                $(uploadArea).on('dragleave', function(e) {
                    e.preventDefault();
                    $(this).removeClass('dragover');
                });

                $(uploadArea).on('drop', function(e) {
                    e.preventDefault();
                    $(this).removeClass('dragover');
                    handleFiles(e.originalEvent.dataTransfer.files, previewId, multiple);
                });
            }

            function handleFiles(files, previewId, multiple) {
                $(previewId).empty();
                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const img = $('<img>').attr('src', e.target.result).addClass('w-full h-24 object-cover rounded-lg');
                            $(previewId).append(img);
                        };
                        reader.readAsDataURL(file);
                    }
                }
            }

            setupUpload('#foto-upload', '#foto-input', '#foto-preview', true);
            setupUpload('#ktp-upload', '#ktp-input', '#ktp-preview', false);

            // Form Submission
            $('#upload-form').on('submit', function() {
                $('#package-input').val(selectedPaket);
                $('#amount-input').val(selectedPrice);
            });
        });
    </script>
</body>
</html>