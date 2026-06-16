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

/* @bundles/CampaignBundle/Config/services.php */
class __TwigTemplate_04c28ed58d7e857178519cb7ff7c3268 extends Template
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

use Mautic\\CoreBundle\\DependencyInjection\\MauticCoreExtension;
use Symfony\\Component\\DependencyInjection\\Loader\\Configurator\\ContainerConfigurator;

return function (ContainerConfigurator \$configurator): void {
    \$services = \$configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->public();

    \$excludes = [
        \x27EventCollector\x27,
        \x27Executioner/ContactFinder/Limiter/ContactLimiter.php\x27,
        \x27Executioner/Dispatcher/Exception\x27,
        \x27Executioner/Scheduler/Mode/DAO\x27,
        \x27Membership/Exception\x27,
    ];

    \$services->load(\x27Mautic\\\\CampaignBundle\\\\\x27, \x27../\x27)
        ->exclude(\x27../{\x27.implode(\x27,\x27, array_merge(MauticCoreExtension::DEFAULT_EXCLUDES, \$excludes)).\x27}\x27);

    \$services->load(\x27Mautic\\\\CampaignBundle\\\\Entity\\\\\x27, \x27../Entity/*Repository.php\x27)
        ->tag(Doctrine\\Bundle\\DoctrineBundle\\DependencyInjection\\Compiler\\ServiceRepositoryCompilerPass::REPOSITORY_SERVICE_TAG);
    \$services->alias(\x27mautic.campaign.model.campaign\x27, Mautic\\CampaignBundle\\Model\\CampaignModel::class);
    \$services->alias(\x27mautic.campaign.model.event\x27, Mautic\\CampaignBundle\\Model\\EventModel::class);
    \$services->alias(\x27mautic.campaign.model.event_log\x27, Mautic\\CampaignBundle\\Model\\EventLogModel::class);
    \$services->alias(\x27mautic.campaign.model.summary\x27, Mautic\\CampaignBundle\\Model\\SummaryModel::class);
    \$services->alias(\x27mautic.campaign.repository.campaign\x27, Mautic\\CampaignBundle\\Entity\\CampaignRepository::class);
    \$services->alias(\x27mautic.campaign.repository.lead\x27, Mautic\\CampaignBundle\\Entity\\LeadRepository::class);
    \$services->alias(\x27mautic.campaign.repository.event\x27, Mautic\\CampaignBundle\\Entity\\EventRepository::class);
    \$services->alias(\x27mautic.campaign.repository.lead_event_log\x27, Mautic\\CampaignBundle\\Entity\\LeadEventLogRepository::class);
    \$services->alias(\x27mautic.campaign.repository.summary\x27, Mautic\\CampaignBundle\\Entity\\SummaryRepository::class);
    \$services->alias(\x27mautic.campaign.executioner.inactive\x27, Mautic\\CampaignBundle\\Executioner\\InactiveExecutioner::class);
    \$services->alias(\x27mautic.campaign.executioner.scheduled\x27, Mautic\\CampaignBundle\\Executioner\\ScheduledExecutioner::class);
    \$services->alias(\x27mautic.campaign.scheduler.optimized\x27, Mautic\\CampaignBundle\\Executioner\\Scheduler\\Mode\\Optimized::class);
    \$services->alias(\x27mautic.campaign.event_logger\x27, Mautic\\CampaignBundle\\Executioner\\Logger\\EventLogger::class);
    \$services->alias(\x27mautic.campaign.executioner.kickoff\x27, Mautic\\CampaignBundle\\Executioner\\KickoffExecutioner::class);
    \$services->alias(\x27mautic.campaign.scheduler\x27, Mautic\\CampaignBundle\\Executioner\\Scheduler\\EventScheduler::class);
    \$services->alias(\x27mautic.campaign.executioner.action\x27, Mautic\\CampaignBundle\\Executioner\\Event\\ActionExecutioner::class);
    \$services->alias(\x27mautic.campaign.executioner.realtime\x27, Mautic\\CampaignBundle\\Executioner\\RealTimeExecutioner::class);
    \$services->set(Mautic\\CampaignBundle\\Executioner\\ScheduledExecutioner::class)->tag(\x27kernel.reset\x27, [\x27method\x27 => \x27reset\x27]);

    if (\x27test\x27 === (\$_ENV[\x27APP_ENV\x27] ?? \$_SERVER[\x27APP_ENV\x27] ?? \x27prod\x27)) {
        \$services->set(Mautic\\CampaignBundle\\Executioner\\TestInactiveExecutioner::class)
            ->decorate(Mautic\\CampaignBundle\\Executioner\\InactiveExecutioner::class)
            ->tag(\x27kernel.reset\x27, [\x27method\x27 => \x27reset\x27]);

        \$services->set(Mautic\\CampaignBundle\\Executioner\\TestScheduledExecutioner::class)
            ->decorate(Mautic\\CampaignBundle\\Executioner\\ScheduledExecutioner::class)
            ->tag(\x27kernel.reset\x27, [\x27method\x27 => \x27reset\x27]);
    }
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CampaignBundle/Config/services.php";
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
        return new Source("", "@bundles/CampaignBundle/Config/services.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Config/services.php");
    }
}
