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

/* @bundles/ProjectBundle/Entity/ProjectRepositoryTrait.php */
class __TwigTemplate_632fc347f891226f5ec9cad1eb8dcd7c extends Template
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

namespace Mautic\\ProjectBundle\\Entity;

use Doctrine\\DBAL\\Query\\QueryBuilder;

trait ProjectRepositoryTrait
{
    /**
     * @return array{0: string, 1: array<string, array<int|string>>}
     */
    private function handleProjectFilter(QueryBuilder \$queryBuilder, string \$idColumn, string \$xrefTable, string \$parentTableAlias, string \$projectName, bool \$negation): array
    {
        \$queryBuilder->select(\$idColumn);
        \$queryBuilder->from(MAUTIC_TABLE_PREFIX.\$xrefTable, \x27projectxref\x27);
        \$queryBuilder->innerJoin(
            \x27projectxref\x27,
            MAUTIC_TABLE_PREFIX.\x27projects\x27,
            \x27project\x27,
            \x27project.id = projectxref.project_id\x27
        );
        \$queryBuilder->where(\$queryBuilder->expr()->eq(\x27project.name\x27, \x27:name\x27));
        \$queryBuilder->setParameter(\x27name\x27, \$projectName);
        \$ids = \$queryBuilder->executeQuery()->fetchFirstColumn() ?: [0];
        \$ids = array_map(fn (\$value) => \"\x27\$value\x27\", \$ids);

        if (\$negation) {
            \$expr = \$queryBuilder->expr()->notIn(\"{\$parentTableAlias}.id\", \$ids);
        } else {
            \$expr = \$queryBuilder->expr()->in(\"{\$parentTableAlias}.id\", \$ids);
        }

        return [\$expr, []];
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
        return "@bundles/ProjectBundle/Entity/ProjectRepositoryTrait.php";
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
        return new Source("", "@bundles/ProjectBundle/Entity/ProjectRepositoryTrait.php", "/var/www/html/mautic/app/bundles/ProjectBundle/Entity/ProjectRepositoryTrait.php");
    }
}
