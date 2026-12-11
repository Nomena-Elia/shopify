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

/* fragments/sidebar.twig */
class __TwigTemplate_9479522d5072b51d1d739a3c01052a8d extends Template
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
        yield "<aside class=\"app-sidebar\" aria-label=\"Navigation principale\">
\t<a class=\"sidebar-brand\" href=\"/home\" aria-label=\"SHOP IT, accueil\">
\t\t<span>SHOP</span><strong>IT</strong>
\t</a>
\t<p class=\"sidebar-caption\">BACKOFFICE</p>

\t<nav id=\"menu\" data-user-id=\"";
        // line 7
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "id", [], "any", false, false, false, 7), "html", null, true);
        yield "\" aria-label=\"Menu principal\"></nav>
\t";
        // line 8
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "role_label", [], "any", false, false, false, 8) == "Admin")) {
            // line 9
            yield "\t\t<a class=\"sidebar-link sidebar-admin-link\" href=\"/admin/dashboard\">Tableau de bord</a>
\t";
        }
        // line 11
        yield "
\t<div class=\"sidebar-account\">
\t\t<span class=\"sidebar-avatar\" aria-hidden=\"true\">";
        // line 13
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::upper($this->env->getCharset(), Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "prenom", [], "any", false, false, false, 13), 0, 1)), "html", null, true);
        yield "</span>
\t\t<span class=\"sidebar-account-copy\">
\t\t\t<strong>";
        // line 15
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "prenom", [], "any", false, false, false, 15), "html", null, true);
        yield " ";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "nom", [], "any", false, false, false, 15), "html", null, true);
        yield "</strong>
\t\t\t<span>";
        // line 16
        yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "role_label", [], "any", true, true, false, 16)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "role_label", [], "any", false, false, false, 16), "Employé")) : ("Employé")), "html", null, true);
        yield "</span>
\t\t</span>
\t</div>
\t<a class=\"sidebar-link\" href=\"/profil\">Mon profil et sécurité</a>
\t<form class=\"sidebar-logout-form\" action=\"/logout\" method=\"post\">
\t\t<button class=\"sidebar-logout\" type=\"submit\">Se déconnecter</button>
\t</form>
</aside>
";
        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "fragments/sidebar.twig";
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
        return array (  80 => 16,  74 => 15,  69 => 13,  65 => 11,  61 => 9,  59 => 8,  55 => 7,  47 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "fragments/sidebar.twig", $this->getSourcePath(...));
    }
}
