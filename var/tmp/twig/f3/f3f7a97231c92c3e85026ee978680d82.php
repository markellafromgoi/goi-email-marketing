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

/* @bundles/LeadBundle/EventListener/TimelineEventLogTrait.php */
class __TwigTemplate_84e95cac755acb775579fc8679f583a8 extends Template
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

namespace Mautic\\LeadBundle\\EventListener;

use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Entity\\LeadEventLogRepository;
use Mautic\\LeadBundle\\Event\\LeadTimelineEvent;

trait TimelineEventLogTrait
{
    /**
     * @var Translator
     */
    private \$translator;

    /**
     * @var LeadEventLogRepository
     */
    private \$eventLogRepository;

    private function addEvents(LeadTimelineEvent \$event, \$eventType, \$eventTypeName, \$icon, \$bundle = null, \$object = null, \$action = null, \$contentTemplate = null): void
    {
        \$eventTypeName = \$this->translator->trans(\$eventTypeName);
        \$event->addEventType(\$eventType, \$eventTypeName);

        if (!\$event->isApplicable(\$eventType)) {
            return;
        }

        \$events = \$this->eventLogRepository->getEvents(\$event->getLead(), \$bundle, \$object, \$action, \$event->getQueryOptions());

        // Add to counter
        \$event->addToCounter(\$eventType, \$events);

        if (\$event->isEngagementCount()) {
            return;
        }

        // Add the logs to the event array
        foreach (\$events[\x27results\x27] as \$log) {
            \$event->addEvent(
                \$this->getEventEntry(\$log, \$eventType, \$eventTypeName, \$icon, \$contentTemplate)
            );
        }
    }

    private function getEventEntry(array \$log, \$eventType, \$eventTypeName, \$icon, \$contentTemplate): array
    {
        \$properties = json_decode(\$log[\x27properties\x27], true);

        \$entry = [
            \x27event\x27      => \$eventType,
            \x27eventId\x27    => \$eventType.\$log[\x27id\x27],
            \x27eventType\x27  => \$eventTypeName,
            \x27eventLabel\x27 => \$this->getSourceName(\$log, \$eventType),
            \x27timestamp\x27  => \$log[\x27date_added\x27],
            \x27icon\x27       => \$icon,
            \x27contactId\x27  => \$log[\x27lead_id\x27],
            \x27extra\x27      => \$properties,
        ];

        if (\$contentTemplate) {
            \$entry[\x27contentTemplate\x27] = \$contentTemplate;
        }

        return \$entry;
    }

    /**
     * @return string
     */
    private function getSourceName(array \$log, \$eventType)
    {
        \$properties = json_decode(\$log[\x27properties\x27], true);

        if (!empty(\$properties[\x27object_description\x27])) {
            \$customString = \x27mautic.lead.timeline.\x27.\$eventType.\x27_by_object\x27;
            if (\$this->translator->hasId(\$customString)) {
                return \$this->translator->trans(
                    \$customString,
                    [
                        \x27%name%\x27 => \$properties[\x27object_description\x27],
                    ]
                );
            }

            \$customString = \x27mautic.lead.timeline.\x27.\$eventType.\x27_\x27.\$log[\x27action\x27].\x27_by_object\x27;
            if (\$this->translator->hasId(\$customString)) {
                return \$this->translator->trans(
                    \$customString,
                    [
                        \x27%name%\x27 => \$properties[\x27object_description\x27],
                    ]
                );
            }
        }

        \$customString = \x27mautic.lead.timeline.\x27.\$log[\x27bundle\x27].\x27.\x27.\$log[\x27object\x27];
        if (\$this->translator->hasId(\$customString)) {
            return \$this->translator->trans(\$customString);
        }

        \$customString = \x27mautic.lead.timeline.\x27.\$log[\x27bundle\x27].\x27.\x27.\$log[\x27object\x27].\x27.\x27.\$log[\x27action\x27];
        if (\$this->translator->hasId(\$customString)) {
            return \$this->translator->trans(\$customString);
        }

        return \$this->translator->trans(
            \x27mautic.lead.timeline.\x27.\$eventType,
            [
                \x27%bundle%\x27 => \$log[\x27bundle\x27],
                \x27%object%\x27 => \$log[\x27object\x27],
                \x27%action%\x27 => \$log[\x27action\x27],
            ]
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
        return "@bundles/LeadBundle/EventListener/TimelineEventLogTrait.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/TimelineEventLogTrait.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/TimelineEventLogTrait.php");
    }
}
