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

/* @bundles/UserBundle/Entity/UserRepository.php */
class __TwigTemplate_c06470beaefa6f1d80d7cece282f4d10 extends Template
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

use Doctrine\\DBAL\\Query\\QueryBuilder;
use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;

/**
 * @extends CommonRepository<User>
 */
class UserRepository extends CommonRepository
{
    /**
     * Find user by username or email.
     */
    public function findByIdentifier(string \$identifier): ?User
    {
        \$q = \$this->createQueryBuilder(\x27u\x27)
            ->where(\x27u.username = :identifier OR u.email = :identifier\x27)
            ->setParameter(\x27identifier\x27, \$identifier);

        \$result = \$q->getQuery()->getResult();

        return (!empty(\$result)) ? \$result[0] : null;
    }

    public function setLastLogin(\$user): void
    {
        \$now      = new DateTimeHelper();
        \$datetime = \$now->toUtcString();
        \$conn     = \$this->_em->getConnection();
        \$conn->update(MAUTIC_TABLE_PREFIX.\x27users\x27, [
            \x27last_login\x27  => \$datetime,
            \x27last_active\x27 => \$datetime,
        ], [\x27id\x27 => (int) \$user->getId()]);
    }

    public function setLastActive(\$user): void
    {
        \$now  = new DateTimeHelper();
        \$conn = \$this->_em->getConnection();
        \$conn->update(MAUTIC_TABLE_PREFIX.\x27users\x27, [\x27last_active\x27 => \$now->toUtcString()], [\x27id\x27 => (int) \$user->getId()]);
    }

    /**
     * Checks to ensure that a username and/or email is unique.
     *
     * @return array
     */
    public function checkUniqueUsernameEmail(\$params)
    {
        \$q = \$this->createQueryBuilder(\x27u\x27);

        if (isset(\$params[\x27email\x27])) {
            \$q->where(\x27u.username = :email OR u.email = :email\x27)
                ->setParameter(\x27email\x27, \$params[\x27email\x27]);
        }

        if (isset(\$params[\x27username\x27])) {
            \$q->orWhere(\x27u.username = :username OR u.email = :username\x27)
                ->setParameter(\x27username\x27, \$params[\x27username\x27]);
        }

        return \$q->getQuery()->getResult();
    }

    /**
     * Get a list of users.
     *
     * @return Paginator
     */
    public function getEntities(array \$args = [])
    {
        \$q = \$this
            ->createQueryBuilder(\x27u\x27)
            ->select(\x27u, r\x27)
            ->leftJoin(\x27u.role\x27, \x27r\x27);

        \$args[\x27qb\x27] = \$q;

        return parent::getEntities(\$args);
    }

