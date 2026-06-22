import { useRef } from 'react';

interface FileUploadProps {
  fileName: string | null;
  rowCount: number | null;
  disabled?: boolean;
  onFileSelect: (file: File) => void;
}

export function FileUpload({ fileName, rowCount, disabled, onFileSelect }: FileUploadProps) {
  const inputRef = useRef<HTMLInputElement>(null);

  return (
    <section className="card">
      <div className="card-header">
        <h2>1. Arquivo à importar</h2>
        <p>Envie a planilha bruta (.xlsx, .xls ou .csv)</p>
      </div>

      <div
        className={`dropzone ${disabled ? 'disabled' : ''}`}
        onClick={() => !disabled && inputRef.current?.click()}
        onDragOver={(event) => event.preventDefault()}
        onDrop={(event) => {
          event.preventDefault();
          if (disabled) return;
          const file = event.dataTransfer.files[0];
          if (file) onFileSelect(file);
        }}
      >
        <input
          ref={inputRef}
          type="file"
          accept=".xlsx,.xls,.csv"
          hidden
          disabled={disabled}
          onChange={(event) => {
            const file = event.target.files?.[0];
            if (file) onFileSelect(file);
          }}
        />
        <span className="dropzone-icon">📄</span>
        <p>Clique ou arraste o arquivo aqui</p>
        {fileName && (
          <p className="file-meta">
            <strong>{fileName}</strong>
            {rowCount !== null && ` — ${rowCount} linha(s) detectada(s)`}
          </p>
        )}
      </div>
    </section>
  );
}
