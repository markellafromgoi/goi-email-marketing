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

/* @MauticCore/Components/content-item-row.html.twig */
class __TwigTemplate_0156b7ddf2f56c0d6394f2796e93e79a extends Template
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
        $context["common_header_content"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 2
            yield "    ";
            if (array_key_exists("eyebrow", $context)) {
                // line 3
                yield "        <div class=\"content-item__eyebrow type-label-01 text-secondary mb-xs\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["eyebrow"]) || array_key_exists("eyebrow", $context) ? $context["eyebrow"] : (function () { throw new RuntimeError('Variable "eyebrow" does not exist.', 3, $this->source); })())), "html", null, true);
                yield "</div>
    ";
            }
            // line 5
            yield "    <div class=\"content-item__heading type-heading-03 mb-32\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["heading"]) || array_key_exists("heading", $context) ? $context["heading"] : (function () { throw new RuntimeError('Variable "heading" does not exist.', 5, $this->source); })())), "html", null, true);
            yield "</div>
";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 7
        yield "
";
        // line 8
        $context["common_footer_content"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 9
            yield "    <div class=\"content-item__copy type-body-02 mb-lg\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["copy"]) || array_key_exists("copy", $context) ? $context["copy"] : (function () { throw new RuntimeError('Variable "copy" does not exist.', 9, $this->source); })())), "html", null, true);
            yield "</div>
    ";
            // line 10
            if ((array_key_exists("cta", $context) && (isset($context["cta"]) || array_key_exists("cta", $context) ? $context["cta"] : (function () { throw new RuntimeError('Variable "cta" does not exist.', 10, $this->source); })()))) {
                // line 11
                yield "        ";
                $context["cta"] = Twig\Extension\CoreExtension::merge((isset($context["cta"]) || array_key_exists("cta", $context) ? $context["cta"] : (function () { throw new RuntimeError('Variable "cta" does not exist.', 11, $this->source); })()), ["variant" => "link", "icon" => "ri-arrow-right-line", "href" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["cta"]) || array_key_exists("cta", $context) ? $context["cta"] : (function () { throw new RuntimeError('Variable "cta" does not exist.', 11, $this->source); })()), "link", [], "any", false, false, false, 11)]);
                // line 12
                yield "        ";
                yield from $this->load("@MauticCore/Helper/button.html.twig", 12)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [(isset($context["cta"]) || array_key_exists("cta", $context) ? $context["cta"] : (function () { throw new RuntimeError('Variable "cta" does not exist.', 12, $this->source); })())]]));
                // line 13
                yield "    ";
            }
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 15
        yield "
";
        // line 16
        $context["common_image_content"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 17
            yield "    ";
            if (array_key_exists("image", $context)) {
                // line 18
                yield "        <img src=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(CoreExtension::getAttribute($this->env, $this->source, (isset($context["image"]) || array_key_exists("image", $context) ? $context["image"] : (function () { throw new RuntimeError('Variable "image" does not exist.', 18, $this->source); })()), "src", [], "any", false, false, false, 18)), "html", null, true);
                yield "\" alt=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["image"]) || array_key_exists("image", $context) ? $context["image"] : (function () { throw new RuntimeError('Variable "image" does not exist.', 18, $this->source); })()), "alt", [], "any", false, false, false, 18)), "html", null, true);
                yield "\" title=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["image"]) || array_key_exists("image", $context) ? $context["image"] : (function () { throw new RuntimeError('Variable "image" does not exist.', 18, $this->source); })()), "alt", [], "any", false, false, false, 18)), "html", null, true);
                yield "\" class=\"mb-sm mt-32\">
    ";
            }
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 21
        yield "
<div class=\"row\">
    <hr class=\"mt-32\">

    ";
        // line 26
        yield "    ";
        if (((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 26, $this->source); })()) == "media")) {
            // line 27
            yield "        <div class=\"col-sm-4 col-xs-12 mb-xs\">
            ";
            // line 28
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_header_content"]) || array_key_exists("common_header_content", $context) ? $context["common_header_content"] : (function () { throw new RuntimeError('Variable "common_header_content" does not exist.', 28, $this->source); })()), "html", null, true);
            yield "
            ";
            // line 29
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_footer_content"]) || array_key_exists("common_footer_content", $context) ? $context["common_footer_content"] : (function () { throw new RuntimeError('Variable "common_footer_content" does not exist.', 29, $this->source); })()), "html", null, true);
            yield "
        </div>
        <div class=\"col-sm-8 col-xs-12 mb-64\">
            ";
            // line 32
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_image_content"]) || array_key_exists("common_image_content", $context) ? $context["common_image_content"] : (function () { throw new RuntimeError('Variable "common_image_content" does not exist.', 32, $this->source); })()), "html", null, true);
            yield "
        </div>

    ";
            // line 36
            yield "    ";
        } elseif (((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 36, $this->source); })()) == "featured")) {
            // line 37
            yield "        <div class=\"col-sm-4 col-xs-12 mb-xs\">
            ";
            // line 38
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_header_content"]) || array_key_exists("common_header_content", $context) ? $context["common_header_content"] : (function () { throw new RuntimeError('Variable "common_header_content" does not exist.', 38, $this->source); })()), "html", null, true);
            yield "
        </div>
        <div class=\"col-sm-8 col-xs-12\">
            ";
            // line 41
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_footer_content"]) || array_key_exists("common_footer_content", $context) ? $context["common_footer_content"] : (function () { throw new RuntimeError('Variable "common_footer_content" does not exist.', 41, $this->source); })()), "html", null, true);
            yield "
        </div>
        <div class=\"col-xs-12 mb-64\">
            ";
            // line 44
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_image_content"]) || array_key_exists("common_image_content", $context) ? $context["common_image_content"] : (function () { throw new RuntimeError('Variable "common_image_content" does not exist.', 44, $this->source); })()), "html", null, true);
            yield "
        </div>

    ";
            // line 48
            yield "    ";
        } else {
            // line 49
            yield "        <div class=\"col-sm-4 col-xs-12 mb-xs\">
            ";
            // line 50
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_header_content"]) || array_key_exists("common_header_content", $context) ? $context["common_header_content"] : (function () { throw new RuntimeError('Variable "common_header_content" does not exist.', 50, $this->source); })()), "html", null, true);
            yield "
        </div>
        <div class=\"col-sm-8 col-xs-12 mb-64\">
            ";
            // line 53
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_footer_content"]) || array_key_exists("common_footer_content", $context) ? $context["common_footer_content"] : (function () { throw new RuntimeError('Variable "common_footer_content" does not exist.', 53, $this->source); })()), "html", null, true);
            yield "
            ";
            // line 54
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_image_content"]) || array_key_exists("common_image_content", $context) ? $context["common_image_content"] : (function () { throw new RuntimeError('Variable "common_image_content" does not exist.', 54, $this->source); })()), "html", null, true);
            yield "
        </div>
    ";
        }
        // line 57
        yield "</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Components/content-item-row.html.twig";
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
        return array (  177 => 57,  171 => 54,  167 => 53,  161 => 50,  158 => 49,  155 => 48,  149 => 44,  143 => 41,  137 => 38,  134 => 37,  131 => 36,  125 => 32,  119 => 29,  115 => 28,  112 => 27,  109 => 26,  103 => 21,  91 => 18,  88 => 17,  86 => 16,  83 => 15,  78 => 13,  75 => 12,  72 => 11,  70 => 10,  65 => 9,  63 => 8,  60 => 7,  53 => 5,  47 => 3,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Components/content-item-row.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Components/content-item-row.html.twig");
    }
}
