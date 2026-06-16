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

/* @bundles/UserBundle/Entity/RoleRepository.php */
class __TwigTemplate_a81961079daae4ddd71971ab91e97149 extends Template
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

namespace Mautic\\UserBundle\\Entity;

use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Event\\GlobalSearchEvent;

/**
 * @extends CommonRepository<Role>
 */
class RoleRepository extends CommonRepository
{
    /**
     * Get a list of roles.
     *
     * @return Paginator
     */
    public function getEntities(array \$args = [])
    {
        \$q = \$this->createQueryBuilder(\x27r\x27);
        \$q->select(\x27r\x27);

        \$sq = \$this->_em->createQueryBuilder()
            ->select(\x27count(u.id)\x27)
            ->from(User::class, \x27u\x27)
            ->where(\x27u.role = r\x27);

        \$q->addSelect(\x27(\x27.\$sq->getDql().\x27) as user_count\x27);

        \$args[\x27qb\x27] = \$q;

        return parent::getEntities(\$args);
    }

    /**
     * Get roles for global search without user count subquery.
     *
     * @param array<string, string|array<int, array<int|string, int|string|bool|null>>> \$filter
     */
    public function getEntitiesForGlobalSearch(array \$filter): Paginator
    {
        \$args = [
            \x27filter\x27           => \$filter,
            \x27start\x27            => 0,
            \x27limit\x27            => GlobalSearchEvent::RESULTS_LIMIT,
            \x27ignore_paginator\x27 => false,
        ];

        return parent::getEntities(\$args);
    }

    /**
     * Get a list of roles.
     *
     * @param string \$search
     * @param int    \$limit
     * @param int    \$start
     *
     * @return array
     */
    public function getRoleList(\$search = \x27\x27, \$limit = 10, \$start = 0)
    {
        \$q = \$this->_em->createQueryBuilder();

        \$q->select(\x27partial r.{id, name}\x27)
            ->from(Role::class, \x27r\x27);

        if (!empty(\$search)) {
            \$q->where(\x27r.name LIKE :search\x27)
                ->setParameter(\x27search\x27, \"{\$search}%\");
        }

        \$q->orderBy(\x27r.name\x27);

        if (!empty(\$limit)) {
            \$q->setFirstResult(\$start)
                ->setMaxResults(\$limit);
        }

        return \$q->getQuery()->getArrayResult();
    }

    protected function addCatchAllWhereClause(\$q, \$filter): array
    {
        return \$this->addStandardCatchAllWhereClause(
            \$q,
            \$filter,
            [
                \x27r.name\x27,
                \x27r.description\x27,
            ]
        );
    }

    protected function addSearchCommandWhereClause(\$q, \$filter): array
    {
        \$command                 = \$filter->command;
        \$unique                  = \$this->generateRandomParameterName();
        \$returnParameter         = false; // returning a parameter that is not used will lead to a Doctrine error
        [\$expr, \$parameters]     = parent::addSearchCommandWhereClause(\$q, \$filter);

        switch (\$command) {
            case \$this->translator->trans(\x27mautic.user.user.searchcommand.isadmin\x27):
            case \$this->translator->trans(\x27mautic.user.user.searchcommand.isadmin\x27, [], null, \x27en_US\x27):
                \$expr = \$q->expr()->eq(\x27r.isAdmin\x27, 1);
                break;
            case \$this->translator->trans(\x27mautic.core.searchcommand.name\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.name\x27, [], null, \x27en_US\x27):
                \$expr            = \$q->expr()->like(\x27r.name\x27, \x27:\x27.\$unique);
                \$returnParameter = true;
                break;
        }

        if (\$filter->not) {
            \$expr = \$q->expr()->not(\$expr);
        }

        if (\$returnParameter) {
            \$string     = (\$filter->strict) ? \$filter->string : \"%{\$filter->string}%\";
            \$parameters = [\"\$unique\" => \$string];
        }

        return [
            \$expr,
            \$parameters,
        ];
    }

    /**
     * Get a count of users that belong to the role.
     *
     * @return array
     */
    public function getUserCount(\$roleIds)
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$q->select(\x27count(u.id) as thecount, u.role_id\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27users\x27, \x27u\x27);

        \$returnArray = is_array(\$roleIds);

        if (!\$returnArray) {
            \$roleIds = [\$roleIds];
        }

        \$q->where(
            \$q->expr()->in(\x27u.role_id\x27, \$roleIds)
        )
            ->groupBy(\x27u.role_id\x27);

        \$result = \$q->executeQuery()->fetchAllAssociative();

        \$return = [];
        foreach (\$result as \$r) {
            \$return[\$r[\x27role_id\x27]] = \$r[\x27thecount\x27];
        }

        // Ensure lists without leads have a value
        foreach (\$roleIds as \$r) {
            if (!isset(\$return[\$r])) {
                \$return[\$r] = 0;
            }
        }

        return (\$returnArray) ? \$return : \$return[\$roleIds[0]];
    }

    /**
     * @return string[]
     */
    public function getSearchCommands(): array
    {
        \$commands = [
            \x27mautic.user.user.searchcommand.isadmin\x27,
            \x27mautic.core.searchcommand.name\x27,
        ];

        return array_merge(\$commands, parent::getSearchCommands());
    }

    protected function getDefaultOrder(): array
    {
        return [
            [\x27r.name\x27, \x27ASC\x27],
        ];
    }

    public function getTableAlias(): string
    {
        return \x27r\x27;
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
        return "@bundles/UserBundle/Entity/RoleRepository.php";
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
        return new Source("", "@bundles/UserBundle/Entity/RoleRepository.php", "/var/www/html/mautic/app/bundles/UserBundle/Entity/RoleRepository.php");
    }
}
