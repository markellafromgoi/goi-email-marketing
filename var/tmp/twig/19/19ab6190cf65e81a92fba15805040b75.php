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

/* @bundles/WebhookBundle/Service/WebhookService.php */
class __TwigTemplate_ecc91c794232e42b4f669def075bc190 extends Template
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
        yield "<?php

declare(strict_types=1);

namespace Mautic\\WebhookBundle\\Service;

use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\WebhookBundle\\Entity\\Webhook;
use Mautic\\WebhookBundle\\Notificator\\WebhookFailureNotificator;

class WebhookService
{
    public function __construct(private CoreParametersHelper \$coreParametersHelper,
        private WebhookFailureNotificator \$webhookFailureNotificator)
    {
    }

    public function getHealthyWebhookTime(): \\DateTimeImmutable
    {
        \$webHookHealthCheckTime = \$this->coreParametersHelper->get(\x27webhook_health_check_time\x27, 300);

        return (new \\DateTimeImmutable())->modify(sprintf(\x27-%d seconds\x27, \$webHookHealthCheckTime));
    }

    public function isWebhookHealthy(Webhook \$webhook): bool
    {
        \$healthyWebhookTime = \$this->getHealthyWebhookTime();

        return null === \$webhook->getMarkedUnhealthyAt() || (\$webhook->getMarkedUnhealthyAt() < \$healthyWebhookTime);
    }

    public function sendWebhookFailureNotification(Webhook \$webhook, string \$reason): bool
    {
        if (\$this->shouldSendFailureNotification(\$webhook)) {
            \$this->webhookFailureNotificator->send(\$webhook, \$reason);

            return true;
        }

        return false;
    }

    private function shouldSendFailureNotification(Webhook \$webhook): bool
    {
        return \$this->isFailingMoreThanThresholdTime(\$webhook) && \$this->shouldSendNotificationNow(\$webhook);
    }

    private function isFailingMoreThanThresholdTime(Webhook \$webhook): bool
    {
        if (null === \$webhook->getUnHealthySince()) {
            return false;
        }
        \$webhookFailureNotificationTime = \$this->coreParametersHelper->get(\x27first_webhook_failure_notification_time\x27, 3600);
        \$healthyWebhookTime             = (new \\DateTimeImmutable())->modify(sprintf(\x27-%d seconds\x27, \$webhookFailureNotificationTime));

        return \$webhook->getUnHealthySince() < \$healthyWebhookTime;
    }

    private function shouldSendNotificationNow(Webhook \$webhook): bool
    {
        if (null === \$webhook->getLastNotificationSentAt()) {
            return true;
        }
        \$webhookFailureNotificationInterval = \$this->coreParametersHelper->get(\x27webhook_failure_notification_interval\x27, 86400);
        \$healthyWebhookTime                 = (new \\DateTimeImmutable())->modify(sprintf(\x27-%d seconds\x27, \$webhookFailureNotificationInterval));

        return \$webhook->getLastNotificationSentAt() < \$healthyWebhookTime;
    }
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/WebhookBundle/Service/WebhookService.php";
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
        return new Source("", "@bundles/WebhookBundle/Service/WebhookService.php", "/var/www/html/mautic/app/bundles/WebhookBundle/Service/WebhookService.php");
    }
}
