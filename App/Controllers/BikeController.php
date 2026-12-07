<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Bike;
use App\Models\BikeRepository;

class BikeController extends Controller
{
    private const MAX_SIZE = 2 * 1024 * 1024;
    private const ALLOWED_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    public function create(): void
    {
        $this->requireAuth();

        render('Admin/bike_form', [
            'title'  => 'Enregistrer un vélo',
            'error'  => null,
            'values' => ['registration_number' => '', 'availability' => true],
        ]);
    }

    public function store(): void
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->pageErreur();
            return;
        }

        $registration = $_POST['registration_number'] ?? '';
        $registration = is_string($registration) ? trim($registration) : '';
        $availability = isset($_POST['availability']);

        $repository = new BikeRepository();
        $error = null;
        $photoName = null;

        if ($registration === '') {
            $error = "Le numéro d'immatriculation est obligatoire.";
        } elseif (mb_strlen($registration) > 50) {
            $error = "Le numéro d'immatriculation ne doit pas dépasser 50 caractères.";
        } elseif ($repository->existsByRegistration($registration)) {
            $error = 'Ce numéro d\'immatriculation est déjà enregistré.';
        } else {
            [$photoName, $error] = $this->uploadPhoto($_FILES['photo'] ?? null);
        }

        if ($error === null) {
            $bike = new Bike();
            $bike->setRegistrationNumber($registration);
            $bike->setAvailability($availability);
            $bike->setPhoto($photoName);

            $repository->insert($bike);

            $_SESSION['flash'] = 'Le vélo a bien été enregistré.';
            $this->redirect('?url=dashboard');
        }

        render('Admin/bike_form', [
            'title'  => 'Enregistrer un vélo',
            'error'  => $error,
            'values' => [
                'registration_number' => $registration,
                'availability'        => $availability,
            ],
        ]);
    }

    /**
     * @return array{0: ?string, 1: ?string} [nom du fichier, message d'erreur]
     */
    private function uploadPhoto(?array $file): array
    {
        // La photo est optionnelle
        if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return [null, null];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [null, "Erreur lors de l'envoi de la photo."];
        }

        if ($file['size'] > self::MAX_SIZE) {
            return [null, 'La photo est trop lourde (2 Mo maximum).'];
        }

        $info = @getimagesize($file['tmp_name']);
        $mime = $info['mime'] ?? '';

        if (!isset(self::ALLOWED_TYPES[$mime])) {
            return [null, 'Format non autorisé (JPG, PNG ou WebP uniquement).'];
        }

        $dir = __DIR__ . '/../../Public/img/bikes/';

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = 'bike_' . bin2hex(random_bytes(8)) . '.' . self::ALLOWED_TYPES[$mime];

        if (!move_uploaded_file($file['tmp_name'], $dir . $filename)) {
            return [null, "Impossible d'enregistrer la photo."];
        }

        return [$filename, null];
    }
}
