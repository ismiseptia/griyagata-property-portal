const StatsCard = ({ title, value, label, icon, className = '' }) => (
  <div className={`rounded-3xl border border-white/10 bg-slate-900/90 p-6 shadow-soft ${className}`}>
    <div className="flex items-center justify-between gap-4">
      <div>
        <p className="text-sm uppercase tracking-[0.35em] text-slate-500">{title}</p>
        <p className="mt-3 text-3xl font-semibold text-white">{value}</p>
      </div>
      <div className="rounded-3xl bg-slate-800/80 p-3 text-sky-300">{icon}</div>
    </div>
    {label && <p className="mt-4 text-sm text-slate-500">{label}</p>}
  </div>
);

export default StatsCard;
