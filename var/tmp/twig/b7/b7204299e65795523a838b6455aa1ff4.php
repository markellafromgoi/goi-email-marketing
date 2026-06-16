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

/* @MauticCore/Modal/tokens_help.html.twig */
class __TwigTemplate_ef5c9f7b30c78ffa5e1f72eab2c6137e extends Template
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
        $context["modalHeader"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 2
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.placeholder_tokens.header"), "html", null, true);
            yield "
";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 4
        yield "
";
        // line 5
        $context["modalBody"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 6
            yield "<div class=\"row\">
  <div class=\"col-md-9 col-xs-12\">
    ";
            // line 8
            yield from $this->load("@MauticCore/Components/content-block.html.twig", 8)->unwrap()->yield(CoreExtension::merge($context, ["heading" => "mautic.placeholder_tokens.introducing_tokens.title", "subheading" => "mautic.placeholder_tokens.introducing_tokens.description"]));
            // line 12
            yield "  </div>
</div>

";
            // line 15
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticLead/Tokens/tokens_help_bundle.html.twig", [], true, "true");
            yield "
";
            // line 16
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticEmail/Tokens/tokens_help_bundle.html.twig", [], true, "true");
            yield "
";
            // line 17
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticPage/Tokens/tokens_help_bundle.html.twig", [], true, "true");
            yield "
";
            // line 18
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticForm/Tokens/tokens_help_bundle.html.twig", [], true, "true");
            yield "

";
            // line 20
            $context["otherTokens"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 21
                yield "<ul id=\"otherTokensAccordion\" class=\"accordion\" role=\"tablist\" aria-multiselectable=\"true\">
  ";
                // line 22
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticDynamicContent/Tokens/tokens_help_bundle.html.twig", [], true, "true");
                yield "
  ";
                // line 23
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticSocial/Tokens/tokens_help_bundle.html.twig", [], true, "true");
                yield "
</ul>
";
                yield from [];
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 26
            yield "
";
            // line 27
            yield from $this->load("@MauticCore/Components/content-section.html.twig", 27)->unwrap()->yield(CoreExtension::merge($context, ["heading" => "mautic.placeholder_tokens.other_tokens", "childContainer" => (isset($context["otherTokens"]) || array_key_exists("otherTokens", $context) ? $context["otherTokens"] : (function () { throw new RuntimeError('Variable "otherTokens" does not exist.', 27, $this->source); })())]));
            // line 28
            yield "
<div class=\"alert alert-success mt-lg mb-0\">
  <span>";
            // line 30
            yield $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.fallback_text_info");
            yield "</span>
</div>
";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 33
        yield "
";
        // line 34
        yield from $this->load("@MauticCore/Components/modal.html.twig", 34)->unwrap()->yield(CoreExtension::merge($context, ["id" => "tokenPlaceholdersModal", "type" => "expressive", "modalAriaLabel" =>         // line 37
(isset($context["modalHeader"]) || array_key_exists("modalHeader", $context) ? $context["modalHeader"] : (function () { throw new RuntimeError('Variable "modalHeader" does not exist.', 37, $this->source); })()), "modalContent" =>         // line 38
(isset($context["modalBody"]) || array_key_exists("modalBody", $context) ? $context["modalBody"] : (function () { throw new RuntimeError('Variable "modalBody" does not exist.', 38, $this->source); })()), "hasScrollingContent" => true, "size" => "xl"]));
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Modal/tokens_help.html.twig";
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
        return array (  120 => 38,  119 => 37,  118 => 34,  115 => 33,  108 => 30,  104 => 28,  102 => 27,  99 => 26,  92 => 23,  88 => 22,  85 => 21,  83 => 20,  78 => 18,  74 => 17,  70 => 16,  66 => 15,  61 => 12,  59 => 8,  55 => 6,  53 => 5,  50 => 4,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Modal/tokens_help.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Modal/tokens_help.html.twig");
    }
}
