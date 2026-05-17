import { Download } from 'lucide-react';

export function ReportsPage() {
  return (
    <section className="panel max-w-2xl p-5">
      <h2 className="mb-4 text-xl font-semibold">Reportes</h2>
      <div className="grid gap-3 md:grid-cols-3">
        {['Movimientos', 'Agotados', 'Caducidad'].map((label) => <button className="tool-button" key={label}><Download size={16} /> {label}</button>)}
      </div>
    </section>
  );
}
