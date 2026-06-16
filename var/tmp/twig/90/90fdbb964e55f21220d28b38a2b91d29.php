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

/* @bundles/WebhookBundle/Notificator/WebhookFailureNotificator.php */
class __TwigTemplate_179ea826bf3967c1bb5f1d442616f56f extends Template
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

namespace Mautic\\WebhookBundle\\Notificator;

use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\WebhookBundle\\Entity\\Webhook;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class WebhookFailureNotificator
{
    public function __construct(
        private WebhookNotificationSender \$sender,
        private TranslatorInterface \$translator,
    ) {
    }

    /**
     * @param string \$reason Translatable key
     */
    public function send(Webhook \$webhook, string \$reason): void
    {
        \$subject = \$this->translator->trans(\x27mautic.webhook.failing\x27, [
            \x27%webhook%\x27 => \$webhook->getName(),
        ]);
        \$reason  = \$this->translator->trans(\$reason);
        \$details = [
            \x27reason\x27              => \$reason,
            \x27webhook\x27             => \$webhook,
            \x27failing_since\x27       => \$webhook->getUnHealthySince()->format(DateTimeHelper::FORMAT_DB),
            \x27signature_from_name\x27 => \$this->sender->getFromNameForSignature(),
        ];

        \$this->sender->send(\$webhook, \$subject, \x27@MauticWebhook/Notifications/webhook-failing.html.twig\x27, \$details);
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
        return "@bundles/WebhookBundle/Notificator/WebhookFailureNotificator.php";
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
        return new Source("", "@bundles/WebhookBundle/Notificator/WebhookFailureNotificator.php", "/var/www/html/mautic/app/bundles/WebhookBundle/Notificator/WebhookFailureNotificator.php");
    }
}
