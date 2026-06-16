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

/* @Marketplace/Package/detail.html.twig */
class __TwigTemplate_ddbaae03c95662f9d6918980b6a7a29f extends Template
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
            'preHeader' => [$this, 'block_preHeader'],
            'actions' => [$this, 'block_actions'],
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
        // line 4
        $context["latestVersion"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["packageDetail"]) || array_key_exists("packageDetail", $context) ? $context["packageDetail"] : (function () { throw new RuntimeError('Variable "packageDetail" does not exist.', 4, $this->source); })()), "versions", [], "any", false, false, false, 4), "findLatestStableVersionPackage", [], "method", false, false, false, 4);
        // line 6
        if ((($tmp =  !(isset($context["latestVersion"]) || array_key_exists("latestVersion", $context) ? $context["latestVersion"] : (function () { throw new RuntimeError('Variable "latestVersion" does not exist.', 6, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 7
            $context["latestVersion"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["packageDetail"]) || array_key_exists("packageDetail", $context) ? $context["packageDetail"] : (function () { throw new RuntimeError('Variable "packageDetail" does not exist.', 7, $this->source); })()), "versions", [], "any", false, false, false, 7), "findLatestVersionPackage", [], "method", false, false, false, 7);
        }
        // line 1
        $this->parent = $this->load("@MauticCore/Default/content.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 2
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_headerTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    // line 10
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_preHeader(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 11
        yield "    ";
        yield from $this->load("@MauticCore/Helper/button.html.twig", 11)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [["label" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.close_back", ["%target%" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.marketplace.marketplace")]), "size" => "xs", "variant" => "tertiary", "icon" => "ri-arrow-left-line", "href" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath(Twig\Extension\CoreExtension::constant("Mautic\\MarketplaceBundle\\Service\\RouteProvider::ROUTE_LIST")), "attributes" => ["data-toggle" => "ajax", "class" => "btn-back mb-lg"]]]]));
        yield from [];
    }

    // line 28
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_actions(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 29
        $context["buttons"] = [];
        // line 30
        yield "
 ";
        // line 31
        if (((isset($context["latestVersion"]) || array_key_exists("latestVersion", $context) ? $context["latestVersion"] : (function () { throw new RuntimeError('Variable "latestVersion" does not exist.', 31, $this->source); })()) && CoreExtension::getAttribute($this->env, $this->source, (isset($context["latestVersion"]) || array_key_exists("latestVersion", $context) ? $context["latestVersion"] : (function () { throw new RuntimeError('Variable "latestVersion" does not exist.', 31, $this->source); })()), "issues", [], "any", false, false, false, 31))) {
            // line 32
            yield " ";
            $context["buttons"] = Twig\Extension\CoreExtension::merge((isset($context["buttons"]) || array_key_exists("buttons", $context) ? $context["buttons"] : (function () { throw new RuntimeError('Variable "buttons" does not exist.', 32, $this->source); })()), [["attr" => ["href" => CoreExtension::getAttribute($this->env, $this->source,             // line 34
(isset($context["latestVersion"]) || array_key_exists("latestVersion", $context) ? $context["latestVersion"] : (function () { throw new RuntimeError('Variable "latestVersion" does not exist.', 34, $this->source); })()), "issues", [], "any", false, false, false, 34), "target" => "_blank", "rel" => "noopener noreferrer", "data-toggle" => ""], "btnText" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("marketplace.package.issue.tracker"), "iconClass" => "ri-question-mark", "primary" => false]]);
        }
        // line 44
        yield "
";
        // line 45
        if (((isset($context["latestVersion"]) || array_key_exists("latestVersion", $context) ? $context["latestVersion"] : (function () { throw new RuntimeError('Variable "latestVersion" does not exist.', 45, $this->source); })()) && CoreExtension::getAttribute($this->env, $this->source, (isset($context["latestVersion"]) || array_key_exists("latestVersion", $context) ? $context["latestVersion"] : (function () { throw new RuntimeError('Variable "latestVersion" does not exist.', 45, $this->source); })()), "wiki", [], "any", false, false, false, 45))) {
            // line 46
            yield " ";
            $context["buttons"] = Twig\Extension\CoreExtension::merge((isset($context["buttons"]) || array_key_exists("buttons", $context) ? $context["buttons"] : (function () { throw new RuntimeError('Variable "buttons" does not exist.', 46, $this->source); })()), [["attr" => ["href" => CoreExtension::getAttribute($this->env, $this->source,             // line 48
(isset($context["latestVersion"]) || array_key_exists("latestVersion", $context) ? $context["latestVersion"] : (function () { throw new RuntimeError('Variable "latestVersion" does not exist.', 48, $this->source); })()), "wiki", [], "any", false, false, false, 48), "target" => "_blank", "rel" => "noopener noreferrer", "data-toggle" => ""], "btnText" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("marketplace.package.wiki"), "iconClass" => "ri-book-line", "primary" => false]]);
        }
        // line 58
        yield "
";
        // line 59
        if (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["security"]) || array_key_exists("security", $context) ? $context["security"] : (function () { throw new RuntimeError('Variable "security" does not exist.', 59, $this->source); })()), "isGranted", [Twig\Extension\CoreExtension::constant("Mautic\\MarketplaceBundle\\Security\\Permissions\\MarketplacePermissions::CAN_INSTALL_PACKAGES")], "method", false, false, false, 59) &&  !(isset($context["isInstalled"]) || array_key_exists("isInstalled", $context) ? $context["isInstalled"] : (function () { throw new RuntimeError('Variable "isInstalled" does not exist.', 59, $this->source); })())) && (isset($context["isComposerEnabled"]) || array_key_exists("isComposerEnabled", $context) ? $context["isComposerEnabled"] : (function () { throw new RuntimeError('Variable "isComposerEnabled" does not exist.', 59, $this->source); })()))) {
            // line 60
            yield "    ";
            $context["installRoute"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath(Twig\Extension\CoreExtension::constant("Mautic\\MarketplaceBundle\\Service\\RouteProvider::ROUTE_INSTALL"), ["vendor" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 62
(isset($context["packageDetail"]) || array_key_exists("packageDetail", $context) ? $context["packageDetail"] : (function () { throw new RuntimeError('Variable "packageDetail" does not exist.', 62, $this->source); })()), "packageBase", [], "any", false, false, false, 62), "getVendorName", [], "method", false, false, false, 62), "package" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 63
(isset($context["packageDetail"]) || array_key_exists("packageDetail", $context) ? $context["packageDetail"] : (function () { throw new RuntimeError('Variable "packageDetail" does not exist.', 63, $this->source); })()), "packageBase", [], "any", false, false, false, 63), "getPackageName", [], "method", false, false, false, 63)]);
            // line 66
            yield "
    ";
            // line 67
            $context["buttons"] = Twig\Extension\CoreExtension::merge((isset($context["buttons"]) || array_key_exists("buttons", $context) ? $context["buttons"] : (function () { throw new RuntimeError('Variable "buttons" does not exist.', 67, $this->source); })()), [["attr" => ["data-toggle" => "ajaxmodal", "data-target" => "#InstallationInProgressModal", "href" =>             // line 71
(isset($context["installRoute"]) || array_key_exists("installRoute", $context) ? $context["installRoute"] : (function () { throw new RuntimeError('Variable "installRoute" does not exist.', 71, $this->source); })())], "btnText" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("marketplace.package.install"), "iconClass" => "ri-download-line", "primary" => true]]);
            // line 77
            yield "
