<?php

declare(strict_types=1);

namespace OAsys\Migrator\Http;

use OAsys\Migrator\Infrastructure\ModelRepository;
use OAsys\Migrator\Infrastructure\SpreadsheetService;
use OAsys\Migrator\Infrastructure\UploadSessionStore;
use RuntimeException;
use Throwable;

final class Router
{
    public function __construct(
        private readonly ModelRepository $modelRepository,
        private readonly SpreadsheetService $spreadsheetService,
        private readonly UploadSessionStore $uploadSessionStore,
    ) {
    }

    public function dispatch(string $method, string $path): void
    {
        try {
            if ($method === 'OPTIONS') {
                http_response_code(204);
                return;
            }

            if ($method === 'GET' && $path === '/api/health') {
                JsonResponse::send(['status' => 'ok']);
                return;
            }

            if ($method === 'GET' && $path === '/api/models') {
                $models = array_map(static fn ($model) => $model->toArray(), $this->modelRepository->findAll());
                JsonResponse::send(['models' => $models]);
                return;
            }

            if ($method === 'GET' && preg_match('#^/api/models/([a-z0-9_-]+)$#', $path, $matches) === 1) {
                $model = $this->modelRepository->findById($matches[1]);

                if ($model === null) {
                    JsonResponse::error('Modelo não encontrado.', 404);
                    return;
                }

                JsonResponse::send(['model' => $model->toArray()]);
                return;
            }

            if ($method === 'POST' && $path === '/api/upload') {
                $this->handleUpload();
                return;
            }

            if ($method === 'POST' && $path === '/api/export') {
                $this->handleExport();
                return;
            }

            JsonResponse::error('Rota não encontrada.', 404);
        } catch (Throwable $exception) {
            JsonResponse::error($exception->getMessage(), 500);
        }
    }

    private function handleUpload(): void
    {
        if (!isset($_FILES['file']) || !is_array($_FILES['file'])) {
            JsonResponse::error('Arquivo não enviado.');
            return;
        }

        $file = $_FILES['file'];

        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            JsonResponse::error('Falha no upload do arquivo.');
            return;
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        $originalName = (string) ($file['name'] ?? 'planilha.xlsx');
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (!in_array($extension, ['xlsx', 'xls', 'csv'], true)) {
            JsonResponse::error('Formato não suportado. Use .xlsx, .xls ou .csv.');
            return;
        }

        $parsed = $this->spreadsheetService->parse($tmpPath);
        $sessionId = $this->uploadSessionStore->create($tmpPath, $extension);
        $preview = array_slice($parsed['rows'], 0, 5);

        JsonResponse::send([
            'sessionId' => $sessionId,
            'fileName' => $originalName,
            'headers' => $parsed['headers'],
            'preview' => $preview,
            'rowCount' => $parsed['rowCount'],
        ]);
    }

    private function handleExport(): void
    {
        $payload = $this->readJsonBody();

        $sessionId = (string) ($payload['sessionId'] ?? '');
        $modelId = (string) ($payload['modelId'] ?? '');
        $mapping = $payload['mapping'] ?? null;

        if ($sessionId === '' || $modelId === '' || !is_array($mapping)) {
            JsonResponse::error('Parâmetros inválidos. Informe sessionId, modelId e mapping.');
            return;
        }

        $model = $this->modelRepository->getById($modelId);
        $sourcePath = $this->uploadSessionStore->getPath($sessionId);
        $parsed = $this->spreadsheetService->parse($sourcePath);

        $normalizedMapping = [];

        foreach ($model->fields as $field) {
            $sourceColumn = $payload['mapping'][$field->id] ?? '';
            $normalizedMapping[$field->id] = is_string($sourceColumn) ? $sourceColumn : '';
        }

        $exportPath = $this->spreadsheetService->export($model, $parsed['rows'], $normalizedMapping);
        $downloadName = $model->nome . '_migrado.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $downloadName . '"');
        header('Content-Length: ' . (string) filesize($exportPath));
        readfile($exportPath);

        @unlink($exportPath);
    }

    private function readJsonBody(): array
    {
        $raw = file_get_contents('php://input');

        if ($raw === false || trim($raw) === '') {
            throw new RuntimeException('Corpo da requisição vazio.');
        }

        $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);

        if (!is_array($decoded)) {
            throw new RuntimeException('JSON inválido.');
        }

        return $decoded;
    }
}
