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

/* @MauticCore/Components/card-in-card.html.twig */
class __TwigTemplate_a18dcc6f24a14193b19c3ec2a7acbae8 extends Template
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
        yield "<a class=\"card-in-card\" href=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["href"]) || array_key_exists("href", $context) ? $context["href"] : (function () { throw new RuntimeError('Variable "href" does not exist.', 1, $this->source); })()), "html", null, true);
        yield "\">
    <div class=\"row\">
        <div class=\"col-xs-12\">
            <div class=\"card__image-wrapper\">
                <img class=\"image__img as-16-9\" src=\"";
        // line 5
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(CoreExtension::getAttribute($this->env, $this->source, (isset($context["image"]) || array_key_exists("image", $context) ? $context["image"] : (function () { throw new RuntimeError('Variable "image" does not exist.', 5, $this->source); })()), "src", [], "any", false, false, false, 5)), "html", null, true);
        yield "\" alt=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["image"]) || array_key_exists("image", $context) ? $context["image"] : (function () { throw new RuntimeError('Variable "image" does not exist.', 5, $this->source); })()), "alt", [], "any", false, false, false, 5), "html", null, true);
        yield "\">
            </div>
        </div>
        <div class=\"row-no-gutters\">
            <div class=\"col-lg-4 col-md-8 col-xs-12 card__wrapper\">
                <div class=\"tile\">
                    <div class=\"tile-content\">
                        ";
        // line 12
        if (array_key_exists("eyebrow", $context)) {
            // line 13
            yield "                        <div class=\"card__eyebrow-wrapper type-label-02 text-secondary mb-8\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["eyebrow"]) || array_key_exists("eyebrow", $context) ? $context["eyebrow"] : (function () { throw new RuntimeError('Variable "eyebrow" does not exist.', 13, $this->source); })()), "html", null, true);
            yield "</div>
                        ";
        }
        // line 15
        yield "                        <h3 class=\"card__heading-wrapper type-heading-03 mb-64\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["heading"]) || array_key_exists("heading", $context) ? $context["heading"] : (function () { throw new RuntimeError('Variable "heading" does not exist.', 15, $this->source); })()), "html", null, true);
        yield "</h3>
                    </div>
                    <div class=\"fs-20 ml-a\">
                        <i class=\"ri-arrow-right-line\" aria-hidden=\"true\"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</a>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Components/card-in-card.html.twig";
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
        return array (  70 => 15,  64 => 13,  62 => 12,  50 => 5,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Components/card-in-card.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Components/card-in-card.html.twig");
    }
}
