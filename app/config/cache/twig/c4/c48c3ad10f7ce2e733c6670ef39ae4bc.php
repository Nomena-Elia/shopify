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

/* auth/signup.twig */
class __TwigTemplate_d28397bb14767b6be5a4116f270019e7 extends Template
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
    <title>Inscription Backoffice — SHOP IT</title>
    <script src=\"https://cdn.tailwindcss.com\"></script>
    <link rel=\"stylesheet\" href=\"/assets/css/style.css\">
    <script src=\"/assets/script/showPassword.js\" defer></script>
</head>
<body class=\"bo-login-page min-h-screen antialiased text-slate-900\">
    <div class=\"bo-bg\" aria-hidden=\"true\"></div>

    <main class=\"relative z-10 min-h-screen flex items-center justify-center px-4 py-8\">
        <section class=\"w-full max-w-md rounded-2xl bg-white/95 backdrop-blur-md border border-slate-200/80 p-7 sm:p-9 shadow-2xl\" aria-label=\"Inscription Backoffice\">
            <div class=\"flex flex-col items-center gap-2 mb-6\">
                <span class=\"inline-flex items-center gap-1.5 text-2xl font-black tracking-tight uppercase text-slate-950\">
                    SHOP <span class=\"px-2 py-0.5 rounded-md bg-slate-950 text-white text-sm font-extrabold tracking-wider\">IT</span>
                </span>
                <span class=\"text-[11px] font-bold tracking-[0.14em] uppercase text-slate-600 bg-slate-100 border border-slate-200 px-3 py-0.5 rounded-full\">
                    BACKOFFICE · INSCRIPTION
                </span>
            </div>

            <h1 class=\"text-xl font-bold text-slate-950\">Créer un compte employé</h1>
            <p class=\"mt-1 mb-5 text-xs sm:text-sm text-slate-500\">
                Le compte est créé en attente de validation par un administrateur.
            </p>

            ";
        // line 30
        if ((($tmp = ($context["error"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 31
            yield "                <div class=\"mb-4 rounded-lg bg-red-50 border border-red-200 px-3.5 py-2.5 text-xs sm:text-sm text-red-700\" role=\"alert\">
                    ";
            // line 32
            yield (string) $this->escaper->escape(($context["error"] ?? null), "html", null, true);
            yield "
                </div>
            ";
        }
        // line 35
        yield "
            ";
        // line 36
        if ((($tmp = ($context["success"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 37
            yield "                <div class=\"mb-4 rounded-lg bg-emerald-50 border border-emerald-200 px-3.5 py-2.5 text-xs sm:text-sm text-emerald-800\" role=\"status\">
                    ";
            // line 38
            yield (string) $this->escaper->escape(($context["success"] ?? null), "html", null, true);
            yield "
                </div>
            ";
        }
        // line 41
        yield "
            <form method=\"POST\" action=\"/register\" class=\"space-y-3.5\" novalidate>
                <div class=\"grid grid-cols-1 sm:grid-cols-2 gap-3.5\">
                    <div>
                        <label for=\"nom\" class=\"block text-xs font-semibold text-slate-700 mb-1\">Nom</label>
                        <input
                            type=\"text\"
                            id=\"nom\"
                            name=\"nom\"
                            value=\"";
        // line 50
        yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "nom", [], "any", true, true, false, 50)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "nom", [], "any", false, false, false, 50), "")) : ("")), "html", null, true);
        yield "\"
                            placeholder=\"Rakoto\"
                            required
                            autocomplete=\"family-name\"
                            class=\"w-full h-11 px-3.5 rounded-lg border border-slate-300 bg-white text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-slate-950 focus:ring-2 focus:ring-slate-950/10 transition\"
                        >
                        ";
        // line 56
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "nom", [], "any", false, false, false, 56)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 57
            yield "                            <p class=\"mt-1 text-xs text-red-600\" role=\"alert\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "nom", [], "any", false, false, false, 57), "html", null, true);
            yield "</p>
                        ";
        }
        // line 59
        yield "                    </div>

                    <div>
                        <label for=\"prenom\" class=\"block text-xs font-semibold text-slate-700 mb-1\">Prénom</label>
                        <input
                            type=\"text\"
                            id=\"prenom\"
                            name=\"prenom\"
                            value=\"";
        // line 67
        yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "prenom", [], "any", true, true, false, 67)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "prenom", [], "any", false, false, false, 67), "")) : ("")), "html", null, true);
        yield "\"
                            placeholder=\"Nantenaina\"
                            required
                            autocomplete=\"given-name\"
                            class=\"w-full h-11 px-3.5 rounded-lg border border-slate-300 bg-white text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-slate-950 focus:ring-2 focus:ring-slate-950/10 transition\"
                        >
                        ";
        // line 73
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "prenom", [], "any", false, false, false, 73)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 74
            yield "                            <p class=\"mt-1 text-xs text-red-600\" role=\"alert\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "prenom", [], "any", false, false, false, 74), "html", null, true);
            yield "</p>
                        ";
        }
        // line 76
        yield "                    </div>
                </div>

                <div>
                    <label for=\"email\" class=\"block text-xs font-semibold text-slate-700 mb-1\">Adresse e-mail professionnelle</label>
                    <input
                        type=\"email\"
                        id=\"email\"
                        name=\"email\"
                        value=\"";
        // line 85
        yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "email", [], "any", true, true, false, 85)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "email", [], "any", false, false, false, 85), "")) : ("")), "html", null, true);
        yield "\"
                        placeholder=\"prenom.nom@shopit.local\"
                        required
                        autocomplete=\"email\"
                        class=\"w-full h-11 px-3.5 rounded-lg border border-slate-300 bg-white text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-slate-950 focus:ring-2 focus:ring-slate-950/10 transition\"
                    >
                    ";
        // line 91
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "email", [], "any", false, false, false, 91)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 92
            yield "                        <p class=\"mt-1 text-xs text-red-600\" role=\"alert\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "email", [], "any", false, false, false, 92), "html", null, true);
            yield "</p>
                    ";
        }
        // line 94
        yield "                </div>

                <div>
                    <label for=\"password\" class=\"block text-xs font-semibold text-slate-700 mb-1\">Mot de passe</label>
                    <input
                        type=\"password\"
                        id=\"password\"
                        name=\"password\"
                        class=\"showable w-full h-11 px-3.5 rounded-lg border border-slate-300 bg-white text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-slate-950 focus:ring-2 focus:ring-slate-950/10 transition\"
                        placeholder=\"Minimum 8 caractères\"
                        required
                        value=\"";
        // line 105
        yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "password", [], "any", true, true, false, 105)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "password", [], "any", false, false, false, 105), "")) : ("")), "html", null, true);
        yield "\"
                        autocomplete=\"new-password\"
                    >
                    ";
        // line 108
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "password", [], "any", false, false, false, 108)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 109
            yield "                        <p class=\"mt-1 text-xs text-red-600\" role=\"alert\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "password", [], "any", false, false, false, 109), "html", null, true);
            yield "</p>
                    ";
        }
        // line 111
        yield "                </div>

                <div>
                    <label for=\"password_confirmation\" class=\"block text-xs font-semibold text-slate-700 mb-1\">Confirmer le mot de passe</label>
                    <input
                        type=\"password\"
                        id=\"password_confirmation\"
                        name=\"confirm\"
                        class=\"showable w-full h-11 px-3.5 rounded-lg border border-slate-300 bg-white text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-slate-950 focus:ring-2 focus:ring-slate-950/10 transition\"
                        placeholder=\"Répéter le mot de passe\"
                        required
                        autocomplete=\"new-password\"
                        value=\"";
        // line 123
        yield (string) $this->escaper->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "confirm", [], "any", true, true, false, 123)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["input"] ?? null), "confirm", [], "any", false, false, false, 123), "")) : ("")), "html", null, true);
        yield "\"
                    >
                    ";
        // line 125
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "confirm", [], "any", false, false, false, 125)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 126
            yield "                        <p class=\"mt-1 text-xs text-red-600\" role=\"alert\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["errors"] ?? null), "confirm", [], "any", false, false, false, 126), "html", null, true);
            yield "</p>
                    ";
        }
        // line 128
        yield "                </div>

                <button
                    type=\"submit\"
                    class=\"mt-2 w-full h-11 rounded-lg bg-slate-950 hover:bg-slate-800 text-white text-sm font-semibold cursor-pointer transition\"
                >
                    S\x27inscrire
                </button>
            </form>

            <div class=\"mt-5 pt-4 border-t border-slate-100 text-center text-xs text-slate-600\">
                Déjà un compte ?
                <a href=\"/login\" class=\"font-semibold text-slate-950 hover:underline\">Se connecter</a>
            </div>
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
        return "auth/signup.twig";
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
        return array (  240 => 128,  234 => 126,  232 => 125,  227 => 123,  213 => 111,  207 => 109,  205 => 108,  199 => 105,  186 => 94,  180 => 92,  178 => 91,  169 => 85,  158 => 76,  152 => 74,  150 => 73,  141 => 67,  131 => 59,  125 => 57,  123 => 56,  114 => 50,  103 => 41,  97 => 38,  94 => 37,  92 => 36,  89 => 35,  83 => 32,  80 => 31,  78 => 30,  47 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "auth/signup.twig", $this->getSourcePath(...));
    }
}
