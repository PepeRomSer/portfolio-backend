<?php

namespace App\Infrastructure\ApiPlatform\Resource;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\GetCollection; // <--- Importante
use App\Infrastructure\ApiPlatform\State\Processor\CreateProjectProcessor;
use App\Infrastructure\ApiPlatform\State\Provider\ProjectCollectionProvider; // <--- Importante

#[ApiResource(
    shortName: 'Project',
    operations: [
        new Post(
            uriTemplate: '/projects', 
            processor: CreateProjectProcessor::class
        ),
        // Añadimos esto para leer la lista:
        new GetCollection(
            uriTemplate: '/projects',
            provider: ProjectCollectionProvider::class
        )
    ]
)]
class ProjectResource
{
    // ... tus propiedades (id, title, etc) siguen igual
    public ?string $id = null;
    public ?string $title = null;
    public ?string $description = null;
    public ?string $url = null;
    public ?string $type = null;
}