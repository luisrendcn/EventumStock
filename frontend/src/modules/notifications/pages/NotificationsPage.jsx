import { Table } from '../../../shared/components/Table.jsx';
import { Badge } from '../../../shared/components/Badge.jsx';

export function NotificationsPage() {
  const rows = [{ id: 'n1', type: 'LOW_STOCK', message: 'Cafe molido por debajo del minimo' }];

  return <Table columns={[{ key: 'type', label: 'Tipo', render: (row) => <Badge tone="yellow">{row.type}</Badge> }, { key: 'message', label: 'Mensaje' }]} rows={rows} />;
}
