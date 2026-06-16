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

/* @bundles/CoreBundle/EventListener/MigrationCommandSubscriber.php */
class __TwigTemplate_c8115b3de22b66c4ca527760f16aff4c extends Template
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

namespace Mautic\\CoreBundle\\EventListener;

use Doctrine\\DBAL\\Connection;
use Mautic\\CoreBundle\\Doctrine\\GeneratedColumn\\GeneratedColumn;
use Mautic\\CoreBundle\\Doctrine\\GeneratedColumn\\GeneratedColumnInterface;
use Mautic\\CoreBundle\\Doctrine\\Provider\\GeneratedColumnsProviderInterface;
use Mautic\\CoreBundle\\Doctrine\\Provider\\VersionProviderInterface;
use Symfony\\Component\\Console\\ConsoleEvents;
use Symfony\\Component\\Console\\Event\\ConsoleTerminateEvent;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Stopwatch\\Stopwatch;

class MigrationCommandSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private VersionProviderInterface \$versionProvider,
        private GeneratedColumnsProviderInterface \$generatedColumnsProvider,
        private Connection \$connection,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ConsoleEvents::TERMINATE => [\x27addGeneratedColumns\x27],
        ];
    }

    public function addGeneratedColumns(ConsoleTerminateEvent \$event): void
    {
        \$command = \$event->getCommand();
        \$output  = \$event->getOutput();

        if (\x27doctrine:migrations:migrate\x27 !== \$command->getName()) {
            return;
        }

        if (!\$this->generatedColumnsProvider->generatedColumnsAreSupported()) {
            \$output->writeln(\x27\x27);
            \$output->writeln(\"<comment>Your database version ({\$this->versionProvider->getVersion()}) does not support generated columns. Upgrade at least to {\$this->generatedColumnsProvider->getMinimalSupportedVersion()} to get the speed improvements.</comment>\");
            \$output->writeln(\x27\x27);

            return;
        }

        \$generatedColumns   = \$this->generatedColumnsProvider->getGeneratedColumns();
        \$groupedByTableName = [];

        foreach (\$generatedColumns as \$generatedColumn) {
            if (\$this->generatedColumnExistsInSchema(\$generatedColumn)) {
                continue;
            }

            \$tableName = \$generatedColumn->getTableName();

            if (!isset(\$groupedByTableName[\$tableName])) {
                \$groupedByTableName[\$tableName] = [];
            }

            \$groupedByTableName[\$tableName][\$generatedColumn->getColumnName()] = \$generatedColumn;
        }

        foreach (\$groupedByTableName as \$tableName => \$generatedColumns) {
            \$query = \"ALTER TABLE {\$tableName} \".implode(\x27, \x27.PHP_EOL, array_map(fn (GeneratedColumnInterface \$generatedColumn) => \$generatedColumn->getAddColumnSql(), \$generatedColumns));

            \$this->executeAlterQuery(\$query, \$tableName, \x27adding generated columns\x27, \$output);

            \$query = \"ALTER TABLE {\$tableName} \".implode(\x27, \x27.PHP_EOL, array_map(fn (GeneratedColumnInterface \$generatedColumn) => \$generatedColumn->getAddIndexSql(), \$generatedColumns));

            \$this->executeAlterQuery(\$query, \$tableName, \x27adding indices\x27, \$output);
        }
    }

    private function executeAlterQuery(string \$query, string \$tableName, string \$comment, OutputInterface \$output): void
    {
        \$stopwatch = new Stopwatch();
        \$stopwatch->start(\$tableName, \x27generated columns\x27);

        \$output->writeln(\x27\x27);
        \$output->writeln(\"<info>++</info> Executing {\$comment} for table <comment>{\$tableName}</comment>\");
        \$output->writeln(\"<comment>-></comment> {\$query}\");

        \$this->connection->executeStatement(\$query);

        \$duration = (string) \$stopwatch->stop(\$tableName);
        \$output->writeln(\"<info>++</info> Execution finished ({\$duration})\");
        \$output->writeln(\x27\x27);
    }

    private function generatedColumnExistsInSchema(GeneratedColumn \$generatedColumn): bool
    {
        \$tableColumns = \$this->connection->createSchemaManager()->listTableColumns(\$generatedColumn->getTableName());

        if (isset(\$tableColumns[\$generatedColumn->getColumnName()])) {
            return true;
        }

        return false;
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
        return "@bundles/CoreBundle/EventListener/MigrationCommandSubscriber.php";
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
        return new Source("", "@bundles/CoreBundle/EventListener/MigrationCommandSubscriber.php", "/var/www/html/mautic/app/bundles/CoreBundle/EventListener/MigrationCommandSubscriber.php");
    }
}
