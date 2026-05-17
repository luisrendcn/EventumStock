import { AlertTriangle, BarChart3, Boxes, ClipboardList, Gauge, Package, Repeat, Timer, FileDown } from 'lucide-react';
import { NavLink } from 'react-router-dom';

const items = [
  ['Dashboard', '/dashboard', Gauge],
  ['Productos', '/products', Package],
  ['Inventario', '/inventory', Boxes],
  ['Transferir', '/inventory/transfer', Repeat],
  ['Reservas', '/reservations', ClipboardList],
  ['Caducidad', '/expiration', Timer],
  ['Reportes', '/reports', FileDown],
  ['Alertas', '/notifications', AlertTriangle],
  ['Predicciones', '/predictions', BarChart3],
];

export function Sidebar() {
  return (
    <aside className="flex h-screen w-64 flex-col border-r border-slate-200 bg-white">
      <div className="flex h-16 items-center border-b border-slate-200 px-6">
        <div className="grid h-9 w-9 place-items-center rounded-md bg-pine text-white font-bold">I</div>
        <span className="ml-3 font-semibold">Inventario</span>
      </div>
      <nav className="space-y-1 p-3">
        {items.map(([label, to, Icon]) => (
          <NavLink className={({ isActive }) => 'flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium ' + (isActive ? 'bg-pine text-white' : 'text-slate-600 hover:bg-mist hover:text-ink')} key={to} to={to}>
            <Icon size={17} />
            {label}
          </NavLink>
        ))}
      </nav>
    </aside>
  );
}
