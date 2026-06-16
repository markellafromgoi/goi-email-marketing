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

/* @bundles/CampaignBundle/Executioner/Scheduler/Mode/DateTime.php */
class __TwigTemplate_e85a6037032db420070df9f937cbcbbe extends Template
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

namespace Mautic\\CampaignBundle\\Executioner\\Scheduler\\Mode;

use Mautic\\CampaignBundle\\Entity\\Event;
use Psr\\Log\\LoggerInterface;

class DateTime implements ScheduleModeInterface
{
    public function __construct(
        private LoggerInterface \$logger,
    ) {
    }

    public function getExecutionDateTime(Event \$event, \\DateTimeInterface \$compareFromDateTime, \\DateTimeInterface \$comparedToDateTime): \\DateTimeInterface
    {
        \$triggerDate = \$event->getTriggerDate();

        if (null === \$triggerDate) {
            \$this->logger->debug(\x27CAMPAIGN: Trigger date is null\x27);

            return \$compareFromDateTime;
        }

        if (\$compareFromDateTime >= \$triggerDate) {
            \$this->logger->debug(
                \x27CAMPAIGN: (\x27.\$event->getId().\x27) Date to execute (\x27.\$triggerDate->format(\x27Y-m-d H:i:s T\x27).\x27) compared to now (\x27
                .\$compareFromDateTime->format(\x27Y-m-d H:i:s T\x27).\x27) and is thus overdue\x27
            );

            return \$compareFromDateTime;
        }

        return \$triggerDate;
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
        return "@bundles/CampaignBundle/Executioner/Scheduler/Mode/DateTime.php";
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
        return new Source("", "@bundles/CampaignBundle/Executioner/Scheduler/Mode/DateTime.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Executioner/Scheduler/Mode/DateTime.php");
    }
}
