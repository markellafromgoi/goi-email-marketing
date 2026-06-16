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

/* @MauticProject/Project/_entity_list.html.twig */
class __TwigTemplate_27ed3e7fae47f3c6f259a5a29aa621f6 extends Template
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
        $context["hasEntities"] = false;
        // line 2
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["projectEntities"]) || array_key_exists("projectEntities", $context) ? $context["projectEntities"] : (function () { throw new RuntimeError('Variable "projectEntities" does not exist.', 2, $this->source); })()));
        foreach ($context['_seq'] as $context["entityType"] => $context["entityData"]) {
            // line 3
            yield "\t";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["entityData"], "count", [], "any", false, false, false, 3) > 0)) {
                // line 4
                yield "\t\t";
                $context["hasEntities"] = true;
                // line 5
                yield "\t";
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['entityType'], $context['entityData'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 7
        yield "
";
        // line 8
        if ((($tmp = (isset($context["hasEntities"]) || array_key_exists("hasEntities", $context) ? $context["hasEntities"] : (function () { throw new RuntimeError('Variable "hasEntities" does not exist.', 8, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 9
            yield "\t";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["projectEntities"]) || array_key_exists("projectEntities", $context) ? $context["projectEntities"] : (function () { throw new RuntimeError('Variable "projectEntities" does not exist.', 9, $this->source); })()));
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
            foreach ($context['_seq'] as $context["entityType"] => $context["entityData"]) {
                // line 10
                yield "\t\t";
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["entityData"], "count", [], "any", false, false, false, 10) > 0)) {
                    // line 11
                    yield "\t\t\t<div id=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["entityType"], "html", null, true);
                    yield "-list-wrapper\" class=\"panel panel-default mt-md\">
\t\t\t\t<div class=\"panel-heading pa-0 toolbar--table-toolbar\">
\t\t\t\t\t<div class=\"d-flex ai-center jc-space-between list-toolbar toolbar--toolbar-content h-48\">
\t\t\t\t\t\t<h4 class=\"panel-title fw-light mb-0 pl-md\">";
                    // line 14
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["entityData"], "label", [], "any", false, false, false, 14), "html", null, true);
                    yield "</h4>
\t\t\t\t\t\t<a class=\"btn btn-ghost\" data-toggle=\"ajaxmodal\" data-target=\"#MauticSharedModal\" href=\"";
                    // line 15
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_project_action", ["objectAction" => "addEntity", "objectId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["project"]) || array_key_exists("project", $context) ? $context["project"] : (function () { throw new RuntimeError('Variable "project" does not exist.', 15, $this->source); })()), "getId", [], "method", false, false, false, 15), "entityType" => $context["entityType"]]), "html", null, true);
                    yield "\" data-header=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.project.add"), "html", null, true);
                    yield " ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, $context["entityData"], "label", [], "any", false, false, false, 15)), "html", null, true);
                    yield "\" aria-label=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.project.add"), "html", null, true);
                    yield " ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source, $context["entityData"], "label", [], "any", false, false, false, 15)), "html", null, true);
                    yield "\">
\t\t\t\t\t\t\t<i class=\"ri-add-line\" aria-hidden=\"true\" focusable=\"false\"></i>
\t\t\t\t\t\t\t<span class=\"hidden-xs hidden-sm\">";
                    // line 17
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.project.add"), "html", null, true);
                    yield "</span>
\t\t\t\t\t\t</a>
\t\t\t\t\t</div>
\t\t\t\t</div>


\t\t\t\t<div class=\"page-list\">
\t\t\t\t\t<div class=\"table-responsive\">
\t\t\t\t\t\t<table class=\"table table-hover ";
                    // line 25
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["entityType"], "html", null, true);
                    yield "-list mb-0\">
