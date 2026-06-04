<?php

require_once __DIR__ . '/../models/Statistique.php';
require_once __DIR__ . '/../models/Chambre.php';

class StatistiqueController
{
    private $statistique;
    private $chambre;

    public function __construct(PDO $pdo)
    {
        $this->statistique = new Statistique($pdo);
        $this->chambre = new Chambre($pdo);
    }

    public function index()
    {
        $pageTitle = 'Statistiques';
        $activePage = 'statistiques';
        $this->chambre->syncStatutsChambres();
        $chambresPlusUtilisees = $this->statistique->getChambresPlusUtilisees();
        $recettes = $this->statistique->getRecettes();
        $reservationsEnCours = $this->statistique->getReservationsEnCours();

        require __DIR__ . '/../views/header.php';
        require __DIR__ . '/../views/statistiques.php';
        require __DIR__ . '/../views/footer.php';
    }
}
