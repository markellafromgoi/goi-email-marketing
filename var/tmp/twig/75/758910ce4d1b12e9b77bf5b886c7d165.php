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

/* @bundles/AssetBundle/Entity/AssetRepository.php */
class __TwigTemplate_b0444cdd880202f7f98507782d23e6dc extends Template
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

namespace Mautic\\AssetBundle\\Entity;

use Doctrine\\Common\\Collections\\Order;
use Doctrine\\ORM\\EntityNotFoundException;
use Doctrine\\ORM\\NonUniqueResultException;
use Doctrine\\ORM\\NoResultException;
use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\ProjectBundle\\Entity\\ProjectRepositoryTrait;

/**
 * @extends CommonRepository<Asset>
 */
class AssetRepository extends CommonRepository
{
    use ProjectRepositoryTrait;

    /**
     * Get a list of entities.
     *
     * @return Paginator
     */
    public function getEntities(array \$args = [])
    {
        \$q = \$this
            ->createQueryBuilder(\x27a\x27)
            ->select(\x27a\x27)
            ->leftJoin(\x27a.category\x27, \x27c\x27);

        \$args[\x27qb\x27] = \$q;

        return parent::getEntities(\$args);
    }

    /**
     * @param string     \$search
     * @param int        \$limit
     * @param int        \$start
     * @param bool|false \$viewOther
     *
     * @return array
     */
    public function getAssetList(\$search = \x27\x27, \$limit = 10, \$start = 0, \$viewOther = false)
    {
        \$q = \$this->createQueryBuilder(\x27a\x27);
        \$q->select(\x27partial a.{id, title, path, alias, language}\x27);

        if (!empty(\$search)) {
            \$q->andWhere(\$q->expr()->like(\x27a.title\x27, \x27:search\x27))
                ->setParameter(\x27search\x27, \"%{\$search}%\");
        }

        if (!\$viewOther) {
            \$q->andWhere(\$q->expr()->eq(\x27a.createdBy\x27, \x27:id\x27))
                ->setParameter(\x27id\x27, \$this->currentUser->getId());
        }

        \$q->orderBy(\x27a.title\x27);

        if (!empty(\$limit)) {
            \$q->setFirstResult(\$start)
                ->setMaxResults(\$limit);
        }

        return \$q->getQuery()->getArrayResult();
    }

    /**
     * @param \\Doctrine\\ORM\\QueryBuilder|\\Doctrine\\DBAL\\Query\\QueryBuilder \$q
     */
    protected function addCatchAllWhereClause(\$q, \$filter): array
    {
        return \$this->addStandardCatchAllWhereClause(\$q, \$filter, [
            \x27a.title\x27,
            \x27a.alias\x27,
        ]);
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

        \$command         = \$field         = \$filter->command;
        \$unique          = \$this->generateRandomParameterName();
        \$returnParameter = false; // returning a parameter that is not used will lead to a Doctrine error
        switch (\$command) {
            case \$this->translator->trans(\x27mautic.asset.asset.searchcommand.isexpired\x27):
            case \$this->translator->trans(\x27mautic.asset.asset.searchcommand.isexpired\x27, [], null, \x27en_US\x27):
                \$expr = sprintf(
                    \"(a.isPublished = :%1\\\$s AND a.publishDown IS NOT NULL AND a.publishDown <> \x27\x27 AND a.publishDown < CURRENT_TIMESTAMP())\",
                    \$unique
                );
                \$forceParameters = [\$unique => true];
                break;
            case \$this->translator->trans(\x27mautic.asset.asset.searchcommand.ispending\x27):
            case \$this->translator->trans(\x27mautic.asset.asset.searchcommand.ispending\x27, [], null, \x27en_US\x27):
                \$expr = sprintf(
                    \"(a.isPublished = :%1\\\$s AND a.publishUp IS NOT NULL AND a.publishUp <> \x27\x27 AND a.publishUp > CURRENT_TIMESTAMP())\",
                    \$unique
                );
                \$forceParameters = [\$unique => true];
                break;
            case \$this->translator->trans(\x27mautic.asset.asset.searchcommand.lang\x27):
                \$langUnique      = \$this->generateRandomParameterName();
                \$langValue       = \$filter->string.\x27_%\x27;
                \$forceParameters = [
                    \$langUnique => \$langValue,
                    \$unique     => \$filter->string,
                ];
                \$expr            = \x27(\x27.\$q->expr()->eq(\x27a.language\x27, \":\$unique\").\x27 OR \x27.\$q->expr()->like(\x27a.language\x27, \":\$langUnique\").\x27)\x27;
                \$returnParameter = true;
                break;
            case \$this->translator->trans(\x27mautic.project.searchcommand.name\x27):
            case \$this->translator->trans(\x27mautic.project.searchcommand.name\x27, [], null, \x27en_US\x27):
                return \$this->handleProjectFilter(
                    \$this->_em->getConnection()->createQueryBuilder(),
                    \x27asset_id\x27,
                    \x27asset_projects_xref\x27,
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
        } elseif (!\$returnParameter) {
            \$parameters = [];
        } else {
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
            \x27mautic.asset.asset.searchcommand.isexpired\x27,
            \x27mautic.asset.asset.searchcommand.ispending\x27,
            \x27mautic.core.searchcommand.category\x27,
            \x27mautic.asset.asset.searchcommand.lang\x27,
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
            [\x27a.title\x27, \x27ASC\x27],
        ];
    }

    public function getTableAlias(): string
    {
        return \x27a\x27;
    }

    /**
     * Gets the sum size of assets.
     */
    public function getAssetSize(array \$assets): int
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();
        \$q->select(\x27sum(a.size) as total_size\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27assets\x27, \x27a\x27)
            ->where(\x27a.id IN (:assetIds)\x27)
            ->setParameter(\x27assetIds\x27, \$assets, \\Doctrine\\DBAL\\ArrayParameterType::INTEGER);

        \$result = \$q->executeQuery()->fetchAllAssociative();

        return (int) \$result[0][\x27total_size\x27];
    }

    /**
     * @param int        \$increaseBy
     * @param bool|false \$unique
     */
    public function upDownloadCount(\$id, \$increaseBy = 1, \$unique = false): void
    {
        \$q = \$this->_em->getConnection()->createQueryBuilder();

        \$q->update(MAUTIC_TABLE_PREFIX.\x27assets\x27)
            ->set(\x27download_count\x27, \x27download_count + \x27.(int) \$increaseBy)
            ->where(\x27id = \x27.(int) \$id);

        if (\$unique) {
            \$q->set(\x27unique_download_count\x27, \x27unique_download_count + \x27.(int) \$increaseBy);
        }

        \$q->executeStatement();
    }

    /**
     * @param int \$categoryId
     *
     * @return Asset
     *
     * @throws NoResultException
     * @throws NonUniqueResultException
     */
    public function getLatestAssetForCategory(\$categoryId)
    {
        \$q = \$this->createQueryBuilder(\$this->getTableAlias());
        \$q->where(\$this->getTableAlias().\x27.category = :categoryId\x27);
        \$q->andWhere(\$this->getTableAlias().\x27.isPublished = TRUE\x27);
        \$q->setParameter(\x27categoryId\x27, \$categoryId);
        \$q->orderBy(\$this->getTableAlias().\x27.dateAdded\x27, Order::Descending->value);
        \$q->setMaxResults(1);

        return \$q->getQuery()->getSingleResult();
    }

    /**
     * Finds a single Asset entity by its canonical UUID slug.
     *
     * @throws NonUniqueResultException
     * @throws EntityNotFoundException
     */
    public function findOneByUuid(string \$slug): Asset
    {
        \$asset = \$this->createQueryBuilder(\x27a\x27)
            ->where(\x27a.uuid = :uuid\x27)
            ->setParameter(\x27uuid\x27, \$slug)
            ->getQuery()
            ->getOneOrNullResult();

        if (!\$asset) {
            throw EntityNotFoundException::fromClassNameAndIdentifier(Asset::class, [\x27uuid\x27 => \$slug]);
        }

        return \$asset;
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
        return "@bundles/AssetBundle/Entity/AssetRepository.php";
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
        return new Source("", "@bundles/AssetBundle/Entity/AssetRepository.php", "/var/www/html/mautic/app/bundles/AssetBundle/Entity/AssetRepository.php");
    }
}
