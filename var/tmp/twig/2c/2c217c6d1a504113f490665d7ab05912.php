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

/* @MauticLead/Lead/_list.html.twig */
class __TwigTemplate_a83972a916c6259224fdba693fd6f3a9 extends Template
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
        <table class=\"table table-hover\" id=\"leadTable\">
            <thead>
                <tr>
                    ";
            // line 6
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["checkall" => "true", "target" => "#leadTable"]);
            // line 9
            yield "

                    ";
            // line 11
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["columns"]) || array_key_exists("columns", $context) ? $context["columns"] : (function () { throw new RuntimeError('Variable "columns" does not exist.', 11, $this->source); })()));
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
            foreach ($context['_seq'] as $context["column"] => $context["label"]) {
                // line 12
                yield "                        ";
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, [(("@MauticLead/Lead/_list_header_" . $context["column"]) . ".html.twig"), "@MauticLead/Lead/_list_header_default.html.twig"], ["label" =>                 // line 13
$context["label"], "column" =>                 // line 14
$context["column"], "class" => ((CoreExtension::inFilter(                // line 15
$context["column"], Twig\Extension\CoreExtension::keys((isset($context["columns"]) || array_key_exists("columns", $context) ? $context["columns"] : (function () { throw new RuntimeError('Variable "columns" does not exist.', 15, $this->source); })())))) ? ("hidden-xs") : (""))]);
                // line 16
                yield "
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
            unset($context['_seq'], $context['column'], $context['label'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 18
            yield "                </tr>
            </thead>
            <tbody>
                ";
            // line 21
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticLead/Lead/_list_rows.html.twig", ["items" =>             // line 22
(isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 22, $this->source); })()), "columns" =>             // line 23
(isset($context["columns"]) || array_key_exists("columns", $context) ? $context["columns"] : (function () { throw new RuntimeError('Variable "columns" does not exist.', 23, $this->source); })()), "security" =>             // line 24
(isset($context["security"]) || array_key_exists("security", $context) ? $context["security"] : (function () { throw new RuntimeError('Variable "security" does not exist.', 24, $this->source); })()), "currentList" =>             // line 25
(isset($context["currentList"]) || array_key_exists("currentList", $context) ? $context["currentList"] : (function () { throw new RuntimeError('Variable "currentList" does not exist.', 25, $this->source); })()), "permissions" =>             // line 26
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 26, $this->source); })()), "noContactList" =>             // line 27
(isset($context["noContactList"]) || array_key_exists("noContactList", $context) ? $context["noContactList"] : (function () { throw new RuntimeError('Variable "noContactList" does not exist.', 27, $this->source); })())]);
            // line 28
            yield "
            </tbody>
        </table>
    </div>
    <div class=\"panel-footer\">
        ";
            // line 33
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/pagination.html.twig", ["totalItems" =>             // line 34
(isset($context["totalItems"]) || array_key_exists("totalItems", $context) ? $context["totalItems"] : (function () { throw new RuntimeError('Variable "totalItems" does not exist.', 34, $this->source); })()), "page" =>             // line 35
(isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 35, $this->source); })()), "limit" =>             // line 36
(isset($context["limit"]) || array_key_exists("limit", $context) ? $context["limit"] : (function () { throw new RuntimeError('Variable "limit" does not exist.', 36, $this->source); })()), "menuLinkId" => "mautic_contact_index", "baseUrl" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contact_index"), "tmpl" =>             // line 39
(isset($context["indexMode"]) || array_key_exists("indexMode", $context) ? $context["indexMode"] : (function () { throw new RuntimeError('Variable "indexMode" does not exist.', 39, $this->source); })()), "sessionVar" => "lead"]);
            // line 41
            yield "
    </div>
