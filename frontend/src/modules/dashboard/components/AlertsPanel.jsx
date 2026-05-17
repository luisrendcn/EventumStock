import { AlertTriangle } from 'lucide-react';
import { Badge } from '../../../shared/components/Badge.jsx';

export function AlertsPanel() {
  const alerts = [
    ['LOW_STOCK', 'Leche entera por debajo del minimo', 'yellow'],
    ['EXPIRING', 'Lote de yogur vence en 3 dias', 'red'],
    ['RISK', 'Arroz con riesgo de agotamiento', 'blue'],
  ];

  return (
    <section className="panel p-4">
      <h2 className="mb-3 flex items-center gap-2 font-semibold"><AlertTriangle size={18} /> Alertas activas</h2>
      <div className="space-y-3">
        {alerts.map(([type, message, tone]) => (
          <div className="flex items-center justify-between rounded-md border border-slate-100 p-3" key={message}>
            <span className="text-sm">{message}</span>
            <Badge tone={tone}>{type}</Badge>
          </div>
        ))}
      </div>
    </section>
  );
}
