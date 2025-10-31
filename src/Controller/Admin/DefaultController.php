<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
class DefaultController extends AbstractController
{
    #[Route('/admin', name: 'admin_index')]
    #[IsGranted('ROLE_SUPER_ADMIN', message: "Accès refusé : seuls les SUPER ADMIN peuvent consulter cette page.")]
    public function index(): Response
    {
        return $this->render('admin/index.html.twig');
    }
}
