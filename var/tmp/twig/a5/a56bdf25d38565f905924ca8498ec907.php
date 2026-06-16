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

/* @MauticForm/Form/_list.html.twig */
class __TwigTemplate_643f8fabbc0de0b9ae69e703f77898c3 extends Template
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
        // line 12
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 12, $this->source); })())) > 0)) {
            // line 13
            yield "    <div class=\"table-responsive\">
        <table class=\"table table-hover\" id=\"formTable\">
            <thead>
            <tr>
                ";
            // line 17
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["checkall" => "true", "target" => "#formTable"]);
            // line 20
            yield "

                ";
            // line 22
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "form", "orderBy" => "f.name", "text" => "mautic.core.name", "class" => "col-form-name"]);
            // line 27
            yield "

                ";
            // line 29
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "form", "orderBy" => "c.title", "text" => "mautic.core.category", "class" => "visible-md visible-lg col-form-category"]);
            // line 34
            yield "

                ";
            // line 36
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "form", "orderBy" => "f.template", "text" => "mautic.core.form.theme", "class" => "visible-md visible-lg col-form-template"]);
            // line 41
            yield "

                ";
            // line 43
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "form", "orderBy" => "submission_count", "text" => "mautic.form.form.results", "class" => "visible-md visible-lg col-form-submissions"]);
            // line 48
            yield "

                ";
            // line 50
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "form", "orderBy" => "f.dateAdded", "text" => "mautic.lead.import.label.dateAdded", "class" => "visible-md visible-lg col-form-dateAdded"]);
            // line 55
            yield "

                ";
            // line 57
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "form", "orderBy" => "f.dateModified", "text" => "mautic.lead.import.label.dateModified", "class" => "visible-md visible-lg col-form-dateModified", "default" => true]);
            // line 63
            yield "

                ";
            // line 65
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "form", "orderBy" => "f.createdByUser", "text" => "mautic.core.createdby", "class" => "visible-md visible-lg col-form-createdby"]);
            // line 70
            yield "

                ";
            // line 72
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "form", "orderBy" => "f.id", "text" => "mautic.core.id", "class" => "visible-md visible-lg col-form-id"]);
            // line 77
            yield "
            </tr>
            </thead>
            <tbody>
            ";
            // line 81
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 81, $this->source); })()));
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
            foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                // line 82
                yield "                ";
                $context["item"] = CoreExtension::getAttribute($this->env, $this->source, $context["i"], 0, [], "array", false, false, false, 82);
                // line 83
                yield "                <tr>
                    <td>
                        ";
                // line 85
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/list_actions.html.twig", ["item" =>                 // line 86
(isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 86, $this->source); })()), "templateButtons" => ["edit" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,                 // line 88
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 88, $this->source); })()), "form:forms:editown", [], "array", false, false, false, 88), CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 88, $this->source); })()), "form:forms:editother", [], "array", false, false, false, 88), CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 88, $this->source); })()), "createdBy", [], "any", false, false, false, 88)), "clone" => CoreExtension::getAttribute($this->env, $this->source,                 // line 89
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 89, $this->source); })()), "form:forms:create", [], "array", false, false, false, 89), "delete" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,                 // line 90
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 90, $this->source); })()), "form:forms:deleteown", [], "array", false, false, false, 90), CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 90, $this->source); })()), "form:forms:deleteother", [], "array", false, false, false, 90), CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 90, $this->source); })()), "createdBy", [], "any", false, false, false, 90))], "routeBase" => "form", "customButtons" => [["attr" => ["data-toggle" => "", "target" => "_blank", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_form_action", ["objectAction" => "preview", "objectId" => CoreExtension::getAttribute($this->env, $this->source,                 // line 98
(isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 98, $this->source); })()), "id", [], "any", false, false, false, 98)])], "iconClass" => "ri-eye-line", "btnText" => "mautic.form.form.preview"], ["attr" => ["data-toggle" => "ajax", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_form_action", ["objectAction" => "results", "objectId" => CoreExtension::getAttribute($this->env, $this->source,                 // line 106
(isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 106, $this->source); })()), "id", [], "any", false, false, false, 106)])], "iconClass" => "ri-list-view", "btnText" => "mautic.form.form.results"]]]);
                // line 112
                yield "
                    </td>
                    <td>
                        <div>
                            ";
                // line 116
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/publishstatus_icon.html.twig", ["item" => (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 116, $this->source); })()), "model" => "form.form"]);
                yield "
                            <a href=\"";
                // line 117
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_form_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 117, $this->source); })()), "id", [], "any", false, false, false, 117)]), "html", null, true);
                yield "\" data-toggle=\"ajax\" data-menu-link=\"mautic_form_index\">
                                ";
                // line 118
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 118, $this->source); })()), "name", [], "any", false, false, false, 118), "html", null, true);
                yield "
                            </a>
                            ";
                // line 120
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("form.name", $context);
                yield "
                            ";
                // line 121
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticProject/Modules/projects.html.twig");
                yield "
                        </div>
                        ";
                // line 123
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/description--inline.html.twig", ["description" => CoreExtension::getAttribute($this->env, $this->source,                 // line 124
(isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 124, $this->source); })()), "description", [], "any", false, false, false, 124)]);
                // line 125
                yield "
                    </td>
                    <td class=\"visible-md visible-lg\">
                        ";
                // line 128
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Modules/category--expanded.html.twig", ["category" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 128, $this->source); })()), "category", [], "any", false, false, false, 128)]);
                yield "
                    </td>
                    <td class=\"visible-md visible-lg\">
                        ";
                // line 131
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 131, $this->source); })()), "template", [], "any", false, false, false, 131)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 132
                    yield "                            ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemeExtension']->getThemeName(CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 132, $this->source); })()), "template", [], "any", false, false, false, 132)), "html", null, true);
                    yield "
                        ";
                } else {
                    // line 134
                    yield "                            <span class=\"text-muted\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.form.default"), "html", null, true);
                    yield "</span>
                        ";
                }
                // line 136
                yield "                    </td>
                    <td class=\"visible-md visible-lg\">
                        <a href=\"";
                // line 138
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_form_action", ["objectAction" => "results", "objectId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 138, $this->source); })()), "id", [], "any", false, false, false, 138)]), "html", null, true);
                yield "\" data-toggle=\"ajax\" data-menu-link=\"mautic_form_index\" size=\"sm\" class=\"label label-gray\" ";
                if ((0 == CoreExtension::getAttribute($this->env, $this->source, $context["i"], "submission_count", [], "any", false, false, false, 138))) {
                    yield "disabled=\"disabled\"";
                }
                yield ">";
                // line 139
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.form.form.viewresults", ["%count%" => CoreExtension::getAttribute($this->env, $this->source, $context["i"], "submission_count", [], "array", false, false, false, 139)]), "html", null, true);
                // line 140
                yield "</a>
                    </td>
                    <td class=\"visible-md visible-lg\">";
                // line 142
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 142, $this->source); })()), "dateAdded", [], "any", false, false, false, 142)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield $this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toFull(CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 142, $this->source); })()), "dateAdded", [], "any", false, false, false, 142));
                }
                yield "</td>
                    <td class=\"visible-md visible-lg\">";
                // line 143
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 143, $this->source); })()), "dateModified", [], "any", false, false, false, 143)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield $this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toFull(CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 143, $this->source); })()), "dateModified", [], "any", false, false, false, 143));
                }
                yield "</td>
                    <td class=\"visible-md visible-lg\">";
                // line 144
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 144, $this->source); })()), "createdByUser", [], "any", false, false, false, 144), "html", null, true);
                yield "</td>
                    <td class=\"visible-md visible-lg\">";
                // line 145
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 145, $this->source); })()), "id", [], "any", false, false, false, 145), "html", null, true);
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
            unset($context['_seq'], $context['_key'], $context['i'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 148
            yield "            </tbody>
        </table>
        <div class=\"panel-footer\">
            ";
            // line 151
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/pagination.html.twig", ["totalItems" =>             // line 152
(isset($context["totalItems"]) || array_key_exists("totalItems", $context) ? $context["totalItems"] : (function () { throw new RuntimeError('Variable "totalItems" does not exist.', 152, $this->source); })()), "page" =>             // line 153
(isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 153, $this->source); })()), "limit" =>             // line 154
(isset($context["limit"]) || array_key_exists("limit", $context) ? $context["limit"] : (function () { throw new RuntimeError('Variable "limit" does not exist.', 154, $this->source); })()), "baseUrl" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_form_index"), "sessionVar" => "form"]);
            // line 157
            yield "
        </div>
    </div>
