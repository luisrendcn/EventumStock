import { AlertsPanel } from '../components/AlertsPanel.jsx';
import { PredictionWidget } from '../components/PredictionWidget.jsx';
import { StockChart } from '../components/StockChart.jsx';
import { StockSummaryCard } from '../components/StockSummaryCard.jsx';

export function DashboardPage() {
  return (
    <div className="space-y-6">
      <section className="grid gap-4 md:grid-cols-4">
        <StockSummaryCard label="Productos activos" value="50" accent="#12664f" />
        <StockSummaryCard label="Reservas activas" value="12" accent="#2563eb" />
        <StockSummaryCard label="Alertas sin leer" value="8" accent="#d97706" />
        <StockSummaryCard label="Riesgos criticos" value="3" accent="#d75b4a" />
      </section>
      <section className="grid gap-6 xl:grid-cols-[1fr_360px]">
        <StockChart />
        <div className="space-y-6">
          <PredictionWidget />
          <AlertsPanel />
        </div>
      </section>
    </div>
  );
}
