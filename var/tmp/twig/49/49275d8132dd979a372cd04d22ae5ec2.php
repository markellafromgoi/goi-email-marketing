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

/* @bundles/LeadBundle/EventListener/PointSubscriber.php */
class __TwigTemplate_aa41435f5ba517e16d45645cde82543b extends Template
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

use Mautic\\LeadBundle\\Form\\Type\\ListActionType;
use Mautic\\LeadBundle\\Form\\Type\\ModifyLeadTagsType;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\PointBundle\\Event\\TriggerBuilderEvent;
use Mautic\\PointBundle\\Event\\TriggerExecutedEvent;
use Mautic\\PointBundle\\PointEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class PointSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private LeadModel \$leadModel,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            PointEvents::TRIGGER_ON_BUILD                => [\x27onTriggerBuild\x27, 0],
            PointEvents::TRIGGER_ON_EVENT_EXECUTE        => [\x27onTriggerExecute\x27, 0],
            PointEvents::TRIGGER_ON_LEAD_SEGMENTS_CHANGE => [\x27onLeadSegmentsChange\x27, 0],
        ];
    }

    public function onTriggerBuild(TriggerBuilderEvent \$event): void
    {
        \$event->addEvent(
            \x27lead.changelists\x27,
            [
                \x27group\x27       => \x27mautic.lead.point.trigger\x27,
                \x27label\x27       => \x27mautic.lead.point.trigger.changelists\x27,
                \x27eventName\x27   => PointEvents::TRIGGER_ON_LEAD_SEGMENTS_CHANGE,
                \x27formType\x27    => ListActionType::class,
            ]
        );

        \$event->addEvent(
            \x27lead.changetags\x27,
            [
                \x27group\x27     => \x27mautic.lead.point.trigger\x27,
                \x27label\x27     => \x27mautic.lead.lead.events.changetags\x27,
                \x27formType\x27  => ModifyLeadTagsType::class,
                \x27eventName\x27 => PointEvents::TRIGGER_ON_EVENT_EXECUTE,
            ]
        );
    }

    public function onTriggerExecute(TriggerExecutedEvent \$event): void
    {
        if (\x27lead.changetags\x27 !== \$event->getTriggerEvent()->getType()) {
            return;
        }

        \$properties = \$event->getTriggerEvent()->getProperties();
        \$addTags    = \$properties[\x27add_tags\x27] ?: [];
        \$removeTags = \$properties[\x27remove_tags\x27] ?: [];

        if (\$this->leadModel->modifyTags(\$event->getLead(), \$addTags, \$removeTags)) {
            \$event->setSucceded();
        }
    }

    public function onLeadSegmentsChange(TriggerExecutedEvent \$event): void
    {
        \$lead = \$event->getLead();

        \$properties = \$event->getTriggerEvent()->getProperties();
        \$addTo      = \$properties[\x27addToLists\x27];
        \$removeFrom = \$properties[\x27removeFromLists\x27];

        if (!empty(\$addTo)) {
            \$this->leadModel->addToLists(\$lead, \$addTo);
        }

        if (!empty(\$removeFrom)) {
            \$this->leadModel->removeFromLists(\$lead, \$removeFrom);
        }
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
        return "@bundles/LeadBundle/EventListener/PointSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/PointSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/PointSubscriber.php");
    }
}
