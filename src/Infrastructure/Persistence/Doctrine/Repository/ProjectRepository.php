<?php

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Model\Project;
use App\Domain\Repository\ProjectRepositoryInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ProjectRepository extends ServiceEntityRepository implements ProjectRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Project::class);
    }

    public function save(Project $project): void
    {
        // En DDD, "save" suele implicar persist + flush
        $this->getEntityManager()->persist($project);
        $this->getEntityManager()->flush();
    }

    // find y findAll ya vienen "gratis" al extender de ServiceEntityRepository, 
    // pero si necesitaras lógica custom la pondrías aquí.
}