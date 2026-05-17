import { X } from 'lucide-react';

export function Modal({ open, title, children, onClose }) {
  if (!open) return null;

  return (
    <div className="fixed inset-0 z-50 grid place-items-center bg-slate-950/40 p-4">
      <section className="w-full max-w-xl rounded-lg bg-white shadow-xl">
        <header className="flex items-center justify-between border-b border-slate-200 px-5 py-4">
          <h2 className="text-base font-semibold">{title}</h2>
          <button aria-label="Cerrar" className="tool-button h-8 w-8 p-0" onClick={onClose}><X size={16} /></button>
        </header>
        <div className="p-5">{children}</div>
      </section>
    </div>
  );
}
