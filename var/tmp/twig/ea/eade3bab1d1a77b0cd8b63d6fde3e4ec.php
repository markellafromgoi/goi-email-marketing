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

/* @bundles/PointBundle/EventListener/LeadSubscriber.php */
class __TwigTemplate_f8153d7f9f47eb257f185b47a7d41a94 extends Template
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

namespace Mautic\\PointBundle\\EventListener;

use Mautic\\LeadBundle\\Entity\\PointsChangeLogRepository;
use Mautic\\LeadBundle\\Event\\LeadEvent;
use Mautic\\LeadBundle\\Event\\LeadMergeEvent;
use Mautic\\LeadBundle\\Event\\LeadTimelineEvent;
use Mautic\\LeadBundle\\Event\\PointsChangeEvent;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\PointBundle\\Entity\\LeadPointLogRepository;
use Mautic\\PointBundle\\Entity\\LeadTriggerLogRepository;
use Mautic\\PointBundle\\Model\\TriggerModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class LeadSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private TriggerModel \$triggerModel,
        private TranslatorInterface \$translator,
        private PointsChangeLogRepository \$pointsChangeLogRepository,
        private LeadPointLogRepository \$leadPointLogRepository,
        private LeadTriggerLogRepository \$leadTriggerLogRepository,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::LEAD_POINTS_CHANGE   => [\x27onLeadPointsChange\x27, 0],
            LeadEvents::TIMELINE_ON_GENERATE => [\x27onTimelineGenerate\x27, 0],
            LeadEvents::LEAD_POST_MERGE      => [\x27onLeadMerge\x27, 0],
            LeadEvents::LEAD_POST_SAVE       => [\x27onLeadSave\x27, -1],
        ];
    }

    /**
     * Trigger applicable events for the lead.
     */
    public function onLeadPointsChange(PointsChangeEvent \$event): void
    {
        \$this->triggerModel->triggerEvents(\$event->getLead());
    }

    /**
     * Handle point triggers for new leads (including 0 point triggers).
     */
    public function onLeadSave(LeadEvent \$event): void
    {
        if (\$event->isNew()) {
            \$this->triggerModel->triggerEvents(\$event->getLead());
        }
    }

    /**
     * Compile events for the lead timeline.
     */
    public function onTimelineGenerate(LeadTimelineEvent \$event): void
    {
        // Set available event types
        \$eventTypeKey  = \x27point.gained\x27;
        \$eventTypeName = \$this->translator->trans(\x27mautic.point.event.gained\x27);
        \$event->addEventType(\$eventTypeKey, \$eventTypeName);
        \$event->addSerializerGroup(\x27pointList\x27);

        if (!\$event->isApplicable(\$eventTypeKey)) {
            return;
        }

        \$logs = \$this->pointsChangeLogRepository->getLeadTimelineEvents(\$event->getLeadId(), \$event->getQueryOptions());

        // Add to counter
        \$event->addToCounter(\$eventTypeKey, \$logs);

        if (!\$event->isEngagementCount()) {
            // Add the logs to the event array
            foreach (\$logs[\x27results\x27] as \$log) {
                \$eventLabel = \$log[\x27eventName\x27].\x27 / \x27.\$log[\x27delta\x27];
                if (!empty(\$log[\x27groupName\x27])) {
                    \$eventLabel .= \x27 (\x27.\$log[\x27groupName\x27].\x27)\x27;
                }

                \$event->addEvent(
                    [
                        \x27event\x27      => \$eventTypeKey,
                        \x27eventId\x27    => \$eventTypeKey.\$log[\x27id\x27],
                        \x27eventLabel\x27 => \$eventLabel,
                        \x27eventType\x27  => \$eventTypeName,
                        \x27timestamp\x27  => \$log[\x27dateAdded\x27],
                        \x27extra\x27      => [
                            \x27log\x27 => \$log,
                        ],
                        \x27icon\x27      => \x27ri-calculator-line\x27,
                        \x27contactId\x27 => \$log[\x27lead_id\x27],
                    ]
                );
            }
        }
    }

    public function onLeadMerge(LeadMergeEvent \$event): void
    {
        \$this->leadPointLogRepository->updateLead(
            \$event->getLoser()->getId(),
            \$event->getVictor()->getId()
        );

        \$this->leadTriggerLogRepository->updateLead(
            \$event->getLoser()->getId(),
            \$event->getVictor()->getId()
        );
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
        return "@bundles/PointBundle/EventListener/LeadSubscriber.php";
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
        return new Source("", "@bundles/PointBundle/EventListener/LeadSubscriber.php", "/var/www/html/mautic/app/bundles/PointBundle/EventListener/LeadSubscriber.php");
    }
}