";
        } else {
            // line 161
            yield "    ";
            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty((isset($context["searchValue"]) || array_key_exists("searchValue", $context) ? $context["searchValue"] : (function () { throw new RuntimeError('Variable "searchValue" does not exist.', 161, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 162
                yield "        ";
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/noresults.html.twig", ["tip" => "mautic.form.noresults.tip"]);
                yield "
    ";
            } else {
                // line 164
                yield "        <div class=\"mt-80 col-md-offset-2 col-lg-offset-3 col-md-8 col-lg-5 height-auto\">
            ";
                // line 165
                $context["childContainer"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    // line 166
                    yield "                <div class=\"mb-md\">
                    ";
                    // line 167
                    yield from $this->load("@MauticCore/Components/pictogram.html.twig", 167)->unwrap()->yield(CoreExtension::merge($context, ["pictogram" => "text--input", "size" => "80"]));
                    // line 171
                    yield "                </div>

                ";
                    // line 173
                    yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-item-row.html.twig", ["type" => "default", "eyebrow" => "mautic.form.list.eyebrow", "heading" => "mautic.form.list.heading", "copy" => "mautic.form.list.copy"]);
                    // line 178
                    yield "
                
                ";
                    // line 180
                    $context["formFeaturesContainer"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                        // line 181
                        yield "                <div class=\"row\">
                    <div class=\"col-sm-6 col-xs-12\">
                        ";
                        // line 183
                        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-item.html.twig", ["type" => "pictogram", "pictogram" => "select--range", "heading" => "mautic.form.list.feature1.heading", "copy" => "mautic.form.list.feature1.copy"]);
                        // line 188
                        yield "
                    </div>
                    <div class=\"col-sm-6 col-xs-12\">
                        ";
                        // line 191
                        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-item.html.twig", ["type" => "pictogram", "pictogram" => "event-driven", "heading" => "mautic.form.list.feature2.heading", "copy" => "mautic.form.list.feature2.copy"]);
                        // line 196
                        yield "
                    </div>
                </div>
                ";
                        yield from [];
                    })())) ? '' : new Markup($tmp, $this->env->getCharset());
                    // line 200
                    yield "
                ";
                    // line 201
                    yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-group.html.twig", ["heading" => "mautic.form.list.capabilities.heading", "childContainer" =>                     // line 203
(isset($context["formFeaturesContainer"]) || array_key_exists("formFeaturesContainer", $context) ? $context["formFeaturesContainer"] : (function () { throw new RuntimeError('Variable "formFeaturesContainer" does not exist.', 203, $this->source); })())]);
                    // line 204
                    yield "

                ";
                    // line 206
                    $context["formUsesContainer"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                        // line 207
                        yield "                <div class=\"type-body-02 mb-32\">
                    ";
                        // line 208
                        yield from $this->load("@MauticCore/Components/list--styled.html.twig", 208)->unwrap()->yield(CoreExtension::merge($context, ["type" => "unordered", "style" => "checkmark", "items" => ["mautic.form.list.use1", "mautic.form.list.use2", "mautic.form.list.use3", "mautic.form.list.use4", "mautic.form.list.use5"]]));
                        // line 219
                        yield "                </div>
                ";
                        yield from [];
                    })())) ? '' : new Markup($tmp, $this->env->getCharset());
                    // line 221
                    yield "                
                ";
                    // line 222
                    yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-group.html.twig", ["heading" => "mautic.form.list.uses.heading", "childContainer" =>                     // line 224
