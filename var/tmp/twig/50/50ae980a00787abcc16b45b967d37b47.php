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

/* @bundles/NotificationBundle/Entity/NotificationRepository.php */
class __TwigTemplate_53dc2bc3dd39ee649167acd528986d97 extends Template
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

namespace Mautic\\NotificationBundle\\Entity;

use Doctrine\\ORM\\Query;
use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Mautic\\CoreBundle\\Entity\\CommonRepository;

/**
 * @extends CommonRepository<Notification>
 */
class NotificationRepository extends CommonRepository
{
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
            ->from(Notification::class, \x27e\x27, \x27e.id\x27);
        if (empty(\$args[\x27iterable_mode\x27])) {
            \$q->leftJoin(\x27e.category\x27, \x27c\x27);
        }

        \$args[\x27qb\x27] = \$q;

        return parent::getEntities(\$args);
    }

    /**
     * Get amounts of sent and read notifications.
     *
     * @return array
     */
    public function getSentReadCount()
    {
        \$q = \$this->_em->createQueryBuilder();
        \$q->select(\x27SUM(e.sentCount) as sent_count, SUM(e.readCount) as read_count\x27)
            ->from(Notification::class, \x27e\x27);
        \$results = \$q->getQuery()->getSingleResult(Query::HYDRATE_ARRAY);

        if (!isset(\$results[\x27sent_count\x27])) {
            \$results[\x27sent_count\x27] = 0;
        }
        if (!isset(\$results[\x27read_count\x27])) {
            \$results[\x27read_count\x27] = 0;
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
            case \$this->translator->trans(\x27mautic.core.searchcommand.lang\x27, [], null, \x27en_US\x27):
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

            \$q->update(MAUTIC_TABLE_PREFIX.\x27push_notifications\x27)
                ->set(\$type.\x27_count\x27, \$type.\x27_count + \x27.(int) \$increaseBy)
                ->where(\x27id = \x27.(int) \$id);

            \$q->executeStatement();
        } catch (\\Exception) {
            // not important
        }
    }

    /**
     * @param string \$search
     * @param int    \$limit
     * @param int    \$start
     * @param bool   \$viewOther
     * @param string \$notificationType
     *
     * @return array
     */
    public function getNotificationList(\$search = \x27\x27, \$limit = 10, \$start = 0, \$viewOther = false, \$notificationType = null)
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

        if (!empty(\$notificationType)) {
            \$q->andWhere(
                \$q->expr()->eq(\x27e.notificationType\x27, \$q->expr()->literal(\$notificationType))
            );
        }

        \$q->andWhere(\x27e.mobile != 1\x27);

        \$q->orderBy(\x27e.name\x27);

        if (!empty(\$limit)) {
            \$q->setFirstResult(\$start)
                ->setMaxResults(\$limit);
        }

        return \$q->getQuery()->getArrayResult();
    }

    /**
     * @param string|array<mixed> \$search
     * @param array<mixed>        \$options
     *
     * @return array<int, array<string, int|string>>
     */
    public function getMobileNotificationList(string|array \$search = \x27\x27, int \$limit = 10, int \$start = 0, bool \$viewOther = false, array \$options = []): array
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

        if (!empty(\$options[\x27notification_type\x27])) {
            \$q->andWhere(
                \$q->expr()->eq(\x27e.notificationType\x27, \$q->expr()->literal(\$options[\x27notification_type\x27]))
            );
        }

        if (!empty(\$options[\x27top_level\x27]) && \x27translation\x27 === \$options[\x27top_level\x27]) {
            \$q->andWhere(\$q->expr()->isNull(\x27e.translationParent\x27));
        }

        if (!empty(\$options[\x27ignore_ids\x27])) {
            \$q->andWhere(\$q->expr()->notIn(\x27e.id\x27, \$options[\x27ignore_ids\x27]));
        }

        \$q->andWhere(\x27e.mobile = 1\x27);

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
        return "@bundles/NotificationBundle/Entity/NotificationRepository.php";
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
        return new Source("", "@bundles/NotificationBundle/Entity/NotificationRepository.php", "/var/www/html/mautic/app/bundles/NotificationBundle/Entity/NotificationRepository.php");
    }
}
