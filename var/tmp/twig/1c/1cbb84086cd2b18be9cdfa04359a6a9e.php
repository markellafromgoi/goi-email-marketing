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

/* @MauticLead/Field/list.html.twig */
class __TwigTemplate_40ce53eed1641ea0416f7690b58c7d04 extends Template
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
        // line 19
        return $this->load((((($tmp = (isset($context["isIndex"]) || array_key_exists("isIndex", $context) ? $context["isIndex"] : (function () { throw new RuntimeError('Variable "isIndex" does not exist.', 19, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("@MauticCore/Default/content.html.twig") : ("@MauticCore/Default/raw_output.html.twig")), 19);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 17
        $context["isIndex"] = ((("index" == (isset($context["tmpl"]) || array_key_exists("tmpl", $context) ? $context["tmpl"] : (function () { throw new RuntimeError('Variable "tmpl" does not exist.', 17, $this->source); })()))) ? (true) : (false));
        // line 18
        $context["tmpl"] = "list";
        // line 19
        yield from $this->getParent($context)->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 21
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_mauticContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "leadfield";
        yield from [];
    }

    // line 23
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_headerTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.field.header.index"), "html", null, true);
        yield from [];
    }

    // line 25
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 26
        yield "  ";
        if ((($tmp = (isset($context["isIndex"]) || array_key_exists("isIndex", $context) ? $context["isIndex"] : (function () { throw new RuntimeError('Variable "isIndex" does not exist.', 26, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 27
            yield "    <div id=\"page-list-wrapper\" class=\"panel panel-default\">
        ";
            // line 28
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/list_toolbar.html.twig", ["searchValue" =>             // line 29
(isset($context["searchValue"]) || array_key_exists("searchValue", $context) ? $context["searchValue"] : (function () { throw new RuntimeError('Variable "searchValue" does not exist.', 29, $this->source); })()), "action" =>             // line 30
(isset($context["currentRoute"]) || array_key_exists("currentRoute", $context) ? $context["currentRoute"] : (function () { throw new RuntimeError('Variable "currentRoute" does not exist.', 30, $this->source); })()), "page_actions" => ["templateButtons" => ["new" => true], "routeBase" => "contactfield", "langVar" => "lead.field"], "bulk_actions" => ["langVar" => "lead.field", "routeBase" => "contactfield", "templateButtons" => ["delete" => CoreExtension::getAttribute($this->env, $this->source,             // line 42
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 42, $this->source); })()), "lead:fields:full", [], "array", false, false, false, 42)]]]);
            // line 45
            yield "
        <div class=\"page-list\">
  ";
        }
        // line 48
        yield "
  ";
        // line 49
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 49, $this->source); })())) > 0)) {
            // line 50
            yield "      <div class=\"table-responsive\">
          <table class=\"table table-hover leadfield-list\" id=\"leadFieldTable\" class=\"overflow:auto\">
              <thead>
              <tr>
                  <th class=\"col-leadfield-orderhandle\"></th>
                  ";
            // line 55
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["checkall" => "true", "target" => "#leadFieldTable"]);
            // line 58
            yield "
                  ";
            // line 59
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "leadfield", "orderBy" => "f.label", "text" => "mautic.lead.field.label", "class" => "col-leadfield-label"]);
            // line 64
            yield "
                  ";
            // line 65
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "leadfield", "orderBy" => "f.alias", "text" => "mautic.core.alias", "class" => "visible-md visible-lg col-leadfield-alias"]);
            // line 70
            yield "
                  ";
            // line 71
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "leadfield", "orderBy" => "f.object", "text" => "mautic.lead.field.object", "class" => "visible-md visible-lg col-leadfield-group"]);
            // line 76
            yield "
                  ";
            // line 77
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "leadfield", "orderBy" => "f.group", "text" => "mautic.lead.field.group", "class" => "visible-md visible-lg col-leadfield-group"]);
            // line 82
            yield "
                  ";
            // line 83
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "leadfield", "orderBy" => "f.type", "text" => "mautic.lead.field.type", "class" => "col-leadfield-type"]);
            // line 88
            yield "
                  ";
            // line 89
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "leadfield", "orderBy" => "f.id", "text" => "mautic.core.id", "class" => "visible-md visible-lg col-leadfield-id"]);
            // line 94
            yield "
                   <th class=\"visible-sm visible-md visible-lg col-leadfield-statusicons\"></th>
              </tr>
              </thead>
              <tbody>
              ";
            // line 99
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 99, $this->source); })()));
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
                // line 100
                yield "                  <tr id=\"field_";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 100), "html", null, true);
                yield "\">
                      <td><i class=\"ri-xl ri-draggable text-secondary\"></i></td>
                      <td>
                          ";
                // line 103
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/list_actions.html.twig", ["item" =>                 // line 104
$context["item"], "templateButtons" => ["edit" => (((($tmp = CoreExtension::getAttribute($this->env, $this->source,                 // line 106
$context["item"], "getColumnIsNotRemoved", [], "method", false, false, false, 106)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (false) : (CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 106, $this->source); })()), "lead:fields:full", [], "array", false, false, false, 106))), "clone" => (((($tmp = CoreExtension::getAttribute($this->env, $this->source,                 // line 107
$context["item"], "getColumnIsNotRemoved", [], "method", false, false, false, 107)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (false) : (CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 107, $this->source); })()), "lead:fields:full", [], "array", false, false, false, 107))), "delete" => (((CoreExtension::getAttribute($this->env, $this->source,                 // line 108
$context["item"], "isFixed", [], "any", false, false, false, 108) || CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getColumnIsNotRemoved", [], "method", false, false, false, 108))) ? (false) : (CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 108, $this->source); })()), "lead:fields:full", [], "array", false, false, false, 108)))], "routeBase" => "contactfield", "langVar" => "lead.field", "pull" => "left"]);
                // line 113
                yield "
                      </td>
                      <td>
                      <span class=\"ellipsis\">
                          ";
                // line 117
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/publishstatus_icon.html.twig", ["item" =>                 // line 118
$context["item"], "model" => "lead.field", "disableToggle" => CoreExtension::getAttribute($this->env, $this->source,                 // line 120
$context["item"], "disablePublishChange", [], "any", false, false, false, 120), "aditionalLabel" => ((((($tmp = CoreExtension::getAttribute($this->env, $this->source,                 // line 121
$context["item"], "columnIsNotCreated", [], "any", false, false, false, 121)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.field.being_created_in_background")) : ("")) . (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getColumnIsNotRemoved", [], "method", false, false, false, 121)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.field.being_removed_in_background")) : ("")))]);
                // line 122
                yield "
                          <a href=\"";
                // line 123
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contactfield_action", ["objectAction" => "edit", "objectId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 123)]), "html", null, true);
                yield "\" data-toggle=\"ajax\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "label", [], "any", false, false, false, 123), "html", null, true);
                yield "</a>
                          ";
                // line 124
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("lead.field.name", $context);
                yield "
                      </span>
                      </td>
                      <td class=\"visible-md visible-lg\">
                          ";
                // line 128
                $context["tokenText"] = (((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "object", [], "any", false, false, false, 128) == "user")) ? ((("{ownerfield=" . CoreExtension::getAttribute($this->env, $this->source, $context["item"], "alias", [], "any", false, false, false, 128)) . "}")) : ((("{contactfield=" . CoreExtension::getAttribute($this->env, $this->source, $context["item"], "alias", [], "any", false, false, false, 128)) . "}")));
                // line 129
                yield "                          ";
                yield from $this->load("@MauticCore/Components/code-snippet.html.twig", 129)->unwrap()->yield(CoreExtension::merge($context, ["variant" => "inline", "innerText" =>                 // line 131
(isset($context["tokenText"]) || array_key_exists("tokenText", $context) ? $context["tokenText"] : (function () { throw new RuntimeError('Variable "tokenText" does not exist.', 131, $this->source); })()), "copyText" =>                 // line 132
(isset($context["tokenText"]) || array_key_exists("tokenText", $context) ? $context["tokenText"] : (function () { throw new RuntimeError('Variable "tokenText" does not exist.', 132, $this->source); })()), "copyButtonDescription" => "mautic.lead.field.copy_token"]));
                // line 135
                yield "                      </td>
                      <td class=\"visible-md visible-lg\">";
                // line 136
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(((("mautic." . CoreExtension::getAttribute($this->env, $this->source, $context["item"], "object", [], "any", false, false, false, 136)) . ".") . CoreExtension::getAttribute($this->env, $this->source, $context["item"], "object", [], "any", false, false, false, 136))), "html", null, true);
                yield "</td>
                      <td class=\"visible-md visible-lg\">";
                // line 137
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(("mautic.lead.field.group." . CoreExtension::getAttribute($this->env, $this->source, $context["item"], "group", [], "any", false, false, false, 137))), "html", null, true);
                yield "</td>
                      <td>";
                // line 138
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\TranslatorExtension']->translatorConditional(("mautic.core.type." . CoreExtension::getAttribute($this->env, $this->source, $context["item"], "type", [], "any", false, false, false, 138)), ("mautic.lead.field.type." . CoreExtension::getAttribute($this->env, $this->source, $context["item"], "type", [], "any", false, false, false, 138))), "html", null, true);
                yield "</td>
                      <td class=\"visible-md visible-lg\">";
                // line 139
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 139), "html", null, true);
                yield "</td>
                      <td class=\"visible-sm visible-md visible-lg\">
                          ";
                // line 141
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "isRequired", [], "any", false, false, false, 141)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 142
                    yield "                              <i class=\"ri-asterisk\" data-toggle=\"tooltip\" data-placement=\"left\" title=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.field.tooltip.required"), "html", null, true);
                    yield "\"></i>
                          ";
                }
                // line 144
                yield "                          ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "isVisible", [], "any", false, false, false, 144)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 145
                    yield "                              <i class=\"ri-eye-line-slash\" data-toggle=\"tooltip\" data-placement=\"left\" title=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.field.tooltip.invisible"), "html", null, true);
                    yield "\"></i>
                          ";
                }
                // line 147
                yield "                          ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "isFixed", [], "any", false, false, false, 147)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 148
                    yield "                              <i class=\"ri-lock-fill\" data-toggle=\"tooltip\" data-placement=\"left\" title=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.field.tooltip.fixed"), "html", null, true);
                    yield "\"></i>
                          ";
                }
                // line 150
                yield "                          ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "isListable", [], "any", false, false, false, 150)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 151
                    yield "                              <i class=\"ri-list-check \" data-toggle=\"tooltip\" data-placement=\"left\" title=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.field.tooltip.listable"), "html", null, true);
                    yield "\"></i>
                          ";
                }
                // line 153
                yield "                          ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "isPubliclyUpdatable", [], "any", false, false, false, 153)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 154
                    yield "                              <i class=\"ri-earth-line text-danger \" data-toggle=\"tooltip\" data-placement=\"left\" title=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.field.tooltip.public"), "html", null, true);
                    yield "\"></i>
                          ";
                }
                // line 156
                yield "                          ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "isUniqueIdentifer", [], "any", false, false, false, 156)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 157
                    yield "                              <i class=\"ri-key-2-line \" data-toggle=\"tooltip\" data-placement=\"left\" title=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.field.tooltip.isuniqueidentifer"), "html", null, true);
                    yield "\"></i>
                          ";
                }
                // line 159
                yield "                          ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "isIsIndex", [], "any", false, false, false, 159)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 160
                    yield "                              <i class=\"ri-menu-search-line \" data-toggle=\"tooltip\" data-placement=\"left\" title=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.field.tooltip.isindex"), "html", null, true);
                    yield "\"></i>
                          ";
                }
                // line 162
                yield "                      </td>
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
            // line 165
            yield "              </tbody>
          </table>
      </div>
      <div class=\"panel-footer\">
          ";
            // line 169
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/pagination.html.twig", ["totalItems" =>             // line 170
(isset($context["totalItems"]) || array_key_exists("totalItems", $context) ? $context["totalItems"] : (function () { throw new RuntimeError('Variable "totalItems" does not exist.', 170, $this->source); })()), "page" =>             // line 171
(isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 171, $this->source); })()), "limit" =>             // line 172
(isset($context["limit"]) || array_key_exists("limit", $context) ? $context["limit"] : (function () { throw new RuntimeError('Variable "limit" does not exist.', 172, $this->source); })()), "baseUrl" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contactfield_index"), "sessionVar" => "leadfield"]);
            // line 175
            yield "
      </div>
  ";
        } else {
            // line 178
            yield "      ";
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/noresults.html.twig");
            yield "
  ";
        }
        // line 180
        yield "
  ";
        // line 181
        if ((($tmp = (isset($context["isIndex"]) || array_key_exists("isIndex", $context) ? $context["isIndex"] : (function () { throw new RuntimeError('Variable "isIndex" does not exist.', 181, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 182
            yield "        </div>
    </div>
  ";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticLead/Field/list.html.twig";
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
        return array (  342 => 182,  340 => 181,  337 => 180,  331 => 178,  326 => 175,  324 => 172,  323 => 171,  322 => 170,  321 => 169,  315 => 165,  299 => 162,  293 => 160,  290 => 159,  284 => 157,  281 => 156,  275 => 154,  272 => 153,  266 => 151,  263 => 150,  257 => 148,  254 => 147,  248 => 145,  245 => 144,  239 => 142,  237 => 141,  232 => 139,  228 => 138,  224 => 137,  220 => 136,  217 => 135,  215 => 132,  214 => 131,  212 => 129,  210 => 128,  203 => 124,  197 => 123,  194 => 122,  192 => 121,  191 => 120,  190 => 118,  189 => 117,  183 => 113,  181 => 108,  180 => 107,  179 => 106,  178 => 104,  177 => 103,  170 => 100,  153 => 99,  146 => 94,  144 => 89,  141 => 88,  139 => 83,  136 => 82,  134 => 77,  131 => 76,  129 => 71,  126 => 70,  124 => 65,  121 => 64,  119 => 59,  116 => 58,  114 => 55,  107 => 50,  105 => 49,  102 => 48,  97 => 45,  95 => 42,  94 => 30,  93 => 29,  92 => 28,  89 => 27,  86 => 26,  79 => 25,  68 => 23,  57 => 21,  53 => 19,  51 => 18,  49 => 17,  42 => 19,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticLead/Field/list.html.twig", "/var/www/html/mautic/app/bundles/LeadBundle/Resources/views/Field/list.html.twig");
    }
}
