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

/* @bundles/CoreBundle/Service/OptimisticLockService.php */
class __TwigTemplate_aa75ec4b2ba4101b4de44e7c061acd1f extends Template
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

namespace Mautic\\CoreBundle\\Service;

use Doctrine\\DBAL\\Query\\QueryBuilder;
use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\CoreBundle\\Entity\\OptimisticLockInterface;
use Mautic\\CoreBundle\\Entity\\OptimisticLockTrait;

final class OptimisticLockService implements OptimisticLockServiceInterface
{
    public function __construct(private EntityManagerInterface \$entityManager)
    {
    }

    public function incrementVersion(OptimisticLockInterface \$entity): void
    {
        \$this->buildUpdateQuery(\$entity, \$versionColumn)
            ->set(\$versionColumn, \"(@newVersion := {\$versionColumn} + 1)\")
            ->executeStatement();

        \$newVersion = (int) \$this->entityManager->getConnection()
            ->executeQuery(\x27SELECT @newVersion\x27)
            ->fetchOne();

        \$entity->setVersion(\$newVersion);
    }

    public function resetVersion(OptimisticLockInterface \$entity): void
    {
        \$this->buildUpdateQuery(\$entity, \$versionColumn)
            ->set(\$versionColumn, (string) OptimisticLockInterface::INITIAL_VERSION)
            ->executeStatement();

        \$entity->setVersion(OptimisticLockInterface::INITIAL_VERSION);
    }

    public function acquireLock(OptimisticLockInterface \$entity, int \$expectedVersion = OptimisticLockInterface::INITIAL_VERSION): bool
    {
        \$this->incrementVersion(\$entity);

        return ++\$expectedVersion === \$entity->getVersion();
    }

    private function buildUpdateQuery(OptimisticLockInterface \$entity, ?string &\$versionColumn = null): QueryBuilder // @phpstan-ignore parameterByRef.unusedType
    {
        \$className     = \$entity::class;
        \$metadata      = \$this->entityManager->getClassMetadata(\$className);
        \$versionField  = \$entity->getVersionField();
        \$versionColumn = \$metadata->fieldNames[\$versionField] ?? null;

        if (null === \$versionColumn) {
            throw new \\LogicException(sprintf(\x27Field \"%s::\$%s\" is not mapped. Did you forget to do so? See \"%s::addVersionField()\"\x27, \$className, \$versionField, OptimisticLockTrait::class));
        }

        if (!\$identifierValues = \$metadata->getIdentifierValues(\$entity)) {
            throw new \\LogicException(\x27Entity must have ID for incrementing its version field.\x27);
        }

        return \$this->entityManager->getConnection()
            ->createQueryBuilder()
            ->update(\$metadata->table[\x27name\x27])
            ->where(implode(\x27 AND \x27, array_map(
                fn (string \$name) => \"{\$name} = :{\$name}\",
                \$metadata->getIdentifierFieldNames(),
            )))
            ->setParameters(\$identifierValues);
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
        return "@bundles/CoreBundle/Service/OptimisticLockService.php";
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
        return new Source("", "@bundles/CoreBundle/Service/OptimisticLockService.php", "/var/www/html/mautic/app/bundles/CoreBundle/Service/OptimisticLockService.php");
    }
}
