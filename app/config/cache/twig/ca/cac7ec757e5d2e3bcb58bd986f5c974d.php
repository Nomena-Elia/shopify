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

                <form class=\"client-toolbar\" method=\"get\" action=\"/clients/\" role=\"search\">
                    <label class=\"client-search\">
                        <span>Rechercher un client</span>
                        <input type=\"search\" name=\"q\" value=\"";
        // line 17
        yield (string) $this->escaper->escape(($context["q"] ?? null), "html", null, true);
        yield "\" placeholder=\"Nom, prénom ou adresse e-mail\" aria-label=\"Nom, prénom ou adresse e-mail\">
                    </label>
                    <label class=\"client-page-size\">
                        <span>Par page</span>
                        <select name=\"per_page\">
                            ";
        // line 22
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable([15, 25, 50, 100]);
        foreach ($context['_seq'] as $context["_key"] => $context["page_size"]) {
            // line 23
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
        // line 25
        yield "                        </select>
                    </label>
                    <button class=\"client-button\" type=\"submit\">Rechercher</button>
                    ";
        // line 28
        if ((($tmp = ($context["q"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 29
            yield "                        <a class=\"client-reset\" href=\"/clients/\">Effacer</a>
                    ";
        }
        // line 31
        yield "                </form>

                <div class=\"client-table-wrap\">
                    <table class=\"client-table\">
                        <thead>
                            <tr>
                                <th scope=\"col\" aria-sort=\"";
        // line 37
        yield (string) (((($context["sort"] ?? null) == "id")) ? ((((($context["dir"] ?? null) == "asc")) ? ("ascending") : ("descending"))) : ("none"));
        yield "\">
                                    <a href=\"/clients/?sort=id&dir=";
        // line 38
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
        // line 40
        yield (string) (((($context["sort"] ?? null) == "nom")) ? ((((($context["dir"] ?? null) == "asc")) ? ("ascending") : ("descending"))) : ("none"));
        yield "\">
                                    <a href=\"/clients/?sort=nom&dir=";
        // line 41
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
        // line 43
        yield (string) (((($context["sort"] ?? null) == "prenom")) ? ((((($context["dir"] ?? null) == "asc")) ? ("ascending") : ("descending"))) : ("none"));
        yield "\">
                                    <a href=\"/clients/?sort=prenom&dir=";
        // line 44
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
        // line 46
        yield (string) (((($context["sort"] ?? null) == "email")) ? ((((($context["dir"] ?? null) == "asc")) ? ("ascending") : ("descending"))) : ("none"));
        yield "\">
                                    <a href=\"/clients/?sort=email&dir=";
        // line 47
        yield (string) ((((($context["sort"] ?? null) == "email") && (($context["dir"] ?? null) == "asc"))) ? ("desc") : ("asc"));
        yield "&q=";
        yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::urlencode(($context["q"] ?? null)), "html", null, true);
        yield "&per_page=";
        yield (string) $this->escaper->escape(($context["per_page"] ?? null), "html", null, true);
        yield "\">Adresse e-mail <span aria-hidden=\"true\">";
        yield (string) (((($context["sort"] ?? null) == "email")) ? ((((($context["dir"] ?? null) == "asc")) ? ("↑") : ("↓"))) : ("↕"));
        yield "</span></a>
                                </th>
                                <th scope=\"col\">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            ";
        // line 53
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["clients"] ?? null));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["client"]) {
            // line 54
            yield "                                <tr>
                                    <td class=\"client-id\">";
            // line 55
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["client"], "id", [], "any", false, false, false, 55), "html", null, true);
            yield "</td>
                                    <td>";
            // line 56
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["client"], "nom", [], "any", false, false, false, 56), "html", null, true);
            yield "</td>
                                    <td>";
            // line 57
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["client"], "prenom", [], "any", false, false, false, 57), "html", null, true);
            yield "</td>
                                    <td><a class=\"client-email\" href=\"mailto:";
            // line 58
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["client"], "email", [], "any", false, false, false, 58), "html", null, true);
            yield "\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["client"], "email", [], "any", false, false, false, 58), "html", null, true);
            yield "</a></td>
                                    <td><a class=\"client-view-button\" href=\"/clients/";
            // line 59
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["client"], "id", [], "any", false, false, false, 59), "html", null, true);
            yield "\">Voir</a></td>
                                </tr>
                            ";
            $context['_iterated'] = true;
        }
        // line 61
        if (!$context['_iterated']) {
            // line 62
            yield "                                <tr>
                                    <td class=\"client-empty\" colspan=\"5\">
                                        ";
            // line 64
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
        // line 68
        yield "                        </tbody>
                    </table>
                </div>

                <div class=\"client-pagination\">
                    <p class=\"client-range\">
                        ";
        // line 74
        if ((($tmp = ($context["total"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 75
            yield "                            Clients ";
            yield (string) $this->escaper->escape(($context["first_item"] ?? null), "html", null, true);
            yield " à ";
            yield (string) $this->escaper->escape(($context["last_item"] ?? null), "html", null, true);
            yield " sur ";
            yield (string) $this->escaper->escape(($context["total"] ?? null), "html", null, true);
            yield "
                        ";
        } else {
            // line 77
            yield "                            Aucun résultat
                        ";
        }
        // line 79
        yield "                    </p>
                    ";
        // line 80
        if ((($context["page_count"] ?? null) > 1)) {
            // line 81
            yield "                        <nav class=\"client-page-nav\" aria-label=\"Pagination des clients\">
                            ";
            // line 82
            if ((($context["page"] ?? null) > 1)) {
                // line 83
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
                // line 85
                yield "                                <span class=\"is-disabled\" aria-disabled=\"true\">Précédent</span>
                            ";
            }
            // line 87
            yield "                            <span class=\"client-page-current\">Page ";
            yield (string) $this->escaper->escape(($context["page"] ?? null), "html", null, true);
            yield " sur ";
            yield (string) $this->escaper->escape(($context["page_count"] ?? null), "html", null, true);
            yield "</span>
                            ";
            // line 88
            if ((($context["page"] ?? null) < ($context["page_count"] ?? null))) {
                // line 89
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
                // line 91
                yield "                                <span class=\"is-disabled\" aria-disabled=\"true\">Suivant</span>
                            ";
            }
            // line 93
            yield "                        </nav>
                    ";
        }
        // line 95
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
        return array (  325 => 95,  321 => 93,  317 => 91,  303 => 89,  301 => 88,  294 => 87,  290 => 85,  276 => 83,  274 => 82,  271 => 81,  269 => 80,  266 => 79,  262 => 77,  252 => 75,  250 => 74,  242 => 68,  231 => 64,  227 => 62,  225 => 61,  218 => 59,  212 => 58,  208 => 57,  204 => 56,  200 => 55,  197 => 54,  192 => 53,  177 => 47,  173 => 46,  162 => 44,  158 => 43,  147 => 41,  143 => 40,  132 => 38,  128 => 37,  120 => 31,  116 => 29,  114 => 28,  109 => 25,  95 => 23,  91 => 22,  83 => 17,  72 => 11,  63 => 4,  56 => 3,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "client/list.twig", $this->getSourcePath(...));
    }
}
