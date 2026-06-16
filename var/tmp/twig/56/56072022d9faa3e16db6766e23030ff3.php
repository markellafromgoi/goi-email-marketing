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

/* @bundles/LeadBundle/Segment/ContactSegmentFilterFactory.php */
class __TwigTemplate_779c1b484900c87c26aa732081b679ce extends Template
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

namespace Mautic\\LeadBundle\\Segment;

use Mautic\\LeadBundle\\Entity\\LeadList;
use Mautic\\LeadBundle\\Event\\LeadListMergeFiltersEvent;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Segment\\Decorator\\DecoratorFactory;
use Mautic\\LeadBundle\\Segment\\Decorator\\FilterDecoratorInterface;
use Mautic\\LeadBundle\\Segment\\Query\\Filter\\FilterQueryBuilderInterface;
use Symfony\\Component\\DependencyInjection\\Container;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

class ContactSegmentFilterFactory
{
    public const CUSTOM_OPERATOR = \x27custom_operator\x27;

    /**
     * @var array|string[]
     */
    private array \$operatorsWithEmptyValuesAllowed = [\x27empty\x27, \x27!empty\x27, self::CUSTOM_OPERATOR];

    public function __construct(
        private TableSchemaColumnsCache \$schemaCache,
        private Container \$container,
        private DecoratorFactory \$decoratorFactory,
        private EventDispatcherInterface \$eventDispatcher,
    ) {
    }

    /**
     * @param array<string, mixed> \$batchLimiters
     *
     * @throws \\Exception
     */
    public function getSegmentFilters(LeadList \$leadList, array \$batchLimiters = []): ContactSegmentFilters
    {
        \$contactSegmentFilters = new ContactSegmentFilters();

        \$filters = \$this->mergeFilters(\$leadList->getFilters());
        \$event   = new LeadListMergeFiltersEvent(\$filters);
        \$this->eventDispatcher->dispatch(\$event, LeadEvents::LIST_FILTERS_MERGE);
        \$filters = \$event->getFilters();

        foreach (\$filters as \$filter) {
            if (self::CUSTOM_OPERATOR === \$filter[\x27operator\x27]) {
                \$mergedProperty      = \$filter[\x27merged_property\x27];
                \$factorSegmentFilter = null;
                foreach (\$filter[\x27properties\x27] as \$index => \$nestedFilter) {
                    if (!in_array(\$nestedFilter[\x27operator\x27], \$this->operatorsWithEmptyValuesAllowed) && empty(\$nestedFilter[\x27filter\x27]) && !is_numeric(\$nestedFilter[\x27filter\x27])) {
                        continue; // If no value set for the filter, don\x27t consider it
                    }
                    \$factorSegmentFilter                    = \$this->factorSegmentFilter(\$nestedFilter, \$batchLimiters);
                    \$mergedProperty[\$index]                 = [
                        \x27filter_value\x27 => \$factorSegmentFilter->getParameterValue(),
                        \x27operator\x27     => \$factorSegmentFilter->getOperator(),
                        \x27field\x27        => \$factorSegmentFilter->getField(),
                        \x27type\x27         => \$factorSegmentFilter->getType(),
                        \x27filter\x27       => \$factorSegmentFilter,
                    ];
                }
                if (\$factorSegmentFilter) {
                    \$factorSegmentFilter->contactSegmentFilterCrate->setMergedProperty(\$mergedProperty);
                    \$contactSegmentFilters->addContactSegmentFilter(\$factorSegmentFilter);
                }
            } else {
                \$contactSegmentFilters->addContactSegmentFilter(\$this->factorSegmentFilter(\$filter, \$batchLimiters));
            }
        }

        return \$contactSegmentFilters;
    }

    /**
     * @param array<string, mixed> \$filter
     * @param array<string, mixed> \$batchLimiters
     *
     * @throws \\Exception
     */
    public function factorSegmentFilter(array \$filter, array \$batchLimiters = []): ContactSegmentFilter
    {
        \$contactSegmentFilterCrate = new ContactSegmentFilterCrate(\$filter);

        \$decorator = \$this->decoratorFactory->getDecoratorForFilter(\$contactSegmentFilterCrate);

        \$filterQueryBuilder = \$this->getQueryBuilderForFilter(\$decorator, \$contactSegmentFilterCrate);

        return new ContactSegmentFilter(\$contactSegmentFilterCrate, \$decorator, \$this->schemaCache, \$filterQueryBuilder, \$batchLimiters);
    }

