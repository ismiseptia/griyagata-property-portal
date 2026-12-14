<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\UserModel;
use App\Models\PropertyModel;

class Owner extends BaseController
{
    protected $transactionModel;
    protected $userModel;
    protected $propertyModel;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
        $this->userModel = new UserModel();
        $this->propertyModel = new PropertyModel();
    }

    public function index()
    {
        // Total Profit (semua transaksi 'income')
        $profit = $this->transactionModel->selectSum('amount')
            ->where('type', 'income')
            ->first();
        $totalProfit = $profit['amount'] ?? 0;

        // Total Investasi (semua transaksi 'expense')
        $investment = $this->transactionModel->selectSum('amount')
            ->where('type', 'expense')
            ->first();
        $totalInvestment = $investment['amount'] ?? 0;

        // Hitung Margin (%) = (Profit - Investasi) / Investasi * 100
        $margin = 0;
        if ($totalInvestment > 0) {
            $margin = (($totalProfit - $totalInvestment) / $totalInvestment) * 100;
        } elseif ($totalProfit > 0) {
            $margin = 100; // jika modal 0 tapi untung, margin 100%
        }

        // Top 5 Transaksi Terbesar
        $topTransactions = $this->transactionModel->select('transactions.*, users.username as user_name')
            ->join('users', 'users.id = transactions.user_id', 'left')
            ->orderBy('amount', 'DESC')
            ->limit(5)
            ->findAll();

        // Top 3 Agen (misal berdasarkan yang paling sering daftar)
        // Jika ada tabel properti yang terikat ke user_id agen, lebih baik dihitung dari properti.
        // Tapi sementara pakai jumlah limit 3 role agen.
        $topAgents = $this->userModel->where('role', 'agen')
            ->orderBy('created_at', 'ASC') // atau bisa berdasar rating jika ada
            ->limit(3)
            ->findAll();

        // Data Grafik Garis (Pendapatan Bulanan untuk Tahun Ini)
        $currentYear = date('Y');
        $monthlyIncomeData = array_fill(1, 12, 0); // Default 0 untuk 12 bulan

        $monthlyTransactions = $this->transactionModel->select('MONTH(transaction_date) as bulan, SUM(amount) as total')
            ->where('type', 'income')
            ->where('YEAR(transaction_date)', $currentYear)
            ->groupBy('MONTH(transaction_date)')
            ->findAll();

        foreach ($monthlyTransactions as $row) {
            $monthlyIncomeData[(int)$row['bulan']] = (float)$row['total'];
        }

        // Data Grafik Pie (Sebaran Lokasi Surabaya)
        // Kita akan paksa label menjadi 5 wilayah Surabaya
        $pieLabels = ['Surabaya Pusat', 'Surabaya Barat', 'Surabaya Timur', 'Surabaya Selatan', 'Surabaya Utara'];
        $pieData = [0, 0, 0, 0, 0];

        $locationStats = $this->propertyModel->select('lokasi, COUNT(id) as total')
            ->groupBy('lokasi')
            ->findAll();
        
        foreach ($locationStats as $stat) {
            $lokasi = strtolower($stat['lokasi']);
            if (strpos($lokasi, 'pusat') !== false) $pieData[0] += $stat['total'];
            elseif (strpos($lokasi, 'barat') !== false) $pieData[1] += $stat['total'];
            elseif (strpos($lokasi, 'timur') !== false) $pieData[2] += $stat['total'];
            elseif (strpos($lokasi, 'selatan') !== false) $pieData[3] += $stat['total'];
            elseif (strpos($lokasi, 'utara') !== false) $pieData[4] += $stat['total'];
            else $pieData[0] += $stat['total']; // Default ke Pusat jika tidak cocok
        }

        $data = [
            'title' => 'Owner Dashboard | GriyaGata',
            'totalProfit' => $totalProfit,
            'totalInvestment' => $totalInvestment,
            'margin' => round($margin, 2),
            'topTransactions' => $topTransactions,
            'topAgents' => $topAgents,
            'lineChartData' => array_values($monthlyIncomeData),
            'pieLabels' => $pieLabels,
            'pieData' => $pieData
        ];

        return view('owner_view', $data);
    }
}