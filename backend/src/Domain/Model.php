<?php

declare(strict_types=1);

namespace OAsys\Migrator\Domain;

final readonly class Model
{
    /**
     * @param ModelField[] $fields
     */
    public function __construct(
        public string $id,
        public string $nome,
        public array $fields,
    ) {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'fields' => array_map(static fn (ModelField $field) => $field->toArray(), $this->fields),
        ];
    }
}
