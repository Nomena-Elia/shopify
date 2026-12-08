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
            ";
        // line 8
        if ((($context["edit"] ?? null) == true)) {
            // line 9
            yield "                <div>
                <h1 class=\"text-xl font-bold text-slate-900\">Modifiez le client</h1>
            </div>
            ";
        } else {
            // line 13
            yield "                <div>
                    <h1 class=\"text-xl font-bold text-slate-900\">Nouveau client</h1>
                    <p class=\"text-sm text-slate-500\">Enregistrer un nouveau client dans le backoffice</p>
                </div>
            ";
        }
        // line 18
        yield "            <a href=\"/clients\" class=\"px-3 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50\">
                ← Retour à la liste
            </a>
        </div>

        ";
        // line 23
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "global", [], "any", true, true, false, 23)) {
            // line 24
            yield "            <div class=\"mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700\">
                ";
            // line 25
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "global", [], "any", false, false, false, 25), "html", null, true);
            yield "
            </div>
        ";
        }
        // line 28
        yield "
        <form action=\"";
        // line 29
        yield (string) (((($context["edit"] ?? null) == false)) ? ("/clients") : ("/clients/update"));
        yield "\" method=\"POST\" class=\"bg-white border border-slate-200 rounded-xl shadow-sm p-6 space-y-5\">
            <div>
                ";
        // line 31
        if ((($context["edit"] ?? null) == true)) {
            // line 32
            yield "                    <input type=\"hidden\" name=\"id\" value=\"";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "id", [], "any", false, false, false, 32), "html", null, true);
            yield "\">
                ";
        }
        // line 34
        yield "                <label for=\"nom\" class=\"block text-sm font-medium text-slate-700 mb-1\">
                    Nom <span class=\"text-red-500\">*</span>
                </label>
                <input
                    type=\"text\"
                    id=\"nom\"
                    name=\"nom\"
                    value=\"";
        // line 41
        yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "nom", [], "any", true, true, false, 41)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "nom", [], "any", false, false, false, 41), "")) : ("")), "html", null, true);
        yield "\"
                    maxlength=\"100\"
                    placeholder=\"Ex. Rakoto\"
                    class=\"w-full px-3.5 py-2 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-900 ";
        // line 44
        yield (string) ((CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "nom", [], "any", true, true, false, 44)) ? ("border-red-400 bg-red-50/40") : ("border-slate-300"));
        yield "\"
                >
                ";
        // line 46
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "nom", [], "any", true, true, false, 46)) {
            // line 47
            yield "                    <p class=\"mt-1 text-xs text-red-600\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "nom", [], "any", false, false, false, 47), "html", null, true);
            yield "</p>
                ";
        }
        // line 49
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
        // line 59
        yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "prenom", [], "any", true, true, false, 59)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "prenom", [], "any", false, false, false, 59), "")) : ("")), "html", null, true);
        yield "\"
                    maxlength=\"100\"
                    placeholder=\"Ex. Jean\"
                    class=\"w-full px-3.5 py-2 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-900 ";
        // line 62
        yield (string) ((CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "prenom", [], "any", true, true, false, 62)) ? ("border-red-400 bg-red-50/40") : ("border-slate-300"));
        yield "\"
                >
                ";
        // line 64
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "prenom", [], "any", true, true, false, 64)) {
            // line 65
            yield "                    <p class=\"mt-1 text-xs text-red-600\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "prenom", [], "any", false, false, false, 65), "html", null, true);
            yield "</p>
                ";
        }
        // line 67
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
        // line 77
        yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "email", [], "any", true, true, false, 77)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "email", [], "any", false, false, false, 77), "")) : ("")), "html", null, true);
        yield "\"
                    maxlength=\"150\"
                    placeholder=\"Ex. jean.rakoto@exemple.mg\"
                    class=\"w-full px-3.5 py-2 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-900 ";
        // line 80
        yield (string) ((CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "email", [], "any", true, true, false, 80)) ? ("border-red-400 bg-red-50/40") : ("border-slate-300"));
        yield "\"
                >
                ";
        // line 82
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "email", [], "any", true, true, false, 82)) {
            // line 83
            yield "                    <p class=\"mt-1 text-xs text-red-600\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "email", [], "any", false, false, false, 83), "html", null, true);
            yield "</p>
                ";
        }
        // line 85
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
        return array (  218 => 85,  212 => 83,  210 => 82,  205 => 80,  199 => 77,  187 => 67,  181 => 65,  179 => 64,  174 => 62,  168 => 59,  156 => 49,  150 => 47,  148 => 46,  143 => 44,  137 => 41,  128 => 34,  122 => 32,  120 => 31,  115 => 29,  112 => 28,  106 => 25,  103 => 24,  101 => 23,  94 => 18,  87 => 13,  81 => 9,  79 => 8,  75 => 6,  68 => 5,  57 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "client/create.twig", $this->getSourcePath(...));
    }
}
