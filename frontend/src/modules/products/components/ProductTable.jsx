import { Link } from 'react-router-dom';
import { Table } from '../../../shared/components/Table.jsx';
import { StockRiskBadge } from '../../../shared/components/StockRiskBadge.jsx';

export function ProductTable({ products }) {
  return (
    <Table
      columns={[
        { key: 'name', label: 'Producto', render: (row) => <Link className="font-medium text-sky" to={'/products/' + row.id}>{row.name}</Link> },
        { key: 'sku', label: 'SKU' },
        { key: 'barcode', label: 'Codigo' },
        { key: 'unit_of_measure', label: 'Unidad' },
        { key: 'risk', label: 'Estado', render: (row) => <StockRiskBadge available={row.qty_available ?? 0} min={row.stock_min ?? 0} /> },
      ]}
      rows={products}
    />
  );
}
