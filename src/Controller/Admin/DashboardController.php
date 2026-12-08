<?php

namespace App\Controller\Admin;

use App\Entity\Genre;
use App\Entity\Track;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function index(): Response
    {
        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);

        return $this->redirect($adminUrlGenerator->setController(GenreCrudController::class)->generateUrl());
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Shelter of Music — Адмінка');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkTo(GenreCrudController::class, 'Жанри', 'fas fa-layer-group');
        yield MenuItem::linkTo(TrackCrudController::class, 'Треки', 'fas fa-music');
        yield MenuItem::linkToUrl('На сайт', 'fas fa-globe', '/');
        yield MenuItem::linkToLogout('Вийти', 'fas fa-sign-out-alt');
    }
}