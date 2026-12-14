<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Owner - GriyaGata</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        :root {
            color-scheme: dark;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        body {
            min-height: 100vh;
            margin: 0;
            background: radial-gradient(circle at top left, rgba(56, 189, 248, .16), transparent 20%),
                        radial-gradient(circle at bottom right, rgba(139, 92, 246, .12), transparent 18%),
                        #060b17;
            color: #e2e8f0;
        }
        .glass-card {
            background: rgba(15, 23, 42, .76);
            border: 1px solid rgba(148, 163, 184, .16);
            backdrop-filter: blur(16px);
            box-shadow: 0 24px 60px rgba(0, 0, 0, .22);
        }
        .glass-card-strong {
            background: rgba(15, 23, 42, .88);
            border: 1px solid rgba(148, 163, 184, .22);
            backdrop-filter: blur(24px);
            box-shadow: 0 28px 80px rgba(0, 0, 0, .24);
        }
        .stat-badge {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: rgba(59, 130, 246, .15);
            color: #7dd3fc;
        }
        .text-soft {
            color: rgba(226, 232, 240, .72);
        }
        .table thead th {
            border-bottom: 1px solid rgba(148,163,184,.22);
        }
        .table tbody tr:hover {
            background: rgba(255,255,255,.04);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start gap-3 mb-4">
            <div>
                <p class="text-soft mb-1">Dashboard Owner</p>
                <h1 class="h3 mb-2">Ringkasan Finansial & Kinerja Surabaya</h1>
                <p class="text-soft mb-0">Visualisasi data pemasukan, pengeluaran, laba, dan wilayah penjualan untuk Owner GriyaGata.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= base_url('auth/logout') ?>" class="btn btn-outline-light">Keluar</a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xl-4">
                <div class="glass-card p-4 rounded-4 h-100">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="stat-badge"><i class="fa-solid fa-money-bill-trend-up"></i></div>
                        <div>
                            <p class="text-soft mb-1">Laba Bersih</p>
                            <h2 class="h4 mb-0">Rp <?= number_format($netProfit, 0, ',', '.') ?></h2>
                        </div>
                    </div>
                    <p class="text-soft mb-0">Nilai laba bersih tahun ini dari transaksi pemasukan dan pengeluaran.</p>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="glass-card p-4 rounded-4 h-100">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="stat-badge"><i class="fa-solid fa-building-circle-check"></i></div>
                        <div>
                            <p class="text-soft mb-1">Total Unit Terjual</p>
                            <h2 class="h4 mb-0"><?= number_format($totalUnitsSold, 0, ',', '.') ?></h2>
                        </div>
                    </div>
                    <p class="text-soft mb-0">Perkiraan total transaksi sukses untuk unit properti.</p>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="glass-card-strong p-4 rounded-4 h-100">
                    <p class="text-soft mb-2">Highlights</p>
                    <ul class="list-unstyled mb-0 fw-semibold">
                        <li class="mb-2">Surabaya Pusat menjadi sumber pendapatan terbesar.</li>
                        <li class="mb-2">Optimalkan listing di wilayah Timur dan Barat untuk peningkatan unit.</li>
                        <li class="mb-0">Pastikan pengeluaran marketing turun 10% di kuartal berikutnya.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="glass-card p-4 rounded-4 mb-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
                <div>
                    <h2 class="h5 mb-1">Perbandingan Pemasukan & Pengeluaran Bulanan</h2>
                    <p class="text-soft mb-0">Grafik batang menampilkan tren finansial dalam 12 bulan terakhir.</p>
                </div>
                <span class="badge bg-info bg-opacity-15 text-info">Chart.js</span>
            </div>
            <canvas id="monthlyChart" height="120"></canvas>
        </div>

        <div class="glass-card p-4 rounded-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h5 mb-1">Ringkasan Performa Penjualan Surabaya</h2>
                    <p class="text-soft mb-0">Tabel lokasi dan pendapatan yang membantu keputusan investasi.</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless text-white align-middle">
                    <thead>
                        <tr class="text-soft text-uppercase small">
                            <th scope="col">Wilayah</th>
                            <th scope="col">Unit Terjual</th>
                            <th scope="col">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($summaryRegions as $region) : ?>
                            <tr>
                                <td><?= esc($region['lokasi']) ?></td>
                                <td><?= number_format($region['units'], 0, ',', '.') ?></td>
                                <td>Rp <?= number_format($region['revenue'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js" integrity="sha512-IihGK1OBis4V01UnAtNEoxscGxPrYLF+GCGn6VE1OqB8A68L4Z7f1V9fpeccazUkWLuK4R2vr+TGrx9jRpoXzw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        const labels = <?= json_encode($labels) ?>;
        const incomeData = <?= json_encode($incomeData) ?>;
        const expenseData = <?= json_encode($expenseData) ?>;

        const ctx = document.getElementById('monthlyChart');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: incomeData,
                        backgroundColor: 'rgba(34, 197, 94, 0.8)',
                        borderRadius: 12,
                        borderSkipped: false,
                    },
                    {
                        label: 'Pengeluaran',
                        data: expenseData,
                        backgroundColor: 'rgba(248, 113, 113, 0.8)',
                        borderRadius: 12,
                        borderSkipped: false,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#e2e8f0'
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.95)',
                        titleColor: '#ffffff',
                        bodyColor: '#e2e8f0'
                    }
                },
                scales: {
                    x: {
                        ticks: { color: '#cbd5e1' },
                        grid: { display: false }
                    },
                    y: {
                        ticks: {
                            color: '#cbd5e1',
                            callback: value => 'Rp ' + value.toLocaleString('id-ID')
                        },
                        grid: { color: 'rgba(148, 163, 184, 0.12)' }
                    }
                }
            }
        });
    </script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>
