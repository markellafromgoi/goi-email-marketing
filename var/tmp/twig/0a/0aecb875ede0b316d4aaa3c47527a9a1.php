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

/* @bundles/CategoryBundle/Entity/CategoryRepository.php */
class __TwigTemplate_2a0729d2d5eaeb6f78e585808ef6d891 extends Template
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

namespace Mautic\\CategoryBundle\\Entity;

use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Mautic\\CoreBundle\\Entity\\CommonRepository;

/**
 * @extends CommonRepository<Category>
 */
class CategoryRepository extends CommonRepository
{
    /**
     * Get a list of entities.
     *
     * @return Paginator
     */
    public function getEntities(array \$args = [])
    {
        \$q = \$this
            ->createQueryBuilder(\x27c\x27)
            ->select(\x27c\x27);

        \$args[\x27qb\x27] = \$q;

        return parent::getEntities(\$args);
    }

    /**
     * @param string \$bundle
     * @param mixed  \$search
     * @param int    \$limit
     * @param int    \$start
     *
     * @return mixed[]
     */
    public function getCategoryList(\$bundle, \$search = \x27\x27, \$limit = 10, \$start = 0, \$includeGlobal = true)
    {
        \$q = \$this->createQueryBuilder(\x27c\x27);
        \$q->select(\x27partial c.{id, title, alias, color, bundle}\x27);

        \$q->where(\x27c.isPublished = :true\x27)
            ->setParameter(\x27true\x27, true, \x27boolean\x27);

        \$expr = \$q->expr()->orX(
            \$q->expr()->eq(\x27c.bundle\x27, \x27:bundle\x27)
        );

        if (\$includeGlobal && \x27global\x27 !== \$bundle) {
            \$expr->add(
                \$q->expr()->eq(\x27c.bundle\x27, \$q->expr()->literal(\x27global\x27))
            );
        }

        \$q->andWhere(\$expr)
          ->setParameter(\x27bundle\x27, \$bundle);

        if (!empty(\$search)) {
            if (is_array(\$search)) {
                \$search = array_map(\x27intval\x27, \$search);
                \$q->andWhere(\$q->expr()->in(\x27c.id\x27, \x27:search\x27))
                    ->setParameter(\x27search\x27, \$search);
            } else {
                \$q->andWhere(\$q->expr()->like(\x27c.title\x27, \x27:search\x27))
                    ->setParameter(\x27search\x27, \"{\$search}%\");
            }
        }

        \$q->orderBy(\x27c.title\x27);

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
            \x27c.title\x27,
            \x27c.description\x27,
        ]);
    }

    /**
     * @param \\Doctrine\\ORM\\QueryBuilder|\\Doctrine\\DBAL\\Query\\QueryBuilder \$q
     */
    protected function addSearchCommandWhereClause(\$q, \$filter): array
    {
        \$command                 = \$field                 = \$filter->command;
        \$unique                  = \$this->generateRandomParameterName();
        [\$expr, \$parameters]     = parent::addSearchCommandWhereClause(\$q, \$filter);

        switch (\$command) {
            case \$this->translator->trans(\x27mautic.core.searchcommand.ispublished\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.ispublished\x27, [], null, \x27en_US\x27):
                \$expr                = \$q->expr()->eq(\x27c.isPublished\x27, \":\$unique\");
                \$parameters[\$unique] = true;
                break;
            case \$this->translator->trans(\x27mautic.core.searchcommand.isunpublished\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.isunpublished\x27, [], null, \x27en_US\x27):
                \$expr                = \$q->expr()->eq(\x27c.isPublished\x27, \":\$unique\");
                \$parameters[\$unique] = false;
                break;
        }

        if (\$expr && \$filter->not) {
            \$expr = \$q->expr()->not(\$expr);
        }

        return [
            \$expr,
            \$parameters,
        ];
    }

    /**
     * @return string[]
     */
    public function getSearchCommands(): array
    {
        \$commands = [
            \x27mautic.core.searchcommand.ispublished\x27,
            \x27mautic.core.searchcommand.isunpublished\x27,
        ];

        return array_merge(\$commands, parent::getSearchCommands());
    }

    /**
     * @return array<array<string>>
     */
    protected function getDefaultOrder(): array
    {
        return [
            [\x27c.title\x27, \x27ASC\x27],
        ];
    }

    /**
     * @param string \$bundle
     * @param string \$alias
     * @param object \$entity
     *
     * @return mixed
     */
    public function checkUniqueCategoryAlias(\$bundle, \$alias, \$entity = null)
    {
        \$q = \$this->createQueryBuilder(\x27e\x27)
            ->select(\x27count(e.id) as aliascount\x27)
            ->where(\x27e.alias = :alias\x27)
            ->andWhere(\x27e.bundle = :bundle\x27)
            ->setParameter(\x27alias\x27, \$alias)
            ->setParameter(\x27bundle\x27, \$bundle);

        if (!empty(\$entity) && \$entity->getId()) {
            \$q->andWhere(\x27e.id != :id\x27);
            \$q->setParameter(\x27id\x27, \$entity->getId());
        }

        \$results = \$q->getQuery()->getSingleResult();

        return \$results[\x27aliascount\x27];
    }

    public function getTableAlias(): string
    {
        return \x27c\x27;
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
        return "@bundles/CategoryBundle/Entity/CategoryRepository.php";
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
        return new Source("", "@bundles/CategoryBundle/Entity/CategoryRepository.php", "/var/www/html/mautic/app/bundles/CategoryBundle/Entity/CategoryRepository.php");
    }
}
