import type { FieldMapping, Model } from '../types';

interface FieldMappingProps {
  model: Model | null;
  headers: string[];
  mapping: FieldMapping;
  onChange: (fieldId: string, sourceColumn: string) => void;
}

export function FieldMappingPanel({ model, headers, mapping, onChange }: FieldMappingProps) {
  if (!model) {
    return (
      <section className="card muted">
        <div className="card-header">
          <h2>3. Mapeamento</h2>
          <p>Selecione um modelo para mapear os campos</p>
        </div>
      </section>
    );
  }

  return (
    <section className="card">
      <div className="card-header">
        <h2>3. Mapeamento — {model.nome}</h2>
        <p>Indique qual coluna da planilha corresponde a cada campo do modelo</p>
      </div>

      <div className="mapping-table-wrapper">
        <table className="mapping-table">
          <thead>
            <tr>
              <th>Campo do modelo</th>
              <th>Coluna da planilha</th>
            </tr>
          </thead>
          <tbody>
            {model.fields.map((field) => (
              <tr key={field.id}>
                <td>{field.nome}</td>
                <td>
                  <select
                    value={mapping[field.id] ?? ''}
                    onChange={(event) => onChange(field.id, event.target.value)}
                  >
                    <option value="">— Não mapear —</option>
                    {headers.map((header) => (
                      <option key={header} value={header}>
                        {header}
                      </option>
                    ))}
                  </select>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </section>
  );
}
