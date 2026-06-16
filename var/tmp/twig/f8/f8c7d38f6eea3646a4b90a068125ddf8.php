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

/* @bundles/PointBundle/Entity/PointRepository.php */
class __TwigTemplate_617c05c9f2acceee09cfb0f455245edf extends Template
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

use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\ProjectBundle\\Entity\\ProjectRepositoryTrait;

/**
 * @extends CommonRepository<Point>
 */
class PointRepository extends CommonRepository
{
    use ProjectRepositoryTrait;

    public function getEntities(array \$args = [])
    {
        \$q = \$this->_em
            ->createQueryBuilder()
            ->select(\$this->getTableAlias().\x27, cat\x27)
            ->from(Point::class, \$this->getTableAlias())
            ->leftJoin(\$this->getTableAlias().\x27.category\x27, \x27cat\x27)
            ->leftJoin(\$this->getTableAlias().\x27.group\x27, \x27pl\x27);

        \$args[\x27qb\x27] = \$q;

        return parent::getEntities(\$args);
    }

    public function getTableAlias(): string
    {
        return \x27p\x27;
    }

    /**
     * Get array of published actions based on type.
     *
     * @param string \$type
     *
     * @return array
     */
    public function getPublishedByType(\$type)
    {
        \$q = \$this->createQueryBuilder(\x27p\x27)
            ->select(\x27partial p.{id, type, name, delta, repeatable, properties}\x27)
            ->setParameter(\x27type\x27, \$type);

        // make sure the published up and down dates are good
        \$expr = \$this->getPublishedByDateExpression(\$q);
        \$expr->add(\$q->expr()->eq(\x27p.type\x27, \x27:type\x27));

        \$q->where(\$expr);

        return \$q->getQuery()->getResult();
    }

    /**
     * @param string \$type
     * @param int    \$leadId
     */
    public function getCompletedLeadActions(\$type, \$leadId): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder()
            ->select(\x27p.*\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27point_lead_action_log\x27, \x27x\x27)
            ->innerJoin(\x27x\x27, MAUTIC_TABLE_PREFIX.\x27points\x27, \x27p\x27, \x27x.point_id = p.id\x27);

        // make sure the published up and down dates are good
        \$q->where(
            \$q->expr()->and(
                \$q->expr()->eq(\x27p.type\x27, \x27:type\x27),
                \$q->expr()->eq(\x27x.lead_id\x27, (int) \$leadId)
            )
        )
            ->setParameter(\x27type\x27, \$type);

        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$return = [];

        foreach (\$results as \$r) {
            \$return[\$r[\x27id\x27]] = \$r;
        }

        return \$return;
    }

    /**
     * @param int \$leadId
     */
    public function getCompletedLeadActionsByLeadId(\$leadId): array
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder()
            ->select(\x27p.*\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27point_lead_action_log\x27, \x27x\x27)
            ->innerJoin(\x27x\x27, MAUTIC_TABLE_PREFIX.\x27points\x27, \x27p\x27, \x27x.point_id = p.id\x27);

        // make sure the published up and down dates are good
        \$q->where(
            \$q->expr()->and(
                \$q->expr()->eq(\x27x.lead_id\x27, (int) \$leadId)
            )
        );

        \$results = \$q->executeQuery()->fetchAllAssociative();

        \$return = [];

        foreach (\$results as \$r) {
            \$return[\$r[\x27id\x27]] = \$r;
        }

        return \$return;
    }

    protected function addCatchAllWhereClause(\$q, \$filter): array
    {
        return \$this->addStandardCatchAllWhereClause(\$q, \$filter, [
            \x27p.name\x27,
            \x27p.description\x27,
        ]);
    }

    protected function addSearchCommandWhereClause(\$q, \$filter): array
    {
        return match (\$filter->command) {
            \$this->translator->trans(\x27mautic.project.searchcommand.name\x27), \$this->translator->trans(\x27mautic.project.searchcommand.name\x27, [], null, \x27en_US\x27) => \$this->handleProjectFilter(
                \$this->_em->getConnection()->createQueryBuilder(),
                \x27point_id\x27,
                \x27point_projects_xref\x27,
                \$this->getTableAlias(),
                \$filter->string,
                \$filter->not
            ),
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
        return "@bundles/PointBundle/Entity/PointRepository.php";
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
        return new Source("", "@bundles/PointBundle/Entity/PointRepository.php", "/var/www/html/mautic/app/bundles/PointBundle/Entity/PointRepository.php");
    }
}
