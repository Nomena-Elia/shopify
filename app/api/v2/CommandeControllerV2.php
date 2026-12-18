<?php

namespace app\api\v2;

use app\api\Reponse;
use app\helpers\ListHelper;
use app\models\Commande;
use Flight;

class CommandeControllerV2 {
    public static function lister(): void {
        $commandeModel = new Commande();
        $perPage = Flight::request()->data->per_page ?? 15;
        $maxPage = Flight::request()->data->max_page ?? 100;
        $params = ListHelper::parse(Flight::request()->query->getData(), ['statut'], 'date_commande', 'desc', $perPage, $maxPage);
        $result = $commandeModel->listPaginated($params);
        $total = (int) $commandeModel->compter($params);
        // $liste = $commandeModel->all();
        $pageCount = max(1, (int) ceil($total / $params['per_page']));
        if($params['page'] > $pageCount) {
            $params['page'] = $pageCount;
            $params['offset'] = ($pageCount - 1) * $params['per_page'];
            $result = $commandeModel->listPaginated($params);
        }
        $ret = [
            "data" => $result,
            "meta" => [
                'page' => $params['page'],
                'limite' => $params['per_page'],
                'total' => $total
            ]
        ];
        Reponse::ok($result);
    }

    public static function lire(int $id): void {
        $commandeModel = new Commande();
        $found = $commandeModel->find($id);
        if ($found === null) {
            Reponse::erreur('Commande avec id ' . $id . ' introuvable.', 404);
            return;
        }
        Reponse::ok($found);
    }

    public static function creer(): void {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }
        $commandeModel = new Commande();
        $errors = $commandeModel->valider($data);
        if ($errors !== null) {
            // Reponse::erreur(CommandeControllerV1::errorString($errors), 400);
            return;
        }
        $id = $commandeModel->create($data);
        Flight::response()->header('Location', "/api/v1/commandes/$id");
        Reponse::repondre([], 201);
    }

    public static function supprimer(int $id): void {
        $commandeModel = new Commande();
        $found = $commandeModel->find($id);
        if (!$found) {
            Reponse::repondre([
                'message' => 'Commande non trouve'
            ], 404);
            return;
        }
        $commandeModel->delete($id);

        Reponse::repondre([], 204);
    }
    
    public static function modifier(int $id): void {
        $data = json_decode(Flight::request()->getBody(), true);
        $data['id'] = $id;
        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }
        $commandeModel = new Commande();
        $commande = $commandeModel->find($id);
        if ($commande === null) {
            Reponse::erreur('Commande avec id ' . $id . ' introuvable', 404);
            return;
        }
        $errors = $commandeModel->valider($data);
        if ($errors !== null) {
            // Reponse::erreur(CommandeControllerV1::errorString($errors), 400);
            return;
        }
        $ok = $commandeModel->update($data);
        if ($ok === false) {
            Reponse::erreur('Une erreur est survenue', 500);
            return;
        }
        Reponse::ok([]);
    }

    private static function errorString($array) {
        $ret = "";
        foreach ($array as $k => $v) {
            $ret .= $k . " : " . $v . "; ";
        }
        return $ret;
    }
}
