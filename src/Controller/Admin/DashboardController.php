<?php

namespace App\Controller\Admin;

use App\Domain\Model\Project;
use App\Controller\Admin\ProjectCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;
// CORRECCIÓN: Usamos 'Attribute' en lugar de 'Annotation' para Symfony 7
use Symfony\Component\Routing\Attribute\Route; 

class DashboardController extends AbstractDashboardController
{
    // Asegúrate de que esta línea existe justo encima de la función index
    #[Route('/admin', name: 'admin')]
    public function index(): Response
    {
        // Redirección automática a la lista de proyectos
        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        return $this->redirect($adminUrlGenerator->setController(ProjectCrudController::class)->generateUrl());
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Mi Portfolio Backend');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Inicio', 'fa fa-home');
        yield MenuItem::linkToCrud('Proyectos', 'fas fa-briefcase', Project::class);
    }
}