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

/* @bundles/PageBundle/Config/services.php */
class __TwigTemplate_b1ec50c8edc719abec4983ee3d45401d extends Template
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

    \$services->load(\x27Mautic\\\\PageBundle\\\\\x27, \x27../\x27)
        ->exclude(\x27../{\x27.implode(\x27,\x27, array_merge(MauticCoreExtension::DEFAULT_EXCLUDES, \$excludes)).\x27}\x27);

    \$services->load(\x27Mautic\\\\PageBundle\\\\Entity\\\\\x27, \x27../Entity/*Repository.php\x27)
        ->tag(Doctrine\\Bundle\\DoctrineBundle\\DependencyInjection\\Compiler\\ServiceRepositoryCompilerPass::REPOSITORY_SERVICE_TAG);

    \$services->get(Mautic\\PageBundle\\Model\\PageModel::class)->call(\x27setCatInUrl\x27, [\x27%mautic.cat_in_page_url%\x27]);
    \$services->alias(\x27mautic.page.model.page\x27, Mautic\\PageBundle\\Model\\PageModel::class);
    \$services->alias(\x27mautic.page.model.redirect\x27, Mautic\\PageBundle\\Model\\RedirectModel::class);
    \$services->alias(\x27mautic.page.model.trackable\x27, Mautic\\PageBundle\\Model\\TrackableModel::class);
    \$services->alias(\x27mautic.page.model.video\x27, Mautic\\PageBundle\\Model\\VideoModel::class);
    \$services->alias(\x27mautic.page.model.tracking.404\x27, Mautic\\PageBundle\\Model\\Tracking404Model::class);
    \$services->alias(\x27mautic.page.repository.hit\x27, Mautic\\PageBundle\\Entity\\HitRepository::class);
    \$services->alias(\x27mautic.page.repository.page\x27, Mautic\\PageBundle\\Entity\\PageRepository::class);
    \$services->alias(\x27mautic.page.repository.redirect\x27, Mautic\\PageBundle\\Entity\\RedirectRepository::class);
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/PageBundle/Config/services.php";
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
        return new Source("", "@bundles/PageBundle/Config/services.php", "/var/www/html/mautic/app/bundles/PageBundle/Config/services.php");
    }
}
