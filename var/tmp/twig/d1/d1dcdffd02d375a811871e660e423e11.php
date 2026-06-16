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

/* @bundles/FormBundle/Config/services.php */
class __TwigTemplate_5f885f1c5ac534d386f69a7840fcde87 extends Template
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
        \x27ProgressiveProfiling/DisplayCounter.php\x27,
        \x27ProgressiveProfiling/DisplayManager.php\x27,
    ];

    \$services->load(\x27Mautic\\\\FormBundle\\\\\x27, \x27../\x27)
        ->exclude(\x27../{\x27.implode(\x27,\x27, array_merge(MauticCoreExtension::DEFAULT_EXCLUDES, \$excludes)).\x27}\x27);

    \$services->load(\x27Mautic\\\\FormBundle\\\\Entity\\\\\x27, \x27../Entity/*Repository.php\x27)
        ->tag(Doctrine\\Bundle\\DoctrineBundle\\DependencyInjection\\Compiler\\ServiceRepositoryCompilerPass::REPOSITORY_SERVICE_TAG);

    \$services->alias(\x27mautic.form.model.action\x27, Mautic\\FormBundle\\Model\\ActionModel::class);
    \$services->alias(\x27mautic.form.model.field\x27, Mautic\\FormBundle\\Model\\FieldModel::class);
    \$services->alias(\x27mautic.form.model.form\x27, Mautic\\FormBundle\\Model\\FormModel::class);
    \$services->alias(\x27mautic.form.model.submission\x27, Mautic\\FormBundle\\Model\\SubmissionModel::class);
    \$services->alias(\x27mautic.form.model.submission_result_loader\x27, Mautic\\FormBundle\\Model\\SubmissionResultLoader::class);
    \$services->alias(\x27mautic.form.repository.form\x27, Mautic\\FormBundle\\Entity\\FormRepository::class);
    \$services->alias(\x27mautic.form.repository.submission\x27, Mautic\\FormBundle\\Entity\\SubmissionRepository::class);
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/FormBundle/Config/services.php";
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
        return new Source("", "@bundles/FormBundle/Config/services.php", "/var/www/html/mautic/app/bundles/FormBundle/Config/services.php");
    }
}
