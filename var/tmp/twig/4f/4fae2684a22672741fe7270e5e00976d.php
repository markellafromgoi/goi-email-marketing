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

/* @bundles/ReportBundle/Generator/ReportGenerator.php */
class __TwigTemplate_32d5e36bfc290e876cdfa0a4725ff440 extends Template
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

namespace Mautic\\ReportBundle\\Generator;

use Doctrine\\DBAL\\Connection;
use Mautic\\ChannelBundle\\Helper\\ChannelListHelper;
use Mautic\\ReportBundle\\Builder\\MauticReportBuilder;
use Mautic\\ReportBundle\\Entity\\Report;
use Mautic\\ReportBundle\\Form\\Type\\ReportType;
use Symfony\\Component\\DependencyInjection\\Exception\\RuntimeException;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;

class ReportGenerator
{
    private string \$validInterface = \\Mautic\\ReportBundle\\Builder\\ReportBuilderInterface::class;

    private ?string \$contentTemplate = null;

    public function __construct(
        private EventDispatcherInterface \$dispatcher,
        private Connection \$db,
        private Report \$entity,
        private ChannelListHelper \$channelListHelper,
        private ?FormFactoryInterface \$formFactory = null,
    ) {
    }

    /**
     * @param array \$options Optional options array for the query
     *
     * @return \\Doctrine\\DBAL\\Query\\QueryBuilder
     */
    public function getQuery(array \$options = [])
    {
        \$builder = \$this->getBuilder();

        \$query = \$builder->getQuery(\$options);

        \$this->contentTemplate = \$builder->getContentTemplate();

        return \$query;
    }

    /**
     * @param array \$options Parameters set by the caller
     *
     * @return \\Symfony\\Component\\Form\\FormInterface<Report>
     */
    public function getForm(Report \$entity, \$options): \\Symfony\\Component\\Form\\FormInterface
    {
        return \$this->formFactory->createBuilder(ReportType::class, \$entity, \$options)->getForm();
    }

    /**
     * Gets the getContentTemplate path.
     */
    public function getContentTemplate(): ?string
    {
        return \$this->contentTemplate;
    }

    /**
     * @throws RuntimeException
     */
    protected function getBuilder(): MauticReportBuilder
    {
        \$className = MauticReportBuilder::class;

        if (!class_exists(\$className)) {
            throw new RuntimeException(\x27The MauticReportBuilder does not exist.\x27);
        }

        \$reflection = new \\ReflectionClass(\$className);

        if (!\$reflection->implementsInterface(\$this->validInterface)) {
            throw new RuntimeException(sprintf(\"ReportBuilders have to implement %s, and %s doesn\x27t implement it\", \$this->validInterface, \$className));
        }

        return \$reflection->newInstanceArgs([\$this->dispatcher, \$this->db, \$this->entity, \$this->channelListHelper]);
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
        return "@bundles/ReportBundle/Generator/ReportGenerator.php";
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
        return new Source("", "@bundles/ReportBundle/Generator/ReportGenerator.php", "/var/www/html/mautic/app/bundles/ReportBundle/Generator/ReportGenerator.php");
    }
}
