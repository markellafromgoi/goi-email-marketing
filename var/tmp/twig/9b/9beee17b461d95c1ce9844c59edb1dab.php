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

/* @bundles/CampaignBundle/Command/WriteCountTrait.php */
class __TwigTemplate_1eb485f023c2daae40a75774f9d94969 extends Template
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

namespace Mautic\\CampaignBundle\\Command;

use Mautic\\CampaignBundle\\Executioner\\Result\\Counter;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

trait WriteCountTrait
{
    private function writeCounts(OutputInterface \$output, TranslatorInterface \$translator, Counter \$counter): void
    {
        \$output->writeln(\x27\x27);
        \$output->writeln(
            \x27<comment>\x27.\$translator->trans(
                \x27mautic.campaign.trigger.events_executed\x27,
                [\x27%count%\x27 => \$counter->getTotalExecuted()]
            )
            .\x27</comment>\x27
        );
        \$output->writeln(
            \x27<comment>\x27.\$translator->trans(
                \x27mautic.campaign.trigger.events_scheduled\x27,
                [\x27%count%\x27 => \$counter->getTotalScheduled()]
            )
            .\x27</comment>\x27
        );
        \$output->writeln(
            \x27<comment>\x27.\$translator->trans(
                \x27mautic.campaign.trigger.events_rescheduled\x27,
                [\x27%count%\x27 => \$counter->getRescheduled()]
            )
            .\x27</comment>\x27
        );
        \$output->writeln(\x27\x27);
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
        return "@bundles/CampaignBundle/Command/WriteCountTrait.php";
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
        return new Source("", "@bundles/CampaignBundle/Command/WriteCountTrait.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Command/WriteCountTrait.php");
    }
}
