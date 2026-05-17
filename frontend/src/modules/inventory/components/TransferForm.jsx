import { Repeat } from 'lucide-react';
import { useState } from 'react';
import { useInventory } from '../hooks/useInventory';

export function TransferForm() {
  const { transferMutation } = useInventory();
  const [form, setForm] = useState({ product_id: '', from_location_id: '', to_location_id: '', quantity: 1, reason: '' });

  return (
    <form className="panel grid gap-4 p-5 md:grid-cols-2" onSubmit={(event) => { event.preventDefault(); transferMutation.mutate(form); }}>
      <input className="field" placeholder="Producto ID" value={form.product_id} onChange={(event) => setForm({ ...form, product_id: event.target.value })} />
      <input className="field" placeholder="Sede origen" value={form.from_location_id} onChange={(event) => setForm({ ...form, from_location_id: event.target.value })} />
      <input className="field" placeholder="Sede destino" value={form.to_location_id} onChange={(event) => setForm({ ...form, to_location_id: event.target.value })} />
      <input className="field" type="number" min="1" value={form.quantity} onChange={(event) => setForm({ ...form, quantity: Number(event.target.value) })} />
      <input className="field md:col-span-2" placeholder="Motivo" value={form.reason} onChange={(event) => setForm({ ...form, reason: event.target.value })} />
      <button className="tool-button bg-pine text-white hover:border-pine hover:text-white"><Repeat size={16} /> Transferir</button>
      {transferMutation.isSuccess && <p className="text-sm text-emerald-700">Transferencia enviada.</p>}
    </form>
  );
}
