<?php

require_once __DIR__ . '/../models/Reservation.php';
require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../models/Chambre.php';

class ReservationController
{
    private $reservation;
    private $client;
    private $chambre;

    public function __construct(PDO $pdo)
    {
        $this->reservation = new Reservation($pdo);
        $this->client = new Client($pdo);
        $this->chambre = new Chambre($pdo);
    }

    public function index()
    {
        $pageTitle = 'Reservations';
        $activePage = 'reservations';
        $this->chambre->syncStatutsChambres();
        $reservations = $this->reservation->getAll();

        require __DIR__ . '/../views/header.php';
        require __DIR__ . '/../views/reservations/index.php';
        require __DIR__ . '/../views/footer.php';
    }

    public function enCours()
    {
        $pageTitle = 'Reservations en cours';
        $activePage = 'reservations_en_cours';
        $this->chambre->syncStatutsChambres();
        $reservations = $this->reservation->getEnCours();

        require __DIR__ . '/../views/header.php';
        require __DIR__ . '/../views/reservations_en_cours.php';
        require __DIR__ . '/../views/footer.php';
    }

    public function create()
    {
        $pageTitle = 'Ajouter une reservation';
        $activePage = 'reservations';
        $errors = [];
        $reservation = [
            'client_id' => '',
            'chambre_id' => '',
            'date_arrivee' => '',
            'date_depart' => '',
            'montant_total' => '',
            'montant_paye' => 0,
            'statut' => 'En cours',
        ];
        $clients = $this->client->getAll();
        $chambres = $this->chambre->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $reservation = $this->input();
            $errors = $this->validate($reservation);

            if (!$errors && $this->reservation->hasChevauchement($reservation['chambre_id'], $reservation['date_arrivee'], $reservation['date_depart'])) {
                $errors[] = 'Cette chambre est deja reservee sur cette periode.';
            }

            if (!$errors) {
                $reservation['montant_total'] = $this->reservation->calculerMontant($reservation['chambre_id'], $reservation['date_arrivee'], $reservation['date_depart']);

                try {
                    $this->reservation->create(
                        $reservation['client_id'],
                        $reservation['chambre_id'],
                        $reservation['date_arrivee'],
                        $reservation['date_depart'],
                        $reservation['montant_total'],
                        $reservation['montant_paye'],
                        $reservation['statut']
                    );
                    $this->chambre->syncStatutsChambres();
                    flash('success', 'Reservation enregistree avec succes.');
                    redirectTo('index.php?page=reservations');
                } catch (Throwable $exception) {
                    $errors[] = 'Impossible d enregistrer cette reservation. Verifiez les dates, les montants et les statuts autorises.';
                }
            }
        }

        require __DIR__ . '/../views/header.php';
        require __DIR__ . '/../views/reservations/create.php';
        require __DIR__ . '/../views/footer.php';
    }

    public function edit($id)
    {
        $pageTitle = 'Modifier une reservation';
        $activePage = 'reservations';
        $reservation = $this->reservation->getById($id);

        if (!$reservation) {
            flash('danger', 'Reservation introuvable.');
            redirectTo('index.php?page=reservations');
        }

        $errors = [];
        $clients = $this->client->getAll();
        $chambres = $this->chambre->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $reservation = array_merge($reservation, $this->input());
            $errors = $this->validate($reservation);

            if (!$errors && $this->reservation->hasChevauchement($reservation['chambre_id'], $reservation['date_arrivee'], $reservation['date_depart'], $id)) {
                $errors[] = 'Cette chambre est deja reservee sur cette periode.';
            }

            if (!$errors) {
                $reservation['montant_total'] = $this->reservation->calculerMontant($reservation['chambre_id'], $reservation['date_arrivee'], $reservation['date_depart']);

                try {
                    $this->reservation->update(
                        $id,
                        $reservation['client_id'],
                        $reservation['chambre_id'],
                        $reservation['date_arrivee'],
                        $reservation['date_depart'],
                        $reservation['montant_total'],
                        $reservation['montant_paye'],
                        $reservation['statut']
                    );
                    $this->chambre->syncStatutsChambres();
                    flash('success', 'Reservation modifiee avec succes.');
                    redirectTo('index.php?page=reservations');
                } catch (Throwable $exception) {
                    $errors[] = 'Impossible de modifier cette reservation. Verifiez les dates, les montants et les statuts autorises.';
                }
            }
        }

        require __DIR__ . '/../views/header.php';
        require __DIR__ . '/../views/reservations/edit.php';
        require __DIR__ . '/../views/footer.php';
    }

    public function delete($id)
    {
        try {
            $this->reservation->delete($id);
            $this->chambre->syncStatutsChambres();
            flash('success', 'Reservation supprimee avec succes.');
        } catch (Throwable $exception) {
            flash('danger', 'Impossible de supprimer cette reservation.');
        }

        redirectTo('index.php?page=reservations');
    }

    public function terminer($id)
    {
        $reservation = $this->reservation->getById($id);

        if (!$reservation) {
            flash('danger', 'Reservation introuvable.');
            redirectTo('index.php?page=reservations');
        }

        if ($reservation['statut'] === 'Terminee') {
            flash('warning', 'Cette reservation est deja terminee.');
            redirectTo('index.php?page=reservations');
        }

        if ($reservation['statut'] === 'Annulee') {
            flash('warning', 'Cette reservation est annulee et ne peut pas etre terminee.');
            redirectTo('index.php?page=reservations');
        }

        try {
            $this->reservation->terminer($id);
            $this->chambre->syncStatutsChambres();
            flash('success', 'Reservation terminee avec succes.');
        } catch (Throwable $exception) {
            flash('danger', 'Impossible de terminer cette reservation.');
        }

        redirectTo('index.php?page=reservations');
    }

    private function input()
    {
        return [
            'client_id' => (int) ($_POST['client_id'] ?? 0),
            'chambre_id' => (int) ($_POST['chambre_id'] ?? 0),
            'date_arrivee' => $_POST['date_arrivee'] ?? '',
            'date_depart' => $_POST['date_depart'] ?? '',
            'montant_total' => $_POST['montant_total'] ?? '',
            'montant_paye' => $_POST['montant_paye'] ?? 0,
            'statut' => $_POST['statut'] ?? '',
        ];
    }

    private function validate($data)
    {
        $errors = [];

        if (!$data['client_id'] || !$data['chambre_id'] || $data['date_arrivee'] === '' || $data['date_depart'] === '' || $data['statut'] === '') {
            $errors[] = 'Veuillez remplir tous les champs obligatoires.';
        }

        if ($data['date_arrivee'] !== '' && $data['date_depart'] !== '' && strtotime($data['date_depart']) <= strtotime($data['date_arrivee'])) {
            $errors[] = 'La date de depart doit etre superieure a la date d arrivee.';
        }

        if ((float) $data['montant_paye'] < 0) {
            $errors[] = 'Le montant paye ne peut pas etre negatif.';
        }

        if (!in_array($data['statut'], ['En cours', 'Terminee', 'Annulee'], true)) {
            $errors[] = 'Le statut selectionne est invalide.';
        }

        return $errors;
    }
}
