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

/* client/show.twig */
class __TwigTemplate_25168af5d5681152489fde24ef95ae51 extends Template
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
            'title' => [$this, 'block_title'],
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
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Client #";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["client"] ?? null), "id", [], "any", false, false, false, 3), "html", null, true);
        yield " — ";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["client"] ?? null), "prenom", [], "any", false, false, false, 3), "html", null, true);
        yield " ";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["client"] ?? null), "nom", [], "any", false, false, false, 3), "html", null, true);
        return; yield;
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 6
        yield "    <div class=\"max-w-3xl mx-auto space-y-6\">
        <div class=\"flex items-center justify-between\">
            <div>
                <h1 class=\"text-xl font-bold text-slate-900\">";
        // line 9
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["client"] ?? null), "prenom", [], "any", false, false, false, 9), "html", null, true);
        yield " ";
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["client"] ?? null), "nom", [], "any", false, false, false, 9), "html", null, true);
        yield "</h1>
                <p class=\"text-sm text-slate-500\">Fiche client #";
        // line 10
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["client"] ?? null), "id", [], "any", false, false, false, 10), "html", null, true);
        yield "</p>
            </div>
            <div class=\"flex items-center gap-2\">
                <a href=\"/clients\" class=\"px-3 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50\">
                    ← Retour à la liste
                </a>
                <a href=\"/clients/";
        // line 16
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["client"] ?? null), "id", [], "any", false, false, false, 16), "html", null, true);
        yield "/edit\" class=\"px-3 py-2 text-sm font-medium text-white bg-slate-900 rounded-lg hover:bg-slate-800\">
                    Modifier
                </a>
            </div>
        </div>

        <div class=\"bg-white border border-slate-200 rounded-xl shadow-sm p-6\">
            <h2 class=\"text-sm font-semibold uppercase tracking-wider text-slate-500 mb-4\">Informations générales</h2>
            <dl class=\"grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm\">
                <div class=\"p-3 rounded-lg bg-slate-50\">
                    <dt class=\"text-slate-500\">Nom</dt>
                    <dd class=\"mt-1 font-medium text-slate-900\">";
        // line 27
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["client"] ?? null), "nom", [], "any", false, false, false, 27), "html", null, true);
        yield "</dd>
                </div>
                <div class=\"p-3 rounded-lg bg-slate-50\">
                    <dt class=\"text-slate-500\">Prénom</dt>
                    <dd class=\"mt-1 font-medium text-slate-900\">";
        // line 31
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["client"] ?? null), "prenom", [], "any", false, false, false, 31), "html", null, true);
        yield "</dd>
                </div>
                <div class=\"p-3 rounded-lg bg-slate-50 sm:col-span-2\">
                    <dt class=\"text-slate-500\">Adresse e-mail</dt>
                    <dd class=\"mt-1 font-medium text-slate-900\">";
        // line 35
        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["client"] ?? null), "email", [], "any", false, false, false, 35), "html", null, true);
        yield "</dd>
                </div>
            </dl>
        </div>

        ";
        // line 40
        if (array_key_exists("commandes", $context)) {
            // line 41
            yield "            <div class=\"bg-white border border-slate-200 rounded-xl shadow-sm p-6\">
                <div class=\"flex items-center justify-between mb-4\">
                    <h2 class=\"text-sm font-semibold uppercase tracking-wider text-slate-500\">
                        Commandes du client (";
            // line 44
            yield (string) $this->escaper->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["commandes"] ?? null)), "html", null, true);
            yield ")
                    </h2>
                </div>

                ";
            // line 48
            if (Twig\Extension\CoreExtension::testEmpty(($context["commandes"] ?? null))) {
                // line 49
                yield "                    <p class=\"text-sm text-slate-500\">Aucune commande enregistrée pour ce client.</p>
                ";
            } else {
                // line 51
                yield "                    <div class=\"overflow-x-auto\">
                        <table class=\"w-full text-sm text-left border-collapse\">
                            <thead>
                                <tr class=\"border-b border-slate-200 text-slate-500\">
                                    <th class=\"py-2 pr-4 font-medium\">#</th>
                                    <th class=\"py-2 pr-4 font-medium\">Date</th>
                                    <th class=\"py-2 pr-4 font-medium\">Statut</th>
                                    <th class=\"py-2 text-right font-medium\">Action</th>
                                </tr>
                            </thead>
                            <tbody class=\"divide-y divide-slate-100\">
                                ";
                // line 62
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(($context["commandes"] ?? null));
                foreach ($context['_seq'] as $context["_key"] => $context["commande"]) {
                    // line 63
                    yield "                                    <tr>
                                        <td class=\"py-2.5 pr-4 font-medium text-slate-900\">#";
                    // line 64
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "id", [], "any", false, false, false, 64), "html", null, true);
                    yield "</td>
                                        <td class=\"py-2.5 pr-4 text-slate-600\">";
                    // line 65
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "date_commande", [], "any", false, false, false, 65), "html", null, true);
                    yield "</td>
                                        <td class=\"py-2.5 pr-4 text-slate-700\">";
                    // line 66
                    yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "statut", [], "any", true, true, false, 66)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "statut", [], "any", false, false, false, 66), "En cours")) : ("En cours")), "html", null, true);
                    yield "</td>
                                        <td class=\"py-2.5 text-right\">
                                            <a href=\"/commandes/";
                    // line 68
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "id", [], "any", false, false, false, 68), "html", null, true);
                    yield "\" class=\"text-slate-900 font-medium hover:underline\">
                                                Voir
                                            </a>
                                        </td>
                                    </tr>
                                ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['commande'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
                // line 74
                yield "                            </tbody>
                        </table>
                    </div>
                ";
            }
            // line 78
            yield "            </div>
        ";
        }
        // line 80
        yield "    </div>
";
        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "client/show.twig";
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
        return array (  212 => 80,  208 => 78,  202 => 74,  189 => 68,  184 => 66,  180 => 65,  176 => 64,  173 => 63,  169 => 62,  156 => 51,  152 => 49,  150 => 48,  143 => 44,  138 => 41,  136 => 40,  128 => 35,  121 => 31,  114 => 27,  100 => 16,  91 => 10,  85 => 9,  80 => 6,  73 => 5,  57 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "client/show.twig", $this->getSourcePath(...));
    }
}
