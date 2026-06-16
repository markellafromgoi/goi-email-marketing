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

/* @bundles/CoreBundle/Form/ChoiceLoader/EntityLookupChoiceLoader.php */
class __TwigTemplate_1a110a1b5f34ea8dfda131677006588b extends Template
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

namespace Mautic\\CoreBundle\\Form\\ChoiceLoader;

use Doctrine\\DBAL\\Connection;
use Doctrine\\DBAL\\Query\\Expression\\CompositeExpression;
use Doctrine\\DBAL\\Query\\Expression\\ExpressionBuilder;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Model\\AjaxLookupModelInterface;
use Symfony\\Component\\Form\\ChoiceList\\ArrayChoiceList;
use Symfony\\Component\\Form\\ChoiceList\\ChoiceListInterface;
use Symfony\\Component\\Form\\ChoiceList\\Loader\\ChoiceLoaderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\OptionsResolver\\Options;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class EntityLookupChoiceLoader implements ChoiceLoaderInterface
{
    /**
     * @var array
     */
    protected \$selected = [];

    /**
     * @var array
     */
    protected \$choices = [];

    /**
     * @param ModelFactory<object>               \$modelFactory
     * @param Options<array<mixed>>|array<mixed> \$options
     */
    public function __construct(
        protected ModelFactory \$modelFactory,
        protected TranslatorInterface \$translator,
        protected Connection \$connection,
        protected \$options = [],
    ) {
        if (is_array(\$options)) {
            \$options = (new OptionsResolver())->setDefaults(\$options);
        }

        \$this->options = \$options;
    }

    /**
     * @param Options<array<mixed>>|array<mixed> \$options
     */
    public function setOptions(\$options): void
    {
        \$this->options = \$options;
    }

    public function loadChoiceList(\$value = null): ChoiceListInterface
    {
        return new ArrayChoiceList(\$this->getChoices(null, true));
    }

    /**
     * Validate submitted values.
     *
     * Convert to other data types to strings - we\x27re already working with IDs so just return \$values
     */
    public function loadChoicesForValues(array \$values, \$value = null): array
    {
        return \$values;
    }

    /**
     * Convert to other data types to strings - we\x27re already working with IDs so just return \$choices.
     */
    public function loadValuesForChoices(array \$choices, \$value = null): array
    {
        return \$choices;
    }

    /**
     * Take note of the selected values for loadChoiceList.
     */
    public function onFormPostSetData(FormEvent \$event): void
    {
        \$this->selected = \$this->sanitizeIds(\$event->getData());
    }

    /**
     * @param array|null \$data
     * @param bool       \$includeNew
     *
     * @return array
     */
    protected function getChoices(\$data = null, \$includeNew = false)
    {
        if (null === \$data) {
            \$data = \$this->selected;
        }

        // Ensure we only work with scalar numeric IDs to prevent array-to-string conversions
        \$data = \$this->sanitizeIds(\$data);

        \$modelName  = \$this->options[\x27model\x27];
        \$modalRoute = \$this->options[\x27modal_route\x27];

        // Check if we\x27ve already f the choices
        if (!isset(\$this->choices[\$modelName]) || count(array_diff(\$data, array_keys(\$this->choices[\$modelName]))) !== count(\$data)) {
            \$this->choices[\$modelName] = [];

            // Build choice list in case of different formats
            \$choices = \$this->fetchChoices(\$modelName, \$data);

            if (\$choices) {
                \$this->formatChoices(\$choices);
            }

            if (\$includeNew && !empty(\$data)) {
                // Fetch some extra choices
                \$extraChoices = \$this->fetchChoices(\$modelName);

                // Test if grouped
                if (\$extraChoices) {
                    \$this->formatChoices(\$extraChoices);
                    foreach (\$extraChoices as \$k => \$v) {
                        if (is_array(\$v)) {
                            if (!isset(\$choices[\$k])) {
                                \$choices[\$k] = \$v;
                            } else {
                                \$choices[\$k] = array_replace(\$choices[\$k], \$v);
                            }
                        } else {
                            \$choices[\$k] = \$v;
                        }
                    }
                }
                unset(\$extraChoices);
            }

            \$this->choices[\$modelName] = \$choices;
        }

        // must be [\$label => \$id]
        \$prepped      = \$this->prepareChoices(\$this->choices[\$modelName]);
        \$prepped_keys = array_keys(\$prepped);

        array_multisort(\$prepped_keys, SORT_NATURAL | SORT_FLAG_CASE, \$prepped);

        if (\$includeNew && \$modalRoute) {
            \$prepped = array_replace([\$this->translator->trans(\x27mautic.core.createnew\x27) => \x27new\x27], \$prepped);
        }

        return \$prepped;
    }

    /**
     * @return array
     */
    protected function prepareChoices(\$choices)
    {
        \$prepped   = \$choices;
        \$isGrouped = false;
        foreach (\$prepped as &\$choice) {
            if (is_array(\$choice)) {
                \$isGrouped = true;
                \$choice    = \$this->prepareChoices(\$choice);
            }
        }

        if (!\$isGrouped) {
            // fix for array_count_values error when there are null values
            \$prepped = array_replace(\$prepped, array_fill_keys(array_keys(\$prepped, null), \x27\x27));
            // Same labels will cause options to be merged with Symfony 2.8+ so ensure labels are unique
            \$counts     = array_count_values(\$prepped);
            \$duplicates = array_filter(
                \$prepped,
                fn (\$value): bool => \$counts[\$value] > 1
            );

            if (count(\$duplicates)) {
                foreach (\$duplicates as \$value => \$label) {
                    \$prepped[\$value] = \"\$label (\$value)\";
                }
            }

            \$prepped = array_flip(\$prepped);
        }

        return \$prepped;
    }

    /**
     * @return array|mixed
     */
    protected function fetchChoices(\$modelName, \$data = [])
    {
        \$labelColumn = \$this->options[\x27entity_label_column\x27];
        \$idColumn    = \$this->options[\x27entity_id_column\x27];

        if (!\$this->modelFactory->hasModel(\$modelName)) {
            throw new \\InvalidArgumentException(\"\$modelName not found as a registered model service.\");
        }
        \$model = \$this->modelFactory->getModel(\$modelName);
        if (!\$model instanceof AjaxLookupModelInterface) {
            throw new \\InvalidArgumentException(\$model::class.\x27 must implement \x27.AjaxLookupModelInterface::class);
        }

        \$args = \$this->options[\x27lookup_arguments\x27] ?? [];
        if (\$dataPlaceholder = array_search(\x27\$data\x27, \$args)) {
            \$args[\$dataPlaceholder] = \$data;
        }

        // Default to 100 records if no data is populated
        if (!isset(\$args[\x27limit\x27])) {
            \$args[\x27limit\x27] = empty(\$data) ? 100 : count(\$data);
        } elseif (0 !== \$args[\x27limit\x27]) {
            \$args[\x27limit\x27] = max(\$args[\x27limit\x27], count(\$data));
        }

        // Check if the method exists in the model
        \$methodName = \$this->options[\x27model_lookup_method\x27] ?? null;
        if (\$methodName && method_exists(\$model, \$methodName)) {
            \$choices = call_user_func_array([\$model, \$this->options[\x27model_lookup_method\x27]], \$args);
        } elseif (isset(\$this->options[\x27repo_lookup_method\x27])) {
            \$choices = call_user_func_array([\$model->getRepository(), \$this->options[\x27repo_lookup_method\x27]], \$args);
        } else {
            // rewrite query to use expression builder
            \$alias     = \$model->getRepository()->getTableAlias();
            \$expr      = new ExpressionBuilder(\$this->connection);
            \$composite = \$data ? CompositeExpression::and(\$expr->in(\$alias.\x27.id\x27, \$data)) : null;
            \$limit     = max(100, count(\$data));
            \$choices   = \$model->getRepository()->getSimpleList(\$composite, [], \$labelColumn, \$idColumn, null, \$limit);
        }

        return \$choices;
    }

    protected function formatChoices(array &\$choices)
    {
        \$firstKey = array_key_first(\$choices);

        if (is_array(\$choices[\$firstKey])) {
            \$validChoices = [];

            // Check if this is value/label formatted
            if (!array_key_exists(\x27value\x27, \$choices[\$firstKey])) {
                // Grouped choices so check the first key of the first group
                foreach (\$choices as \$groupKey => \$groupChoices) {
                    \$validChoices[\$groupKey] = [];
                    if (!empty(\$groupChoices)) {
                        foreach (\$groupChoices as \$label => \$choice) {
                            // Grouped values are keyed by label on purpose
                            if (is_array(\$choice) && array_key_exists(\x27value\x27, \$choice)) {
                                \$validChoices[\$groupKey][\$choice[\x27label\x27]] = \$choice[\x27choice\x27];
                            } else {
                                \$validChoices[\$groupKey][\$label] = \$choice;
                            }
                        }
                    }
                }
            } else {
                foreach (\$choices as \$choice) {
                    // Non-grouped are keyed by value on purpose
                    \$validChoices[\$choice[\x27value\x27]] = \$choice[\x27label\x27];
                }
            }

            \$choices = \$validChoices;
        }
    }

    /**
     * Normalize incoming selected values to an array of unique integer IDs.
     * Accepts scalars, arrays, or an entity object exposing the configured identifier getter.
     *
     * @param int|numeric-string|iterable<int|numeric-string|object>|object|null \$data
     *
     * @return int[]
     */
    private function sanitizeIds(int|string|array|object|null \$data): array
    {
        if (is_null(\$data)) {
            return [];
        }

        if (!is_iterable(\$data)) {
            \$data = [\$data];
        }

        \$idColumn = \$this->options[\x27entity_id_column\x27] ?? \x27id\x27;
        \$getter   = \x27get\x27.ucfirst((string) \$idColumn);

        \$ids = [];
        foreach (\$data as \$value) {
            \$id = null;

            if (is_object(\$value) && method_exists(\$value, \$getter)) {
                \$id = \$value->\$getter();
            } elseif (is_scalar(\$value)) {
                \$id = \$value;
            }

            if (is_int(\$id) || (is_string(\$id) && ctype_digit(\$id))) {
                \$ids[] = (int) \$id;
            }
        }

        return array_values(array_unique(\$ids));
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
        return "@bundles/CoreBundle/Form/ChoiceLoader/EntityLookupChoiceLoader.php";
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
        return new Source("", "@bundles/CoreBundle/Form/ChoiceLoader/EntityLookupChoiceLoader.php", "/var/www/html/mautic/app/bundles/CoreBundle/Form/ChoiceLoader/EntityLookupChoiceLoader.php");
    }
}
