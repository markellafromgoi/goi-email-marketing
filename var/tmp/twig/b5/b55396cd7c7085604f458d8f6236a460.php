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

/* @MauticTagManager/Tag/list.html.twig */
class __TwigTemplate_e3f70ffca8d40c1b1cfd4dddf5329c10 extends Template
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
            'headerTitle' => [$this, 'block_headerTitle'],
            'mauticContent' => [$this, 'block_mauticContent'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 4
        return $this->load((((($tmp = (isset($context["isIndex"]) || array_key_exists("isIndex", $context) ? $context["isIndex"] : (function () { throw new RuntimeError('Variable "isIndex" does not exist.', 4, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("@MauticCore/Default/content.html.twig") : ("@MauticCore/Default/raw_output.html.twig")), 4);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        $context["isIndex"] = ((((isset($context["tmpl"]) || array_key_exists("tmpl", $context) ? $context["tmpl"] : (function () { throw new RuntimeError('Variable "tmpl" does not exist.', 1, $this->source); })()) == "index")) ? (true) : (false));
        // line 2
        $context["tmpl"] = "list";
        // line 9
        if ((($tmp =  !array_key_exists("nameGetter", $context)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 10
            $context["nameGetter"] = "getTag";
        }
        // line 13
        $context["listCommand"] = $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.tagmanager.tag.searchcommand.list");
        // line 4
        yield from $this->getParent($context)->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_headerTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("mautic.tagmanager.tag.header.index", [], "messages");
        yield from [];
    }

    // line 6
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_mauticContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "tags";
        yield from [];
    }

    // line 15
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 16
        yield "    <div id=\"page-list-wrapper\" class=\"";
        if (((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 16, $this->source); })())) > 0) ||  !Twig\Extension\CoreExtension::testEmpty((isset($context["searchValue"]) || array_key_exists("searchValue", $context) ? $context["searchValue"] : (function () { throw new RuntimeError('Variable "searchValue" does not exist.', 16, $this->source); })())))) {
            yield "panel ";
        }
        yield "panel-default\">";
        // line 17
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/list_toolbar.html.twig", ["searchValue" =>         // line 18
(isset($context["searchValue"]) || array_key_exists("searchValue", $context) ? $context["searchValue"] : (function () { throw new RuntimeError('Variable "searchValue" does not exist.', 18, $this->source); })()), "action" =>         // line 19
(isset($context["currentRoute"]) || array_key_exists("currentRoute", $context) ? $context["currentRoute"] : (function () { throw new RuntimeError('Variable "currentRoute" does not exist.', 19, $this->source); })()), "page_actions" => ["templateButtons" => ["new" => CoreExtension::getAttribute($this->env, $this->source,         // line 22
(isset($context["security"]) || array_key_exists("security", $context) ? $context["security"] : (function () { throw new RuntimeError('Variable "security" does not exist.', 22, $this->source); })()), "isGranted", ["tagManager:tagManager:create"], "method", false, false, false, 22)], "routeBase" => "tagmanager", "langVar" => "tag.list"], "bulk_actions" => ["langVar" => "tagmanager.tag", "routeBase" => "tagmanager", "templateButtons" => ["delete" => CoreExtension::getAttribute($this->env, $this->source,         // line 31
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 31, $this->source); })()), "tagManager:tagManager:delete", [], "array", false, false, false, 31)]]]);
        // line 35
        yield "<div class=\"page-list\">
            ";
        // line 36
        if ((array_key_exists("items", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 36, $this->source); })())))) {
            // line 37
            yield "                <div class=\"table-responsive\">
                    <table class=\"table table-hover\" id=\"tagsTable\">
                        <thead>
                        <tr>
                            ";
            // line 41
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["checkall" => "true", "target" => "#tagsTable"]);
            // line 44
            yield "
                            ";
            // line 45
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "tags", "orderBy" => "lt.tag", "text" => "mautic.core.name", "class" => "col-tag-name"]);
            // line 53
            yield "

                            ";
            // line 55
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "tags", "text" => "mautic.lead.list.thead.leadcount", "class" => "visible-md visible-lg col-tag-leadcount"]);
            // line 62
            yield "

                            ";
            // line 64
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "tags", "orderBy" => "lt.id", "text" => "mautic.core.id", "class" => "visible-md visible-lg col-tag-id"]);
            // line 72
            yield "
                        </tr>
                        </thead>
                        <tbody>
                        ";
            // line 76
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 76, $this->source); })()));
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
                // line 77
                yield "                            <tr>
                                <td>";
                // line 79
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/list_actions.html.twig", ["item" =>                 // line 80
$context["item"], "templateButtons" => ["edit" => CoreExtension::getAttribute($this->env, $this->source,                 // line 82
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 82, $this->source); })()), "tagManager:tagManager:edit", [], "array", false, false, false, 82), "delete" => CoreExtension::getAttribute($this->env, $this->source,                 // line 83
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 83, $this->source); })()), "tagManager:tagManager:delete", [], "array", false, false, false, 83)], "routeBase" => "tagmanager", "langVar" => "tagmanager.tag", "nameGetter" =>                 // line 87
(isset($context["nameGetter"]) || array_key_exists("nameGetter", $context) ? $context["nameGetter"] : (function () { throw new RuntimeError('Variable "nameGetter" does not exist.', 87, $this->source); })()), "custom" => [["attr" => ["data-toggle" => "ajax", "href" => ""], "icon" => "ri-team-line", "label" => "mautic.lead.list.view_contacts"]]]);
                // line 99
                yield "</td>
                                <td>
                                    <div>
                                        ";
                // line 102
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 102, $this->source); })()), "tagManager:tagManager:edit", [], "array", false, false, false, 102)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 103
                    yield "                                            <a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_tagmanager_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source,                     // line 105
