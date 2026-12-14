import { useMemo } from 'react';

const UsersTable = ({ users, onEdit, onDelete, loading }) => {
  const rows = useMemo(() => users || [], [users]);

  return (
    <div className="rounded-3xl border border-white/10 bg-slate-900/80 p-6 shadow-soft">
      <div className="mb-4 flex items-center justify-between gap-4">
        <div>
          <h3 className="text-xl font-semibold text-white">Daftar Pengguna</h3>
          <p className="text-sm text-slate-500">Kelola akun pembeli dan agen dengan cepat.</p>
        </div>
        <span className="rounded-full bg-slate-800 px-3 py-1 text-xs uppercase tracking-[0.3em] text-slate-400">{rows.length} pengguna</span>
      </div>

      <div className="overflow-x-auto">
        <table className="min-w-full text-left text-sm text-slate-300">
          <thead>
            <tr className="border-b border-slate-800 text-slate-500">
              <th className="px-4 py-3">Nama</th>
              <th className="px-4 py-3">Email</th>
              <th className="px-4 py-3">Role</th>
              <th className="px-4 py-3">Status</th>
              <th className="px-4 py-3">Aksi</th>
            </tr>
          </thead>
          <tbody>
            {loading ? (
              <tr>
                <td colSpan="5" className="px-4 py-8 text-center text-slate-500">Memuat pengguna...</td>
              </tr>
            ) : rows.length === 0 ? (
              <tr>
                <td colSpan="5" className="px-4 py-8 text-center text-slate-500">Belum ada pengguna tersedia.</td>
              </tr>
            ) : (
              rows.map((user) => (
                <tr key={user.id} className="border-b border-slate-800/70 hover:bg-slate-950/70 transition">
                  <td className="px-4 py-4">{user.name}</td>
                  <td className="px-4 py-4">{user.email}</td>
                  <td className="px-4 py-4 capitalize">{user.role}</td>
                  <td className="px-4 py-4">
                    <span className={`inline-flex rounded-full px-3 py-1 text-xs font-semibold ${user.status === 'active' ? 'bg-emerald-500/15 text-emerald-200' : user.status === 'pending' ? 'bg-amber-500/15 text-amber-200' : 'bg-rose-500/15 text-rose-200'}`}>
                      {user.status}
                    </span>
                  </td>
                  <td className="px-4 py-4 space-x-2">
                    <button onClick={() => onEdit(user)} className="rounded-2xl bg-slate-800 px-3 py-2 text-xs font-semibold text-slate-200 transition hover:bg-slate-700">Edit</button>
                    <button onClick={() => onDelete(user.id)} className="rounded-2xl bg-rose-500 px-3 py-2 text-xs font-semibold text-white transition hover:bg-rose-400">Hapus</button>
                  </td>
                </tr>
              ))
            )}
          </tbody>
        </table>
      </div>
    </div>
  );
};

export default UsersTable;
