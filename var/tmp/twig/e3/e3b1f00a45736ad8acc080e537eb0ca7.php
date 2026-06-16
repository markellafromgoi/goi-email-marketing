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

/* @bundles/ApiBundle/State/PutProcessor.php */
class __TwigTemplate_8d1067be4fb25803c5d6dc61746c4070 extends Template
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

namespace Mautic\\ApiBundle\\State;

use ApiPlatform\\Metadata\\Operation;
use ApiPlatform\\Metadata\\Put;
use ApiPlatform\\State\\ProcessorInterface;
use Doctrine\\ORM\\EntityManagerInterface;

/**
 * Custom processor for PUT operations to ensure entities are replaced instead of created.
 *
 * This processor decorates the default persist processor and intercepts PUT operations
 * to load existing entities from the database and completely replace them with incoming data,
 * following proper HTTP PUT semantics. It applies globally to all API Platform entities.
 */
final class PutProcessor implements ProcessorInterface
{
    public function __construct(
        private ProcessorInterface \$persistProcessor,
        private EntityManagerInterface \$entityManager,
    ) {
    }

    public function process(mixed \$data, Operation \$operation, array \$uriVariables = [], array \$context = []): mixed
    {
        // Only handle PUT operations with an ID in the URI and valid entity data
        if (!\$operation instanceof Put || !isset(\$uriVariables[\x27id\x27]) || !is_object(\$data)) {
            return \$this->persistProcessor->process(\$data, \$operation, \$uriVariables, \$context);
        }

        // Load the existing entity from the database
        \$existingEntity = \$this->entityManager->find(\$data::class, \$uriVariables[\x27id\x27]);

        if (null === \$existingEntity) {
            // Entity doesn\x27t exist, let the default processor create it
            return \$this->persistProcessor->process(\$data, \$operation, \$uriVariables, \$context);
        }

        // For PUT operations, we want to replace the existing entity completely
        // The incoming \$data contains the new state that should replace the existing entity
        // Following HTTP PUT semantics: completely replace the resource

        \$this->mergeEntityData(\$data, \$existingEntity, \$data::class);

        // Persist the changes
        \$this->entityManager->persist(\$existingEntity);
        \$this->entityManager->flush();

        return \$existingEntity;
    }

    /**
     * Replace data from the incoming entity into the existing entity.
     *
     * For PUT operations, we completely replace the resource with the provided data,
     * including setting fields to null if they\x27re not provided in the request.
     *
     * @param class-string \$entityClass
     */
    private function mergeEntityData(object \$sourceEntity, object \$targetEntity, string \$entityClass): void
    {
        // Get the entity metadata to know which properties to update
        \$metadata = \$this->entityManager->getClassMetadata(\$entityClass);

        // Update regular fields
        foreach (\$metadata->getFieldNames() as \$fieldName) {
            if (!\$metadata->isIdentifier(\$fieldName)) {
                \$this->updateEntityField(\$sourceEntity, \$targetEntity, \$fieldName);
            }
        }

        // Update associations
        foreach (\$metadata->getAssociationNames() as \$associationName) {
            \$this->updateEntityField(\$sourceEntity, \$targetEntity, \$associationName);
        }
    }

    /**
     * Replace a single field/association on the target entity from the source entity.
     *
     * For PUT operations, we replace the entire resource, so we set the value
     * from the source entity regardless of whether it\x27s null or not.
     */
    private function updateEntityField(object \$sourceEntity, object \$targetEntity, string \$fieldName): void
    {
        \$getter = \x27get\x27.ucfirst(\$fieldName);
        \$setter = \x27set\x27.ucfirst(\$fieldName);

        if (method_exists(\$sourceEntity, \$getter) && method_exists(\$targetEntity, \$setter)) {
            \$value = \$sourceEntity->\$getter();
            // For PUT, we replace the entire resource, so set the value even if it\x27s null
            \$targetEntity->\$setter(\$value);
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
        return "@bundles/ApiBundle/State/PutProcessor.php";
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
        return new Source("", "@bundles/ApiBundle/State/PutProcessor.php", "/var/www/html/mautic/app/bundles/ApiBundle/State/PutProcessor.php");
    }
}
