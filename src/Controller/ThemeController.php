<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\Routing\Annotation\Route;

class ThemeController extends AbstractController
{
    #[Route('/theme', name: 'app_theme')]
    public function index(Request $request): Response
    {
        $theme = $request->cookies->get('theme_mode', 'light');

        return $this->render('theme/index.html.twig', [
            'theme' => $theme,
        ]);
    }

    #[Route('/theme/{mode}', name: 'app_set_theme')]
    public function setTheme(string $mode): Response
    {
        if (!in_array($mode, ['light', 'dark'])) {
            return $this->redirectToRoute('app_theme');
        }

        $response = $this->redirectToRoute('app_theme');
        $cookie = Cookie::create('theme')
            ->withValue($mode)
            ->withExpires(new \DateTime('+30 days'))
            ->withPath('/')
            ->withSecure(false)
            ->withHttpOnly(false);

        $response->headers->setCookie($cookie);

        return $response;
    }
}
