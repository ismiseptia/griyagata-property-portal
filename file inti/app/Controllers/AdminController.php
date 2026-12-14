<?php namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\PaymentModel;
use App\Models\UserModel;
use App\Models\PropertyModel;

// Import Library Midtrans
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class AdminController extends BaseController
{
    protected $transactionModel;
    protected $paymentModel;
    protected $userModel;
    protected $propertyModel;

    public function __construct()
    {
        helper(['url', 'form']);
        $this->transactionModel = new TransactionModel();
        $this->paymentModel     = new PaymentModel();
        $this->userModel        = new UserModel();
        $this->propertyModel    = new PropertyModel();

        // --- KONFIGURASI MIDTRANS ---
        // Tempel Server Key kamu di sini
        // Tambahkan tanda \ di depan Midtrans
\Midtrans\Config::$serverKey = getenv('MIDTRANS_SERVER_KEY') ?: 'YOUR_MIDTRANS_SERVER_KEY';
\Midtrans\Config::$isProduction = false; 
\Midtrans\Config::$isSanitized = true; 
\Midtrans\Config::$is3ds = true;
    }

    private function checkAuth()
    {
        // Gunakan session baru dari AuthController
        $isLoggedIn = session()->get('isLoggedIn') || session()->get('logged_in');
        $role = session()->get('user_role') ?? session()->get('role');

        if (!$isLoggedIn || strtolower($role ?? '') !== 'admin') {
            return false;
        }
        return true;
    }

    public function index()
    {
        if (!$this->checkAuth()) {
            return redirect()->to('/auth/login')->with('error', 'Silakan login sebagai admin.');
        }

        $db = \Config\Database::connect();

        // 1. Hitung modal awal, total pengeluaran, dan total pembayaran premium sukses
        $initialCapital = 10000000; // Modal Awal: Rp 10.000.000
        $totalIncome  = $this->transactionModel->where('type', 'income')->selectSum('amount')->first()['amount'] ?? 0;
        $totalExpense = $this->transactionModel->where('type', 'expense')->selectSum('amount')->first()['amount'] ?? 0;
        
        // 2. Tambahkan hasil pembayaran KPR/Premium sukses dari tabel payments (SUM(amount))
        $totalPayments = $db->table('payments')
            ->whereIn('status', ['success', 'settlement', 'paid'])
            ->selectSum('amount')
            ->get()
            ->getRowArray()['amount'] ?? 0;

        // Rumus Baru: (Modal Awal + Total Pendapatan dari payments) - Total Pengeluaran
        $netProfit = ($initialCapital + $totalPayments) - $totalExpense;

        // Hitung Total User dan Unit Properti
        $totalUsers = $this->userModel->countAllResults();
        
        try {
            $totalProperties = $this->propertyModel->countAllResults();
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            $totalProperties = 0; // Fallback jika tabel properties belum ada
        }

        // 3. Gabungkan manual transactions & successful payments ke log Aktivitas Terkini
        $recentPayments = $db->table('payments')
            ->select('payments.*, users.username')
            ->join('users', 'users.id = payments.user_id', 'left')
            ->whereIn('payments.status', ['success', 'settlement', 'paid'])
            ->orderBy('payments.created_at', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        $formattedPayments = [];
        foreach ($recentPayments as $pay) {
            $formattedPayments[] = [
                'id'               => $pay['id'],
                'type'             => 'income',
                'description'      => 'Pembayaran Premium oleh ' . ($pay['username'] ?? 'User'),
                'transaction_date' => date('Y-m-d', strtotime($pay['created_at'])),
                'amount'           => (float)$pay['amount'],
                'created_at'       => $pay['created_at']
            ];
        }

        $recentManual = $this->transactionModel->orderBy('transaction_date', 'DESC')->limit(5)->findAll();
        $formattedTransactions = [];
        foreach ($recentManual as $trx) {
            $formattedTransactions[] = [
                'id'               => $trx['id'],
                'type'             => $trx['type'],
                'description'      => $trx['description'],
                'transaction_date' => $trx['transaction_date'],
                'amount'           => (float)$trx['amount'],
                'created_at'       => isset($trx['created_at']) ? $trx['created_at'] : $trx['transaction_date'] . ' 00:00:00'
            ];
        }

        $mergedActivities = array_merge($formattedPayments, $formattedTransactions);
        usort($mergedActivities, function($a, $b) {
            return strcmp($b['created_at'], $a['created_at']);
        });
        $recentTransactions = array_slice($mergedActivities, 0, 5);

        // Pencarian Pengguna di Dashboard
        $search = $this->request->getGet('q');
        $userQuery = $this->userModel->select('users.*, payments.status as payment_status, payments.amount as payment_amount')
            ->join('payments', 'payments.user_id = users.id', 'left');
            
        if (!empty($search)) {
            $userQuery->groupStart()
                      ->like('users.username', $search)
                      ->orLike('users.email', $search)
                      ->groupEnd();
        }
        
        $usersWithPayments = $userQuery->orderBy('users.created_at', 'DESC')->paginate(5, 'users');

        // Data Dinamis untuk Chart.js (Grafik Pendapatan 7 Hari Terakhir)
        $chartLabels = [];
        $chartDataValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $chartLabels[] = date('d M', strtotime($date));
            
            $dailyIncome = $this->transactionModel->where('type', 'income')
                                ->where('transaction_date', $date)
                                ->selectSum('amount')->first()['amount'] ?? 0;
            
            // Tambahkan juga daily payments yang sukses
            $dailyPayments = $db->table('payments')
                                ->whereIn('status', ['success', 'settlement', 'paid'])
                                ->where('DATE(created_at)', $date)
                                ->selectSum('amount')
                                ->get()
                                ->getRowArray()['amount'] ?? 0;

            $chartDataValues[] = ($dailyIncome + $dailyPayments) ?: rand(500000, 3000000); // Dummy fallback
        }

        $data = [
            'initialCapital'     => $initialCapital,
            'totalIncome'        => $totalIncome,
            'totalExpense'       => $totalExpense,
            'totalPayments'      => $totalPayments,
            'netProfit'          => $netProfit,
            'totalUsers'         => $totalUsers,
            'totalProperties'    => $totalProperties,
            'recentTransactions' => $recentTransactions,
            'usersWithPayments'  => $usersWithPayments,
            'pager'              => $this->userModel->pager,
            'search'             => $search,
            'chartLabels'        => json_encode($chartLabels),
            'chartDataValues'    => json_encode($chartDataValues),
            'title'              => 'Dashboard Admin GriyaGata'
        ];

        return view('admin_view', $data);
    }

    /**
     * Method Dashboard dengan Statistik Lengkap
     */
    public function dashboard()
    {
        if (!$this->checkAuth()) {
            return redirect()->to('/auth/login')->with('error', 'Silakan login sebagai admin.');
        }

        // Total Users by Role
        $totalUsers = $this->userModel->countAll();
        $totalAdmins = $this->userModel->where('role', 'admin')->countAllResults();
        $totalAgents = $this->userModel->where('role', 'agen')->countAllResults();
        $totalOwners = $this->userModel->where('role', 'owner')->countAllResults();
        $totalBuyers = $this->userModel->where('role', 'pembeli')->countAllResults();

        // Financial Statistics
        $totalIncome = $this->transactionModel->where('type', 'income')->selectSum('amount')->first()['amount'] ?? 0;
        $totalExpense = $this->transactionModel->where('type', 'expense')->selectSum('amount')->first()['amount'] ?? 0;
        $netProfit = $totalIncome - $totalExpense;

        // Weekly Revenue Data untuk Chart
        $weeklyData = $this->getWeeklyRevenueData();

        // Recent Transactions
        $recentTransactions = $this->transactionModel
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->findAll();

        // Active Users Today
        $todayUsers = $this->userModel
            ->where('DATE(created_at)', date('Y-m-d'))
            ->countAllResults();

        $data = [
            'title' => 'Dashboard Admin',
            'totalUsers' => $totalUsers,
            'totalAdmins' => $totalAdmins,
            'totalAgents' => $totalAgents,
            'totalOwners' => $totalOwners,
            'totalBuyers' => $totalBuyers,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'netProfit' => $netProfit,
            'recentTransactions' => $recentTransactions,
            'todayUsers' => $todayUsers,
            'weeklyRevenue' => $weeklyData['revenue'],
            'weeklyLabels' => $weeklyData['labels'],
        ];

        return view('admin/dashboard', $data);
    }

    /**
     * Get Weekly Revenue Data for Chart
     */
    private function getWeeklyRevenueData()
    {
        $db = \Config\Database::connect();
        
        $labels = [];
        $revenue = [];
        
        // Ambil data 7 hari terakhir
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $dayName = date('D', strtotime($date)); // Mon, Tue, etc
            
            $result = $db->table('transactions')
                ->where('type', 'income')
                ->where('DATE(created_at)', $date)
                ->selectSum('amount')
                ->get()
                ->getRow();
            
            $labels[] = $dayName;
            $revenue[] = $result && $result->amount ? (int)$result->amount : 0;
        }
        
        return [
            'labels' => $labels,
            'revenue' => $revenue,
        ];
    }

    public function createTransaction()
    {
        if (!$this->checkAuth()) return redirect()->to(base_url('admin/login'));
        
        $data = [
            'users' => $this->userModel->findAll(),
            'title' => 'Tambah Transaksi'
        ];
        return view('admin_create_transaction', $data);
    }

    public function listAgen()
    {
        if (!$this->checkAuth()) return redirect()->to(base_url('admin/login'));

        $search = $this->request->getGet('q');
        $query = $this->userModel->select('users.*, payments.status as payment_status')
            ->join('payments', 'payments.user_id = users.id', 'left')
            ->where('role', 'agen');
            
        if (!empty($search)) {
            $query->groupStart()->like('users.username', $search)->orLike('users.email', $search)->groupEnd();
        }

        $data = [
            'users' => $query->paginate(10, 'users'),
            'pager' => $this->userModel->pager,
            'search' => $search,
            'title' => 'Daftar Agen',
            'queryParams' => $this->request->getGet()
        ];

        return view('admin_users', $data);
    }

    public function listPembeli()
    {
        if (!$this->checkAuth()) return redirect()->to(base_url('admin/login'));

        $search = $this->request->getGet('q');
        $query = $this->userModel->select('users.*, payments.status as payment_status')
            ->join('payments', 'payments.user_id = users.id', 'left')
            ->where('role', 'pembeli');
            
        if (!empty($search)) {
            $query->groupStart()->like('users.username', $search)->orLike('users.email', $search)->groupEnd();
        }

        $data = [
            'users' => $query->paginate(10, 'users'),
            'pager' => $this->userModel->pager,
            'search' => $search,
            'title' => 'Daftar Pembeli',
            'queryParams' => $this->request->getGet()
        ];

        return view('admin_users', $data);
    }
    
    // --- USER CRUD ---
    public function storeUser()
    {
        if (!$this->checkAuth()) return redirect()->to(base_url('admin/login'));
        $data = $this->request->getPost();
        if(!empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->userModel->insert($data);
        return redirect()->back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function editUser($id)
    {
        if (!$this->checkAuth()) return redirect()->to(base_url('admin/login'));
        $user = $this->userModel->find($id);
        if (!$user) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        
        $data = [
            'userToEdit' => $user,
            'users' => $this->userModel->where('role', $user['role'])->paginate(10, 'users'),
            'pager' => $this->userModel->pager,
            'title' => 'Edit Pengguna'
        ];
        return view('admin_users', $data);
    }

    public function updateUser($id)
    {
        if (!$this->checkAuth()) return redirect()->to(base_url('admin/login'));
        $data = $this->request->getPost();
        if(empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        $this->userModel->update($id, $data);
        return redirect()->to(base_url('admin/'.$data['role']))->with('success', 'Data pengguna diperbarui.');
    }

    public function deleteUser($id)
    {
        if (!$this->checkAuth()) return redirect()->to(base_url('admin/login'));
        $this->userModel->delete($id);
        return redirect()->back()->with('success', 'Pengguna berhasil dihapus.');
    }
    
    public function exportExcelUsers()
    {
        if (!$this->checkAuth()) return redirect()->to(base_url('admin/login'));
        $role = $this->request->getGet('role');
        $q = $this->request->getGet('q');
        
        $query = $this->userModel->select('username, email, role, phone, created_at');
        if ($role) $query->where('role', $role);
        if ($q) $query->groupStart()->like('username', $q)->orLike('email', $q)->groupEnd();
        $users = $query->findAll();
        
        $filename = 'users_export_' . date('Ymd') . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; "); 
        
        $file = fopen('php://output', 'w');
        $header = array("Username", "Email", "Role", "Phone", "Terdaftar"); 
        fputcsv($file, $header);
        foreach ($users as $line){ 
            fputcsv($file, $line); 
        }
        fclose($file); 
        exit;
    }

    // --- FITUR MIDTRANS ---

    /**
     * Memicu QRIS Midtrans (Checkout)
     */
    public function checkout()
    {
        if (!session()->get('logged_in')) {
            // Simpan parameter query paket ke session agar bisa di-redirect otomatis pasca-login sukses
            session()->set('redirect_checkout', $this->request->getGet());
            
            return redirect()->to('/pricing?login=true')->with('error', 'Silakan login terlebih dahulu untuk melakukan transaksi pembayaran.');
        }

        $package = $this->request->getGet('package') ?? 'pro';
        $amount  = (int) $this->request->getGet('amount');
        if ($amount <= 0) {
            $amount = 2000000;
        }
        $type = $this->request->getGet('type') ?? 'iklan';
        $propertyId = $this->request->getGet('property_id');

        $params = [
            'transaction_details' => [
                'order_id' => 'GRG-' . time(),
                'gross_amount' => $amount,
            ],
            'customer_details' => [
                'first_name' => session()->get('username') ?? 'UserGriya',
                'email'      => session()->get('email') ?? 'pembeli@griyagata.com',
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            return view('payment_view', [
                'snapToken'    => $snapToken,
                'packageLabel' => ucfirst($package),
                'amount'       => $amount,
                'type'         => $type,
                'propertyId'   => $propertyId
            ]);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function paymentSuccess()
    {
        $orderId = $this->request->getGet('order_id');
        $package = $this->request->getGet('package');
        $amount = (int) $this->request->getGet('amount');
        if ($amount <= 0) {
            $amount = 2000000;
        }
        $type = $this->request->getGet('type');
        $propertyId = $this->request->getGet('property_id');
        
        $db = \Config\Database::connect();
        $userId = session()->get('user_id');

        // 1. If type is premium upgrade, update user record in database and session
        if ($type === 'upgrade') {
            if ($userId) {
                $db->table('users')->where('id', $userId)->update(['is_premium' => 1]);
            }
            session()->set('is_premium', 1);
        }

        // 2. Automatis Masuk ke Rekap Keuangan Admin (INSERT Database)
        if ($userId) {
            $db->table('payments')->insert([
                'user_id'    => $userId,
                'status'     => 'success',
                'amount'     => $amount,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
        
        $property = null;

        // Fetch property details
        $db = \Config\Database::connect();
        $row = null;
        if (!empty($propertyId)) {
            $row = $db->table('properti')->where('id', $propertyId)->get()->getRowArray();
        }
        
        if (!$row) {
            $row = $db->table('properti')->where('status_publish', 'aktif')->get()->getRowArray();
        }

        if ($row) {
            $id = $row['id'];
            $master = [
                1 => [
                    'id' => 1,
                    'fasilitas' => ['Keamanan 24 Jam', 'Dekat Galaxy Mall', 'Carport 2 Mobil', 'Taman Depan', 'Akses MERR'],
                    'gambar' => 'https://images.unsplash.com/photo-1600585154340-be6199f7d009?auto=format&fit=crop&w=600&q=80'
                ],
                2 => [
                    'id' => 2,
                    'fasilitas' => ['Smart Home System', 'Club House', 'Swimming Pool', 'Security 24/7', 'Green Area'],
                    'gambar' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=600&q=80'
                ],
                3 => [
                    'id' => 3,
                    'fasilitas' => ['Akses Tol Dekat', 'Bebas Banjir', 'PDAM Lancar', 'Listrik 2200W', 'SHM Ready'],
                    'gambar' => 'https://images.unsplash.com/photo-1582268611958-ebfd161ef9cf?auto=format&fit=crop&w=600&q=80'
                ],
                4 => [
                    'id' => 4,
                    'fasilitas' => ['Private Lift', 'Sky Lounge', 'Infinite Pool', 'Fitness Center', 'Akses Plaza'],
                    'gambar' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=600&q=80'
                ],
                5 => [
                    'id' => 5,
                    'fasilitas' => ['Dekat MERR', 'Lantai Granit', 'One Gate System', 'Taman Cantik', 'Siap Huni'],
                    'gambar' => 'https://images.unsplash.com/photo-1600585154340-be6199f7d009?auto=format&fit=crop&w=600&q=80'
                ],
                6 => [
                    'id' => 6,
                    'fasilitas' => ['Garasi 2 Mobil', 'Dapur Kering & Basah', 'Kawasan Elit', 'Akses Kolam', 'SHM Ready'],
                    'gambar' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=600&q=80'
                ],
                7 => [
                    'id' => 7,
                    'fasilitas' => ['Dekat Kampus UINSA', 'Cocok untuk Kos', 'Jalan Paving Lebar', 'PDAM & Sumur', 'SHM Ready'],
                    'gambar' => 'https://images.unsplash.com/photo-1582268611958-ebfd161ef9cf?auto=format&fit=crop&w=600&q=80'
                ],
                8 => [
                    'id' => 8,
                    'fasilitas' => ['Pinggir Jalan Raya', 'Parkir Luas', 'Kawasan Komersial', 'Listrik 4400W', 'Akses MERR'],
                    'gambar' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=600&q=80'
                ]
            ];

            $richData = isset($master[$id]) ? $master[$id] : [
                'fasilitas' => ['Siap Huni', 'Lokasi Strategis', 'SHM Ready'],
                'gambar' => 'https://images.unsplash.com/photo-1600585154340-be6199f7d009?auto=format&fit=crop&w=600&q=80'
            ];

            $gambar = $row['gambar'];
            if ($gambar === 'default.jpg' || empty($gambar)) {
                $gambar = $richData['gambar'];
            }

            $property = [
                'id'            => (int)$row['id'],
                'judul'         => $row['judul'],
                'harga'         => (float)$row['harga'],
                'lokasi'        => $row['lokasi'],
                'luas_tanah'    => (int)$row['luas_tanah'],
                'luas_bangunan' => (int)$row['luas_bangunan'],
                'kamar_tidur'   => (int)$row['kamar_tidur'],
                'kamar_mandi'   => (int)$row['kamar_mandi'],
                'gambar'        => $gambar,
                'sertifikat'    => 'SHM - Sertifikat Hak Milik',
                'deskripsi'     => $row['deskripsi']
            ];
        }

        return view('payment_success', [
            'orderId'  => $orderId,
            'package'  => $package,
            'amount'   => $amount,
            'type'     => $type,
            'property' => $property,
        ]);
    }

    /**
     * Webhook: Update Saldo Otomatis (Cengkling!)
     */
    public function paymentNotification()
    {
        try {
            $notif = new Notification();
            $transaction = $notif->transaction_status;
            $amount      = $notif->gross_amount;
            $order_id    = $notif->order_id;

            if ($transaction == 'settlement') {
                // Pembayaran Berhasil! Masukkan ke tabel transactions
                $this->transactionModel->insert([
                    'type'             => 'income',
                    'amount'           => $amount,
                    'description'      => 'Pembayaran QRIS: ' . $order_id,
                    'transaction_date' => date('Y-m-d')
                ]);
            }

            return "OK";
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    // --- KELOLA TRANSAKSI MANUAL ---

    public function transactions()
    {
        if (!$this->checkAuth()) return redirect()->to(base_url('admin/login'));

        $search = $this->request->getGet('q');

        // Fetch all payments (pemasukan premium)
        $payments = $this->paymentModel->select('payments.*, users.username as user_name')
                         ->join('users', 'users.id = payments.user_id', 'left')
                         ->findAll();

        // Fetch all manual transactions (pemasukan & pengeluaran)
        $transactions = $this->transactionModel->select('transactions.*, users.username as user_name')
                             ->join('users', 'users.id = transactions.user_id', 'left')
                             ->findAll();

        $merged = [];
        foreach ($payments as $pay) {
            $merged[] = [
                'id'           => $pay['id'],
                'user_name'    => $pay['user_name'],
                'amount'       => $pay['amount'],
                'description'  => isset($pay['description']) ? ($pay['description'] ?: 'Pembayaran Premium') : 'Pembayaran Premium',
                'status'       => $pay['status'], 
                'created_at'   => $pay['created_at'],
                'source_table' => 'payment'
            ];
        }

        foreach ($transactions as $trx) {
            $merged[] = [
                'id'           => $trx['id'],
                'user_name'    => $trx['user_name'],
                'amount'       => $trx['amount'],
                'description'  => isset($trx['description']) ? ($trx['description'] ?: 'Transaksi Keuangan') : 'Transaksi Keuangan',
                'status'       => $trx['type'], 
                'created_at'   => isset($trx['created_at']) ? $trx['created_at'] : $trx['transaction_date'] . ' 00:00:00',
                'source_table' => 'transaction'
            ];
        }

        // Filter search jika ada
        if (!empty($search)) {
            $merged = array_filter($merged, function($item) use ($search) {
                return (stripos($item['user_name'] ?? '', $search) !== false) || 
                       (stripos($item['description'] ?? '', $search) !== false);
            });
        }

        // Urutkan berdasarkan waktu created_at DESC (paling baru di atas)
        usort($merged, function($a, $b) {
            return strcmp($b['created_at'], $a['created_at']);
        });

        // Pagination manual
        $page = $this->request->getGet('page') ? (int)$this->request->getGet('page') : 1;
        $perPage = 10;
        $total = count($merged);
        $offset = ($page - 1) * $perPage;
        $pagedData = array_slice($merged, $offset, $perPage);

        // Daftarkan ke Service Pager agar links() pada view berfungsi normal
        $pager = \Config\Services::pager();
        $pager->store('transactions', $page, $perPage, $total);

        $data = [
            'transactions' => $pagedData,
            'pager'        => $pager,
            'search'       => $search,
            'title'        => 'Kelola Transaksi'
        ];
        return view('admin_transactions', $data);
    }

    public function storeTransaction()
    {
        if (!$this->checkAuth()) return redirect()->to(base_url('admin/login'));
        $data = [
            'user_id'          => $this->request->getPost('user_id') ?: null,
            'type'             => $this->request->getPost('type'),
            'amount'           => $this->request->getPost('amount'),
            'description'      => $this->request->getPost('description'),
            'transaction_date' => $this->request->getPost('transaction_date') ?: date('Y-m-d')
        ];

        if ($this->transactionModel->insert($data)) {
            session()->setFlashdata('success', 'Transaksi berhasil disimpan!');
        }
        return redirect()->to(base_url('admin/transactions'));
    }

    public function editTransaction($id)
    {
        if (!$this->checkAuth()) return redirect()->to(base_url('admin/login'));

        $transaction = $this->transactionModel->find($id);
        if (!$transaction) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $data = [
            'transaction' => $transaction,
            'users'       => $this->userModel->findAll(),
            'title'       => 'Edit Transaksi'
        ];

        return view('admin_edit_transaction', $data);
    }

    public function updateTransaction($id)
    {
        if (!$this->checkAuth()) return redirect()->to(base_url('admin/login'));
        $data = [
            'user_id'          => $this->request->getPost('user_id') ?: null,
            'type'             => $this->request->getPost('type'),
            'amount'           => $this->request->getPost('amount'),
            'description'      => $this->request->getPost('description'),
            'transaction_date' => $this->request->getPost('transaction_date'),
        ];

        $this->transactionModel->update($id, $data);
        return redirect()->to(base_url('admin/transactions'))->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function deleteTransaction($id)
    {
        if (!$this->checkAuth()) return redirect()->to(base_url('admin/login'));

        $source = $this->request->getGet('source');
        if ($source === 'payment') {
            $this->paymentModel->delete($id);
        } else {
            $this->transactionModel->delete($id);
        }
        return redirect()->to(base_url('admin/transactions'))->with('success', 'Transaksi berhasil dihapus.');
    }

    public function exportFinancialReport()
    {
        if (!$this->checkAuth()) return redirect()->to(base_url('admin/login'));

        $transactions = $this->transactionModel->select('transactions.*, users.username as user_name')
                            ->join('users', 'users.id = transactions.user_id', 'left')
                            ->orderBy('transaction_date', 'DESC')
                            ->findAll();

        $filename = 'laporan_keuangan_griyagata_' . date('Ymd') . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; charset=UTF-8"); 

        $file = fopen('php://output', 'w');
        
        // Add BOM for Excel UTF-8 support
        fputs($file, "\xEF\xBB\xBF");

        // Header Laporan
        fputcsv($file, ["LAPORAN REKAPITULASI KEUANGAN GRIYAGATA"]);
        fputcsv($file, ["Tanggal Ekspor:", date('d M Y H:i:s')]);
        fputcsv($file, []); // baris kosong

        // Header Tabel
        $header = ["ID Transaksi", "Pengguna Terkait", "Tanggal Transaksi", "Tipe", "Jumlah (Rp)", "Deskripsi"]; 
        fputcsv($file, $header);

        $totalIncome = 0;
        $totalExpense = 0;

        foreach ($transactions as $trx) { 
            $typeLabel = ($trx['type'] === 'income') ? 'Pendapatan' : 'Pengeluaran';
            $userLabel = !empty($trx['user_name']) ? $trx['user_name'] : 'Umum';
            $dateLabel = date('d-m-Y', strtotime($trx['transaction_date'] ?? $trx['created_at']));
            $amount = (float) $trx['amount'];

            if ($trx['type'] === 'income') {
                $totalIncome += $amount;
            } else {
                $totalExpense += $amount;
            }

            fputcsv($file, [
                '#' . $trx['id'],
                $userLabel,
                $dateLabel,
                $typeLabel,
                $amount,
                $trx['description']
            ]); 
        }

        // Ringkasan Keuangan di bagian akhir
        fputcsv($file, []); // baris kosong
        fputcsv($file, ["RINGKASAN KEUANGAN"]);
        fputcsv($file, ["Total Pendapatan", $totalIncome]);
        fputcsv($file, ["Total Pengeluaran", $totalExpense]);
        fputcsv($file, ["Total Saldo (Kas Bersih)", $totalIncome - $totalExpense]);

        fclose($file); 
        exit;
    }

    // --- CRUD PENGELUARAN ---
    
    public function edit_pengeluaran($id)
    {
        if (!$this->checkAuth()) return redirect()->to(base_url('admin/login'));

        $transaction = $this->transactionModel->find($id);
        if (!$transaction) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $data = [
            'transaction' => $transaction,
            'title'       => 'Edit Transaksi Pengeluaran'
        ];

        return view('admin_edit_pengeluaran', $data);
    }

    public function update_pengeluaran($id)
    {
        if (!$this->checkAuth()) return redirect()->to(base_url('admin/login'));

        $data = [
            'amount'      => $this->request->getPost('amount'),
            'description' => $this->request->getPost('description'),
            'type'        => 'expense' // Dipastikan tipenya tetap pengeluaran
        ];

        if ($this->transactionModel->update($id, $data)) {
            session()->setFlashdata('success', 'Transaksi pengeluaran berhasil diperbarui.');
        } else {
            session()->setFlashdata('error', 'Gagal memperbarui transaksi pengeluaran.');
        }

        return redirect()->to(base_url('admin/transactions'));
    }

    public function delete_pengeluaran($id)
    {
        if (!$this->checkAuth()) return redirect()->to(base_url('admin/login'));

        if ($this->transactionModel->delete($id)) {
            session()->setFlashdata('success', 'Transaksi pengeluaran berhasil dihapus.');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus transaksi pengeluaran.');
        }

        return redirect()->to(base_url('admin/transactions'));
    }
}