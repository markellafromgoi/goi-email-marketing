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

/* @bundles/IntegrationsBundle/EventListener/TimelineSubscriber.php */
class __TwigTemplate_5256e274fdd0d3f6cc2e4cf417634f28 extends Template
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

namespace Mautic\\IntegrationsBundle\\EventListener;

use Mautic\\LeadBundle\\Entity\\LeadEventLogRepository;
use Mautic\\LeadBundle\\Event\\LeadTimelineEvent;
use Mautic\\LeadBundle\\LeadEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class TimelineSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private LeadEventLogRepository \$eventLogRepository,
        private TranslatorInterface \$translator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::TIMELINE_ON_GENERATE => [\x27onTimelineGenerate\x27, 0],
        ];
    }

    public function onTimelineGenerate(LeadTimelineEvent \$event): void
    {
        \$eventType     = \x27integration_sync_issues\x27;
        \$eventTypeName = \$this->translator->trans(\x27mautic.integration.sync.timeline_notices\x27);
        \$event->addEventType(\$eventType, \$eventTypeName);

        if (!\$event->isApplicable(\$eventType)) {
            return;
        }

        \$events = \$this->eventLogRepository->getEvents(\$event->getLead(), \x27integrations\x27, null, \x27sync\x27, \$event->getQueryOptions());

        // Add to counter
        \$event->addToCounter(\$eventType, \$events);

        if (\$event->isEngagementCount()) {
            return;
        }

        // Add the logs to the event array
        foreach (\$events[\x27results\x27] as \$log) {
            \$event->addEvent(
                \$this->getEventEntry(\$log, \$eventType, \$eventTypeName)
            );
        }
    }

    /**
     * @param mixed[] \$log
     *
     * @return mixed[]
     */
    private function getEventEntry(array \$log, string \$eventType, string \$eventTypeName): array
    {
        \$properties = json_decode(\$log[\x27properties\x27], true);

        return [
            \x27event\x27           => \$eventType,
            \x27eventId\x27         => \$eventType.\$log[\x27id\x27],
            \x27eventType\x27       => \$eventTypeName,
            \x27eventLabel\x27      => \$this->translator->trans(
                \x27mautic.integration.sync.user_notification.header\x27,
                [
                    \x27%integration%\x27 => \$properties[\x27integration\x27],
                    \x27%object%\x27      => \$properties[\x27object\x27],
                ]
            ),
            \x27timestamp\x27       => \$log[\x27date_added\x27],
            \x27icon\x27            => \x27ri-refresh-line\x27,
            \x27contactId\x27       => \$log[\x27lead_id\x27],
            \x27contentTemplate\x27 => \x27@Integrations/Timeline/index.html.twig\x27,
            \x27extra\x27           => \$properties,
        ];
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
        return "@bundles/IntegrationsBundle/EventListener/TimelineSubscriber.php";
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
        return new Source("", "@bundles/IntegrationsBundle/EventListener/TimelineSubscriber.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/EventListener/TimelineSubscriber.php");
    }
}
