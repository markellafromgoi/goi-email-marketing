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

/* @MauticFocus/Focus/_list.html.twig */
class __TwigTemplate_f98ce2e4646d1a936e81c91856bd63cc extends Template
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
        // line 3
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->includeScript("plugins/MauticFocusBundle/Assets/js/focus.js");
        yield "
";
        // line 4
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 4, $this->source); })())) > 0)) {
            // line 5
            yield "    <div class=\"table-responsive page-list\">
        <table class=\"table table-hover focus-list\" id=\"focusTable\">
            <thead>
            <tr>
                ";
            // line 9
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["checkall" => "true", "target" => "#focusTable"]);
            // line 12
            yield "

                ";
            // line 14
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "focus", "orderBy" => "f.name", "text" => "mautic.core.name", "class" => "col-focus-name", "default" => true]);
            // line 20
            yield "

                ";
            // line 22
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "focus", "orderBy" => "c.title", "text" => "mautic.core.category", "class" => "visible-md visible-lg col-focus-category"]);
            // line 27
            yield "

                ";
            // line 29
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "focus", "orderBy" => "f.type", "text" => "mautic.focus.thead.type", "class" => "visible-md visible-lg col-focus-type"]);
            // line 34
            yield "

                ";
            // line 36
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "focus", "orderBy" => "f.style", "text" => "mautic.focus.thead.style", "class" => "visible-md visible-lg col-focus-style"]);
            // line 41
            yield "

                ";
            // line 43
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/tableheader.html.twig", ["sessionVar" => "focus", "orderBy" => "f.id", "text" => "mautic.core.id", "class" => "visible-md visible-lg col-focus-id"]);
            // line 48
            yield "
            </tr>
            </thead>
            <tbody>
            ";
            // line 52
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 52, $this->source); })()));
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
                // line 53
                yield "                <tr>
                    <td>
                        ";
                // line 55
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/list_actions.html.twig", ["item" =>                 // line 56
$context["item"], "templateButtons" => ["edit" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,                 // line 58
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 58, $this->source); })()), "focus:items:editown", [], "array", false, false, false, 58), CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 58, $this->source); })()), "focus:items:editother", [], "array", false, false, false, 58), CoreExtension::getAttribute($this->env, $this->source, $context["item"], "createdBy", [], "any", false, false, false, 58)), "clone" => CoreExtension::getAttribute($this->env, $this->source,                 // line 59
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 59, $this->source); })()), "focus:items:create", [], "array", false, false, false, 59), "delete" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,                 // line 60
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 60, $this->source); })()), "focus:items:deleteown", [], "array", false, false, false, 60), CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 60, $this->source); })()), "focus:items:deleteother", [], "array", false, false, false, 60), CoreExtension::getAttribute($this->env, $this->source, $context["item"], "createdBy", [], "any", false, false, false, 60))], "routeBase" => "focus"]);
                // line 63
                yield "
                    </td>
                    <td>
                        <div>
                            ";
                // line 67
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/publishstatus_icon.html.twig", ["item" => $context["item"], "model" => "focus"]);
                yield "
                            <a data-toggle=\"ajax\" href=\"";
                // line 68
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_focus_action", ["objectId" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 68), "objectAction" => "view"]), "html", null, true);
                yield "\">
                                ";
                // line 69
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "name", [], "any", false, false, false, 69), "html", null, true);
                yield "
                            </a>
                            ";
                // line 71
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticProject/Modules/projects.html.twig");
                yield "
                        </div>
                        ";
                // line 73
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/description--inline.html.twig", ["description" => CoreExtension::getAttribute($this->env, $this->source,                 // line 74
$context["item"], "description", [], "any", false, false, false, 74)]);
                // line 75
                yield "
                    </td>
                    <td class=\"visible-md visible-lg\">
                        ";
                // line 78
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Modules/category--expanded.html.twig", ["category" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "category", [], "any", false, false, false, 78)]);
                yield "
                    </td>
                    <td class=\"visible-md visible-lg\">";
                // line 80
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(("mautic.focus.type." . CoreExtension::getAttribute($this->env, $this->source, $context["item"], "type", [], "any", false, false, false, 80))), "html", null, true);
                yield "</td>
                    <td class=\"visible-md visible-lg\">";
                // line 81
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(("mautic.focus.style." . CoreExtension::getAttribute($this->env, $this->source, $context["item"], "style", [], "any", false, false, false, 81))), "html", null, true);
                yield "</td>
                    <td class=\"visible-md visible-lg\">";
                // line 82
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 82), "html", null, true);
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
            // line 85
            yield "            </tbody>
        </table>
    </div>
    <div class=\"panel-footer\">
        ";
            // line 89
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/pagination.html.twig", ["totalItems" => Twig\Extension\CoreExtension::length($this->env->getCharset(),             // line 90
(isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 90, $this->source); })())), "page" =>             // line 91
(isset($context["page"]) || array_key_exists("page", $context) ? $context["page"] : (function () { throw new RuntimeError('Variable "page" does not exist.', 91, $this->source); })()), "limit" =>             // line 92
(isset($context["limit"]) || array_key_exists("limit", $context) ? $context["limit"] : (function () { throw new RuntimeError('Variable "limit" does not exist.', 92, $this->source); })()), "baseUrl" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_focus_index"), "sessionVar" => "focus"]);
            // line 95
            yield "
    </div>
