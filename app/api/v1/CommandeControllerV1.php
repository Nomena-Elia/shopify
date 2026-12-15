<?php

namespace app\api\v1;

use app\api\Reponse;
use app\models\Commande;
use Flight;

class CommandeControllerV1 {
    public static function lister(): void {
        $commandeModel = new Commande();
        $liste = $commandeModel->all();
        Reponse::ok($liste);
    }

    public static function lire(int $id): void {
        $commandeModel = new Commande();
        $found = $commandeModel->find($id);
        if ($found === null) {
            Reponse::erreur('Commande avec id '.$id.' introuvable.', 404);
            return;
        }
        Reponse::ok($found);
    }
}
