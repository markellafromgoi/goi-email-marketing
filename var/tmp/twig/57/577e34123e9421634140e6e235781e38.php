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

/* @bundles/PointBundle/Config/services.php */
class __TwigTemplate_cb8e34755419d9b31b82f2a80a4d58ba extends Template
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
    ];

    \$services->load(\x27Mautic\\\\PointBundle\\\\\x27, \x27../\x27)
        ->exclude(\x27../{\x27.implode(\x27,\x27, array_merge(MauticCoreExtension::DEFAULT_EXCLUDES, \$excludes)).\x27}\x27);

    \$services->load(\x27Mautic\\\\PointBundle\\\\Entity\\\\\x27, \x27../Entity/*Repository.php\x27)
        ->tag(Doctrine\\Bundle\\DoctrineBundle\\DependencyInjection\\Compiler\\ServiceRepositoryCompilerPass::REPOSITORY_SERVICE_TAG);

    \$services->alias(\x27mautic.point.model.point\x27, Mautic\\PointBundle\\Model\\PointModel::class);
    \$services->alias(\x27mautic.point.model.triggerevent\x27, Mautic\\PointBundle\\Model\\TriggerEventModel::class);
    \$services->alias(\x27mautic.point.model.trigger\x27, Mautic\\PointBundle\\Model\\TriggerModel::class);
    \$services->alias(\x27mautic.point.model.group\x27, Mautic\\PointBundle\\Model\\PointGroupModel::class);
    \$services->alias(\x27mautic.point.repository.lead_point_log\x27, Mautic\\PointBundle\\Entity\\LeadPointLogRepository::class);
    \$services->alias(\x27mautic.point.repository.lead_trigger_log\x27, Mautic\\PointBundle\\Entity\\LeadTriggerLogRepository::class);
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/PointBundle/Config/services.php";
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
        return new Source("", "@bundles/PointBundle/Config/services.php", "/var/www/html/mautic/app/bundles/PointBundle/Config/services.php");
    }
}
