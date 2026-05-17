import { Table } from '../../../shared/components/Table.jsx';
import { Badge } from '../../../shared/components/Badge.jsx';

export function ExpirationPage() {
  const rows = [{ id: 'b1', product: 'Yogur natural', expiration_date: '2026-05-20', discount_pct: 40 }];

  return <Table columns={[{ key: 'product', label: 'Producto' }, { key: 'expiration_date', label: 'Vence' }, { key: 'discount_pct', label: 'Descuento', render: (row) => <Badge tone={row.discount_pct >= 40 ? 'red' : 'yellow'}>{row.discount_pct}%</Badge> }]} rows={rows} />;
}
