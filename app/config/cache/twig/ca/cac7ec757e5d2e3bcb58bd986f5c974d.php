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

/* client/list.twig */
class __TwigTemplate_e15def51a0f8ee6a7802d416ca104185 extends Template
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
    <meta name=\"theme-color\" content=\"#182d35\">
    <title>";
        // line 7
        yield (string) $this->escaper->escape(((array_key_exists("title", $context)) ? (Twig\Extension\CoreExtension::default(($context["title"] ?? null), "Clients | SHOP IT")) : ("Clients | SHOP IT")), "html", null, true);
        yield "</title>
    <link rel=\"stylesheet\" href=\"/assets/css/style.css\">
    <script src=\"/assets/script/sidebar.js\" defer></script>
</head>
<body class=\"app-page\">
    <div class=\"app-shell\">
        ";
        // line 13
        yield from $this->load("fragments/sidebar.twig", 13)->unwrap()->yield($context);
        // line 14
        yield "
        <main class=\"app-main\">
            <header class=\"app-topbar\">
                <p class=\"app-context\">ESPACE DE GESTION</p>
                <div class=\"app-identity\">
                    <span class=\"app-identity-name\">";
        // line 19
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "prenom", [], "any", false, false, false, 19), "html", null, true);
        yield " ";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "nom", [], "any", false, false, false, 19), "html", null, true);
        yield "</span>
                    <span class=\"app-identity-role\">";
        // line 20
        yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "role_label", [], "any", true, true, false, 20)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "role_label", [], "any", false, false, false, 20), "Employé")) : ("Employé")), "html", null, true);
        yield "</span>
                </div>
            </header>

            <section class=\"app-content client-content\" aria-labelledby=\"page-title\">
                <p class=\"app-eyebrow\">SHOP IT / GESTION</p>
                <div class=\"client-heading\">
                    <div>
                        <h1 id=\"page-title\">Clients</h1>
                        <p class=\"app-welcome\">Consultez et recherchez les clients enregistrés.</p>
                    </div>
                    <span class=\"client-total\">";
        // line 31
        yield (string) $this->escaper->escape(($context["total"] ?? null), "html", null, true);
        yield " client";
        yield (string) (((($context["total"] ?? null) == 1)) ? ("") : ("s"));
        yield "</span>
                </div>

                <form class=\"client-toolbar\" method=\"get\" action=\"/clients/\" role=\"search\">
                    <label class=\"client-search\">
                        <span>Rechercher un client</span>
                        <input type=\"search\" name=\"q\" value=\"";
        // line 37
        yield (string) $this->escaper->escape(($context["q"] ?? null), "html", null, true);
        yield "\" placeholder=\"Nom, prénom ou adresse e-mail\" aria-label=\"Nom, prénom ou adresse e-mail\">
                    </label>
                    <label class=\"client-page-size\">
                        <span>Par page</span>
                        <select name=\"per_page\">
                            ";
        // line 42
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable([15, 25, 50, 100]);
        foreach ($context['_seq'] as $context["_key"] => $context["page_size"]) {
            // line 43
            yield "                                <option value=\"";
            yield (string) $this->escaper->escape($context["page_size"], "html", null, true);
            yield "\" ";
            yield (string) (((($context["per_page"] ?? null) == $context["page_size"])) ? ("selected") : (""));
            yield ">";
            yield (string) $this->escaper->escape($context["page_size"], "html", null, true);
            yield "</option>
                            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['page_size'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 45
        yield "                        </select>
                    </label>
                    <button class=\"client-button\" type=\"submit\">Rechercher</button>
                    ";
        // line 48
        if ((($tmp = ($context["q"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 49
            yield "                        <a class=\"client-reset\" href=\"/clients/\">Effacer</a>
                    ";
        }
        // line 51
        yield "                </form>

                <div class=\"client-table-wrap\">
                    <table class=\"client-table\">
                        <thead>
                            <tr>
                                <th scope=\"col\" aria-sort=\"";
        // line 57
        yield (string) (((($context["sort"] ?? null) == "id")) ? ((((($context["dir"] ?? null) == "asc")) ? ("ascending") : ("descending"))) : ("none"));
        yield "\">
                                    <a href=\"/clients/?sort=id&dir=";
        // line 58
        yield (string) ((((($context["sort"] ?? null) == "id") && (($context["dir"] ?? null) == "asc"))) ? ("desc") : ("asc"));
        yield "&q=";
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::urlencode(($context["q"] ?? null)), "html", null, true);
        yield "&per_page=";
        yield (string) $this->escaper->escape(($context["per_page"] ?? null), "html", null, true);
        yield "\">N° <span aria-hidden=\"true\">";
        yield (string) (((($context["sort"] ?? null) == "id")) ? ((((($context["dir"] ?? null) == "asc")) ? ("↑") : ("↓"))) : ("↕"));
        yield "</span></a>
                                </th>
                                <th scope=\"col\" aria-sort=\"";
        // line 60
        yield (string) (((($context["sort"] ?? null) == "nom")) ? ((((($context["dir"] ?? null) == "asc")) ? ("ascending") : ("descending"))) : ("none"));
        yield "\">
                                    <a href=\"/clients/?sort=nom&dir=";
        // line 61
        yield (string) ((((($context["sort"] ?? null) == "nom") && (($context["dir"] ?? null) == "asc"))) ? ("desc") : ("asc"));
        yield "&q=";
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::urlencode(($context["q"] ?? null)), "html", null, true);
        yield "&per_page=";
        yield (string) $this->escaper->escape(($context["per_page"] ?? null), "html", null, true);
        yield "\">Nom <span aria-hidden=\"true\">";
        yield (string) (((($context["sort"] ?? null) == "nom")) ? ((((($context["dir"] ?? null) == "asc")) ? ("↑") : ("↓"))) : ("↕"));
        yield "</span></a>
                                </th>
                                <th scope=\"col\" aria-sort=\"";
        // line 63
        yield (string) (((($context["sort"] ?? null) == "prenom")) ? ((((($context["dir"] ?? null) == "asc")) ? ("ascending") : ("descending"))) : ("none"));
        yield "\">
                                    <a href=\"/clients/?sort=prenom&dir=";
        // line 64
        yield (string) ((((($context["sort"] ?? null) == "prenom") && (($context["dir"] ?? null) == "asc"))) ? ("desc") : ("asc"));
        yield "&q=";
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::urlencode(($context["q"] ?? null)), "html", null, true);
        yield "&per_page=";
        yield (string) $this->escaper->escape(($context["per_page"] ?? null), "html", null, true);
        yield "\">Prénom <span aria-hidden=\"true\">";
        yield (string) (((($context["sort"] ?? null) == "prenom")) ? ((((($context["dir"] ?? null) == "asc")) ? ("↑") : ("↓"))) : ("↕"));
        yield "</span></a>
                                </th>
                                <th scope=\"col\" aria-sort=\"";
        // line 66
        yield (string) (((($context["sort"] ?? null) == "email")) ? ((((($context["dir"] ?? null) == "asc")) ? ("ascending") : ("descending"))) : ("none"));
        yield "\">
                                    <a href=\"/clients/?sort=email&dir=";
        // line 67
        yield (string) ((((($context["sort"] ?? null) == "email") && (($context["dir"] ?? null) == "asc"))) ? ("desc") : ("asc"));
        yield "&q=";
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::urlencode(($context["q"] ?? null)), "html", null, true);
        yield "&per_page=";
        yield (string) $this->escaper->escape(($context["per_page"] ?? null), "html", null, true);
        yield "\">Adresse e-mail <span aria-hidden=\"true\">";
        yield (string) (((($context["sort"] ?? null) == "email")) ? ((((($context["dir"] ?? null) == "asc")) ? ("↑") : ("↓"))) : ("↕"));
        yield "</span></a>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            ";
        // line 72
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["clients"] ?? null));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["client"]) {
            // line 73
            yield "                                <tr>
                                    <td class=\"client-id\">";
            // line 74
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["client"], "id", [], "any", false, false, false, 74), "html", null, true);
            yield "</td>
                                    <td>";
            // line 75
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["client"], "nom", [], "any", false, false, false, 75), "html", null, true);
            yield "</td>
                                    <td>";
            // line 76
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["client"], "prenom", [], "any", false, false, false, 76), "html", null, true);
            yield "</td>
                                    <td><a class=\"client-email\" href=\"mailto:";
            // line 77
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["client"], "email", [], "any", false, false, false, 77), "html", null, true);
            yield "\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["client"], "email", [], "any", false, false, false, 77), "html", null, true);
            yield "</a></td>
                                </tr>
                            ";
            $context['_iterated'] = true;
        }
        // line 79
        if (!$context['_iterated']) {
            // line 80
            yield "                                <tr>
                                    <td class=\"client-empty\" colspan=\"4\">
                                        ";
            // line 82
            yield (string) (((($tmp = ($context["q"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("Aucun client ne correspond à cette recherche.") : ("Aucun client à afficher."));
            yield "
                                    </td>
                                </tr>
                            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['client'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 86
        yield "                        </tbody>
                    </table>
                </div>

                <div class=\"client-pagination\">
                    <p class=\"client-range\">
                        ";
        // line 92
        if ((($tmp = ($context["total"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 93
            yield "                            Clients ";
            yield (string) $this->escaper->escape(($context["first_item"] ?? null), "html", null, true);
            yield " à ";
            yield (string) $this->escaper->escape(($context["last_item"] ?? null), "html", null, true);
            yield " sur ";
            yield (string) $this->escaper->escape(($context["total"] ?? null), "html", null, true);
            yield "
                        ";
        } else {
            // line 95
            yield "                            Aucun résultat
                        ";
        }
        // line 97
        yield "                    </p>
                    ";
        // line 98
        if ((($context["page_count"] ?? null) > 1)) {
            // line 99
            yield "                        <nav class=\"client-page-nav\" aria-label=\"Pagination des clients\">
                            ";
            // line 100
            if ((($context["page"] ?? null) > 1)) {
                // line 101
                yield "                                <a href=\"/clients/?page=";
                yield (string) $this->escaper->escape((($context["page"] ?? null) - 1), "html", null, true);
                yield "&sort=";
                yield (string) $this->escaper->escape(($context["sort"] ?? null), "html", null, true);
                yield "&dir=";
                yield (string) $this->escaper->escape(($context["dir"] ?? null), "html", null, true);
                yield "&q=";
                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::urlencode(($context["q"] ?? null)), "html", null, true);
                yield "&per_page=";
                yield (string) $this->escaper->escape(($context["per_page"] ?? null), "html", null, true);
                yield "\">Précédent</a>
                            ";
            } else {
                // line 103
                yield "                                <span class=\"is-disabled\" aria-disabled=\"true\">Précédent</span>
                            ";
            }
            // line 105
            yield "                            <span class=\"client-page-current\">Page ";
            yield (string) $this->escaper->escape(($context["page"] ?? null), "html", null, true);
            yield " sur ";
            yield (string) $this->escaper->escape(($context["page_count"] ?? null), "html", null, true);
            yield "</span>
                            ";
            // line 106
            if ((($context["page"] ?? null) < ($context["page_count"] ?? null))) {
                // line 107
                yield "                                <a href=\"/clients/?page=";
                yield (string) $this->escaper->escape((($context["page"] ?? null) + 1), "html", null, true);
                yield "&sort=";
                yield (string) $this->escaper->escape(($context["sort"] ?? null), "html", null, true);
                yield "&dir=";
                yield (string) $this->escaper->escape(($context["dir"] ?? null), "html", null, true);
                yield "&q=";
                yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::urlencode(($context["q"] ?? null)), "html", null, true);
                yield "&per_page=";
                yield (string) $this->escaper->escape(($context["per_page"] ?? null), "html", null, true);
                yield "\">Suivant</a>
                            ";
            } else {
                // line 109
                yield "                                <span class=\"is-disabled\" aria-disabled=\"true\">Suivant</span>
                            ";
            }
            // line 111
            yield "                        </nav>
                    ";
        }
        // line 113
        yield "                </div>
            </section>
        </main>
    </div>
</body>
</html>
";
        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "client/list.twig";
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
        return array (  341 => 113,  337 => 111,  333 => 109,  319 => 107,  317 => 106,  310 => 105,  306 => 103,  292 => 101,  290 => 100,  287 => 99,  285 => 98,  282 => 97,  278 => 95,  268 => 93,  266 => 92,  258 => 86,  247 => 82,  243 => 80,  241 => 79,  232 => 77,  228 => 76,  224 => 75,  220 => 74,  217 => 73,  212 => 72,  198 => 67,  194 => 66,  183 => 64,  179 => 63,  168 => 61,  164 => 60,  153 => 58,  149 => 57,  141 => 51,  137 => 49,  135 => 48,  130 => 45,  116 => 43,  112 => 42,  104 => 37,  93 => 31,  79 => 20,  73 => 19,  66 => 14,  64 => 13,  55 => 7,  47 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "client/list.twig", $this->getSourcePath(...));
    }
}
