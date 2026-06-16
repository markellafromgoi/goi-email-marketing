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

/* @MauticPoint/Group/list.html.twig */
class __TwigTemplate_50fe5efac0a2aad43499e4f500ec5dfa extends Template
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

        $this->blocks = [
            'mauticContent' => [$this, 'block_mauticContent'],
            'headerTitle' => [$this, 'block_headerTitle'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 3
        return $this->load((((($tmp = (isset($context["isIndex"]) || array_key_exists("isIndex", $context) ? $context["isIndex"] : (function () { throw new RuntimeError('Variable "isIndex" does not exist.', 3, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("@MauticCore/Default/content.html.twig") : ("@MauticCore/Default/raw_output.html.twig")), 3);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        $context["isIndex"] = ((("index" == (isset($context["tmpl"]) || array_key_exists("tmpl", $context) ? $context["tmpl"] : (function () { throw new RuntimeError('Variable "tmpl" does not exist.', 1, $this->source); })()))) ? (true) : (false));
        // line 2
        $context["tmpl"] = "list";
        // line 3
        yield from $this->getParent($context)->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_mauticContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "group";
        yield from [];
    }

    // line 6
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_headerTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.point.group.header.index"), "html", null, true);
        yield from [];
    }

    // line 8
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 9
        yield "    <div id=\"page-list-wrapper\" class=\"";
        if (((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 9, $this->source); })())) > 0) ||  !Twig\Extension\CoreExtension::testEmpty((isset($context["searchValue"]) || array_key_exists("searchValue", $context) ? $context["searchValue"] : (function () { throw new RuntimeError('Variable "searchValue" does not exist.', 9, $this->source); })())))) {
            yield "panel ";
        }
        yield "panel-default\">";
        // line 10
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/list_toolbar.html.twig", ["searchValue" =>         // line 11
(isset($context["searchValue"]) || array_key_exists("searchValue", $context) ? $context["searchValue"] : (function () { throw new RuntimeError('Variable "searchValue" does not exist.', 11, $this->source); })()), "action" =>         // line 12
(isset($context["currentRoute"]) || array_key_exists("currentRoute", $context) ? $context["currentRoute"] : (function () { throw new RuntimeError('Variable "currentRoute" does not exist.', 12, $this->source); })()), "page_actions" => ["templateButtons" => ["new" => CoreExtension::getAttribute($this->env, $this->source,         // line 15
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 15, $this->source); })()), "point:groups:create", [], "array", false, false, false, 15)], "routeBase" => "point.group", "langVar" => "point.group"], "bulk_actions" => ["langVar" => "point.group", "routeBase" => "point.group", "templateButtons" => ["delete" => CoreExtension::getAttribute($this->env, $this->source,         // line 24
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 24, $this->source); })()), "point:groups:delete", [], "array", false, false, false, 24)]]]);
        // line 28
        yield "<div class=\"page-list\">
            ";
        // line 29
        if ((array_key_exists("items", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 29, $this->source); })())))) {
            // line 30
            yield "                <div class=\"table-responsive\">
                    <table class=\"table table-hover\" id=\"groupTable\">
                        <thead>
                        <tr>
                            ";
            // line 34
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["checkall" => "true", "target" => "#groupTable"]);
            // line 37
            yield "
                            ";
            // line 38
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "point.group", "orderBy" => "pl.name", "text" => "mautic.core.name", "class" => "col-group-name", "default" => true]);
            // line 47
            yield "

                            ";
            // line 49
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "point.group", "orderBy" => "pl.id", "text" => "mautic.core.id", "class" => "visible-md visible-lg col-group-id"]);
            // line 57
            yield "
                        </tr>
                        </thead>
                        <tbody>
                        ";
            // line 61
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 61, $this->source); })()));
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
                // line 62
                yield "                            <tr>
                                <td>";
                // line 64
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/list_actions.html.twig", ["item" =>                 // line 65
$context["item"], "templateButtons" => ["edit" => CoreExtension::getAttribute($this->env, $this->source,                 // line 67
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 67, $this->source); })()), "point:groups:edit", [], "array", false, false, false, 67), "delete" => CoreExtension::getAttribute($this->env, $this->source,                 // line 68
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 68, $this->source); })()), "point:groups:delete", [], "array", false, false, false, 68)], "routeBase" => "point.group", "langVar" => "point.group"]);
                // line 73
                yield "</td>
                                <td>
                                    <div>";
                // line 76
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/publishstatus_icon.html.twig", ["item" =>                 // line 79
$context["item"], "model" => "point.group"]);
                // line 81
                yield "

                                        ";
                // line 83
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 83, $this->source); })()), "point:groups:edit", [], "array", false, false, false, 83)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 84
                    yield "                                            <a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_point.group_action", ["objectAction" => "edit", "objectId" => CoreExtension::getAttribute($this->env, $this->source,                     // line 86
$context["item"], "getId", [], "method", false, false, false, 86)]), "html", null, true);
                    // line 87
                    yield "\" data-toggle=\"ajax\">
                                                ";
                    // line 88
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getName", [], "method", false, false, false, 88), "html", null, true);
                    yield "
                                            </a>
                                        ";
                } else {
                    // line 91
                    yield "                                            ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getName", [], "method", false, false, false, 91), "html", null, true);
                    yield "
                                        ";
                }
                // line 93
                yield "                                    </div>
                                    ";
                // line 94
                $context["description"] = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDescription", [], "method", false, false, false, 94);
                // line 95
                yield "                                    ";
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/description--inline.html.twig", ["description" => CoreExtension::getAttribute($this->env, $this->source,                 // line 96
$context["item"], "description", [], "any", false, false, false, 96)]);
                // line 97
                yield "
                                </td>
                                <td class=\"visible-md visible-lg\">";
                // line 99
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getId", [], "method", false, false, false, 99), "html", null, true);
                yield "</td>
                            </tr>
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
            unset($context['_seq'], $context['_key'], $context['item'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 102
            yield "                        </tbody>
                    </table>
                    <div class=\"panel-footer\">";
            // line 105
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/pagination.html.twig", ["totalItems" => Twig\Extension\CoreExtension::length($this->env->getCharset(),             // line 106
(isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 106, $this->source); })())), "page" =>             // line 107
(isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 107, $this->source); })()), "limit" =>             // line 108
(isset($context["limit"]) || array_key_exists("limit", $context) ? $context["limit"] : (function () { throw new RuntimeError('Variable "limit" does not exist.', 108, $this->source); })()), "baseUrl" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_point.group_index"), "sessionVar" => "point.group"]);
            // line 112
            yield "</div>
                </div>
            ";
        } else {
            // line 115
            yield "                ";
            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty((isset($context["searchValue"]) || array_key_exists("searchValue", $context) ? $context["searchValue"] : (function () { throw new RuntimeError('Variable "searchValue" does not exist.', 115, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 116
                yield "                    ";
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/noresults.html.twig");
                yield "
                ";
            } else {
                // line 118
                yield "                    <div class=\"mt-80 col-md-offset-2 col-lg-offset-3 col-md-8 col-lg-5 height-auto\">
                        ";
                // line 119
                $context["childContainer"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    // line 120
                    yield "                            <div class=\"mb-md\">
                                ";
                    // line 121
                    yield from $this->load("@MauticCore/Components/pictogram.html.twig", 121)->unwrap()->yield(CoreExtension::merge($context, ["pictogram" => "filter-and-group-data", "size" => "80"]));
                    // line 125
                    yield "                            </div>
                        ";
                    yield from [];
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
                // line 127
                yield "                
                        ";
                // line 128
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-block.html.twig", ["heading" => "mautic.point.group.onboarding.heading", "subheading" => "mautic.point.group.onboarding.subheading", "copy" => "mautic.point.group.onboarding.copy", "childContainer" =>                 // line 132
(isset($context["childContainer"]) || array_key_exists("childContainer", $context) ? $context["childContainer"] : (function () { throw new RuntimeError('Variable "childContainer" does not exist.', 132, $this->source); })())]);
                // line 133
                yield "
                    </div>
                ";
            }
            // line 136
            yield "            ";
        }
        // line 137
        yield "        </div>
    </div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticPoint/Group/list.html.twig";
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
        return array (  267 => 137,  264 => 136,  259 => 133,  257 => 132,  256 => 128,  253 => 127,  248 => 125,  246 => 121,  243 => 120,  241 => 119,  238 => 118,  232 => 116,  229 => 115,  224 => 112,  222 => 108,  221 => 107,  220 => 106,  219 => 105,  215 => 102,  198 => 99,  194 => 97,  192 => 96,  190 => 95,  188 => 94,  185 => 93,  179 => 91,  173 => 88,  170 => 87,  168 => 86,  166 => 84,  164 => 83,  160 => 81,  158 => 79,  157 => 76,  153 => 73,  151 => 68,  150 => 67,  149 => 65,  148 => 64,  145 => 62,  128 => 61,  122 => 57,  120 => 49,  116 => 47,  114 => 38,  111 => 37,  109 => 34,  103 => 30,  101 => 29,  98 => 28,  96 => 24,  95 => 15,  94 => 12,  93 => 11,  92 => 10,  86 => 9,  79 => 8,  68 => 6,  57 => 4,  53 => 3,  51 => 2,  49 => 1,  42 => 3,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticPoint/Group/list.html.twig", "/var/www/html/mautic/app/bundles/PointBundle/Resources/views/Group/list.html.twig");
    }
}
