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

/* @MauticCore/Components/code-snippet.html.twig */
class __TwigTemplate_8a221f497a9de3d8b8c7ade3c038cbb1 extends Template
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
        if (((isset($context["variant"]) || array_key_exists("variant", $context) ? $context["variant"] : (function () { throw new RuntimeError('Variable "variant" does not exist.', 2, $this->source); })()) == "inline")) {
            // line 3
            yield "<a class=\"code-snippet code-snippet--inline type-label-01\" ";
            if ((array_key_exists("disabled", $context) && (isset($context["disabled"]) || array_key_exists("disabled", $context) ? $context["disabled"] : (function () { throw new RuntimeError('Variable "disabled" does not exist.', 3, $this->source); })()))) {
                yield "disabled";
            }
            yield " data-toggle=\"tooltip\" title=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(((array_key_exists("copyButtonDescription", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["copyButtonDescription"]) || array_key_exists("copyButtonDescription", $context) ? $context["copyButtonDescription"] : (function () { throw new RuntimeError('Variable "copyButtonDescription" does not exist.', 3, $this->source); })()), "mautic.core.copy_code_snippet")) : ("mautic.core.copy_code_snippet"))), "html", null, true);
            yield "\" ";
            if (( !array_key_exists("disabled", $context) ||  !(isset($context["disabled"]) || array_key_exists("disabled", $context) ? $context["disabled"] : (function () { throw new RuntimeError('Variable "disabled" does not exist.', 3, $this->source); })()))) {
                yield " data-copy=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("copyText", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["copyText"]) || array_key_exists("copyText", $context) ? $context["copyText"] : (function () { throw new RuntimeError('Variable "copyText" does not exist.', 3, $this->source); })()), (isset($context["innerText"]) || array_key_exists("innerText", $context) ? $context["innerText"] : (function () { throw new RuntimeError('Variable "innerText" does not exist.', 3, $this->source); })()))) : ((isset($context["innerText"]) || array_key_exists("innerText", $context) ? $context["innerText"] : (function () { throw new RuntimeError('Variable "innerText" does not exist.', 3, $this->source); })()))), "html_attr");
                yield "\" tabindex=\"0\"";
            }
            yield ">
    <code class=\"code-snippet__code ";
            // line 4
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("className", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["className"]) || array_key_exists("className", $context) ? $context["className"] : (function () { throw new RuntimeError('Variable "className" does not exist.', 4, $this->source); })()), "")) : ("")), "html", null, true);
            yield "\" aria-label=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("ariaLabel", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["ariaLabel"]) || array_key_exists("ariaLabel", $context) ? $context["ariaLabel"] : (function () { throw new RuntimeError('Variable "ariaLabel" does not exist.', 4, $this->source); })()), $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(((array_key_exists("copyButtonDescription", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["copyButtonDescription"]) || array_key_exists("copyButtonDescription", $context) ? $context["copyButtonDescription"] : (function () { throw new RuntimeError('Variable "copyButtonDescription" does not exist.', 4, $this->source); })()), "mautic.core.copy_code_snippet")) : ("mautic.core.copy_code_snippet"))))) : ($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(((array_key_exists("copyButtonDescription", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["copyButtonDescription"]) || array_key_exists("copyButtonDescription", $context) ? $context["copyButtonDescription"] : (function () { throw new RuntimeError('Variable "copyButtonDescription" does not exist.', 4, $this->source); })()), "mautic.core.copy_code_snippet")) : ("mautic.core.copy_code_snippet"))))), "html", null, true);
            yield "\">
        ";
            // line 5
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["innerText"]) || array_key_exists("innerText", $context) ? $context["innerText"] : (function () { throw new RuntimeError('Variable "innerText" does not exist.', 5, $this->source); })()), "html_attr");
            yield "
    </code>
</a>

