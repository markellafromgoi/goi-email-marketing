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

/* @bundles/DynamicContentBundle/Entity/DynamicContentRepository.php */
class __TwigTemplate_e1a7f518fcae505b953f5cb4ce4216c5 extends Template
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

namespace Mautic\\DynamicContentBundle\\Entity;

use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Helper\\Serializer;
use Mautic\\ProjectBundle\\Entity\\ProjectRepositoryTrait;

/**
 * @extends CommonRepository<DynamicContent>
 */
class DynamicContentRepository extends CommonRepository
{
    use ProjectRepositoryTrait;

    /**
     * Get a list of entities.
     *
     * @return Paginator
     */
    public function getEntities(array \$args = [])
    {
        \$q = \$this->_em
            ->createQueryBuilder()
            ->select(\x27e\x27)
            ->from(DynamicContent::class, \x27e\x27, \x27e.id\x27);

        if (empty(\$args[\x27iterable_mode\x27])) {
            \$q->leftJoin(\x27e.category\x27, \x27c\x27);
        }

        \$args[\x27qb\x27] = \$q;

        return parent::getEntities(\$args);
    }

    /**
     * @param \\Doctrine\\ORM\\QueryBuilder|\\Doctrine\\DBAL\\Query\\QueryBuilder \$q
     */
    protected function addSearchCommandWhereClause(\$q, \$filter): array
    {
        [\$expr, \$parameters] = \$this->addStandardSearchCommandWhereClause(\$q, \$filter);
        if (\$expr) {
            return [\$expr, \$parameters];
        }

        [\$expr, \$parameters] = parent::addSearchCommandWhereClause(\$q, \$filter);
        if (\$expr) {
            return [\$expr, \$parameters];
        }

        \$command         = \$filter->command;
        \$unique          = \$this->generateRandomParameterName();
        \$returnParameter = false; // returning a parameter that is not used will lead to a Doctrine error

        switch (\$command) {
            case \$this->translator->trans(\x27mautic.core.searchcommand.lang\x27):
                \$langUnique      = \$this->generateRandomParameterName();
                \$langValue       = \$filter->string.\x27_%\x27;
                \$forceParameters = [
                    \$langUnique => \$langValue,
                    \$unique     => \$filter->string,
                ];
                \$expr = \$q->expr()->or(
                    \$q->expr()->eq(\x27e.language\x27, \":\$unique\"),
                    \$q->expr()->like(\x27e.language\x27, \":\$langUnique\")
                );
                break;
            case \$this->translator->trans(\x27mautic.project.searchcommand.name\x27):
            case \$this->translator->trans(\x27mautic.project.searchcommand.name\x27, [], null, \x27en_US\x27):
                return \$this->handleProjectFilter(
                    \$this->_em->getConnection()->createQueryBuilder(),
                    \x27dynamic_content_id\x27,
                    \x27dynamic_content_projects_xref\x27,
                    \$this->getTableAlias(),
                    \$filter->string,
                    \$filter->not
                );
        }

        if (\$expr && \$filter->not) {
            \$expr = \$q->expr()->not(\$expr);
        }

        if (!empty(\$forceParameters)) {
            \$parameters = \$forceParameters;
        } elseif (\$returnParameter) {
            \$string     = (\$filter->strict) ? \$filter->string : \"%{\$filter->string}%\";
            \$parameters = [\"\$unique\" => \$string];
        }

        return [\$expr, \$parameters];
    }

    /**
     * @return string[]
     */
    public function getSearchCommands(): array
    {
        \$commands = [
            \x27mautic.core.searchcommand.ispublished\x27,
            \x27mautic.core.searchcommand.isunpublished\x27,
            \x27mautic.core.searchcommand.isuncategorized\x27,
            \x27mautic.core.searchcommand.ismine\x27,
            \x27mautic.core.searchcommand.category\x27,
            \x27mautic.core.searchcommand.lang\x27,
            \x27mautic.project.searchcommand.name\x27,
        ];

        return array_merge(\$commands, parent::getSearchCommands());
    }

    /**
     * @return array<array<string>>
     */
    protected function getDefaultOrder(): array
    {
        return [
            [\x27e.name\x27, \x27ASC\x27],
        ];
    }

    public function getTableAlias(): string
    {
        return \x27e\x27;
    }

    /**
     * Up the sent counts.
     *
     * @param int \$increaseBy
     */
    public function upSentCount(\$id, \$increaseBy = 1): void
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$q->update(MAUTIC_TABLE_PREFIX.\x27dynamic_content\x27)
            ->set(\x27sent_count\x27, \x27sent_count + \x27.(int) \$increaseBy)
            ->where(\x27id = \x27.(int) \$id);

        \$q->executeStatement();
    }

    /**
     * @param string \$search
     * @param int    \$limit
     * @param int    \$start
     * @param bool   \$viewOther
     * @param bool   \$topLevel
     * @param array  \$ignoreIds
     * @param string \$where
     *
     * @return array
     */
    public function getDynamicContentList(\$search = \x27\x27, \$limit = 10, \$start = 0, \$viewOther = false, \$topLevel = false, \$ignoreIds = [], \$where = null)
    {
        \$q = \$this->createQueryBuilder(\x27e\x27);
        \$q->select(\x27partial e.{id, name, language}\x27);

        if (!empty(\$search)) {
            if (is_array(\$search)) {
                \$search = array_map(\x27intval\x27, \$search);
                \$q->andWhere(\$q->expr()->in(\x27e.id\x27, \x27:search\x27))
                  ->setParameter(\x27search\x27, \$search);
            } else {
                \$q->andWhere(\$q->expr()->like(\x27e.name\x27, \x27:search\x27))
                  ->setParameter(\x27search\x27, \"%{\$search}%\");
            }
        }

        if (!\$viewOther) {
            \$q->andWhere(\$q->expr()->eq(\x27e.createdBy\x27, \x27:id\x27))
                ->setParameter(\x27id\x27, \$this->currentUser->getId());
        }

        if (\x27translation\x27 == \$topLevel) {
            // only get top level pages
            \$q->andWhere(\$q->expr()->isNull(\x27e.translationParent\x27));
        } elseif (\x27variant\x27 == \$topLevel) {
            \$q->andWhere(\$q->expr()->isNull(\x27e.variantParent\x27));
        }

        if (!empty(\$ignoreIds)) {
            \$q->andWhere(\$q->expr()->notIn(\x27e.id\x27, \x27:dwc_ids\x27))
                ->setParameter(\x27dwc_ids\x27, \$ignoreIds);
        }

        if (\$where) {
            \$q->andWhere(\$where);
        }

        \$q->orderBy(\x27e.name\x27);

        if (!empty(\$limit)) {
            \$q->setFirstResult(\$start)
                ->setMaxResults(\$limit);
        }

        return \$q->getQuery()->getArrayResult();
    }

    /**
     * @return bool|object|null
     */
    public function getDynamicContentForSlotFromCampaign(\$slot)
    {
        \$qb = \$this->_em->getConnection()->createQueryBuilder();

        \$qb->select(\x27ce.properties\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27campaign_events\x27, \x27ce\x27)
            ->leftJoin(\x27ce\x27, MAUTIC_TABLE_PREFIX.\x27campaigns\x27, \x27c\x27, \x27c.id = ce.campaign_id\x27)
            ->andWhere(\$qb->expr()->eq(\x27ce.type\x27, \$qb->expr()->literal(\x27dwc.decision\x27)))
            ->andWhere(\$qb->expr()->like(\x27ce.properties\x27, \x27:slot\x27))
            ->setParameter(\x27slot\x27, \x27%\x27.\$slot.\x27%\x27)
            ->orderBy(\x27c.is_published\x27);

        \$result = \$qb->executeQuery()->fetchAllAssociative();

        foreach (\$result as \$item) {
            \$properties = Serializer::decode(\$item[\x27properties\x27]);

            if (isset(\$properties[\x27dynamicContent\x27])) {
                \$dwc = \$this->getEntity(\$properties[\x27dynamicContent\x27]);

                if (\$dwc instanceof DynamicContent) {
                    return \$dwc;
                }
            }
        }

        return false;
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
        return "@bundles/DynamicContentBundle/Entity/DynamicContentRepository.php";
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
        return new Source("", "@bundles/DynamicContentBundle/Entity/DynamicContentRepository.php", "/var/www/html/mautic/app/bundles/DynamicContentBundle/Entity/DynamicContentRepository.php");
    }
}
