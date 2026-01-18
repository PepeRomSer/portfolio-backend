<?php

namespace App\Domain\Model;

class Project
{
    // Usaremos string para el ID (UUID) para no depender de librerías de Uuid aquí si no queremos
    private string $id;
    private string $title;
    private string $description;
    private string $url;
    private string $type;
    private \DateTimeImmutable $publishedAt;

    public function __construct(string $id, string $title, string $description, string $url, string $type)
    {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->url = $url;
        $this->type = $type;
        $this->publishedAt = new \DateTimeImmutable();
    }

    // Getters (El dominio suele ser inmutable o modificarse a través de métodos de negocio)
    public function getId(): string { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): string { return $this->description; }
    public function getUrl(): string { return $this->url; }
    public function getType(): string { return $this->type; }
    public function getPublishedAt(): \DateTimeImmutable { return $this->publishedAt; }

    // --- SETTERS (Necesarios para EasyAdmin) ---
    public function setTitle(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function setUrl(string $url): self
    {
        $this->url = $url;
        return $this;
    }

    public function setType(string $type): self
    {
        // Opcional: Aquí podrías validar que solo sea 'job' o 'freelance'
        $this->type = $type;
        return $this;
    }
}