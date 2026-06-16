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

/* @bundles/WebhookBundle/Views/Notifications/webhook-failing.html.php */
class __TwigTemplate_2a8a7c228e19a01c33a521c1b689630c extends Template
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
        yield "<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
</head>
<body>
<p>Dear User,</p>
<p>We wanted to bring to your attention that we\x27ve detected a failure in one of your configured webhooks. This issue has been ongoing for a significant period and requires your immediate attention to prevent potential disruptions.</p>

<h2>Details of the Issue:</h2>
<div class=\"content\">
    <p><strong>Webhook Name/ID:</strong>
        <a href=\"<?php echo \$view[\x27router\x27]->url(\x27mautic_webhook_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$webhook->getId()]); ?>\">
            <?php echo \$webhook->getName(); ?>
        </a>
    </p>
    <p><strong>Failure Started At:</strong> <?php echo \$failing_since.\x27 (UTC)\x27; ?></p>
    <p><strong>Current Status:</strong> Failing</p>
</div>

<h2>Recommended Action:</h2>
<div class=\"content\">
    <ul>
        <li>Review the webhook configuration and ensure that the endpoint URL is correct and reachable.</li>
        <li>Check any related server logs for error messages that might indicate the cause of the failure.</li>
        <li>Please verify the authentication credentials, if required by the webhook endpoint.</li>
        <li>Consider temporarily disabling the webhook to prevent further alerts while you resolve the issue.</li>
    </ul>
    <p>Our technical support team is available to assist you if necessary.</p>
    <p>By resolving this promptly, you can prevent further complications from arising.</p>
</div>

<p class=\"footer\">Thank you for your attention to this matter.</p>

<p>Best Regards,</p>
<p><?php echo \$signature_from_name; ?></p>
</body>
</html>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/WebhookBundle/Views/Notifications/webhook-failing.html.php";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@bundles/WebhookBundle/Views/Notifications/webhook-failing.html.php", "/var/www/html/mautic/app/bundles/WebhookBundle/Views/Notifications/webhook-failing.html.php");
    }
}
