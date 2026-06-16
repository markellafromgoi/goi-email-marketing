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

/* @MauticPoint/Trigger/_list.html.twig */
class __TwigTemplate_7900e13ab17758f1ffebaee32aa0abfe extends Template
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
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 1, $this->source); })())) > 0)) {
            // line 2
            yield "    <div class=\"table-responsive\">
        <table class=\"table table-hover pointtrigger-list\" id=\"triggerTable\">
            <thead>
            <tr>
                ";
            // line 6
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["checkall" => "true", "target" => "#triggerTable"]);
            // line 9
            yield "

                ";
            // line 11
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "point.trigger", "orderBy" => "t.name", "text" => "mautic.core.name", "class" => "col-pointtrigger-name", "default" => true]);
            // line 17
            yield "

                ";
            // line 19
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "point.trigger", "orderBy" => "cat.title", "text" => "mautic.core.category", "class" => "col-pointtrigger-category visible-md visible-lg"]);
            // line 24
            yield "

                ";
            // line 26
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "point.trigger", "orderBy" => "pl.name", "text" => "mautic.point.thead.group", "class" => "visible-md visible-lg col-point-group"]);
            // line 31
            yield "

                ";
            // line 33
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "point.trigger", "orderBy" => "t.points", "text" => "mautic.point.trigger.thead.points", "class" => "col-pointtrigger-points"]);
            // line 38
            yield "

                ";
            // line 40
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "point.trigger", "orderBy" => "t.id", "text" => "mautic.core.id", "class" => "col-pointtrigger-id visible-md visible-lg"]);
            // line 45
            yield "
            </tr>
            </thead>
            <tbody>
            ";
            // line 49
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 49, $this->source); })()));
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
                // line 50
                yield "                <tr>
                    <td>
                        ";
                // line 52
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/list_actions.html.twig", ["item" =>                 // line 53
$context["item"], "templateButtons" => ["edit" => CoreExtension::getAttribute($this->env, $this->source,                 // line 55
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 55, $this->source); })()), "point:triggers:edit", [], "array", false, false, false, 55), "clone" => CoreExtension::getAttribute($this->env, $this->source,                 // line 56
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 56, $this->source); })()), "point:triggers:create", [], "array", false, false, false, 56), "delete" => CoreExtension::getAttribute($this->env, $this->source,                 // line 57
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 57, $this->source); })()), "point:triggers:delete", [], "array", false, false, false, 57)], "routeBase" => "pointtrigger", "langVar" => "point.trigger"]);
                // line 61
                yield "
                    </td>
                    <td>
                        <div>
                            ";
                // line 65
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/publishstatus_icon.html.twig", ["item" => $context["item"], "model" => "point.trigger"]);
                yield "
                            ";
                // line 66
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 66, $this->source); })()), "point:triggers:edit", [], "array", false, false, false, 66)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 67
                    yield "                                <a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_pointtrigger_action", ["objectAction" => "edit", "objectId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 67)]), "html", null, true);
                    yield "\" data-toggle=\"ajax\">
                                    ";
                    // line 68
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "name", [], "any", false, false, false, 68), "html", null, true);
                    yield "
                                </a>
                            ";
                } else {
                    // line 71
                    yield "                                ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "name", [], "any", false, false, false, 71), "html", null, true);
                    yield "
                            ";
                }
                // line 73
                yield "                            ";
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("trigger.name", $context);
                yield "
                        </div>
                        ";
                // line 75
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/description--inline.html.twig", ["description" => CoreExtension::getAttribute($this->env, $this->source,                 // line 76
$context["item"], "description", [], "any", false, false, false, 76)]);
                // line 77
                yield "
                    </td>
                    <td class=\"visible-md visible-lg\">
                        ";
                // line 80
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Modules/category--expanded.html.twig", ["category" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "category", [], "any", false, false, false, 80)]);
                yield "
                    </td>
                    <td class=\"visible-md visible-lg\">
                        ";
                // line 83
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "group", [], "any", false, true, false, 83), "name", [], "any", true, true, false, 83)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "group", [], "any", false, false, false, 83), "name", [], "any", false, false, false, 83), $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.point.group.form.nogroup"))) : ($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.point.group.form.nogroup"))), "html", null, true);
                yield "
                    </td>
                    <td>";
                // line 85
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "points", [], "any", false, false, false, 85), "html", null, true);
                yield "</td>
                    <td class=\"visible-md visible-lg\">";
                // line 86
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 86), "html", null, true);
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
            // line 89
            yield "            </tbody>
        </table>
    </div>
    <div class=\"panel-footer\">
        ";
            // line 93
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/pagination.html.twig", ["totalItems" => Twig\Extension\CoreExtension::length($this->env->getCharset(),             // line 94
(isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 94, $this->source); })())), "page" =>             // line 95
(isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 95, $this->source); })()), "limit" =>             // line 96
(isset($context["limit"]) || array_key_exists("limit", $context) ? $context["limit"] : (function () { throw new RuntimeError('Variable "limit" does not exist.', 96, $this->source); })()), "menuLinkId" => "mautic_pointtrigger_index", "baseUrl" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_pointtrigger_index"), "sessionVar" => "point.trigger"]);
            // line 100
            yield "
    </div>
