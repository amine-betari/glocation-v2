<?php
namespace App\Controller\Admin;
use App\Entity\Vehicule;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
final class VehiculeCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string { return Vehicule::class; }
    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('véhicule')
            ->setEntityLabelInPlural('véhicules')
            ->setPageTitle(Crud::PAGE_INDEX, 'Liste des véhicules')
            ->setPageTitle(Crud::PAGE_NEW, 'Ajouter une voiture')
            ->setPageTitle(Crud::PAGE_EDIT, 'Modifier le véhicule')
            ->setDefaultSort(['id' => 'DESC']);
    }
    public function configureFields(string $pageName): iterable
    {
        if (Crud::PAGE_INDEX === $pageName) {
            yield TextField::new('marque', 'MARQUE VOITURE');
            yield TextField::new('matricule', 'IMMATRICULE');
            yield TextField::new('carburant', 'CARBURANT');
            yield BooleanField::new('clim', 'CLIM');
            yield AssociationField::new('couleur', 'COULEUR');

            return;
        }

        yield TextField::new('marque', 'Marque');
        yield TextField::new('matricule', 'Matricule');
        yield TextField::new('carburant', 'Carburant');
        yield BooleanField::new('clim', 'CLIM');
        yield AssociationField::new('equipements', 'Équipements');
        yield AssociationField::new('couleur', 'Couleur');
    }
}
