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

/* @bundles/ProjectBundle/Service/ProjectEntityLoaderService.php */
class __TwigTemplate_920b59f7b96f4e12a4333b54e7c273fd extends Template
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

namespace Mautic\\ProjectBundle\\Service;

use Doctrine\\ORM\\EntityManagerInterface;
use Doctrine\\ORM\\Mapping\\ClassMetadataInfo;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\ProjectBundle\\DTO\\EntityTypeConfig;
use Mautic\\ProjectBundle\\Entity\\Project;
use Mautic\\ProjectBundle\\Event\\EntityTypeDetailRouteEvent;
use Mautic\\ProjectBundle\\Event\\EntityTypeModelMappingEvent;
use Mautic\\ProjectBundle\\Event\\EntityTypeNormalizationEvent;
use Symfony\\Contracts\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

final class ProjectEntityLoaderService
{
    /** @var array<string, EntityTypeConfig> */
    private array \$entityTypesCache = [];

    public function __construct(
        private EntityManagerInterface \$em,
        private TranslatorInterface \$translator,
        private ModelFactory \$modelFactory,
        private CorePermissions \$security,
        private EventDispatcherInterface \$eventDispatcher,
    ) {
    }

    /**
     * @param array<string, EntityTypeConfig> \$entityTypes
     *
     * @return array<string, array<string, mixed>>
     */
    public function getProjectEntities(Project \$project, array \$entityTypes): array
    {
        \$results = [];

        foreach (\$entityTypes as \$entityType => \$config) {
            \$repository = \$config->model->getRepository();

            \$entities   = \$repository->createQueryBuilder(\x27e\x27)
                ->join(\x27e.projects\x27, \x27p\x27)
                ->where(\x27p.id = :projectId\x27)
                ->setParameter(\x27projectId\x27, \$project->getId())
                ->orderBy(\x27e.dateModified\x27, \x27DESC\x27)
                ->getQuery()
                ->getResult();

            \$results[\$entityType] = [
                \x27label\x27       => \$config->label,
                \x27entities\x27    => \$entities,
                \x27count\x27       => count(\$entities),
                \x27detailRoute\x27 => \$config->detailRoute,
            ];
        }

        return \$results;
    }

    /**
     * Get entity types filtered by user view permissions.
     *
     * @return array<string, EntityTypeConfig>
     */
    public function getEntityTypesWithViewPermissions(): array
    {
        return \$this->filterEntityTypesByPermission(\x27view\x27);
    }

    /**
     * Get entity types filtered by user edit permissions.
     *
     * @return array<string, EntityTypeConfig>
     */
    public function getEntityTypesWithEditPermissions(): array
    {
        return \$this->filterEntityTypesByPermission(\x27edit\x27);
    }

    /**
     * Get lookup results for entity type (used by EntityLookupType).
     *
     * @return array<int|string, string>
     */
    public function getLookupResults(string \$entityType, string \$filter = \x27\x27, int \$limit = 10, int \$start = 0, ?int \$projectId = null): array
    {
        \$entityTypes = \$this->getEntityTypes();

        if (!isset(\$entityTypes[\$entityType])) {
            return [];
        }

        \$entityConfig = \$entityTypes[\$entityType];

        // Check permission before proceeding
        if (!\$this->hasViewPermissionForEntityType(\$entityConfig)) {
            return [];
        }
        \$repository   = \$entityConfig->model->getRepository();

        // Get the label column for this entity type
        \$labelColumn = \$this->getEntityLabelColumn(\$entityType);

        \$qb = \$repository->createQueryBuilder(\x27e\x27)
            ->select(\x27e.id, e.\x27.\$labelColumn.\x27 as name\x27)
            ->setFirstResult(\$start);

        if (\$limit > 0) {
            \$qb->setMaxResults(\$limit);
        }

        // Exclude entities already assigned to the specific project if projectId is provided
        if (\$projectId) {
            // Use subQuery to handle many to many join scenario to find entities that are NOT in the specific project
            \$qb->andWhere(\$qb->expr()->notIn(\x27e.id\x27,
                \$this->em->createQueryBuilder()
                    ->select(\x27e2.id\x27)
                    ->from(\$entityConfig->entityClass, \x27e2\x27)
                    ->join(\x27e2.projects\x27, \x27p2\x27)
                    ->where(\x27p2.id = :projectId\x27)
                    ->getDQL()
            ))
            ->setParameter(\x27projectId\x27, \$projectId);
        }

        // Add filter if provided
        if (!empty(\$filter)) {
            \$qb->andWhere(\x27e.\x27.\$labelColumn.\x27 LIKE :filter\x27)
                ->setParameter(\x27filter\x27, \x27%\x27.\$filter.\x27%\x27);
        }

        \$results = \$qb->getQuery()->getArrayResult();

        // Format results for ProjectModel (id => name associative array)
        \$choices = [];
        foreach (\$results as \$result) {
            \$choices[\$result[\x27id\x27]] = \$result[\x27name\x27];
        }

        return \$choices;
    }

    /**
     * Check if user has view permission for entity type config.
     */
    public function hasViewPermissionForEntityType(EntityTypeConfig \$config): bool
    {
        \$permissionBase = \$config->model->getPermissionBase();
        \$permissions    = [
            \$permissionBase.\x27:viewown\x27,
            \$permissionBase.\x27:viewother\x27,
        ];

        return \$this->security->isGranted(\$permissions, \x27MATCH_ONE\x27);
    }

