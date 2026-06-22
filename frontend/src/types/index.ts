export interface ModelField {
  id: string;
  nome: string;
}

export interface Model {
  id: string;
  nome: string;
  fields: ModelField[];
}

export interface UploadResponse {
  sessionId: string;
  fileName: string;
  headers: string[];
  preview: Record<string, string>[];
  rowCount: number;
}

export type FieldMapping = Record<string, string>;
