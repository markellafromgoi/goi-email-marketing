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

/* @bundles/ChannelBundle/Config/services.php */
class __TwigTemplate_35c30516d2c45ad33fca6c8bcfc00e55 extends Template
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
        \x27PreferenceBuilder/ChannelPreferences.php\x27,
        \x27PreferenceBuilder/PreferenceBuilder.php\x27,
    ];

    \$services->load(\x27Mautic\\\\ChannelBundle\\\\\x27, \x27../\x27)
        ->exclude(\x27../{\x27.implode(\x27,\x27, array_merge(MauticCoreExtension::DEFAULT_EXCLUDES, \$excludes)).\x27}\x27);

    \$services->load(\x27Mautic\\\\ChannelBundle\\\\Entity\\\\\x27, \x27../Entity/*Repository.php\x27)
        ->tag(Doctrine\\Bundle\\DoctrineBundle\\DependencyInjection\\Compiler\\ServiceRepositoryCompilerPass::REPOSITORY_SERVICE_TAG);
    \$services->alias(\x27mautic.channel.model.message\x27, Mautic\\ChannelBundle\\Model\\MessageModel::class);
    \$services->alias(\x27mautic.channel.model.queue\x27, Mautic\\ChannelBundle\\Model\\MessageQueueModel::class);
    \$services->alias(\x27mautic.channel.model.channel.action\x27, Mautic\\ChannelBundle\\Model\\ChannelActionModel::class);
    \$services->alias(\x27mautic.channel.model.frequency.action\x27, Mautic\\ChannelBundle\\Model\\FrequencyActionModel::class);
    \$services->alias(\x27mautic.channel.repository.message_queue\x27, Mautic\\ChannelBundle\\Entity\\MessageQueueRepository::class);
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/ChannelBundle/Config/services.php";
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
        return new Source("", "@bundles/ChannelBundle/Config/services.php", "/var/www/html/mautic/app/bundles/ChannelBundle/Config/services.php");
    }
}
