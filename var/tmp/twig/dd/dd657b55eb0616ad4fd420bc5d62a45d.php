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

/* @MauticNotification/MobileNotification/preview.html.twig */
class __TwigTemplate_1bbcd70507388f4052125cab9eb8a899 extends Template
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
        // line 5
        yield "
";
        // line 6
        $context["notificationWrapper"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 7
            yield "<div class=\"notification-preview\">
  <div class=\"notification-preview__body animation--grow\">
      <div class=\"notification-preview__container\">
        <div class=\"notification-preview__notification\">
          <span class=\"notification-preview__before\"></span>
          <header class=\"notification-preview__header\">
            <div class=\"notification-preview__heading tt-u\">";
            // line 13
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::default($this->extensions['Mautic\CoreBundle\Twig\Extension\ConfigExtension']->get("brand_name"), ""), "html", null, true);
            yield "</div>
            <span class=\"notification-preview__timestamp\">";
            // line 14
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.now"), "html", null, true);
            yield "</span>
          </header>
          <div class=\"notification-preview__content\">
            <span class=\"notification-preview__title fw-sb\">";
            // line 17
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["notification"]) || array_key_exists("notification", $context) ? $context["notification"] : (function () { throw new RuntimeError('Variable "notification" does not exist.', 17, $this->source); })()), "heading", [], "any", false, false, false, 17), "html", null, true);
            yield "</span>
            ";
            // line 18
            if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["notification"] ?? null), "mobileSettings", [], "any", false, true, false, 18), "ios_subtitle", [], "any", true, true, false, 18)) {
                // line 19
                yield "            <span class=\"notification-preview__subtitle fw-sb\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["notification"]) || array_key_exists("notification", $context) ? $context["notification"] : (function () { throw new RuntimeError('Variable "notification" does not exist.', 19, $this->source); })()), "mobileSettings", [], "any", false, false, false, 19), "ios_subtitle", [], "any", false, false, false, 19), "html", null, true);
                yield "</span>
            ";
            }
            // line 21
            yield "            <span class=\"notification-preview__message\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["notification"]) || array_key_exists("notification", $context) ? $context["notification"] : (function () { throw new RuntimeError('Variable "notification" does not exist.', 21, $this->source); })()), "message", [], "any", false, false, false, 21), "html", null, true);
            yield "</span>
            <span class=\"notification-preview__more\">";
            // line 22
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.notification.preview.more_notifications"), "html", null, true);
            yield "</span>
          </div>
        </div>
      </div>
    </div>
    <div class=\"notification-preview__body\">
      <div class=\"notification-preview__container\">
        <div class=\"notification-preview__notification\">
          <span class=\"notification-preview__before\" style=\"top: -294.15px;\"></span>
        </div>
      </div>
    </div>
    <div class=\"notification-preview__body\">
      <div class=\"notification-preview__container\">
      <div class=\"notification-preview__notification\">
        <span class=\"notification-preview__before\" style=\"top: -310.625px;\"></span>
      </div>
        </div>
    </div>
</div>
";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 43
        yield "
";
        // line 44
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["notification"]) || array_key_exists("notification", $context) ? $context["notification"] : (function () { throw new RuntimeError('Variable "notification" does not exist.', 44, $this->source); })()), "url", [], "any", false, false, false, 44)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 45
            yield "<a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["notification"]) || array_key_exists("notification", $context) ? $context["notification"] : (function () { throw new RuntimeError('Variable "notification" does not exist.', 45, $this->source); })()), "url", [], "any", false, false, false, 45), "html", null, true);
            yield "\" class=\"notification-wrapper\" target=\"_blank\">
    ";
            // line 46
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["notificationWrapper"]) || array_key_exists("notificationWrapper", $context) ? $context["notificationWrapper"] : (function () { throw new RuntimeError('Variable "notificationWrapper" does not exist.', 46, $this->source); })()), "html", null, true);
            yield "
</a>
";
        } else {
            // line 49
            yield "    ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["notificationWrapper"]) || array_key_exists("notificationWrapper", $context) ? $context["notificationWrapper"] : (function () { throw new RuntimeError('Variable "notificationWrapper" does not exist.', 49, $this->source); })()), "html", null, true);
            yield "
";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticNotification/MobileNotification/preview.html.twig";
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
        return array (  123 => 49,  117 => 46,  112 => 45,  110 => 44,  107 => 43,  82 => 22,  77 => 21,  71 => 19,  69 => 18,  65 => 17,  59 => 14,  55 => 13,  47 => 7,  45 => 6,  42 => 5,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticNotification/MobileNotification/preview.html.twig", "/var/www/html/mautic/app/bundles/NotificationBundle/Resources/views/MobileNotification/preview.html.twig");
    }
}
