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

/* @bundles/CoreBundle/EventListener/ImportExportTrait.php */
class __TwigTemplate_d45d3fd8c1c53fa6a85dbc08ade346cc extends Template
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

use Doctrine\\ORM\\EntityManagerInterface;
use Doctrine\\ORM\\EntityRepository;
use Mautic\\CoreBundle\\Event\\EntityExportEvent;
use Mautic\\CoreBundle\\Event\\EntityImportAnalyzeEvent;
use Mautic\\CoreBundle\\Event\\EntityImportEvent;
use Mautic\\CoreBundle\\Helper\\UuidHelper;

/**
 * Trait providing common import/export functionality for entity subscribers.
 */
trait ImportExportTrait
{
    /**
     * Common duplication check logic for entity import analysis.
     *
     * @template T of object
     *
     * @param EntityImportAnalyzeEvent \$event         The import analyze event
     * @param string                   \$entityName    The entity name to check
     * @param class-string<T>          \$entityClass   The entity class to query
     * @param string                   \$nameField     The field name to use for entity names (e.g., \x27name\x27, \x27title\x27)
     * @param EntityManagerInterface   \$entityManager The entity manager
     */
    protected function performDuplicationCheck(
        EntityImportAnalyzeEvent \$event,
        string \$entityName,
        string \$entityClass,
        string \$nameField,
        EntityManagerInterface \$entityManager,
    ): void {
        if (\$entityName !== \$event->getEntityName() || empty(\$event->getEntityData())) {
            return;
        }

        \$summary = [
            EntityImportEvent::NEW    => [\x27names\x27 => []],
            EntityImportEvent::UPDATE => [\x27names\x27 => [], \x27uuids\x27 => []],
            \x27errors\x27                  => [],
        ];

        /** @var EntityRepository<T> \$repository */
        \$repository = \$entityManager->getRepository(\$entityClass);

        foreach (\$event->getEntityData() as \$item) {
            if (!empty(\$item[\x27uuid\x27]) && !UuidHelper::isValidUuid(\$item[\x27uuid\x27])) {
                \$summary[\x27errors\x27][] = sprintf(\x27Invalid UUID format for %s\x27, \$event->getEntityName());
                break;
            }

            \$existing = \$repository->findOneBy([\x27uuid\x27 => \$item[\x27uuid\x27]]);
            if (\$existing) {
                \$summary[EntityImportEvent::UPDATE][\x27names\x27][]   = \$existing->{\x27get\x27.ucfirst(\$nameField)}();
                \$summary[EntityImportEvent::UPDATE][\x27uuids\x27][]   = \$existing->getUuid();
            } else {
                \$summary[EntityImportEvent::NEW][\x27names\x27][] = \$item[\$nameField] ?? \x27Unnamed entity\x27;
            }
        }

        foreach (\$summary as \$type => \$data) {
            if (\x27errors\x27 === \$type) {
                if (count(\$data) > 0) {
                    \$event->setSummary(\x27errors\x27, [\x27messages\x27 => \$data]);
                }
                break;
            }

            if (isset(\$data[\x27names\x27]) && count(\$data[\x27names\x27]) > 0) {
                \$event->setSummary(\$type, [\$entityName => \$data]);
            }
        }
    }

    /**
     * Merge exported data avoiding duplicate entries.
     *
     * @param array<string, array<mixed>> \$data
     */
    protected function mergeExportData(array &\$data, EntityExportEvent \$subEvent): void
    {
        foreach (\$subEvent->getEntities() as \$key => \$values) {
            if (!isset(\$data[\$key])) {
                \$data[\$key] = \$values;
            } else {
                \$existingIds = array_column(\$data[\$key], \x27id\x27);
                \$data[\$key]  = array_merge(\$data[\$key], array_filter(\$values, fn (\$value) => !in_array(\$value[\x27id\x27], \$existingIds)));
            }
        }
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
        return "@bundles/CoreBundle/EventListener/ImportExportTrait.php";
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
        return new Source("", "@bundles/CoreBundle/EventListener/ImportExportTrait.php", "/var/www/html/mautic/app/bundles/CoreBundle/EventListener/ImportExportTrait.php");
    }
}
