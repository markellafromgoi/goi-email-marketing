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

/* @MauticFocus/Focus/details.html.twig */
class __TwigTemplate_f572cf2dbdb268142d2f58369883a939 extends Template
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
            'publishStatus' => [$this, 'block_publishStatus'],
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
        $this->parent = $this->load("@MauticCore/Default/content.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_mauticContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "focus";
        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_headerTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 5, $this->source); })()), "name", [], "any", false, false, false, 5), "html", null, true);
        yield from [];
    }

    // line 7
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_publishStatus(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 8
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/publishstatus_badge.html.twig", ["entity" => (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 8, $this->source); })())]);
        // line 9
        yield "<div class=\"label__divider\"></div>
    ";
        // line 10
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "type", [], "any", true, true, false, 10) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 10, $this->source); })()), "type", [], "any", false, false, false, 10)))) {
            // line 11
            yield "        ";
            yield from $this->load("@MauticCore/Helper/_tag.html.twig", 11)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => ("mautic.focus.form.type." . CoreExtension::getAttribute($this->env, $this->source,             // line 13
(isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 13, $this->source); })()), "type", [], "any", false, false, false, 13)), "icon" => CoreExtension::getAttribute($this->env, $this->source, ["form" => "ri-survey-fill", "link" => "ri-link", "notice" => "ri-information-2-fill"], CoreExtension::getAttribute($this->env, $this->source,             // line 18
(isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 18, $this->source); })()), "type", [], "any", false, false, false, 18), [], "array", false, false, false, 15), "color" => "high-contrast", "attributes" => ["data-toggle" => "tooltip", "data-placement" => "top", "title" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.type")]]]]));
            // line 27
            yield "    ";
        }
        // line 28
        yield "
    ";
        // line 29
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "style", [], "any", true, true, false, 29) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 29, $this->source); })()), "style", [], "any", false, false, false, 29)))) {
            // line 30
            yield "        ";
            yield from $this->load("@MauticCore/Helper/_tag.html.twig", 30)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => ("mautic.focus.style." . CoreExtension::getAttribute($this->env, $this->source,             // line 32
(isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 32, $this->source); })()), "style", [], "any", false, false, false, 32)), "icon" => CoreExtension::getAttribute($this->env, $this->source, ["modal" => "ri-window-2-fill", "notification" => "ri-notification-3-fill", "bar" => "ri-layout-bottom-2-fill", "page" => "ri-macbook-fill"], CoreExtension::getAttribute($this->env, $this->source,             // line 38
(isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 38, $this->source); })()), "style", [], "any", false, false, false, 38), [], "array", false, false, false, 34), "color" => "blue", "attributes" => ["data-toggle" => "tooltip", "data-placement" => "top", "title" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.style")]]]]));
            // line 47
            yield "    ";
        }
        // line 48
        yield "
";
        // line 49
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "properties", [], "any", false, true, false, 49), "when", [], "any", true, true, false, 49) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 49, $this->source); })()), "properties", [], "any", false, false, false, 49), "when", [], "any", false, false, false, 49)))) {
            // line 50
            yield "    ";
            yield from $this->load("@MauticCore/Helper/_tag.html.twig", 50)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["icon" => CoreExtension::getAttribute($this->env, $this->source, ["immediately" => "ri-flashlight-fill", "scroll_slight" => "ri-mouse-fill", "scroll_middle" => "ri-scroll-to-bottom-fill", "scroll_bottom" => "ri-scroll-to-bottom-fill", "leave" => "ri-picture-in-picture-exit-fill"], CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 58
(isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 58, $this->source); })()), "properties", [], "any", false, false, false, 58), "when", [], "any", false, false, false, 58), [], "array", false, false, false, 53), "label" => (("mautic.focus.form.when." . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 59
(isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 59, $this->source); })()), "properties", [], "any", false, false, false, 59), "when", [], "any", false, false, false, 59)) . ".description"), "color" => "blue", "icon_only" => true]]]));
        }
        // line 65
        yield "