(isset($context["formUsesContainer"]) || array_key_exists("formUsesContainer", $context) ? $context["formUsesContainer"] : (function () { throw new RuntimeError('Variable "formUsesContainer" does not exist.', 224, $this->source); })())]);
                    // line 225
                    yield "
                ";
                    yield from [];
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
                // line 227
                yield "                
                ";
                // line 228
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-block.html.twig", ["heading" => "mautic.form.list.block.heading", "subheading" => "mautic.form.list.block.subheading", "childContainer" =>                 // line 231
(isset($context["childContainer"]) || array_key_exists("childContainer", $context) ? $context["childContainer"] : (function () { throw new RuntimeError('Variable "childContainer" does not exist.', 231, $this->source); })())]);
                // line 232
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
        return "@MauticForm/Form/_list.html.twig";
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
        return array (  350 => 232,  348 => 231,  347 => 228,  344 => 227,  339 => 225,  337 => 224,  336 => 222,  333 => 221,  328 => 219,  326 => 208,  323 => 207,  321 => 206,  317 => 204,  315 => 203,  314 => 201,  311 => 200,  304 => 196,  302 => 191,  297 => 188,  295 => 183,  291 => 181,  289 => 180,  285 => 178,  283 => 173,  279 => 171,  277 => 167,  274 => 166,  272 => 165,  269 => 164,  263 => 162,  260 => 161,  254 => 157,  252 => 154,  251 => 153,  250 => 152,  249 => 151,  244 => 148,  227 => 145,  223 => 144,  217 => 143,  211 => 142,  207 => 140,  205 => 139,  198 => 138,  194 => 136,  188 => 134,  182 => 132,  180 => 131,  174 => 128,  169 => 125,  167 => 124,  166 => 123,  161 => 121,  157 => 120,  152 => 118,  148 => 117,  144 => 116,  138 => 112,  136 => 106,  135 => 98,  134 => 90,  133 => 89,  132 => 88,  131 => 86,  130 => 85,  126 => 83,  123 => 82,  106 => 81,  100 => 77,  98 => 72,  94 => 70,  92 => 65,  88 => 63,  86 => 57,  82 => 55,  80 => 50,  76 => 48,  74 => 43,  70 => 41,  68 => 36,  64 => 34,  62 => 29,  58 => 27,  56 => 22,  52 => 20,  50 => 17,  44 => 13,  42 => 12,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticForm/Form/_list.html.twig", "/var/www/html/mautic/app/bundles/FormBundle/Resources/views/Form/_list.html.twig");
    }
}
