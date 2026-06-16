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

/* @MauticWebhook/Notifications/webhook-killed.html.twig */
class __TwigTemplate_4cee080f37b0896cb9a4e937bf7cf5f3 extends Template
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
        // line 2
        yield "<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
</head>
<body>
<p>Dear User,</p>
<p>We wanted to bring to your attention that we\x27ve detected a failure in one of your configured webhook so we unpublished it automatically. This issue has been ongoing for a significant period and requires your immediate attention to prevent potential disruptions.</p>

<h2>Details of the Issue:</h2>
<div class=\"content\">
    <p><strong>Webhook Name/ID:</strong>
        <a href=\"";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_webhook_action", ["objectAction" => "view", "objectId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["webhook"]) || array_key_exists("webhook", $context) ? $context["webhook"] : (function () { throw new RuntimeError('Variable "webhook" does not exist.', 15, $this->source); })()), "id", [], "any", false, false, false, 15)]), "html", null, true);
        yield "\">
            ";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["webhook"]) || array_key_exists("webhook", $context) ? $context["webhook"] : (function () { throw new RuntimeError('Variable "webhook" does not exist.', 16, $this->source); })()), "name", [], "any", false, false, false, 16), "html", null, true);
        yield "
        </a>
    </p>
    <p><strong>Failure Started At:</strong> ";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["failing_since"]) || array_key_exists("failing_since", $context) ? $context["failing_since"] : (function () { throw new RuntimeError('Variable "failing_since" does not exist.', 19, $this->source); })()), "html", null, true);
        yield " (UTC)</p>
    <p><strong>Current Status:</strong> Failing</p>
</div>

<h2>Recommended Action:</h2>
<div class=\"content\">
    <ul>
        <li>Review the webhook configuration and ensure that the endpoint URL is correct and reachable.</li>
        <li>Check any related server logs for error messages that might indicate the cause of the failure.</li>
        <li>Please verify the authentication credentials, if required by the webhook endpoint.</li>
    </ul>
    <p>Our technical support team is available to assist you if necessary.</p>
    <p>By resolving this promptly, you can prevent further complications from arising.</p>
</div>

<p class=\"footer\">Thank you for your attention to this matter.</p>

<p>Best Regards,</p>
<p>";
        // line 37
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["signature_from_name"]) || array_key_exists("signature_from_name", $context) ? $context["signature_from_name"] : (function () { throw new RuntimeError('Variable "signature_from_name" does not exist.', 37, $this->source); })()), "html", null, true);
        yield "</p>
</body>
</html>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticWebhook/Notifications/webhook-killed.html.twig";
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
        return array (  88 => 37,  67 => 19,  61 => 16,  57 => 15,  42 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticWebhook/Notifications/webhook-killed.html.twig", "/var/www/html/mautic/app/bundles/WebhookBundle/Resources/views/Notifications/webhook-killed.html.twig");
    }
}
