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

/* auth/login.twig */
class __TwigTemplate_5905af072eff4ce1858e8f5827721046 extends Template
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
    <title>Connexion Backoffice — SHOP IT</title>
    <link rel=\"stylesheet\" href=\"/assets/css/style.css\">
    <script src=\"/assets/script/showPassword.js\" defer></script>
</head>
<body class=\"bo-login-page\">
    <div class=\"bo-bg\" aria-hidden=\"true\"></div>
    <main class=\"bo-modal-wrap\">
        <section class=\"bo-card\" aria-label=\"Connexion Backoffice\">
            <div class=\"bo-brand-mark\" aria-label=\"SHOP IT Backoffice\">
                <span class=\"bo-brand-text\">SHOP <span class=\"bo-brand-accent\">IT</span></span>
                <span class=\"bo-env-pill\">BACKOFFICE</span>
            </div>

            <h1 class=\"bo-title\">Connexion Backoffice</h1>
            <p class=\"bo-subtitle\">Gerez SHOP IT</p>

            ";
        // line 22
        if ((($tmp = ($context["message"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 23
            yield "                <div class=\"bo-alert bo-alert-success\" role=\"status\">
                    ";
            // line 24
            yield (string) $this->escaper->escape(($context["message"] ?? null), "html", null, true);
            yield "
                </div>
            ";
        }
        // line 27
        yield "
            ";
        // line 28
        if ((($tmp = ($context["error"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 29
            yield "                <div class=\"bo-alert\" role=\"alert\">
                    ";
            // line 30
            yield (string) $this->escaper->escape(($context["error"] ?? null), "html", null, true);
            yield "
                </div>
            ";
        }
        // line 33
        yield "
            <form class=\"bo-form\" method=\"POST\" action=\"/login\" novalidate>
                <div class=\"bo-field\">
                    <label for=\"email\">Adresse e-mail</label>
                    <input
                        type=\"email\"
                        id=\"email\"
                        name=\"email\"
                        value=\"";
        // line 41
        yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "email", [], "array", true, true, false, 41)) ? (Twig\Extension\CoreExtension::default((($_v0 = ($context["input"] ?? null)) && is_array($_v0) || $_v0 instanceof ArrayAccess ? ($_v0["email"] ?? null) : null), "")) : ("")), "html", null, true);
        yield "\"
                        placeholder=\"prenom.nom@shopit.local\"
                        required
                        autocomplete=\"email\"
                    >
                </div>

                <div class=\"bo-field\">
                    <label for=\"password\">Mot de passe</label>
                    <input
                        type=\"password\"
                        id=\"password\"
                        name=\"password\"
                        class=\"showable\"
                        placeholder=\"••••••••\"
                        required
                        autocomplete=\"current-password\"
                    >
                </div>

                <button type=\"submit\" class=\"btn-bo-submit\">Se connecter</button>
                <a href=\"/register\"><button type=\"button\" class=\"btn-secondary\">S\x27inscrire</button></a>
            </form>

            <p class=\"bo-footer-note\">Espace interne uniquement.</p>
        </section>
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
        return "auth/login.twig";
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
        return array (  105 => 41,  95 => 33,  89 => 30,  86 => 29,  84 => 28,  81 => 27,  75 => 24,  72 => 23,  70 => 22,  47 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "auth/login.twig", $this->getSourcePath(...));
    }
}
