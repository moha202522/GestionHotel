<?php

require_once __DIR__ . '/../models/Client.php';

class ClientController
{
    private $client;

    public function __construct(PDO $pdo)
    {
        $this->client = new Client($pdo);
    }

    public function index()
    {
        $pageTitle = 'Clients';
        $activePage = 'clients';
        $keyword = trim($_GET['q'] ?? '');
        $clients = $keyword === '' ? $this->client->getAll() : $this->client->search($keyword);

        require __DIR__ . '/../views/header.php';
        require __DIR__ . '/../views/clients/index.php';
        require __DIR__ . '/../views/footer.php';
    }

    public function create()
    {
        $pageTitle = 'Ajouter un client';
        $activePage = 'clients';
        $errors = [];
        $client = ['nom' => '', 'prenom' => '', 'telephone' => '', 'nationalite' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $client = $this->input();
            $errors = $this->validate($client);

            if (!$errors) {
                try {
                    $this->client->create($client['nom'], $client['prenom'], $client['telephone'], $client['nationalite']);
                    flash('success', 'Client ajoute avec succes.');
                    redirectTo('index.php?page=clients');
                } catch (Throwable $exception) {
                    $errors[] = 'Impossible d enregistrer ce client.';
                }
            }
        }

        require __DIR__ . '/../views/header.php';
        require __DIR__ . '/../views/clients/create.php';
        require __DIR__ . '/../views/footer.php';
    }

    public function edit($id)
    {
        $pageTitle = 'Modifier un client';
        $activePage = 'clients';
        $client = $this->client->getById($id);

        if (!$client) {
            flash('danger', 'Client introuvable.');
            redirectTo('index.php?page=clients');
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $client = array_merge($client, $this->input());
            $errors = $this->validate($client);

            if (!$errors) {
                try {
                    $this->client->update($id, $client['nom'], $client['prenom'], $client['telephone'], $client['nationalite']);
                    flash('success', 'Client modifie avec succes.');
                    redirectTo('index.php?page=clients');
                } catch (Throwable $exception) {
                    $errors[] = 'Impossible de modifier ce client.';
                }
            }
        }

        require __DIR__ . '/../views/header.php';
        require __DIR__ . '/../views/clients/edit.php';
        require __DIR__ . '/../views/footer.php';
    }

    public function delete($id)
    {
        if ($this->client->hasReservations($id)) {
            flash('warning', 'Impossible de supprimer ce client car il possede des reservations.');
            redirectTo('index.php?page=clients');
        }

        try {
            $this->client->delete($id);
            flash('success', 'Client supprime avec succes.');
        } catch (Throwable $exception) {
            flash('danger', 'Impossible de supprimer ce client.');
        }

        redirectTo('index.php?page=clients');
    }

    private function input()
    {
        return [
            'nom' => trim($_POST['nom'] ?? ''),
            'prenom' => trim($_POST['prenom'] ?? ''),
            'telephone' => trim($_POST['telephone'] ?? ''),
            'nationalite' => trim($_POST['nationalite'] ?? ''),
        ];
    }

    private function validate($data)
    {
        if ($data['nom'] === '' || $data['prenom'] === '' || $data['telephone'] === '' || $data['nationalite'] === '') {
            return ['Veuillez remplir tous les champs obligatoires.'];
        }

        return [];
    }
}
