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

/* @MauticCore/Helper/description--expanded.html.twig */
class __TwigTemplate_1326e052264320499993c226ba4471b7 extends Template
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
        // line 2
        if ((array_key_exists("description", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["description"]) || array_key_exists("description", $context) ? $context["description"] : (function () { throw new RuntimeError('Variable "description" does not exist.', 2, $this->source); })())))) {
            // line 3
            yield "    ";
            $context["isCollapsed"] = (Twig\Extension\CoreExtension::length($this->env->getCharset(), Twig\Extension\CoreExtension::striptags((isset($context["description"]) || array_key_exists("description", $context) ? $context["description"] : (function () { throw new RuntimeError('Variable "description" does not exist.', 3, $this->source); })()))) > 110);
            // line 4
            yield "    ";
            $context["isLongDescription"] = (Twig\Extension\CoreExtension::length($this->env->getCharset(), Twig\Extension\CoreExtension::striptags((isset($context["description"]) || array_key_exists("description", $context) ? $context["description"] : (function () { throw new RuntimeError('Variable "description" does not exist.', 4, $this->source); })()))) > 750);
            // line 5
            yield "
    <div class=\"row-no-gutters ml-md\">
        <div class=\"well description pa-0 ";
            // line 7
            yield (((($tmp = (isset($context["isLongDescription"]) || array_key_exists("isLongDescription", $context) ? $context["isLongDescription"] : (function () { throw new RuntimeError('Variable "isLongDescription" does not exist.', 7, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("description--full-width") : (""));
            yield "\">
            <a href=\"javascript:void(0)\" class=\"d-flex jc-space-between gap-sm pa-sm text-secondary pr-xs ";
            // line 8
            yield (((($tmp = (isset($context["isCollapsed"]) || array_key_exists("isCollapsed", $context) ? $context["isCollapsed"] : (function () { throw new RuntimeError('Variable "isCollapsed" does not exist.', 8, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("collapsed") : (""));
            yield "\" data-toggle=\"collapse\" data-target=\"#description\">
                <div class=\"small fw-b text-secondary\">";
            // line 9
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.description"), "html", null, true);
            yield "</div>
                <i class=\"arrow ri-arrow-up-wide-line ri-sm text-secondary\"></i>
            </a>
            <div id=\"description\" class=\"collapse ";
            // line 12
            yield (((($tmp =  !(isset($context["isCollapsed"]) || array_key_exists("isCollapsed", $context) ? $context["isCollapsed"] : (function () { throw new RuntimeError('Variable "isCollapsed" does not exist.', 12, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("in") : (""));
            yield "\">
                <div class=\"well layer-two description-content mb-sm ml-sm mr-sm mt-0 pa-sm\">
                    ";
            // line 14
            yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify((isset($context["description"]) || array_key_exists("description", $context) ? $context["description"] : (function () { throw new RuntimeError('Variable "description" does not exist.', 14, $this->source); })()));
            yield "
                    ";
            // line 15
            if ((array_key_exists("extra_content", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["extra_content"]) || array_key_exists("extra_content", $context) ? $context["extra_content"] : (function () { throw new RuntimeError('Variable "extra_content" does not exist.', 15, $this->source); })())))) {
                // line 16
                yield "                        <hr class=\"mt-xs mb-xs\">
                        ";
                // line 17
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["extra_content"]) || array_key_exists("extra_content", $context) ? $context["extra_content"] : (function () { throw new RuntimeError('Variable "extra_content" does not exist.', 17, $this->source); })()), "html", null, true);
                yield "
                    ";
            }
            // line 19
            yield "                </div>
            </div>
        </div>
    </div>
";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Helper/description--expanded.html.twig";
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
        return array (  87 => 19,  82 => 17,  79 => 16,  77 => 15,  73 => 14,  68 => 12,  62 => 9,  58 => 8,  54 => 7,  50 => 5,  47 => 4,  44 => 3,  42 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Helper/description--expanded.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Helper/description--expanded.html.twig");
    }
}
