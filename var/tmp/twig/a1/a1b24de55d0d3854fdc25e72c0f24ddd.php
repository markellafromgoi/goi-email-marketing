<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @MauticForm/Tokens/tokens_help_bundle.html.twig */
class __TwigTemplate_9d4e8e017e5c0105010d019e6648e2a6 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        $context["childContainer"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 2
            yield "<p class=\"pi-md text-helper\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.form.redirect_url"), "html", null, true);
            yield "</p>

<ul id=\"formTokensAccordion\" class=\"accordion\" role=\"tablist\" aria-multiselectable=\"true\">
    <!-- Form specific tokens -->
    <li class=\"panel\">
        <a role=\"button\" id=\"headingFormTokens\" class=\"accordion-heading collapsed\" data-toggle=\"collapse\"
            data-parent=\"#formTokensAccordion\" href=\"#collapseFormTokens\" aria-expanded=\"false\"
            aria-controls=\"collapseFormTokens\">
            <i class=\"ri-arrow-down-s-line accordion-arrow\"></i>
            <span class=\"accordion-title\">";
            // line 11
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.form_tokens"), "html", null, true);
            yield "</span>
        </a>
        <div id=\"collapseFormTokens\" class=\"collapse accordion-wrapper\" role=\"tabpanel\"
            aria-labelledby=\"headingFormTokens\">

            <table class=\"table table-hover\">
                <thead>
                    <tr>
                        <th>";
            // line 19
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.variable_name"), "html", null, true);
            yield "</th>
                        <th>";
            // line 20
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.variable_syntax"), "html", null, true);
            yield "</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>";
            // line 25
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.form.field_value"), "html", null, true);
            yield "</td>
                        <td><code>{formfield=alias}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 29
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.form.page"), "html", null, true);
            yield "</td>
                        <td><code>{pagelink=ID}</code></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </li>
</ul>
";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 38
        yield "
";
        // line 39
        yield from $this->load("@MauticCore/Components/content-section.html.twig", 39)->unwrap()->yield(CoreExtension::merge($context, ["heading" => "mautic.form.forms", "childContainer" => (isset($context["childContainer"]) || array_key_exists("childContainer", $context) ? $context["childContainer"] : (function () { throw new RuntimeError('Variable "childContainer" does not exist.', 39, $this->source); })())]));
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticForm/Tokens/tokens_help_bundle.html.twig";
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
    public function getDebugInfo(): array
    {
        return array (  103 => 39,  100 => 38,  87 => 29,  80 => 25,  72 => 20,  68 => 19,  57 => 11,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticForm/Tokens/tokens_help_bundle.html.twig", "/var/www/html/mautic/app/bundles/FormBundle/Resources/views/Tokens/tokens_help_bundle.html.twig");
    }
}
