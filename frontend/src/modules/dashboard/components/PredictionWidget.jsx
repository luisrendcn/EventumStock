import { TrendingDown } from 'lucide-react';

export function PredictionWidget() {
  return (
    <section className="panel p-4">
      <h2 className="mb-3 flex items-center gap-2 font-semibold"><TrendingDown size={18} /> Prediccion critica</h2>
      <div className="rounded-md bg-rose-50 p-4 text-rose-800">
        <p className="text-sm font-medium">Cafe molido</p>
        <p className="mt-1 text-2xl font-semibold">4 dias</p>
      </div>
    </section>
  );
}
