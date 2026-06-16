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

/* @MauticDynamicContent/DynamicContent/StandaloneSlotGenerator/dwc-generator--help.html.twig */
class __TwigTemplate_185ea904a3044a3b966c281ccaa88063 extends Template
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
        $context["troubleshootingContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 2
            yield "<div class=\x27dwc--generator-troubleshooting\x27>
    <i class=\x27ri-close-circle-line ri-xl mb-sm mt-lg d-inline-flex\x27></i>
    <h5 class=\x27fw-sb mb-xs\x27>";
            // line 4
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.troubleshooting.content_not_displaying"), "html", null, true);
            yield "</h5>
    <p>";
            // line 5
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.troubleshooting.content_not_displaying_text"), "html", null, true);
            yield "</p>

    <i class=\x27ri-javascript-line ri-xl mb-sm mt-lg d-inline-flex\x27></i>
    <h5 class=\x27fw-sb mb-xs\x27>";
            // line 8
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.troubleshooting.javascript"), "html", null, true);
            yield "</h5>
    <p>";
            // line 9
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.troubleshooting.javascript_text"), "html", null, true);
            yield "</p>

    <i class=\x27ri-input-field ri-xl mb-sm mt-lg d-inline-flex\x27></i>
    <h5 class=\x27fw-sb mb-xs\x27>";
            // line 12
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.troubleshooting.default_content"), "html", null, true);
            yield "</h5>
    <p>";
            // line 13
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.troubleshooting.default_content_text"), "html", null, true);
            yield "</p>

    <i class=\x27ri-server-line ri-xl mb-sm mt-lg d-inline-flex\x27></i>
    <h5 class=\x27fw-sb mb-xs\x27>";
            // line 16
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.troubleshooting.cache"), "html", null, true);
            yield "</h5>
    <p>";
            // line 17
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.dynamiccontent.generator.troubleshooting.cache_text"), "html", null, true);
            yield "</p>
</div>
";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 20
        yield "<div>
    ";
        // line 21
        yield from $this->load("@MauticCore/Components/toggletip.html.twig", 21)->unwrap()->yield(CoreExtension::merge($context, ["label" => "mautic.core.troubleshooting", "size" => "xs", "icon" => "ri-question-answer-line", "content" =>         // line 25
(isset($context["troubleshootingContent"]) || array_key_exists("troubleshootingContent", $context) ? $context["troubleshootingContent"] : (function () { throw new RuntimeError('Variable "troubleshootingContent" does not exist.', 25, $this->source); })()), "html" => true, "trigger" => "click"]));
        // line 29
        yield "</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticDynamicContent/DynamicContent/StandaloneSlotGenerator/dwc-generator--help.html.twig";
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
        return array (  95 => 29,  93 => 25,  92 => 21,  89 => 20,  82 => 17,  78 => 16,  72 => 13,  68 => 12,  62 => 9,  58 => 8,  52 => 5,  48 => 4,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticDynamicContent/DynamicContent/StandaloneSlotGenerator/dwc-generator--help.html.twig", "/var/www/html/mautic/app/bundles/DynamicContentBundle/Resources/views/DynamicContent/StandaloneSlotGenerator/dwc-generator--help.html.twig");
    }
}
