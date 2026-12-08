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

/* layout/main.twig */
class __TwigTemplate_2036e4551113c1188936f90528f3d8f4 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];
    private \Twig\Runtime\EscaperRuntime $escaper;

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->escaper = $env->getRuntime('Twig\Runtime\EscaperRuntime');

        $this->parent = false;

        $this->blocks = [
            'content' => [$this, 'block_content'],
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
    <meta name=\"theme-color\" content=\"#182d35\">
    <title>";
        // line 7
        yield (string) $this->escaper->escape(((array_key_exists("title", $context)) ? (Twig\Extension\CoreExtension::default(($context["title"] ?? null), "SHOP IT")) : ("SHOP IT")), "html", null, true);
        yield "</title>
    <link rel=\"stylesheet\" href=\"/assets/css/style.css\">
    <script src=\"https://cdn.tailwindcss.com\"></script>
    <script src=\"/assets/script/sidebar.js\" defer></script>
</head>
<body class=\"app-page\">
    <div class=\"app-shell\">
        ";
        // line 14
        yield from $this->load("fragments/sidebar.twig", 14)->unwrap()->yield($context);
        // line 15
        yield "
        <main class=\"app-main\">
            <header class=\"app-topbar\">
                <p class=\"app-context\">ESPACE DE GESTION</p>
                <div class=\"app-identity\">
                    <span class=\"app-identity-name\">";
        // line 20
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "prenom", [], "any", false, false, false, 20), "html", null, true);
        yield " ";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "nom", [], "any", false, false, false, 20), "html", null, true);
        yield "</span>
                    <span class=\"app-identity-role\">";
        // line 21
        yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "role_label", [], "any", true, true, false, 21)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "role_label", [], "any", false, false, false, 21), "Employé")) : ("Employé")), "html", null, true);
        yield "</span>
                </div>
            </header>

            ";
        // line 25
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        // line 33
        yield "        </main>
    </div>
</body>
</html>";
        return; yield;
    }

    // line 25
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 26
        yield "                <section class=\"app-content\" aria-labelledby=\"page-title\">
                    <p class=\"app-eyebrow\">SHOP IT / APERÇU</p>
                    <h1 id=\"page-title\">Tableau de bord</h1>
                    <p class=\"app-welcome\">Bonjour ";
        // line 29
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "prenom", [], "any", false, false, false, 29), "html", null, true);
        yield ", bienvenue dans votre espace de travail.</p>
                    <div class=\"app-divider\" aria-hidden=\"true\"></div>
                </section>
            ";
        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "layout/main.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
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
        return array (  110 => 29,  105 => 26,  98 => 25,  90 => 33,  88 => 25,  81 => 21,  75 => 20,  68 => 15,  66 => 14,  56 => 7,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "layout/main.twig", $this->getSourcePath(...));
    }
}