";
        // line 66
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "properties", [], "any", false, true, false, 66), "frequency", [], "any", true, true, false, 66) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 66, $this->source); })()), "properties", [], "any", false, false, false, 66), "frequency", [], "any", false, false, false, 66)))) {
            // line 67
            yield "    ";
            yield from $this->load("@MauticCore/Helper/_tag.html.twig", 67)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["icon" => CoreExtension::getAttribute($this->env, $this->source, ["everypage" => "ri-repeat-2-fill", "once" => "ri-repeat-one-fill", "q2min" => "ri-reset-left-line", "q15min" => "replay-15-fill", "hourly" => "ri-history-fill 24-hours-fill", "daily" => "ri-calendar-schedule-fill"], CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 76
(isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 76, $this->source); })()), "properties", [], "any", false, false, false, 76), "frequency", [], "any", false, false, false, 76), [], "array", false, false, false, 70), "label" => (("mautic.focus.form.frequency." . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 77
(isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 77, $this->source); })()), "properties", [], "any", false, false, false, 77), "frequency", [], "any", false, false, false, 77)) . ".description"), "color" => "blue", "icon_only" => true]]]));
        }
        // line 83
        yield "
";
        // line 84
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "properties", [], "any", false, true, false, 84), "timeout", [], "any", true, true, false, 84) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 84, $this->source); })()), "properties", [], "any", false, false, false, 84), "timeout", [], "any", false, false, false, 84)))) {
            // line 85
            yield "    ";
            yield from $this->load("@MauticCore/Helper/_tag.html.twig", 85)->unwrap()->yield(CoreExtension::merge($context, ["tags" => [["label" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 87
(isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 87, $this->source); })()), "properties", [], "any", false, false, false, 87), "timeout", [], "any", false, false, false, 87), "icon" => "ri-timer-fill", "color" => "blue", "attributes" => ["data-toggle" => "tooltip", "data-placement" => "top", "title" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.form.timeout.description")]]]]));
        }
        yield from [];
    }

    // line 100
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_preHeader(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 101
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/page_actions.html.twig", ["item" =>         // line 103
(isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 103, $this->source); })()), "templateButtons" => ["close" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->isGranted("focus:items:view")], "routeBase" => "focus", "targetLabel" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.focus_items")]);
        // line 111
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Modules/category--inline.html.twig", ["category" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 111, $this->source); })()), "category", [], "any", false, false, false, 111)]);
        yield "
";
        // line 112
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticProject/Modules/projects.html.twig");
        yield "
