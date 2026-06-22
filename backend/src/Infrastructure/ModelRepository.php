<?php

declare(strict_types=1);

namespace OAsys\Migrator\Infrastructure;

use OAsys\Migrator\Domain\Model;
use OAsys\Migrator\Domain\ModelField;
use RuntimeException;

final class ModelRepository
{
    /** @var array<string, Model>|null */
    private ?array $models = null;

    public function findAll(): array
    {
        return array_values($this->loadModels());
    }

    public function findById(string $id): ?Model
    {
        return $this->loadModels()[$id] ?? null;
    }

    public function getById(string $id): Model
    {
        $model = $this->findById($id);

        if ($model === null) {
            throw new RuntimeException("Modelo '{$id}' não encontrado.");
        }

        return $model;
    }

    /**
     * @return array<string, Model>
     */
    private function loadModels(): array
    {
        if ($this->models !== null) {
            return $this->models;
        }

        $config = require dirname(__DIR__, 2) . '/config/models.php';
        $models = [];

        foreach ($config as $item) {
            $fields = array_map(
                static fn (array $field) => new ModelField($field['id'], $field['nome']),
                $item['fields'],
            );

            $models[$item['id']] = new Model($item['id'], $item['nome'], $fields);
        }

        $this->models = $models;

        return $models;
    }
}
