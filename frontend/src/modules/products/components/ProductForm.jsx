import { Save } from 'lucide-react';
import { useState } from 'react';
import { BarcodeScanner } from './BarcodeScanner.jsx';

export function ProductForm({ onSubmit }) {
  const [form, setForm] = useState({ name: '', sku: '', barcode: '', stock_min: 5, stock_max: 100 });

  return (
    <form className="grid gap-4 md:grid-cols-2" onSubmit={(event) => { event.preventDefault(); onSubmit?.(form); }}>
      <input className="field" placeholder="Nombre" value={form.name} onChange={(event) => setForm({ ...form, name: event.target.value })} />
      <input className="field" placeholder="SKU" value={form.sku} onChange={(event) => setForm({ ...form, sku: event.target.value })} />
      <div className="flex gap-2">
        <input className="field" placeholder="Codigo de barras" value={form.barcode} onChange={(event) => setForm({ ...form, barcode: event.target.value })} />
        <BarcodeScanner onDetected={(barcode) => setForm({ ...form, barcode })} />
      </div>
      <input className="field" placeholder="Unidad" defaultValue="unidad" />
      <input className="field" type="number" value={form.stock_min} onChange={(event) => setForm({ ...form, stock_min: Number(event.target.value) })} />
      <input className="field" type="number" value={form.stock_max} onChange={(event) => setForm({ ...form, stock_max: Number(event.target.value) })} />
      <button className="tool-button bg-pine text-white hover:border-pine hover:text-white"><Save size={16} /> Guardar</button>
    </form>
  );
}