    /**
     * Get a list of users for an autocomplete input.
     *
     * @param string \$search
     * @param int    \$limit
     * @param int    \$start
     * @param array  \$permissionLimiter
     *
     * @return array
     */
    public function getUserList(\$search = \x27\x27, \$limit = 10, \$start = 0, \$permissionLimiter = [])
    {
        \$q = \$this->_em->createQueryBuilder();

        \$q->select(\x27DISTINCT partial u.{id, firstName, lastName, email}\x27)
            ->from(User::class, \x27u\x27)
            ->leftJoin(\x27u.role\x27, \x27r\x27)
            ->leftJoin(\x27r.permissions\x27, \x27p\x27);

        if (!empty(\$search)) {
            \$q->where(
                \$q->expr()->orX(
                    \$q->expr()->like(\x27u.firstName\x27, \x27:search\x27),
                    \$q->expr()->like(\x27u.lastName\x27, \x27:search\x27),
                    \$q->expr()->like(
                        \$q->expr()->concat(\x27u.firstName\x27,
                            \$q->expr()->concat(
                                \$q->expr()->literal(\x27 \x27),
                                \x27u.lastName\x27
                            )
                        ),
                        \x27:search\x27
                    )
                )
            )
            ->setParameter(\x27search\x27, \"{\$search}%\");
        }

        if (!empty(\$permissionLimiter)) {
            // only get users with a role that has some sort of access to set permissions
            \$expr = \$q->expr()->andX();
            foreach (\$permissionLimiter as \$bundle => \$level) {
                \$expr->add(
                    \$q->expr()->andX(
                        \$q->expr()->eq(\x27p.bundle\x27, \$q->expr()->literal(\$bundle)),
                        \$q->expr()->eq(\x27p.name\x27, \$q->expr()->literal(\$level))
                    )
                );
            }
            \$expr = \$q->expr()->orX(
                \$q->expr()->eq(\x27r.isAdmin\x27, \x27:true\x27),
                \$expr
            );
            \$q->andWhere(\$expr);
        }

        \$q->andWhere(\x27u.isPublished = :true\x27)
            ->setParameter(\x27true\x27, true, \x27boolean\x27)
            ->orderBy(\x27u.firstName, u.lastName\x27);

        if (!empty(\$limit)) {
            \$q->setFirstResult(\$start)
                ->setMaxResults(\$limit);
        }

        return \$q->getQuery()->getArrayResult();
    }

    /**
     * Return list of Users for formType Choice.
     */
    public function getOwnerListChoices(): array
    {
        \$q = \$this->createQueryBuilder(\x27u\x27);

        \$q->select(\x27partial u.{id, firstName, lastName}\x27);

        \$q->andWhere(\x27u.isPublished = true\x27)
            ->orderBy(\x27u.firstName, u.lastName\x27);

        \$users = \$q->getQuery()->getResult();

        \$result = [];
        /** @var User \$user */
        foreach (\$users as \$user) {
            \$result[\$user->getName(true)] = \$user->getId();
        }

        return \$result;
    }

    /**
     * @param string \$search
     * @param int    \$limit
     * @param int    \$start
     *
     * @return array
     */
    public function getPositionList(\$search = \x27\x27, \$limit = 10, \$start = 0)
    {
        \$q = \$this->_em->createQueryBuilder()
            ->select(\x27u.position\x27)
            ->distinct()
            ->from(User::class, \x27u\x27)
            ->where(\"u.position != \x27\x27\")
            ->andWhere(\x27u.position IS NOT NULL\x27);
        if (!empty(\$search)) {
            \$q->andWhere(\x27u.position LIKE :search\x27)
                ->setParameter(\x27search\x27, \"{\$search}%\");
        }

        \$q->orderBy(\x27u.position\x27);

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
                \x27u.username\x27,
                \x27u.email\x27,
                \x27u.firstName\x27,
                \x27u.lastName\x27,
                \x27u.position\x27,
                \x27r.name\x27,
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
            case \$this->translator->trans(\x27mautic.core.searchcommand.ispublished\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.ispublished\x27, [], null, \x27en_US\x27):
                \$expr            = \$q->expr()->eq(\x27u.isPublished\x27, \":\$unique\");
                \$forceParameters = [\$unique => true];

                break;
            case \$this->translator->trans(\x27mautic.core.searchcommand.isunpublished\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.isunpublished\x27, [], null, \x27en_US\x27):
                \$expr            = \$q->expr()->eq(\x27u.isPublished\x27, \":\$unique\");
                \$forceParameters = [\$unique => false];

                break;
            case \$this->translator->trans(\x27mautic.user.user.searchcommand.isadmin\x27):
            case \$this->translator->trans(\x27mautic.user.user.searchcommand.isadmin\x27, [], null, \x27en_US\x27):
                \$expr            = \$q->expr()->eq(\x27r.isAdmin\x27, \":\$unique\");
                \$forceParameters = [\$unique => true];
                break;
            case \$this->translator->trans(\x27mautic.core.searchcommand.email\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.email\x27, [], null, \x27en_US\x27):
                \$expr            = \$q->expr()->like(\x27u.email\x27, \x27:\x27.\$unique);
                \$returnParameter = true;
                break;
            case \$this->translator->trans(\x27mautic.user.user.searchcommand.position\x27):
            case \$this->translator->trans(\x27mautic.user.user.searchcommand.position\x27, [], null, \x27en_US\x27):
                \$expr            = \$q->expr()->like(\x27u.position\x27, \x27:\x27.\$unique);
                \$returnParameter = true;
                break;
            case \$this->translator->trans(\x27mautic.user.user.searchcommand.username\x27):
            case \$this->translator->trans(\x27mautic.user.user.searchcommand.username\x27, [], null, \x27en_US\x27):
                \$expr            = \$q->expr()->like(\x27u.username\x27, \x27:\x27.\$unique);
                \$returnParameter = true;
                break;
            case \$this->translator->trans(\x27mautic.user.user.searchcommand.role\x27):
            case \$this->translator->trans(\x27mautic.user.user.searchcommand.role\x27, [], null, \x27en_US\x27):
                \$expr            = \$q->expr()->like(\x27r.name\x27, \x27:\x27.\$unique);
                \$returnParameter = true;
                break;
            case \$this->translator->trans(\x27mautic.core.searchcommand.name\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.name\x27, [], null, \x27en_US\x27):
                // This if/else can be removed once we upgrade to Dotrine 2.11 as both builders have the or() method there.
                if (\$q instanceof QueryBuilder) {
                    \$expr = \$q->expr()->or(
                        \$q->expr()->like(\x27u.firstName\x27, \x27:\x27.\$unique),
                        \$q->expr()->like(\x27u.lastName\x27, \x27:\x27.\$unique)
                    );
                } else {
                    \$expr = \$q->expr()->orX(
                        \$q->expr()->like(\x27u.firstName\x27, \x27:\x27.\$unique),
                        \$q->expr()->like(\x27u.lastName\x27, \x27:\x27.\$unique)
                    );
                }
                \$returnParameter = true;
                break;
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
            \x27mautic.core.searchcommand.email\x27,
            \x27mautic.core.searchcommand.ispublished\x27,
            \x27mautic.core.searchcommand.isunpublished\x27,
            \x27mautic.user.user.searchcommand.isadmin\x27,
            \x27mautic.core.searchcommand.name\x27,
            \x27mautic.user.user.searchcommand.position\x27,
            \x27mautic.user.user.searchcommand.role\x27,
            \x27mautic.user.user.searchcommand.username\x27,
        ];

        return array_merge(\$commands, parent::getSearchCommands());
    }

    protected function getDefaultOrder(): array
    {
        return [
            [\x27u.lastName\x27, \x27ASC\x27],
            [\x27u.firstName\x27, \x27ASC\x27],
            [\x27u.username\x27, \x27ASC\x27],
        ];
    }

    public function getTableAlias(): string
    {
        return \x27u\x27;
    }

    /**
     * @return User[]
     */
    public function getAllAdminUsers(): array
    {
        return \$this->createQueryBuilder(\x27u\x27)
            ->join(\x27u.role\x27, \x27r\x27)
            ->where(\x27r.isAdmin = 1\x27)
            ->getQuery()
            ->getResult();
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
        return "@bundles/UserBundle/Entity/UserRepository.php";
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
        return new Source("", "@bundles/UserBundle/Entity/UserRepository.php", "/var/www/html/mautic/app/bundles/UserBundle/Entity/UserRepository.php");
    }
}
