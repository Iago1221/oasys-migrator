<?php

declare(strict_types=1);

namespace OAsys\Migrator\Domain;

final readonly class ModelField
{
    public function __construct(
        public string $id,
        public string $nome,
    ) {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
        ];
    }
}
