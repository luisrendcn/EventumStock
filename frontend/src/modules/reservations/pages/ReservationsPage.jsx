import { Table } from '../../../shared/components/Table.jsx';
import { Badge } from '../../../shared/components/Badge.jsx';

export function ReservationsPage() {
  const rows = [{ id: 'r1', product: 'Cafe molido', quantity: 2, expires: '00:12:41', status: 'ACTIVE' }];

  return <Table columns={[{ key: 'product', label: 'Producto' }, { key: 'quantity', label: 'Cantidad' }, { key: 'expires', label: 'Expira' }, { key: 'status', label: 'Estado', render: (row) => <Badge tone="blue">{row.status}</Badge> }]} rows={rows} />;
}
