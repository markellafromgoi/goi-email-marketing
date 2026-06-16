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

/* @MauticProject/Project/list.html.twig */
class __TwigTemplate_94b05402d22af4365a03ecfff6c1e94f extends Template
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
        $context["isIndex"] = ("index" == (isset($context["tmpl"]) || array_key_exists("tmpl", $context) ? $context["tmpl"] : (function () { throw new RuntimeError('Variable "tmpl" does not exist.', 1, $this->source); })()));
        // line 2
        $context["tmpl"] = "list";
        // line 3
        yield from $this->getParent($context)->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_mauticContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "projects";
        yield from [];
    }

    // line 7
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_headerTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("project.menu.index"), "html", null, true);
        yield from [];
    }

    // line 9
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 10
        if ((($tmp = (isset($context["isIndex"]) || array_key_exists("isIndex", $context) ? $context["isIndex"] : (function () { throw new RuntimeError('Variable "isIndex" does not exist.', 10, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 11
            yield "<div id=\"page-list-wrapper\" class=\"";
            if (((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 11, $this->source); })())) > 0) ||  !Twig\Extension\CoreExtension::testEmpty((isset($context["searchValue"]) || array_key_exists("searchValue", $context) ? $context["searchValue"] : (function () { throw new RuntimeError('Variable "searchValue" does not exist.', 11, $this->source); })())))) {
                yield "panel ";
            }
            yield " panel-default\">
    ";
            // line 12
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/list_toolbar.html.twig", ["searchValue" =>             // line 13
(isset($context["searchValue"]) || array_key_exists("searchValue", $context) ? $context["searchValue"] : (function () { throw new RuntimeError('Variable "searchValue" does not exist.', 13, $this->source); })()), "action" =>             // line 14
(isset($context["currentRoute"]) || array_key_exists("currentRoute", $context) ? $context["currentRoute"] : (function () { throw new RuntimeError('Variable "currentRoute" does not exist.', 14, $this->source); })()), "page_actions" => ["templateButtons" => ["new" => CoreExtension::getAttribute($this->env, $this->source,             // line 17
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 17, $this->source); })()), "project:project:create", [], "array", false, false, false, 17)], "routeBase" => "project", "langVar" => "project.list"], "bulk_actions" => ["routeBase" => "project", "templateButtons" => ["delete" => CoreExtension::getAttribute($this->env, $this->source,             // line 25
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 25, $this->source); })()), "project:project:delete", [], "array", false, false, false, 25)]], "quickFilters" => [["search" => "mautic.core.searchcommand.ismine", "label" => "mautic.core.searchcommand.ismine.label", "tooltip" => "mautic.core.searchcommand.ismine.description", "icon" => "ri-user-line"]]]);
            // line 36
            yield "
    <div class=\"page-list\">
