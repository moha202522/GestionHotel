<?php

class Chambre
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        return $this->pdo->query('SELECT * FROM chambres ORDER BY numero')->fetchAll();
    }

    public function syncStatutsChambres()
    {
        $this->pdo->beginTransaction();

        try {
            $this->pdo->exec("UPDATE chambres SET statut = N'Disponible'");

            $this->pdo->exec("
                UPDATE chambres
                SET statut = N'Occupee'
                WHERE id IN (
                    SELECT chambre_id
                    FROM reservations
                    WHERE statut = N'En cours'
                      AND CAST(GETDATE() AS date) >= date_arrivee
                      AND CAST(GETDATE() AS date) <= date_depart
                )
            ");

            $this->pdo->commit();
        } catch (Throwable $exception) {
            $this->pdo->rollBack();
            throw $exception;
        }
    }

    public function getDisponibles()
    {
        $stmt = $this->pdo->prepare("SELECT * FROM chambres WHERE statut = N'Disponible' ORDER BY numero");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM chambres WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($numero, $typeChambre, $prixNuit, $statut = 'Disponible')
    {
        $stmt = $this->pdo->prepare('INSERT INTO chambres (numero, type_chambre, prix_nuit, statut) VALUES (?, ?, ?, ?)');
        return $stmt->execute([$numero, $typeChambre, $prixNuit, $statut]);
    }

    public function update($id, $numero, $typeChambre, $prixNuit)
    {
        $stmt = $this->pdo->prepare('UPDATE chambres SET numero = ?, type_chambre = ?, prix_nuit = ? WHERE id = ?');
        return $stmt->execute([$numero, $typeChambre, $prixNuit, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM chambres WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function hasReservations($id)
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) AS total FROM reservations WHERE chambre_id = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetch()['total'] > 0;
    }

    public function changerStatut($id, $statut)
    {
        $stmt = $this->pdo->prepare('UPDATE chambres SET statut = ? WHERE id = ?');
        return $stmt->execute([$statut, $id]);
    }
}
