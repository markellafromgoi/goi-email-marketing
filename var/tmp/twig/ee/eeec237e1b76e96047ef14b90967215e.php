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

/* @bundles/SmsBundle/Entity/SmsRepository.php */
class __TwigTemplate_02f12d3e9b791f19ebb8d029bcc8f249 extends Template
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

namespace Mautic\\SmsBundle\\Entity;

use Doctrine\\ORM\\Query;
use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\ProjectBundle\\Entity\\ProjectRepositoryTrait;

/**
 * @extends CommonRepository<Sms>
 */
class SmsRepository extends CommonRepository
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
            ->select(\$this->getTableAlias())
            ->from(Sms::class, \$this->getTableAlias(), \$this->getTableAlias().\x27.id\x27);

        if (empty(\$args[\x27iterable_mode\x27])) {
            \$q->leftJoin(\$this->getTableAlias().\x27.category\x27, \x27c\x27);
        }

        \$args[\x27qb\x27] = \$q;

        return parent::getEntities(\$args);
    }

    /**
     * @return iterable<Sms>
     */
    public function getPublishedBroadcastsIterable(?int \$id = null): iterable
    {
        return \$this->getPublishedBroadcastsQuery(\$id)->toIterable();
    }

    private function getPublishedBroadcastsQuery(?int \$id = null): Query
    {
        \$qb   = \$this->createQueryBuilder(\$this->getTableAlias());
        \$expr = \$this->getPublishedByDateExpression(\$qb, null, true, true, false);

        \$expr->add(
            \$qb->expr()->eq(\$this->getTableAlias().\x27.smsType\x27, \$qb->expr()->literal(\x27list\x27))
        );

        if (null !== \$id && 0 !== \$id) {
            \$expr->add(
                \$qb->expr()->eq(\$this->getTableAlias().\x27.id\x27, (int) \$id)
            );
        }
        \$qb->where(\$expr);

        return \$qb->getQuery();
    }

    /**
     * @return \\Doctrine\\DBAL\\Query\\QueryBuilder
     */
    public function getSegmentsContactsQuery(int \$smsId)
    {
        // Main query
        \$q = \$this->getEntityManager()->getConnection()->createQueryBuilder();
        \$q->from(MAUTIC_TABLE_PREFIX.\x27sms_message_list_xref\x27, \x27sml\x27)
            ->join(\x27sml\x27, MAUTIC_TABLE_PREFIX.\x27lead_lists\x27, \x27ll\x27, \x27ll.id = sml.leadlist_id and ll.is_published = 1\x27)
            ->join(\x27ll\x27, MAUTIC_TABLE_PREFIX.\x27lead_lists_leads\x27, \x27lll\x27, \x27lll.leadlist_id = sml.leadlist_id and lll.manually_removed = 0\x27)
            ->join(\x27lll\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27lll.lead_id = l.id\x27)
            ->where(
                \$q->expr()->and(
                    \$q->expr()->eq(\x27sml.sms_id\x27, \x27:smsId\x27)
                )
            )
            ->setParameter(\x27smsId\x27, \$smsId)
            // Order by ID so we can query by greater than X contact ID when batching
            ->orderBy(\x27lll.lead_id\x27);

        return \$q;
    }

    /**
     * Get amounts of sent and read emails.
     *
     * @return array
     */
    public function getSentCount()
    {
        \$q = \$this->_em->createQueryBuilder();
        \$q->select(\x27SUM(e.sentCount) as sent_count\x27)
            ->from(Sms::class, \x27e\x27);
        \$results = \$q->getQuery()->getSingleResult(Query::HYDRATE_ARRAY);

        if (!isset(\$results[\x27sent_count\x27])) {
            \$results[\x27sent_count\x27] = 0;
        }

        return \$results;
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
                \$returnParameter = true;
                break;
            case \$this->translator->trans(\x27mautic.project.searchcommand.name\x27):
            case \$this->translator->trans(\x27mautic.project.searchcommand.name\x27, [], null, \x27en_US\x27):
                return \$this->handleProjectFilter(
                    \$this->_em->getConnection()->createQueryBuilder(),
                    \x27sms_id\x27,
                    \x27sms_projects_xref\x27,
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
     * Up the click/sent counts.
     *
     * @param string \$type
     * @param int    \$increaseBy
     */
    public function upCount(\$id, \$type = \x27sent\x27, \$increaseBy = 1): void
    {
        try {
            \$q = \$this->_em->getConnection()->createQueryBuilder();

            \$q->update(MAUTIC_TABLE_PREFIX.\x27sms_messages\x27)
                ->set(\$type.\x27_count\x27, \$type.\x27_count + \x27.(int) \$increaseBy)
                ->where(\x27id = \x27.(int) \$id);

            \$q->executeStatement();
        } catch (\\Exception) {
            // not important
        }
    }

    /**
     * @param array<int> \$ignoreIds
     *
     * @return array
     */
    public function getSmsList(
        mixed \$search = \x27\x27,
        int \$limit = 10,
        int \$start = 0,
        bool \$viewOther = false,
        ?string \$smsType = null,
        ?string \$topLevel = null,
        array \$ignoreIds = [],
    ) {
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

        if (!empty(\$smsType)) {
            \$q->andWhere(
                \$q->expr()->eq(\x27e.smsType\x27, \$q->expr()->literal(\$smsType))
            );
        }

        if (\x27translation\x27 === \$topLevel) {
            \$q->andWhere(\$q->expr()->isNull(\x27e.translationParent\x27));
        }

        if (!empty(\$ignoreIds)) {
            \$q->andWhere(\$q->expr()->notIn(\x27e.id\x27, \x27:smsIds\x27))
                ->setParameter(\x27smsIds\x27, \$ignoreIds);
        }

        \$q->orderBy(\x27e.name\x27);

        if (!empty(\$limit)) {
            \$q->setFirstResult(\$start)
                ->setMaxResults(\$limit);
        }

        return \$q->getQuery()->getArrayResult();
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
        return "@bundles/SmsBundle/Entity/SmsRepository.php";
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
        return new Source("", "@bundles/SmsBundle/Entity/SmsRepository.php", "/var/www/html/mautic/app/bundles/SmsBundle/Entity/SmsRepository.php");
    }
}
