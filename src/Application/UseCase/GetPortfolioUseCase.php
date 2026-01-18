<?php

namespace App\Application\UseCase;

use App\Domain\Repository\ProjectRepositoryInterface;

class GetPortfolioUseCase
{
    public function __construct(
        private ProjectRepositoryInterface $projectRepository
    ) {}

    public function __invoke(): array
    {
        // Llama al repositorio (que implementamos antes con Doctrine)
        return $this->projectRepository->findAll();
    }
}