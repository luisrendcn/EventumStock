import { Area, AreaChart, CartesianGrid, ResponsiveContainer, Tooltip, XAxis, YAxis } from 'recharts';

const data = [
  { day: 'Lun', stock: 420 },
  { day: 'Mar', stock: 390 },
  { day: 'Mie', stock: 430 },
  { day: 'Jue', stock: 380 },
  { day: 'Vie', stock: 360 },
  { day: 'Sab', stock: 410 },
];

export function StockChart() {
  return (
    <section className="panel h-80 p-4">
      <h2 className="mb-4 font-semibold">Evolucion de stock</h2>
      <ResponsiveContainer height="85%" width="100%">
        <AreaChart data={data}>
          <CartesianGrid strokeDasharray="3 3" />
          <XAxis dataKey="day" />
          <YAxis />
          <Tooltip />
          <Area dataKey="stock" fill="#12664f33" stroke="#12664f" />
        </AreaChart>
      </ResponsiveContainer>
    </section>
  );
}
