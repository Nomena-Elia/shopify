<?php

    namespace app\api;

use Flight;

    class Reponse {
        public static function ok($data, int $code = 200): void {
            Flight::json($data, $code);
        }

        public static function erreur(string $message, int $code): void {
            Flight::json(['erreur' => $message], $code);
        }

        public static function repondre(array $data, int $code): void {
            Flight::json($data, $code);
        }
    }

?>