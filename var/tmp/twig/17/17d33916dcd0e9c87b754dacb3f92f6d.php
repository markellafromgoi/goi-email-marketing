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

/* @bundles/FormBundle/EventListener/LeadSubscriber.php */
class __TwigTemplate_a1e8192248251b465c9cbb1f2b00e416 extends Template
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

namespace Mautic\\FormBundle\\EventListener;

use Mautic\\FormBundle\\Entity\\SubmissionRepository;
use Mautic\\FormBundle\\Model\\FormModel;
use Mautic\\LeadBundle\\Event\\LeadMergeEvent;
use Mautic\\LeadBundle\\Event\\LeadTimelineEvent;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\PageBundle\\Model\\PageModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class LeadSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private FormModel \$formModel,
        private PageModel \$pageModel,
        private SubmissionRepository \$submissionRepository,
        private TranslatorInterface \$translator,
        private RouterInterface \$router,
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
        \$eventTypeKey  = \x27form.submitted\x27;
        \$eventTypeName = \$this->translator->trans(\x27mautic.form.event.submitted\x27);
        \$event->addEventType(\$eventTypeKey, \$eventTypeName);
        \$event->addSerializerGroup([\x27formList\x27, \x27submissionEventDetails\x27]);

        if (!\$event->isApplicable(\$eventTypeKey)) {
            return;
        }

        \$rows = \$this->submissionRepository->getSubmissions(\$event->getQueryOptions());

        // Add total to counter
        \$event->addToCounter(\$eventTypeKey, \$rows);

        if (!\$event->isEngagementCount()) {
            // Add the submissions to the event array
            foreach (\$rows[\x27results\x27] as \$row) {
                // Convert to local from UTC
                \$form       = \$this->formModel->getEntity(\$row[\x27form_id\x27]);
                \$submission = \$this->submissionRepository->getEntity(\$row[\x27id\x27]);

                \$event->addEvent(
                    [
                        \x27event\x27      => \$eventTypeKey,
                        \x27eventId\x27    => \$eventTypeKey.\$row[\x27id\x27],
                        \x27eventLabel\x27 => [
                            \x27label\x27 => \$form->getName(),
                            \x27href\x27  => \$this->router->generate(\x27mautic_form_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$form->getId()]),
                        ],
                        \x27eventType\x27 => \$eventTypeName,
                        \x27timestamp\x27 => \$row[\x27dateSubmitted\x27],
                        \x27extra\x27     => [
                            \x27submission\x27 => \$submission,
                            \x27form\x27       => \$form,
                            \x27page\x27       => \$this->pageModel->getEntity(\$row[\x27page_id\x27]),
                        ],
                        \x27contentTemplate\x27 => \x27@MauticForm/SubscribedEvents/Timeline/index.html.twig\x27,
                        \x27icon\x27            => \x27ri-edit-2-line\x27,
                        \x27contactId\x27       => \$row[\x27lead_id\x27],
                    ]
                );
            }
        }
    }

    public function onLeadMerge(LeadMergeEvent \$event): void
    {
        \$this->submissionRepository->updateLead(\$event->getLoser()->getId(), \$event->getVictor()->getId());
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
        return "@bundles/FormBundle/EventListener/LeadSubscriber.php";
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
        return new Source("", "@bundles/FormBundle/EventListener/LeadSubscriber.php", "/var/www/html/mautic/app/bundles/FormBundle/EventListener/LeadSubscriber.php");
    }
}