";
        } elseif ((CoreExtension::getAttribute($this->env, $this->source,         // line 78
(isset($context["security"]) || array_key_exists("security", $context) ? $context["security"] : (function () { throw new RuntimeError('Variable "security" does not exist.', 78, $this->source); })()), "isGranted", [Twig\Extension\CoreExtension::constant("Mautic\\MarketplaceBundle\\Security\\Permissions\\MarketplacePermissions::CAN_INSTALL_PACKAGES")], "method", false, false, false, 78) && (isset($context["isComposerEnabled"]) || array_key_exists("isComposerEnabled", $context) ? $context["isComposerEnabled"] : (function () { throw new RuntimeError('Variable "isComposerEnabled" does not exist.', 78, $this->source); })()))) {
            // line 79
            yield "    ";
            $context["removeRoute"] = $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath(Twig\Extension\CoreExtension::constant("Mautic\\MarketplaceBundle\\Service\\RouteProvider::ROUTE_REMOVE"), ["vendor" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 80
(isset($context["packageDetail"]) || array_key_exists("packageDetail", $context) ? $context["packageDetail"] : (function () { throw new RuntimeError('Variable "packageDetail" does not exist.', 80, $this->source); })()), "packageBase", [], "any", false, false, false, 80), "getVendorName", [], "method", false, false, false, 80), "package" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 81
(isset($context["packageDetail"]) || array_key_exists("packageDetail", $context) ? $context["packageDetail"] : (function () { throw new RuntimeError('Variable "packageDetail" does not exist.', 81, $this->source); })()), "packageBase", [], "any", false, false, false, 81), "getPackageName", [], "method", false, false, false, 81)]);
            // line 83
            yield "
    ";
            // line 84
            $context["buttons"] = Twig\Extension\CoreExtension::merge((isset($context["buttons"]) || array_key_exists("buttons", $context) ? $context["buttons"] : (function () { throw new RuntimeError('Variable "buttons" does not exist.', 84, $this->source); })()), [["attr" => ["data-toggle" => "ajaxmodal", "data-target" => "#RemovalInProgressModal", "href" =>             // line 88
(isset($context["removeRoute"]) || array_key_exists("removeRoute", $context) ? $context["removeRoute"] : (function () { throw new RuntimeError('Variable "removeRoute" does not exist.', 88, $this->source); })())], "btnText" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("marketplace.package.remove"), "iconClass" => "ri-delete-bin-line", "primary" => true]]);
        }
        // line 95
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/page_actions.html.twig", ["customButtons" =>         // line 96
(isset($context["buttons"]) || array_key_exists("buttons", $context) ? $context["buttons"] : (function () { throw new RuntimeError('Variable "buttons" does not exist.', 96, $this->source); })())]);
        yield from [];
    }

    // line 100
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 101
        yield "<div class=\"col-md-9\">
    <div class=\"marketplace-header ";
        // line 102
        yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["packageDetail"] ?? null), "packageBase", [], "any", false, true, false, 102), "type", [], "any", true, true, false, 102)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["packageDetail"]) || array_key_exists("packageDetail", $context) ? $context["packageDetail"] : (function () { throw new RuntimeError('Variable "packageDetail" does not exist.', 102, $this->source); })()), "packageBase", [], "any", false, false, false, 102), "type", [], "any", false, false, false, 102), "")) : ("")));
        yield " bg-picture col-xs-12 jc-center pt-lg pb-lg\">

        <h1 class=\"fw-b fs-46\">";
        // line 104
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["packageDetail"]) || array_key_exists("packageDetail", $context) ? $context["packageDetail"] : (function () { throw new RuntimeError('Variable "packageDetail" does not exist.', 104, $this->source); })()), "packageBase", [], "any", false, false, false, 104), "getHumanPackageName", [], "method", false, false, false, 104));
        yield "</h1>
        ";
        // line 105
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["packageDetail"]) || array_key_exists("packageDetail", $context) ? $context["packageDetail"] : (function () { throw new RuntimeError('Variable "packageDetail" does not exist.', 105, $this->source); })()), "packageBase", [], "any", false, false, false, 105), "description", [], "any", false, false, false, 105)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 106
            yield "            <div class=\"text-muted mt-sm\">";
            yield $this->env->getRuntime('Exercise\HTMLPurifierBundle\Twig\HTMLPurifierRuntime')->purify(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["packageDetail"]) || array_key_exists("packageDetail", $context) ? $context["packageDetail"] : (function () { throw new RuntimeError('Variable "packageDetail" does not exist.', 106, $this->source); })()), "packageBase", [], "any", false, false, false, 106), "description", [], "any", false, false, false, 106));
            yield "</div>
        ";
        }
        // line 108
        yield "        <hr>
        <div class=\"d-flex gap-3 mt-sm\">
            ";
        // line 110
        yield from $this->load("@MauticCore/Helper/_tag.html.twig", 110)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["type" => "read-only", "color" => "warning", "label" => $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 115
(isset($context["packageDetail"]) || array_key_exists("packageDetail", $context) ? $context["packageDetail"] : (function () { throw new RuntimeError('Variable "packageDetail" does not exist.', 115, $this->source); })()), "githubInfo", [], "any", false, false, false, 115), "stars", [], "any", false, false, false, 115)), "icon" => "ri-star-s-fill ri-lg", "attributes" => ["title" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("marketplace.package.github.stars"), "data-toggle" => "tooltip", "size" => "md"]], ["type" => "read-only", "color" => "warm-gray", "label" => $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 126
(isset($context["packageDetail"]) || array_key_exists("packageDetail", $context) ? $context["packageDetail"] : (function () { throw new RuntimeError('Variable "packageDetail" does not exist.', 126, $this->source); })()), "packageBase", [], "any", false, false, false, 126), "downloads", [], "any", false, false, false, 126)), "icon" => "ri-download-line", "attributes" => ["title" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("marketplace.package.total.downloads"), "data-toggle" => "tooltip", "size" => "md"]], ["type" => "read-only", "color" => "warm-gray", "label" => (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 137
(isset($context["packageDetail"]) || array_key_exists("packageDetail", $context) ? $context["packageDetail"] : (function () { throw new RuntimeError('Variable "packageDetail" does not exist.', 137, $this->source); })()), "packageBase", [], "any", false, false, false, 137), "type", [], "any", false, false, false, 137) == "theme")) ? ($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("marketplace.package.type.theme")) : ($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("marketplace.package.type.plugin"))), "icon" => (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 140
(isset($context["packageDetail"]) || array_key_exists("packageDetail", $context) ? $context["packageDetail"] : (function () { throw new RuntimeError('Variable "packageDetail" does not exist.', 140, $this->source); })()), "packageBase", [], "any", false, false, false, 140), "type", [], "any", false, false, false, 140) == "theme")) ? ("ri-paint-brush-line marketplace-icon") : ("ri-plug-line")), "attributes" => ["title" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("marketplace.package.type"), "data-toggle" => "tooltip", "size" => "md"]], ["type" => "read-only", "color" => "warm-gray", "label" => (((($tmp =  !Twig\Extension\CoreExtension::testEmpty(        // line 152
(isset($context["latestVersion"]) || array_key_exists("latestVersion", $context) ? $context["latestVersion"] : (function () { throw new RuntimeError('Variable "latestVersion" does not exist.', 152, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ((($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("marketplace.package.last_updated") . " ") . $this->extensions['Mautic\CoreBundle\Twig\Extension\DateExtension']->toHumanized(CoreExtension::getAttribute($this->env, $this->source,         // line 153
(isset($context["latestVersion"]) || array_key_exists("latestVersion", $context) ? $context["latestVersion"] : (function () { throw new RuntimeError('Variable "latestVersion" does not exist.', 153, $this->source); })()), "time", [], "any", false, false, false, 153)))) : ("")), "attributes" => ["size" => "md"]]]]));
        // line 161
        yield "
        </div>
    </div>
    <hr>

    ";
        // line 166
        yield from $this->load("@MauticCore/Helper/nav_tabs.html.twig", 166)->unwrap()->yield(CoreExtension::merge($context, ["tabs" => [["title" => "mautic.core.overview", "content" => $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@bundles/MarketplaceBundle/Resources/views/Package/Details/details--tab_overview.html.twig")], ["title" => "mautic.core.details", "content" => $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@bundles/MarketplaceBundle/Resources/views/Package/Details/details--tab_details.html.twig")]], "style" => "line"]));
        // line 179
        yield "
</div>

<div class=\"col-md-3 pb-lg\">
    <!-- Maintainers -->
    <div class=\"panel panel-default\">
        <div class=\"panel-heading\">
            <h3 class=\"panel-title\">";
        // line 186
        yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("marketplace.package.maintainers", [], "messages");
        yield "</h3>
        </div>

        ";
        // line 189
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["packageDetail"]) || array_key_exists("packageDetail", $context) ? $context["packageDetail"] : (function () { throw new RuntimeError('Variable "packageDetail" does not exist.', 189, $this->source); })()), "maintainers", [], "any", false, false, false, 189));
        foreach ($context['_seq'] as $context["_key"] => $context["maintainer"]) {
            // line 190
            yield "        <div class=\"box-layout\">
            <div class=\"col-xs-3 va-m\">
                <div class=\"panel-body\">
                    <span class=\"img-wrapper img-rounded\">
                        <img class=\"img\" src=\"";
            // line 194
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["maintainer"], "avatar", [], "any", false, false, false, 194));
            yield "\">
                    </span>
                </div>
            </div>
            <div class=\"col-xs-9 va-t\">
                <div class=\"panel-body\">
                    <h4 class=\"fw-sb mb-xs ellipsis\">
                        ";
            // line 201
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::titleCase($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["maintainer"], "name", [], "any", false, false, false, 201)));
            yield "
                    </h4>
                    <a href=\"https://packagist.org/packages/";
            // line 203
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["maintainer"], "name", [], "any", false, false, false, 203));
            yield "\" target=\"_blank\" rel=\"noopener noreferrer\">
                        ";
            // line 204
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("marketplace.other.packages", ["%name%" => CoreExtension::getAttribute($this->env, $this->source, $context["maintainer"], "name", [], "any", false, false, false, 204)]), "html", null, true);
            yield "
                    </a>
                </div>
            </div>
        </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['maintainer'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 210
        yield "
    </div>
    <hr>

    ";
        // line 214
        yield from $this->load("@MauticCore/Helper/nav_tabs.html.twig", 214)->unwrap()->yield(CoreExtension::merge($context, ["tabs" => [["title" => "marketplace.package.github.info", "content" => $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@bundles/MarketplaceBundle/Resources/views/Package/Details/details--tab_github.html.twig")], ["title" => "marketplace.package.packagist.info", "content" => $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@bundles/MarketplaceBundle/Resources/views/Package/Details/details--tab_packagist.html.twig")]], "style" => "contained"]));
        // line 227
        yield "
