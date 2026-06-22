import { useCallback, useEffect, useMemo, useState } from 'react';
import { exportSpreadsheet, fetchModels, uploadSpreadsheet } from './services/api';
import type { FieldMapping, Model, UploadResponse } from './types';
import { FileUpload } from './components/FileUpload';
import { ModelSelector } from './components/ModelSelector';
import { FieldMappingPanel } from './components/FieldMapping';
import { PreviewTable } from './components/PreviewTable';
import './App.css';

function downloadBlob(blob: Blob, fileName: string) {
  const url = URL.createObjectURL(blob);
  const anchor = document.createElement('a');
  anchor.href = url;
  anchor.download = fileName;
  anchor.click();
  URL.revokeObjectURL(url);
}

function App() {
  const [models, setModels] = useState<Model[]>([]);
  const [upload, setUpload] = useState<UploadResponse | null>(null);
  const [selectedModelId, setSelectedModelId] = useState<string | null>(null);
  const [mapping, setMapping] = useState<FieldMapping>({});
  const [loading, setLoading] = useState(false);
  const [exporting, setExporting] = useState(false);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    fetchModels()
      .then(setModels)
      .catch((err: Error) => setError(err.message));
  }, []);

  const selectedModel = useMemo(
    () => models.find((model) => model.id === selectedModelId) ?? null,
    [models, selectedModelId],
  );

  const handleFileSelect = useCallback(async (file: File) => {
    setLoading(true);
    setError(null);
    setMapping({});
    setSelectedModelId(null);

    try {
      const response = await uploadSpreadsheet(file);
      setUpload(response);
    } catch (err) {
      setUpload(null);
      setError(err instanceof Error ? err.message : 'Falha no upload.');
    } finally {
      setLoading(false);
    }
  }, []);

  const handleModelSelect = useCallback(
    (modelId: string) => {
      const model = models.find((item) => item.id === modelId);
      if (!model || !upload) return;

      setSelectedModelId(modelId);

      const autoMapping: FieldMapping = {};

      for (const field of model.fields) {
        const match = upload.headers.find(
          (header) => header.trim().toLowerCase() === field.nome.trim().toLowerCase(),
        );
        autoMapping[field.id] = match ?? '';
      }

      setMapping(autoMapping);
    },
    [models, upload],
  );

  const handleMappingChange = useCallback((fieldId: string, sourceColumn: string) => {
    setMapping((current) => ({ ...current, [fieldId]: sourceColumn }));
  }, []);

  const handleExport = useCallback(async () => {
    if (!upload || !selectedModelId || !selectedModel) return;

    setExporting(true);
    setError(null);

    try {
      const blob = await exportSpreadsheet(upload.sessionId, selectedModelId, mapping);
      downloadBlob(blob, `${selectedModel.nome}_migrado.xlsx`);
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Falha na exportação.');
    } finally {
      setExporting(false);
    }
  }, [upload, selectedModelId, selectedModel, mapping]);

  const canExport = Boolean(upload && selectedModelId && !exporting);

  return (
    <div className="app">
      <header className="app-header">
        <div>
          <p className="eyebrow">OAsys Ecosystem</p>
          <h1>Migrador de Planilhas</h1>
          <p className="subtitle">
            Importe dados brutos, mapeie colunas para um modelo e exporte a planilha formatada.
          </p>
        </div>
      </header>

      {error && <div className="alert error">{error}</div>}
      {loading && <div className="alert info">Processando planilha...</div>}

      <main className="layout">
        <div className="column">
          <FileUpload
            fileName={upload?.fileName ?? null}
            rowCount={upload?.rowCount ?? null}
            disabled={loading}
            onFileSelect={handleFileSelect}
          />
          <ModelSelector
            models={models}
            selectedModelId={selectedModelId}
            disabled={!upload || loading}
            onSelect={handleModelSelect}
          />
        </div>

        <div className="column">
          <FieldMappingPanel
            model={selectedModel}
            headers={upload?.headers ?? []}
            mapping={mapping}
            onChange={handleMappingChange}
          />

          {upload && <PreviewTable headers={upload.headers} preview={upload.preview} />}

          <section className="card export-card">
            <div className="card-header">
              <h2>4. Exportar</h2>
              <p>Gera planilha com colunas do modelo e valores mapeados</p>
            </div>
            <button
              type="button"
              className="export-button"
              disabled={!canExport}
              onClick={handleExport}
            >
              {exporting ? 'Exportando...' : 'Exportar planilha formatada'}
            </button>
          </section>
        </div>
      </main>
    </div>
  );
}

export default App;
