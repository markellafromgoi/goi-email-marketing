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

/* @MauticPage/Page/details.html.twig */
class __TwigTemplate_a7e83bf7e0379e47b745ef9199f09a1e extends Template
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
            'preHeader' => [$this, 'block_preHeader'],
            'headerTitle' => [$this, 'block_headerTitle'],
            'actions' => [$this, 'block_actions'],
            'publishStatus' => [$this, 'block_publishStatus'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 20
        return "@MauticCore/Default/content.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 18
        $context["allowAbTest"] = (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 18, $this->source); })()), "isPreferenceCenter", [], "any", false, false, false, 18) || (CoreExtension::getAttribute($this->env, $this->source, (isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 18, $this->source); })()), "isTranslation", [true], "method", false, false, false, 18) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["translations"]) || array_key_exists("translations", $context) ? $context["translations"] : (function () { throw new RuntimeError('Variable "translations" does not exist.', 18, $this->source); })()), "parent", [], "any", false, false, false, 18), "isVariant", [], "any", false, false, false, 18)))) ? (false) : (true));
        // line 20
        $this->parent = $this->load("@MauticCore/Default/content.html.twig", 20);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 22
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_mauticContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "page";
        yield from [];
    }

    // line 24
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_preHeader(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 25
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/page_actions.html.twig", ["item" =>         // line 26
(isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 26, $this->source); })()), "customButtons" => ((        // line 27
array_key_exists("customButtons", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["customButtons"]) || array_key_exists("customButtons", $context) ? $context["customButtons"] : (function () { throw new RuntimeError('Variable "customButtons" does not exist.', 27, $this->source); })()), [])) : ([])), "templateButtons" => ["close" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 29
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 29, $this->source); })()), "page:pages:viewown", [], "array", false, false, false, 29), CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 29, $this->source); })()), "page:pages:viewother", [], "array", false, false, false, 29), CoreExtension::getAttribute($this->env, $this->source, (isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 29, $this->source); })()), "createdBy", [], "any", false, false, false, 29))], "routeBase" => "page", "targetLabel" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.page.pages")]);
        // line 33
        yield "
";
        // line 34
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Modules/category--inline.html.twig", ["category" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 34, $this->source); })()), "category", [], "any", false, false, false, 34)]);
        yield "
";
        // line 35
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticProject/Modules/projects.html.twig", ["item" => (isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 35, $this->source); })())]);
        yield "
";
        yield from [];
    }

    // line 38
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_headerTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 38, $this->source); })()), "title", [], "any", false, false, false, 38), "html", null, true);
        yield from [];
    }

    // line 40
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_actions(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 41
        yield "    ";
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/page_actions.html.twig", ["item" =>         // line 42
(isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 42, $this->source); })()), "customButtons" => ((        // line 43
array_key_exists("customButtons", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["customButtons"]) || array_key_exists("customButtons", $context) ? $context["customButtons"] : (function () { throw new RuntimeError('Variable "customButtons" does not exist.', 43, $this->source); })()), [])) : ([])), "templateButtons" => ["edit" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 45
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 45, $this->source); })()), "page:pages:editown", [], "array", false, false, false, 45), CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 45, $this->source); })()), "page:pages:editother", [], "array", false, false, false, 45), CoreExtension::getAttribute($this->env, $this->source, (isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 45, $this->source); })()), "createdBy", [], "any", false, false, false, 45)), "abtest" => (        // line 46
(isset($context["allowAbTest"]) || array_key_exists("allowAbTest", $context) ? $context["allowAbTest"] : (function () { throw new RuntimeError('Variable "allowAbTest" does not exist.', 46, $this->source); })()) && CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 46, $this->source); })()), "page:pages:create", [], "array", false, false, false, 46)), "clone" => CoreExtension::getAttribute($this->env, $this->source,         // line 47
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 47, $this->source); })()), "page:pages:create", [], "array", false, false, false, 47), "delete" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 48
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 48, $this->source); })()), "page:pages:deleteown", [], "array", false, false, false, 48), CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 48, $this->source); })()), "page:pages:deleteown", [], "array", false, false, false, 48), CoreExtension::getAttribute($this->env, $this->source, (isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 48, $this->source); })()), "createdBy", [], "any", false, false, false, 48))], "routeBase" => "page"]);
        // line 51
        yield "
