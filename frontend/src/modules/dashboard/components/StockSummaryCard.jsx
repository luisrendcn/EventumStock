export function StockSummaryCard({ label, value, accent }) {
  return (
    <article className="panel p-4">
      <p className="text-sm font-medium text-slate-500">{label}</p>
      <strong className="mt-2 block text-3xl font-semibold" style={{ color: accent }}>{value}</strong>
    </article>
  );
}
