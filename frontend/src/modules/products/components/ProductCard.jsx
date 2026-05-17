import { StockRiskBadge } from '../../../shared/components/StockRiskBadge.jsx';

export function ProductCard({ product }) {
  return (
    <article className="panel p-4">
      <h3 className="font-semibold">{product.name}</h3>
      <p className="mt-1 text-sm text-slate-500">{product.sku}</p>
      <div className="mt-3"><StockRiskBadge available={product.qty_available ?? 0} min={product.stock_min ?? 0} /></div>
    </article>
  );
}
