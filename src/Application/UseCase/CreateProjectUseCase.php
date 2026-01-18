<?php

namespace App\Application\UseCase;

use App\Application\DTO\CreateProjectRequest;
use App\Domain\Model\Project;
use App\Domain\Repository\ProjectRepositoryInterface;
use Symfony\Component\Uid\Uuid;

class CreateProjectUseCase
{
    public function __construct(
        private ProjectRepositoryInterface $projectRepository
    ) {}

    public function __invoke(CreateProjectRequest $request): Project
    {
        // Aquí generamos el ID (puedes usar la librería uid de Symfony o generar uno random)
        $id = Uuid::v4()->toRfc4122(); 

        // Creamos la entidad de Dominio pura
        $project = new Project(
            $id,
            $request->title,
            $request->description,
            $request->url,
            $request->type
        );

        // Guardamos usando la interfaz (sin saber que es Doctrine)
        $this->projectRepository->save($project);

        return $project;
    }
}