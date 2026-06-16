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

/* @MauticCore/Components/card-group.html.twig */
class __TwigTemplate_cecaa7963274efc40c6752c3f6e5c797 extends Template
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
        if (((isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 1, $this->source); })()) == "card-in-card")) {
            // line 2
            yield "    ";
            $context["firstCard"] = Twig\Extension\CoreExtension::first($this->env->getCharset(), (isset($context["cards"]) || array_key_exists("cards", $context) ? $context["cards"] : (function () { throw new RuntimeError('Variable "cards" does not exist.', 2, $this->source); })()));
            // line 3
            yield "    ";
            yield from $this->load("@MauticCore/Components/card-in-card.html.twig", 3)->unwrap()->yield(CoreExtension::merge($context, (isset($context["firstCard"]) || array_key_exists("firstCard", $context) ? $context["firstCard"] : (function () { throw new RuntimeError('Variable "firstCard" does not exist.', 3, $this->source); })())));
            // line 4
            yield "    <div class=\"card-group\" grid-mode=\"condensed\" style=\"--card-group--cards-in-row: ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("cardsPerRow", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["cardsPerRow"]) || array_key_exists("cardsPerRow", $context) ? $context["cardsPerRow"] : (function () { throw new RuntimeError('Variable "cardsPerRow" does not exist.', 4, $this->source); })()), 3)) : (3)), "html", null, true);
            yield ";\">
        ";
            // line 5
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::slice($this->env->getCharset(), (isset($context["cards"]) || array_key_exists("cards", $context) ? $context["cards"] : (function () { throw new RuntimeError('Variable "cards" does not exist.', 5, $this->source); })()), 1));
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["_key"] => $context["card"]) {
                // line 6
                yield "            <div class=\"card-group__item\">
                ";
                // line 7
                yield from $this->load("@MauticCore/Components/card.html.twig", 7)->unwrap()->yield(CoreExtension::merge($context, Twig\Extension\CoreExtension::merge($context["card"], ["type" => "default"])));
                // line 8
                yield "            </div>
        ";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['card'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 10
            yield "    </div>
";
        } else {
            // line 12
            yield "    <div class=\"card-group\" grid-mode=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("gridMode", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["gridMode"]) || array_key_exists("gridMode", $context) ? $context["gridMode"] : (function () { throw new RuntimeError('Variable "gridMode" does not exist.', 12, $this->source); })()), "default")) : ("default")), "html", null, true);
            yield "\" style=\"--card-group--cards-in-row: ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("cardsPerRow", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["cardsPerRow"]) || array_key_exists("cardsPerRow", $context) ? $context["cardsPerRow"] : (function () { throw new RuntimeError('Variable "cardsPerRow" does not exist.', 12, $this->source); })()), 3)) : (3)), "html", null, true);
            yield ";\">
        ";
            // line 13
            if ((array_key_exists("cardSectionOffset", $context) && (isset($context["cardSectionOffset"]) || array_key_exists("cardSectionOffset", $context) ? $context["cardSectionOffset"] : (function () { throw new RuntimeError('Variable "cardSectionOffset" does not exist.', 13, $this->source); })()))) {
                // line 14
                yield "            <div class=\"card-group__item\"></div>
        ";
            }
            // line 16
            yield "        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["cards"]) || array_key_exists("cards", $context) ? $context["cards"] : (function () { throw new RuntimeError('Variable "cards" does not exist.', 16, $this->source); })()));
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["_key"] => $context["card"]) {
                // line 17
                yield "            <div class=\"card-group__item\">
                ";
                // line 18
                yield from $this->load("@MauticCore/Components/card.html.twig", 18)->unwrap()->yield(CoreExtension::merge($context, Twig\Extension\CoreExtension::merge($context["card"], ["type" => (isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 18, $this->source); })())])));
                // line 19
                yield "            </div>
        ";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['card'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 21
            yield "    </div>
";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Components/card-group.html.twig";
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
        return array (  147 => 21,  132 => 19,  130 => 18,  127 => 17,  109 => 16,  105 => 14,  103 => 13,  96 => 12,  92 => 10,  77 => 8,  75 => 7,  72 => 6,  55 => 5,  50 => 4,  47 => 3,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Components/card-group.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Components/card-group.html.twig");
    }
}
