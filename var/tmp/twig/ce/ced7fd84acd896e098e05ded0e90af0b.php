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

/* @MauticAsset/Asset/details.html.twig */
class __TwigTemplate_efe82973e30c3722748b4401b806023b extends Template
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
        // line 1
        return "@MauticCore/Default/content.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->load("@MauticCore/Default/content.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 2
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_mauticContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "asset";
        yield from [];
    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_preHeader(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 5
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/page_actions.html.twig", ["item" =>         // line 7
(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 7, $this->source); })()), "templateButtons" => ["close" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 10
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 10, $this->source); })()), "asset:assets:viewown", [], "array", false, false, false, 10), CoreExtension::getAttribute($this->env, $this->source,         // line 11
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 11, $this->source); })()), "asset:assets:viewother", [], "array", false, false, false, 11), CoreExtension::getAttribute($this->env, $this->source,         // line 12
(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 12, $this->source); })()), "getCreatedBy", [], "method", false, false, false, 12))], "routeBase" => "asset", "langVar" => "asset.asset", "nameGetter" => "getTitle", "targetLabel" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.asset.assets")]);
        // line 21
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Modules/category--inline.html.twig", ["category" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 21, $this->source); })()), "category", [], "any", false, false, false, 21)]);
        yield "
    ";
        // line 22
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticProject/Modules/projects.html.twig", ["item" => (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 22, $this->source); })())]);
        yield "
