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

/* @bundles/FormBundle/Entity/FormRepository.php */
class __TwigTemplate_051f0f886314a1d20dd50412e8ca5b94 extends Template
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

namespace Mautic\\FormBundle\\Entity;

use Doctrine\\ORM\\Query\\Expr\\Join;
use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Mautic\\CoreBundle\\Entity\\CommonRepository;
use Mautic\\CoreBundle\\Event\\GlobalSearchEvent;
use Mautic\\ProjectBundle\\Entity\\ProjectRepositoryTrait;

/**
 * @extends CommonRepository<Form>
 */
class FormRepository extends CommonRepository
{
    use ProjectRepositoryTrait;

    public function getEntities(array \$args = [])
    {
        \$q = \$this->createQueryBuilder(\x27f\x27);
        \$q->select(\x27f\x27);

        // use a subquery to get a count of submissions otherwise doctrine will not pull all of the results
        \$sq = \$this->_em->createQueryBuilder()
            ->select(\x27count(fs.id)\x27)
            ->from(Submission::class, \x27fs\x27)
            ->where(\x27fs.form = f\x27);

        \$q->addSelect(\x27(\x27.\$sq->getDql().\x27) as submission_count\x27);
        \$q->leftJoin(\x27f.category\x27, \x27c\x27);

        \$args[\x27qb\x27] = \$q;

        return parent::getEntities(\$args);
    }

    /**
     * @param array<string, string|array<int, array<int|string, int|string|bool|null>>> \$filter
     */
    public function getEntitiesForGlobalSearch(array \$filter): Paginator
    {
        \$q = \$this->createQueryBuilder(\x27f\x27);
        \$q->select(\x27f\x27);

        \$args = [
            \x27qb\x27               => \$q,
            \x27filter\x27           => \$filter,
            \x27start\x27            => 0,
            \x27limit\x27            => GlobalSearchEvent::RESULTS_LIMIT,
            \x27ignore_paginator\x27 => false,
        ];

        return parent::getEntities(\$args);
    }

