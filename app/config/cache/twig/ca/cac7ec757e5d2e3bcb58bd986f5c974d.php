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

        $this->blocks = [
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->parent ??= $this->load("layout/main.twig", 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->load("layout/main.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 4
        yield "            <section class=\"app-content client-content\" aria-labelledby=\"page-title\">
                <p class=\"app-eyebrow\">SHOP IT / GESTION</p>
                <div class=\"client-heading\">
                    <div>
                        <h1 id=\"page-title\">Clients</h1>
                        <p class=\"app-welcome\">Consultez et recherchez les clients enregistrés.</p>
                    </div>
                    <span class=\"client-total\">";
        // line 11
        yield (string) $this->escaper->escape(($context["total"] ?? null), "html", null, true);
        yield " client";
        yield (string) (((($context["total"] ?? null) == 1)) ? ("") : ("s"));
        yield "</span>
                </div>

                ";
        // line 14
        if ((($tmp = ($context["message"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 15
            yield "                    <p class=\"client-notice\" role=\"status\">";
            yield (string) $this->escaper->escape(($context["message"] ?? null), "html", null, true);
            yield "</p>
                ";
        }
        // line 17
        yield "
                <form class=\"client-toolbar\" method=\"get\" action=\"/clients/\" role=\"search\">
                    <label class=\"client-search\">
                        <span>Rechercher un client</span>
                        <input type=\"search\" name=\"q\" value=\"";
        // line 21
        yield (string) $this->escaper->escape(($context["q"] ?? null), "html", null, true);
        yield "\" placeholder=\"Nom, prénom ou adresse e-mail\" aria-label=\"Nom, prénom ou adresse e-mail\">
                    </label>
                    <label class=\"client-page-size\">
                        <span>Par page</span>
                        <select name=\"per_page\">
                            ";
        // line 26
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable([15, 25, 50, 100]);
        foreach ($context['_seq'] as $context["_key"] => $context["page_size"]) {
            // line 27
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
        // line 29
        yield "                        </select>
                    </label>
                    <button class=\"client-button\" type=\"submit\">Rechercher</button>
                    ";
        // line 32
        if ((($tmp = ($context["q"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 33
            yield "                        <a class=\"client-reset\" href=\"/clients/\">Effacer</a>
                    ";
        }
        // line 35
        yield "                </form>

                <div class=\"client-table-wrap\">
                    <table class=\"client-table\">
                        <thead>
                            <tr>
                                <th scope=\"col\" aria-sort=\"";
        // line 41
        yield (string) (((($context["sort"] ?? null) == "id")) ? ((((($context["dir"] ?? null) == "asc")) ? ("ascending") : ("descending"))) : ("none"));
        yield "\">
                                    <a href=\"/clients/?sort=id&dir=";
        // line 42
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
        // line 44
        yield (string) (((($context["sort"] ?? null) == "nom")) ? ((((($context["dir"] ?? null) == "asc")) ? ("ascending") : ("descending"))) : ("none"));
        yield "\">
                                    <a href=\"/clients/?sort=nom&dir=";
        // line 45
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
        // line 47
        yield (string) (((($context["sort"] ?? null) == "prenom")) ? ((((($context["dir"] ?? null) == "asc")) ? ("ascending") : ("descending"))) : ("none"));
        yield "\">
                                    <a href=\"/clients/?sort=prenom&dir=";
        // line 48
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
        // line 50
        yield (string) (((($context["sort"] ?? null) == "email")) ? ((((($context["dir"] ?? null) == "asc")) ? ("ascending") : ("descending"))) : ("none"));
        yield "\">
                                    <a href=\"/clients/?sort=email&dir=";
        // line 51
        yield (string) ((((($context["sort"] ?? null) == "email") && (($context["dir"] ?? null) == "asc"))) ? ("desc") : ("asc"));
        yield "&q=";
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::urlencode(($context["q"] ?? null)), "html", null, true);
        yield "&per_page=";
        yield (string) $this->escaper->escape(($context["per_page"] ?? null), "html", null, true);
        yield "\">Adresse e-mail <span aria-hidden=\"true\">";
        yield (string) (((($context["sort"] ?? null) == "email")) ? ((((($context["dir"] ?? null) == "asc")) ? ("↑") : ("↓"))) : ("↕"));
        yield "</span></a>
                                </th>
                                <th scope=\"col\">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            ";
        // line 57
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["clients"] ?? null));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["client"]) {
            // line 58
            yield "                                <tr>
                                    <td class=\"client-id\">";
            // line 59
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["client"], "id", [], "any", false, false, false, 59), "html", null, true);
            yield "</td>
                                    <td>";
            // line 60
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["client"], "nom", [], "any", false, false, false, 60), "html", null, true);
            yield "</td>
                                    <td>";
            // line 61
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["client"], "prenom", [], "any", false, false, false, 61), "html", null, true);
            yield "</td>
                                    <td><a class=\"client-email\" href=\"mailto:";
            // line 62
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["client"], "email", [], "any", false, false, false, 62), "html", null, true);
            yield "\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["client"], "email", [], "any", false, false, false, 62), "html", null, true);
            yield "</a></td>
                                    <td class=\"client-actions\">
                                        <a class=\"client-view-button\" href=\"/clients/";
            // line 64
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["client"], "id", [], "any", false, false, false, 64), "html", null, true);
            yield "\">Voir</a>
                                        <form action=\"/clients/";
            // line 65
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["client"], "id", [], "any", false, false, false, 65), "html", null, true);
            yield "/supprimer\" method=\"post\" onsubmit=\"return confirm(\x27Supprimer ce client ?\x27);\">
                                            <input type=\"hidden\" name=\"page\" value=\"";
            // line 66
            yield (string) $this->escaper->escape(($context["page"] ?? null), "html", null, true);
            yield "\">
                                            <input type=\"hidden\" name=\"per_page\" value=\"";
            // line 67
            yield (string) $this->escaper->escape(($context["per_page"] ?? null), "html", null, true);
            yield "\">
                                            <input type=\"hidden\" name=\"sort\" value=\"";
            // line 68
            yield (string) $this->escaper->escape(($context["sort"] ?? null), "html", null, true);
            yield "\">
                                            <input type=\"hidden\" name=\"dir\" value=\"";
            // line 69
            yield (string) $this->escaper->escape(($context["dir"] ?? null), "html", null, true);
            yield "\">
                                            <input type=\"hidden\" name=\"q\" value=\"";
            // line 70
            yield (string) $this->escaper->escape(($context["q"] ?? null), "html", null, true);
            yield "\">
                                            <button class=\"client-delete-button\" type=\"submit\">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            ";
            $context['_iterated'] = true;
        }
        // line 75
        if (!$context['_iterated']) {
            // line 76
            yield "                                <tr>
                                    <td class=\"client-empty\" colspan=\"5\">
                                        ";
            // line 78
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
        // line 82
        yield "                        </tbody>
                    </table>
                </div>

                <div class=\"client-pagination\">
                    <p class=\"client-range\">
                        ";
        // line 88
        if ((($tmp = ($context["total"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 89
            yield "                            Clients ";
            yield (string) $this->escaper->escape(($context["first_item"] ?? null), "html", null, true);
            yield " à ";
            yield (string) $this->escaper->escape(($context["last_item"] ?? null), "html", null, true);
            yield " sur ";
            yield (string) $this->escaper->escape(($context["total"] ?? null), "html", null, true);
            yield "
                        ";
        } else {
            // line 91
            yield "                            Aucun résultat
                        ";
        }
        // line 93
        yield "                    </p>
                    ";
        // line 94
        if ((($context["page_count"] ?? null) > 1)) {
            // line 95
            yield "                        <nav class=\"client-page-nav\" aria-label=\"Pagination des clients\">
                            ";
            // line 96
            if ((($context["page"] ?? null) > 1)) {
                // line 97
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
                // line 99
                yield "                                <span class=\"is-disabled\" aria-disabled=\"true\">Précédent</span>
                            ";
            }
            // line 101
            yield "                            <span class=\"client-page-current\">Page ";
            yield (string) $this->escaper->escape(($context["page"] ?? null), "html", null, true);
            yield " sur ";
            yield (string) $this->escaper->escape(($context["page_count"] ?? null), "html", null, true);
            yield "</span>
                            ";
            // line 102
            if ((($context["page"] ?? null) < ($context["page_count"] ?? null))) {
                // line 103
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
                // line 105
                yield "                                <span class=\"is-disabled\" aria-disabled=\"true\">Suivant</span>
                            ";
            }
            // line 107
            yield "                        </nav>
                    ";
        }
        // line 109
        yield "                </div>
            </section>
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
        return array (  364 => 109,  360 => 107,  356 => 105,  342 => 103,  340 => 102,  333 => 101,  329 => 99,  315 => 97,  313 => 96,  310 => 95,  308 => 94,  305 => 93,  301 => 91,  291 => 89,  289 => 88,  281 => 82,  270 => 78,  266 => 76,  264 => 75,  254 => 70,  250 => 69,  246 => 68,  242 => 67,  238 => 66,  234 => 65,  230 => 64,  223 => 62,  219 => 61,  215 => 60,  211 => 59,  208 => 58,  203 => 57,  188 => 51,  184 => 50,  173 => 48,  169 => 47,  158 => 45,  154 => 44,  143 => 42,  139 => 41,  131 => 35,  127 => 33,  125 => 32,  120 => 29,  106 => 27,  102 => 26,  94 => 21,  88 => 17,  82 => 15,  80 => 14,  72 => 11,  63 => 4,  56 => 3,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "client/list.twig", $this->getSourcePath(...));
    }
}