$context["item"], "getId", [], "method", false, false, false, 105)]), "html", null, true);
                    // line 106
                    yield "\" data-toggle=\"ajax\">
                                                ";
                    // line 107
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getTag", [], "method", false, false, false, 107), "html", null, true);
                    yield "
                                            </a>
                                        ";
                } else {
                    // line 110
                    yield "                                            ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getTag", [], "method", false, false, false, 110), "html", null, true);
                    yield "
                                        ";
                }
                // line 112
                yield "                                        ";
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("tag.name", $context);
                yield "
                                    </div>
                                    ";
                // line 114
                $context["description"] = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getDescription", [], "method", false, false, false, 114);
                // line 115
                yield "                                    ";
                if ((($tmp = (isset($context["description"]) || array_key_exists("description", $context) ? $context["description"] : (function () { throw new RuntimeError('Variable "description" does not exist.', 115, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 116
                    yield "                                        ";
                    yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/description--inline.html.twig", ["description" =>                     // line 117
(isset($context["description"]) || array_key_exists("description", $context) ? $context["description"] : (function () { throw new RuntimeError('Variable "description" does not exist.', 117, $this->source); })())]);
                    // line 118
                    yield "
                                    ";
                }
                // line 120
                yield "                                </td>
                                <td class=\"visible-md visible-lg\">
                                    <a size=\"sm\" class=\"label label-gray\" href=\"";
                // line 122
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_contact_index", ["search" => ((($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.tagmanager.lead.searchcommand.list") . ":\"") . CoreExtension::getAttribute($this->env, $this->source,                 // line 123
$context["item"], "getTag", [], "method", false, false, false, 123)) . "\"")]), "html", null, true);
                // line 124
                yield "\" data-toggle=\"ajax\"";
                yield (((0 == CoreExtension::getAttribute($this->env, $this->source, (isset($context["tagsCount"]) || array_key_exists("tagsCount", $context) ? $context["tagsCount"] : (function () { throw new RuntimeError('Variable "tagsCount" does not exist.', 124, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getId", [], "method", false, false, false, 124), [], "array", false, false, false, 124))) ? ("disabled=disabled") : (""));
                yield ">";
                // line 125
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.list.viewleads_count", ["%count%" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["tagsCount"]) || array_key_exists("tagsCount", $context) ? $context["tagsCount"] : (function () { throw new RuntimeError('Variable "tagsCount" does not exist.', 125, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getId", [], "method", false, false, false, 125), [], "array", false, false, false, 125)]), "html", null, true);
                // line 126
                yield "</a>
                                </td>
                                <td class=\"visible-md visible-lg\">";
                // line 128
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "getId", [], "method", false, false, false, 128), "html", null, true);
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
            // line 131
            yield "                        </tbody>
                    </table>
                    <div class=\"panel-footer\">";
            // line 134
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/pagination.html.twig", ["totalItems" => Twig\Extension\CoreExtension::length($this->env->getCharset(),             // line 135
(isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 135, $this->source); })())), "page" =>             // line 136
(isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 136, $this->source); })()), "limit" =>             // line 137
(isset($context["limit"]) || array_key_exists("limit", $context) ? $context["limit"] : (function () { throw new RuntimeError('Variable "limit" does not exist.', 137, $this->source); })()), "baseUrl" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_tagmanager_index"), "sessionVar" => "tagmanager"]);
            // line 141
            yield "</div>
                </div>
            ";
        } else {
            // line 144
            yield "                ";
            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty((isset($context["searchValue"]) || array_key_exists("searchValue", $context) ? $context["searchValue"] : (function () { throw new RuntimeError('Variable "searchValue" does not exist.', 144, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 145
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/noresults.html.twig");
            } else {
                // line 147
                yield "                    <div class=\"mt-80 col-md-offset-2 col-lg-offset-3 col-md-8 col-lg-5 height-auto\">
                        ";
                // line 148
                $context["childContainer"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    // line 149
                    yield "                            <div class=\"mt-32 mb-md\">
                                ";
                    // line 150
                    yield from $this->load("@MauticCore/Components/pictogram.html.twig", 150)->unwrap()->yield(CoreExtension::merge($context, ["pictogram" => "tags", "size" => "80"]));
                    // line 154
                    yield "                            </div>
                        ";
                    yield from [];
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
                // line 156
                yield "            
                        ";
                // line 157
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-block.html.twig", ["heading" => "mautic.tagmanager.contentblock.heading", "subheading" => "mautic.tagmanager.contentblock.subheading", "copy" => "mautic.tagmanager.contentblock.copy", "childContainer" =>                 // line 161
(isset($context["childContainer"]) || array_key_exists("childContainer", $context) ? $context["childContainer"] : (function () { throw new RuntimeError('Variable "childContainer" does not exist.', 161, $this->source); })())]);
                // line 162
                yield "
                    </div>
                ";
            }
            // line 165
            yield "            ";
        }
        // line 166
        yield "        </div>
    </div>
    ";
        // line 168
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Modules/protip.html.twig", ["tip" => Twig\Extension\CoreExtension::random($this->env->getCharset(), ["mautic.protip.tags.segmentation", "mautic.protip.tags.multivalue", "mautic.protip.tags.creation"])]);
        // line 170
        yield "
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticTagManager/Tag/list.html.twig";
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
        return array (  301 => 170,  299 => 168,  295 => 166,  292 => 165,  287 => 162,  285 => 161,  284 => 157,  281 => 156,  276 => 154,  274 => 150,  271 => 149,  269 => 148,  266 => 147,  263 => 145,  260 => 144,  255 => 141,  253 => 137,  252 => 136,  251 => 135,  250 => 134,  246 => 131,  229 => 128,  225 => 126,  223 => 125,  219 => 124,  217 => 123,  216 => 122,  212 => 120,  208 => 118,  206 => 117,  204 => 116,  201 => 115,  199 => 114,  193 => 112,  187 => 110,  181 => 107,  178 => 106,  176 => 105,  174 => 103,  172 => 102,  167 => 99,  165 => 87,  164 => 83,  163 => 82,  162 => 80,  161 => 79,  158 => 77,  141 => 76,  135 => 72,  133 => 64,  129 => 62,  127 => 55,  123 => 53,  121 => 45,  118 => 44,  116 => 41,  110 => 37,  108 => 36,  105 => 35,  103 => 31,  102 => 22,  101 => 19,  100 => 18,  99 => 17,  93 => 16,  86 => 15,  75 => 6,  64 => 5,  60 => 4,  58 => 13,  55 => 10,  53 => 9,  51 => 2,  49 => 1,  42 => 4,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticTagManager/Tag/list.html.twig", "/var/www/html/mautic/plugins/MauticTagManagerBundle/Resources/views/Tag/list.html.twig");
    }
}
