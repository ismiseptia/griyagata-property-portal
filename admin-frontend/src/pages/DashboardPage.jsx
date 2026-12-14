import { useEffect, useState } from 'react';
import { FiTrendingUp, FiUsers, FiCreditCard, FiEye, FiSearch, FiDownload } from 'react-icons/fi';
import { fetchStats, fetchUsers, fetchPayments, createUser, updateUser, deleteUser, setAuthToken } from '../api';
import Sidebar from '../components/Sidebar';
import StatsCard from '../components/StatsCard';
import UsersTable from '../components/UsersTable';
import PaymentsTable from '../components/PaymentsTable';

const DashboardPage = ({ token, onLogout }) => {
  const [stats, setStats] = useState(null);
  const [users, setUsers] = useState([]);
  const [payments, setPayments] = useState([]);
  const [loading, setLoading] = useState(false);
  const [userLoading, setUserLoading] = useState(false);
  const [paymentLoading, setPaymentLoading] = useState(false);
  const [search, setSearch] = useState('');
  const [statusFilter, setStatusFilter] = useState('');
  const [message, setMessage] = useState('');

  useEffect(() => {
    if (!token) return;
    setAuthToken(token);
    loadStats();
    loadUsers();
    loadPayments();
  }, [token]);

  const loadStats = async () => {
    setLoading(true);
    try {
      const data = await fetchStats();
      setStats(data);
    } catch (err) {
      setMessage('Gagal memuat statistik. Pastikan backend aktif.');
    } finally {
      setLoading(false);
    }
  };

  const loadUsers = async () => {
    setUserLoading(true);
    try {
      const data = await fetchUsers({ search });
      setUsers(data.data || []);
    } catch (err) {
      setMessage('Gagal memuat daftar pengguna.');
    } finally {
      setUserLoading(false);
    }
  };

  const loadPayments = async () => {
    setPaymentLoading(true);
    try {
      const params = { status: statusFilter, search };
      const data = await fetchPayments(params);
      setPayments(data.data || []);
    } catch (err) {
      setMessage('Gagal memuat data pembayaran.');
    } finally {
      setPaymentLoading(false);
    }
  };

  const handleAddUser = async () => {
    const name = prompt('Nama lengkap pengguna');
    const email = prompt('Email pengguna');
    const phone = prompt('Nomor telepon pengguna');
    const role = prompt('Role pengguna (pembeli/agen)');
    if (!name || !email || !role) return;
    try {
      await createUser({ name, email, phone, role });
      setMessage('Pengguna berhasil ditambahkan.');
      loadUsers();
    } catch (err) {
      setMessage(err.response?.data?.message || 'Gagal membuat pengguna.');
    }
  };

  const handleEditUser = async (user) => {
    const name = prompt('Nama lengkap', user.name) || user.name;
    const email = prompt('Email', user.email) || user.email;
    const phone = prompt('Telepon', user.phone || '') || user.phone;
    const role = prompt('Role (pembeli/agen)', user.role) || user.role;
    try {
      await updateUser(user.id, { name, email, phone, role });
      setMessage('Data pengguna berhasil diperbarui.');
      loadUsers();
    } catch (err) {
      setMessage(err.response?.data?.message || 'Gagal memperbarui pengguna.');
    }
  };

  const handleDeleteUser = async (id) => {
    if (!confirm('Hapus pengguna ini?')) return;
    try {
      await deleteUser(id);
      setMessage('Pengguna berhasil dihapus.');
      loadUsers();
    } catch (err) {
      setMessage('Gagal menghapus pengguna.');
    }
  };

  const handleExport = () => {
    window.open(`${import.meta.env.VITE_API_URL || 'http://localhost:4000/api'}/users/export`, '_blank');
  };

  return (
    <div className="min-h-screen bg-slate-950 text-slate-100">
      <div className="lg:flex">
        <Sidebar onLogout={onLogout} />
        <main className="flex-1 p-6 lg:p-10">
          <div className="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
              <p className="text-sm uppercase tracking-[0.35em] text-sky-300/70">Admin Dashboard</p>
              <h1 className="mt-3 text-4xl font-bold text-white">Ringkasan Pengelolaan Properti</h1>
            </div>
            <div className="flex flex-wrap items-center gap-3">
              <button onClick={loadStats} className="rounded-3xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">Refresh</button>
              <button onClick={handleExport} className="rounded-3xl bg-sky-500 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-sky-400">Export Pengguna</button>
            </div>
          </div>

          {message && (
            <div className="mb-6 rounded-3xl border border-sky-500/20 bg-slate-900/90 p-4 text-sm text-slate-200 shadow-soft">{message}</div>
          )}

          <div className="grid gap-6 xl:grid-cols-4">
            <StatsCard title="Total Pengguna" value={stats?.totalUsers ?? '-'} label="Semua pengguna platform" icon={<FiUsers />} />
            <StatsCard title="Transaksi" value={stats?.totalTransactions ?? '-'} label="Jumlah transaksi" icon={<FiTrendingUp />} />
            <StatsCard title="Pendapatan" value={stats ? `Rp ${stats.totalRevenue.toLocaleString('id-ID')}` : '-'} label="Total pendapatan paid" icon={<FiCreditCard />} />
            <StatsCard title="Filter" value="Search" label="Cari dan kelola data" icon={<FiSearch />} />
          </div>

          <section id="stats" className="mt-8 rounded-3xl border border-white/10 bg-slate-900/80 p-6 shadow-soft">
            <div className="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
              <div>
                <h2 className="text-2xl font-semibold text-white">Grafik Pemasukan</h2>
                <p className="mt-2 text-sm text-slate-400">Pendapatan bulanan dari pembayaran sukses.</p>
              </div>
            </div>
            <div className="mt-8 grid gap-4 md:grid-cols-3">
              {(stats?.monthlyRevenue || []).map((item) => (
                <div key={item.month} className="rounded-3xl bg-slate-950/80 p-5 shadow-inner">
                  <div className="flex items-center justify-between gap-3">
                    <span className="text-sm uppercase tracking-[0.25em] text-slate-500">{item.month}</span>
                    <span className="text-sm font-semibold text-sky-300">Rp {item.revenue.toLocaleString('id-ID')}</span>
                  </div>
                  <div className="mt-4 h-3 rounded-full bg-slate-800">
                    <div
                      className="h-full rounded-full bg-gradient-to-r from-sky-500 to-cyan-400"
                      style={{ width: `${Math.min(100, Math.round((item.revenue / Math.max(...stats.monthlyRevenue.map((row) => row.revenue), 1)) * 100))}%` }}
                    />
                  </div>
                </div>
              ))}
            </div>
          </section>

          <section id="users" className="mt-8 space-y-6">
            <div className="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
              <div>
                <h2 className="text-2xl font-semibold text-white">Pengguna</h2>
                <p className="text-sm text-slate-400">Atur akun pembeli atau agen secara real-time.</p>
              </div>
              <button onClick={handleAddUser} className="rounded-3xl bg-emerald-500 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-emerald-400">Tambah Pengguna</button>
            </div>
            <UsersTable users={users} loading={userLoading} onEdit={handleEditUser} onDelete={handleDeleteUser} />
          </section>

          <section id="payments" className="mt-8 space-y-6">
            <div className="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
              <div>
                <h2 className="text-2xl font-semibold text-white">Pembayaran</h2>
                <p className="text-sm text-slate-400">Lihat status pembayaran pending, paid, dan failed.</p>
              </div>
              <div className="flex flex-wrap gap-3">
                <select
                  value={statusFilter}
                  onChange={(e) => setStatusFilter(e.target.value)}
                  className="rounded-3xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm text-slate-100 outline-none focus:border-sky-500"
                >
                  <option value="">Semua Status</option>
                  <option value="paid">Paid</option>
                  <option value="pending">Pending</option>
                  <option value="failed">Failed</option>
                </select>
                <button onClick={loadPayments} className="rounded-3xl bg-sky-500 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:bg-sky-400">Refresh</button>
              </div>
            </div>
            <PaymentsTable payments={payments} loading={paymentLoading} />
          </section>
        </main>
      </div>
    </div>
  );
};

export default DashboardPage;
