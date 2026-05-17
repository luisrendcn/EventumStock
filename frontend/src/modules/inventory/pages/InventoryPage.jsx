import { MovementForm } from '../components/MovementForm.jsx';
import { StockTable } from '../components/StockTable.jsx';

const rows = [
  { id: '1', product_id: 'Cafe molido', location_id: 'Sede Norte', qty_available: 4, qty_reserved: 2 },
  { id: '2', product_id: 'Arroz premium', location_id: 'Sede Centro', qty_available: 28, qty_reserved: 0 },
];

export function InventoryPage({ intent }) {
  return (
    <div className="space-y-5">
      <h2 className="text-xl font-semibold">Inventario por sede</h2>
      {intent && <MovementForm type={intent} />}
      <StockTable rows={rows} />
    </div>
  );
}