";
        yield from [];
    }

    // line 115
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_actions(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 116
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/page_actions.html.twig", ["item" =>         // line 117
(isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 117, $this->source); })()), "templateButtons" => ["edit" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 119
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 119, $this->source); })()), "focus:items:editown", [], "array", false, false, false, 119), CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 119, $this->source); })()), "focus:items:editother", [], "array", false, false, false, 119), CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 119, $this->source); })()), "createdBy", [], "any", false, false, false, 119)), "clone" => CoreExtension::getAttribute($this->env, $this->source,         // line 120
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 120, $this->source); })()), "focus:items:create", [], "array", false, false, false, 120), "delete" => $this->extensions['Mautic\CoreBundle\Twig\Extension\SecurityExtension']->hasEntityAccess(CoreExtension::getAttribute($this->env, $this->source,         // line 121
(isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 121, $this->source); })()), "focus:items:deleteown", [], "array", false, false, false, 121), CoreExtension::getAttribute($this->env, $this->source, (isset($context["permissions"]) || array_key_exists("permissions", $context) ? $context["permissions"] : (function () { throw new RuntimeError('Variable "permissions" does not exist.', 121, $this->source); })()), "focus:items:deleteother", [], "array", false, false, false, 121), CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 121, $this->source); })()), "createdBy", [], "any", false, false, false, 121))], "routeBase" => "focus", "langVar" => "focus"]);
        yield from [];
    }

    // line 129
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 130
        yield "  ";
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->includeScript("plugins/MauticFocusBundle/Assets/js/focus.js");
        yield "
  <!-- start: box layout -->
  <div class=\"box-layout\">
      <!-- left section -->
      <div class=\"col-md-9 height-auto\">
          <div>
              <!-- form detail header -->
              ";
        // line 137
        yield from $this->load("@MauticCore/Helper/description--expanded.html.twig", 137)->unwrap()->yield(CoreExtension::merge($context, ["description" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 137, $this->source); })()), "description", [], "any", false, false, false, 137)]));
        // line 138
        yield "              <!--/ form detail header -->

              <!-- form detail collapseable -->
              <div class=\"collapse pr-md pl-md\" id=\"focus-details\">
                  <div class=\"pr-md pl-md pb-md\">
                      <div class=\"panel shd-none mb-0\">
                          <table class=\"table table-hover mb-0\" data-view-table data-entity-id=\"";
        // line 144
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 144, $this->source); })()), "id", [], "any", false, false, false, 144), "html", null, true);
        yield "\">
                              <tbody>
                              ";
        // line 146
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/details.html.twig", ["entity" => (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 146, $this->source); })())]);
        yield "
                              </tbody>
                          </table>
                      </div>
                  </div>
              </div>
              <!--/ form detail collapseable -->
          </div>

          <div>
              <!-- form detail collapseable toggler -->
              <div class=\"hr-expand nm\">
                  <span data-toggle=\"tooltip\" title=\"";
        // line 158
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.details"), "html", null, true);
        yield "\">
                      <a href=\"javascript:void(0)\" class=\"arrow text-secondary collapsed\" data-toggle=\"collapse\" data-target=\"#focus-details\"><span class=\"caret\"></span>
                        ";
        // line 160
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.details"), "html", null, true);
        yield "
                      </a>
                  </span>
              </div>
              <!--/ form detail collapseable toggler -->

              <!-- stats -->
              <div class=\"pa-md\">
                  <div class=\"row\">
                      <div class=\"col-sm-12\">
                        ";
        // line 170
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Modules/stat--icon.html.twig", ["stats" => [["title" => "mautic.focus.details.views", "value_attr" => "data-focus-total-views-cell", "value" => "<div class=\"spinner\"><i class=\"ri-loader-3-line ri-spin\"></i></div>", "tooltip" => "mautic.focus.details.views.tooltip", "icon" => "ri-eye-line"], ["title" => "mautic.focus.details.unique_views", "value_attr" => "data-focus-total-unique-views-cell", "value" => "<div class=\"spinner\"><i class=\"ri-loader-3-line ri-spin\"></i></div>", "tooltip" => "mautic.focus.details.unique_views.tooltip", "icon" => "ri-user-6-line"]]]);
        // line 185
        yield "
                          <div class=\"panel\">
                              <div class=\"panel-body box-layout\">
                                  <div class=\"col-xs-4 va-m\">
                                      <h5 class=\"text-white dark-md fw-sb mb-xs\">
                                          <span class=\"ri-line-chart-fill\"></span>
                                          ";
        // line 191
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.graph.stats"), "html", null, true);
        yield "
                                      </h5>
                                  </div>
                                  <div class=\"col-xs-8 va-m\">
                                      ";
        // line 195
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/graph_dateselect.html.twig", ["dateRangeForm" => (isset($context["dateRangeForm"]) || array_key_exists("dateRangeForm", $context) ? $context["dateRangeForm"] : (function () { throw new RuntimeError('Variable "dateRangeForm" does not exist.', 195, $this->source); })()), "class" => "pull-right"]);
        yield "
                                  </div>
                              </div>
                              <div class=\"d-flex fd-column pt-0 pl-15 pb-15 pr-15 min-h-256\">
                                  ";
        // line 199
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/chart.html.twig", ["chartData" => (isset($context["stats"]) || array_key_exists("stats", $context) ? $context["stats"] : (function () { throw new RuntimeError('Variable "stats" does not exist.', 199, $this->source); })()), "chartType" => "line", "chartHeight" => 300]);
        yield "
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
              <!--/ stats -->

              ";
        // line 207
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("details.stats.graph.below", $context);
        yield "

              ";
        // line 209
        if ((array_key_exists("trackables", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["trackables"]) || array_key_exists("trackables", $context) ? $context["trackables"] : (function () { throw new RuntimeError('Variable "trackables" does not exist.', 209, $this->source); })())))) {
            // line 210
            yield "                  <!-- tabs controls -->
                  <ul class=\"nav nav-tabs nav-tabs-contained\">
                      <li class=\"active\">
                          <a href=\"#clicks-container\" role=\"tab\" data-toggle=\"tab\">
                              ";
            // line 214
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.trackable.click_counts"), "html", null, true);
            yield "
                          </a>
                      </li>
                  </ul>
                  <!--/ tabs controls -->

                  <!-- start: tab-content -->
                  <div class=\"tab-content pa-md\">
                      <div class=\"tab-pane active bdr-w-0\" id=\"clicks-container\">
                          ";
            // line 223
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticPage/Trackable/click_counts.html.twig", ["trackables" =>             // line 224
(isset($context["trackables"]) || array_key_exists("trackables", $context) ? $context["trackables"] : (function () { throw new RuntimeError('Variable "trackables" does not exist.', 224, $this->source); })()), "entity" =>             // line 225
(isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 225, $this->source); })()), "channel" => "focus"]);
            // line 227
            yield "
                      </div>
                  </div>
                  <!-- end: tab-content -->
              ";
        }
        // line 232
        yield "
          </div>
      </div>
      <!--/ left section -->

      <!-- right section -->
      <div class=\"col-md-3 bdr-l height-auto\">
          <!-- form HTML -->
          <div class=\"pa-md\">
              ";
        // line 241
        $context["aboveFoldContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 242
            yield "                  <h4 class=\"mb-lg fw-b\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.install.header"), "html", null, true);
            yield "</h4>
                  ";
            // line 243
            yield from $this->load("@MauticCore/Components/pictogram.html.twig", 243)->unwrap()->yield(CoreExtension::merge($context, ["pictogram" => "embed", "size" => 64, "color" => "var(--icon-interactive)"]));
            // line 248
            yield "              ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 249
        yield "
              ";
        // line 250
        $context["belowFoldContent"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 251
            yield "                  <p class=\"mt-lg mb-lg\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.focus.install.description"), "html", null, true);
            yield "</p>
                  <input onclick=\"this.setSelectionRange(0, this.value.length);\" type=\"text\" class=\"form-control\" readonly value=\"&lt;script src=&quot;";
            // line 252
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getUrl("mautic_focus_generate", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 252, $this->source); })()), "id", [], "any", false, false, false, 252)], true), "html", null, true);
            yield "&quot; type=&quot;text/javascript&quot; charset=&quot;utf-8&quot; async=&quot;async&quot;&gt;&lt;/script&gt;\"/>
              ";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 254
        yield "
              ";
        // line 255
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Components/tile.html.twig", ["type" => "expandable-interactive", "aboveFoldContent" =>         // line 257
(isset($context["aboveFoldContent"]) || array_key_exists("aboveFoldContent", $context) ? $context["aboveFoldContent"] : (function () { throw new RuntimeError('Variable "aboveFoldContent" does not exist.', 257, $this->source); })()), "belowFoldContent" =>         // line 258
(isset($context["belowFoldContent"]) || array_key_exists("belowFoldContent", $context) ? $context["belowFoldContent"] : (function () { throw new RuntimeError('Variable "belowFoldContent" does not exist.', 258, $this->source); })())]);
        // line 259
        yield "
          </div>
          <!--/ form HTML -->

          <hr class=\"hr-w-2\" style=\"width:50%\">

          ";
        // line 266
        yield "          <div class=\"panel shd-none bdr-rds-0 bdr-w-0 mb-0\">
              <!-- recent activity -->
              ";
        // line 268
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Helper/recentactivity.html.twig", ["logs" => (isset($context["logs"]) || array_key_exists("logs", $context) ? $context["logs"] : (function () { throw new RuntimeError('Variable "logs" does not exist.', 268, $this->source); })())]);
        yield "
          </div>
      </div>
      <!--/ right section -->
  </div>
  <!--/ end: box layout -->

  <input type=\"hidden\" name=\"entityId\" id=\"entityId\" value=\"";
        // line 275
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["item"]) || array_key_exists("item", $context) ? $context["item"] : (function () { throw new RuntimeError('Variable "item" does not exist.', 275, $this->source); })()), "id", [], "any", false, false, false, 275), "html", null, true);
        yield "\"/>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticFocus/Focus/details.html.twig";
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
        return array (  391 => 275,  381 => 268,  377 => 266,  369 => 259,  367 => 258,  366 => 257,  365 => 255,  362 => 254,  356 => 252,  351 => 251,  349 => 250,  346 => 249,  342 => 248,  340 => 243,  335 => 242,  333 => 241,  322 => 232,  315 => 227,  313 => 225,  312 => 224,  311 => 223,  299 => 214,  293 => 210,  291 => 209,  286 => 207,  275 => 199,  268 => 195,  261 => 191,  253 => 185,  251 => 170,  238 => 160,  233 => 158,  218 => 146,  213 => 144,  205 => 138,  203 => 137,  192 => 130,  185 => 129,  180 => 121,  179 => 120,  178 => 119,  177 => 117,  176 => 116,  169 => 115,  162 => 112,  158 => 111,  156 => 103,  155 => 101,  148 => 100,  142 => 87,  140 => 85,  138 => 84,  135 => 83,  132 => 77,  131 => 76,  129 => 67,  127 => 66,  124 => 65,  121 => 59,  120 => 58,  118 => 50,  116 => 49,  113 => 48,  110 => 47,  108 => 38,  107 => 32,  105 => 30,  103 => 29,  100 => 28,  97 => 27,  95 => 18,  94 => 13,  92 => 11,  90 => 10,  87 => 9,  85 => 8,  78 => 7,  67 => 5,  56 => 3,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticFocus/Focus/details.html.twig", "/var/www/html/mautic/plugins/MauticFocusBundle/Resources/views/Focus/details.html.twig");
    }
}
