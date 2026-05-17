import { Plus, Search } from 'lucide-react';
import { useState } from 'react';
import { ProductForm } from '../components/ProductForm.jsx';
import { ProductTable } from '../components/ProductTable.jsx';
import { useProducts } from '../hooks/useProducts';

const fallback = [
  { id: '1', name: 'Cafe molido', sku: 'SKU-001', barcode: '7700000000001', unit_of_measure: 'unidad', stock_min: 5, qty_available: 4 },
  { id: '2', name: 'Arroz premium', sku: 'SKU-002', barcode: '7700000000002', unit_of_measure: 'kg', stock_min: 10, qty_available: 28 },
];

export function ProductsPage({ mode }) {
  const [filters, setFilters] = useState({ name: '' });
  const { data = fallback } = useProducts(filters);

  return (
    <div className="space-y-5">
      <div className="flex items-center justify-between">
        <h2 className="text-xl font-semibold">Productos</h2>
        <a className="tool-button" href="/products/new"><Plus size={16} /> Nuevo</a>
      </div>
      <div className="panel flex items-center gap-3 p-4">
        <Search size={18} className="text-slate-400" />
        <input className="field" placeholder="Buscar por nombre" value={filters.name} onChange={(event) => setFilters({ name: event.target.value })} />
      </div>
      {mode === 'create' && <section className="panel p-5"><ProductForm /></section>}
      <ProductTable products={Array.isArray(data) ? data : fallback} />
    </div>
  );
}
