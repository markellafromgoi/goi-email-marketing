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

/* @MauticCore/Components/modal.html.twig */
class __TwigTemplate_9d1694a06acc1b21bf7368784889abe0 extends Template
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
        yield "<div class=\"modal fade\" id=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["id"]) || array_key_exists("id", $context) ? $context["id"] : (function () { throw new RuntimeError('Variable "id" does not exist.', 1, $this->source); })()), "html", null, true);
        yield "\" ";
        if ((array_key_exists("preventCloseOnClickOutside", $context) && (isset($context["preventCloseOnClickOutside"]) || array_key_exists("preventCloseOnClickOutside", $context) ? $context["preventCloseOnClickOutside"] : (function () { throw new RuntimeError('Variable "preventCloseOnClickOutside" does not exist.', 1, $this->source); })()))) {
            yield "data-backdrop=\"static\"";
        }
        yield " tabindex=\"-1\" role=\"dialog\" aria-label=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(((array_key_exists("modalAriaLabel", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["modalAriaLabel"]) || array_key_exists("modalAriaLabel", $context) ? $context["modalAriaLabel"] : (function () { throw new RuntimeError('Variable "modalAriaLabel" does not exist.', 1, $this->source); })()), ((array_key_exists("modalLabel", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["modalLabel"]) || array_key_exists("modalLabel", $context) ? $context["modalLabel"] : (function () { throw new RuntimeError('Variable "modalLabel" does not exist.', 1, $this->source); })()), ((array_key_exists("modalHeading", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["modalHeading"]) || array_key_exists("modalHeading", $context) ? $context["modalHeading"] : (function () { throw new RuntimeError('Variable "modalHeading" does not exist.', 1, $this->source); })()), "")) : ("")))) : (((array_key_exists("modalHeading", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["modalHeading"]) || array_key_exists("modalHeading", $context) ? $context["modalHeading"] : (function () { throw new RuntimeError('Variable "modalHeading" does not exist.', 1, $this->source); })()), "")) : ("")))))) : (((array_key_exists("modalLabel", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["modalLabel"]) || array_key_exists("modalLabel", $context) ? $context["modalLabel"] : (function () { throw new RuntimeError('Variable "modalLabel" does not exist.', 1, $this->source); })()), ((array_key_exists("modalHeading", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["modalHeading"]) || array_key_exists("modalHeading", $context) ? $context["modalHeading"] : (function () { throw new RuntimeError('Variable "modalHeading" does not exist.', 1, $this->source); })()), "")) : ("")))) : (((array_key_exists("modalHeading", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["modalHeading"]) || array_key_exists("modalHeading", $context) ? $context["modalHeading"] : (function () { throw new RuntimeError('Variable "modalHeading" does not exist.', 1, $this->source); })()), "")) : (""))))))), "html", null, true);
        yield "\" aria-modal=\"true\">
    <div class=\"modal-dialog modal-";
        // line 2
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("size", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["size"]) || array_key_exists("size", $context) ? $context["size"] : (function () { throw new RuntimeError('Variable "size" does not exist.', 2, $this->source); })()), "md")) : ("md")), "html", null, true);
        yield "\">
        <div class=\"modal-content\">
            <div class=\"modal-header ";
        // line 4
        if ((array_key_exists("type", $context) && ((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 4, $this->source); })()) == "expressive"))) {
            yield "pr-32 pl-32 pt-32 pb-0";
        }
        yield "\">
                <button type=\"button\" aria-label=\"";
        // line 5
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("closeButtonLabel", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["closeButtonLabel"]) || array_key_exists("closeButtonLabel", $context) ? $context["closeButtonLabel"] : (function () { throw new RuntimeError('Variable "closeButtonLabel" does not exist.', 5, $this->source); })()), $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.close"))) : ($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.close"))), "html", null, true);
        yield "\" class=\"modal-close-button close\" data-dismiss=\"modal\" data-toggle=\"tooltip\" data-placement=\"left\" title=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("closeButtonLabel", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["closeButtonLabel"]) || array_key_exists("closeButtonLabel", $context) ? $context["closeButtonLabel"] : (function () { throw new RuntimeError('Variable "closeButtonLabel" does not exist.', 5, $this->source); })()), $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.close"))) : ($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.close"))), "html", null, true);
        yield "\"><span>&times;</span></button>
                
                ";
        // line 7
        if (array_key_exists("modalLabel", $context)) {
            // line 8
            yield "                    <div class=\"modal-header__label type-label-01\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["modalLabel"]) || array_key_exists("modalLabel", $context) ? $context["modalLabel"] : (function () { throw new RuntimeError('Variable "modalLabel" does not exist.', 8, $this->source); })())), "html", null, true);
            yield "</div>
                ";
        }
        // line 10
        yield "
                ";
        // line 11
        if (array_key_exists("modalHeading", $context)) {
            // line 12
            yield "                    <h2 class=\"modal-header__heading type-heading-03\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["modalHeading"]) || array_key_exists("modalHeading", $context) ? $context["modalHeading"] : (function () { throw new RuntimeError('Variable "modalHeading" does not exist.', 12, $this->source); })())), "html", null, true);
            yield "</h2>
                ";
        }
        // line 14
        yield "            </div>
            <div class=\"modal-body";
        // line 15
        if (((array_key_exists("isFullWidth", $context) && (isset($context["isFullWidth"]) || array_key_exists("isFullWidth", $context) ? $context["isFullWidth"] : (function () { throw new RuntimeError('Variable "isFullWidth" does not exist.', 15, $this->source); })())) && ( !array_key_exists("type", $context) || ((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 15, $this->source); })()) != "expressive")))) {
            yield " pa-0";
        }
        if ((array_key_exists("type", $context) && ((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 15, $this->source); })()) == "expressive"))) {
            yield " pr-32 pl-32";
        }
        if ((array_key_exists("hasScrollingContent", $context) && (isset($context["hasScrollingContent"]) || array_key_exists("hasScrollingContent", $context) ? $context["hasScrollingContent"] : (function () { throw new RuntimeError('Variable "hasScrollingContent" does not exist.', 15, $this->source); })()))) {
            yield " modal-scroll-content";
        }
        yield "\"";
        if (array_key_exists("modalLabel", $context)) {
            yield " aria-label=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["modalLabel"]) || array_key_exists("modalLabel", $context) ? $context["modalLabel"] : (function () { throw new RuntimeError('Variable "modalLabel" does not exist.', 15, $this->source); })())), "html", null, true);
            yield "\"";
        } else {
            yield " aria-label=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(((array_key_exists("modalAriaLabel", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["modalAriaLabel"]) || array_key_exists("modalAriaLabel", $context) ? $context["modalAriaLabel"] : (function () { throw new RuntimeError('Variable "modalAriaLabel" does not exist.', 15, $this->source); })()), ((array_key_exists("modalHeading", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["modalHeading"]) || array_key_exists("modalHeading", $context) ? $context["modalHeading"] : (function () { throw new RuntimeError('Variable "modalHeading" does not exist.', 15, $this->source); })()), "")) : ("")))) : (((array_key_exists("modalHeading", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["modalHeading"]) || array_key_exists("modalHeading", $context) ? $context["modalHeading"] : (function () { throw new RuntimeError('Variable "modalHeading" does not exist.', 15, $this->source); })()), "")) : (""))))), "html", null, true);
            yield "\"";
        }
        yield ">
                <div class=\"modal-body-content\">
                    ";
        // line 17
        yield (isset($context["modalContent"]) || array_key_exists("modalContent", $context) ? $context["modalContent"] : (function () { throw new RuntimeError('Variable "modalContent" does not exist.', 17, $this->source); })());
        yield "
                </div>
            </div>
            ";
        // line 20
        if ((array_key_exists("buttons", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["buttons"]) || array_key_exists("buttons", $context) ? $context["buttons"] : (function () { throw new RuntimeError('Variable "buttons" does not exist.', 20, $this->source); })())))) {
            // line 21
            yield "                <div class=\"modal-footer\">
                    <div class=\"modal-form-buttons\">
                        ";
            // line 23
            yield from $this->load("@MauticCore/Helper/button.html.twig", 23)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => (isset($context["buttons"]) || array_key_exists("buttons", $context) ? $context["buttons"] : (function () { throw new RuntimeError('Variable "buttons" does not exist.', 23, $this->source); })())]));
            // line 24
            yield "                    </div>
                </div>
            ";
        }
        // line 27
        yield "        </div>
    </div>
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Components/modal.html.twig";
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
        return array (  135 => 27,  130 => 24,  128 => 23,  124 => 21,  122 => 20,  116 => 17,  93 => 15,  90 => 14,  84 => 12,  82 => 11,  79 => 10,  73 => 8,  71 => 7,  64 => 5,  58 => 4,  53 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Components/modal.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Components/modal.html.twig");
    }
}
