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

/* @bundles/DynamicContentBundle/EventListener/LeadSubscriber.php */
class __TwigTemplate_e95f5a3bcfa041b4bfcf07e1b7bbaaf7 extends Template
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

namespace Mautic\\DynamicContentBundle\\EventListener;

use Mautic\\DynamicContentBundle\\Entity\\StatRepository;
use Mautic\\LeadBundle\\Event\\LeadMergeEvent;
use Mautic\\LeadBundle\\Event\\LeadTimelineEvent;
use Mautic\\LeadBundle\\LeadEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class LeadSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private TranslatorInterface \$translator,
        private RouterInterface \$router,
        private StatRepository \$statRepository,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::TIMELINE_ON_GENERATE => [\x27onTimelineGenerate\x27, 0],
            LeadEvents::LEAD_POST_MERGE      => [\x27onLeadMerge\x27, 0],
        ];
    }

    /**
     * Compile events for the lead timeline.
     */
    public function onTimelineGenerate(LeadTimelineEvent \$event): void
    {
        // Set available event types
        \$eventTypeKey      = \x27dynamic.content.sent\x27;
        \$eventTypeNameSent = \$this->translator->trans(\x27mautic.dynamic.content.triggered\x27);
        \$event->addEventType(\$eventTypeKey, \$eventTypeNameSent);
        \$event->addSerializerGroup(\x27dwcList\x27);

        if (!\$event->isApplicable(\$eventTypeKey)) {
            return;
        }

        \$stats = \$this->statRepository->getLeadStats(\$event->getLeadId(), \$event->getQueryOptions());

        // Add total number to counter
        \$event->addToCounter(\$eventTypeKey, \$stats);

        if (!\$event->isEngagementCount()) {
            // Add the events to the event array
            foreach (\$stats[\x27results\x27] as \$stat) {
                \$contactId = \$stat[\x27lead_id\x27];
                unset(\$stat[\x27lead_id\x27]);
                if (\$stat[\x27dateSent\x27]) {
                    \$event->addEvent(
                        [
                            \x27event\x27      => \$eventTypeKey,
                            \x27eventId\x27    => \$eventTypeKey.\$stat[\x27id\x27],
                            \x27eventLabel\x27 => [
                                \x27label\x27 => \$stat[\x27name\x27],
                                \x27href\x27  => \$this->router->generate(
                                    \x27mautic_dynamicContent_action\x27,
                                    [\x27objectId\x27 => \$stat[\x27dynamic_content_id\x27], \x27objectAction\x27 => \x27view\x27]
                                ),
                            ],
                            \x27eventType\x27 => \$eventTypeNameSent,
                            \x27timestamp\x27 => \$stat[\x27dateSent\x27],
                            \x27extra\x27     => [
                                \x27stat\x27 => \$stat,
                                \x27type\x27 => \x27sent\x27,
                            ],
                            \x27contentTemplate\x27 => \x27@MauticDynamicContent/SubscribedEvents/Timeline/index.html.twig\x27,
                            \x27icon\x27            => \x27ri-puzzle-2-line\x27,
                            \x27contactId\x27       => \$contactId,
                        ]
                    );
                }
            }
        }
    }

    public function onLeadMerge(LeadMergeEvent \$event): void
    {
        \$this->statRepository->updateLead(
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
        return "@bundles/DynamicContentBundle/EventListener/LeadSubscriber.php";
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
        return new Source("", "@bundles/DynamicContentBundle/EventListener/LeadSubscriber.php", "/var/www/html/mautic/app/bundles/DynamicContentBundle/EventListener/LeadSubscriber.php");
    }
}
