<?php

declare(strict_types=1);

namespace iportal\api\DTO;

use iportal\api\models\Vacancy;
use JsonSerializable;

class VacancyDTO implements JsonSerializable
{
    private int $id;

    private string $description;

    private string $title;

    private string $salary;

    public function __construct(?Vacancy $vacancy)
    {
        $this->id = $vacancy->id ?? 0;
        $this->title = $vacancy->title ?? '';
        $this->description = $vacancy->description ?? '';
        $this->salary = (string)$vacancy->salary ?? '';
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->getId(),
            'title' => $this->getTitle(),
            'description' => $this->getDescription(),
            'salary' => $this->getSalary(),
        ];
    }

    public function getId(): int
    {
        return $this->id ?: 0;
    }

    public function getTitle(): string
    {
        return $this->title ?: '';
    }

    public function getDescription(): string
    {
        return $this->description ?: '';
    }

    public function getSalary(): string
    {
        return $this->salary ?: '';
    }
}