";
        yield from [];
    }

    // line 25
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_headerTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 25, $this->source); })()), "getTitle", [], "method", false, false, false, 25), "html", null, true);
        yield " ";
        yield from [];
    }

    // line 27
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_actions(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 28
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/page_actions.html.twig", ["item" =>         // line 30
(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 30, $this->source); })()), "templateButtons" => ["edit" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 33
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 33, $this->source); })()), "asset:assets:editown", [], "array", false, false, false, 33), CoreExtension::getAttribute($this->env, $this->source,         // line 34
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 34, $this->source); })()), "asset:assets:editother", [], "array", false, false, false, 34), CoreExtension::getAttribute($this->env, $this->source,         // line 35
(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 35, $this->source); })()), "getCreatedBy", [], "method", false, false, false, 35)), "clone" => CoreExtension::getAttribute($this->env, $this->source,         // line 37
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 37, $this->source); })()), "asset:assets:create", [], "array", false, false, false, 37), "delete" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 39
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 39, $this->source); })()), "asset:assets:deleteown", [], "array", false, false, false, 39), CoreExtension::getAttribute($this->env, $this->source,         // line 40
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 40, $this->source); })()), "asset:assets:deleteother", [], "array", false, false, false, 40), CoreExtension::getAttribute($this->env, $this->source,         // line 41
(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 41, $this->source); })()), "getCreatedBy", [], "method", false, false, false, 41))], "routeBase" => "asset", "langVar" => "asset.asset", "nameGetter" => "getTitle"]);
        yield from [];
    }

    // line 50
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_publishStatus(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 51
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/publishstatus_badge.html.twig", ["entity" =>         // line 52
(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 52, $this->source); })()), "status" => "available"]);
        // line 55
        yield "<div class=\"label__divider\"></div>

    ";
        // line 58
        yield "    ";
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["activeAsset"] ?? null), "getFileType", [], "method", true, true, false, 58) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 58, $this->source); })()), "getFileType", [], "method", false, false, false, 58)))) {
            // line 59
            yield "        ";
            $context["fileType"] = Twig\Extension\CoreExtension::lower($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 59, $this->source); })()), "getFileType", [], "method", false, false, false, 59));
            // line 60
            yield "        ";
            $context["extensionGroups"] = ((CoreExtension::getAttribute($this->env, $this->source, ($context["activeAsset"] ?? null), "getFileExtensions", [], "method", true, true, false, 60)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 60, $this->source); })()), "getFileExtensions", [], "method", false, false, false, 60), [])) : ([]));
            // line 61
            yield "        ";
            $context["type"] = "fallback";
            // line 62
            yield "        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["extensionGroups"]) || array_key_exists("extensionGroups", $context) ? $context["extensionGroups"] : (function () { throw new RuntimeError('Variable "extensionGroups" does not exist.', 62, $this->source); })()));
            foreach ($context['_seq'] as $context["group"] => $context["exts"]) {
                // line 63
                yield "            ";
                if (CoreExtension::inFilter((isset($context["fileType"]) || array_key_exists("fileType", $context) ? $context["fileType"] : (function () { throw new RuntimeError('Variable "fileType" does not exist.', 63, $this->source); })()), $context["exts"])) {
                    // line 64
                    yield "                ";
                    $context["type"] = $context["group"];
                    // line 65
                    yield "            ";
                }
                // line 66
                yield "        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['group'], $context['exts'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 67
            yield "        ";
            yield from $this->load("@MauticCore/Helper/_tag.html.twig", 67)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(("mautic.asset.type." .             // line 69
(isset($context["type"]) || array_key_exists("type", $context) ? $context["type"] : (function () { throw new RuntimeError('Variable "type" does not exist.', 69, $this->source); })()))), "icon" => ((CoreExtension::getAttribute($this->env, $this->source,             // line 70
($context["activeAsset"] ?? null), "getIconClass", [], "method", true, true, false, 70)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 70, $this->source); })()), "getIconClass", [], "method", false, false, false, 70), "")) : ("")), "color" => "high-contrast"]]]));
            // line 74
            yield "    ";
        }
        // line 75
        yield "
    ";
        // line 77
        yield "    ";
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["activeAsset"] ?? null), "getDisallow", [], "method", true, true, false, 77) && (CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 77, $this->source); })()), "getDisallow", [], "method", false, false, false, 77) == 1))) {
            // line 78
            yield "        ";
            yield from $this->load("@MauticCore/Helper/_tag.html.twig", 78)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.asset.tag.disallow.label"), "icon" => "ri-eye-off-fill", "color" => "blue", "icon_only" => true]]]));
            // line 86
            yield "    ";
        }
        // line 87
        yield "
    ";
        // line 89
        yield "    ";
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["activeAsset"] ?? null), "getStorageLocation", [], "method", true, true, false, 89)) {
            // line 90
            yield "        ";
            yield from $this->load("@MauticCore/Helper/_tag.html.twig", 90)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(("mautic.asset.tag.storage." . CoreExtension::getAttribute($this->env, $this->source,             // line 92
(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 92, $this->source); })()), "getStorageLocation", [], "method", false, false, false, 92))), "icon" => (((CoreExtension::getAttribute($this->env, $this->source,             // line 93
(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 93, $this->source); })()), "getStorageLocation", [], "method", false, false, false, 93) == "local")) ? ("ri-hard-drive-2-fill") : ("ri-cloud-fill")), "color" => "blue", "icon_only" => true]]]));
            // line 98
            yield "    ";
        }
        // line 99
        yield "
    ";
        // line 101
        yield "    ";
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["activeAsset"] ?? null), "getLanguage", [], "method", true, true, false, 101) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 101, $this->source); })()), "getLanguage", [], "method", false, false, false, 101)))) {
            // line 102
            yield "        ";
            yield from $this->load("@MauticCore/Helper/_tag.html.twig", 102)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), $this->extensions['Mautic\CoreBundle\Twig\Extension\LanguageExtension']->getLanguageName(CoreExtension::getAttribute($this->env, $this->source,             // line 104
(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 104, $this->source); })()), "getLanguage", [], "method", false, false, false, 104))), "icon" => "ri-translate-2", "color" => "warm-gray", "attributes" => ["data-toggle" => "tooltip", "data-placement" => "top", "title" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.language")]]]]));
            // line 114
            yield "    ";
        }
        yield from [];
    }

    // line 117
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 118
        yield "
