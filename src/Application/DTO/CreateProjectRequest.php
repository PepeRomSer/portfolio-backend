<?php

namespace App\Application\DTO;

readonly class CreateProjectRequest
{
    public function __construct(
        public string $title,
        public string $description,
        public string $url,
        public string $type

    ) {}
}