<?php

    namespace app\api\v2;

    class CommandePresenterV2 {
        public static function presenter(array $c) {
            return [
                'id' => $c['id'],
                'client' => [
                    'id' => $c['client_id'],
                    'nom' => $c['nom'],
                    'prenom' => $c['prenom'],
                    'email' => $c['email']
                ],
                'statut' => [
                    'code' => $c['statut'],
                    'label' => $c['statut_label']
                ],
                'total' => ['valeur' => $c['total'], 'devise' => 'MGA'],
                'date_commande' => $c['date_commande']
            ];
        }
    }

?>