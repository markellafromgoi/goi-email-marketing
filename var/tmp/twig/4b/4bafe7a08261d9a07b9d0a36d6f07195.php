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

/* @bundles/CoreBundle/Entity/VariantEntityTrait.php */
class __TwigTemplate_d66e1df2b794756383f79222222fcd99 extends Template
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

namespace Mautic\\CoreBundle\\Entity;

use Doctrine\\Common\\Collections\\ArrayCollection;
use Doctrine\\Common\\Collections\\Collection;
use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Symfony\\Component\\Serializer\\Attribute\\Groups;

/**
 * @template T of VariantEntityInterface
 */
trait VariantEntityTrait
{
    /**
     * @var mixed
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$variantChildren;

    /**
     * @var VariantEntityInterface|null
     *
     * @phpstan-var T|null
     **/
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$variantParent;

    /**
     * @var array<mixed>|null
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$variantSettings = [];

    /**
     * @var \\DateTimeInterface|null
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27, \x27download:read\x27])]
    private \$variantStartDate;

    protected static function addVariantMetadata(ClassMetadataBuilder \$builder, string \$entityClass): void
    {
        \$builder->createManyToOne(\x27variantParent\x27, \$entityClass)
            ->inversedBy(\x27variantChildren\x27)
            ->addJoinColumn(\x27variant_parent_id\x27, \x27id\x27, true, false, \x27CASCADE\x27)
            ->build();

        \$builder->createOneToMany(\x27variantChildren\x27, \$entityClass)
            ->setIndexBy(\x27id\x27)
            ->setOrderBy([\x27isPublished\x27 => \x27DESC\x27])
            ->mappedBy(\x27variantParent\x27)
            ->build();

        \$builder->createField(\x27variantSettings\x27, \x27array\x27)
            ->columnName(\x27variant_settings\x27)
            ->nullable()
            ->build();

        \$builder->createField(\x27variantStartDate\x27, \x27datetime\x27)
            ->columnName(\x27variant_start_date\x27)
            ->nullable()
            ->build();
    }

    /**
     * Add variant.
     *
     * @return \$this
     */
    public function addVariantChild(VariantEntityInterface \$child): static
    {
        if (!\$this->getVariantChildren()->contains(\$child)) {
            \$this->variantChildren->add(\$child);
        }

        return \$this;
    }

    /**
     * Remove variant.
     */
    public function removeVariantChild(VariantEntityInterface \$child): void
    {
        \$this->getVariantChildren()->removeElement(\$child);
    }

    /**
     * Get variantChildren.
     */
    public function getVariantChildren(): ArrayCollection|Collection
    {
        return \$this->variantChildren;
    }

    public function setVariantParent(?VariantEntityInterface \$parent = null): static
    {
        if (method_exists(\$this, \x27isChanged\x27)) {
            \$this->isChanged(\x27variantParent\x27, \$parent);
        }

        \$this->variantParent = \$parent;

        return \$this;
    }

    public function getVariantParent(): ?VariantEntityInterface
    {
        return \$this->variantParent;
    }

    /**
     * Remove variant parent.
     */
    public function removeVariantParent(): void
    {
        \$this->setVariantParent();
    }

    /**
     * Set variantSettings.
     *
     * @param array<mixed> \$variantSettings
     *
     * @return \$this
     */
    public function setVariantSettings(array \$variantSettings): static
    {
        if (method_exists(\$this, \x27isChanged\x27)) {
            \$this->isChanged(\x27variantSettings\x27, \$variantSettings);
        }

        \$this->variantSettings = \$variantSettings;

        return \$this;
    }

    /**
     * Get variantSettings.
     *
     * @return array<mixed>
     */
    public function getVariantSettings(): array
    {
        return \$this->variantSettings ?? [];
    }

    public function getVariantStartDate(): mixed
    {
        return \$this->variantStartDate;
    }

    public function setVariantStartDate(mixed \$variantStartDate): static
    {
        if (method_exists(\$this, \x27isChanged\x27)) {
            \$this->isChanged(\x27variantStartDate\x27, \$variantStartDate);
        }

        \$this->variantStartDate = \$variantStartDate;

        return \$this;
    }

    /**
     * @param bool \$isChild True to return if the item is a variant of a parent
     */
    public function isVariant(bool \$isChild = false): bool
    {
        \$parent   = \$this->getVariantParent();
        \$children = \$this->getVariantChildren();

        if (\$isChild) {
            return (null === \$parent) ? false : true;
        }

        return (!empty(\$parent) || count(\$children)) ? true : false;
    }

