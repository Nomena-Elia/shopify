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

/* login.twig */
class __TwigTemplate_b661e064f46e71f4f822ac4f6416a067 extends Template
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
        yield "<?php

declare(strict_types=1);

\$email = \$email ?? \x27\x27;
\$error = \$error ?? null;
?>
<!DOCTYPE html>
<html lang=\"fr\">

<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Sign in — Shop IT</title>
    <link rel=\"stylesheet\" href=\"/assets/css/style.css\">
</head>

<body class=\"shop-login-page\">
    <div class=\"shop-bg\" aria-hidden=\"true\"></div>
    <main class=\"shop-modal-wrap\">
        <section class=\"shop-card\" aria-label=\"Connexion\">
            <div class=\"shop-brand-mark\" aria-label=\"SHOP IT\">
                <span class=\"shop-brand-text\">SHOP <span class=\"shop-brand-accent\">IT</span></span>
            </div>

            <h1 class=\"shop-title\">Sign in</h1>
            <p class=\"shop-subtitle\">Enter your email and password to continue</p>

            ";
        // line 29
        if ( !(null === ($context["error"] ?? null))) {
            // line 30
            yield "                <div class=\"shop-alert\" role=\"alert\">
                    ";
            // line 31
            yield (string) $this->escaper->escape(($context["error"] ?? null), "html", null, true);
            yield "
                </div>
            ";
        }
        // line 34
        yield "
            <form class=\"shop-form\" method=\"POST\" action=\"/login\" novalidate>
                <div class=\"shop-field\">
                    <label for=\"email\" class=\"sr-only\">Email</label>
                    <input
                        type=\"email\"
                        id=\"email\"
                        name=\"email\"
                        value=\"";
        // line 42
        yield (string) $this->escaper->escape((($_v0 = ($context["input"] ?? null)) && is_array($_v0) || $_v0 instanceof ArrayAccess ? ($_v0["email"] ?? null) : null), "html", null, true);
        yield "\"
                        placeholder=\"Email\"
                        autocomplete=\"email\">
                </div>

                <div class=\"shop-field\">
                    <label for=\"password\" class=\"sr-only\">Password</label>
                    <input
                        type=\"password\"
                        id=\"password\"
                        name=\"password\"
                        placeholder=\"Password\"
                        autocomplete=\"current-password\"
                        value=\"";
        // line 55
        yield (string) $this->escaper->escape((($_v1 = ($context["input"] ?? null)) && is_array($_v1) || $_v1 instanceof ArrayAccess ? ($_v1["password"] ?? null) : null), "html", null, true);
        yield "\">
                </div>

                <button type=\"submit\" class=\"btn-continue\">Continue</button>
                <button type=\"button\" class=\"btn-secondary\">Sign up</button>
                <a href=\"/forgot\">Forgot my password</a>
            </form>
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
        return "login.twig";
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
        return array (  114 => 55,  98 => 42,  88 => 34,  82 => 31,  79 => 30,  77 => 29,  47 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "login.twig", $this->getSourcePath(...));
    }
}
