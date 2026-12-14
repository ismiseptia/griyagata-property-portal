<?php
$request = \Config\Services::request();
$hargaParam = $request->getGet('harga');
$judulParam = $request->getGet('judul');

// Formatting default price if present
$defaultHargaText = "800.000.000";
if (!empty($hargaParam)) {
    $defaultHargaText = number_format((float)$hargaParam, 0, ',', '.');
}
$defaultJudul = !empty($judulParam) ? esc($judulParam) : "Properti Pilihan";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KPR Berjenjang Pro | GriyaGata</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .bg-custom-blue { background-color: #1a438d; }
        .text-custom-blue { color: #1a438d; }
        .text-custom-red { color: #8a0000; }
        .bg-custom-red { background-color: #8a0000; }
        
        input[type=range] { -webkit-appearance: none; background: transparent; }
        input[type=range]::-webkit-slider-thumb { -webkit-appearance: none; height: 18px; width: 18px; border-radius: 50%; background: #ffffff; border: 2px solid #1a438d; cursor: pointer; margin-top: -6px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        input[type=range]::-webkit-slider-runnable-track { width: 100%; height: 6px; cursor: pointer; background: #e2e8f0; border-radius: 4px; }
    </style>
</head>
<body>

<nav class="bg-custom-blue text-white sticky top-0 z-40 shadow-md">
    <div class="max-w-7xl mx-auto px-4 flex items-center h-16">
        
        <a href="<?= base_url() ?>" class="flex items-center gap-2 mr-10 hover:opacity-80 transition-opacity">
            <div class="bg-white p-1 rounded-lg">
                <i class="fa-solid fa-house text-custom-blue"></i>
            </div>
            <span class="font-extrabold text-2xl tracking-tighter">GriyaGata</span>
        </a>
    </div>
</nav>    


    <main class="max-w-7xl mx-auto px-4 py-10">
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-gray-800">Simulasi KPR</h1>
            <p class="text-gray-500">Hitung estimasi cicilan bulanan KPR Anda dengan mudah dan cepat.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <div class="lg:col-span-5 bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-gray-200">
                <h2 class="text-xl font-bold text-gray-800 mb-6">Isi Rencana KPR</h2>

                <input type="hidden" id="hidden_judul" value="<?= $defaultJudul ?>">

                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Pilih Bank Partner <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <i class="fa-solid fa-building-columns absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <select id="select_bank" class="w-full pl-11 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-100 outline-none font-bold text-gray-800 text-sm appearance-none cursor-pointer">
                            <option value="cimb">Bank CIMB Niaga</option>
                            <option value="mandiri">Bank Mandiri</option>
                            <option value="bca">Bank BCA</option>
                            <option value="bri">Bank BRI</option>
                            <option value="bni">Bank BNI</option>
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Harga Properti <span class="text-red-500">*</span></label>
                    <div class="flex border border-gray-300 rounded-lg overflow-hidden focus-within:ring-2 focus-within:ring-blue-100 transition-all">
                        <span class="bg-gray-50 px-4 py-3 text-gray-500 font-bold">Rp</span>
                        <input type="text" id="input_harga" value="<?= $defaultHargaText ?>" class="w-full px-4 py-3 focus:outline-none font-bold text-gray-800 text-lg">
                    </div>
                </div>

                <div class="mb-6">
                    <div class="flex justify-between mb-2">
                        <label class="text-xs font-bold text-gray-500 uppercase">Uang Muka (DP)</label>
                        <span class="text-xs font-bold text-blue-600" id="label_dp_persen">20%</span>
                    </div>
                    <div class="flex gap-2 mb-3">
                        <div class="w-24 border border-gray-300 rounded-lg p-2 text-center bg-gray-50 text-gray-400 font-bold" id="label_dp_persen_display">20%</div>
                        <div class="flex-1 flex border border-gray-300 rounded-lg overflow-hidden">
                            <span class="bg-gray-50 px-3 py-2 text-gray-400 font-bold border-r">Rp</span>
                            <input type="text" id="input_dp_nominal" value="160.000.000" class="w-full px-3 py-2 focus:outline-none font-bold text-gray-600 bg-gray-50" readonly>
                        </div>
                    </div>
                    <input type="range" id="slider_dp" min="0" max="90" value="20" class="w-full">
                </div>

                <div class="mb-6">
                    <div class="flex justify-between items-center mb-3">
                        <label class="block text-xs font-bold text-gray-500 uppercase">Jumlah Tahapan Bunga</label>
                        <div class="flex items-center gap-3 bg-gray-100 px-3 py-1 rounded-full">
                            <button id="kurang_tahap" class="text-blue-800 hover:scale-125 transition"><i class="fa-solid fa-circle-minus"></i></button>
                            <span id="jml_tahap_label" class="font-bold text-sm text-gray-800 w-4 text-center">5</span>
                            <button id="tambah_tahap" class="text-blue-800 hover:scale-125 transition"><i class="fa-solid fa-circle-plus"></i></button>
                        </div>
                    </div>
                    <div id="tahapan_container" class="space-y-3 max-h-[300px] overflow-y-auto pr-2"></div>
                </div>

                <div class="mb-8">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Jangka Waktu KPR (Tenor)</label>
                    <div class="flex items-center gap-4">
                        <input type="range" id="slider_tenor" min="5" max="30" value="20" class="flex-1">
                        <div class="w-24 border-2 border-blue-800 rounded-lg p-2 text-center font-black text-blue-800 bg-blue-50" id="label_tenor">20 Thn</div>
                    </div>
                </div>

                <button id="btn_hitung" class="w-full bg-custom-blue hover:bg-blue-900 text-white font-black py-4 rounded-xl transition-all shadow-lg active:scale-95">
                    Simulasikan
                </button>
            </div>

            <div class="lg:col-span-7">
                <div id="kpr_results_card" class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                    <div id="hasil_header" class="bg-custom-red p-6 text-white flex justify-between items-center transition-all duration-300">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-inner">
                                <i id="hasil_bank_icon" class="fa-solid fa-building-columns text-custom-red text-xl"></i>
                            </div>
                            <div>
                                <h3 id="hasil_bank_name" class="font-bold text-lg leading-tight">Bank CIMB Niaga</h3>
                                <p id="hasil_program_name" class="text-xs opacity-80">KPR CIMB Niaga Primary Fixed Berjenjang</p>
                            </div>
                        </div>
                        <span class="bg-green-500 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest">Mudah & Cepat</span>
                    </div>

                    <div class="p-6 md:p-8">
                        <div class="flex gap-8 border-b mb-8 text-sm">
                            <button class="pb-3 border-b-2 border-custom-red font-bold text-custom-red uppercase tracking-widest">Angsuran</button>
                            <button class="pb-3 text-gray-400 font-bold hover:text-gray-600 transition uppercase tracking-widest">Insight</button>
                        </div>

                        <h4 class="text-center font-bold text-gray-800 mb-6 uppercase tracking-widest text-xs">Angsuran/bulan Berjenjang</h4>
                        
                        <div id="hasil_list_container" class="space-y-4 mb-8">
                            <div class="text-center py-10 text-gray-400">
                                <i class="fa-solid fa-calculator text-4xl mb-3 opacity-20"></i>
                                <p class="text-sm font-medium">Klik tombol simulasikan untuk melihat hasil</p>
                            </div>
                        </div>

                        <div id="action_buttons" class="hidden flex-col md:flex-row gap-4 mb-10">
                            <a id="btn_tanya_kpr" target="_blank" class="flex-1 bg-custom-red text-white font-black py-4 rounded-xl hover:opacity-90 transition-all flex items-center justify-center gap-3 shadow-lg cursor-pointer">
                                <i class="fa-brands fa-whatsapp text-xl"></i> Tanya KPR
                            </a>
                            <button id="btn_download_tabel" class="flex-1 border-2 border-custom-red text-custom-red font-black py-4 rounded-xl hover:bg-red-50 transition-all flex items-center justify-center gap-3">
                                <i class="fa-solid fa-download"></i> Download Tabel
                            </button>
                        </div>

                        <div class="border-t pt-8">
                            <div class="flex justify-between items-center mb-6">
                                <h5 class="font-bold text-gray-800 text-sm">Estimasi Pembayaran Pertama</h5>
                                <span class="text-2xl font-black text-custom-red" id="total_awal">Rp 0</span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                                <div class="bg-gray-50 p-4 rounded-xl flex justify-between items-center border border-gray-100">
                                    <span class="text-gray-500 font-medium">Uang Muka (DP)</span>
                                    <span class="font-bold text-gray-800" id="det_dp">Rp 0</span>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-xl flex justify-between items-center border border-gray-100">
                                    <span class="text-gray-500 font-medium">Angsuran 1</span>
                                    <span class="font-bold text-gray-800" id="det_angsuran">Rp 0</span>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-xl flex justify-between items-center border border-gray-100 md:col-span-2">
                                    <div class="flex items-center gap-1">
                                        <span class="text-gray-500 font-medium">Estimasi Biaya Lainnya</span>
                                        <i class="fa-solid fa-circle-info text-[10px] text-gray-300"></i>
                                    </div>
                                    <span class="font-bold text-gray-800" id="det_biaya">Rp 0</span>
                                </div>
                            </div>
                            <p class="text-[10px] text-gray-400 mt-4 leading-relaxed">
                                *Disclaimer: Hasil di atas merupakan angka estimasi. Suku bunga dan ketentuan riil mengikuti kebijakan bank terkait. Biaya lainnya diasumsikan sekitar 5% dari harga properti.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="modal_form" class="fixed inset-0 bg-black/70 z-[100] hidden flex items-center justify-center p-4 transition-all duration-300 backdrop-blur-sm">
        <div class="bg-white rounded-3xl w-full max-w-md overflow-hidden transform scale-95 transition-all duration-300 shadow-2xl" id="modal_content">
            <div class="p-6 border-b flex justify-between items-center">
                <h3 id="modal_title" class="font-extrabold text-xl text-gray-800">Tanya KPR</h3>
                <button id="close_modal" class="w-8 h-8 flex items-center justify-center bg-gray-100 rounded-full text-gray-500 hover:text-gray-800 transition">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="p-8 space-y-5">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" id="modal_input_nama" placeholder="Contoh: Dara" class="w-full border-2 border-gray-100 rounded-xl px-4 py-3 focus:border-blue-600 outline-none font-bold text-gray-700 transition-all">
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Nomor Telepon <span class="text-red-500">*</span></label>
                    <div class="flex border-2 border-gray-100 rounded-xl overflow-hidden focus-within:border-blue-600 transition-all">
                        <span class="bg-gray-50 px-4 py-3 text-gray-400 font-bold border-r">+62</span>
                        <input type="tel" id="modal_input_telp" placeholder="812345678" class="w-full px-4 py-3 outline-none font-bold text-gray-700">
                    </div>
                </div>

                <div class="flex gap-3 items-start text-[11px] text-gray-500 bg-blue-50 p-3 rounded-xl border border-blue-100">
                    <input type="checkbox" id="check_privasi" class="mt-1 w-4 h-4 rounded text-blue-600 focus:ring-blue-500">
                    <label for="check_privasi" class="leading-tight">Saya setuju dengan <b>Kebijakan Privasi GriyaGata</b> serta memberikan otorisasi kepada partner bank.</label>
                </div>

                <button id="btn_lanjut" class="w-full bg-gray-200 text-gray-400 font-black py-4 rounded-xl cursor-not-allowed transition-all shadow-md" disabled>Lanjut</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const resultList = document.getElementById('hasil_list_container');
            const tahapanContainer = document.getElementById('tahapan_container');
            const actionButtons = document.getElementById('action_buttons');
            const selectBank = document.getElementById('select_bank');
            
            let isSimulated = false; 
            let actionType = ''; 
            let dataSimulasiTeks = ''; 

            const bankPresets = {
                cimb: {
                    name: 'Bank CIMB Niaga',
                    program: 'KPR CIMB Niaga Primary Fixed Berjenjang',
                    themeClass: 'bg-custom-red',
                    accentColor: '#8a0000',
                    tahapan: [
                        { rate: 4.75, tenor: 1 }, 
                        { rate: 6.75, tenor: 2 }, 
                        { rate: 8.75, tenor: 3 }, 
                        { rate: 10.75, tenor: 4 }, 
                        { rate: 13.5, tenor: 10 }
                    ]
                },
                mandiri: {
                    name: 'Bank Mandiri',
                    program: 'KPR Mandiri Multiguna Fixed Berjenjang',
                    themeClass: 'bg-[#0F3073]',
                    accentColor: '#0F3073',
                    tahapan: [
                        { rate: 3.99, tenor: 3 },
                        { rate: 7.99, tenor: 3 },
                        { rate: 9.99, tenor: 4 },
                        { rate: 12.49, tenor: 10 }
                    ]
                },
                bca: {
                    name: 'Bank BCA',
                    program: 'KPR BCA Fix & Cap Berjenjang Eksklusif',
                    themeClass: 'bg-[#0056A3]',
                    accentColor: '#0056A3',
                    tahapan: [
                        { rate: 3.75, tenor: 2 },
                        { rate: 6.75, tenor: 3 },
                        { rate: 8.75, tenor: 3 },
                        { rate: 11.00, tenor: 12 }
                    ]
                },
                bri: {
                    name: 'Bank BRI',
                    program: 'KPR BRI Fasilitas Bunga Berjenjang Rupiah',
                    themeClass: 'bg-[#004B87]',
                    accentColor: '#004B87',
                    tahapan: [
                        { rate: 4.25, tenor: 2 },
                        { rate: 6.50, tenor: 2 },
                        { rate: 8.99, tenor: 3 },
                        { rate: 12.00, tenor: 13 }
                    ]
                },
                bni: {
                    name: 'Bank BNI',
                    program: 'KPR BNI Griya Bunga Berjenjang VIP',
                    themeClass: 'bg-[#00828A]',
                    accentColor: '#00828A',
                    tahapan: [
                        { rate: 4.50, tenor: 2 },
                        { rate: 7.50, tenor: 3 },
                        { rate: 9.50, tenor: 5 },
                        { rate: 12.99, tenor: 10 }
                    ]
                }
            };

            let tahapanData = JSON.parse(JSON.stringify(bankPresets.cimb.tahapan));

            function applyBankPreset(key) {
                const preset = bankPresets[key];
                tahapanData = JSON.parse(JSON.stringify(preset.tahapan));
                
                // Update header background
                const header = document.getElementById('hasil_header');
                header.className = header.className.replace(/\bbg-\S+/g, '');
                header.classList.add(preset.themeClass);
                
                // Update text elements
                document.getElementById('hasil_bank_name').innerText = preset.name;
                document.getElementById('hasil_program_name').innerText = preset.program;
                
                // Update icon color & total text color
                const icon = document.getElementById('hasil_bank_icon');
                icon.style.color = preset.accentColor;
                document.getElementById('total_awal').style.color = preset.accentColor;

                // Update Tanya KPR button bg
                const btnTanya = document.getElementById('btn_tanya_kpr');
                btnTanya.style.backgroundColor = preset.accentColor;

                // Update Download border & text
                const btnDownload = document.getElementById('btn_download_tabel');
                btnDownload.style.borderColor = preset.accentColor;
                btnDownload.style.color = preset.accentColor;

                renderTahapan();
                if(isSimulated) hitung();
            }

            selectBank.onchange = (e) => {
                applyBankPreset(e.target.value);
            };

            function renderTahapan() {
                tahapanContainer.innerHTML = '';
                document.getElementById('jml_tahap_label').innerText = tahapanData.length;
                tahapanData.forEach((t, i) => {
                    const div = document.createElement('div');
                    div.className = "flex items-center gap-3 bg-white p-3 rounded-xl border border-gray-100 shadow-sm";
                    div.innerHTML = `
                        <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center font-black text-blue-800 text-xs">${i+1}</div>
                        <div class="flex-1">
                            <p class="text-[9px] font-bold text-gray-400 uppercase">Bunga (%)</p>
                            <input type="number" step="0.01" value="${t.rate}" class="w-full font-bold text-gray-800 outline-none rate-input" data-idx="${i}">
                        </div>
                        <div class="flex-1 border-l pl-3">
                            <p class="text-[9px] font-bold text-gray-400 uppercase">Tenor (Thn)</p>
                            <input type="number" value="${t.tenor}" class="w-full font-bold text-gray-800 outline-none tenor-input" data-idx="${i}">
                        </div>
                    `;
                    tahapanContainer.appendChild(div);
                });

                document.querySelectorAll('.rate-input').forEach(el => el.onchange = (e) => {
                    tahapanData[e.target.dataset.idx].rate = parseFloat(e.target.value) || 0;
                    if(isSimulated) hitung();
                });
                document.querySelectorAll('.tenor-input').forEach(el => el.onchange = (e) => {
                    tahapanData[e.target.dataset.idx].tenor = parseInt(e.target.value) || 0;
                    if(isSimulated) hitung();
                });
            }

            function formatIDR(v) { return "Rp " + Math.round(v).toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."); }

            function updateDPAwal() {
                const harga = parseInt(document.getElementById('input_harga').value.replace(/\./g, '')) || 0;
                const dpPersen = parseInt(document.getElementById('slider_dp').value);
                const dpNominal = harga * (dpPersen / 100);
                document.getElementById('input_dp_nominal').value = formatIDR(dpNominal).replace('Rp ', '');
                document.getElementById('label_dp_persen').innerText = dpPersen + '%';
                document.getElementById('label_dp_persen_display').innerText = dpPersen + '%';
            }

            function hitung() {
                isSimulated = true;
                actionButtons.classList.remove('hidden');
                actionButtons.classList.add('flex');
                
                const hargaText = document.getElementById('input_harga').value;
                const harga = parseInt(hargaText.replace(/\./g, '')) || 0;
                const dpPersen = parseInt(document.getElementById('slider_dp').value);
                const dpNominal = harga * (dpPersen / 100);
                let sisaPokok = harga - dpNominal;
                const totalTenorTahun = parseInt(document.getElementById('slider_tenor').value);
                
                resultList.innerHTML = '';
                let sisaBulan = totalTenorTahun * 12;
                let angsuran1 = 0;

                const bankPreset = bankPresets[selectBank.value];

                tahapanData.forEach((t, i) => {
                    if (sisaBulan <= 0) return;
                    let bungaBulan = (t.rate / 100) / 12;
                    let pmt = (sisaPokok * bungaBulan) / (1 - Math.pow(1 + bungaBulan, -sisaBulan));
                    if(i === 0) angsuran1 = pmt;
                    let tenorTahapBulan = Math.min(t.tenor * 12, sisaBulan);
                    for(let m = 0; m < tenorTahapBulan; m++) {
                        sisaPokok -= (pmt - (sisaPokok * bungaBulan));
                    }
                    sisaBulan -= tenorTahapBulan;
                    
                    const row = document.createElement('div');
                    row.className = "flex justify-between items-center p-4 bg-gray-50 border-l-4 rounded-r-xl shadow-sm";
                    row.style.borderLeftColor = bankPreset.accentColor;
                    
                    row.innerHTML = `
                        <div>
                            <p class="text-[9px] font-bold text-gray-400 uppercase">Tahap ${i+1}</p>
                            <p class="text-sm font-bold text-gray-700">Bunga ${t.rate}% (${t.tenor} Thn)</p>
                        </div>
                        <div class="text-lg font-black" style="color: ${bankPreset.accentColor}">${formatIDR(pmt)}</div>
                    `;
                    resultList.appendChild(row);
                });

                const biayaLain = harga * 0.05;
                document.getElementById('total_awal').innerText = formatIDR(dpNominal + angsuran1 + biayaLain);
                document.getElementById('det_dp').innerText = formatIDR(dpNominal);
                document.getElementById('det_angsuran').innerText = formatIDR(angsuran1);
                document.getElementById('det_biaya').innerText = formatIDR(biayaLain);

                // Build WhatsApp Admin Message
                const namaProperti = document.getElementById('hidden_judul').value || 'Properti Pilihan';
                const selectedBankText = selectBank.options[selectBank.selectedIndex].text;
                
                let detailsTeks = `Halo Admin GriyaGata, saya ingin bertanya lebih lanjut mengenai simulasi KPR untuk properti *${namaProperti}*.\n\nBerikut rincian simulasi saya:\n`;
                detailsTeks += `- *Harga Properti*: ${formatIDR(harga)}\n`;
                detailsTeks += `- *Uang Muka (DP)*: ${dpPersen}% (${formatIDR(dpNominal)})\n`;
                detailsTeks += `- *Jumlah Pinjaman*: ${formatIDR(harga - dpNominal)}\n`;
                detailsTeks += `- *Tenor*: ${totalTenorTahun} Tahun\n`;
                detailsTeks += `- *Bank Pilihan*: ${selectedBankText}\n\n`;
                detailsTeks += `*Tahapan Angsuran Berjenjang*:\n`;
                
                let sisaBulanTeks = totalTenorTahun * 12;
                let sisaPokokTeks = harga - dpNominal;
                tahapanData.forEach((t, i) => {
                    if (sisaBulanTeks <= 0) return;
                    let bungaBulan = (t.rate / 100) / 12;
                    let pmt = (sisaPokokTeks * bungaBulan) / (1 - Math.pow(1 + bungaBulan, -sisaBulanTeks));
                    let tenorTahapBulan = Math.min(t.tenor * 12, sisaBulanTeks);
                    for(let m = 0; m < tenorTahapBulan; m++) {
                        sisaPokokTeks -= (pmt - (sisaPokokTeks * bungaBulan));
                    }
                    sisaBulanTeks -= tenorTahapBulan;
                    detailsTeks += `  *Tahap ${i+1}* (Bunga ${t.rate}%, Tenor ${t.tenor} Thn): ${formatIDR(pmt)}/bulan\n`;
                });
                
                detailsTeks += `\n*Estimasi Pembayaran Pertama*: ${formatIDR(dpNominal + angsuran1 + biayaLain)}\n`;
                detailsTeks += `Mohon dibantu untuk proses pengajuan dan informasi lebih lanjut. Terima kasih!`;
                
                const waUrl = `https://wa.me/6282245902119?text=${encodeURIComponent(detailsTeks)}`;
                document.getElementById('btn_tanya_kpr').setAttribute('href', waUrl);
            }

            const modal = document.getElementById('modal_form');
            const btnLanjut = document.getElementById('btn_lanjut');
            const check = document.getElementById('check_privasi');

            document.getElementById('btn_download_tabel').onclick = () => {
                const element = document.getElementById('kpr_results_card');
                const selectedBankText = selectBank.options[selectBank.selectedIndex].text;
                const namaProperti = document.getElementById('hidden_judul').value || 'Properti Pilihan';

                const opt = {
                    margin:       10,
                    filename:     `Simulasi_KPR_${selectedBankText.replace(/\s+/g, '_')}_${namaProperti.replace(/\s+/g, '_')}.pdf`,
                    image:        { type: 'jpeg', quality: 0.98 },
                    html2canvas:  { scale: 2, useCORS: true, logging: false },
                    jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
                };

                // Temporarily hide action buttons before export
                const actionButtons = document.getElementById('action_buttons');
                actionButtons.style.display = 'none';

                // Export to PDF
                html2pdf().set(opt).from(element).save().then(() => {
                    // Restore action buttons layout class
                    actionButtons.style.display = 'flex';
                }).catch((err) => {
                    console.error("PDF export failed:", err);
                    actionButtons.style.display = 'flex';
                });
            };

            document.getElementById('close_modal').onclick = () => modal.classList.add('hidden');
            
            check.onchange = () => {
                btnLanjut.disabled = !check.checked;
                btnLanjut.className = check.checked ? "w-full bg-blue-700 text-white font-black py-4 rounded-xl shadow-lg" : "w-full bg-gray-200 text-gray-400 font-black py-4 rounded-xl cursor-not-allowed";
            };

            document.getElementById('kurang_tahap').onclick = () => { if(tahapanData.length > 1) { tahapanData.pop(); renderTahapan(); if(isSimulated) hitung(); } };
            document.getElementById('tambah_tahap').onclick = () => { if(tahapanData.length < 10) { tahapanData.push({rate: 12.0, tenor: 1}); renderTahapan(); if(isSimulated) hitung(); } };
            document.getElementById('btn_hitung').onclick = hitung;
            document.getElementById('input_harga').onkeyup = function() {
                this.value = this.value.replace(/[^0-9]/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                updateDPAwal();
            };
            document.getElementById('slider_dp').oninput = function() { updateDPAwal(); if(isSimulated) hitung(); };
            document.getElementById('slider_tenor').oninput = function() { 
                document.getElementById('label_tenor').innerText = this.value + " Thn"; 
                if(isSimulated) hitung(); 
            };

            applyBankPreset('cimb');
            updateDPAwal();
        });
    </script>
</body>
</html>