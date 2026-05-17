import { Table } from '../../../shared/components/Table.jsx';

export function StockTable({ rows }) {
  return <Table columns={[{ key: 'product_id', label: 'Producto' }, { key: 'location_id', label: 'Sede' }, { key: 'qty_available', label: 'Disponible' }, { key: 'qty_reserved', label: 'Reservado' }]} rows={rows} />;
}
