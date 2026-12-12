<?php
namespace App\Controller\Admin;
use App\Entity\Contrat;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
final class ContratCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string { return Contrat::class; }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('contrat')
            ->setEntityLabelInPlural('contrats')
            ->setPageTitle(Crud::PAGE_INDEX, 'Liste des contrats')
            ->setPageTitle(Crud::PAGE_NEW, 'Créer un contrat')
            ->setPageTitle(Crud::PAGE_EDIT, 'Modifier le contrat')
            ->setDefaultSort(['id' => 'DESC']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield DateTimeField::new('dateCreated', 'Date de création')->hideOnForm();
        yield TextField::new('numContrat', 'N° contrat')->hideOnForm();
        yield DateTimeField::new('dateDepart', 'Date de départ')->hideOnForm();
        yield DateTimeField::new('dateRetour', 'Date de retour')->hideOnForm();
        yield DateField::new('dateRetourPrevu', 'Date de retour prévu')->hideOnForm();
        yield TextField::new('totalTccApayer', 'Total T.T.C à payer')->setRequired(false)->hideOnForm();
        yield AssociationField::new('locataire', 'Locataire')->setRequired(true)->hideOnForm();
        yield AssociationField::new('vehicule', 'Véhicule')->setRequired(true)->hideOnForm();

        yield FormField::addColumn('col-12 col-md-6', 'Locataire');
        yield AssociationField::new('locataire', 'Locataire')->setRequired(true)->hideOnIndex();

        yield FormField::addColumn('col-12 col-md-6', 'Véhicule');
        yield AssociationField::new('vehicule', 'Véhicule')->setRequired(true)->hideOnIndex();

        yield FormField::addColumn('col-12 col-md-6', 'Deuxième chauffeur');
        yield TextField::new('nomSecond', 'Nom')->setRequired(false)->hideOnIndex();
        yield TextField::new('prenomSecond', 'Prénom')->setRequired(false)->hideOnIndex();
        yield TextField::new('cinSecond', 'CIN')->setRequired(false)->hideOnIndex();
        yield TextField::new('permisSecond', 'Permis numéro')->setRequired(false)->hideOnIndex();
        yield DateField::new('delivrance', 'Délivré le')->setRequired(false)->hideOnIndex();

        yield FormField::addColumn('col-12 col-md-6', 'La location');
        yield TextField::new('departKm', 'Kilométrage départ')->setRequired(false)->hideOnIndex();
        yield TextField::new('retourKm', 'Kilométrage retour')->setRequired(false)->hideOnIndex();
        yield DateTimeField::new('dateDepart', 'Date de début de location')->hideOnIndex();
        yield DateTimeField::new('dateRetour', 'Date de fin de location')->setRequired(true)->hideOnIndex();
        yield DateField::new('dateRetourPrevu', 'Date de retour prévu')->hideOnIndex();
        yield BooleanField::new('assuranceAvFranchise', 'Assurance avec franchise')->hideOnIndex();
        yield TextField::new('avance', 'Avance')->setRequired(false)->hideOnIndex();

        yield FormField::addColumn('col-12 col-md-6', 'Facture');
        yield TextField::new('Nombre', 'Nombre')->setRequired(false)->hideOnIndex();
        yield TextField::new('jours', 'Jours')->setRequired(false)->hideOnIndex();
        yield TextField::new('mois', 'Mois')->setRequired(false)->hideOnIndex();
        yield TextField::new('heureSupp', 'Heures supp.')->setRequired(false)->hideOnIndex();
        yield TextField::new('prixUnit', 'Prix unit.')->setRequired(false)->hideOnIndex();
        yield TextField::new('totalTcc', 'Total T.T.C')->setRequired(false)->hideOnIndex();

        yield FormField::addColumn('col-12 col-md-6', false, null, 'Total à payer en DH');
        yield TextField::new('totalTccApayer', 'Total T.T.C à payer')->setRequired(false)->hideOnIndex();
    }

    public function configureActions(Actions $actions): Actions
    {
        $pdf = Action::new('pdf', 'PDF', 'fa fa-file-pdf')
            ->linkToRoute('admin_contrat_pdf', static fn (Contrat $contract): array => ['id' => $contract->getId()]);

        return $actions->add(Crud::PAGE_INDEX, $pdf)->add(Crud::PAGE_DETAIL, $pdf);
    }
}
