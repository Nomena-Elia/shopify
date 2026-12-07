<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* errors/403.twig */
class __TwigTemplate_bfe052716a813f3028ec2c2fb1449196 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>403 - Accès interdit</title>
    <link rel=\"stylesheet\" href=\"/assets/css/error.css\">
</head>
<body>
    <main class=\"error-card\">
        <div class=\"error-code code-403\">403</div>
        <h1>Accès refusé</h1>
        <p>Vous n\x27avez pas les permissions nécessaires pour consulter cette page ou effectuer cette action.</p>
        <div class=\"actions\">
            <a href=\"/\" class=\"btn btn-primary\">Retour à l\x27accueil</a>
            <button onclick=\"history.back()\" class=\"btn btn-secondary\">Page précédente</button>
        </div>
    </main>
</body>
</html>";
        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "errors/403.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDefaultEscapeStrategy(): string|false
    {
        return "html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  44 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "errors/403.twig", $this->getSourcePath(...));
    }
}
