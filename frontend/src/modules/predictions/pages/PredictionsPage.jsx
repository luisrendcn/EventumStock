import { Table } from '../../../shared/components/Table.jsx';
import { Badge } from '../../../shared/components/Badge.jsx';

export function PredictionsPage() {
  const rows = [{ id: 'p1', product: 'Cafe molido', avg_daily_consumption: 3.4, days_until_stockout: 4, is_reliable: true }];

  return <Table columns={[{ key: 'product', label: 'Producto' }, { key: 'avg_daily_consumption', label: 'Promedio diario' }, { key: 'days_until_stockout', label: 'Dias' }, { key: 'is_reliable', label: 'Confiable', render: (row) => <Badge tone={row.is_reliable ? 'green' : 'slate'}>{row.is_reliable ? 'Si' : 'No'}</Badge> }]} rows={rows} />;
}
