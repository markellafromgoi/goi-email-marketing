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

/* @bundles/ReportBundle/Entity/ReportRepository.php */
class __TwigTemplate_89f387bf367a1acb59e2c3901ad5a1cf extends Template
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

namespace Mautic\\ReportBundle\\Entity;

use Doctrine\\ORM\\Tools\\Pagination\\Paginator;
use Mautic\\CoreBundle\\Entity\\CommonRepository;

/**
 * @extends CommonRepository<Report>
 */
class ReportRepository extends CommonRepository
{
    /**
     * Get a list of entities.
     *
     * @return Paginator
     */
    public function getEntities(array \$args = [])
    {
        \$q = \$this
            ->createQueryBuilder(\x27r\x27)
            ->select(\x27r\x27);

        \$args[\x27qb\x27] = \$q;

        return parent::getEntities(\$args);
    }

    protected function addCatchAllWhereClause(\$q, \$filter): array
    {
        return \$this->addStandardCatchAllWhereClause(
            \$q,
            \$filter,
            [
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
                \$expr            = \$q->expr()->eq(\x27r.isPublished\x27, \":\$unique\");
                \$forceParameters = [\$unique => true];

                break;
            case \$this->translator->trans(\x27mautic.core.searchcommand.isunpublished\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.isunpublished\x27, [], null, \x27en_US\x27):
                \$expr            = \$q->expr()->eq(\x27r.isPublished\x27, \":\$unique\");
                \$forceParameters = [\$unique => false];

                break;
            case \$this->translator->trans(\x27mautic.core.searchcommand.ismine\x27):
            case \$this->translator->trans(\x27mautic.core.searchcommand.ismine\x27, [], null, \x27en_US\x27):
                \$expr = \$q->expr()->eq(\x27IDENTITY(r.createdBy)\x27, \$this->currentUser->getId());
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
            \x27mautic.core.searchcommand.ismine\x27,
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

    /**
     * @return mixed[]
     */
    public function findReportsWithGraphs(\$ownedBy = null): array
    {
        \$qb = \$this->getEntityManager()->getConnection()->createQueryBuilder();

        \$qb->select(\x27r.id, r.name, r.graphs\x27)
            ->from(MAUTIC_TABLE_PREFIX.\x27reports\x27, \x27r\x27)
            ->where(
                \$qb->expr()->and(
                    \$qb->expr()->isNotNull(\x27r.graphs\x27),
                    \$qb->expr()->neq(\x27r.graphs\x27, \$qb->expr()->literal(\x27a:0:{}\x27)),
                    \$qb->expr()->eq(\x27r.is_published\x27, \x27:true\x27)
                )
            );
        \$qb->setParameter(\x27true\x27, true, \x27boolean\x27);

        if (\$ownedBy) {
            \$qb->andWhere(
                \$qb->expr()->eq(\x27r.created_by\x27, (int) \$ownedBy)
            );
        }

        \$qb->orderBy(\x27r.name\x27);

        return \$qb->executeQuery()->fetchAllAssociative();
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
        return "@bundles/ReportBundle/Entity/ReportRepository.php";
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
        return new Source("", "@bundles/ReportBundle/Entity/ReportRepository.php", "/var/www/html/mautic/app/bundles/ReportBundle/Entity/ReportRepository.php");
    }
}
