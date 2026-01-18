<?php

namespace App\Infrastructure\ApiPlatform\Resource;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use App\Infrastructure\ApiPlatform\State\Processor\ContactProcessor;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    shortName: 'Contact',
    operations: [
        new Post(
            uriTemplate: '/contact',
            processor: ContactProcessor::class,
            output: false // No devolvemos ningún objeto al terminar, solo un 202 Accepted
        )
    ]
)]
class ContactResource
{
    #[Assert\NotBlank]
    public ?string $name = null;

    #[Assert\NotBlank]
    #[Assert\Email]
    public ?string $email = null;

    #[Assert\NotBlank]
    #[Assert\Length(min: 10)]
    public ?string $message = null;
}