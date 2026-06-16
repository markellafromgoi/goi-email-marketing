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

/* @bundles/CoreBundle/Doctrine/GeneratedColumn/GeneratedColumns.php */
class __TwigTemplate_31d7505b5979a84ebb666233db332859 extends Template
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

namespace Mautic\\CoreBundle\\Doctrine\\GeneratedColumn;

final class GeneratedColumns implements GeneratedColumnsInterface
{
    private int \$position = 0;

    /**
     * Simple array of generated columns.
     *
     * @var GeneratedColumn[]
     */
    private array \$generatedColumns = [];

    /**
     * Array structure holding the generated columns that allows to
     * search by date table, column and unit without need for a loop.
     */
    private array \$dateColumnIndex = [];

    public function add(GeneratedColumn \$generatedColumn): void
    {
        \$this->generatedColumns[] = \$generatedColumn;
        \$originalDateColumn       = \$generatedColumn->getOriginalDateColumn();
        \$timeUnit                 = \$generatedColumn->getTimeUnit();

        if (!\$originalDateColumn || !\$timeUnit) {
            return;
        }

        \$tableName = \$generatedColumn->getTableName();

        if (!isset(\$this->dateColumnIndex[\$tableName])) {
            \$this->dateColumnIndex[\$tableName] = [];
        }

        if (!isset(\$this->dateColumnIndex[\$tableName][\$originalDateColumn])) {
            \$this->dateColumnIndex[\$tableName][\$originalDateColumn] = [];
        }

        \$this->dateColumnIndex[\$tableName][\$originalDateColumn][\$timeUnit] = \$generatedColumn;
    }

    /**
     * @deprecated use self::getGeneratedColumnForDateColumn() instead
     */
    public function getForOriginalDateColumnAndUnit(string \$originalDateColumn, string \$unit): GeneratedColumnInterface
    {
        foreach (array_reverse(\$this->generatedColumns) as \$generatedColumn) {
            if (\$generatedColumn->getOriginalDateColumn() === \$originalDateColumn && \$generatedColumn->getTimeUnit() === \$unit) {
                return \$generatedColumn;
            }
        }

        throw new \\UnexpectedValueException(\"Generated column for original date column {\$originalDateColumn} with unit {\$unit} does not exist.\");
    }

    public function getGeneratedColumnForDateColumn(string \$table, string \$column, string \$unit): GeneratedColumn
    {
        if (isset(\$this->dateColumnIndex[\$table][\$column][\$unit])) {
            return \$this->dateColumnIndex[\$table][\$column][\$unit];
        }

        throw new \\UnexpectedValueException(\"Generated column for original date column {\$column} in table {\$table} with unit {\$unit} does not exist.\");
    }

    public function rewind(): void
    {
        \$this->position = 0;
    }

    public function current(): GeneratedColumn
    {
        return \$this->generatedColumns[\$this->position];
    }

    public function key(): mixed
    {
        return \$this->position;
    }

    public function next(): void
    {
        ++\$this->position;
    }

    public function valid(): bool
    {
        return isset(\$this->generatedColumns[\$this->position]);
    }

    public function count(): int
    {
        return count(\$this->generatedColumns);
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
        return "@bundles/CoreBundle/Doctrine/GeneratedColumn/GeneratedColumns.php";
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
        return new Source("", "@bundles/CoreBundle/Doctrine/GeneratedColumn/GeneratedColumns.php", "/var/www/html/mautic/app/bundles/CoreBundle/Doctrine/GeneratedColumn/GeneratedColumns.php");
    }
}
