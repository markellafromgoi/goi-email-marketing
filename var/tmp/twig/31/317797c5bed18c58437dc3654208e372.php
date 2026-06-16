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

/* @MauticCore/Components/contained-list.html.twig */
class __TwigTemplate_9f25e8e39c16dbb1aa04b3b30c2f386a extends Template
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
        if ((($tmp =  !array_key_exists("variant", $context)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 2
            yield "    ";
            $context["variant"] = "default";
        }
        // line 4
        yield "
<div class=\"contained-list contained-list--on-page\">
  ";
        // line 6
        if (array_key_exists("title", $context)) {
            // line 7
            yield "  <div class=\"contained-list__header\">
    <div id=\"contained-list-header\" class=\"contained-list__label\">";
            // line 8
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 8, $this->source); })())), "html", null, true);
            yield "</div>
    <div class=\"contained-list__action layout-constraint--size__min-sm layout-constraint--size__max-xl\"></div>
  </div>
  ";
        }
        // line 12
        yield "  <ul role=\"list\" aria-labelledby=\"contained-list-header\">
    ";
        // line 13
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 13, $this->source); })()));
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
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            // line 14
            yield "
";
            // line 16
            if (((isset($context["variant"]) || array_key_exists("variant", $context) ? $context["variant"] : (function () { throw new RuntimeError('Variable "variant" does not exist.', 16, $this->source); })()) == "default")) {
                // line 17
                yield "    <li class=\"contained-list-item\">
      <div class=\"contained-list-item__content\">
        <div class=\"d-flex ai-center\">
          <div>";
                // line 20
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "label", [], "any", false, false, false, 20)), "html", null, true);
                yield "</div>
          <i class=\"";
                // line 21
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "icon", [], "any", false, false, false, 21), "html", null, true);
                yield " ml-sm\" aria-hidden=\"true\"></i>
        </div>
      </div>
    </li>

";
            } elseif ((            // line 27
(isset($context["variant"]) || array_key_exists("variant", $context) ? $context["variant"] : (function () { throw new RuntimeError('Variable "variant" does not exist.', 27, $this->source); })()) == "actions")) {
                // line 28
                yield "    <li class=\"contained-list-item contained-list-item--with-action\">
      <div class=\"contained-list-item__content\">
        <div class=\"d-flex ai-center\">
          <div>";
                // line 31
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "label", [], "any", false, false, false, 31)), "html", null, true);
                yield "</div>
          <i class=\"";
                // line 32
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "icon", [], "any", false, false, false, 32), "html", null, true);
                yield " ml-sm\" aria-hidden=\"true\"></i>
        </div>
      </div>
      <div class=\"contained-list-item__action layout-constraint--size__min-sm layout-constraint--size__max-lg\">
        ";
                // line 36
                yield from $this->load("@MauticCore/Helper/button.html.twig", 36)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [Twig\Extension\CoreExtension::merge(CoreExtension::getAttribute($this->env, $this->source,                 // line 37
$context["item"], "button", [], "any", false, false, false, 37), ["icon_only" => true, "variant" => "ghost"])]]));
                // line 42
                yield "      </div>
    </li>

";
            } elseif ((            // line 46
(isset($context["variant"]) || array_key_exists("variant", $context) ? $context["variant"] : (function () { throw new RuntimeError('Variable "variant" does not exist.', 46, $this->source); })()) == "interactive")) {
                // line 47
                yield "    <li class=\"contained-list-item contained-list-item--clickable\">
      ";
                // line 48
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "link", [], "any", false, false, false, 48)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 49
                    yield "      <a class=\"contained-list-item__content\" href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "link", [], "any", false, false, false, 49), "html", null, true);
                    yield "\">
        <div class=\"d-flex jc-space-between ai-center\">
            <div>";
                    // line 51
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "label", [], "any", false, false, false, 51)), "html", null, true);
                    yield "</div>
            <i class=\"";
                    // line 52
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "icon", [], "any", false, false, false, 52), "html", null, true);
                    yield " ri-lg text-interactive ml-md\" aria-hidden=\"true\"></i>
        </div>
      </a>
      ";
                } else {
                    // line 56
                    yield "      <button class=\"contained-list-item__content\" type=\"button\" ";
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "disabled", [], "any", false, false, false, 56)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield "disabled";
                    }
                    yield ">
        <div>";
                    // line 57
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "label", [], "any", false, false, false, 57), "html", null, true);
                    yield "</div>
      </button>
      ";
                }
                // line 60
                yield "    </li>

";
            } elseif ((            // line 63
(isset($context["variant"]) || array_key_exists("variant", $context) ? $context["variant"] : (function () { throw new RuntimeError('Variable "variant" does not exist.', 63, $this->source); })()) == "interactive-actions")) {
                // line 64
                yield "    <li class=\"contained-list-item contained-list-item--clickable contained-list-item--with-action\">
      ";
                // line 65
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "link", [], "any", false, false, false, 65)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 66
                    yield "      <a class=\"contained-list-item__content\" href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "link", [], "any", false, false, false, 66), "html", null, true);
                    yield "\">
        <div class=\"d-flex ai-center\">
          <div>";
                    // line 68
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "label", [], "any", false, false, false, 68)), "html", null, true);
                    yield "</div>
          <i class=\"";
                    // line 69
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "icon", [], "any", false, false, false, 69), "html", null, true);
                    yield " ml-sm\" aria-hidden=\"true\"></i>
        </div>
      </a>
      ";
                }
                // line 73
                yield "      <div class=\"contained-list-item__action layout-constraint--size__min-sm layout-constraint--size__max-lg\">
        ";
                // line 74
                yield from $this->load("@MauticCore/Helper/button.html.twig", 74)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [Twig\Extension\CoreExtension::merge(CoreExtension::getAttribute($this->env, $this->source,                 // line 75
$context["item"], "button", [], "any", false, false, false, 75), ["icon_only" => true, "variant" => "ghost"])]]));
                // line 80
                yield "      </div>
    </li>

";
            }
            // line 84
            yield "    ";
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
        unset($context['_seq'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 85
        yield "  </ul>
</div> ";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Components/contained-list.html.twig";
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
        return array (  223 => 85,  209 => 84,  203 => 80,  201 => 75,  200 => 74,  197 => 73,  190 => 69,  186 => 68,  180 => 66,  178 => 65,  175 => 64,  173 => 63,  169 => 60,  163 => 57,  156 => 56,  149 => 52,  145 => 51,  139 => 49,  137 => 48,  134 => 47,  132 => 46,  127 => 42,  125 => 37,  124 => 36,  117 => 32,  113 => 31,  108 => 28,  106 => 27,  98 => 21,  94 => 20,  89 => 17,  87 => 16,  84 => 14,  67 => 13,  64 => 12,  57 => 8,  54 => 7,  52 => 6,  48 => 4,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Components/contained-list.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Components/contained-list.html.twig");
    }
}