";
        } else {
            // line 44
            yield "    ";
            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty((isset($context["searchValue"]) || array_key_exists("searchValue", $context) ? $context["searchValue"] : (function () { throw new RuntimeError('Variable "searchValue" does not exist.', 44, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 45
                yield "    ";
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/noresults.html.twig");
                yield "
    ";
            } else {
                // line 47
                yield "    <div class=\"mt-80 col-md-offset-2 col-lg-offset-3 col-md-8 col-lg-5 height-auto\">
        ";
                // line 48
                $context["childContainer"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    // line 49
                    yield "            <div class=\"mb-md\">
                ";
                    // line 50
                    yield from $this->load("@MauticCore/Components/pictogram.html.twig", 50)->unwrap()->yield(CoreExtension::merge($context, ["pictogram" => "user--analytics", "size" => "80"]));
                    // line 54
                    yield "            </div>

            ";
                    // line 56
                    yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-item-row.html.twig", ["type" => "default", "eyebrow" => "mautic.lead.list.eyebrow", "heading" => "mautic.lead.list.heading", "copy" => "mautic.lead.list.copy"]);
                    // line 61
                    yield "
            
            ";
                    // line 63
                    $context["formFeaturesContainer"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                        // line 64
                        yield "            <div class=\"row\">
                <div class=\"col-sm-6 col-xs-12\">
                    ";
                        // line 66
                        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-item.html.twig", ["type" => "pictogram", "heading" => "mautic.lead.list.anonymous.heading", "pictogram" => "anonymous--users", "copy" => "mautic.lead.list.anonymous.copy"]);
                        // line 71
                        yield "
                </div>
                <div class=\"col-sm-6 col-xs-12\">
                    ";
                        // line 74
                        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-item.html.twig", ["type" => "pictogram", "heading" => "mautic.lead.list.known.heading", "pictogram" => "id--badge", "copy" => "mautic.lead.list.known.copy"]);
                        // line 79
                        yield "
                </div>
            </div>


            ";
                        yield from [];
                    })())) ? '' : new Markup($tmp, $this->env->getCharset());
                    // line 85
                    yield "
            ";
                    // line 86
                    yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-group.html.twig", ["heading" => "mautic.lead.list.types.heading", "childContainer" =>                     // line 88
(isset($context["formFeaturesContainer"]) || array_key_exists("formFeaturesContainer", $context) ? $context["formFeaturesContainer"] : (function () { throw new RuntimeError('Variable "formFeaturesContainer" does not exist.', 88, $this->source); })())]);
                    // line 89
                    yield "
            ";
                    yield from [];
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
                // line 91
                yield "            
            ";
                // line 92
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-block.html.twig", ["heading" => "mautic.lead.list.block.heading", "subheading" => "mautic.lead.list.block.subheading", "copy" => "mautic.lead.list.block.copy", "childContainer" =>                 // line 96
(isset($context["childContainer"]) || array_key_exists("childContainer", $context) ? $context["childContainer"] : (function () { throw new RuntimeError('Variable "childContainer" does not exist.', 96, $this->source); })()), "cta" => (((($tmp = CoreExtension::getAttribute($this->env, $this->source,                 // line 97
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 97, $this->source); })()), "lead:leads:create", [], "array", false, false, false, 97)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (["label" => "mautic.lead.action.add", "link" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_import_action", ["object" => "contacts", "objectAction" => "new"]), "attributes" => ["data-toggle" => "ajax"]]) : (null))]);
                // line 102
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
        return "@MauticLead/Lead/_list.html.twig";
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
        return array (  196 => 102,  194 => 97,  193 => 96,  192 => 92,  189 => 91,  184 => 89,  182 => 88,  181 => 86,  178 => 85,  169 => 79,  167 => 74,  162 => 71,  160 => 66,  156 => 64,  154 => 63,  150 => 61,  148 => 56,  144 => 54,  142 => 50,  139 => 49,  137 => 48,  134 => 47,  128 => 45,  125 => 44,  120 => 41,  118 => 39,  117 => 36,  116 => 35,  115 => 34,  114 => 33,  107 => 28,  105 => 27,  104 => 26,  103 => 25,  102 => 24,  101 => 23,  100 => 22,  99 => 21,  94 => 18,  79 => 16,  77 => 15,  76 => 14,  75 => 13,  73 => 12,  56 => 11,  52 => 9,  50 => 6,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticLead/Lead/_list.html.twig", "/var/www/html/mautic/app/bundles/LeadBundle/Resources/views/Lead/_list.html.twig");
    }
}
