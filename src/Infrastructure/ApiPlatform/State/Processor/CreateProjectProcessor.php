<?php

namespace App\Infrastructure\ApiPlatform\State\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Application\DTO\CreateProjectRequest;
use App\Application\UseCase\CreateProjectUseCase;
use App\Infrastructure\ApiPlatform\Resource\ProjectResource;

class CreateProjectProcessor implements ProcessorInterface
{
    public function __construct(
        private CreateProjectUseCase $createProjectUseCase
    ) {}

    /**
     * @param ProjectResource $data
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): ProjectResource
    {
        // 1. Convertimos el Recurso de API al DTO de Aplicación
        $request = new CreateProjectRequest(
            $data->title,
            $data->description,
            $data->url,
            $data->type
        );

        // 2. Ejecutamos el Caso de Uso
        $domainProject = ($this->createProjectUseCase)($request);

        // 3. Mapeamos la respuesta de vuelta al Recurso de API para que el frontend lo vea
        $result = new ProjectResource();
        $result->id = $domainProject->getId();
        $result->title = $domainProject->getTitle();
        $result->description = $domainProject->getDescription();
        $result->url = $domainProject->getUrl();

        return $result;
    }
}