\t\t\t\t\t\t\t<thead>
\t\t\t\t\t\t\t\t<tr>
\t\t\t\t\t\t\t\t\t<th class=\"col-actions\"></th>
\t\t\t\t\t\t\t\t\t<th class=\"col-name col-lg-5\">";
                    // line 29
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.name"), "html", null, true);
                    yield "</th>
\t\t\t\t\t\t\t\t\t<th class=\"visible-lg col-dateAdded\">";
                    // line 30
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.import.label.dateAdded"), "html", null, true);
                    yield "</th>
\t\t\t\t\t\t\t\t\t<th class=\"visible-lg col-dateModified\">";
                    // line 31
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.import.label.dateModified"), "html", null, true);
                    yield "</th>
\t\t\t\t\t\t\t\t\t<th class=\"visible-lg col-createdBy\">";
                    // line 32
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.createdby"), "html", null, true);
                    yield "</th>
\t\t\t\t\t\t\t\t\t<th class=\"visible-md visible-lg col-id\">";
                    // line 33
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.id"), "html", null, true);
                    yield "</th>
\t\t\t\t\t\t\t\t</tr>
\t\t\t\t\t\t\t</thead>
\t\t\t\t\t\t\t<tbody>
\t\t\t\t\t\t\t\t";
                    // line 37
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["entityData"], "entities", [], "any", false, false, false, 37));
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
                    foreach ($context['_seq'] as $context["_key"] => $context["entity"]) {
                        // line 38
                        yield "\t\t\t\t\t\t\t\t\t<tr id=\"row_";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["entityType"], "html", null, true);
                        yield "_";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["entity"], "getId", [], "method", false, false, false, 38), "html", null, true);
                        yield "\">
\t\t\t\t\t\t\t\t\t\t<td class=\"col-xs-1\">";
                        // line 40
                        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/list_actions.html.twig", ["item" =>                         // line 41
$context["entity"], "templateButtons" => ["edit" => false, "clone" => false, "delete" => false], "customButtons" => ["remove" => ["confirm" => ["btnClass" => false, "btnText" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.project.remove_from_project"), "message" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.project.form.confirm_remove", ["%name%" => CoreExtension::getAttribute($this->env, $this->source,                         // line 52
$context["entity"], "getName", [], "method", false, false, false, 52), "%project%" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["project"]) || array_key_exists("project", $context) ? $context["project"] : (function () { throw new RuntimeError('Variable "project" does not exist.', 52, $this->source); })()), "getName", [], "method", false, false, false, 52)]), "confirmAction" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_project_action", ["objectAction" => "remove", "objectId" => CoreExtension::getAttribute($this->env, $this->source,                         // line 53
(isset($context["project"]) || array_key_exists("project", $context) ? $context["project"] : (function () { throw new RuntimeError('Variable "project" does not exist.', 53, $this->source); })()), "getId", [], "method", false, false, false, 53), "entityType" => $context["entityType"], "entityId" => CoreExtension::getAttribute($this->env, $this->source, $context["entity"], "getId", [], "method", false, false, false, 53)]), "template" => "delete"], "iconClass" => "ri-subtract-line", "priority" => 100]]]);
                        // line 61
                        yield "</td>
\t\t\t\t\t\t\t\t\t\t<td>
\t\t\t\t\t\t\t\t\t\t";
                        // line 63
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["entityData"], "detailRoute", [], "any", false, false, false, 63)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            // line 64
                            yield "\t\t\t\t\t\t\t\t\t\t\t\t<a href=\"";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["entityData"], "detailRoute", [], "any", false, false, false, 64), "route", [], "any", false, false, false, 64), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["entityData"], "detailRoute", [], "any", false, false, false, 64), "getParameters", [CoreExtension::getAttribute($this->env, $this->source, $context["entity"], "getId", [], "method", false, false, false, 64)], "method", false, false, false, 64)), "html", null, true);
                            yield "\" data-toggle=\"ajax\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t";
                            // line 65
                            yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, $context["entity"], "getName", [], "method", false, false, false, 65));
                            yield "
