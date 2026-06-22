import type { Model } from '../types';

interface ModelSelectorProps {
  models: Model[];
  selectedModelId: string | null;
  disabled?: boolean;
  onSelect: (modelId: string) => void;
}

export function ModelSelector({ models, selectedModelId, disabled, onSelect }: ModelSelectorProps) {
  return (
    <section className="card">
      <div className="card-header">
        <h2>2. Modelo</h2>
        <p>Escolha o modelo de destino da migração</p>
      </div>

      <div className="model-grid">
        {models.map((model) => (
          <button
            key={model.id}
            type="button"
            className={`model-option ${selectedModelId === model.id ? 'selected' : ''}`}
            disabled={disabled}
            onClick={() => onSelect(model.id)}
          >
            <span className="model-name">{model.nome}</span>
            <span className="model-fields">{model.fields.length} campos</span>
          </button>
        ))}
      </div>
    </section>
  );
}
