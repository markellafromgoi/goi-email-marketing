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

/* @MauticCore/Components/content-item.html.twig */
class __TwigTemplate_2c1e4382367f02167fa877f66364971f extends Template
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
            yield "    <div class=\"content-item__header fw-b type-heading-02 mb-xs\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["heading"]) || array_key_exists("heading", $context) ? $context["heading"] : (function () { throw new RuntimeError('Variable "heading" does not exist.', 2, $this->source); })())), "html", null, true);
            yield "</div>
    <div class=\"content-item__copy type-body-compact-02 ";
            // line 3
            if ((array_key_exists("cta", $context) && (isset($context["cta"]) || array_key_exists("cta", $context) ? $context["cta"] : (function () { throw new RuntimeError('Variable "cta" does not exist.', 3, $this->source); })()))) {
                yield " mb-md";
            }
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["copy"]) || array_key_exists("copy", $context) ? $context["copy"] : (function () { throw new RuntimeError('Variable "copy" does not exist.', 3, $this->source); })())), "html", null, true);
            yield "</div>
    ";
            // line 4
            if ((array_key_exists("cta", $context) && (isset($context["cta"]) || array_key_exists("cta", $context) ? $context["cta"] : (function () { throw new RuntimeError('Variable "cta" does not exist.', 4, $this->source); })()))) {
                // line 5
                yield "        ";
                $context["cta"] = Twig\Extension\CoreExtension::merge((isset($context["cta"]) || array_key_exists("cta", $context) ? $context["cta"] : (function () { throw new RuntimeError('Variable "cta" does not exist.', 5, $this->source); })()), ["variant" => "link", "icon" => "ri-arrow-right-line", "href" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["cta"]) || array_key_exists("cta", $context) ? $context["cta"] : (function () { throw new RuntimeError('Variable "cta" does not exist.', 5, $this->source); })()), "link", [], "any", false, false, false, 5)]);
                // line 6
                yield "        ";
                yield from $this->load("@MauticCore/Helper/button.html.twig", 6)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [(isset($context["cta"]) || array_key_exists("cta", $context) ? $context["cta"] : (function () { throw new RuntimeError('Variable "cta" does not exist.', 6, $this->source); })())]]));
                // line 7
                yield "    ";
            }
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 9
        yield "
";
        // line 11
        if (((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 11, $this->source); })()) == "image")) {
            // line 12
            yield "    <div class=\"d-flex fd-column row-gap-xs mb-32\">
        <img src=\"";
            // line 13
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(CoreExtension::getAttribute($this->env, $this->source, (isset($context["image"]) || array_key_exists("image", $context) ? $context["image"] : (function () { throw new RuntimeError('Variable "image" does not exist.', 13, $this->source); })()), "src", [], "any", false, false, false, 13)), "html", null, true);
            yield "\" alt=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["image"]) || array_key_exists("image", $context) ? $context["image"] : (function () { throw new RuntimeError('Variable "image" does not exist.', 13, $this->source); })()), "alt", [], "any", false, false, false, 13)), "html", null, true);
            yield "\" title=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["image"]) || array_key_exists("image", $context) ? $context["image"] : (function () { throw new RuntimeError('Variable "image" does not exist.', 13, $this->source); })()), "alt", [], "any", false, false, false, 13)), "html", null, true);
            yield "\" class=\"mb-sm mt-xs fs-0\">
        <div>";
            // line 14
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_header_content"]) || array_key_exists("common_header_content", $context) ? $context["common_header_content"] : (function () { throw new RuntimeError('Variable "common_header_content" does not exist.', 14, $this->source); })()), "html", null, true);
            yield "</div>
    </div>

