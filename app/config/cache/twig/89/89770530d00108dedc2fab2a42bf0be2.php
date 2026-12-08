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

/* client/create.twig */
class __TwigTemplate_ce7b18d0ae8ce3616a6d2b684b88fe8b extends Template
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
        yield "Nouveau client — SHOP IT";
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
        yield "    <div class=\"max-w-2xl mx-auto\">
        <div class=\"flex items-center justify-between mb-6\">
            <div>
                <h1 class=\"text-xl font-bold text-slate-900\">Nouveau client</h1>
                <p class=\"text-sm text-slate-500\">Enregistrer un nouveau client dans le backoffice</p>
            </div>
            <a href=\"/clients\" class=\"px-3 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50\">
                ← Retour à la liste
            </a>
        </div>

        ";
        // line 17
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "global", [], "any", true, true, false, 17)) {
            // line 18
            yield "            <div class=\"mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700\">
                ";
            // line 19
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "global", [], "any", false, false, false, 19), "html", null, true);
            yield "
            </div>
        ";
        }
        // line 22
        yield "
        <form action=\"/clients\" method=\"POST\" class=\"bg-white border border-slate-200 rounded-xl shadow-sm p-6 space-y-5\">
            <div>
                <label for=\"nom\" class=\"block text-sm font-medium text-slate-700 mb-1\">
                    Nom <span class=\"text-red-500\">*</span>
                </label>
                <input
                    type=\"text\"
                    id=\"nom\"
                    name=\"nom\"
                    value=\"";
        // line 32
        yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "nom", [], "any", true, true, false, 32)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "nom", [], "any", false, false, false, 32), "")) : ("")), "html", null, true);
        yield "\"
                    maxlength=\"100\"
                    placeholder=\"Ex. Rakoto\"
                    class=\"w-full px-3.5 py-2 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-900 ";
        // line 35
        yield (string) ((CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "nom", [], "any", true, true, false, 35)) ? ("border-red-400 bg-red-50/40") : ("border-slate-300"));
        yield "\"
                >
                ";
        // line 37
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "nom", [], "any", true, true, false, 37)) {
            // line 38
            yield "                    <p class=\"mt-1 text-xs text-red-600\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "nom", [], "any", false, false, false, 38), "html", null, true);
            yield "</p>
                ";
        }
        // line 40
        yield "            </div>

            <div>
                <label for=\"prenom\" class=\"block text-sm font-medium text-slate-700 mb-1\">
                    Prénom <span class=\"text-red-500\">*</span>
                </label>
                <input
                    type=\"text\"
                    id=\"prenom\"
                    name=\"prenom\"
                    value=\"";
        // line 50
        yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "prenom", [], "any", true, true, false, 50)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "prenom", [], "any", false, false, false, 50), "")) : ("")), "html", null, true);
        yield "\"
                    maxlength=\"100\"
                    placeholder=\"Ex. Jean\"
                    class=\"w-full px-3.5 py-2 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-900 ";
        // line 53
        yield (string) ((CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "prenom", [], "any", true, true, false, 53)) ? ("border-red-400 bg-red-50/40") : ("border-slate-300"));
        yield "\"
                >
                ";
        // line 55
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "prenom", [], "any", true, true, false, 55)) {
            // line 56
            yield "                    <p class=\"mt-1 text-xs text-red-600\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "prenom", [], "any", false, false, false, 56), "html", null, true);
            yield "</p>
                ";
        }
        // line 58
        yield "            </div>

            <div>
                <label for=\"email\" class=\"block text-sm font-medium text-slate-700 mb-1\">
                    Adresse e-mail <span class=\"text-red-500\">*</span>
                </label>
                <input
                    type=\"email\"
                    id=\"email\"
                    name=\"email\"
                    value=\"";
        // line 68
        yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "email", [], "any", true, true, false, 68)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "email", [], "any", false, false, false, 68), "")) : ("")), "html", null, true);
        yield "\"
                    maxlength=\"150\"
                    placeholder=\"Ex. jean.rakoto@exemple.mg\"
                    class=\"w-full px-3.5 py-2 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-900 ";
        // line 71
        yield (string) ((CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "email", [], "any", true, true, false, 71)) ? ("border-red-400 bg-red-50/40") : ("border-slate-300"));
        yield "\"
                >
                ";
        // line 73
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "email", [], "any", true, true, false, 73)) {
            // line 74
            yield "                    <p class=\"mt-1 text-xs text-red-600\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "email", [], "any", false, false, false, 74), "html", null, true);
            yield "</p>
                ";
        }
        // line 76
        yield "            </div>

            <div class=\"pt-3 border-t border-slate-100 flex items-center justify-end gap-3\">
                <a href=\"/clients\" class=\"px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50\">
                    Annuler
                </a>
                <button type=\"submit\" class=\"px-4 py-2 text-sm font-medium text-white bg-slate-900 rounded-lg hover:bg-slate-800 cursor-pointer\">
                    Enregistrer le client
                </button>
            </div>
        </form>
    </div>
";
        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "client/create.twig";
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
        return array (  192 => 76,  186 => 74,  184 => 73,  179 => 71,  173 => 68,  161 => 58,  155 => 56,  153 => 55,  148 => 53,  142 => 50,  130 => 40,  124 => 38,  122 => 37,  117 => 35,  111 => 32,  99 => 22,  93 => 19,  90 => 18,  88 => 17,  75 => 6,  68 => 5,  57 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "client/create.twig", $this->getSourcePath(...));
    }
}
