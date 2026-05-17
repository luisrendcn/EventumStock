import { Camera } from 'lucide-react';

export function BarcodeScanner({ onDetected }) {
  return (
    <button className="tool-button" type="button" onClick={() => onDetected?.('7700000000001')} title="Escanear codigo">
      <Camera size={16} /> Scanner
    </button>
  );
}
