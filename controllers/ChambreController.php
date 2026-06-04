<?php

require_once __DIR__ . '/../models/Chambre.php';

class ChambreController
{
    private $chambre;

    public function __construct(PDO $pdo)
    {
        $this->chambre = new Chambre($pdo);
    }

    public function index()
    {
        $pageTitle = 'Chambres';
        $activePage = 'chambres';
        $this->chambre->syncStatutsChambres();
        $chambres = $this->chambre->getAll();

        require __DIR__ . '/../views/header.php';
        require __DIR__ . '/../views/chambres/index.php';
        require __DIR__ . '/../views/footer.php';
    }

    public function create()
    {
        $pageTitle = 'Ajouter une chambre';
        $activePage = 'chambres';
        $errors = [];
        $chambre = ['numero' => '', 'type_chambre' => '', 'prix_nuit' => '', 'statut' => 'Disponible'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $chambre = $this->input();
            $errors = $this->validate($chambre);

            if (!$errors) {
                try {
                    $this->chambre->create($chambre['numero'], $chambre['type_chambre'], $chambre['prix_nuit']);
                    flash('success', 'Chambre ajoutee avec succes.');
                    redirectTo('index.php?page=chambres');
                } catch (Throwable $exception) {
                    $errors[] = 'Impossible d enregistrer cette chambre. Verifiez le numero et les donnees saisies.';
                }
            }
        }

        require __DIR__ . '/../views/header.php';
        require __DIR__ . '/../views/chambres/create.php';
        require __DIR__ . '/../views/footer.php';
    }

    public function edit($id)
    {
        $pageTitle = 'Modifier une chambre';
        $activePage = 'chambres';
        $chambre = $this->chambre->getById($id);

        if (!$chambre) {
            flash('danger', 'Chambre introuvable.');
            redirectTo('index.php?page=chambres');
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $chambre = array_merge($chambre, $this->input());
            $errors = $this->validate($chambre);

            if (!$errors) {
                try {
                    $this->chambre->update($id, $chambre['numero'], $chambre['type_chambre'], $chambre['prix_nuit']);
                    flash('success', 'Chambre modifiee avec succes.');
                    redirectTo('index.php?page=chambres');
                } catch (Throwable $exception) {
                    $errors[] = 'Impossible de modifier cette chambre. Verifiez le numero et les donnees saisies.';
                }
            }
        }

        require __DIR__ . '/../views/header.php';
        require __DIR__ . '/../views/chambres/edit.php';
        require __DIR__ . '/../views/footer.php';
    }

    public function delete($id)
    {
        if ($this->chambre->hasReservations($id)) {
            flash('warning', 'Impossible de supprimer cette chambre car elle possede des reservations.');
            redirectTo('index.php?page=chambres');
        }

        try {
            $this->chambre->delete($id);
            flash('success', 'Chambre supprimee avec succes.');
        } catch (Throwable $exception) {
            flash('danger', 'Impossible de supprimer cette chambre.');
        }

        redirectTo('index.php?page=chambres');
    }

    private function input()
    {
        return [
            'numero' => trim($_POST['numero'] ?? ''),
            'type_chambre' => trim($_POST['type_chambre'] ?? ''),
            'prix_nuit' => $_POST['prix_nuit'] ?? '',
            'statut' => 'Disponible',
        ];
    }

    private function validate($data)
    {
        $errors = [];

        if ($data['numero'] === '' || $data['type_chambre'] === '' || $data['prix_nuit'] === '') {
            $errors[] = 'Veuillez remplir tous les champs obligatoires.';
        }

        if ($data['prix_nuit'] !== '' && (float) $data['prix_nuit'] < 0) {
            $errors[] = 'Le prix doit etre positif ou egal a 0.';
        }

        return $errors;
    }
}
