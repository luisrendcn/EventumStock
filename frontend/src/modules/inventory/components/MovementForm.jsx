import { Save } from 'lucide-react';

export function MovementForm({ type = 'entry' }) {
  return (
    <form className="panel grid gap-4 p-5 md:grid-cols-2">
      <input className="field" placeholder="Producto ID" />
      <input className="field" placeholder="Sede ID" />
      <input className="field" type="number" min="1" placeholder="Cantidad" />
      <input className="field" placeholder="Justificacion" />
      <button className="tool-button bg-pine text-white hover:border-pine hover:text-white"><Save size={16} /> Registrar {type === 'entry' ? 'entrada' : 'salida'}</button>
    </form>
  );
}