    /**
     * Check if user has edit permission for entity type config.
     */
    public function hasEditPermissionForEntityType(EntityTypeConfig \$config): bool
    {
        \$permissionBase = \$config->model->getPermissionBase();
        \$permissions    = [
            \$permissionBase.\x27:editown\x27,
            \$permissionBase.\x27:editother\x27,
        ];

        return \$this->security->isGranted(\$permissions, \x27MATCH_ONE\x27);
    }

    /**
     * @return array<string, EntityTypeConfig>
     */
    private function getEntityTypes(): array
    {
        if (!empty(\$this->entityTypesCache)) {
            return \$this->entityTypesCache;
        }

        \$allMetadata = \$this->em->getMetadataFactory()->getAllMetadata();

        // Example mapping; only register what actually exists / is permitted.
        \$routeEvent = new EntityTypeDetailRouteEvent();
        \$this->eventDispatcher->dispatch(\$routeEvent);

        foreach (\$allMetadata as \$metadata) {
            \$entityClass = \$metadata->getName();

            foreach (\$metadata->getAssociationMappings() as \$association) {
                if (
                    ClassMetadataInfo::MANY_TO_MANY === \$association[\x27type\x27]
                    && Project::class === \$association[\x27targetEntity\x27]
                ) {
                    \$shortName  = \$metadata->getReflectionClass()->getShortName();
                    \$entityType = \$this->normalizeEntityType(strtolower(\$shortName));

                    \$this->entityTypesCache[\$entityType] = new EntityTypeConfig(
                        entityClass: \$entityClass,
                        label: \$this->getEntityLabel(\$entityType),
                        model: \$this->findModelForEntityType(\$entityType),
                        detailRoute: \$routeEvent->getRoute(\$entityType),
                    );

                    break;
                }
            }
        }

        // Sort entity types alphabetically by label
        uasort(\$this->entityTypesCache, fn (EntityTypeConfig \$a, EntityTypeConfig \$b) => strcasecmp(\$a->label, \$b->label));

        return \$this->entityTypesCache;
    }

    /**
     * Filter entity types by permission type.
     *
     * @return array<string, EntityTypeConfig>
     */
    private function filterEntityTypesByPermission(string \$permissionType): array
    {
        \$allEntityTypes     = \$this->getEntityTypes();
        \$allowedEntityTypes = [];

        foreach (\$allEntityTypes as \$entityType => \$config) {
            \$hasPermission = \x27view\x27 === \$permissionType
                ? \$this->hasViewPermissionForEntityType(\$config)
                : \$this->hasEditPermissionForEntityType(\$config);

            if (\$hasPermission) {
                \$allowedEntityTypes[\$entityType] = \$config;
            }
        }

        return \$allowedEntityTypes;
    }

    /**
     * Get the label column name for an entity type.
     */
    private function getEntityLabelColumn(string \$entityType): string
    {
        return match (\$entityType) {
            \x27asset\x27, \x27page\x27 => \x27title\x27,
            default         => \x27name\x27,
        };
    }

    /**
     * Normalize entity type names for consistent usage.
     */
    private function normalizeEntityType(string \$entityType): string
    {
        // Create event with default mappings
        \$event = new EntityTypeNormalizationEvent([
            \x27leadlist\x27       => \x27segment\x27,
            \x27lead\x27           => \x27contact\x27,
            \x27dynamiccontent\x27 => \x27dynamicContent\x27,
            \x27trigger\x27        => \x27pointtrigger\x27,
        ]);

        // Dispatch event to allow bundles to add their mappings
        \$this->eventDispatcher->dispatch(\$event);

        // Return normalized type or original if no mapping exists
        return \$event->getNormalizedType(\$entityType);
    }

    private function getEntityLabel(string \$entityType): string
    {
        // Try possible translation keys in order
        \$keys = [
            \"mautic.project.\$entityType\",
            \"mautic.\$entityType.\$entityType\",
        ];

        foreach (\$keys as \$key) {
            \$translated = \$this->translator->trans(\$key);
            if (\$translated !== \$key) {
                return \$translated;
            }
        }

        // Fallback: Capitalize the entity type if no translation was found
        return ucfirst(\$entityType);
    }

    private function findModelForEntityType(string \$entityType): FormModel
    {
        // Create event with default model key mappings
        \$event = new EntityTypeModelMappingEvent([
            \x27segment\x27        => \x27lead.list\x27,
            \x27message\x27        => \x27channel.message\x27,
            \x27company\x27        => \x27lead.company\x27,
            \x27dynamicContent\x27 => \x27dynamicContent.dynamicContent\x27,
            \x27pointtrigger\x27   => \x27point.trigger\x27,
        ]);

        // Dispatch event to allow bundles to add their model mappings
        \$this->eventDispatcher->dispatch(\$event);

        // Get model key from event or use entity type as fallback
        \$modelKey = \$event->getModelKey(\$entityType);

        \$model = \$this->modelFactory->getModel(\$modelKey);
        \\assert(\$model instanceof FormModel);

        return \$model;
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
        return "@bundles/ProjectBundle/Service/ProjectEntityLoaderService.php";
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
        return new Source("", "@bundles/ProjectBundle/Service/ProjectEntityLoaderService.php", "/var/www/html/mautic/app/bundles/ProjectBundle/Service/ProjectEntityLoaderService.php");
    }
}
