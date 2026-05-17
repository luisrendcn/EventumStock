import { StockRiskBadge } from '../../../shared/components/StockRiskBadge.jsx';

export function StockIndicator({ available, min }) {
  return <StockRiskBadge available={available} min={min} />;
}
