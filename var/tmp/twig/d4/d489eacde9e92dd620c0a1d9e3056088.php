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

/* @MauticNotification/Notification/preview.html.twig */
class __TwigTemplate_bc6c60f4f28f9a59d215eb3b1fb68da1 extends Template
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
  <div class=\"notification-preview__body ";
            // line 8
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["notification"]) || array_key_exists("notification", $context) ? $context["notification"] : (function () { throw new RuntimeError('Variable "notification" does not exist.', 8, $this->source); })()), "url", [], "any", false, false, false, 8)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("animation--grow") : (""));
            yield "\">
    <div class=\"notification-preview__container\">
      <div class=\"notification-preview__notification notification-preview__notification--web\">
        <span class=\"notification-preview__before\"></span>
        <div class=\"d-flex gap-md ai-center\">
            <div class=\"notification-preview__icon\">
              <i class=\"ri-safari-fill\"></i>
            </div>
            <div class=\"notification-preview__content\">
              <h3 class=\"notification-preview__title type-heading-02\">";
            // line 17
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["notification"] ?? null), "heading", [], "any", true, true, false, 17)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["notification"]) || array_key_exists("notification", $context) ? $context["notification"] : (function () { throw new RuntimeError('Variable "notification" does not exist.', 17, $this->source); })()), "heading", [], "any", false, false, false, 17), $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.notification.preview.notification"))) : ($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.notification.preview.notification"))), "html", null, true);
            yield "</h3>
              <p class=\"notification-preview__message type-body-01 mb-xs\">";
            // line 18
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["notification"] ?? null), "message", [], "any", true, true, false, 18)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["notification"]) || array_key_exists("notification", $context) ? $context["notification"] : (function () { throw new RuntimeError('Variable "notification" does not exist.', 18, $this->source); })()), "message", [], "any", false, false, false, 18), $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.notification.preview.message"))) : ($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.notification.preview.message"))), "html", null, true);
            yield "</p>
              <span class=\"notification-preview__more type-label-01\">";
            // line 19
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.notification.preview.source.web_browser"), "html", null, true);
            yield " • ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.notification.preview.source.example_com"), "html", null, true);
            yield "</span>
            </div>
        </div>
        ";
            // line 22
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["notification"]) || array_key_exists("notification", $context) ? $context["notification"] : (function () { throw new RuntimeError('Variable "notification" does not exist.', 22, $this->source); })()), "button", [], "any", false, false, false, 22)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 23
                yield "        <div class=\"notification-preview__button\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["notification"]) || array_key_exists("notification", $context) ? $context["notification"] : (function () { throw new RuntimeError('Variable "notification" does not exist.', 23, $this->source); })()), "button", [], "any", false, false, false, 23), "html", null, true);
                yield "</div>
        ";
            }
            // line 25
            yield "
      </div>
    </div>
  </div>
</div>
";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 31
        yield "
";
        // line 32
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["notification"]) || array_key_exists("notification", $context) ? $context["notification"] : (function () { throw new RuntimeError('Variable "notification" does not exist.', 32, $this->source); })()), "url", [], "any", false, false, false, 32)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 33
            yield "<a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["notification"]) || array_key_exists("notification", $context) ? $context["notification"] : (function () { throw new RuntimeError('Variable "notification" does not exist.', 33, $this->source); })()), "url", [], "any", false, false, false, 33), "html", null, true);
            yield "\" class=\"notification-preview-wrapper\" target=\"_blank\">
    ";
            // line 34
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["notificationWrapper"]) || array_key_exists("notificationWrapper", $context) ? $context["notificationWrapper"] : (function () { throw new RuntimeError('Variable "notificationWrapper" does not exist.', 34, $this->source); })()), "html", null, true);
            yield "
</a>
";
        } else {
            // line 37
            yield "    ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["notificationWrapper"]) || array_key_exists("notificationWrapper", $context) ? $context["notificationWrapper"] : (function () { throw new RuntimeError('Variable "notificationWrapper" does not exist.', 37, $this->source); })()), "html", null, true);
            yield "
";
        }
        // line 39
        yield "
<style>
</style>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticNotification/Notification/preview.html.twig";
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
        return array (  117 => 39,  111 => 37,  105 => 34,  100 => 33,  98 => 32,  95 => 31,  86 => 25,  80 => 23,  78 => 22,  70 => 19,  66 => 18,  62 => 17,  50 => 8,  47 => 7,  45 => 6,  42 => 5,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticNotification/Notification/preview.html.twig", "/var/www/html/mautic/app/bundles/NotificationBundle/Resources/views/Notification/preview.html.twig");
    }
}
