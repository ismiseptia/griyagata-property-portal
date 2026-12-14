import { useState } from 'react';
import { FiShield, FiLogIn } from 'react-icons/fi';
import { loginAdmin, setAuthToken } from '../api';

const LoginPage = ({ onLogin }) => {
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');

  const handleSubmit = async (event) => {
    event.preventDefault();
    setError('');
    setLoading(true);

    try {
      const data = await loginAdmin(email, password);
      setAuthToken(data.token);
      onLogin(data.token);
    } catch (err) {
      setError(err.response?.data?.message || 'Login gagal. Periksa email dan password.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="min-h-screen flex items-center justify-center px-4 py-10">
      <div className="max-w-5xl w-full grid gap-8 md:grid-cols-[1.2fr_1fr] bg-slate-900/90 border border-white/10 shadow-soft rounded-[32px] overflow-hidden">
        <div className="relative px-10 py-12 bg-gradient-to-br from-slate-900 via-slate-950 to-slate-800">
          <div className="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(59,130,246,0.20),_transparent_38%)] pointer-events-none" />
          <div className="relative z-10 flex flex-col h-full justify-between">
            <div>
              <div className="inline-flex items-center gap-3 mb-6 rounded-3xl bg-slate-800/80 px-4 py-2 text-sm text-sky-200 ring-1 ring-sky-500/20">
                <FiShield className="w-5 h-5" />
                Admin Dashboard GriyaGata
              </div>
              <h1 className="text-4xl font-extrabold tracking-tight text-white mb-4">Masuk ke Panel Admin</h1>
              <p className="text-slate-400 leading-relaxed">Kelola pengguna, transaksi, pembayaran, dan laporkan statistik keuangan secara realtime.</p>
            </div>
            <div className="space-y-4 text-slate-300">
              <div>
                <p className="text-sm uppercase tracking-[0.3em] text-slate-500">Fitur utama</p>
                <ul className="mt-3 space-y-3 text-sm">
                  <li>• CRUD pengguna dan export data</li>
                  <li>• Monitoring status pembayaran</li>
                  <li>• Ringkasan pendapatan dan grafik pemasukan</li>
                  <li>• Dark mode modern dan responsive</li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        <div className="px-10 py-12">
          <div className="flex items-center justify-between mb-8">
            <div>
              <p className="text-sm uppercase tracking-[0.3em] text-slate-500">Selamat datang kembali</p>
              <h2 className="text-3xl font-bold text-white">Masuk Admin</h2>
            </div>
            <div className="inline-flex items-center gap-2 rounded-full bg-slate-800 px-4 py-2 text-slate-300 text-xs font-semibold">
              <FiLogIn /> JWT + Bcrypt
            </div>
          </div>

          {error && (
            <div className="mb-6 rounded-3xl bg-red-500/10 border border-red-400/20 p-4 text-sm text-red-100">
              {error}
            </div>
          )}

          <form className="space-y-6" onSubmit={handleSubmit}>
            <label className="block text-sm font-semibold text-slate-300">
              Email atau Username
              <input
                className="mt-3 w-full rounded-3xl border border-slate-700 bg-slate-950/80 px-4 py-4 text-slate-100 placeholder:text-slate-500 focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10"
                value={email}
                onChange={(e) => setEmail(e.target.value)}
                placeholder="admin@griya.com"
                required
              />
            </label>

            <label className="block text-sm font-semibold text-slate-300">
              Password
              <input
                type="password"
                className="mt-3 w-full rounded-3xl border border-slate-700 bg-slate-950/80 px-4 py-4 text-slate-100 placeholder:text-slate-500 focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10"
                value={password}
                onChange={(e) => setPassword(e.target.value)}
                placeholder="••••••••"
                required
              />
            </label>

            <button
              type="submit"
              disabled={loading}
              className="w-full rounded-3xl bg-sky-500 px-6 py-4 text-sm font-semibold text-slate-950 transition hover:bg-sky-400 disabled:cursor-not-allowed disabled:opacity-70"
            >
              {loading ? 'Memproses...' : 'Masuk ke Dashboard'}
            </button>
          </form>

          <p className="mt-8 text-sm text-slate-500">
            Jika Anda belum memiliki akun admin, jalankan seed pada backend atau hubungi tim TI untuk membuat akun.
          </p>
        </div>
      </div>
    </div>
  );
};

export default LoginPage;