";
        }
        // line 39
        yield "


    ";
        // line 42
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 42, $this->source); })())) > 0)) {
            // line 43
            yield "        <div class=\"table-responsive\">
            <table class=\"table table-hover\" id=\"projectsTable\">
                <thead>
                <tr>
                    ";
            // line 47
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["checkall" => true, "target" => "#projectsTable", "langVar" => "project.project", "routeBase" => "project", "templateButtons" => ["delete" => CoreExtension::getAttribute($this->env, $this->source,             // line 53
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 53, $this->source); })()), "project:project:delete", [], "array", false, false, false, 53)]]);
            // line 55
            yield "

                    ";
            // line 57
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "projects", "orderBy" => "p.name", "text" => "mautic.core.name", "class" => "col-project-name"]);
            // line 62
            yield "

                    <th class=\"visible-md visible-lg col-project-entities-count\">
                        ";
            // line 65
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.project.list.thead.project.count"), "html", null, true);
            yield "
                    </th>

                    ";
            // line 68
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "projects", "orderBy" => "p.dateAdded", "text" => "mautic.core.date.added", "class" => "col-project-date-added"]);
            // line 73
            yield "

                    ";
            // line 75
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "projects", "orderBy" => "p.dateModified", "text" => "mautic.core.date.modified", "class" => "col-project-date-modified"]);
            // line 80
            yield "

                    ";
            // line 82
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "projects", "orderBy" => "p.id", "text" => "mautic.core.id", "class" => "visible-md visible-lg col-project-id"]);
            // line 87
            yield "
                </tr>
                </thead>
                <tbody>
                ";
            // line 91
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 91, $this->source); })()));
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
                // line 92
                yield "                    <tr>
                        <td>
                            ";
                // line 94
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/list_actions.html.twig", ["item" =>                 // line 95
$context["item"], "templateButtons" => ["edit" => CoreExtension::getAttribute($this->env, $this->source,                 // line 97
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 97, $this->source); })()), "project:project:edit", [], "array", false, false, false, 97), "delete" => CoreExtension::getAttribute($this->env, $this->source,                 // line 98
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 98, $this->source); })()), "project:project:delete", [], "array", false, false, false, 98)], "routeBase" => "project", "langVar" => "project", "nameGetter" => "getName"]);
                // line 103
                yield "
                        </td>
                        <td>
                            <div>
                                ";
                // line 107
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 107, $this->source); })()), "project:project:edit", [], "array", false, false, false, 107)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 108
                    yield "                                    <a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_project_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getId", [], "method", false, false, false, 108)]), "html", null, true);
                    yield "\" data-toggle=\"ajax\">
                                        ";
                    // line 109
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getName", [], "method", false, false, false, 109));
                    yield "
                                    </a>
                                ";
                } else {
                    // line 112
                    yield "                                    ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getName", [], "method", false, false, false, 112), "html", null, true);
                    yield "
                                ";
                }
                // line 114
                yield "                            </div>
                            ";
                // line 115
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDescription", [], "method", false, false, false, 115)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 116
                    yield "                                <div class=\"text-muted mt-4\">
                                    <small>";
                    // line 117
                    yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDescription", [], "method", false, false, false, 117));
                    yield "</small>
                                </div>
                            ";
                }
                // line 120
                yield "                        </td>
                        <td class=\"visible-md visible-lg\">
                            <a href=\"";
                // line 122
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_project_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getId", [], "method", false, false, false, 122)]), "html", null, true);
                yield "\" data-toggle=\"ajax\" data-menu-link=\"mautic_project_index\" size=\"sm\" class=\"label label-gray\" ";
                if ((0 == ((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "entitiesCount", [], "any", true, true, false, 122)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "entitiesCount", [], "any", false, false, false, 122), 0)) : (0)))) {
                    yield "disabled=\"disabled\"";
                }
                yield ">";
                // line 123
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.project.entity.count", ["%count%" => ((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "entitiesCount", [], "any", true, true, false, 123)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "entitiesCount", [], "any", false, false, false, 123), 0)) : (0))]), "html", null, true);
                // line 124
                yield "</a>
                        </td>
                        <td>
                            <abbr title=\"";
                // line 127
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toFull(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDateAdded", [], "any", false, false, false, 127));
                yield "\">
                                ";
                // line 128
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toText(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDateAdded", [], "any", false, false, false, 128));
                yield "
                            </abbr>
                        </td>
                        <td>
                            <abbr title=\"";
                // line 132
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toFull(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDateModified", [], "any", false, false, false, 132));
                yield "\">
                                ";
                // line 133
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toText(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDateModified", [], "any", false, false, false, 133));
                yield "
                            </abbr>
                        </td>
                        <td class=\"visible-md visible-lg\">";
                // line 136
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getId", [], "method", false, false, false, 136), "html", null, true);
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
            // line 139
            yield "                </tbody>
            </table>
            <div class=\"panel-footer\">
                ";
            // line 142
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/pagination.html.twig", ["totalItems" => Twig\Extension\CoreExtension::length($this->env->getCharset(),             // line 143
(isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 143, $this->source); })())), "page" =>             // line 144
(isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 144, $this->source); })()), "limit" =>             // line 145
(isset($context["limit"]) || array_key_exists("limit", $context) ? $context["limit"] : (function () { throw new RuntimeError('Variable "limit" does not exist.', 145, $this->source); })()), "baseUrl" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_project_index"), "sessionVar" => "project"]);
            // line 148
            yield "
            </div>
        </div>
    ";
        } else {
            // line 152
            yield "        ";
            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty((isset($context["searchValue"]) || array_key_exists("searchValue", $context) ? $context["searchValue"] : (function () { throw new RuntimeError('Variable "searchValue" does not exist.', 152, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 153
                yield "            ";
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/noresults.html.twig");
                yield "
        ";
            } else {
                // line 155
                yield "            <div class=\"mt-80 col-md-offset-2 col-lg-offset-3 col-md-8 col-lg-5 height-auto\">
                ";
                // line 156
                $context["childContainer"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    // line 157
                    yield "                    <div class=\"mt-32 mb-md\">
                        ";
                    // line 158
                    yield from $this->load("@MauticCore/Components/pictogram.html.twig", 158)->unwrap()->yield(CoreExtension::merge($context, ["pictogram" => "asset-management", "size" => "80"]));
                    // line 162
                    yield "                    </div>
                ";
                    yield from [];
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
                // line 164
                yield "                ";
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-block.html.twig", ["heading" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.project.contentblock.heading"), "subheading" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.project.contentblock.subheading"), "copy" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.project.contentblock.copy"), "childContainer" =>                 // line 168
(isset($context["childContainer"]) || array_key_exists("childContainer", $context) ? $context["childContainer"] : (function () { throw new RuntimeError('Variable "childContainer" does not exist.', 168, $this->source); })())]);
                // line 169
                yield "
            </div>
        ";
            }
            // line 172
            yield "    ";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticProject/Project/list.html.twig";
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
        return array (  329 => 172,  324 => 169,  322 => 168,  320 => 164,  315 => 162,  313 => 158,  310 => 157,  308 => 156,  305 => 155,  299 => 153,  296 => 152,  290 => 148,  288 => 145,  287 => 144,  286 => 143,  285 => 142,  280 => 139,  263 => 136,  257 => 133,  253 => 132,  246 => 128,  242 => 127,  237 => 124,  235 => 123,  228 => 122,  224 => 120,  218 => 117,  215 => 116,  213 => 115,  210 => 114,  204 => 112,  198 => 109,  193 => 108,  191 => 107,  185 => 103,  183 => 98,  182 => 97,  181 => 95,  180 => 94,  176 => 92,  159 => 91,  153 => 87,  151 => 82,  147 => 80,  145 => 75,  141 => 73,  139 => 68,  133 => 65,  128 => 62,  126 => 57,  122 => 55,  120 => 53,  119 => 47,  113 => 43,  111 => 42,  106 => 39,  101 => 36,  99 => 25,  98 => 17,  97 => 14,  96 => 13,  95 => 12,  88 => 11,  86 => 10,  79 => 9,  68 => 7,  57 => 5,  53 => 3,  51 => 2,  49 => 1,  42 => 3,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticProject/Project/list.html.twig", "/var/www/html/mautic/app/bundles/ProjectBundle/Resources/views/Project/list.html.twig");
    }
}