    /**
     * @param string      \$search
     * @param int         \$limit
     * @param int         \$start
     * @param bool        \$viewOther
     * @param string|null \$formType  @deprecated since Mautic 7.1, this parameter is ignored and will be removed in 8.0
     */
    public function getFormList(\$search = \x27\x27, \$limit = 10, \$start = 0, \$viewOther = false, \$formType = null): array
    {
        if (null !== \$formType) {
            trigger_deprecation(\x27mautic/mautic\x27, \x277.1\x27, \x27The \$formType parameter in FormRepository::getFormList() is deprecated and will be removed in 8.0.\x27);
        }

        \$q = \$this->createQueryBuilder(\x27f\x27);
        \$q->select(\x27partial f.{id, name, alias}\x27);

        if (!empty(\$search)) {
            \$q->andWhere(\$q->expr()->like(\x27f.name\x27, \x27:search\x27))
                ->setParameter(\x27search\x27, \"{\$search}%\");
        }

        if (!\$viewOther) {
            \$q->andWhere(\$q->expr()->eq(\x27f.createdBy\x27, \x27:id\x27))
                ->setParameter(\x27id\x27, \$this->currentUser->getId());
        }

        if (!empty(\$formType)) {
            \$q->andWhere(
                \$q->expr()->eq(\x27f.formType\x27, \x27:type\x27)
            )->setParameter(\x27type\x27, \$formType);
        }

        \$q->orderBy(\x27f.name\x27);

        if (!empty(\$limit)) {
            \$q->setFirstResult(\$start)
                ->setMaxResults(\$limit);
        }

        return \$q->getQuery()->getArrayResult();
    }

    protected function addCatchAllWhereClause(\$q, \$filter): array
    {
        return \$this->addStandardCatchAllWhereClause(\$q, \$filter, [
            \x27f.name\x27,
            \x27f.description\x27,
        ]);
    }

    protected function addSearchCommandWhereClause(\$q, \$filter): array
    {
        [\$expr, \$standardSearchParameters] = \$this->addStandardSearchCommandWhereClause(\$q, \$filter);
        if (\$expr) {
            return [\$expr, \$standardSearchParameters];
        }

        \$command         = \$filter->command;
        \$unique          = \$this->generateRandomParameterName();
        \$parameters      = [];
        \$returnParameter = false; // returning a parameter that is not used will lead to a Doctrine error

        switch (\$command) {
            case \$this->translator->trans(\x27mautic.form.form.searchcommand.isexpired\x27):
            case \$this->translator->trans(\x27mautic.form.form.searchcommand.isexpired\x27, [], null, \x27en_US\x27):
                \$expr = \$q->expr()->and(
                    \$q->expr()->eq(\x27f.isPublished\x27, \":\$unique\"),
                    \$q->expr()->isNotNull(\x27f.publishDown\x27),
                    \$q->expr()->neq(\x27f.publishDown\x27, \$q->expr()->literal(\x27\x27)),
                    \$q->expr()->lt(\x27f.publishDown\x27, \x27CURRENT_TIMESTAMP()\x27)
                );
                \$forceParameters = [\$unique => true];
                break;
            case \$this->translator->trans(\x27mautic.form.form.searchcommand.ispending\x27):
            case \$this->translator->trans(\x27mautic.form.form.searchcommand.ispending\x27, [], null, \x27en_US\x27):
                \$expr = \$q->expr()->and(
                    \$q->expr()->eq(\x27f.isPublished\x27, \":\$unique\"),
                    \$q->expr()->isNotNull(\x27f.publishUp\x27),
                    \$q->expr()->neq(\x27f.publishUp\x27, \$q->expr()->literal(\x27\x27)),
                    \$q->expr()->gt(\x27f.publishUp\x27, \x27CURRENT_TIMESTAMP()\x27)
                );
                \$forceParameters = [\$unique => true];
                break;
            case \$this->translator->trans(\x27mautic.form.form.searchcommand.hasresults\x27):
            case \$this->translator->trans(\x27mautic.form.form.searchcommand.hasresults\x27, [], null, \x27en_US\x27):
                \$sq       = \$this->getEntityManager()->createQueryBuilder();
                \$subquery = \$sq->select(\x27count(s.id)\x27)
                    ->from(Submission::class, \x27s\x27)
                    ->leftJoin(Form::class, \x27f2\x27,
                        Join::WITH,
                        \$sq->expr()->eq(\x27s.form\x27, \x27f2\x27)
                    )
                    ->where(
                        \$q->expr()->eq(\x27s.form\x27, \x27f\x27)
                    )
                    ->getDql();
                \$expr = \$q->expr()->gt(sprintf(\x27(%s)\x27, \$subquery), 1);
                break;
            case \$this->translator->trans(\x27mautic.core.searchcommand.name\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.name\x27, [], null, \x27en_US\x27):
                \$expr            = \$q->expr()->like(\x27f.name\x27, \x27:\x27.\$unique);
                \$returnParameter = true;
                break;
            case \$this->translator->trans(\x27mautic.project.searchcommand.name\x27):
            case \$this->translator->trans(\x27mautic.project.searchcommand.name\x27, [], null, \x27en_US\x27):
                return \$this->handleProjectFilter(
                    \$this->_em->getConnection()->createQueryBuilder(),
                    \x27form_id\x27,
                    \x27form_projects_xref\x27,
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

        return [
            \$expr,
            \$parameters,
        ];
    }

    /**
     * Fetch the form results.
     *
     * @throws \\Doctrine\\ORM\\NoResultException
     * @throws \\Doctrine\\ORM\\NonUniqueResultException
     */
    public function getFormResults(Form \$form, array \$options = []): array
    {
        \$query = \$this->_em->getConnection()->createQueryBuilder();

        \$query->from(MAUTIC_TABLE_PREFIX.\x27form_submissions\x27, \x27fs\x27)
            ->select(\x27fr.*\x27)
            ->leftJoin(\x27fs\x27, \$this->getResultsTableName(\$form->getId(), \$form->getAlias()), \x27fr\x27, \x27fr.submission_id = fs.id\x27)
            ->where(\x27fs.form_id = :formId\x27)
            ->setParameter(\x27formId\x27, \$form->getId());

        if (!empty(\$options[\x27leadId\x27])) {
            \$query->andWhere(\x27fs.lead_id = :leadId\x27)
                ->setParameter(\x27leadId\x27, \$options[\x27leadId\x27]);
        }

        if (!empty(\$options[\x27formId\x27])) {
            \$query->andWhere(\$query->expr()->eq(\x27fs.form_id\x27, \x27:id\x27))
            ->setParameter(\x27id\x27, \$options[\x27formId\x27]);
        }

        if (!empty(\$options[\x27limit\x27])) {
            \$query->setMaxResults((int) \$options[\x27limit\x27]);
        }

        return \$query->executeQuery()->fetchAllAssociative();
    }

    /**
     * Compile and return the form result table name.
     *
     * @param int    \$formId
     * @param string \$formAlias
     */
    public function getResultsTableName(\$formId, \$formAlias): string
    {
        return MAUTIC_TABLE_PREFIX.\x27form_results_\x27.\$formId.\x27_\x27.\$formAlias;
    }

    public function getFormTableIdViaResults(string \$resultsTableName): ?string
    {
        \$regexp = \x27/.*\x27.MAUTIC_TABLE_PREFIX.\x27form_results_([0-9]+)_(.*)/i\x27;
        preg_match(\$regexp, \$resultsTableName, \$matches);

        return \$matches[1] ?? null;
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
            \x27mautic.form.form.searchcommand.isexpired\x27,
            \x27mautic.form.form.searchcommand.ispending\x27,
            \x27mautic.form.form.searchcommand.hasresults\x27,
            \x27mautic.core.searchcommand.category\x27,
            \x27mautic.core.searchcommand.name\x27,
            \x27mautic.project.searchcommand.name\x27,
        ];

        return array_merge(\$commands, parent::getSearchCommands());
    }

    protected function getDefaultOrder(): array
    {
        return [
            [\x27f.name\x27, \x27ASC\x27],
        ];
    }

    public function getTableAlias(): string
    {
        return \x27f\x27;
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
        return "@bundles/FormBundle/Entity/FormRepository.php";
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
        return new Source("", "@bundles/FormBundle/Entity/FormRepository.php", "/var/www/html/mautic/app/bundles/FormBundle/Entity/FormRepository.php");
    }
}
