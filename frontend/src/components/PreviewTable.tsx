const MAX_PREVIEW_COLUMNS = 8;

interface PreviewTableProps {
  headers: string[];
  preview: Record<string, string>[];
}

export function PreviewTable({ headers, preview }: PreviewTableProps) {
  if (preview.length === 0) {
    return null;
  }

  const visibleHeaders = headers.slice(0, MAX_PREVIEW_COLUMNS);
  const hiddenColumnCount = headers.length - visibleHeaders.length;

  return (
    <section className="card preview-card">
      <div className="card-header">
        <h2>Pré-visualização</h2>
        <p>
          Primeiras {preview.length} linha(s) · {headers.length} coluna(s)
          {hiddenColumnCount > 0 && ` · exibindo ${visibleHeaders.length}`}
        </p>
      </div>

      <div className="preview-table-wrapper">
        <table className="preview-table">
          <thead>
            <tr>
              {visibleHeaders.map((header) => (
                <th key={header} title={header}>
                  {header}
                </th>
              ))}
              {hiddenColumnCount > 0 && (
                <th className="preview-more-col" title={`Mais ${hiddenColumnCount} coluna(s)`}>
                  +{hiddenColumnCount}
                </th>
              )}
            </tr>
          </thead>
          <tbody>
            {preview.map((row, index) => (
              <tr key={index}>
                {visibleHeaders.map((header) => (
                  <td key={header} title={row[header] ?? ''}>
                    {row[header] ?? ''}
                  </td>
                ))}
                {hiddenColumnCount > 0 && <td className="preview-more-col">…</td>}
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </section>
  );
}