</div>";
        // line 230
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/modal.html.twig", ["id" => "InstallationInProgressModal", "header" => ("Installing " . $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 232
(isset($context["packageDetail"]) || array_key_exists("packageDetail", $context) ? $context["packageDetail"] : (function () { throw new RuntimeError('Variable "packageDetail" does not exist.', 232, $this->source); })()), "packageBase", [], "any", false, false, false, 232), "getHumanPackageName", [], "method", false, false, false, 232))), "size" => "md", "footerButtons" => false]);
        // line 237
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/modal.html.twig", ["id" => "RemovalInProgressModal", "header" => ("Removing " . $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 239
(isset($context["packageDetail"]) || array_key_exists("packageDetail", $context) ? $context["packageDetail"] : (function () { throw new RuntimeError('Variable "packageDetail" does not exist.', 239, $this->source); })()), "packageBase", [], "any", false, false, false, 239), "getHumanPackageName", [], "method", false, false, false, 239))), "size" => "md", "footerButtons" => false]);
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Marketplace/Package/detail.html.twig";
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
        return array (  272 => 239,  271 => 237,  269 => 232,  268 => 230,  265 => 227,  263 => 214,  257 => 210,  245 => 204,  241 => 203,  236 => 201,  226 => 194,  220 => 190,  216 => 189,  210 => 186,  201 => 179,  199 => 166,  192 => 161,  190 => 153,  189 => 152,  188 => 140,  187 => 137,  186 => 126,  185 => 115,  184 => 110,  180 => 108,  174 => 106,  172 => 105,  168 => 104,  163 => 102,  160 => 101,  153 => 100,  148 => 96,  147 => 95,  144 => 88,  143 => 84,  140 => 83,  138 => 81,  137 => 80,  135 => 79,  133 => 78,  130 => 77,  128 => 71,  127 => 67,  124 => 66,  122 => 63,  121 => 62,  119 => 60,  117 => 59,  114 => 58,  111 => 48,  109 => 46,  107 => 45,  104 => 44,  101 => 34,  99 => 32,  97 => 31,  94 => 30,  92 => 29,  85 => 28,  79 => 11,  72 => 10,  62 => 2,  57 => 1,  54 => 7,  52 => 6,  50 => 4,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@Marketplace/Package/detail.html.twig", "/var/www/html/mautic/app/bundles/MarketplaceBundle/Resources/views/Package/detail.html.twig");
    }
}