";
        } else {
            // line 98
            yield "    ";
            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty((isset($context["searchValue"]) || array_key_exists("searchValue", $context) ? $context["searchValue"] : (function () { throw new RuntimeError('Variable "searchValue" does not exist.', 98, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 99
                yield "        ";
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/noresults.html.twig", ["tip" => "mautic.focus.noresults.tip"]);
                yield "
    ";
            } else {
                // line 101
                yield "        <div class=\"mt-80 col-md-offset-2 col-lg-offset-3 col-md-8 col-lg-5 height-auto\">
            ";
                // line 102
                $context["childContainer"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                    // line 103
                    yield "                <div class=\"mb-md\">
                    ";
                    // line 104
                    yield from $this->load("@MauticCore/Components/pictogram.html.twig", 104)->unwrap()->yield(CoreExtension::merge($context, ["pictogram" => "spotlight", "size" => "80"]));
                    // line 108
                    yield "                </div>

                ";
                    // line 110
                    yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-item-row.html.twig", ["type" => "default", "eyebrow" => "mautic.focus.onboarding.eyebrow", "heading" => "mautic.focus.onboarding.purpose.heading", "copy" => "mautic.focus.onboarding.purpose.copy"]);
                    // line 115
                    yield "
                
                ";
                    // line 117
                    $context["focusFeaturesContainer"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                        // line 118
                        yield "                <div class=\"row\">
                    <div class=\"col-sm-6 col-xs-12\">
                        ";
                        // line 120
                        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-item.html.twig", ["type" => "pictogram", "pictogram" => "web--banners", "heading" => "mautic.focus.onboarding.style.bar.heading", "copy" => "mautic.focus.onboarding.style.bar.copy"]);
                        // line 125
                        yield "
                    </div>
                    <div class=\"col-sm-6 col-xs-12\">
                        ";
                        // line 128
                        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-item.html.twig", ["type" => "pictogram", "pictogram" => "design-and-development--01", "heading" => "mautic.focus.onboarding.style.modal.heading", "copy" => "mautic.focus.onboarding.style.modal.copy"]);
                        // line 133
                        yield "
                    </div>
                    <div class=\"col-sm-6 col-xs-12\">
                        ";
                        // line 136
                        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-item.html.twig", ["type" => "pictogram", "pictogram" => "notifications", "heading" => "mautic.focus.onboarding.style.notification.heading", "copy" => "mautic.focus.onboarding.style.notification.copy"]);
                        // line 141
                        yield "
                    </div>
                    <div class=\"col-sm-6 col-xs-12\">
                        ";
                        // line 144
                        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-item.html.twig", ["type" => "pictogram", "pictogram" => "maximize", "heading" => "mautic.focus.onboarding.style.fullpage.heading", "copy" => "mautic.focus.onboarding.style.fullpage.copy"]);
                        // line 149
                        yield "
                    </div>
                </div>
                ";
                        yield from [];
                    })())) ? '' : new Markup($tmp, $this->env->getCharset());
                    // line 153
                    yield "
                ";
                    // line 154
                    yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-group.html.twig", ["heading" => "mautic.focus.onboarding.styles.heading", "childContainer" =>                     // line 156
(isset($context["focusFeaturesContainer"]) || array_key_exists("focusFeaturesContainer", $context) ? $context["focusFeaturesContainer"] : (function () { throw new RuntimeError('Variable "focusFeaturesContainer" does not exist.', 156, $this->source); })())]);
                    // line 157
                    yield "
                ";
                    yield from [];
                })())) ? '' : new Markup($tmp, $this->env->getCharset());
                // line 159
                yield "                
                ";
                // line 160
                yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/content-block.html.twig", ["heading" => "mautic.focus.onboarding.heading", "subheading" => "mautic.focus.onboarding.subheading", "copy" => "", "childContainer" =>                 // line 164
(isset($context["childContainer"]) || array_key_exists("childContainer", $context) ? $context["childContainer"] : (function () { throw new RuntimeError('Variable "childContainer" does not exist.', 164, $this->source); })())]);
                // line 165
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
        return "@MauticFocus/Focus/_list.html.twig";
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
        return array (  279 => 165,  277 => 164,  276 => 160,  273 => 159,  268 => 157,  266 => 156,  265 => 154,  262 => 153,  255 => 149,  253 => 144,  248 => 141,  246 => 136,  241 => 133,  239 => 128,  234 => 125,  232 => 120,  228 => 118,  226 => 117,  222 => 115,  220 => 110,  216 => 108,  214 => 104,  211 => 103,  209 => 102,  206 => 101,  200 => 99,  197 => 98,  192 => 95,  190 => 92,  189 => 91,  188 => 90,  187 => 89,  181 => 85,  164 => 82,  160 => 81,  156 => 80,  151 => 78,  146 => 75,  144 => 74,  143 => 73,  138 => 71,  133 => 69,  129 => 68,  125 => 67,  119 => 63,  117 => 60,  116 => 59,  115 => 58,  114 => 56,  113 => 55,  109 => 53,  92 => 52,  86 => 48,  84 => 43,  80 => 41,  78 => 36,  74 => 34,  72 => 29,  68 => 27,  66 => 22,  62 => 20,  60 => 14,  56 => 12,  54 => 9,  48 => 5,  46 => 4,  42 => 3,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticFocus/Focus/_list.html.twig", "/var/www/html/mautic/plugins/MauticFocusBundle/Resources/views/Focus/_list.html.twig");
    }
}