    /**
     * Check if this entity has variants.
     */
    public function hasVariants(): int
    {
        return \$this->getVariantChildren()->count();
    }

    /**
     * Clear variants.
     */
    public function clearVariants(): void
    {
        \$this->variantChildren = new ArrayCollection();
        \$this->variantParent   = null;
    }

    /**
     * Get the variant parent/children.
     **.
     *
     * @return array<mixed>
     */
    public function getVariants(): array
    {
        \$parent = \$this->getVariantParent();
        if (empty(\$parent)) {
            \$parent = \$this;
        }

        \$children = [];
        if (\$parent->getVariantChildren()->count()) {
            \$children = \$parent->getVariantChildren()->toArray();
        }

        return [\$parent, \$children];
    }

    /**
     * Get an array of all IDs for parent/child variants and associated translations if applicable.
     *
     * @param bool \$publishedOnly
     *
     * @return array<int,int|string>
     */
    public function getRelatedEntityIds(\$publishedOnly = false): array
    {
        [\$parent, \$children] = \$this->getVariants();

        // If parent is not published and only published has been requested, no need to proceed
        if (\$parent && \$publishedOnly && !\$parent->isPublished()) {
            return [];
        }

        // If this is a new top level entity, it may not have an ID
        \$ids = (\$parent->getId()) ? [\$parent->getId()] : [];

        // Append translations for this variant if applicable
        \$this->appendTranslationEntityIds(\$this, \$ids, \$publishedOnly);

        foreach (\$children as \$variant) {
            if ((!\$publishedOnly || \$variant->isPublished()) && \$id = \$variant->getId()) {
                \$ids[] = \$id;

                // Append translations for this variant if applicable
                \$this->appendTranslationEntityIds(\$variant, \$ids, \$publishedOnly);
            }
        }

        return array_unique(\$ids);
    }

    protected function getAccumulativeVariantCount(string \$getter): mixed
    {
        [\$parent, \$children]     = \$this->getVariants();
        \$count                   = \$parent->\$getter();

        if (\$checkTranslations = method_exists(\$parent, \x27getAccumulativeTranslationCount\x27)) {
            // Append translations for this variant if applicable
            \$count += \$parent->getAccumulativeTranslationCount(\$getter, \$parent);
        }

        foreach (\$children as \$variant) {
            \$count += \$variant->\$getter();

            if (\$checkTranslations) {
                // Append translations for this variant if applicable
                \$count += \$variant->getAccumulativeTranslationCount(\$getter, \$variant);
            }
        }

        return \$count;
    }

    /**
     * Finds and appends IDs for translations of a variant.
     *
     * @param array<mixed> \$ids
     *
     * @param-out  array<mixed> \$ids
     */
    protected function appendTranslationEntityIds(object \$entity, array &\$ids, bool \$publishedOnly): void
    {
        if (!(\$entity instanceof TranslationEntityInterface && method_exists(\$this, \x27getTranslations\x27))) {
            return;
        }

        /** @var TranslationEntityInterface \$parentTranslation */
        /** @var ArrayCollection \$childrenTranslations */
        [\$parentTranslation, \$childrenTranslations] = \$entity->getTranslations();
        if (\$entity->getId() && \$parentTranslation != \$entity) {
            if (!\$publishedOnly || \$parentTranslation->isPublished()) {
                \$ids[] = \$parentTranslation->getId();
            }
        }

        if (!\$publishedOnly) {
            if (is_array(\$childrenTranslations)) {
                \$ids = array_merge(\$ids, array_keys(\$childrenTranslations));
            } elseif (\$childrenTranslations instanceof Collection) {
                \$ids = array_merge(\$ids, \$childrenTranslations->getKeys());
            }
        } else {
            foreach (\$childrenTranslations as \$translation) {
                if (\$translation->isPublished() && \$id = \$translation->getId()) {
                    \$ids[] = \$id;
                }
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
        return "@bundles/CoreBundle/Entity/VariantEntityTrait.php";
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
        return new Source("", "@bundles/CoreBundle/Entity/VariantEntityTrait.php", "/var/www/html/mautic/app/bundles/CoreBundle/Entity/VariantEntityTrait.php");
    }
}
