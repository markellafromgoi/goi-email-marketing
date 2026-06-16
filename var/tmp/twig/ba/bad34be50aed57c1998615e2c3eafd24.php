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

/* @bundles/ConfigBundle/Config/services.php */
class __TwigTemplate_013763306046814c6ade91969eae2934 extends Template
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
        \x27Form/DataTransformer/DsnTransformer.php\x27,
    ];

    \$services->load(\x27Mautic\\\\ConfigBundle\\\\\x27, \x27../\x27)
        ->exclude(\x27../{\x27.implode(\x27,\x27, array_merge(MauticCoreExtension::DEFAULT_EXCLUDES, \$excludes)).\x27}\x27);

    \$services->get(Mautic\\ConfigBundle\\Form\\Type\\EscapeTransformer::class)->arg(\x27\$allowedParameters\x27, \x27%mautic.config_allowed_parameters%\x27);
    \$services->get(Mautic\\ConfigBundle\\Form\\Helper\\RestrictionHelper::class)->arg(\x27\$restrictedFields\x27, \x27%mautic.security.restrictedConfigFields%\x27);
    \$services->get(Mautic\\ConfigBundle\\Form\\Helper\\RestrictionHelper::class)->arg(\x27\$displayMode\x27, \x27%mautic.security.restrictedConfigFields.displayMode%\x27);

    // @deprecated Remove all aliases in Mautic 6. Use FQCN instead.
    \$services->alias(\x27mautic.config.model.sysinfo\x27, Mautic\\ConfigBundle\\Model\\SysinfoModel::class);
    \$services->alias(\x27mautic.config.mapper\x27, Mautic\\ConfigBundle\\Mapper\\ConfigMapper::class);
    \$services->alias(\x27mautic.config.config_change_logger\x27, Mautic\\ConfigBundle\\Service\\ConfigChangeLogger::class);
    \$services->alias(\x27mautic.config.form.escape_transformer\x27, Mautic\\ConfigBundle\\Form\\Type\\EscapeTransformer::class);
    \$services->alias(\x27mautic.config.form.restriction_helper\x27, Mautic\\ConfigBundle\\Form\\Helper\\RestrictionHelper::class);
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/ConfigBundle/Config/services.php";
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
        return new Source("", "@bundles/ConfigBundle/Config/services.php", "/var/www/html/mautic/app/bundles/ConfigBundle/Config/services.php");
    }
}
