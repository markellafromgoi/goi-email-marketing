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

/* @bundles/CoreBundle/Loader/RouteLoader.php */
class __TwigTemplate_30ba92ef2ff670ac5ab55a6a8f224e8d extends Template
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

namespace Mautic\\CoreBundle\\Loader;

use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\Event\\RouteEvent;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Symfony\\Component\\Config\\Loader\\Loader;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Routing\\RouteCollection;

class RouteLoader extends Loader
{
    public function __construct(
        private EventDispatcherInterface \$dispatcher,
        private CoreParametersHelper \$coreParameters,
    ) {
    }

    /**
     * Load each bundles routing.php file.
     *
     * @return RouteCollection
     *
     * @throws \\RuntimeException
     */
    public function load(mixed \$resource, ?string \$type = null): mixed
    {
        // Public
        \$event = new RouteEvent(\$this, \x27public\x27);
        \$this->dispatcher->dispatch(\$event, CoreEvents::BUILD_ROUTE);
        \$collection = \$event->getCollection();

        // Force all links to be SSL if the site_url parameter is SSL
        \$siteUrl  = \$this->coreParameters->get(\x27site_url\x27);
        \$forceSSL = false;
        if (!empty(\$siteUrl)) {
            \$parts    = parse_url(\$siteUrl);
            \$forceSSL = (!empty(\$parts[\x27scheme\x27]) && \x27https\x27 == \$parts[\x27scheme\x27]);
        }

        if (\$forceSSL) {
            \$collection->setSchemes(\x27https\x27);
        }

        // Secured area - Default
        \$event = new RouteEvent(\$this);
        \$this->dispatcher->dispatch(\$event, CoreEvents::BUILD_ROUTE);
        \$secureCollection = \$event->getCollection();

        // OneupUploader (added behind our secure /s)
        \$secureCollection->addCollection(\$this->import(\x27.\x27, \x27uploader\x27));

        // Elfinder file manager
        \$collection->addCollection(\$this->import(\x27@FMElfinderBundle/Resources/config/routing.yaml\x27));

        // API
        \$event = new RouteEvent(\$this, \x27api\x27);
        \$this->dispatcher->dispatch(\$event, CoreEvents::BUILD_ROUTE);
        \$apiCollection = \$event->getCollection();
        \$apiCollection->addPrefix(\x27/api\x27);

        if (\$forceSSL) {
            \$apiCollection->setSchemes(\x27https\x27);
        }

        \$collection->addCollection(\$apiCollection);

        \$secureCollection->addPrefix(\x27/s\x27);
        if (\$forceSSL) {
            \$secureCollection->setSchemes(\x27https\x27);
        }
        \$collection->addCollection(\$secureCollection);

        // Catch all
        \$event = new RouteEvent(\$this, \x27catchall\x27);
        \$this->dispatcher->dispatch(\$event, CoreEvents::BUILD_ROUTE);
        \$lastCollection = \$event->getCollection();

        if (\$forceSSL) {
            \$lastCollection->setSchemes(\x27https\x27);
        }

        \$collection->addCollection(\$lastCollection);

        return \$collection;
    }

    /**
     * @param mixed \$resource
     */
    public function supports(\$resource, \$type = null): bool
    {
        return \x27mautic\x27 === \$type;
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
        return "@bundles/CoreBundle/Loader/RouteLoader.php";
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
        return new Source("", "@bundles/CoreBundle/Loader/RouteLoader.php", "/var/www/html/mautic/app/bundles/CoreBundle/Loader/RouteLoader.php");
    }
}
