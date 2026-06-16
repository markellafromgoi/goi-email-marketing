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

/* @MauticCore/Menu/admin.html.twig */
class __TwigTemplate_d4d2cdb85633f6976bb5cce544e55ddc extends Template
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
        if (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 1, $this->source); })()), "hasChildren", [], "method", false, false, false, 1) && (!(CoreExtension::getAttribute($this->env, $this->source, (isset($context["options"]) || array_key_exists("options", $context) ? $context["options"] : (function () { throw new RuntimeError('Variable "options" does not exist.', 1, $this->source); })()), "depth", [], "any", false, false, false, 1) === 0))) && CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 1, $this->source); })()), "getDisplayChildren", [], "method", false, false, false, 1))) {
            // line 2
            yield "    <li class=\"dropdown\">
        <a class=\"dropdown-toggle\" data-toggle=\"dropdown\" id=\"admin-menu\" href=\"#\" aria-label=";
            // line 3
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.settings"), "html", null, true);
            yield ">
            <i class=\"ri-settings-5-line ri-xl\"></i>
        </a>
        <ul class=\"dropdown-menu dropdown-menu-right\">
            ";
            // line 7
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 7, $this->source); })()), "getChildren", [], "method", false, false, false, 7));
            foreach ($context['_seq'] as $context["_key"] => $context["child"]) {
                // line 8
                yield "                ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["child"], "isDisplayed", [], "method", false, false, false, 8)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 9
                    yield "                    <li>
                        ";
                    // line 10
                    $context["extras"] = CoreExtension::getAttribute($this->env, $this->source, $context["child"], "getExtras", [], "method", false, false, false, 10);
                    // line 11
                    yield "                        ";
                    $context["labelAttributes"] = CoreExtension::getAttribute($this->env, $this->source, $context["child"], "getLabelAttributes", [], "method", false, false, false, 11);
                    // line 12
                    yield "                        ";
                    $context["labelClasses"] = (((($tmp = (!CoreExtension::getAttribute($this->env, $this->source, ($context["labelAttributes"] ?? null), "class", [], "any", true, true, false, 12))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("nav-item-name") : ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["labelAttributes"]) || array_key_exists("labelAttributes", $context) ? $context["labelAttributes"] : (function () { throw new RuntimeError('Variable "labelAttributes" does not exist.', 12, $this->source); })()), "class", [], "any", false, false, false, 12) . " nav-item-name")));
                    // line 13
                    yield "
                        ";
                    // line 14
                    if ((CoreExtension::getAttribute($this->env, $this->source, $context["child"], "hasChildren", [], "method", false, false, false, 14) && CoreExtension::getAttribute($this->env, $this->source, $context["child"], "getDisplayChildren", [], "method", false, false, false, 14))) {
                        // line 15
                        yield "                            <div class=\"dropdown-header\">
                                ";
                        // line 16
                        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["extras"] ?? null), "iconClass", [], "any", true, true, false, 16) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["extras"]) || array_key_exists("extras", $context) ? $context["extras"] : (function () { throw new RuntimeError('Variable "extras" does not exist.', 16, $this->source); })()), "iconClass", [], "any", false, false, false, 16)))) {
                            // line 17
                            yield "                                    <i class=\"icon ";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["extras"]) || array_key_exists("extras", $context) ? $context["extras"] : (function () { throw new RuntimeError('Variable "extras" does not exist.', 17, $this->source); })()), "iconClass", [], "any", false, false, false, 17), "html", null, true);
                            yield "\"></i>
                                ";
                        }
                        // line 19
                        yield "                                <span";
                        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\MenuExtension']->parseMenuAttributes((isset($context["labelAttributes"]) || array_key_exists("labelAttributes", $context) ? $context["labelAttributes"] : (function () { throw new RuntimeError('Variable "labelAttributes" does not exist.', 19, $this->source); })()));
                        yield ">";
                        yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, $context["child"], "getLabel", [], "method", false, false, false, 19)));
                        yield "</span>
                            </div>
                            ";
                        // line 21
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["child"], "getChildren", [], "method", false, false, false, 21));
                        foreach ($context['_seq'] as $context["_key"] => $context["grandchild"]) {
                            // line 22
                            yield "                                ";
                            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["grandchild"], "isDisplayed", [], "method", false, false, false, 22)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                                // line 23
                                yield "                                    <li>
                                        ";
                                // line 24
                                $context["linkAttributes"] = CoreExtension::getAttribute($this->env, $this->source, $context["grandchild"], "getLinkAttributes", [], "method", false, false, false, 24);
                                // line 25
                                yield "                                        ";
                                $context["extras"] = CoreExtension::getAttribute($this->env, $this->source, $context["grandchild"], "getExtras", [], "method", false, false, false, 25);
                                // line 26
                                yield "                                        ";
                                $context["url"] = CoreExtension::getAttribute($this->env, $this->source, $context["grandchild"], "getUri", [], "method", false, false, false, 26);
                                // line 27
                                yield "                                        ";
                                $context["url"] = ((Twig\Extension\CoreExtension::testEmpty((isset($context["url"]) || array_key_exists("url", $context) ? $context["url"] : (function () { throw new RuntimeError('Variable "url" does not exist.', 27, $this->source); })()))) ? ("javascript:void(0);") : ((isset($context["url"]) || array_key_exists("url", $context) ? $context["url"] : (function () { throw new RuntimeError('Variable "url" does not exist.', 27, $this->source); })())));
                                // line 28
                                yield "
                                        <a href=\"";
                                // line 29
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["url"]) || array_key_exists("url", $context) ? $context["url"] : (function () { throw new RuntimeError('Variable "url" does not exist.', 29, $this->source); })()), "html", null, true);
                                yield "\"";
                                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\MenuExtension']->parseMenuAttributes((isset($context["linkAttributes"]) || array_key_exists("linkAttributes", $context) ? $context["linkAttributes"] : (function () { throw new RuntimeError('Variable "linkAttributes" does not exist.', 29, $this->source); })()));
                                yield " data-toggle=\"ajax\">
                                            ";
                                // line 30
                                if ((CoreExtension::getAttribute($this->env, $this->source, ($context["extras"] ?? null), "iconClass", [], "any", true, true, false, 30) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["extras"]) || array_key_exists("extras", $context) ? $context["extras"] : (function () { throw new RuntimeError('Variable "extras" does not exist.', 30, $this->source); })()), "iconClass", [], "any", false, false, false, 30)))) {
                                    // line 31
                                    yield "                                                <i class=\"icon ";
                                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["extras"]) || array_key_exists("extras", $context) ? $context["extras"] : (function () { throw new RuntimeError('Variable "extras" does not exist.', 31, $this->source); })()), "iconClass", [], "any", false, false, false, 31), "html", null, true);
                                    yield "\"></i>
                                            ";
                                }
                                // line 33
                                yield "                                            <span";
                                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\MenuExtension']->parseMenuAttributes(CoreExtension::getAttribute($this->env, $this->source, $context["grandchild"], "getLabelAttributes", [], "method", false, false, false, 33));
                                yield ">";
                                yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, $context["grandchild"], "getLabel", [], "method", false, false, false, 33)));
                                yield "</span>
                                        </a>
                                    </li>
                                ";
                            }
                            // line 37
                            yield "                            ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['grandchild'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 38
                        yield "                        ";
                    } else {
                        // line 39
                        yield "                            ";
                        $context["linkAttributes"] = CoreExtension::getAttribute($this->env, $this->source, $context["child"], "getLinkAttributes", [], "method", false, false, false, 39);
                        // line 40
                        yield "                            ";
                        $context["url"] = CoreExtension::getAttribute($this->env, $this->source, $context["child"], "getUri", [], "method", false, false, false, 40);
                        // line 41
                        yield "                            ";
                        $context["url"] = ((Twig\Extension\CoreExtension::testEmpty((isset($context["url"]) || array_key_exists("url", $context) ? $context["url"] : (function () { throw new RuntimeError('Variable "url" does not exist.', 41, $this->source); })()))) ? ("javascript:void(0);") : ((isset($context["url"]) || array_key_exists("url", $context) ? $context["url"] : (function () { throw new RuntimeError('Variable "url" does not exist.', 41, $this->source); })())));
                        // line 42
                        yield "
                            <a href=\"";
                        // line 43
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["url"]) || array_key_exists("url", $context) ? $context["url"] : (function () { throw new RuntimeError('Variable "url" does not exist.', 43, $this->source); })()), "html", null, true);
                        yield "\"";
                        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\MenuExtension']->parseMenuAttributes((isset($context["linkAttributes"]) || array_key_exists("linkAttributes", $context) ? $context["linkAttributes"] : (function () { throw new RuntimeError('Variable "linkAttributes" does not exist.', 43, $this->source); })()));
                        yield " data-toggle=\"ajax\">
                                ";
                        // line 44
                        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["extras"] ?? null), "iconClass", [], "any", true, true, false, 44) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["extras"]) || array_key_exists("extras", $context) ? $context["extras"] : (function () { throw new RuntimeError('Variable "extras" does not exist.', 44, $this->source); })()), "iconClass", [], "any", false, false, false, 44)))) {
                            // line 45
                            yield "                                    <i class=\"icon ";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["extras"]) || array_key_exists("extras", $context) ? $context["extras"] : (function () { throw new RuntimeError('Variable "extras" does not exist.', 45, $this->source); })()), "iconClass", [], "any", false, false, false, 45), "html", null, true);
                            yield "\"></i>
                                ";
                        }
                        // line 47
                        yield "                                <span";
                        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\MenuExtension']->parseMenuAttributes((isset($context["labelAttributes"]) || array_key_exists("labelAttributes", $context) ? $context["labelAttributes"] : (function () { throw new RuntimeError('Variable "labelAttributes" does not exist.', 47, $this->source); })()));
                        yield ">";
                        yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, $context["child"], "getLabel", [], "method", false, false, false, 47)));
                        yield "</span>
                            </a>
                        ";
                    }
                    // line 50
                    yield "                    </li>
                ";
                }
                // line 52
                yield "            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['child'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 53
            yield "        </ul>
    </li>
";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Menu/admin.html.twig";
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
        return array (  198 => 53,  192 => 52,  188 => 50,  179 => 47,  173 => 45,  171 => 44,  165 => 43,  162 => 42,  159 => 41,  156 => 40,  153 => 39,  150 => 38,  144 => 37,  134 => 33,  128 => 31,  126 => 30,  120 => 29,  117 => 28,  114 => 27,  111 => 26,  108 => 25,  106 => 24,  103 => 23,  100 => 22,  96 => 21,  88 => 19,  82 => 17,  80 => 16,  77 => 15,  75 => 14,  72 => 13,  69 => 12,  66 => 11,  64 => 10,  61 => 9,  58 => 8,  54 => 7,  47 => 3,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Menu/admin.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Menu/admin.html.twig");
    }
}
