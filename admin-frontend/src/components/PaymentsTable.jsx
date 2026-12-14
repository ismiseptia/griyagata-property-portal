const PaymentsTable = ({ payments, loading }) => (
  <div className="rounded-3xl border border-white/10 bg-slate-900/80 p-6 shadow-soft">
    <div className="mb-4 flex items-center justify-between gap-4">
      <div>
        <h3 className="text-xl font-semibold text-white">Riwayat Pembayaran</h3>
        <p className="text-sm text-slate-500">Lihat status transaksi terbaru dan metode pembayaran.</p>
      </div>
      <span className="rounded-full bg-slate-800 px-3 py-1 text-xs uppercase tracking-[0.3em] text-slate-400">{payments.length} transaksi</span>
    </div>

    <div className="overflow-x-auto">
      <table className="min-w-full text-left text-sm text-slate-300">
        <thead>
          <tr className="border-b border-slate-800 text-slate-500">
            <th className="px-4 py-3">Transaksi</th>
            <th className="px-4 py-3">Nama</th>
            <th className="px-4 py-3">Jumlah</th>
            <th className="px-4 py-3">Status</th>
            <th className="px-4 py-3">Metode</th>
          </tr>
        </thead>
        <tbody>
          {loading ? (
            <tr>
              <td colSpan="5" className="px-4 py-8 text-center text-slate-500">Memuat pembayaran...</td>
            </tr>
          ) : payments.length === 0 ? (
            <tr>
              <td colSpan="5" className="px-4 py-8 text-center text-slate-500">Tidak ada data pembayaran.</td>
            </tr>
          ) : (
            payments.map((payment) => (
              <tr key={payment.id} className="border-b border-slate-800/70 hover:bg-slate-950/70 transition">
                <td className="px-4 py-4">{payment.transaction_id}</td>
                <td className="px-4 py-4">{payment.user_name}</td>
                <td className="px-4 py-4">Rp {Number(payment.amount).toLocaleString('id-ID')}</td>
                <td className="px-4 py-4 capitalize">
                  <span className={`inline-flex rounded-full px-3 py-1 text-xs font-semibold ${payment.status === 'paid' ? 'bg-emerald-500/15 text-emerald-200' : payment.status === 'pending' ? 'bg-amber-500/15 text-amber-200' : 'bg-rose-500/15 text-rose-200'}`}>
                    {payment.status}
                  </span>
                </td>
                <td className="px-4 py-4 capitalize">{payment.payment_method}</td>
              </tr>
            ))
          )}
        </tbody>
      </table>
    </div>
  </div>
);

export default PaymentsTable;
