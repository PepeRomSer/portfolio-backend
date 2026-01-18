# Portfolio Backend API

API RESTful construida con **Symfony 7** y **API Platform**, implementando **Arquitectura Hexagonal** y principios **DDD** (Domain Driven Design).

## Arquitectura

El proyecto sigue una estricta separación de responsabilidades:

- **Domain:** Entidades puras y lógica de negocio (sin dependencias del framework).
- **Application:** Casos de uso (UseCases) y DTOs.
- **Infrastructure:** Implementaciones concretas (Doctrine Repositories, API Platform Resources, Symfony Controllers).

## Tech Stack

- **Framework:** Symfony 7.x
- **API:** API Platform 3 (JSON-LD / Hydra)
- **Database:** MariaDB / MySQL
- **Admin Panel:** EasyAdmin Bundle
- **ORM:** Doctrine
- **Mailing:** Symfony Mailer

## Instalación

1. Clonar el repositorio.
2. `composer install`
3. Configurar `.env` (Database & Mailer).
4. `php bin/console doctrine:database:create`
5. `php bin/console doctrine:schema:update --force`
6. `symfony server:start`