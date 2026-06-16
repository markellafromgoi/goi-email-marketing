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

/* @MauticCore/Modules/stat--icon.html.twig */
class __TwigTemplate_50855c177c11529a83acc7ac3db4d613 extends Template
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
        yield "<div class=\"lead-stats row-no-gutters gap-sm fw-nowrap-lg mb-sm\">
    ";
        // line 2
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 2, $this->source); })()));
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
        foreach ($context['_seq'] as $context["_key"] => $context["stat"]) {
            // line 3
            yield "    <div class=\"col-xs-12 col-lg-3\">
        ";
            // line 4
            $context["tileContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 5
                yield "            <div class=\"d-flex fd-column jc-space-between ";
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 5, $this->source); })())) == 4)) {
                    yield "ar-2-1";
                }
                yield " fg-1\">
                <span class=\"text-secondary mb-lg ellipsis\">
                    ";
                // line 7
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "title", [], "any", false, false, false, 7)), "html", null, true);
                yield "
                    ";
                // line 8
                if (CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "tooltip", [], "any", true, true, false, 8)) {
                    // line 9
                    yield "                        <i class=\"ri-information-line ml-3\" data-toggle=\"tooltip\" title=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "tooltip", [], "any", false, false, false, 9)), "html", null, true);
                    yield "\"></i>
                    ";
                }
                // line 11
                yield "                </span>
                ";
                // line 12
                if (CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "desc", [], "any", true, true, false, 12)) {
                    // line 13
                    yield "                    <span class=\"text-secondary small mb-sm ellipsis\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "desc", [], "any", false, false, false, 13)), "html", null, true);
                    yield "</span>
                ";
                }
                // line 15
                yield "                <span class=\"d-flex lh-1 ai-center jc-space-between fs-40\">
                    <div class=\"fw-b ";
                // line 16
                if (((CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "link", [], "any", true, true, false, 16) && (CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "value", [], "any", false, false, false, 16) != 0)) && (CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "value", [], "any", false, false, false, 16) != "0%"))) {
                    yield "text-interactive";
                }
                yield "\" ";
                if (CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "value_attr", [], "any", true, true, false, 16)) {
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "value_attr", [], "any", false, false, false, 16);
                }
                yield ">";
                if (((CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "value", [], "any", false, false, false, 16) == 0) || (CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "value", [], "any", false, false, false, 16) == "0%"))) {
                    yield "--";
                } else {
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "value", [], "any", false, false, false, 16);
                }
                yield "</div>
                    ";
                // line 17
                if (((CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "icon", [], "any", true, true, false, 17) && CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "icon", [], "any", false, false, false, 17)) && ( !CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "link", [], "any", true, true, false, 17) || (CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "value", [], "any", false, false, false, 17) == 0)))) {
                    // line 18
                    yield "                        <i class=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "icon", [], "any", false, false, false, 18), "html", null, true);
                    yield " fs-22\" aria-hidden=\"true\"></i>
                    ";
                }
                // line 20
                yield "                </span>
            </div>  
        ";
                yield from [];
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 23
            yield "
        ";
            // line 24
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "link", [], "any", true, true, false, 24) && (CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "value", [], "any", false, false, false, 24) != 0))) {
                // line 25
                yield "            ";
                yield from $this->load("@MauticCore/Components/tile.html.twig", 25)->unwrap()->yield(CoreExtension::merge($context, ["type" => "clickable", "content" =>                 // line 27
(isset($context["tileContent"]) || array_key_exists("tileContent", $context) ? $context["tileContent"] : (function () { throw new RuntimeError('Variable "tileContent" does not exist.', 27, $this->source); })()), "href" => CoreExtension::getAttribute($this->env, $this->source,                 // line 28
$context["stat"], "link", [], "any", false, false, false, 28), "icon" => ((CoreExtension::getAttribute($this->env, $this->source,                 // line 29
$context["stat"], "icon", [], "any", true, true, false, 29)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["stat"], "icon", [], "any", false, false, false, 29), "ri-arrow-right-line")) : ("ri-arrow-right-line")), "attributes" => ["data-toggle" => "ajax"]]));
                // line 32
                yield "        ";
            } else {
                // line 33
                yield "            ";
                yield from $this->load("@MauticCore/Components/tile.html.twig", 33)->unwrap()->yield(CoreExtension::merge($context, ["content" =>                 // line 34
(isset($context["tileContent"]) || array_key_exists("tileContent", $context) ? $context["tileContent"] : (function () { throw new RuntimeError('Variable "tileContent" does not exist.', 34, $this->source); })())]));
                // line 36
                yield "        ";
            }
            // line 37
            yield "    </div>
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
        unset($context['_seq'], $context['_key'], $context['stat'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 39
        yield "</div>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Modules/stat--icon.html.twig";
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
        return array (  167 => 39,  152 => 37,  149 => 36,  147 => 34,  145 => 33,  142 => 32,  140 => 29,  139 => 28,  138 => 27,  136 => 25,  134 => 24,  131 => 23,  125 => 20,  119 => 18,  117 => 17,  101 => 16,  98 => 15,  92 => 13,  90 => 12,  87 => 11,  81 => 9,  79 => 8,  75 => 7,  67 => 5,  65 => 4,  62 => 3,  45 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Modules/stat--icon.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Modules/stat--icon.html.twig");
    }
}
