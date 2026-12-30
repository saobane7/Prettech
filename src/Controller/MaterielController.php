<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MaterielController extends AbstractController
{
    #[Route('/materiels', name: 'materiel_index')]
    public function index(): Response
    {
        return $this->render('materiel/index.html.twig');
    }
}
