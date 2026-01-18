<?php

namespace App\Controller\Admin;

use App\Domain\Model\Project;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\UrlField;
use Symfony\Component\Uid\Uuid;

class ProjectCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Project::class;
    }

    
    public function configureFields(string $pageName): iterable
    {
        // El ID lo ocultamos en el formulario de creación porque lo generaremos nosotros
        yield IdField::new('id')->hideOnForm();
        
        yield TextField::new('title', 'Título');
        yield TextEditorField::new('description', 'Descripción');
        yield TextField::new('url', 'URL del Proyecto');
        
        // El selector Laboral vs Freelance
        yield ChoiceField::new('type', 'Tipo de Proyecto')
        ->setChoices([
            'Laboral' => 'job',
            'Freelance' => 'freelance',
        ]);
    }

    public function createEntity(string $entityFqcn)
    {
        // Generamos el ID aquí para cumplir con el constructor
        $id = Uuid::v4()->toRfc4122();
        
        // Devolvemos una instancia inicializada con datos vacíos pero válidos
        // EasyAdmin rellenará luego los campos con lo que escribas en el formulario
        return new Project($id, '', '', '', 'job');
    }
    
}
