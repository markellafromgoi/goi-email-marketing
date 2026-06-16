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

/* @bundles/CampaignBundle/Event/EventArrayTrait.php */
class __TwigTemplate_0c69e13cc9148e59d4b6b7645f2ef002 extends Template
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

namespace Mautic\\CampaignBundle\\Event;

use Mautic\\CampaignBundle\\Entity\\Event;
use Mautic\\CampaignBundle\\Entity\\LeadEventLog;
use Mautic\\CampaignBundle\\EventCollector\\Accessor\\Event\\AbstractEventAccessor;

/**
 * Trait EventArrayTrait.
 *
 * @deprecated 2.13.0; used for BC support. To be removed in 3.0
 */
trait EventArrayTrait
{
    /**
     * @var array
     */
    protected \$eventArray = [];

    /**
     * Used to convert entities to the old array format; tried to minimize the need for this except where needed.
     *
     * @return array
     */
    protected function getEventArray(Event \$event)
    {
        \$eventId = \$event->getId() ?? \x27\x27;
        if (isset(\$this->eventArray[\$eventId])) {
            return \$this->eventArray[\$eventId];
        }

        \$eventArray = \$event->convertToArray();
        \$campaign   = \$event->getCampaign();

        \$eventArray[\x27campaign\x27] = [
            \x27id\x27        => \$campaign->getId(),
            \x27name\x27      => \$campaign->getName(),
            \x27createdBy\x27 => \$campaign->getCreatedBy(),
        ];

        \$eventArray[\x27parent\x27] = null;
        if (\$parent = \$event->getParent()) {
            \$eventArray[\x27parent\x27]             = \$parent->convertToArray();
            \$eventArray[\x27parent\x27][\x27campaign\x27] = \$eventArray[\x27campaign\x27];
        }

        \$eventArray[\x27children\x27] = [];
        if (\$children = \$event->getChildren()) {
            /** @var Event \$child */
            foreach (\$children as \$child) {
                \$childArray             = \$child->convertToArray();
                \$childArray[\x27parent\x27]   =&\$eventArray;
                \$childArray[\x27campaign\x27] =&\$eventArray[\x27campaign\x27];
                unset(\$childArray[\x27children\x27]);

                \$eventArray[\x27children\x27] = \$childArray;
            }
        }

        \$this->eventArray[\$eventId] = \$eventArray;

        return \$this->eventArray[\$eventId];
    }

    protected function getLegacyEventsArray(LeadEventLog \$log): array
    {
        \$event = \$log->getEvent();

        return [
            \$event->getCampaign()->getId() => [
                \$this->getEventArray(\$event),
            ],
        ];
    }

    protected function getLegacyEventsConfigArray(Event \$event, AbstractEventAccessor \$config): array
    {
        return [
            \$event->getEventType() => [
                \$event->getType() => [
                    \$config->getConfig(),
                ],
            ],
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
        return "@bundles/CampaignBundle/Event/EventArrayTrait.php";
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
        return new Source("", "@bundles/CampaignBundle/Event/EventArrayTrait.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Event/EventArrayTrait.php");
    }
}
