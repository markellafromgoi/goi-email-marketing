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

/* @bundles/LeadBundle/EventListener/SegmentStatsSubscriber.php */
class __TwigTemplate_5376686f7b051c46b4a3223f8710698f extends Template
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

namespace Mautic\\LeadBundle\\EventListener;

use Mautic\\LeadBundle\\Entity\\LeadListRepository;
use Mautic\\LeadBundle\\Event\\GetStatDataEvent;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

final class SegmentStatsSubscriber implements EventSubscriberInterface
{
    public function __construct(private LeadListRepository \$leadListRepository)
    {
    }

    /**
     * @return mixed[]
     */
    public static function getSubscribedEvents(): array
    {
        return [
            GetStatDataEvent::class => [\x27getStatsLeadEvents\x27, 0],
        ];
    }

    public function getStatsLeadEvents(GetStatDataEvent \$event): void
    {
        \$result = array_merge(
            \$this->leadListRepository->getCampaignEntryPoints(),
            \$this->leadListRepository->getEmailIncludeExcludeList(),
            \$this->leadListRepository->getCampaignChangeSegmentAction(),
            \$this->leadListRepository->getFilterSegmentsAction(),
            \$this->leadListRepository->getLeadListLeads(),
            \$this->leadListRepository->getNotificationIncludedList(),
            \$this->leadListRepository->getSMSIncludedList(),
            \$this->leadListRepository->getFormAction()
        );

        \$allSegments = \$this->leadListRepository->getAllSegments();

        \$stats = array_map(function (\$data) use (\$result) {
            if (in_array(\$data[\x27item_id\x27], array_column(\$result, \x27item_id\x27))) {
                \$data[\x27is_used\x27] = 1;
            }

            return \$data;
        }, \$allSegments);

        \$event->addResult(\$stats);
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
        return "@bundles/LeadBundle/EventListener/SegmentStatsSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/SegmentStatsSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/SegmentStatsSubscriber.php");
    }
}