";
        } elseif ((        // line 10
(isset($context["variant"]) || array_key_exists("variant", $context) ? $context["variant"] : (function () { throw new RuntimeError('Variable "variant" does not exist.', 10, $this->source); })()) == "single")) {
            // line 11
            yield "<div class=\"code-snippet code-snippet--single\" ";
            if ((array_key_exists("disabled", $context) && (isset($context["disabled"]) || array_key_exists("disabled", $context) ? $context["disabled"] : (function () { throw new RuntimeError('Variable "disabled" does not exist.', 11, $this->source); })()))) {
                yield "disabled";
            }
            yield ">
    <code class=\"code-snippet__code ";
            // line 12
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("className", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["className"]) || array_key_exists("className", $context) ? $context["className"] : (function () { throw new RuntimeError('Variable "className" does not exist.', 12, $this->source); })()), "")) : ("")), "html", null, true);
            yield "\" aria-label=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("ariaLabel", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["ariaLabel"]) || array_key_exists("ariaLabel", $context) ? $context["ariaLabel"] : (function () { throw new RuntimeError('Variable "ariaLabel" does not exist.', 12, $this->source); })()), $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(((array_key_exists("copyButtonDescription", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["copyButtonDescription"]) || array_key_exists("copyButtonDescription", $context) ? $context["copyButtonDescription"] : (function () { throw new RuntimeError('Variable "copyButtonDescription" does not exist.', 12, $this->source); })()), "mautic.core.copy_code_snippet")) : ("mautic.core.copy_code_snippet"))))) : ($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(((array_key_exists("copyButtonDescription", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["copyButtonDescription"]) || array_key_exists("copyButtonDescription", $context) ? $context["copyButtonDescription"] : (function () { throw new RuntimeError('Variable "copyButtonDescription" does not exist.', 12, $this->source); })()), "mautic.core.copy_code_snippet")) : ("mautic.core.copy_code_snippet"))))), "html", null, true);
            yield "\">
        ";
            // line 13
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["innerText"]) || array_key_exists("innerText", $context) ? $context["innerText"] : (function () { throw new RuntimeError('Variable "innerText" does not exist.', 13, $this->source); })()), "html_attr");
            yield "
    </code>
    ";
            // line 15
            if (( !array_key_exists("hideCopyButton", $context) ||  !(isset($context["hideCopyButton"]) || array_key_exists("hideCopyButton", $context) ? $context["hideCopyButton"] : (function () { throw new RuntimeError('Variable "hideCopyButton" does not exist.', 15, $this->source); })()))) {
                // line 16
                yield "    ";
                yield from $this->load("@MauticCore/Helper/button.html.twig", 16)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [["variant" => "icon", "size" => "xs", "icon" => "ri-file-copy-line", "icon_only" => true, "label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(((                // line 22
array_key_exists("copyButtonDescription", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["copyButtonDescription"]) || array_key_exists("copyButtonDescription", $context) ? $context["copyButtonDescription"] : (function () { throw new RuntimeError('Variable "copyButtonDescription" does not exist.', 22, $this->source); })()), "mautic.core.copy_code_snippet")) : ("mautic.core.copy_code_snippet"))), "attributes" => ["data-copy" => $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((                // line 24
array_key_exists("copyText", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["copyText"]) || array_key_exists("copyText", $context) ? $context["copyText"] : (function () { throw new RuntimeError('Variable "copyText" does not exist.', 24, $this->source); })()), (isset($context["innerText"]) || array_key_exists("innerText", $context) ? $context["innerText"] : (function () { throw new RuntimeError('Variable "innerText" does not exist.', 24, $this->source); })()))) : ((isset($context["innerText"]) || array_key_exists("innerText", $context) ? $context["innerText"] : (function () { throw new RuntimeError('Variable "innerText" does not exist.', 24, $this->source); })()))), "html_attr"), "type" => "button"]]]]));
                // line 29
                yield "    ";
            }
            // line 30
            yield "</div>