";
        yield from [];
    }

    // line 54
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_publishStatus(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 55
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/publishstatus_badge.html.twig", ["entity" =>         // line 56
(isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 56, $this->source); })()), "status" => "available"]);
        // line 59
        yield "<div class=\"label__divider\"></div>

    ";
        // line 61
        $context["blueTags"] = [];
        // line 62
        yield "    ";
        $context["grayTags"] = [];
        // line 63
        yield "
    ";
        // line 64
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 64, $this->source); })()), "isPreferenceCenter", [], "any", false, false, false, 64)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 65
            yield "        ";
            $context["blueTags"] = Twig\Extension\CoreExtension::merge((isset($context["blueTags"]) || array_key_exists("blueTags", $context) ? $context["blueTags"] : (function () { throw new RuntimeError('Variable "blueTags" does not exist.', 65, $this->source); })()), [["type" => "read-only", "color" => "blue", "icon_only" => true, "label" => "mautic.email.form.preference_center", "icon" => "ri-equalizer-2-fill"]]);
            // line 66
            yield "    ";
        }
        // line 67
        yield "
    ";
        // line 68
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 68, $this->source); })()), "isTranslation", [], "any", false, false, false, 68) &&  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 68, $this->source); })()), "isTranslation", [true], "method", false, false, false, 68))) {
            // line 69
            yield "        ";
            $context["blueTags"] = Twig\Extension\CoreExtension::merge((isset($context["blueTags"]) || array_key_exists("blueTags", $context) ? $context["blueTags"] : (function () { throw new RuntimeError('Variable "blueTags" does not exist.', 69, $this->source); })()), [["color" => "blue", "label" => "mautic.core.icon_tooltip.translation", "icon" => "ri-translate", "icon_only" => true]]);
            // line 70
            yield "    ";
        }
        // line 71
        yield "
    ";
        // line 72
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["activePage"] ?? null), "noIndex", [], "any", true, true, false, 72) && (CoreExtension::getAttribute($this->env, $this->source, (isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 72, $this->source); })()), "noIndex", [], "any", false, false, false, 72) == 1))) {
            // line 73
            yield "        ";
            $context["blueTags"] = Twig\Extension\CoreExtension::merge((isset($context["blueTags"]) || array_key_exists("blueTags", $context) ? $context["blueTags"] : (function () { throw new RuntimeError('Variable "blueTags" does not exist.', 73, $this->source); })()), [["label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.tag.search_index.disabled"), "icon" => "ri-eye-off-fill", "color" => "blue", "icon_only" => true]]);
            // line 74
            yield "    ";
        }
        // line 75
        yield "
    ";
        // line 76
        if ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 76, $this->source); })()), "isVariant", [], "any", false, false, false, 76) &&  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 76, $this->source); })()), "isVariant", [true], "method", false, false, false, 76))) {
            // line 77
            yield "        ";
            $context["grayTags"] = Twig\Extension\CoreExtension::merge((isset($context["grayTags"]) || array_key_exists("grayTags", $context) ? $context["grayTags"] : (function () { throw new RuntimeError('Variable "grayTags" does not exist.', 77, $this->source); })()), [["type" => "read-only", "color" => "blue", "icon_only" => true, "label" => "mautic.email.icon_tooltip.abtest", "icon" => "ri-a-b"]]);
            // line 78
            yield "    ";
        }
        // line 79
        yield "
    ";
        // line 80
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 80, $this->source); })()), "isVariant", [true], "method", false, false, false, 80)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 81
            yield "        ";
            $context["grayTags"] = Twig\Extension\CoreExtension::merge((isset($context["grayTags"]) || array_key_exists("grayTags", $context) ? $context["grayTags"] : (function () { throw new RuntimeError('Variable "grayTags" does not exist.', 81, $this->source); })()), [["color" => "warm-gray", "label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.variant_of", ["%parent%" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 83
(isset($context["variants"]) || array_key_exists("variants", $context) ? $context["variants"] : (function () { throw new RuntimeError('Variable "variants" does not exist.', 83, $this->source); })()), "parent", [], "any", false, false, false, 83), "getName", [], "method", false, false, false, 83)]), "icon" => "ri-organization-chart", "attributes" => ["href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_page_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 86
(isset($context["variants"]) || array_key_exists("variants", $context) ? $context["variants"] : (function () { throw new RuntimeError('Variable "variants" does not exist.', 86, $this->source); })()), "parent", [], "any", false, false, false, 86), "id", [], "any", false, false, false, 86)]), "data-toggle" => "ajax"]]]);
            // line 90
            yield "    ";
        }
        // line 91
        yield "
    ";
        // line 92
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 92, $this->source); })()), "isTranslation", [true], "method", false, false, false, 92)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 93
            yield "        ";
            $context["grayTags"] = Twig\Extension\CoreExtension::merge((isset($context["grayTags"]) || array_key_exists("grayTags", $context) ? $context["grayTags"] : (function () { throw new RuntimeError('Variable "grayTags" does not exist.', 93, $this->source); })()), [["color" => "warm-gray", "label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.translation_of", ["%parent%" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 95
(isset($context["translations"]) || array_key_exists("translations", $context) ? $context["translations"] : (function () { throw new RuntimeError('Variable "translations" does not exist.', 95, $this->source); })()), "parent", [], "any", false, false, false, 95), "getName", [], "method", false, false, false, 95)]), "icon" => "ri-translate", "attributes" => ["href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_page_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 98
(isset($context["translations"]) || array_key_exists("translations", $context) ? $context["translations"] : (function () { throw new RuntimeError('Variable "translations" does not exist.', 98, $this->source); })()), "parent", [], "any", false, false, false, 98), "id", [], "any", false, false, false, 98)]), "data-toggle" => "ajax"]]]);
            // line 102
            yield "    ";
        }
        // line 103
        yield "
    ";
        // line 104
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["activePage"] ?? null), "language", [], "any", true, true, false, 104) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 104, $this->source); })()), "language", [], "any", false, false, false, 104)))) {
            // line 105
            yield "        ";
            $context["grayTags"] = Twig\Extension\CoreExtension::merge((isset($context["grayTags"]) || array_key_exists("grayTags", $context) ? $context["grayTags"] : (function () { throw new RuntimeError('Variable "grayTags" does not exist.', 105, $this->source); })()), [["label" => $this->extensions['Mautic\CoreBundle\Twig\Extension\LanguageExtension']->getLanguageName(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 105, $this->source); })()), "language", [], "any", false, false, false, 105)), "icon" => "ri-translate-2", "color" => "warm-gray", "attributes" => ["data-toggle" => "tooltip", "data-placement" => "top", "title" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.language")]]]);
            // line 106
            yield "    ";
        }
        // line 107
        yield "
    ";
        // line 108
        yield from $this->load("@MauticCore/Helper/_tag.html.twig", 108)->unwrap()->yield(CoreExtension::merge($context, ["tags" => Twig\Extension\CoreExtension::merge((isset($context["blueTags"]) || array_key_exists("blueTags", $context) ? $context["blueTags"] : (function () { throw new RuntimeError('Variable "blueTags" does not exist.', 108, $this->source); })()), (isset($context["grayTags"]) || array_key_exists("grayTags", $context) ? $context["grayTags"] : (function () { throw new RuntimeError('Variable "grayTags" does not exist.', 108, $this->source); })()))]));
        // line 109
        yield "
