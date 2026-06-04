<?php

class Statistique
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getDashboardStats()
    {
        return [
            'total_chambres' => (int) $this->value('SELECT COUNT(*) FROM chambres'),
            'chambres_disponibles' => (int) $this->value("SELECT COUNT(*) FROM chambres WHERE statut = N'Disponible'"),
            'chambres_occupees' => (int) $this->value("SELECT COUNT(*) FROM chambres WHERE statut = N'Occupee'"),
            'total_clients' => (int) $this->value('SELECT COUNT(*) FROM clients'),
            'total_reservations' => (int) $this->value('SELECT COUNT(*) FROM reservations'),
            'reservations_en_cours' => (int) $this->value("SELECT COUNT(*) FROM reservations WHERE statut = N'En cours'"),
            'recettes_totales' => (float) $this->value('SELECT COALESCE(SUM(montant_paye), 0) FROM reservations'),
        ];
    }

    public function getChambresPlusUtilisees()
    {
        return $this->pdo->query('
            SELECT ch.numero, ch.type_chambre, COUNT(r.id) AS total_reservations
            FROM chambres ch
            LEFT JOIN reservations r ON r.chambre_id = ch.id
            GROUP BY ch.id, ch.numero, ch.type_chambre
            ORDER BY total_reservations DESC, ch.numero
        ')->fetchAll();
    }

    public function getRecettes()
    {
        return (float) $this->value('SELECT COALESCE(SUM(montant_paye), 0) FROM reservations');
    }

    public function getReservationsEnCours()
    {
        return $this->pdo->query("
            SELECT r.*, c.nom, c.prenom, ch.numero
            FROM reservations r
            INNER JOIN clients c ON c.id = r.client_id
            INNER JOIN chambres ch ON ch.id = r.chambre_id
            WHERE r.statut = N'En cours'
            ORDER BY r.date_arrivee DESC
        ")->fetchAll();
    }

    private function value($sql)
    {
        return $this->pdo->query($sql)->fetchColumn();
    }
}
