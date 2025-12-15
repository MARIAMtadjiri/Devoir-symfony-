<?php

namespace App\Controller;

use App\Repository\ApprovisionnementRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ApprovisionnementController extends AbstractController
{
    #[Route('/approvisionnements', name: 'app_approvisionnement')]
    public function index(ApprovisionnementRepository $repository): Response
    {
        // On récupère TOUS les approvisionnements
        $liste = $repository->findAll();

        // On calcule le total pour le petit encadré en bas
        $sommeTotale = 0;
        foreach ($liste as $item) {
            $sommeTotale += $item->getMontantTotal();
        }

        return $this->render('approvisionnement/index.html.twig', [
            'approvisionnements' => $liste,
          
            'total_montant' => $sommeTotale, 
            
           
            'nombre_appro' => count($liste)
            // ----------------------
        ]);
}
}
