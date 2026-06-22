<?php

declare(strict_types=1);

namespace OAsys\Migrator\Infrastructure;

use RuntimeException;

final class UploadSessionStore
{
    private string $storageDir;

    public function __construct(?string $storageDir = null)
    {
        $this->storageDir = $storageDir ?? dirname(__DIR__, 2) . '/storage/uploads';

        if (!is_dir($this->storageDir) && !mkdir($this->storageDir, 0775, true) && !is_dir($this->storageDir)) {
            throw new RuntimeException('Não foi possível criar o diretório de uploads.');
        }
    }

    public function create(string $sourcePath, string $extension): string
    {
        $sessionId = bin2hex(random_bytes(16));
        $targetPath = $this->pathFor($sessionId, $extension);

        if (!copy($sourcePath, $targetPath)) {
            throw new RuntimeException('Falha ao armazenar o arquivo enviado.');
        }

        return $sessionId;
    }

    public function getPath(string $sessionId): string
    {
        $matches = glob($this->storageDir . '/' . $sessionId . '.*') ?: [];

        if ($matches === []) {
            throw new RuntimeException('Sessão de upload expirada ou inválida.');
        }

        return $matches[0];
    }

    public function delete(string $sessionId): void
    {
        $matches = glob($this->storageDir . '/' . $sessionId . '.*') ?: [];

        foreach ($matches as $path) {
            @unlink($path);
        }
    }

    private function pathFor(string $sessionId, string $extension): string
    {
        $safeExtension = preg_replace('/[^a-zA-Z0-9]/', '', $extension) ?: 'xlsx';

        return $this->storageDir . '/' . $sessionId . '.' . $safeExtension;
    }
}
