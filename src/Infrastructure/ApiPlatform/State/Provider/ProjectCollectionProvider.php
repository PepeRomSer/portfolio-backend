<?php

namespace App\Infrastructure\ApiPlatform\State\Provider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Application\UseCase\GetPortfolioUseCase;
use App\Infrastructure\ApiPlatform\Resource\ProjectResource;
use App\Domain\Model\Project;

class ProjectCollectionProvider implements ProviderInterface
{
    public function __construct(
        private GetPortfolioUseCase $getPortfolioUseCase
    ) {}

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        // 1. Ejecutamos el Caso de Uso para obtener las entidades del Dominio
        $domainProjects = ($this->getPortfolioUseCase)();

        // 2. Mapeamos cada Entidad de Dominio a un Recurso de API
        // (Esto es clave para no exponer tu dominio directamente)
        $resources = [];
        foreach ($domainProjects as $project) {
            /** @var Project $project */
            $resource = new ProjectResource();
            $resource->id = $project->getId();
            $resource->title = $project->getTitle();
            $resource->description = $project->getDescription();
            $resource->url = $project->getUrl();
            $resource->type = $project->getType();
            
            $resources[] = $resource;
        }

        return $resources;
    }
}