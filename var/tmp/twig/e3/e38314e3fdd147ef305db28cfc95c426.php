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

/* @bundles/CoreBundle/Doctrine/Mapping/AssociationBuilder.php */
class __TwigTemplate_f4c4e0e9fd779c9b0b01ff07e1d296d9 extends Template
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

namespace Mautic\\CoreBundle\\Doctrine\\Mapping;

/**
 * Override Doctrine\x27s builder classes to add support to orphanRemoval until the fix is incorporated into Doctrine release
 * See @see https://github.com/doctrine/doctrine2/pull/1326/.
 *
 * Also gives support for allowing a many-to-one to be the primary key
 */
class AssociationBuilder extends \\Doctrine\\ORM\\Mapping\\Builder\\AssociationBuilder
{
    /**
     * Set orphanRemoval.
     *
     * @param bool \$orphanRemoval
     *
     * @return AssociationBuilder
     */
    public function orphanRemoval(\$orphanRemoval = true)
    {
        \$this->mapping[\x27orphanRemoval\x27] = \$orphanRemoval;

        return \$this;
    }

    /**
     * Allow a many-to-one to be the ID.
     *
     * @return \$this
     */
    public function isPrimaryKey()
    {
        \$this->mapping[\x27id\x27] = true;

        return \$this;
    }

    /**
     * Mark this association as the parent for ownership/permission checks.
     * Used by entities that implement getPermissionUser() to delegate to a parent entity.
     *
     * @return \$this
     */
    public function isOwnershipParent()
    {
        \$this->mapping[\x27isOwnershipParent\x27] = true;

        return \$this;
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
        return "@bundles/CoreBundle/Doctrine/Mapping/AssociationBuilder.php";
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
        return new Source("", "@bundles/CoreBundle/Doctrine/Mapping/AssociationBuilder.php", "/var/www/html/mautic/app/bundles/CoreBundle/Doctrine/Mapping/AssociationBuilder.php");
    }
}
