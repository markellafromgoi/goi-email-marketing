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

/* @bundles/WebhookBundle/Event/WebhookNotificationEvent.php */
class __TwigTemplate_de8d9d77490f5f2fd51a87704cb93d1f extends Template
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

namespace Mautic\\WebhookBundle\\Event;

use Mautic\\WebhookBundle\\Entity\\Webhook;
use Symfony\\Contracts\\EventDispatcher\\Event;

class WebhookNotificationEvent extends Event
{
    private bool \$canSend = true;

    public function __construct(private Webhook \$webhook)
    {
    }

    public function getWebhook(): Webhook
    {
        return \$this->webhook;
    }

    public function setCanSend(bool \$canSend): void
    {
        \$this->canSend  = \$canSend;
    }

    public function canSend(): bool
    {
        return \$this->canSend;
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
        return "@bundles/WebhookBundle/Event/WebhookNotificationEvent.php";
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
        return new Source("", "@bundles/WebhookBundle/Event/WebhookNotificationEvent.php", "/var/www/html/mautic/app/bundles/WebhookBundle/Event/WebhookNotificationEvent.php");
    }
}
