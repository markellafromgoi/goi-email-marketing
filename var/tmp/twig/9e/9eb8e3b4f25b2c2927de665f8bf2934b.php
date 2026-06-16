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

/* @bundles/CoreBundle/Entity/VariantEntityInterface.php */
class __TwigTemplate_a42479e2718dd9e33b6320ee961d56a3 extends Template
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

interface VariantEntityInterface
{
    /**
     * @return int|null
     */
    public function getId();

    public function getVariantParent(): ?VariantEntityInterface;

    /**
     * @return \$this
     */
    public function setVariantParent(?VariantEntityInterface \$parent = null): static;

    public function removeVariantParent(): void;

    public function getVariantChildren(): ArrayCollection|Collection;

    /**
     * @return \$this
     */
    public function addVariantChild(VariantEntityInterface \$child): static;

    public function removeVariantChild(VariantEntityInterface \$child): void;

    /**
     * @return array<mixed>
     */
    public function getVariantSettings(): array;

    public function getVariantStartDate(): mixed;

    /**
     * @return array<int, mixed>
     */
    public function getVariants(): array;

    public function isVariant(bool \$isChild = false): bool;
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Entity/VariantEntityInterface.php";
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
        return new Source("", "@bundles/CoreBundle/Entity/VariantEntityInterface.php", "/var/www/html/mautic/app/bundles/CoreBundle/Entity/VariantEntityInterface.php");
    }
}
