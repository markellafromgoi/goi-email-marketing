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

/* @bundles/CoreBundle/Doctrine/MigrationFactoryDecorator.php */
class __TwigTemplate_b1079d3e7255f4e1b3ac57d9d8c45f7c extends Template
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

namespace Mautic\\CoreBundle\\Doctrine;

use Doctrine\\Migrations\\AbstractMigration;
use Doctrine\\Migrations\\Version\\MigrationFactory;
use Symfony\\Component\\DependencyInjection\\Attribute\\AsDecorator;
use Symfony\\Component\\DependencyInjection\\ContainerInterface;

/**
 * This migration factory decorator injects the container to migrations.
 */
#[AsDecorator(decorates: \x27doctrine.migrations.migrations_factory\x27)]
final readonly class MigrationFactoryDecorator implements MigrationFactory
{
    public function __construct(
        private MigrationFactory \$migrationFactory,
        private ContainerInterface \$container,
    ) {
    }

    public function createVersion(string \$migrationClassName): AbstractMigration
    {
        \$instance = \$this->migrationFactory->createVersion(\$migrationClassName);

        if (\$instance instanceof AbstractMauticMigration) {
            \$instance->setContainer(\$this->container);
        }

        return \$instance;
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
        return "@bundles/CoreBundle/Doctrine/MigrationFactoryDecorator.php";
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
        return new Source("", "@bundles/CoreBundle/Doctrine/MigrationFactoryDecorator.php", "/var/www/html/mautic/app/bundles/CoreBundle/Doctrine/MigrationFactoryDecorator.php");
    }
}
