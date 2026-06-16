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

/* @MauticCore/Helper/publishstatus_badge.html.twig */
class __TwigTemplate_a590725934ac3c9cf354a1f7c486fe1c extends Template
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
        $context["statusColors"] = ["published" => ["icon" => "success", "text" => "green"], "unpublished" => ["icon" => "danger", "text" => "red"], "expired" => ["icon" => "info", "text" => "blue"], "pending" => ["icon" => "info", "text" => "blue"], "sent" => ["icon" => "info", "text" => "blue"], "sending" => ["icon" => "success", "text" => "green"]];
        // line 9
        yield "
";
        // line 11
        $context["labelMappings"] = ["available" => ["published" => "mautic.core.form.available", "pending" => "mautic.core.form.not_yet_available", "expired" => "mautic.core.form.no_longer_available", "unpublished" => "mautic.core.form.unavailable", "sent" => "mautic.email.stat.sent", "sending" => "mautic.core.form.sending"], "sending" => ["published" => "mautic.core.form.sending", "pending" => "mautic.core.form.scheduled_to_send", "expired" => "mautic.core.form.sending_expired", "unpublished" => "mautic.core.form.unavailable", "sent" => "mautic.email.stat.sent", "sending" => "mautic.core.form.sending"], "active" => ["published" => "mautic.core.form.active", "pending" => "mautic.core.form.pending", "expired" => "mautic.core.form.expired", "unpublished" => "mautic.core.form.inactive", "sent" => "mautic.email.stat.sent", "sending" => "mautic.core.form.sending"]];
        // line 37
        yield "
";
        // line 38
        $context["sendingStatus"] = ((array_key_exists("sendingStatus", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["sendingStatus"]) || array_key_exists("sendingStatus", $context) ? $context["sendingStatus"] : (function () { throw new RuntimeError('Variable "sendingStatus" does not exist.', 38, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, (isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 38, $this->source); })()), "getPublishStatus", [], "method", false, false, false, 38))) : (CoreExtension::getAttribute($this->env, $this->source, (isset($context["entity"]) || array_key_exists("entity", $context) ? $context["entity"] : (function () { throw new RuntimeError('Variable "entity" does not exist.', 38, $this->source); })()), "getPublishStatus", [], "method", false, false, false, 38)));
        // line 39
        yield "
";
        // line 40
        $context["labelTextKey"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["labelMappings"]) || array_key_exists("labelMappings", $context) ? $context["labelMappings"] : (function () { throw new RuntimeError('Variable "labelMappings" does not exist.', 40, $this->source); })()), ((array_key_exists("status", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["status"]) || array_key_exists("status", $context) ? $context["status"] : (function () { throw new RuntimeError('Variable "status" does not exist.', 40, $this->source); })()), "active")) : ("active")), [], "array", false, false, false, 40), (isset($context["sendingStatus"]) || array_key_exists("sendingStatus", $context) ? $context["sendingStatus"] : (function () { throw new RuntimeError('Variable "sendingStatus" does not exist.', 40, $this->source); })()), [], "array", false, false, false, 40);
        // line 41
        yield "
<div class=\"label label-";
        // line 42
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["statusColors"]) || array_key_exists("statusColors", $context) ? $context["statusColors"] : (function () { throw new RuntimeError('Variable "statusColors" does not exist.', 42, $this->source); })()), (isset($context["sendingStatus"]) || array_key_exists("sendingStatus", $context) ? $context["sendingStatus"] : (function () { throw new RuntimeError('Variable "sendingStatus" does not exist.', 42, $this->source); })()), [], "array", false, false, false, 42), "text", [], "any", false, false, false, 42), "html", null, true);
        yield " d-inline-flex ai-center gap-xs fw-b\"";
        if ((array_key_exists("simplified", $context) && (isset($context["simplified"]) || array_key_exists("simplified", $context) ? $context["simplified"] : (function () { throw new RuntimeError('Variable "simplified" does not exist.', 42, $this->source); })()))) {
            yield " size=\"sm\"";
        }
        yield ">
    ";
        // line 43
        if ((($tmp =  !(array_key_exists("simplified", $context) && (isset($context["simplified"]) || array_key_exists("simplified", $context) ? $context["simplified"] : (function () { throw new RuntimeError('Variable "simplified" does not exist.', 43, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 44
            yield "        <span aria-hidden=\"true\" focusable=\"false\" class=\"bg-";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["statusColors"]) || array_key_exists("statusColors", $context) ? $context["statusColors"] : (function () { throw new RuntimeError('Variable "statusColors" does not exist.', 44, $this->source); })()), (isset($context["sendingStatus"]) || array_key_exists("sendingStatus", $context) ? $context["sendingStatus"] : (function () { throw new RuntimeError('Variable "sendingStatus" does not exist.', 44, $this->source); })()), [], "array", false, false, false, 44), "icon", [], "any", false, false, false, 44), "html", null, true);
            yield " publishstatus_pulse\">
        </span>
    ";
        }
        // line 47
        yield "    ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((isset($context["labelTextKey"]) || array_key_exists("labelTextKey", $context) ? $context["labelTextKey"] : (function () { throw new RuntimeError('Variable "labelTextKey" does not exist.', 47, $this->source); })())), "html", null, true);
        yield "
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticCore/Helper/publishstatus_badge.html.twig";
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
        return array (  79 => 47,  72 => 44,  70 => 43,  62 => 42,  59 => 41,  57 => 40,  54 => 39,  52 => 38,  49 => 37,  47 => 11,  44 => 9,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticCore/Helper/publishstatus_badge.html.twig", "/var/www/html/mautic/app/bundles/CoreBundle/Resources/views/Helper/publishstatus_badge.html.twig");
    }
}
