<?php

namespace app\api\v1;

use app\models\Commande;
use Flight;

class CommandeControllerV1 {
    public static function lister(): void {
        $commandeModel = new Commande();
        $liste = $commandeModel->all();
        Flight::json($liste);
    }

    public static function lire(int $id): void {
        $commandeModel = new Commande();
        $found = $commandeModel->find($id);
        if ($found === null) {
            $data = [
                'message' => 'Commande avec id ' . $id . ' introuvable.'
            ];
            Flight::jsonHalt($data, 404);
            return;
        }
        Flight::json($found);
    }
}
