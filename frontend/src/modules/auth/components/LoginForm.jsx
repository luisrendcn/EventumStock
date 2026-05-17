import { LogIn } from 'lucide-react';
import { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useAuth } from '../hooks/useAuth';

export function LoginForm() {
  const navigate = useNavigate();
  const { loginMutation } = useAuth();
  const [form, setForm] = useState({ email: 'usuario1@inventario.local', password: 'password' });

  async function submit(event) {
    event.preventDefault();
    await loginMutation.mutateAsync(form);
    navigate('/dashboard');
  }

  return (
    <form className="panel w-full max-w-md space-y-4 p-6" onSubmit={submit}>
      <div>
        <h1 className="text-2xl font-semibold text-ink">Inventario</h1>
        <p className="mt-1 text-sm text-slate-500">Acceso operativo para sedes y tienda principal</p>
      </div>
      <input className="field" type="email" value={form.email} onChange={(event) => setForm({ ...form, email: event.target.value })} />
      <input className="field" type="password" value={form.password} onChange={(event) => setForm({ ...form, password: event.target.value })} />
      {loginMutation.isError && <p className="rounded-md bg-rose-50 p-3 text-sm text-rose-700">No fue posible iniciar sesion.</p>}
      <button className="tool-button w-full bg-pine text-white hover:border-pine hover:text-white" disabled={loginMutation.isPending}><LogIn size={17} /> Entrar</button>
    </form>
  );
}
