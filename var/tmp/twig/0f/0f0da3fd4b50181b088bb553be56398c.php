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

/* @MauticCore/Default/navbar.html.twig */
class __TwigTemplate_c4a5d5d45c24475e3a8efd554c6c287d extends Template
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
        yield "<div class=\"loading-bar\">
    ";
        // line 2
        yield $this->env->getExtension('Symfony\Bridge\Twig\Extension\TranslationExtension')->trans("mautic.core.loading", [], "messages");
        // line 3
        yield "</div>

<div class=\"navbar-nocollapse\">
    <!-- start: left nav -->
    <ul class=\"nav navbar-nav navbar-left\">
        <li class=\"visible-xs\">
            <a href=\"javascript: void(0);\" data-toggle=\"sidebar\" data-direction=\"ltr\">
                <i class=\"ri-menu-line fs-16\"></i>
            </a>
        </li>
        <!-- brand -->
         <li>
            <a class=\"pa-0\" href=\"";
        // line 15
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_dashboard_index");
        yield "\">
                <div class=\"brand-logo--desktop mautic-brand hidden-xs pl-md pr-lg\">
                    ";
        // line 17
        yield Twig\Extension\CoreExtension::source($this->env, "@MauticCore/Assets/images/logo--expanded.svg");
        yield "
                </div>
                <div class=\"brand-logo--mobile mautic-brand visible-xs pr-sm\">
                    ";
        // line 20
        yield Twig\Extension\CoreExtension::source($this->env, "@MauticCore/Assets/images/logo--minimized.svg");
        yield "
                </div>
            </a>
            <!--/ brand -->
         </li>
        ";
        // line 25
        yield from $this->load("@MauticCore/Helper/button.html.twig", 25)->unwrap()->yield(CoreExtension::merge($context, ["buttons" => [["label" => "mautic.core.search_everything", "tooltip_placement" => "right", "variant" => "ghost", "icon" => "ri-search-line ri-xl", "icon_only" => true, "attributes" => ["type" => "button", "data-toggle" => "modal", "data-target" => "#gsearchModal", "class" => "search-button"]]]]));
        // line 42
        yield "
    </ul>
    <!--/ end: left nav -->

    <!-- start: right nav -->
    <ul class=\"nav navbar-nav navbar-right\">
        ";
        // line 48
        yield $this->env->getRuntime('Symfony\Bridge\Twig\Extension\HttpKernelRuntime')->renderFragment(Symfony\Bridge\Twig\Extension\HttpKernelExtension::controller("Mautic\\CoreBundle\\Controller\\DefaultController::notificationsAction"));
        yield "
        ";
        // line 49
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Menu/quick_help.html.twig");
        yield "
        ";
        // line 50
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\MenuExtension']->menuRender("admin");
        yield "
        ";
        // line 51
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Menu/profile.html.twig");
        yield "
    </ul>
    <div class=\"navbar-toolbar pull-right mt-15 mr-10\">
    ";
        // line 54
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ButtonExtension']->reset(Twig\Extension\CoreExtension::constant("Mautic\\CoreBundle\\Twig\\Helper\\ButtonHelper::LOCATION_NAVBAR"));
        yield "
    ";
        // line 55
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ButtonExtension']->render();
        yield "
    </div>

    <!--/ end: right nav -->
</div>
<!--/ end: navbar nocollapse -->
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Default/navbar.html.twig";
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
        return array (  112 => 55,  108 => 54,  102 => 51,  98 => 50,  94 => 49,  90 => 48,  82 => 42,  80 => 25,  72 => 20,  66 => 17,  61 => 15,  47 => 3,  45 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Default/navbar.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Default/navbar.html.twig");
    }
}