";
        } else {
            // line 103
            yield "    ";
            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty((isset($context["searchValue"]) || array_key_exists("searchValue", $context) ? $context["searchValue"] : (function () { throw new RuntimeError('Variable "searchValue" does not exist.', 103, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 104
                yield "        ";
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/noresults.html.twig", ["tip" => "mautic.point.trigger.noresults.tip"]);
                yield "
    ";
            } else {
                // line 106
                yield "        <div class=\"mt-80 col-md-offset-2 col-lg-offset-3 col-md-8 col-lg-5 height-auto\">
            ";
                // line 107
                $context["childContainer"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    // line 108
                    yield "            <div class=\"mb-md\">
                ";
                    // line 109
                    yield from $this->load("@MauticCore/Components/pictogram.html.twig", 109)->unwrap()->yield(CoreExtension::merge($context, ["pictogram" => "react-to-data", "size" => "80"]));
                    // line 113
                    yield "            </div>

            ";
                    // line 115
                    yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-item-row.html.twig", ["type" => "default", "eyebrow" => "mautic.point.trigger.onboarding.eyebrow", "heading" => "mautic.point.trigger.onboarding.heading", "copy" => "mautic.point.trigger.onboarding.copy"]);
                    // line 120
                    yield "

            ";
                    // line 122
                    $context["triggersUseContainer"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                        // line 123
                        yield "            <div class=\"mb-md\">
                ";
                        // line 124
                        yield from $this->load("@MauticCore/Components/pictogram.html.twig", 124)->unwrap()->yield(CoreExtension::merge($context, ["pictogram" => "construct", "size" => "64"]));
                        // line 128
                        yield "            </div>
            <div class=\"type-body-02\">
                ";
                        // line 130
                        yield from $this->load("@MauticCore/Components/list--styled.html.twig", 130)->unwrap()->yield(CoreExtension::merge($context, ["type" => "ordered", "style" => "numbers", "items" => ["mautic.point.trigger.onboarding.step1", "mautic.point.trigger.onboarding.step2", "mautic.point.trigger.onboarding.step3"]]));
                        // line 139
                        yield "            </div>
            <div class=\"mt-lg\">
                ";
                        // line 141
                        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Notification/inline_notification.html.twig", ["title" => "mautic.point.trigger.onboarding.notification.title", "content" => "mautic.point.trigger.onboarding.notification.content", "alert_type" => "success", "dismissible" => false]);
                        // line 146
                        yield "
            </div>
            ";
                        yield from [];
                    })())) ? '' : new Markup($tmp, $this->env->getCharset());
                    // line 149
                    yield "
        ";
                    // line 150
                    yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-group.html.twig", ["heading" => "mautic.point.trigger.onboarding.group.heading", "childContainer" =>                     // line 152
(isset($context["triggersUseContainer"]) || array_key_exists("triggersUseContainer", $context) ? $context["triggersUseContainer"] : (function () { throw new RuntimeError('Variable "triggersUseContainer" does not exist.', 152, $this->source); })()), "cta" => ["label" => "mautic.point.trigger.onboarding.cta", "link" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_pointtrigger_action", ["objectAction" => "new"]), "attributes" => ["data-toggle" => "ajax"]]]);
                    // line 160
                    yield "
        ";
                    yield from [];
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
                // line 162
                yield "
        ";
                // line 163
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-block.html.twig", ["heading" => "mautic.point.trigger.empty.heading", "subheading" => "mautic.point.trigger.empty.subheading", "childContainer" =>                 // line 166
(isset($context["childContainer"]) || array_key_exists("childContainer", $context) ? $context["childContainer"] : (function () { throw new RuntimeError('Variable "childContainer" does not exist.', 166, $this->source); })())]);
                // line 167
                yield "
    </div>
    ";
            }
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticPoint/Trigger/_list.html.twig";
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
        return array (  277 => 167,  275 => 166,  274 => 163,  271 => 162,  266 => 160,  264 => 152,  263 => 150,  260 => 149,  254 => 146,  252 => 141,  248 => 139,  246 => 130,  242 => 128,  240 => 124,  237 => 123,  235 => 122,  231 => 120,  229 => 115,  225 => 113,  223 => 109,  220 => 108,  218 => 107,  215 => 106,  209 => 104,  206 => 103,  201 => 100,  199 => 96,  198 => 95,  197 => 94,  196 => 93,  190 => 89,  173 => 86,  169 => 85,  164 => 83,  158 => 80,  153 => 77,  151 => 76,  150 => 75,  144 => 73,  138 => 71,  132 => 68,  127 => 67,  125 => 66,  121 => 65,  115 => 61,  113 => 57,  112 => 56,  111 => 55,  110 => 53,  109 => 52,  105 => 50,  88 => 49,  82 => 45,  80 => 40,  76 => 38,  74 => 33,  70 => 31,  68 => 26,  64 => 24,  62 => 19,  58 => 17,  56 => 11,  52 => 9,  50 => 6,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticPoint/Trigger/_list.html.twig", "/var/www/html/mautic/app/bundles/PointBundle/Resources/views/Trigger/_list.html.twig");
    }
}
