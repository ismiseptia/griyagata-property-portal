import { NavLink } from 'react-router-dom';
import { FiHome, FiUsers, FiCreditCard, FiBarChart2, FiLogOut } from 'react-icons/fi';

const links = [
  { label: 'Dashboard', path: '/dashboard', icon: <FiHome className="w-4 h-4" /> },
  { label: 'Pengguna', path: '/dashboard#users', icon: <FiUsers className="w-4 h-4" /> },
  { label: 'Pembayaran', path: '/dashboard#payments', icon: <FiCreditCard className="w-4 h-4" /> },
  { label: 'Statistik', path: '/dashboard#stats', icon: <FiBarChart2 className="w-4 h-4" /> },
];

const Sidebar = ({ onLogout }) => (
  <aside className="hidden w-80 shrink-0 flex-col border-r border-white/10 bg-slate-950/90 p-6 text-slate-300 lg:flex">
    <div className="mb-10">
      <span className="text-xs uppercase tracking-[0.35em] text-sky-300/80">Admin Panel</span>
      <h2 className="mt-4 text-3xl font-bold text-white">GriyaGata</h2>
      <p className="mt-2 text-sm leading-relaxed text-slate-500">SaaS-style control center for user and payment operations.</p>
    </div>

    <nav className="space-y-2">
      {links.map((item) => (
        <NavLink
          key={item.path}
          to={item.path}
          className={({ isActive }) =>
            `group flex items-center gap-3 rounded-3xl px-4 py-3 text-sm font-semibold transition ${isActive ? 'bg-slate-800 text-white shadow-soft' : 'hover:bg-slate-900/80 hover:text-white'}`
          }
        >
          {item.icon}
          {item.label}
        </NavLink>
      ))}
    </nav>

    <button
      type="button"
      onClick={onLogout}
      className="mt-auto inline-flex items-center justify-center gap-2 rounded-3xl bg-slate-900 px-4 py-3 text-sm font-semibold text-slate-200 transition hover:bg-red-500 hover:text-white"
    >
      <FiLogOut className="w-4 h-4" />
      Logout
    </button>
  </aside>
);

export default Sidebar;
