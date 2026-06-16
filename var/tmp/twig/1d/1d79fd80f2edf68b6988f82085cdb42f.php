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

/* @bundles/CoreBundle/Entity/TranslationEntityTrait.php */
class __TwigTemplate_cab660bccbffbe9deb4f6bd5c51ed9ec extends Template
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
 * @template T of TranslationEntityInterface
 */
trait TranslationEntityTrait
{
    /**
     * Set by AbstractCommonModel::getEntityBySlugs() if a language slug was used to fetch the entity.
     *
     * @var string
     */
    #[Groups([\x27page:read\x27, \x27download:read\x27, \x27email:read\x27])]
    public \$languageSlug;

    /**
     * @var Collection
     *
     * @phpstan-var Collection<int, T>
     **/
    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27download:write\x27, \x27email:read\x27, \x27email:write\x27, \x27dynamicContent:read\x27, \x27dynamicContent:write\x27])]
    private \$translationChildren;

    /**
     * @var TranslationEntityInterface|null
     *
     * @phpstan-var T|null
     **/
    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27download:write\x27, \x27email:read\x27, \x27email:write\x27, \x27dynamicContent:read\x27, \x27dynamicContent:write\x27])]
    private \$translationParent;

    #[Groups([\x27page:read\x27, \x27page:write\x27, \x27download:read\x27, \x27download:write\x27, \x27email:read\x27, \x27email:write\x27, \x27dynamicContent:read\x27, \x27dynamicContent:write\x27])]
    private string \$language = \x27en\x27;

    protected static function addTranslationMetadata(ClassMetadataBuilder \$builder, string \$entityClass, string \$languageColumnName = \x27lang\x27): void
    {
        \$builder->createOneToMany(\x27translationChildren\x27, \$entityClass)
            ->setIndexBy(\x27id\x27)
            ->setOrderBy([\x27isPublished\x27 => \x27DESC\x27])
            ->mappedBy(\x27translationParent\x27)
            ->build();

        \$builder->createManyToOne(\x27translationParent\x27, \$entityClass)
            ->inversedBy(\x27translationChildren\x27)
            ->addJoinColumn(\x27translation_parent_id\x27, \x27id\x27, true, false, \x27CASCADE\x27)
            ->build();

        \$builder->createField(\x27language\x27, \x27string\x27)
            ->columnName(\$languageColumnName)
            ->build();
    }

    public function addTranslationChild(TranslationEntityInterface \$child): static
    {
        if (!\$this->translationChildren->contains(\$child)) {
            \$this->translationChildren[] = \$child;
        }

        return \$this;
    }

    public function removeTranslationChild(TranslationEntityInterface \$child): void
    {
        \$this->translationChildren->removeElement(\$child);
    }

    /**
     * Get translated items.
     */
    public function getTranslationChildren(): ?Collection
    {
        return \$this->translationChildren;
    }

    public function setTranslationParent(?TranslationEntityInterface \$parent = null): self
    {
        if (method_exists(\$this, \x27isChanged\x27)) {
            \$this->isChanged(\x27translationParent\x27, \$parent);
        }

        \$this->translationParent = \$parent;

        return \$this;
    }

    public function getTranslationParent(): ?TranslationEntityInterface
    {
        return \$this->translationParent;
    }

    public function removeTranslationParent(): void
    {
        if (method_exists(\$this, \x27isChanged\x27)) {
            \$this->isChanged(\x27translationParent\x27, \x27\x27);
        }

        \$this->translationParent = null;
    }

    public function setLanguage(?string \$language): self
    {
        if (method_exists(\$this, \x27isChanged\x27)) {
            \$this->isChanged(\x27language\x27, \$language);
        }

        \$this->language = \$language;

        return \$this;
    }

    public function getLanguage(): ?string
    {
        return \$this->language;
    }

    /**
     * @param bool \$isChild True to return if the item is a translation of a parent
     */
    public function isTranslation(bool \$isChild = false): bool
    {
        \$parent   = \$this->getTranslationParent();
        \$children = \$this->getTranslationChildren();

        if (\$isChild) {
            return null !== \$parent;
        }

        return !empty(\$parent) || (\$children && count(\$children));
    }

    /**
     * Check if this entity has translations.
     */
    public function hasTranslations(): int
    {
        \$children = \$this->getTranslationChildren();

        return \$children ? count(\$children) : 0;
    }

    public function clearTranslations(): void
    {
        \$this->translationChildren = new ArrayCollection();
        \$this->translationParent   = null;
    }

    /**
     * Get translation parent/children.
     *
     * @return array<mixed>
     */
    public function getTranslations(bool \$onlyChildren = false): array
    {
        \$parent = \$this->getTranslationParent();

        if (empty(\$parent)) {
            \$parent = \$this;
        }

        \$children = \$parent->getTranslationChildren();

        if (\$children instanceof Collection) {
            \$children = \$children->toArray();
        }

        if (!is_array(\$children)) {
            \$children = [];
        }

        if (\$onlyChildren) {
            return \$children;
        }

        return [\$parent, \$children];
    }

    /**
     * @param string                      \$getter
     * @param ?TranslationEntityInterface \$variantParent
     *
     * @return int
     */
    protected function getAccumulativeTranslationCount(\$getter, \$variantParent = null)
    {
        \$count = 0;

        [\$parent, \$children] = \$this->getTranslations();
        if (\$variantParent != \$parent) {
            \$count = \$parent->\$getter();
        }

        foreach (\$children as \$translation) {
            if (\$variantParent != \$translation) {
                \$count += \$translation->\$getter();
            }
        }

        return \$count;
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
        return "@bundles/CoreBundle/Entity/TranslationEntityTrait.php";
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
        return new Source("", "@bundles/CoreBundle/Entity/TranslationEntityTrait.php", "/var/www/html/mautic/app/bundles/CoreBundle/Entity/TranslationEntityTrait.php");
    }
}