    private function getQueryBuilderForFilter(FilterDecoratorInterface \$decorator, ContactSegmentFilterCrate \$contactSegmentFilterCrate): FilterQueryBuilderInterface
    {
        \$qbServiceId = \$decorator->getQueryType(\$contactSegmentFilterCrate);

        return \$this->container->get(\$qbServiceId);
    }

    /**
     * Merge multiple filters of same field with OR.
     *
     * @param mixed[] \$filters
     *
     * @return mixed[]
     */
    private function mergeFilters(array \$filters): array
    {
        \$shrinkedFilters = [];
        \$arrStacks       = []; // Put the same filters from array into Stacks

        \$previousKey = \x27\x27; // preserve the key from previous iteration
        // replace filters with glue OR and operator = , with IN operator
        foreach (\$filters as \$filter) {
            // easy to compare
            \$key = implode(\x27_\x27, [
                \$filter[\x27object\x27] ?? \x27\x27,
                \$filter[\x27field\x27],
                \$filter[\x27glue\x27],
                \$filter[\x27operator\x27],
            ]);

            if (\x27or\x27 === strtolower(\$filter[\x27glue\x27]) && \x27=\x27 === \$filter[\x27operator\x27]) {
                // Don\x27t group date/datetime type filters - they require special processing
                // by DateOptionFactory and don\x27t support IN operator with arrays
                if (isset(\$filter[\x27type\x27]) && in_array(\$filter[\x27type\x27], [\x27date\x27, \x27datetime\x27], true)) {
                    array_push(\$shrinkedFilters, \$filter);
                } else {
                    if (!isset(\$arrStacks[\$key])) {
                        \$arrStacks[\$key] = [];
                    }
                    array_push(\$arrStacks[\$key], \$filter);
                }
            } else { // glue = and
                // if \x27or\x27 followed by \x27and\x27, it becomes - or (cond1 and cond2)
                if (isset(\$arrStacks[\$previousKey]) && count(\$arrStacks[\$previousKey]) > 0) { /** @phpstan-ignore-line `Comparison operation \">\" between 0 and 0 is always false.` I don\x27t see anything wrong. Seems to be a PHPSTAN issue https://github.com/phpstan/phpstan/issues/3831 */
                    \$previousFilter = array_pop(\$arrStacks[\$previousKey]);
                    array_push(\$shrinkedFilters, \$previousFilter);
                }

                array_push(\$shrinkedFilters, \$filter);
            }

            \$previousKey = \$key;
        }

        // add all grouped conditions back
        foreach (\$arrStacks as \$stack) {
            \$groupedFilter = \$this->groupFilters(\$stack);
            if (!empty(\$groupedFilter)) {
                \$shrinkedFilters[] = \$groupedFilter;
            }
        }

        return \$shrinkedFilters;
    }

    /**
     * @param mixed[] \$stack
     *
     * @return mixed[]
     */
    private function groupFilters(array \$stack): array
    {
        if (empty(\$stack)) {
            return [];
        }

        if (count(\$stack) <= 1) {
            return \$stack[0];
        }

        \$filter                         = \$stack[0];
        \$filter[\x27operator\x27]             = \x27in\x27;
        \$filter[\x27properties\x27][\x27filter\x27] = \$filter[\x27filter\x27] = array_map(fn (\$ele) => \$ele[\x27filter\x27], \$stack);

        return \$filter;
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
        return "@bundles/LeadBundle/Segment/ContactSegmentFilterFactory.php";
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
        return new Source("", "@bundles/LeadBundle/Segment/ContactSegmentFilterFactory.php", "/var/www/html/mautic/app/bundles/LeadBundle/Segment/ContactSegmentFilterFactory.php");
    }
}
