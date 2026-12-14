<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            900: '#0c4a6e',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- jsPDF & html2canvas for PDF Export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <style>
        body { background: #f8fafc; }
        .glass-luxury {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 10px 40px -10px rgba(14, 165, 233, 0.1);
        }
        
        /* Subtle background glow effects */
        .bg-glow-1 {
            position: absolute; top: -10%; left: -5%; width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(14,165,233,0.15) 0%, rgba(255,255,255,0) 70%);
            z-index: -1;
        }
        .bg-glow-2 {
            position: absolute; bottom: 10%; right: -5%; width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(56,189,248,0.1) 0%, rgba(255,255,255,0) 70%);
            z-index: -1;
        }
    </style>
</head>
<body class="text-slate-800 antialiased relative min-h-screen flex flex-col overflow-x-hidden">

    <!-- Background Glows -->
    <div class="bg-glow-1"></div>
    <div class="bg-glow-2"></div>

    <!-- Top Navbar -->
    <header class="glass-luxury sticky top-0 z-50 px-6 lg:px-12 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-500 to-blue-600 flex items-center justify-center text-white shadow-lg shadow-brand-500/30">
                <i class="fa-solid fa-crown text-lg"></i>
            </div>
            <span class="text-2xl font-extrabold tracking-tight text-slate-800">Griya<span class="text-brand-500">Owner</span></span>
        </div>
        
        <div class="flex items-center gap-4">
            <div class="hidden sm:block text-right mr-2">
                <p class="text-sm font-bold text-slate-800"><?= esc(session()->get('username') ?? 'Owner') ?></p>
                <p class="text-xs font-semibold text-brand-500 uppercase tracking-wider">Executive Board</p>
            </div>
            <a href="<?= base_url('auth/logout') ?>" class="w-10 h-10 rounded-full bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition-colors duration-300 shadow-sm">
                <i class="fa-solid fa-power-off"></i>
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main id="dashboard-content" class="flex-1 w-full max-w-7xl mx-auto p-6 lg:p-8 relative z-10">
        
        <!-- Flashdata -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-100 p-4 text-emerald-700 flex items-center gap-3 shadow-sm">
                <i class="fa-solid fa-circle-check text-xl"></i>
                <span class="flex-1 text-sm font-medium"><?= session()->getFlashdata('success') ?></span>
            </div>
        <?php endif; ?>

        <!-- Page Header & Actions -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <h1 class="text-3xl lg:text-4xl font-extrabold text-slate-800 tracking-tight">Executive Dashboard</h1>
                <p class="text-slate-500 mt-2 font-medium">Ringkasan performa finansial dan bisnis GriyaGata.</p>
            </div>
            <button onclick="exportToPDF()" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white rounded-xl font-semibold transition-all shadow-lg shadow-brand-500/30 flex items-center gap-2 group">
                <i class="fa-solid fa-file-pdf group-hover:-translate-y-1 transition-transform"></i> Unduh Laporan
            </button>
        </div>

        <!-- 3 Stat Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <!-- Profit Card -->
            <div class="glass-luxury rounded-3xl p-6 relative overflow-hidden group">
                <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 rounded-full bg-emerald-500/10 group-hover:scale-150 transition-transform duration-500"></div>
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-1">Total Profit</p>
                        <h3 class="text-3xl font-extrabold text-slate-800">Rp <?= number_format($totalProfit, 0, ',', '.') ?></h3>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-500 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-arrow-trend-up"></i>
                    </div>
                </div>
            </div>

            <!-- Investment Card -->
            <div class="glass-luxury rounded-3xl p-6 relative overflow-hidden group">
                <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 rounded-full bg-indigo-500/10 group-hover:scale-150 transition-transform duration-500"></div>
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-1">Total Investasi</p>
                        <h3 class="text-3xl font-extrabold text-slate-800">Rp <?= number_format($totalInvestment, 0, ',', '.') ?></h3>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-500 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-sack-dollar"></i>
                    </div>
                </div>
            </div>

            <!-- Margin Card -->
            <div class="glass-luxury rounded-3xl p-6 relative overflow-hidden group">
                <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 rounded-full bg-brand-500/10 group-hover:scale-150 transition-transform duration-500"></div>
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-1">Margin Profit</p>
                        <h3 class="text-3xl font-extrabold text-slate-800"><?= $margin ?>%</h3>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-500 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-percent"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2 text-sm font-semibold <?= $margin >= 0 ? 'text-emerald-500' : 'text-red-500' ?>">
                    <i class="fa-solid <?= $margin >= 0 ? 'fa-caret-up' : 'fa-caret-down' ?>"></i>
                    <span>Indikator Performa</span>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
            <!-- Line Chart (Yearly Income) -->
            <div class="glass-luxury rounded-3xl p-6 lg:col-span-2">
                <h3 class="text-lg font-bold text-slate-800 mb-6">Pendapatan Tahunan (<?= date('Y') ?>)</h3>
                <div class="h-72 w-full">
                    <canvas id="incomeChart"></canvas>
                </div>
            </div>

            <!-- Pie Chart (Property Locations) -->
            <div class="glass-luxury rounded-3xl p-6 lg:col-span-1">
                <h3 class="text-lg font-bold text-slate-800 mb-6">Sebaran Lokasi Properti</h3>
                <div class="h-72 w-full flex items-center justify-center relative">
                    <canvas id="locationChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Tables Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
            <!-- Top Transactions -->
            <div class="glass-luxury rounded-3xl p-6 lg:col-span-2">
                <h3 class="text-lg font-bold text-slate-800 mb-6">Top 5 Transaksi Terbesar</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100">
                                <th class="py-3 px-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Pengguna</th>
                                <th class="py-3 px-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                                <th class="py-3 px-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Tipe</th>
                                <th class="py-3 px-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($topTransactions)): ?>
                            <tr>
                                <td colspan="4" class="py-8 text-center text-slate-500">Belum ada transaksi.</td>
                            </tr>
                            <?php else: ?>
                                <?php foreach($topTransactions as $trx): ?>
                                <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition-colors">
                                    <td class="py-4 px-4 font-semibold text-slate-700">
                                        <?= !empty($trx['user_name']) ? esc($trx['user_name']) : '<span class="text-slate-400 font-normal italic">Umum</span>' ?>
                                    </td>
                                    <td class="py-4 px-4 text-sm text-slate-500">
                                        <?= date('d M Y', strtotime($trx['transaction_date'])) ?>
                                    </td>
                                    <td class="py-4 px-4">
                                        <?php if($trx['type'] === 'income'): ?>
                                            <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-600 text-xs font-bold">Income</span>
                                        <?php else: ?>
                                            <span class="px-2.5 py-1 rounded-lg bg-red-50 text-red-600 text-xs font-bold">Expense</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4 px-4 font-bold text-slate-800 text-right">
                                        Rp <?= number_format($trx['amount'], 0, ',', '.') ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Top Agents -->
            <div class="glass-luxury rounded-3xl p-6 lg:col-span-1">
                <h3 class="text-lg font-bold text-slate-800 mb-6">Top 3 Agen Baru</h3>
                <div class="space-y-4">
                    <?php if(empty($topAgents)): ?>
                        <p class="text-slate-500 text-center py-4">Belum ada agen terdaftar.</p>
                    <?php else: ?>
                        <?php foreach($topAgents as $index => $agen): ?>
                        <div class="flex items-center gap-4 p-3 rounded-2xl hover:bg-slate-50 border border-transparent hover:border-slate-100 transition-colors">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-brand-100 to-brand-50 text-brand-600 font-bold flex items-center justify-center text-lg shadow-inner">
                                #<?= $index + 1 ?>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800"><?= esc($agen['username']) ?></h4>
                                <p class="text-xs text-slate-500 font-medium"><?= esc($agen['email']) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
    </main>

    <script>
        // Data dari Controller
        const incomeData = <?= json_encode($lineChartData) ?>;
        const pieLabels = <?= json_encode($pieLabels) ?>;
        const pieData = <?= json_encode($pieData) ?>;

        // --- Line Chart (Income) ---
        const ctxIncome = document.getElementById('incomeChart').getContext('2d');
        
        // Gradient for line
        let gradientLine = ctxIncome.createLinearGradient(0, 0, 0, 400);
        gradientLine.addColorStop(0, 'rgba(14, 165, 233, 0.5)'); // brand-500 with opacity
        gradientLine.addColorStop(1, 'rgba(14, 165, 233, 0.0)');

        new Chart(ctxIncome, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: incomeData,
                    borderColor: '#0ea5e9', // brand-500
                    backgroundColor: gradientLine,
                    borderWidth: 3,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#0ea5e9',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4 // curve
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.03)', borderDash: [5, 5] },
                        border: { display: false }
                    },
                    x: {
                        grid: { display: false },
                        border: { display: false }
                    }
                }
            }
        });

        // --- Pie Chart (Locations) ---
        const ctxLocation = document.getElementById('locationChart').getContext('2d');
        
        // Cek jika data kosong
        let displayPieLabels = pieLabels.length > 0 ? pieLabels : ['Belum Ada Data'];
        let displayPieData = pieData.length > 0 ? pieData : [1];
        let pieColors = pieData.length > 0 ? [
            '#0ea5e9', '#3b82f6', '#6366f1', '#8b5cf6', '#d946ef', '#f43f5e'
        ] : ['#e2e8f0'];

        new Chart(ctxLocation, {
            type: 'doughnut',
            data: {
                labels: displayPieLabels,
                datasets: [{
                    data: displayPieData,
                    backgroundColor: pieColors,
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 20, usePointStyle: true, pointStyle: 'circle' }
                    }
                }
            }
        });

        // --- PDF Export Logic ---
        function exportToPDF() {
            const { jsPDF } = window.jspdf;
            const element = document.getElementById('dashboard-content');
            
            // Tambahkan overlay putih sementara untuk background PDF yang rapi
            element.classList.add('bg-white');

            html2canvas(element, { scale: 2, useCORS: true }).then(canvas => {
                element.classList.remove('bg-white'); // hapus overlay
                
                const imgData = canvas.toDataURL('image/png');
                const pdf = new jsPDF('p', 'mm', 'a4');
                
                const pdfWidth = pdf.internal.pageSize.getWidth();
                const pdfHeight = (canvas.height * pdfWidth) / canvas.width;
                
                pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
                pdf.save("Laporan_Owner_GriyaGata.pdf");
            });
        }
    </script>
</body>
</html>