";
        } elseif ((        // line 18
(isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 18, $this->source); })()) == "logo")) {
            // line 19
            yield "    <div class=\"mb-32\">
        <img src=\"";
            // line 20
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(CoreExtension::getAttribute($this->env, $this->source, (isset($context["logo"]) || array_key_exists("logo", $context) ? $context["logo"] : (function () { throw new RuntimeError('Variable "logo" does not exist.', 20, $this->source); })()), "src", [], "any", false, false, false, 20)), "html", null, true);
            yield "\" alt=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["logo"]) || array_key_exists("logo", $context) ? $context["logo"] : (function () { throw new RuntimeError('Variable "logo" does not exist.', 20, $this->source); })()), "alt", [], "any", false, false, false, 20)), "html", null, true);
            yield "\" title=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, (isset($context["logo"]) || array_key_exists("logo", $context) ? $context["logo"] : (function () { throw new RuntimeError('Variable "logo" does not exist.', 20, $this->source); })()), "alt", [], "any", false, false, false, 20)), "html", null, true);
            yield "\" class=\"mb-32\" style=\"height: 30px; width: fit-content;\">
        ";
            // line 21
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_header_content"]) || array_key_exists("common_header_content", $context) ? $context["common_header_content"] : (function () { throw new RuntimeError('Variable "common_header_content" does not exist.', 21, $this->source); })()), "html", null, true);
            yield "
    </div>

";
        } elseif ((        // line 25
(isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 25, $this->source); })()) == "pictogram")) {
            // line 26
            yield "    <div class=\"d-flex ";
            if ((array_key_exists("orientation", $context) && ((isset($context["orientation"]) || array_key_exists("orientation", $context) ? $context["orientation"] : (function () { throw new RuntimeError('Variable "orientation" does not exist.', 26, $this->source); })()) == "horizontal"))) {
                yield "fd-row-sm column-gap-lg ";
            }
            yield "fd-column row-gap-xs mb-32\">
        ";
            // line 27
            yield from $this->load("@MauticCore/Components/pictogram.html.twig", 27)->unwrap()->yield(CoreExtension::merge($context, ["pictogram" => (isset($context["pictogram"]) || array_key_exists("pictogram", $context) ? $context["pictogram"] : (function () { throw new RuntimeError('Variable "pictogram" does not exist.', 27, $this->source); })()), "size" => 48]));
            // line 28
            yield "        <div>";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_header_content"]) || array_key_exists("common_header_content", $context) ? $context["common_header_content"] : (function () { throw new RuntimeError('Variable "common_header_content" does not exist.', 28, $this->source); })()), "html", null, true);
            yield "</div>
    </div>

";
        } elseif ((        // line 32
(isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 32, $this->source); })()) == "statistic")) {
            // line 33
            yield "    <div class=\"mb-32\">
        <div class=\"content-item__statistic type-fluid-display-03 mb-xs\">";
            // line 34
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["statistic"]) || array_key_exists("statistic", $context) ? $context["statistic"] : (function () { throw new RuntimeError('Variable "statistic" does not exist.', 34, $this->source); })()), "html", null, true);
            yield "</div>
        ";
            // line 35
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_header_content"]) || array_key_exists("common_header_content", $context) ? $context["common_header_content"] : (function () { throw new RuntimeError('Variable "common_header_content" does not exist.', 35, $this->source); })()), "html", null, true);
            yield "
    </div>

";
        } elseif ((        // line 39
(isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 39, $this->source); })()) == "text")) {
            // line 40
            yield "    <div class=\"mb-32\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["common_header_content"]) || array_key_exists("common_header_content", $context) ? $context["common_header_content"] : (function () { throw new RuntimeError('Variable "common_header_content" does not exist.', 40, $this->source); })()), "html", null, true);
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
        return "@MauticCore/Components/content-item.html.twig";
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
        return array (  146 => 40,  144 => 39,  138 => 35,  134 => 34,  131 => 33,  129 => 32,  122 => 28,  120 => 27,  113 => 26,  111 => 25,  105 => 21,  97 => 20,  94 => 19,  92 => 18,  86 => 14,  78 => 13,  75 => 12,  73 => 11,  70 => 9,  65 => 7,  62 => 6,  59 => 5,  57 => 4,  49 => 3,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Components/content-item.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Components/content-item.html.twig");
    }
}
