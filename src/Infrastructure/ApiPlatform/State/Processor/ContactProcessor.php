<?php

namespace App\Infrastructure\ApiPlatform\State\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Infrastructure\ApiPlatform\Resource\ContactResource;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class ContactProcessor implements ProcessorInterface
{
    public function __construct(
        private MailerInterface $mailer
    ) {}

    /**
     * @param ContactResource $data
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): void
    {
        // 1. Construimos el email
        $email = (new Email())
            ->from('system@mi-portfolio.com')
            ->to('tu-email-real@gmail.com') // <--- Pon aquí tu correo
            ->subject('Nuevo contacto del Portfolio: ' . $data->name)
            ->text(
                "Has recibido un mensaje de: {$data->name} <{$data->email}>\n\n" .
                "Mensaje:\n" .
                $data->message
            );

        // 2. Lo enviamos
        $this->mailer->send($email);
    }
}