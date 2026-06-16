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

/* @bundles/CoreBundle/Entity/TranslationEntityInterface.php */
class __TwigTemplate_56ab6d72e4489405eae527a54193557c extends Template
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

use Doctrine\\Common\\Collections\\Collection;

/**
 * @method int|null getId()
 * @method bool     isPublished()
 */
interface TranslationEntityInterface
{
    public function getTranslationParent(): ?TranslationEntityInterface;

    public function setTranslationParent(?TranslationEntityInterface \$parent = null): self;

    public function removeTranslationParent(): void;

    public function getTranslationChildren(): ?Collection;

    /**
     * @return \$this
     */
    public function addTranslationChild(TranslationEntityInterface \$child);

    public function removeTranslationChild(TranslationEntityInterface \$child): void;

    /**
     * @return array<int, mixed>
     */
    public function getTranslations(bool \$onlyChildren = false): array;

    public function isTranslation(bool \$isChild = false): bool;

    public function getLanguage(): ?string;
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Entity/TranslationEntityInterface.php";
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
        return new Source("", "@bundles/CoreBundle/Entity/TranslationEntityInterface.php", "/var/www/html/mautic/app/bundles/CoreBundle/Entity/TranslationEntityInterface.php");
    }
}
