<?php

namespace App\Domain\Repository;

use App\Domain\Model\Project;

interface ProjectRepositoryInterface
{
    public function save(Project $project): void;
    public function findAll(): array;
}