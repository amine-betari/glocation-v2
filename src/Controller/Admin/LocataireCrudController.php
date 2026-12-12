<?php
namespace App\Controller\Admin;
use App\Entity\Locataire;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
final class LocataireCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string { return Locataire::class; }
    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('locataire')
            ->setEntityLabelInPlural('locataires')
            ->setPageTitle(Crud::PAGE_INDEX, 'Liste des locataires')
            ->setPageTitle(Crud::PAGE_NEW, 'Ajouter un locataire')
            ->setPageTitle(Crud::PAGE_EDIT, 'Modifier le locataire')
            ->setDefaultSort(['id' => 'DESC']);
    }
    public function configureFields(string $pageName): iterable
    {
        if (Crud::PAGE_INDEX === $pageName) {
            yield TextField::new('cIN', 'CIN');
            yield TextField::new('nom', 'Nom');
            yield TextField::new('prenom', 'Prénom');
            yield TextField::new('raisonSociale', 'Raison sociale');
            yield TextField::new('permis', 'Permis de conduire');
            yield TextField::new('profession', 'Profession');

            return;
        }

        yield FormField::addColumn('col-12 col-md-6');
        yield TextField::new('nom', 'Nom');
        yield TextField::new('prenom', 'Prénom');
        yield TextField::new('cIN', 'CIN');
        yield TextField::new('raisonSociale', 'Raison sociale')->setRequired(false);
        yield TextField::new('phone', 'Téléphone');
        yield TextField::new('nationalite', 'Nationalité')->setRequired(false);
        yield TextField::new('numPasseport', 'Passeport')->setRequired(false);
        yield TextField::new('profession', 'Profession')->setRequired(false);

        yield FormField::addColumn('col-12 col-md-6', 'Informations permis');
        yield TextField::new('permis', 'Permis n°');
        yield DateField::new('delivrance', 'Délivré le');
        yield TextField::new('delivranceVille', 'À')->setRequired(false);

        yield FormField::addColumn('col-12 col-md-6');
        yield TextareaField::new('adresseMaroc', 'Adresse au Maroc')->setRequired(false);
        yield TextareaField::new('adresseEtranger', "Adresse à l'étranger")->setRequired(false);
    }
}
