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

/* @bundles/LeadBundle/Entity/OperatorListTrait.php */
class __TwigTemplate_7535c052a0ebd27bacb624f2103c6250 extends Template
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

namespace Mautic\\LeadBundle\\Entity;

use Mautic\\LeadBundle\\Segment\\OperatorOptions;

trait OperatorListTrait
{
    /**
     * @var array<string, array<string, array<int, string>>>
     */
    protected \$typeOperators = [
        \x27text\x27 => [
            \x27include\x27 => [
                OperatorOptions::EQUAL_TO,
                OperatorOptions::NOT_EQUAL_TO,
                OperatorOptions::EMPTY,
                OperatorOptions::NOT_EMPTY,
                OperatorOptions::LIKE,
                OperatorOptions::NOT_LIKE,
                OperatorOptions::REGEXP,
                OperatorOptions::NOT_REGEXP,
                OperatorOptions::STARTS_WITH,
                OperatorOptions::ENDS_WITH,
                OperatorOptions::CONTAINS,
            ],
        ],
        \x27select\x27 => [
            \x27include\x27 => [
                OperatorOptions::EQUAL_TO,
                OperatorOptions::NOT_EQUAL_TO,
                OperatorOptions::EMPTY,
                OperatorOptions::NOT_EMPTY,
                OperatorOptions::REGEXP,
                OperatorOptions::NOT_REGEXP,
                OperatorOptions::INCLUDING_ANY,
                OperatorOptions::EXCLUDING_ANY,
            ],
        ],
        \x27bool\x27 => [
            \x27include\x27 => [
                OperatorOptions::EQUAL_TO,
                OperatorOptions::NOT_EQUAL_TO,
            ],
        ],
        \x27default\x27 => [
            \x27include\x27 => [
                OperatorOptions::EQUAL_TO,
                OperatorOptions::NOT_EQUAL_TO,
                OperatorOptions::GREATER_THAN,
                OperatorOptions::GREATER_THAN_OR_EQUAL,
                OperatorOptions::LESS_THAN,
                OperatorOptions::LESS_THAN_OR_EQUAL,
                OperatorOptions::EMPTY,
                OperatorOptions::NOT_EMPTY,
                OperatorOptions::LIKE,
                OperatorOptions::NOT_LIKE,
                OperatorOptions::BETWEEN,
                OperatorOptions::NOT_BETWEEN,
                OperatorOptions::REGEXP,
                OperatorOptions::NOT_REGEXP,
                OperatorOptions::STARTS_WITH,
                OperatorOptions::ENDS_WITH,
                OperatorOptions::CONTAINS,
            ],
        ],
        \x27multiselect\x27 => [
            \x27include\x27 => [
                OperatorOptions::INCLUDING_ANY,
                OperatorOptions::EXCLUDING_ANY,
                OperatorOptions::INCLUDING_ALL,
                OperatorOptions::EXCLUDING_ALL,
                OperatorOptions::EMPTY,
                OperatorOptions::NOT_EMPTY,
            ],
        ],
        \x27date\x27 => [
            \x27include\x27 => [
                OperatorOptions::EQUAL_TO,
                OperatorOptions::NOT_EQUAL_TO,
                OperatorOptions::GREATER_THAN,
                OperatorOptions::GREATER_THAN_OR_EQUAL,
                OperatorOptions::LESS_THAN,
                OperatorOptions::LESS_THAN_OR_EQUAL,
                OperatorOptions::EMPTY,
                OperatorOptions::NOT_EMPTY,
                OperatorOptions::LIKE,
                OperatorOptions::NOT_LIKE,
                OperatorOptions::BETWEEN,
                OperatorOptions::NOT_BETWEEN,
                OperatorOptions::REGEXP,
                OperatorOptions::NOT_REGEXP,
                OperatorOptions::DATE,
                OperatorOptions::STARTS_WITH,
                OperatorOptions::ENDS_WITH,
                OperatorOptions::CONTAINS,
            ],
        ],
        \x27lookup_id\x27 => [
            \x27include\x27 => [
                OperatorOptions::EQUAL_TO,
                OperatorOptions::NOT_EQUAL_TO,
                OperatorOptions::EMPTY,
                OperatorOptions::NOT_EMPTY,
            ],
        ],
        \x27number\x27 => [
            \x27include\x27 => [
                OperatorOptions::EQUAL_TO,
                OperatorOptions::NOT_EQUAL_TO,
                OperatorOptions::GREATER_THAN,
                OperatorOptions::GREATER_THAN_OR_EQUAL,
                OperatorOptions::LESS_THAN,
                OperatorOptions::LESS_THAN_OR_EQUAL,
                OperatorOptions::EMPTY,
                OperatorOptions::NOT_EMPTY,
                OperatorOptions::LIKE,
                OperatorOptions::NOT_LIKE,
                OperatorOptions::REGEXP,
                OperatorOptions::NOT_REGEXP,
                OperatorOptions::STARTS_WITH,
                OperatorOptions::ENDS_WITH,
                OperatorOptions::CONTAINS,
            ],
        ],
    ];

