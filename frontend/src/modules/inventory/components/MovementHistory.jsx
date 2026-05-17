import { Table } from '../../../shared/components/Table.jsx';

export function MovementHistory() {
  const rows = [
    { id: 'm1', type: 'IN', quantity: 20, created_at: '2026-05-17' },
    { id: 'm2', type: 'OUT', quantity: 4, created_at: '2026-05-17' },
  ];

  return <Table columns={[{ key: 'type', label: 'Tipo' }, { key: 'quantity', label: 'Cantidad' }, { key: 'created_at', label: 'Fecha' }]} rows={rows} />;
}