<!-- start: box layout -->
<div class=\"box-layout\">
    <!-- left section -->
    <div class=\"col-md-9 height-auto\">
        <div>
            <!-- asset detail header -->
            ";
        // line 125
        yield from $this->load("@MauticCore/Helper/description--expanded.html.twig", 125)->unwrap()->yield(CoreExtension::merge($context, ["description" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 125, $this->source); })()), "description", [], "any", false, false, false, 125)]));
        // line 126
        yield "            <!--/ asset detail header -->
            <!-- asset detail collapseable -->
            <div class=\"collapse pr-md pl-md\" id=\"asset-details\">
                <div class=\"pr-md pl-md pb-md\">
                    <div class=\"panel shd-none mb-0\">
                        <table class=\"table table-hover mb-0\">
                            <tbody>";
        // line 133
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/details.html.twig", ["entity" =>         // line 135
(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 135, $this->source); })())]);
        // line 137
        yield "<tr>
                                <td width=\"20%\">
                                <span class=\"fw-b textTitle\">
                                ";
        // line 140
        yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("mautic.asset.asset.size", [], "messages");
        // line 141
        yield "                                </span>
                                </td>
                                <td>";
        // line 143
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 143, $this->source); })()), "getSize", [], "method", false, false, false, 143), "html", null, true);
        yield "</td>
                            </tr>
                            <tr>
                                <td width=\"20%\"><span class=\"fw-b textTitle\">";
        // line 146
        yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("mautic.asset.asset.url", [], "messages");
        yield "</span></td>
                                <td>";
        // line 147
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["assetDownloadUrl"]) || array_key_exists("assetDownloadUrl", $context) ? $context["assetDownloadUrl"] : (function () { throw new RuntimeError('Variable "assetDownloadUrl" does not exist.', 147, $this->source); })()), "html", null, true);
        yield "</td>
                            </tr>
                            <tr>
                                <td width=\"20%\"><span class=\"fw-b textTitle\">";
        // line 150
        yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("mautic.asset.filename.original", [], "messages");
        yield "</span></td>
                                <td>";
        // line 151
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 151, $this->source); })()), "getOriginalFilename", [], "method", false, false, false, 151), "html", null, true);
        yield "</td>
                            </tr>
                            <tr>
                                ";
        // line 154
        $context["location"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 154, $this->source); })()), "getStorageLocation", [], "method", false, false, false, 154);
        // line 155
        yield "                                <td width=\"20%\"><span class=\"fw-b textTitle\">";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(("mautic.asset.filename." . (isset($context["location"]) || array_key_exists("location", $context) ? $context["location"] : (function () { throw new RuntimeError('Variable "location" does not exist.', 155, $this->source); })()))), "html", null, true);
        yield "</span></td>
                                <td>";
        // line 156
        yield ((("local" == (isset($context["location"]) || array_key_exists("location", $context) ? $context["location"] : (function () { throw new RuntimeError('Variable "location" does not exist.', 156, $this->source); })()))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 156, $this->source); })()), "getPath", [], "method", false, false, false, 156), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 156, $this->source); })()), "getRemotePath", [], "method", false, false, false, 156), "html", null, true)));
        yield "</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!--/ asset detail collapseable -->
        </div>

        <div>
            <!-- asset detail collapseable toggler -->
            <div class=\"hr-expand nm\">
                <span data-toggle=\"tooltip\" title=\"Detail\">
                    <a href=\"javascript:void(0)\" class=\"arrow text-secondary collapsed\" data-toggle=\"collapse\"
                       data-target=\"#asset-details\"><span class=\"caret\"></span> ";
        // line 171
        yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("mautic.core.details", [], "messages");
        yield "</a>
                </span>
            </div>
            <!--/ asset detail collapseable toggler -->

            <!-- some stats -->
            <div class=\"pa-md\">
                <div class=\"row\">
                    <div class=\"col-sm-12\">
                        ";
        // line 180
        yield from $this->load("@MauticCore/Modules/stat--icon.html.twig", 180)->unwrap()->yield(CoreExtension::merge($context, ["stats" => [["title" => "mautic.asset.asset.downloads.total", "value" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 184
(isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 184, $this->source); })()), "downloads", [], "any", false, false, false, 184), "total", [], "any", false, false, false, 184), "tooltip" => "mautic.asset.asset.downloads.total.all_time", "icon" => "ri-download-line"], ["title" => "mautic.asset.asset.downloads.unique", "value" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 190
(isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 190, $this->source); })()), "downloads", [], "any", false, false, false, 190), "unique", [], "any", false, false, false, 190), "tooltip" => "mautic.asset.asset.downloads.unique.all_time", "icon" => "ri-user-6-line"]]]));
        // line 196
        yield "                        <div class=\"panel\">
                            <div class=\"panel-body box-layout\">
                                <div class=\"col-md-4 va-m\">
                                    <h5 class=\"text-white dark-md fw-sb mb-xs\">
                                        <span class=\"ri-download-line\"></span>
                                        ";
        // line 201
        yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("mautic.asset.graph.line.downloads", [], "messages");
        // line 202
        yield "                                    </h5>
                                </div>
                                <div class=\"col-md-8 va-m\">";
        // line 205
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/graph_dateselect.html.twig", ["dateRangeForm" => (isset($context["dateRangeForm"]) || array_key_exists("dateRangeForm", $context) ? $context["dateRangeForm"] : (function () { throw new RuntimeError('Variable "dateRangeForm" does not exist.', 205, $this->source); })()), "class" => "pull-right"]);
        // line 206
        yield "</div>
                            </div>
                            <div class=\"d-flex fd-column pt-0 pl-15 pb-15 pr-15 min-h-256\">";
        // line 209
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/chart.html.twig", ["chartData" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 209, $this->source); })()), "downloads", [], "any", false, false, false, 209), "timeStats", [], "any", false, false, false, 209), "chartType" => "line", "chartHeight" => 300]);
        // line 210
        yield "</div>
                        </div>
                    </div>
                </div>
            </div>
            <!--/ stats -->
        </div>

        ";
        // line 218
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("details.stats.graph.below", $context);
        yield "
    </div>
    <!--/ left section -->

    <!-- right section -->
    <div class=\"col-md-3 bdr-l height-auto\">
        <!-- preview URL -->
        <div class=\"panel shd-none bdr-rds-0 bdr-w-0 mt-sm mb-0\">
            <div class=\"panel-body pt-xs\">
                ";
        // line 227
        yield from $this->load("@MauticCore/Components/card.html.twig", 227)->unwrap()->yield(CoreExtension::merge($context, ["type" => "link", "href" =>         // line 229
(isset($context["assetDownloadUrl"]) || array_key_exists("assetDownloadUrl", $context) ? $context["assetDownloadUrl"] : (function () { throw new RuntimeError('Variable "assetDownloadUrl" does not exist.', 229, $this->source); })()), "ctaType" => "external", "heading" => "mautic.core.open_link", "attributes" => ["target" => "_blank"]]));
        // line 236
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticAsset/Modules/preview.html.twig", ["variant" => "dialog", "activeAsset" =>         // line 239
(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 239, $this->source); })()), "assetDownloadUrl" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getUrl("mautic_asset_action", ["objectAction" => "preview", "objectId" => CoreExtension::getAttribute($this->env, $this->source,         // line 242
(isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 242, $this->source); })()), "getId", [], "method", false, false, false, 242)])]);
        // line 244
        yield "</div>
        </div>
        <!--/ preview URL -->

        <hr class=\"hr-w-2\" style=\"width:50%\">

        <!-- activity feed -->";
        // line 251
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/recentactivity.html.twig", ["logs" => (isset($context["logs"]) || array_key_exists("logs", $context) ? $context["logs"] : (function () { throw new RuntimeError('Variable "logs" does not exist.', 251, $this->source); })())]);
        // line 252
        yield "</div>
    <!--/ right section -->
    <input name=\"entityId\" id=\"entityId\" type=\"hidden\" value=\"";
        // line 254
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["activeAsset"]) || array_key_exists("activeAsset", $context) ? $context["activeAsset"] : (function () { throw new RuntimeError('Variable "activeAsset" does not exist.', 254, $this->source); })()), "getId", [], "method", false, false, false, 254), "html", null, true);
        yield "\"/>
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
        return "@MauticAsset/Asset/details.html.twig";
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
        return array (  391 => 254,  387 => 252,  385 => 251,  377 => 244,  375 => 242,  374 => 239,  373 => 236,  371 => 229,  370 => 227,  358 => 218,  348 => 210,  346 => 209,  342 => 206,  340 => 205,  336 => 202,  334 => 201,  327 => 196,  325 => 190,  324 => 184,  323 => 180,  311 => 171,  293 => 156,  288 => 155,  286 => 154,  280 => 151,  276 => 150,  270 => 147,  266 => 146,  260 => 143,  256 => 141,  254 => 140,  249 => 137,  247 => 135,  246 => 133,  238 => 126,  236 => 125,  227 => 118,  220 => 117,  214 => 114,  212 => 104,  210 => 102,  207 => 101,  204 => 99,  201 => 98,  199 => 93,  198 => 92,  196 => 90,  193 => 89,  190 => 87,  187 => 86,  184 => 78,  181 => 77,  178 => 75,  175 => 74,  173 => 70,  172 => 69,  170 => 67,  164 => 66,  161 => 65,  158 => 64,  155 => 63,  150 => 62,  147 => 61,  144 => 60,  141 => 59,  138 => 58,  134 => 55,  132 => 52,  131 => 51,  124 => 50,  119 => 41,  118 => 40,  117 => 39,  116 => 37,  115 => 35,  114 => 34,  113 => 33,  112 => 30,  111 => 28,  104 => 27,  91 => 25,  84 => 22,  80 => 21,  78 => 12,  77 => 11,  76 => 10,  75 => 7,  74 => 5,  67 => 4,  56 => 2,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticAsset/Asset/details.html.twig", "/var/www/html/mautic/app/bundles/AssetBundle/Resources/views/Asset/details.html.twig");
    }
}
