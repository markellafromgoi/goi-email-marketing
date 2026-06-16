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

/* @bundles/LeadBundle/Segment/Query/LeadBatchLimiterTrait.php */
class __TwigTemplate_7cbf865aa6a8c8028cb8f7f7ab184006 extends Template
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

namespace Mautic\\LeadBundle\\Segment\\Query;

/**
 * Heads-up! Do not use any query parameters within this trait as it could cause conflicts. This trait is used by many query builders.
 */
trait LeadBatchLimiterTrait
{
    /**
     * @param array<string, mixed> \$batchLimiters
     */
    private function addMinMaxLimiters(QueryBuilder \$queryBuilder, array \$batchLimiters, string \$tableName, string \$columnName = \x27lead_id\x27): void
    {
        \$leadsTableAlias = \$queryBuilder->getTableAlias(MAUTIC_TABLE_PREFIX.\$tableName);

        if (!empty(\$batchLimiters[\x27minId\x27]) && !empty(\$batchLimiters[\x27maxId\x27])) {
            \$queryBuilder->andWhere(
                \$queryBuilder->expr()->comparison(\$leadsTableAlias.\x27.\x27.\$columnName, \x27BETWEEN\x27, \"{\$batchLimiters[\x27minId\x27]} and {\$batchLimiters[\x27maxId\x27]}\")
            );
        } elseif (!empty(\$batchLimiters[\x27maxId\x27])) {
            \$queryBuilder->andWhere(
                \$queryBuilder->expr()->lte(\$leadsTableAlias.\x27.\x27.\$columnName, (int) \$batchLimiters[\x27maxId\x27])
            );
        } elseif (!empty(\$batchLimiters[\x27minId\x27])) {
            \$queryBuilder->andWhere(
                \$queryBuilder->expr()->gte(\$leadsTableAlias.\x27.\x27.\$columnName, (int) \$batchLimiters[\x27minId\x27])
            );
        }
    }

    /**
     * @param array<string, mixed> \$batchLimiters
     */
    private function addLeadLimiter(QueryBuilder \$queryBuilder, array \$batchLimiters, string \$tableName, string \$columnName = \x27lead_id\x27): void
    {
        if (empty(\$batchLimiters[\x27lead_id\x27])) {
            return;
        }

        \$leadsTableAlias = \$queryBuilder->getTableAlias(MAUTIC_TABLE_PREFIX.\$tableName);
        \$queryBuilder->andWhere(
            \$queryBuilder->expr()->eq(\$leadsTableAlias.\x27.\x27.\$columnName, (int) \$batchLimiters[\x27lead_id\x27])
        );
    }

    /**
     * @param array<string, mixed> \$batchLimiters
     */
    private function addLeadListLimiter(QueryBuilder \$queryBuilder, array \$batchLimiters, string \$tableName, string \$columnName = \x27lead_id\x27): void
    {
        if (empty(\$batchLimiters[\x27ids\x27])) {
            return;
        }

        \$ids = array_unique(array_filter(array_map(fn (\$id) => (string) (int) \$id, (array) \$batchLimiters[\x27ids\x27])));

        if (!\$ids) {
            return;
        }

        \$leadsTableAlias = \$queryBuilder->getTableAlias(MAUTIC_TABLE_PREFIX.\$tableName);
        \$queryBuilder->andWhere(
            \$queryBuilder->expr()->in(\$leadsTableAlias.\x27.\x27.\$columnName, \$ids)
        );
    }

    /**
     * @param array<string, mixed> \$batchLimiters
     */
    private function addLeadAndMinMaxLimiters(QueryBuilder \$queryBuilder, array \$batchLimiters, string \$tableName, string \$columnName = \x27lead_id\x27): void
    {
        \$this->addLeadLimiter(\$queryBuilder, \$batchLimiters, \$tableName, \$columnName);
        \$this->addLeadListLimiter(\$queryBuilder, \$batchLimiters, \$tableName, \$columnName);
        \$this->addMinMaxLimiters(\$queryBuilder, \$batchLimiters, \$tableName, \$columnName);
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
        return "@bundles/LeadBundle/Segment/Query/LeadBatchLimiterTrait.php";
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
        return new Source("", "@bundles/LeadBundle/Segment/Query/LeadBatchLimiterTrait.php", "/var/www/html/mautic/app/bundles/LeadBundle/Segment/Query/LeadBatchLimiterTrait.php");
    }
}
