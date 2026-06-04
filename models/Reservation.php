<?php

class Reservation
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        return $this->pdo->query('
            SELECT r.*, c.nom, c.prenom, ch.numero, ch.type_chambre
            FROM reservations r
            INNER JOIN clients c ON c.id = r.client_id
            INNER JOIN chambres ch ON ch.id = r.chambre_id
            ORDER BY r.date_arrivee DESC, r.id DESC
        ')->fetchAll();
    }

    public function getEnCours()
    {
        $stmt = $this->pdo->prepare("
            SELECT r.*, c.nom, c.prenom, ch.numero, ch.type_chambre
            FROM reservations r
            INNER JOIN clients c ON c.id = r.client_id
            INNER JOIN chambres ch ON ch.id = r.chambre_id
            WHERE r.statut = N'En cours'
            ORDER BY r.date_arrivee DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM reservations WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($clientId, $chambreId, $dateArrivee, $dateDepart, $montantTotal, $montantPaye, $statut)
    {
        $stmt = $this->pdo->prepare('
            INSERT INTO reservations (client_id, chambre_id, date_arrivee, date_depart, montant_total, montant_paye, statut)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ');
        return $stmt->execute([$clientId, $chambreId, $dateArrivee, $dateDepart, $montantTotal, $montantPaye, $statut]);
    }

    public function update($id, $clientId, $chambreId, $dateArrivee, $dateDepart, $montantTotal, $montantPaye, $statut)
    {
        $stmt = $this->pdo->prepare('
            UPDATE reservations
            SET client_id = ?, chambre_id = ?, date_arrivee = ?, date_depart = ?, montant_total = ?, montant_paye = ?, statut = ?
            WHERE id = ?
        ');
        return $stmt->execute([$clientId, $chambreId, $dateArrivee, $dateDepart, $montantTotal, $montantPaye, $statut, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM reservations WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function terminer($id)
    {
        $stmt = $this->pdo->prepare("
            UPDATE reservations
            SET statut = N'Terminee',
                montant_paye = montant_total
            WHERE id = ?
        ");
        return $stmt->execute([$id]);
    }

    public function hasChevauchement($chambreId, $dateArrivee, $dateDepart, $reservationId = null)
    {
        $sql = "
            SELECT COUNT(*) AS total
            FROM reservations
            WHERE chambre_id = ?
              AND statut <> N'Annulee'
              AND ? < date_depart
              AND ? > date_arrivee
        ";
        $params = [$chambreId, $dateArrivee, $dateDepart];

        if ($reservationId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $reservationId;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetch()['total'] > 0;
    }

    public function calculerMontant($chambreId, $dateArrivee, $dateDepart)
    {
        $stmt = $this->pdo->prepare('SELECT prix_nuit FROM chambres WHERE id = ?');
        $stmt->execute([$chambreId]);
        $chambre = $stmt->fetch();

        if (!$chambre) {
            return 0;
        }

        $arrivee = new DateTime($dateArrivee);
        $depart = new DateTime($dateDepart);
        $nuits = max(0, (int) $arrivee->diff($depart)->days);

        return $nuits * (float) $chambre['prix_nuit'];
    }
}
