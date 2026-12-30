<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MaterielController extends AbstractController
{
    /**
     * Tableau PHP fictif — sera remplacé par Doctrine au Jalon 3.
     */
    private function getMateriels(): array
    {
        return [
            [
                'id' => 1,
                'reference' => 'PC-001',
                'nom' => 'Ordinateur portable Dell Latitude',
                'description' => 'PC portable 14 pouces, 16 Go RAM, SSD 512 Go.',
                'dateAchat' => '2023-09-01',
                'valeur' => 850.00,
                'etat' => 'en_service',
                'categorie' => 'Ordinateurs',
            ],
            [
                'id' => 2,
                'reference' => 'CAM-002',
                'nom' => 'Caméra Canon EOS 250D',
                'description' => 'Reflex numérique avec objectif 18-55 mm.',
                'dateAchat' => '2022-05-15',
                'valeur' => 650.00,
                'etat' => 'en_service',
                'categorie' => 'Caméras',
            ],
            [
                'id' => 3,
                'reference' => 'VID-003',
                'nom' => 'Vidéoprojecteur Epson EB-X51',
                'description' => 'Projecteur 3800 lumens, HDMI et VGA.',
                'dateAchat' => '2021-11-20',
                'valeur' => 420.00,
                'etat' => 'en_reparation',
                'categorie' => 'Vidéoprojecteurs',
            ],
            [
                'id' => 4,
                'reference' => 'NET-004',
                'nom' => 'Kit réseau Cisco',
                'description' => 'Switch 8 ports + 5 câbles RJ45.',
                'dateAchat' => '2020-03-10',
                'valeur' => 300.00,
                'etat' => 'hors_service',
                'categorie' => 'Kits réseau',
            ],
            [
                'id' => 5,
                'reference' => 'PC-005',
                'nom' => 'MacBook Air M1',
                'description' => 'MacBook Air 13 pouces, 8 Go RAM, 256 Go SSD.',
                'dateAchat' => '2023-01-25',
                'valeur' => 1100.00,
                'etat' => 'en_service',
                'categorie' => 'Ordinateurs',
            ],
        ];
    }

    #[Route('/materiels', name: 'materiel_index')]
    public function index(): Response
    {
        return $this->render('materiel/index.html.twig', [
            'materiels' => $this->getMateriels(),
        ]);
    }

    #[Route('/materiels/{id}', name: 'materiel_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $materiels = $this->getMateriels();

        $materiel = null;
        foreach ($materiels as $m) {
            if ($m['id'] === $id) {
                $materiel = $m;
                break;
            }
        }

        if ($materiel === null) {
            throw $this->createNotFoundException('Matériel introuvable.');
        }

        return $this->render('materiel/show.html.twig', [
            'materiel' => $materiel,
        ]);
    }
}