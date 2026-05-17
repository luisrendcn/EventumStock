export function Table({ columns, rows, empty = 'Sin datos' }) {
  return (
    <div className="overflow-hidden rounded-lg border border-slate-200 bg-white">
      <table className="w-full border-collapse text-left text-sm">
        <thead className="bg-mist text-xs uppercase text-slate-500">
          <tr>{columns.map((column) => <th className="px-4 py-3 font-semibold" key={column.key}>{column.label}</th>)}</tr>
        </thead>
        <tbody>
          {rows.length === 0 && <tr><td className="px-4 py-6 text-center text-slate-500" colSpan={columns.length}>{empty}</td></tr>}
          {rows.map((row, index) => (
            <tr className="border-t border-slate-100" key={row.id ?? index}>
              {columns.map((column) => <td className="px-4 py-3" key={column.key}>{column.render ? column.render(row) : row[column.key]}</td>)}
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}
