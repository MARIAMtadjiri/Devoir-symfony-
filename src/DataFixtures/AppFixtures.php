<?php

namespace App\DataFixtures;

use App\Entity\Approvisionnement;
use App\Entity\Article;
use App\Entity\Fournisseur;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // 1. Création des fournisseurs
        $nomsFournisseurs = ['Textiles Dakar SARL', 'Mercerie Centrale', 'Tissus Premium'];
        $fournisseurs = [];

        foreach ($nomsFournisseurs as $nom) {
            $f = new Fournisseur();
            $f->setNom($nom);
            
            // --- CORRECTION ICI ---
            // On ajoute une adresse et un téléphone car ta base de données les exige
            $f->setAdresse('Adresse Fictive Dakar'); 
            $f->setTelephone('770000000');
            // ----------------------

            $manager->persist($f);
            $fournisseurs[] = $f;
        }

        // 2. Création des articles
        $articles = [];
        for ($i = 1; $i <= 10; $i++) {
            $a = new Article();
            $a->setLibelle("Article Type " . $i);
            $a->setPrix(mt_rand(1000, 15000));
            $manager->persist($a);
            $articles[] = $a;
        }

        // 3. Création des approvisionnements
        $donnees = [
            ['APP-2023-001', '2023-04-15', 750000, 'Reçu', 0], 
            ['APP-2023-002', '2023-04-10', 320000, 'Reçu', 1],
            ['APP-2023-003', '2023-04-05', 450000, 'En attente', 2],
            ['APP-2023-004', '2023-04-01', 680000, 'Reçu', 0],
            ['APP-2023-005', '2023-03-25', 520000, 'Reçu', 1],
        ];

        foreach ($donnees as $d) {
            $appro = new Approvisionnement();
            $appro->setReference($d[0]);
            $appro->setDate(new \DateTime($d[1]));
            $appro->setMontantTotal($d[2]);
            $appro->setStatut($d[3]);
            $appro->setFournisseur($fournisseurs[$d[4]]);

            for ($k = 0; $k < mt_rand(2, 5); $k++) {
                $appro->addArticle($articles[array_rand($articles)]);
            }

            $manager->persist($appro);
        }

        $manager->flush();
    }
}