\t\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t";
                        } else {
                            // line 68
                            yield "\t\t\t\t\t\t\t\t\t\t\t\t";
                            yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, $context["entity"], "getName", [], "method", false, false, false, 68));
                            yield "
\t\t\t\t\t\t\t\t\t\t";
                        }
                        // line 70
                        yield "\t\t\t\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t\t\t\t\t<td class=\"visible-lg\" title=\"";
                        // line 71
                        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["entity"], "getDateAdded", [], "method", false, false, false, 71)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toFullConcat(CoreExtension::getAttribute($this->env, $this->source, $context["entity"], "getDateAdded", [], "method", false, false, false, 71))) : (""));
                        yield "\">
\t\t\t\t\t\t\t\t\t\t\t";
                        // line 72
                        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["entity"], "getDateAdded", [], "method", false, false, false, 72)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toDate(CoreExtension::getAttribute($this->env, $this->source, $context["entity"], "getDateAdded", [], "method", false, false, false, 72))) : (""));
                        yield "
\t\t\t\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t\t\t\t\t<td class=\"visible-lg\" title=\"";
                        // line 74
                        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["entity"], "getDateModified", [], "method", false, false, false, 74)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toFullConcat(CoreExtension::getAttribute($this->env, $this->source, $context["entity"], "getDateModified", [], "method", false, false, false, 74))) : (""));
                        yield "\">
\t\t\t\t\t\t\t\t\t\t\t";
                        // line 75
                        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["entity"], "getDateModified", [], "method", false, false, false, 75)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toDate(CoreExtension::getAttribute($this->env, $this->source, $context["entity"], "getDateModified", [], "method", false, false, false, 75))) : (""));
                        yield "
\t\t\t\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t\t\t\t\t<td class=\"visible-lg\">
\t\t\t\t\t\t\t\t\t\t\t";
                        // line 78
                        yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["entity"], "getCreatedByUser", [], "method", false, false, false, 78)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["entity"], "getCreatedByUser", [], "method", false, false, false, 78), "html", null, true)) : (""));
                        yield "
\t\t\t\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t\t\t\t\t<td class=\"visible-md visible-lg\">
\t\t\t\t\t\t\t\t\t\t\t<span class=\"text-muted\">";
                        // line 81
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["entity"], "getId", [], "method", false, false, false, 81), "html", null, true);
                        yield "</span>
\t\t\t\t\t\t\t\t\t\t</td>
\t\t\t\t\t\t\t\t\t</tr>
\t\t\t\t\t\t\t\t";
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
                    unset($context['_seq'], $context['_key'], $context['entity'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 85
                    yield "\t\t\t\t\t\t\t</tbody>
\t\t\t\t\t\t</table>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</div>
\t\t";
                }
                // line 91
                yield "\t";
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
            unset($context['_seq'], $context['entityType'], $context['entityData'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
        } else {
            // line 93
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/noresults.html.twig", ["header" => "mautic.project.no_assigned_entities.header", "message" => "mautic.project.no_assigned_entities.message"]);
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticProject/Project/_entity_list.html.twig";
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
        return array (  273 => 93,  258 => 91,  250 => 85,  232 => 81,  226 => 78,  220 => 75,  216 => 74,  211 => 72,  207 => 71,  204 => 70,  198 => 68,  192 => 65,  187 => 64,  185 => 63,  181 => 61,  179 => 53,  178 => 52,  177 => 41,  176 => 40,  169 => 38,  152 => 37,  145 => 33,  141 => 32,  137 => 31,  133 => 30,  129 => 29,  122 => 25,  111 => 17,  98 => 15,  94 => 14,  87 => 11,  84 => 10,  66 => 9,  64 => 8,  61 => 7,  54 => 5,  51 => 4,  48 => 3,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticProject/Project/_entity_list.html.twig", "/var/www/html/mautic/app/bundles/ProjectBundle/Resources/views/Project/_entity_list.html.twig");
    }
}
