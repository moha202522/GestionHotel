<?php

class Client
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        return $this->pdo->query('SELECT * FROM clients ORDER BY nom, prenom')->fetchAll();
    }

    public function search($keyword)
    {
        $value = '%' . $keyword . '%';
        $stmt = $this->pdo->prepare('
            SELECT * FROM clients
            WHERE nom LIKE ? OR prenom LIKE ? OR telephone LIKE ? OR nationalite LIKE ?
            ORDER BY nom, prenom
        ');
        $stmt->execute([$value, $value, $value, $value]);
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM clients WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($nom, $prenom, $telephone, $nationalite)
    {
        $stmt = $this->pdo->prepare('INSERT INTO clients (nom, prenom, telephone, nationalite) VALUES (?, ?, ?, ?)');
        return $stmt->execute([$nom, $prenom, $telephone, $nationalite]);
    }

    public function update($id, $nom, $prenom, $telephone, $nationalite)
    {
        $stmt = $this->pdo->prepare('UPDATE clients SET nom = ?, prenom = ?, telephone = ?, nationalite = ? WHERE id = ?');
        return $stmt->execute([$nom, $prenom, $telephone, $nationalite, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM clients WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function hasReservations($id)
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) AS total FROM reservations WHERE client_id = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetch()['total'] > 0;
    }
}
