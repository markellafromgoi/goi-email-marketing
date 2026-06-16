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

/* @bundles/LeadBundle/EventListener/SegmentSubscriber.php */
class __TwigTemplate_7c888a8656444a533d4a1813651e76ca extends Template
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

use Mautic\\CoreBundle\\Exception\\RecordNotUnpublishedException;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\LeadBundle\\Event\\LeadListEvent as SegmentEvent;
use Mautic\\LeadBundle\\Helper\\SegmentCountCacheHelper;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Model\\ListModel;
use Mautic\\LeadBundle\\Validator\\SegmentUsedInCampaignsValidator;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class SegmentSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private IpLookupHelper \$ipLookupHelper,
        private AuditLogModel \$auditLogModel,
        private ListModel \$listModel,
        private SegmentUsedInCampaignsValidator \$segmentUsedInCampaignsValidator,
        private CoreParametersHelper \$coreParametersHelper,
        private SegmentCountCacheHelper \$segmentCountCacheHelper,
        private TranslatorInterface \$translator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::LIST_POST_SAVE     => [\x27onSegmentPostSave\x27, 0],
            LeadEvents::ON_LIST_DELETE     => [\x27onSegmentDelete\x27, 0],
            LeadEvents::LIST_POST_DELETE   => [
                [\x27onSegmentPostDelete\x27, 0],
                [\x27clearSegmentCountCache\x27, 0],
            ],
            LeadEvents::LIST_PRE_UNPUBLISH => [
                [\x27validateSegmentFilters\x27, 0],
                [\x27validateSegmentsUsedInCampaigns\x27, 0],
            ],
        ];
    }

    /**
     * Add a segment entry to the audit log.
     */
    public function onSegmentPostSave(SegmentEvent \$event): void
    {
        \$segment = \$event->getList();
        if (\$details = \$event->getChanges()) {
            \$log = [
                \x27bundle\x27    => \x27lead\x27,
                \x27object\x27    => \x27segment\x27,
                \x27objectId\x27  => \$segment->getId(),
                \x27action\x27    => (\$event->isNew()) ? \x27create\x27 : \x27update\x27,
                \x27details\x27   => \$details,
                \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
            ];
            \$this->auditLogModel->writeToLog(\$log);
        }
    }

    /**
     * @throws RecordNotUnpublishedException
     */
    public function validateSegmentFilters(SegmentEvent \$event): void
    {
        \$leadList = \$event->getList();
        \$lists    = \$this->listModel->getSegmentsWithDependenciesOnSegment(\$leadList->getId(), \x27name\x27);
        if (count(\$lists)) {
            \$message = \$this->translator->trans(\x27mautic.lead_list.is_in_use\x27, [\x27%segments%\x27 => implode(\x27,\x27, \$lists)], \x27validators\x27);
            throw new RecordNotUnpublishedException(\$message);
        }
    }

    public function onSegmentDelete(SegmentEvent \$event): void
    {
        if (\$this->coreParametersHelper->get(\x27delete_segment_in_background\x27, false)) {
            return;
        }

        \$list = \$event->getList();

        \$this->listModel->removeLeadsByListId(\$list->getId());
        \$this->listModel->hardDeleteEntity(\$list);
    }

    /**
     * Add a segment delete entry to the audit log.
     */
    public function onSegmentPostDelete(SegmentEvent \$event): void
    {
        \$segment = \$event->getList();
        \$log     = [
            \x27bundle\x27    => \x27lead\x27,
            \x27object\x27    => \x27segment\x27,
            \x27objectId\x27  => \$segment->deletedId,
            \x27action\x27    => \x27delete\x27,
            \x27details\x27   => [\x27name\x27, \$segment->getName()],
            \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
        ];
        \$this->auditLogModel->writeToLog(\$log);
    }

    public function clearSegmentCountCache(SegmentEvent \$event): void
    {
        \$segment = \$event->getList();
        \$this->segmentCountCacheHelper->deleteSegmentContactCount(\$segment->deletedId);
    }

    /**
     * @throws RecordNotUnpublishedException
     */
    public function validateSegmentsUsedInCampaigns(SegmentEvent \$event): void
    {
        \$this->segmentUsedInCampaignsValidator->validate(\$event->getList());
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
        return "@bundles/LeadBundle/EventListener/SegmentSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/SegmentSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/SegmentSubscriber.php");
    }
}
