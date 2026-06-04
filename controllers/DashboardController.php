<?php

require_once __DIR__ . '/../models/Statistique.php';
require_once __DIR__ . '/../models/Chambre.php';

class DashboardController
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
        $pageTitle = 'Tableau de bord';
        $activePage = 'dashboard';
        $this->chambre->syncStatutsChambres();
        $stats = $this->statistique->getDashboardStats();
        $reservationsEnCours = $this->statistique->getReservationsEnCours();
        $chambresPlusUtilisees = $this->statistique->getChambresPlusUtilisees();

        require __DIR__ . '/../views/header.php';
        require __DIR__ . '/../views/dashboard.php';
        require __DIR__ . '/../views/footer.php';
    }
}