";
        } elseif ((        // line 33
(isset($context["variant"]) || array_key_exists("variant", $context) ? $context["variant"] : (function () { throw new RuntimeError('Variable "variant" does not exist.', 33, $this->source); })()) == "multi")) {
            // line 34
            yield "<div class=\"code-snippet code-snippet--multi\" ";
            if ((array_key_exists("disabled", $context) && (isset($context["disabled"]) || array_key_exists("disabled", $context) ? $context["disabled"] : (function () { throw new RuntimeError('Variable "disabled" does not exist.', 34, $this->source); })()))) {
                yield "disabled";
            }
            yield ">
    <pre class=\"code-snippet__code ";
            // line 35
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("className", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["className"]) || array_key_exists("className", $context) ? $context["className"] : (function () { throw new RuntimeError('Variable "className" does not exist.', 35, $this->source); })()), "")) : ("")), "html", null, true);
            yield "\" aria-label=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("ariaLabel", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["ariaLabel"]) || array_key_exists("ariaLabel", $context) ? $context["ariaLabel"] : (function () { throw new RuntimeError('Variable "ariaLabel" does not exist.', 35, $this->source); })()), $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(((array_key_exists("copyButtonDescription", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["copyButtonDescription"]) || array_key_exists("copyButtonDescription", $context) ? $context["copyButtonDescription"] : (function () { throw new RuntimeError('Variable "copyButtonDescription" does not exist.', 35, $this->source); })()), "mautic.core.copy_code_snippet")) : ("mautic.core.copy_code_snippet"))))) : ($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(((array_key_exists("copyButtonDescription", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["copyButtonDescription"]) || array_key_exists("copyButtonDescription", $context) ? $context["copyButtonDescription"] : (function () { throw new RuntimeError('Variable "copyButtonDescription" does not exist.', 35, $this->source); })()), "mautic.core.copy_code_snippet")) : ("mautic.core.copy_code_snippet"))))), "html", null, true);
            yield "\">";
            yield (isset($context["innerText"]) || array_key_exists("innerText", $context) ? $context["innerText"] : (function () { throw new RuntimeError('Variable "innerText" does not exist.', 35, $this->source); })());
            yield "</pre>
    ";
            // line 36
            if (( !array_key_exists("hideCopyButton", $context) ||  !(isset($context["hideCopyButton"]) || array_key_exists("hideCopyButton", $context) ? $context["hideCopyButton"] : (function () { throw new RuntimeError('Variable "hideCopyButton" does not exist.', 36, $this->source); })()))) {
                // line 37
                yield "    ";
                yield from $this->load("@MauticCore/Helper/button.html.twig", 37)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [["variant" => "icon", "icon" => "ri-file-copy-line", "icon_only" => true, "label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(((                // line 42
array_key_exists("copyButtonDescription", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["copyButtonDescription"]) || array_key_exists("copyButtonDescription", $context) ? $context["copyButtonDescription"] : (function () { throw new RuntimeError('Variable "copyButtonDescription" does not exist.', 42, $this->source); })()), "mautic.core.copy_code_snippet")) : ("mautic.core.copy_code_snippet"))), "attributes" => ["data-copy" => $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((                // line 44
array_key_exists("copyText", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["copyText"]) || array_key_exists("copyText", $context) ? $context["copyText"] : (function () { throw new RuntimeError('Variable "copyText" does not exist.', 44, $this->source); })()), (isset($context["innerText"]) || array_key_exists("innerText", $context) ? $context["innerText"] : (function () { throw new RuntimeError('Variable "innerText" does not exist.', 44, $this->source); })()))) : ((isset($context["innerText"]) || array_key_exists("innerText", $context) ? $context["innerText"] : (function () { throw new RuntimeError('Variable "innerText" does not exist.', 44, $this->source); })()))), "html_attr"), "type" => "button"]]]]));
                // line 49
                yield "    ";
            }
            // line 50
            yield "</div>
";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Components/code-snippet.html.twig";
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
        return array (  133 => 50,  130 => 49,  128 => 44,  127 => 42,  125 => 37,  123 => 36,  115 => 35,  108 => 34,  106 => 33,  102 => 30,  99 => 29,  97 => 24,  96 => 22,  94 => 16,  92 => 15,  87 => 13,  81 => 12,  74 => 11,  72 => 10,  65 => 5,  59 => 4,  44 => 3,  42 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Components/code-snippet.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Components/code-snippet.html.twig");
    }
}
