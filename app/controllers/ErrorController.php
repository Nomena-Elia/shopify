<?php

namespace app\controllers;

use flight\Engine;

class ErrorController {
    protected Engine $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function show401() {
        $this->app->render('errors/401.twig');
    }

    public function show403() {
        $this->app->render('errors/403.twig');
    }

    public function show404() {
        $this->app->render('errors/404.twig');
    }
}
