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

/* @bundles/PageBundle/EventListener/SegmentTrackingSubscriber.php */
class __TwigTemplate_8a6cf7ee6acf0472e550e1aadb527009 extends Template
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

namespace Mautic\\PageBundle\\EventListener;

use GuzzleHttp\\Psr7\\Query;
use GuzzleHttp\\Psr7\\Uri;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\LeadBundle\\Entity\\LeadListRepository;
use Mautic\\PageBundle\\Event\\UrlTokenReplaceEvent;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

/**
 * Appends contact segment IDs to tracking URLs for third-party integrations like VWO.
 */
final class SegmentTrackingSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private CoreParametersHelper \$coreParametersHelper,
        private LeadListRepository \$leadListRepository,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            UrlTokenReplaceEvent::class => [\x27onUrlTokenReplace\x27, -100],
        ];
    }

    /**
     * Append segment IDs to the final redirect URL.
     */
    public function onUrlTokenReplace(UrlTokenReplaceEvent \$event): void
    {
        \$lead = \$event->getLead();

        if (!\$this->coreParametersHelper->get(\x27append_segment_id_tracking_url\x27)) {
            return;
        }

        \$contactId = \$lead->getId();
        if (!\$contactId) {
            return;
        }

        \$segmentIds = \$this->leadListRepository->getContactSegmentIds((string) \$contactId);
        if (\$segmentIds) {
            \$this->appendSegmentIdsToUrl(\$event, \$segmentIds);
        }
    }

    /**
     * Append segment IDs as a query parameter to the URL in the event.
     *
     * @param UrlTokenReplaceEvent \$event      The event containing the URL
     * @param int[]                \$segmentIds Array of segment IDs to append
     */
    private function appendSegmentIdsToUrl(UrlTokenReplaceEvent \$event, array \$segmentIds): void
    {
        \$url = \$event->getContent();
        \$uri = new Uri(\$url);

        \$queryParams                = Query::parse(\$uri->getQuery());
        \$queryParams[\x27segment_ids\x27] = implode(\x27,\x27, \$segmentIds);

        \$newUri = \$uri->withQuery(Query::build(\$queryParams));

        \$event->setContent((string) \$newUri);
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
        return "@bundles/PageBundle/EventListener/SegmentTrackingSubscriber.php";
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
        return new Source("", "@bundles/PageBundle/EventListener/SegmentTrackingSubscriber.php", "/var/www/html/mautic/app/bundles/PageBundle/EventListener/SegmentTrackingSubscriber.php");
    }
}
