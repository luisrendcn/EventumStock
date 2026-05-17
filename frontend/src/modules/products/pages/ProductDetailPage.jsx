import { useParams } from 'react-router-dom';
import { MovementHistory } from '../../inventory/components/MovementHistory.jsx';

export function ProductDetailPage() {
  const { id } = useParams();

  return (
    <div className="space-y-5">
      <section className="panel p-5">
        <p className="text-sm text-slate-500">Producto</p>
        <h2 className="text-xl font-semibold">{id}</h2>
      </section>
      <MovementHistory productId={id} />
    </div>
  );
}