";
        yield from [];
    }

    // line 112
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 113
        yield "  ";
        $context["variantContent"] = Twig\Extension\CoreExtension::trim($this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Variant/index.html.twig", ["activeEntity" =>         // line 114
(isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 114, $this->source); })()), "variants" =>         // line 115
(isset($context["variants"]) || array_key_exists("variants", $context) ? $context["variants"] : (function () { throw new RuntimeError('Variable "variants" does not exist.', 115, $this->source); })()), "abTestResults" =>         // line 116
(isset($context["abTestResults"]) || array_key_exists("abTestResults", $context) ? $context["abTestResults"] : (function () { throw new RuntimeError('Variable "abTestResults" does not exist.', 116, $this->source); })()), "model" => "page", "actionRoute" => "mautic_page_action", "nameGetter" => "getTitle"]));
        // line 121
        yield "  ";
        $context["showVariants"] =  !Twig\Extension\CoreExtension::testEmpty((isset($context["variantContent"]) || array_key_exists("variantContent", $context) ? $context["variantContent"] : (function () { throw new RuntimeError('Variable "variantContent" does not exist.', 121, $this->source); })()));
        // line 122
        yield "
  ";
        // line 123
        $context["translationContent"] = Twig\Extension\CoreExtension::trim($this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Translation/index.html.twig", ["activeEntity" =>         // line 124
(isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 124, $this->source); })()), "translations" =>         // line 125
(isset($context["translations"]) || array_key_exists("translations", $context) ? $context["translations"] : (function () { throw new RuntimeError('Variable "translations" does not exist.', 125, $this->source); })()), "model" => "page", "actionRoute" => "mautic_page_action", "nameGetter" => "getTitle"]));
        // line 130
        yield "  ";
        $context["showTranslations"] =  !Twig\Extension\CoreExtension::testEmpty((isset($context["translationContent"]) || array_key_exists("translationContent", $context) ? $context["translationContent"] : (function () { throw new RuntimeError('Variable "translationContent" does not exist.', 130, $this->source); })()));
        // line 131
        yield "
  <!-- start: box layout -->
  <div class=\"box-layout\">
      <!-- left section -->
      <div class=\"col-md-9 height-auto\">
          <div>
              <!-- page detail header -->
                ";
        // line 138
        yield from $this->load("@MauticCore/Helper/description--expanded.html.twig", 138)->unwrap()->yield(CoreExtension::merge($context, ["description" => CoreExtension::getAttribute($this->env, $this->source,         // line 139
(isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 139, $this->source); })()), "metaDescription", [], "any", false, false, false, 139)]));
        // line 141
        yield "              <!--/ page detail header -->

              <!-- page detail collapseable -->
              <div class=\"collapse pr-md pl-md\" id=\"page-details\">
                  <div class=\"pr-md pl-md pb-md\">
                      <div class=\"panel shd-none mb-0\">
                          <table class=\"table table-hover mb-0\">
                              <tbody>
                                ";
        // line 149
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/details.html.twig", ["entity" => (isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 149, $this->source); })())], false);
        yield "
                              </tbody>
                          </table>
                      </div>
                  </div>
              </div>
              <!--/ page detail collapseable -->
          </div>

          <div>
              <!-- page detail collapseable toggler -->
              <div class=\"hr-expand nm\">
                  <span data-toggle=\"tooltip\" title=\"Detail\">
                      <a href=\"javascript:void(0)\" class=\"arrow text-secondary collapsed\" data-toggle=\"collapse\" data-target=\"#page-details\">
                          <span class=\"caret\"></span> ";
        // line 163
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.details"), "html", null, true);
        yield "
                      </a>
                  </span>
              </div>
              <!--/ page detail collapseable toggler -->

              <!-- some stats -->
              <div class=\"pa-md\">
                  <div class=\"row\">
                      <div class=\"col-sm-12\">
                          <div class=\"panel\">
                              <div class=\"panel-body box-layout\">
                                  <div class=\"col-md-3 va-m\">
                                      <h5 class=\"text-white dark-md fw-sb mb-xs\">
                                          <span class=\"ri-line-chart-fill\"></span>
                                          ";
        // line 178
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.page.pageviews"), "html", null, true);
        yield "
                                      </h5>
                                  </div>
                                  <div class=\"col-md-9 va-m\">
                                      ";
        // line 182
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/graph_dateselect.html.twig", ["dateRangeForm" => (isset($context["dateRangeForm"]) || array_key_exists("dateRangeForm", $context) ? $context["dateRangeForm"] : (function () { throw new RuntimeError('Variable "dateRangeForm" does not exist.', 182, $this->source); })()), "class" => "pull-right"]);
        yield "
                                  </div>
                              </div>
                              <div class=\"d-flex fd-column pt-0 pl-15 pb-15 pr-15 min-h-256\">
                                  ";
        // line 186
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/chart.html.twig", ["chartData" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 186, $this->source); })()), "pageviews", [], "any", false, false, false, 186), "chartType" => "line", "chartHeight" => 300]);
        yield "
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
              <!--/ stats -->

              ";
        // line 194
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("details.stats.graph.below", $context);
        yield "

              <!-- tabs controls -->
              <ul class=\"nav nav-tabs nav-tabs-contained\">
                  ";
        // line 198
        if ((($tmp = (isset($context["showVariants"]) || array_key_exists("showVariants", $context) ? $context["showVariants"] : (function () { throw new RuntimeError('Variable "showVariants" does not exist.', 198, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 199
            yield "                      <li class=\"active\">
                          <a href=\"#variants-container\" role=\"tab\" data-toggle=\"tab\">";
            // line 201
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.variants"), "html", null, true);
            // line 202
            yield "</a>
                      </li>
                  ";
        }
        // line 205
        yield "                  ";
        if ((($tmp = (isset($context["showTranslations"]) || array_key_exists("showTranslations", $context) ? $context["showTranslations"] : (function () { throw new RuntimeError('Variable "showTranslations" does not exist.', 205, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 206
            yield "                      <li class=\"";
            if ((($tmp =  !(isset($context["showVariants"]) || array_key_exists("showVariants", $context) ? $context["showVariants"] : (function () { throw new RuntimeError('Variable "showVariants" does not exist.', 206, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "active";
            }
            yield "\">
                          <a href=\"#translation-container\" role=\"tab\" data-toggle=\"tab\">";
            // line 208
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.translations"), "html", null, true);
            // line 209
            yield "</a>
                      </li>
                  ";
        }
        // line 212
        yield "              </ul>
              <!--/ tabs controls -->
          </div>

          ";
        // line 216
        if (((isset($context["showVariants"]) || array_key_exists("showVariants", $context) ? $context["showVariants"] : (function () { throw new RuntimeError('Variable "showVariants" does not exist.', 216, $this->source); })()) || (isset($context["showTranslations"]) || array_key_exists("showTranslations", $context) ? $context["showTranslations"] : (function () { throw new RuntimeError('Variable "showTranslations" does not exist.', 216, $this->source); })()))) {
            // line 217
            yield "          <!-- start: tab-content -->
          <div class=\"tab-content pa-md\">
              ";
            // line 219
            if ((($tmp = (isset($context["showVariants"]) || array_key_exists("showVariants", $context) ? $context["showVariants"] : (function () { throw new RuntimeError('Variable "showVariants" does not exist.', 219, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 220
                yield "              <!-- #variants-container -->
              <div class=\"tab-pane active bdr-w-0\" id=\"variants-container\">
                  ";
                // line 222
                yield (isset($context["variantContent"]) || array_key_exists("variantContent", $context) ? $context["variantContent"] : (function () { throw new RuntimeError('Variable "variantContent" does not exist.', 222, $this->source); })());
                yield "
              </div>
              <!--/ #variants-container -->
              ";
            }
            // line 226
            yield "              <!-- #translation-container -->
              ";
            // line 227
            if ((($tmp = (isset($context["showTranslations"]) || array_key_exists("showTranslations", $context) ? $context["showTranslations"] : (function () { throw new RuntimeError('Variable "showTranslations" does not exist.', 227, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 228
                yield "              <div class=\"tab-pane ";
                if ((($tmp =  !(isset($context["showVariants"]) || array_key_exists("showVariants", $context) ? $context["showVariants"] : (function () { throw new RuntimeError('Variable "showVariants" does not exist.', 228, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "active";
                }
                yield " bdr-w-0\" id=\"translation-container\">
                  ";
                // line 229
                yield (isset($context["translationContent"]) || array_key_exists("translationContent", $context) ? $context["translationContent"] : (function () { throw new RuntimeError('Variable "translationContent" does not exist.', 229, $this->source); })());
                yield "
              </div>
              ";
            }
            // line 232
            yield "              <!--/ #translation-container -->
          </div>
          <!--/ end: tab-content -->
          ";
        }
        // line 236
        yield "          
          ";
        // line 237
        $context["additionalCards"] = [["heading" => "mautic.page.results.view", "copy" => ((( !        // line 239
(isset($context["showVariants"]) || array_key_exists("showVariants", $context) ? $context["showVariants"] : (function () { throw new RuntimeError('Variable "showVariants" does not exist.', 239, $this->source); })()) &&  !(isset($context["showTranslations"]) || array_key_exists("showTranslations", $context) ? $context["showTranslations"] : (function () { throw new RuntimeError('Variable "showTranslations" does not exist.', 239, $this->source); })()))) ? ("mautic.page.results.view.description") : (null)), "pictogram" => "data--set", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_page_results", ["objectId" => CoreExtension::getAttribute($this->env, $this->source,         // line 241
(isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 241, $this->source); })()), "id", [], "any", false, false, false, 241)]), "attributes" => ["data-toggle" => "ajax", "data-menu-link" => "mautic_form_index"]]];
        // line 247
        yield "          
          ";
        // line 248
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Modules/suggested-actions.html.twig", ["entity" =>         // line 249
(isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 249, $this->source); })()), "routeBase" => "page", "showVariants" =>         // line 251
(isset($context["showVariants"]) || array_key_exists("showVariants", $context) ? $context["showVariants"] : (function () { throw new RuntimeError('Variable "showVariants" does not exist.', 251, $this->source); })()), "showTranslations" =>         // line 252
(isset($context["showTranslations"]) || array_key_exists("showTranslations", $context) ? $context["showTranslations"] : (function () { throw new RuntimeError('Variable "showTranslations" does not exist.', 252, $this->source); })()), "allowAbTest" =>         // line 253
(isset($context["allowAbTest"]) || array_key_exists("allowAbTest", $context) ? $context["allowAbTest"] : (function () { throw new RuntimeError('Variable "allowAbTest" does not exist.', 253, $this->source); })()), "additionalCards" =>         // line 254
(isset($context["additionalCards"]) || array_key_exists("additionalCards", $context) ? $context["additionalCards"] : (function () { throw new RuntimeError('Variable "additionalCards" does not exist.', 254, $this->source); })())]);
        // line 255
        yield "
      </div>
      <!--/ left section -->

      <!-- right section -->
      <div class=\"col-md-3 bdr-l height-auto\">
          <!-- preview URL -->
          ";
        // line 262
        if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 262, $this->source); })()), "isPreferenceCenter", [], "any", false, false, false, 262)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 263
            yield "          <div class=\"panel shd-none bdr-rds-0 bdr-w-0 mt-sm mb-0\">
              <div class=\"panel-body pt-xs\">
                  ";
            // line 265
            yield from $this->load("@MauticCore/Components/card.html.twig", 265)->unwrap()->yield(CoreExtension::merge($context, ["type" => "link", "href" =>             // line 267
(isset($context["pageUrl"]) || array_key_exists("pageUrl", $context) ? $context["pageUrl"] : (function () { throw new RuntimeError('Variable "pageUrl" does not exist.', 267, $this->source); })()), "ctaType" => "new tab", "heading" => "mautic.core.open_link", "attributes" => ["target" => "_blank"]]));
            // line 274
            yield "              </div>
          </div>
          ";
        }
        // line 277
        yield "          <div class=\"panel shd-none bdr-rds-0 bdr-w-0 mt-sm mb-0\">
              <div class=\"panel-heading\">
                  <div class=\"panel-title\">";
        // line 279
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.page.preview.url"), "html", null, true);
        yield "</div>
              </div>
              <div class=\"panel-body pt-xs\">
                  ";
        // line 282
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["previewSettingsForm"] ?? null), "translation", [], "any", true, true, false, 282)) {
            // line 283
            yield "                      <div class=\"row\">
                          <div class=\"form-group col-xs-12 \">
                              <div class=\"control-label\">";
            // line 285
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.preview.show.translation"), "html", null, true);
            yield "</div>
                              ";
            // line 286
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["previewSettingsForm"]) || array_key_exists("previewSettingsForm", $context) ? $context["previewSettingsForm"] : (function () { throw new RuntimeError('Variable "previewSettingsForm" does not exist.', 286, $this->source); })()), "translation", [], "any", false, false, false, 286), 'widget');
            yield "
                          </div>
                      </div>
                  ";
        }
        // line 290
        yield "                  ";
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["previewSettingsForm"] ?? null), "variant", [], "any", true, true, false, 290)) {
            // line 291
            yield "                      <div class=\"row\">
                          <div class=\"form-group col-xs-12 \">
                              <div class=\"control-label\">";
            // line 293
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.preview.show.ab.variant"), "html", null, true);
            yield "</div>
                              ";
            // line 294
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["previewSettingsForm"]) || array_key_exists("previewSettingsForm", $context) ? $context["previewSettingsForm"] : (function () { throw new RuntimeError('Variable "previewSettingsForm" does not exist.', 294, $this->source); })()), "variant", [], "any", false, false, false, 294), 'widget');
            yield "
                          </div>
                      </div>
                  ";
        }
        // line 298
        yield "                  ";
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["previewSettingsForm"] ?? null), "contact", [], "any", true, true, false, 298)) {
            // line 299
            yield "                      <div class=\"row\">
                          <div class=\"form-group col-xs-12 \">
                              <div class=\"control-label\">";
            // line 301
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.page.preview.show.contact"), "html", null, true);
            yield "</div>
                              ";
            // line 302
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["previewSettingsForm"]) || array_key_exists("previewSettingsForm", $context) ? $context["previewSettingsForm"] : (function () { throw new RuntimeError('Variable "previewSettingsForm" does not exist.', 302, $this->source); })()), "contact", [], "any", false, false, false, 302), 'widget');
            yield "
                          </div>
                      </div>
                  ";
        }
        // line 306
        yield "                  <div class=\"row\">
                      <div class=\"form-group col-xs-12 \">
                          <div class=\"input-group\">
                              <div class=\"input-group-addon\">";
        // line 310
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/publishstatus_icon.html.twig", ["item" =>         // line 311
(isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 311, $this->source); })()), "model" => "page", "query" => "customToggle=publicPreview"]);
        // line 315
        yield "</div>
                              <input id=\"content_preview_url\"
                                     data-route=\"page/preview\"
                                     onclick=\"this.setSelectionRange(0, this.value.length);\"
                                     type=\"text\"
                                     class=\"form-control\"
                                     readonly
                                     value=\"";
        // line 322
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["previewUrl"]) || array_key_exists("previewUrl", $context) ? $context["previewUrl"] : (function () { throw new RuntimeError('Variable "previewUrl" does not exist.', 322, $this->source); })()));
        yield "\"/>
                              <span class=\"input-group-btn\">
                                ";
        // line 324
        yield from $this->load("@MauticCore/Helper/button.html.twig", 324)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [["label" => "mautic.core.open_link", "variant" => "ghost", "icon_only" => true, "icon" => "ri-external-link-line", "onclick" => (("window.open(\"" .         // line 331
(isset($context["previewUrl"]) || array_key_exists("previewUrl", $context) ? $context["previewUrl"] : (function () { throw new RuntimeError('Variable "previewUrl" does not exist.', 331, $this->source); })())) . "\", \"_blank\");"), "attributes" => ["id" => "content_preview_url_button", "class" => "btn-nospin"]]]]));
        // line 339
        yield "                              </span>
                              <input type=\"hidden\" id=\"content_preview_settings_object_id\" value=\"";
        // line 340
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activePage"]) || array_key_exists("activePage", $context) ? $context["activePage"] : (function () { throw new RuntimeError('Variable "activePage" does not exist.', 340, $this->source); })()), "id", [], "any", false, false, false, 340), "html", null, true);
        yield "\">
                              <input type=\"hidden\" id=\"content_preview_settings_contact_id\" value=\"\">
                          </div>
                      </div>
                  </div>
              </div>
          </div>
          ";
        // line 347
        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty((isset($context["draftPreviewUrl"]) || array_key_exists("draftPreviewUrl", $context) ? $context["draftPreviewUrl"] : (function () { throw new RuntimeError('Variable "draftPreviewUrl" does not exist.', 347, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 348
            yield "              <div class=\"panel bg-transparent shd-none bdr-rds-0 bdr-w-0 mt-sm mb-0\">
                  <div class=\"panel-heading\">
                      <div class=\"panel-title\">";
            // line 350
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.email.draft.preview.url"), "html", null, true);
            yield "</div>
                  </div>
                  <div class=\"panel-body pt-xs\">
                      <div class=\"input-group\">
                          <input onclick=\"this.setSelectionRange(0, this.value.length);\" type=\"text\" class=\"form-control\"
                                 readonly
                                 value=\"";
            // line 356
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["draftPreviewUrl"]) || array_key_exists("draftPreviewUrl", $context) ? $context["draftPreviewUrl"] : (function () { throw new RuntimeError('Variable "draftPreviewUrl" does not exist.', 356, $this->source); })()));
            yield "\"/>
                          <span class=\"input-group-btn\">
                    <button class=\"btn btn-default btn-nospin\"
                            onclick=\"window.open(\x27";
            // line 359
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["draftPreviewUrl"]) || array_key_exists("draftPreviewUrl", $context) ? $context["draftPreviewUrl"] : (function () { throw new RuntimeError('Variable "draftPreviewUrl" does not exist.', 359, $this->source); })()), "html", null, true);
            yield "\x27, \x27_blank\x27);\">
                        <i class=\"fa fa-external-link\"></i>
                    </button>
                </span>
                      </div>
                  </div>
              </div>
          ";
        }
        // line 367
        yield "          <!--/ preview URL -->
          <hr class=\"hr-w-2\" style=\"width:50%\">
          <!-- recent activity -->
          ";
        // line 370
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/recentactivity.html.twig", ["logs" => (isset($context["logs"]) || array_key_exists("logs", $context) ? $context["logs"] : (function () { throw new RuntimeError('Variable "logs" does not exist.', 370, $this->source); })())], false);
        yield "
      </div>
      <!--/ right section -->
  </div>

  <!--/ end: box layout -->
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticPage/Page/details.html.twig";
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
        return array (  611 => 370,  606 => 367,  595 => 359,  589 => 356,  580 => 350,  576 => 348,  574 => 347,  564 => 340,  561 => 339,  559 => 331,  558 => 324,  553 => 322,  544 => 315,  542 => 311,  541 => 310,  536 => 306,  529 => 302,  525 => 301,  521 => 299,  518 => 298,  511 => 294,  507 => 293,  503 => 291,  500 => 290,  493 => 286,  489 => 285,  485 => 283,  483 => 282,  477 => 279,  473 => 277,  468 => 274,  466 => 267,  465 => 265,  461 => 263,  459 => 262,  450 => 255,  448 => 254,  447 => 253,  446 => 252,  445 => 251,  444 => 249,  443 => 248,  440 => 247,  438 => 241,  437 => 239,  436 => 237,  433 => 236,  427 => 232,  421 => 229,  414 => 228,  412 => 227,  409 => 226,  402 => 222,  398 => 220,  396 => 219,  392 => 217,  390 => 216,  384 => 212,  379 => 209,  377 => 208,  370 => 206,  367 => 205,  362 => 202,  360 => 201,  357 => 199,  355 => 198,  348 => 194,  337 => 186,  330 => 182,  323 => 178,  305 => 163,  288 => 149,  278 => 141,  276 => 139,  275 => 138,  266 => 131,  263 => 130,  261 => 125,  260 => 124,  259 => 123,  256 => 122,  253 => 121,  251 => 116,  250 => 115,  249 => 114,  247 => 113,  240 => 112,  234 => 109,  232 => 108,  229 => 107,  226 => 106,  223 => 105,  221 => 104,  218 => 103,  215 => 102,  213 => 98,  212 => 95,  210 => 93,  208 => 92,  205 => 91,  202 => 90,  200 => 86,  199 => 83,  197 => 81,  195 => 80,  192 => 79,  189 => 78,  186 => 77,  184 => 76,  181 => 75,  178 => 74,  175 => 73,  173 => 72,  170 => 71,  167 => 70,  164 => 69,  162 => 68,  159 => 67,  156 => 66,  153 => 65,  151 => 64,  148 => 63,  145 => 62,  143 => 61,  139 => 59,  137 => 56,  136 => 55,  129 => 54,  123 => 51,  121 => 48,  120 => 47,  119 => 46,  118 => 45,  117 => 43,  116 => 42,  114 => 41,  107 => 40,  96 => 38,  89 => 35,  85 => 34,  82 => 33,  80 => 29,  79 => 27,  78 => 26,  77 => 25,  70 => 24,  59 => 22,  54 => 20,  52 => 18,  45 => 20,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticPage/Page/details.html.twig", "/var/www/html/mautic/app/bundles/PageBundle/Resources/views/Page/details.html.twig");
    }
}
