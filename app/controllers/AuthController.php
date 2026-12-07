<?php

    namespace app\controllers;

    use flight\Engine;

    class AuthController {
        protected Engine $app;

        public function __construct($app) {
            $this->app = $app;
        }
    }

?>