    /**
     * @deprecated to be removed in Mautic 3. Use FilterOperatorProvider::getAllOperators() instead.
     *
     * @param string|null \$operator
     *
     * @return array<string,array<string,string>>|array<string,string>
     */
    public function getFilterExpressionFunctions(\$operator = null)
    {
        \$operatorOption = OperatorOptions::getFilterExpressionFunctions();

        return (null === \$operator) ? \$operatorOption : \$operatorOption[\$operator];
    }

    /**
     * @param string|mixed[]|null \$type
     * @param mixed[]             \$overrideHiddenTypes
     *
     * @return mixed[]
     */
    public function getOperatorsForFieldType(\$type = null, \$overrideHiddenTypes = [])
    {
        static \$processedTypes = [];

        if (is_array(\$type)) {
            return \$this->getOperatorChoiceList(\$type, \$overrideHiddenTypes);
        } elseif (array_key_exists(\$type ?? \x27\x27, \$processedTypes)) {
            return \$processedTypes[\$type];
        }

        \$type = \$this->normalizeType(\$type);

        if (null === \$type) {
            foreach (\$this->typeOperators as \$type => \$def) {
                if (!array_key_exists(\$type, \$processedTypes)) {
                    \$processedTypes[\$type] = \$this->getOperatorChoiceList(\$def, \$overrideHiddenTypes);
                }
            }

            return \$processedTypes;
        }

        \$processedTypes[\$type] = \$this->getOperatorChoiceList(\$this->typeOperators[\$type], \$overrideHiddenTypes);

        return \$processedTypes[\$type];
    }

    /**
     * @param mixed[] \$definition
     * @param mixed[] \$overrideHiddenOperators
     *
     * @return mixed[]
     */
    public function getOperatorChoiceList(\$definition, \$overrideHiddenOperators = []): array
    {
        static \$operatorChoices = [];
        if (empty(\$operatorChoices)) {
            \$operatorList    = \$this->getFilterExpressionFunctions();
            \$operatorChoices = [];
            foreach (\$operatorList as \$operator => \$def) {
                if (empty(\$def[\x27hide\x27]) || in_array(\$operator, \$overrideHiddenOperators)) {
                    \$operatorChoices[\$operator] = \$def[\x27label\x27];
                }
            }
        }

        \$choices = \$operatorChoices;
        if (isset(\$definition[\x27include\x27])) {
            // Inclusive operators
            \$choices = array_intersect_key(\$choices, array_flip(\$definition[\x27include\x27]));
        } elseif (isset(\$definition[\x27exclude\x27])) {
            // Exclusive operators
            \$choices = array_diff_key(\$choices, array_flip(\$definition[\x27exclude\x27]));
        }

        if (property_exists(\$this, \x27translator\x27)) { // @phpstan-ignore-line based on https://github.com/phpstan/phpstan/issues/9095 (Call to function property_exists() with ...  \x27translator\x27 will always evaluate to false.)
            foreach (\$choices as \$value => \$label) {
                \$choices[\$value] = \$this->translator->trans(\$label);
            }
        }

        return array_flip(\$choices);
    }

    protected function normalizeType(mixed \$type): mixed
    {
        if (null === \$type) {
            return \$type;
        }

        if (\x27boolean\x27 === \$type) {
            return \x27bool\x27;
        }

        if (in_array(\$type, [\x27country\x27, \x27timezone\x27, \x27region\x27, \x27locale\x27])) {
            return \x27select\x27;
        }

        if (in_array(\$type, [\x27lookup\x27,  \x27text\x27, \x27email\x27, \x27url\x27, \x27email\x27, \x27tel\x27])) {
            return \x27text\x27;
        }

        if (\x27datetime\x27 === \$type) {
            return \x27date\x27;
        }

        if (!array_key_exists(\$type, \$this->typeOperators)) {
            return \x27default\x27;
        }

        return \$type;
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
        return "@bundles/LeadBundle/Entity/OperatorListTrait.php";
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
        return new Source("", "@bundles/LeadBundle/Entity/OperatorListTrait.php", "/var/www/html/mautic/app/bundles/LeadBundle/Entity/OperatorListTrait.php");
    }
}
