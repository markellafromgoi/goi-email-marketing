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

/* @bundles/PointBundle/Entity/TriggerRepository.php */
class __TwigTemplate_8175b62a2360a0cb179e733d1108b6c3 extends Template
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

namespace Mautic\\PointBundle\\Entity;

use Doctrine\\Common\\Collections\\Order;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\ProjectBundle\\Entity\\ProjectRepositoryTrait;

/**
 * @extends CommonRepository<Trigger>
 */
class TriggerRepository extends CommonRepository
{
    use ProjectRepositoryTrait;

    public function getEntities(array \$args = [])
    {
        \$q = \$this->_em
            ->createQueryBuilder()
            ->select(\$this->getTableAlias().\x27, cat\x27)
            ->from(Trigger::class, \$this->getTableAlias())
            ->leftJoin(\$this->getTableAlias().\x27.category\x27, \x27cat\x27)
            ->leftJoin(\$this->getTableAlias().\x27.group\x27, \x27pl\x27);

        \$args[\x27qb\x27] = \$q;

        return parent::getEntities(\$args);
    }

    /**
     * Get a list of published triggers with color and points.
     *
     * @return array
     */
    public function getTriggerColors()
    {
        \$q = \$this->_em->createQueryBuilder()
            ->select(\x27partial t.{id, color, points}\x27)
            ->from(Trigger::class, \x27t\x27, \x27t.id\x27);

        \$q->where(\$this->getPublishedByDateExpression(\$q));
        \$q->orderBy(\x27t.points\x27, Order::Ascending->value);

        return \$q->getQuery()->getArrayResult();
    }

    public function getTableAlias(): string
    {
        return \x27t\x27;
    }

    protected function addCatchAllWhereClause(\$q, \$filter): array
    {
        return \$this->addStandardCatchAllWhereClause(\$q, \$filter, [
            \x27t.name\x27,
            \x27t.description\x27,
        ]);
    }

    protected function addSearchCommandWhereClause(\$q, \$filter): array
    {
        return match (\$filter->command) {
            \$this->translator->trans(\x27mautic.project.searchcommand.name\x27), \$this->translator->trans(\x27mautic.project.searchcommand.name\x27, [], null, \x27en_US\x27) => \$this->handleProjectFilter(
                \$this->_em->getConnection()->createQueryBuilder(),
                \x27point_trigger_id\x27,
                \x27point_trigger_projects_xref\x27,
                \$this->getTableAlias(),
                \$filter->string,
                \$filter->not
            ),
            // Handle standard search commands
            default => \$this->addStandardSearchCommandWhereClause(\$q, \$filter),
        };
    }

    /**
     * @return string[]
     */
    public function getSearchCommands(): array
    {
        return array_merge([\x27mautic.project.searchcommand.name\x27], \$this->getStandardSearchCommands());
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
        return "@bundles/PointBundle/Entity/TriggerRepository.php";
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
        return new Source("", "@bundles/PointBundle/Entity/TriggerRepository.php", "/var/www/html/mautic/app/bundles/PointBundle/Entity/TriggerRepository.php");
    }
}
