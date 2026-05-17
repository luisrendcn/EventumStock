import { Bell, LogOut, MapPin } from 'lucide-react';
import { useAuthContext } from '../context/AuthContext.jsx';
import { useLocationContext } from '../context/LocationContext.jsx';

export function Navbar() {
  const { user, logout } = useAuthContext();
  const { locationId, setLocationId } = useLocationContext();

  return (
    <header className="flex h-16 items-center justify-between border-b border-slate-200 bg-white px-6">
      <div>
        <p className="text-xs font-semibold uppercase text-slate-500">Modulo de Gestion de Inventario</p>
        <h1 className="text-lg font-semibold text-ink">Operacion de stock</h1>
      </div>
      <div className="flex items-center gap-3">
        <label className="flex items-center gap-2 text-sm text-slate-600">
          <MapPin size={16} />
          <input className="field w-44" placeholder="Sede activa" value={locationId} onChange={(event) => setLocationId(event.target.value)} />
        </label>
        <button className="tool-button" title="Notificaciones"><Bell size={16} /></button>
        <span className="text-sm text-slate-600">{user?.name ?? 'Invitado'}</span>
        <button className="tool-button" onClick={logout} title="Cerrar sesion"><LogOut size={16} /></button>
      </div>
    </header>
  );
}
