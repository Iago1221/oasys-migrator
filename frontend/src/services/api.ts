import type { FieldMapping, Model, UploadResponse } from '../types';

const API_BASE = import.meta.env.VITE_API_URL ?? '/api';

async function handleJson<T>(response: Response): Promise<T> {
  if (!response.ok) {
    const body = await response.json().catch(() => ({ error: 'Erro desconhecido.' }));
    throw new Error(body.error ?? `Erro HTTP ${response.status}`);
  }

  return response.json() as Promise<T>;
}

export async function fetchModels(): Promise<Model[]> {
  const data = await handleJson<{ models: Model[] }>(await fetch(`${API_BASE}/models`));
  return data.models;
}

export async function uploadSpreadsheet(file: File): Promise<UploadResponse> {
  const formData = new FormData();
  formData.append('file', file);

  const response = await fetch(`${API_BASE}/upload`, {
    method: 'POST',
    body: formData,
  });

  return handleJson<UploadResponse>(response);
}

export async function exportSpreadsheet(
  sessionId: string,
  modelId: string,
  mapping: FieldMapping,
): Promise<Blob> {
  const response = await fetch(`${API_BASE}/export`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ sessionId, modelId, mapping }),
  });

  if (!response.ok) {
    const body = await response.json().catch(() => ({ error: 'Erro ao exportar.' }));
    throw new Error(body.error ?? `Erro HTTP ${response.status}`);
  }

  return response.blob();
}
