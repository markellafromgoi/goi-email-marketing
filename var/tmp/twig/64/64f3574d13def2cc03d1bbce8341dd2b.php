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

/* @bundles/StageBundle/Entity/StageRepository.php */
class __TwigTemplate_5dc31965d00432379e6ec648c845ddc3 extends Template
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

namespace Mautic\\StageBundle\\Entity;

use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\ProjectBundle\\Entity\\ProjectRepositoryTrait;

/**
 * @extends CommonRepository<Stage>
 */
class StageRepository extends CommonRepository
{
    use ProjectRepositoryTrait;

    public function getEntities(array \$args = [])
    {
        \$q = \$this
            ->createQueryBuilder(\$this->getTableAlias())
            ->leftJoin(\$this->getTableAlias().\x27.category\x27, \x27c\x27);

        \$args[\x27qb\x27] = \$q;

        return parent::getEntities(\$args);
    }

    public function getTableAlias(): string
    {
        return \x27s\x27;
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
        \$q = \$this->createQueryBuilder(\x27s\x27)
            ->select(\x27partial s.{id, name}\x27)
            ->setParameter(\x27type\x27, \$type);

        // make sure the published up and down dates are good
        \$expr = \$this->getPublishedByDateExpression(\$q);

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
            ->select(\x27s.*\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27stage_lead_action_log\x27, \x27x\x27)
            ->innerJoin(\x27x\x27, MAUTIC_TABLE_PREFIX.\x27stages\x27, \x27s\x27, \x27x.stage_id = s.id\x27);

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
            \x27s.name\x27,
            \x27s.description\x27,
        ]);
    }

    protected function addSearchCommandWhereClause(\$q, \$filter): array
    {
        return match (\$filter->command) {
            \$this->translator->trans(\x27mautic.project.searchcommand.name\x27), \$this->translator->trans(\x27mautic.project.searchcommand.name\x27, [], null, \x27en_US\x27) => \$this->handleProjectFilter(
                \$this->_em->getConnection()->createQueryBuilder(),
                \x27stage_id\x27,
                \x27stage_projects_xref\x27,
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

    /**
     * Get a list of lists.
     *
     * @param bool   \$user
     * @param string \$id
     *
     * @return array
     */
    public function getStages(\$user = false, \$id = \x27\x27)
    {
        static \$stages = [];

        if (is_object(\$user)) {
            \$user = \$user->getId();
        }

        \$key = (int) \$user.\$id;
        if (isset(\$stages[\$key])) {
            return \$stages[\$key];
        }

        \$q = \$this->_em->createQueryBuilder()
            ->from(Stage::class, \x27s\x27, \x27s.id\x27);

        \$q->select(\x27partial s.{id, name}\x27)
            ->andWhere(\$q->expr()->eq(\x27s.isPublished\x27, \x27:true\x27))
            ->setParameter(\x27true\x27, true, \x27boolean\x27);

        if (!empty(\$user)) {
            \$q->orWhere(\x27s.createdBy = :user\x27);
            \$q->setParameter(\x27user\x27, \$user);
        }

        if (!empty(\$id)) {
            \$q->andWhere(
                \$q->expr()->neq(\x27s.id\x27, \$id)
            );
        }

        \$q->orderBy(\x27s.name\x27);

        \$results = \$q->getQuery()->getArrayResult();

        \$stages[\$key] = \$results;

        return \$results;
    }

    /**
     * Get a list of stages.
     *
     * @return array
     */
    public function getStageByName(\$stageName)
    {
        if (!\$stageName) {
            return false;
        }

        \$q = \$this->_em->createQueryBuilder()
            ->from(Stage::class, \x27s\x27, \x27s.id\x27);

        \$q->select(\x27partial s.{id, name}\x27)
            ->andWhere(\$q->expr()->eq(\x27s.isPublished\x27, \x27:true\x27))
            ->setParameter(\x27true\x27, true, \x27boolean\x27);
        \$q->andWhere(\x27s.name = :stage\x27)
            ->setParameter(\x27stage\x27, \$stageName);

        \$result = \$q->getQuery()->getResult();

        if (\$result) {
            \$key = array_keys(\$result);

            return \$result[\$key[0]];
        }

        return null;
    }

    /**
     * @param string|int \$value
     *
     * @return Stage|null
     */
    public function findByIdOrName(\$value)
    {
        \$qb = \$this->_em->createQueryBuilder()
            ->select(\x27s\x27)
            ->from(Stage::class, \x27s\x27);

        if (is_numeric(\$value)) {
            // This is numeric value so check id and name
            \$qb->where(\x27s.id = :value\x27);
        } else {
            // This is string, no need to check IDs
            \$qb->where(\x27s.name = :value\x27);
        }

        return \$qb
            ->setParameter(\x27value\x27, \$value)
            ->getQuery()
            ->getOneOrNullResult();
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
        return "@bundles/StageBundle/Entity/StageRepository.php";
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
        return new Source("", "@bundles/StageBundle/Entity/StageRepository.php", "/var/www/html/mautic/app/bundles/StageBundle/Entity/StageRepository.php");
    }
}
