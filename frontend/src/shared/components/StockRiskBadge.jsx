import { Badge } from './Badge.jsx';

export function StockRiskBadge({ available = 0, min = 0 }) {
  if (available <= 0) return <Badge tone="red">Agotado</Badge>;
  if (available <= min) return <Badge tone="yellow">Bajo</Badge>;
  return <Badge tone="green">Sano</Badge>;
}
