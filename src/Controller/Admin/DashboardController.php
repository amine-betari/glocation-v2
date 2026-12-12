<?php

namespace App\Controller\Admin;

use App\Entity\Contrat;
use App\Entity\Couleur;
use App\Entity\Equipement;
use App\Entity\Facture;
use App\Entity\Locataire;
use App\Entity\User;
use App\Entity\Vehicule;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Config\Theme;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
final class DashboardController extends AbstractDashboardController
{
    public function index(): Response
    {
        return $this->redirectToRoute('admin_vehicule_index');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('EL BEZAZI LOCATION')
            ->setTranslationDomain('messages')
            ->setTheme(Theme::new()->primaryColor('#A46A1F'))
            ->disableDarkMode();
    }

    public function configureAssets(): Assets
    {
        return Assets::new()
            ->addCssFile('legacy/css/admin.css');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkTo(VehiculeCrudController::class, 'Véhicules', 'fa fa-car');
        yield MenuItem::linkTo(EquipementCrudController::class, 'Équipements', 'fa fa-list');
        yield MenuItem::linkTo(LocataireCrudController::class, 'Locataires', 'fa fa-users');
        yield MenuItem::linkTo(ContratCrudController::class, 'Contrats', 'fa fa-file-contract');
        yield MenuItem::linkToLogout('Déconnexion', 'fa fa-sign-out-alt');
    }
}
