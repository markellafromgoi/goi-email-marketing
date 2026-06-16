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

/* @bundles/ApiBundle/Config/services.php */
class __TwigTemplate_03921e5978cad64743807cb4ba63a39f extends Template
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

use FOS\\OAuthServerBundle\\Form\\Handler\\AuthorizeFormHandler;
use Mautic\\CoreBundle\\DependencyInjection\\MauticCoreExtension;
use Symfony\\Component\\DependencyInjection\\Loader\\Configurator\\ContainerConfigurator;

use function Symfony\\Component\\DependencyInjection\\Loader\\Configurator\\service;

return function (ContainerConfigurator \$configurator): void {
    \$services = \$configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure()
        ->public();

    \$excludes = [
        \x27Serializer/Exclusion\x27,
        \x27Helper/BatchIdToEntityHelper.php\x27,
    ];

    \$services->load(\x27Mautic\\\\ApiBundle\\\\\x27, \x27../\x27)
        ->exclude(\x27../{\x27.implode(\x27,\x27, array_merge(MauticCoreExtension::DEFAULT_EXCLUDES, \$excludes)).\x27}\x27);

    \$services->load(\x27Mautic\\\\ApiBundle\\\\Entity\\\\oAuth2\\\\\x27, \x27../Entity/oAuth2/*Repository.php\x27);

    \$services->alias(AuthorizeFormHandler::class, \x27fos_oauth_server.authorize.form.handler.default\x27);

    \$services->get(Mautic\\ApiBundle\\Controller\\oAuth2\\AuthorizeController::class)
        ->arg(\x27\$authorizeForm\x27, service(\x27fos_oauth_server.authorize.form\x27))
        ->arg(\x27\$oAuth2Server\x27, service(\x27fos_oauth_server.server\x27))
        ->arg(\x27\$clientManager\x27, service(\x27fos_oauth_server.client_manager.default\x27))
        ->tag(\x27controller.service_arguments\x27);

    \$services->alias(\x27mautic.api.model.client\x27, Mautic\\ApiBundle\\Model\\ClientModel::class);

    // Register custom PUT processor to fix PUT operations globally
    // This ensures PUT requests update existing entities instead of creating new ones
    // This decorates the default persist processor so it applies to all entities automatically
    \$services->set(Mautic\\ApiBundle\\State\\PutProcessor::class)
        ->decorate(\x27api_platform.doctrine.orm.state.persist_processor\x27)
        ->args([
            service(\x27.inner\x27),
            service(\x27doctrine.orm.entity_manager\x27),
        ]);
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/ApiBundle/Config/services.php";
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
        return new Source("", "@bundles/ApiBundle/Config/services.php", "/var/www/html/mautic/app/bundles/ApiBundle/Config/services.php");
    }
}
