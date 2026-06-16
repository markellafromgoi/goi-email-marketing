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

/* @bundles/LeadBundle/Segment/ContactSegmentFilterCrate.php */
class __TwigTemplate_4904357981030c81392370575cb3bfa6 extends Template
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

class ContactSegmentFilterCrate
{
    public const CONTACT_OBJECT   = \x27lead\x27;

    public const COMPANY_OBJECT   = \x27company\x27;

    public const BEHAVIORS_OBJECT = \x27behaviors\x27;

    /**
     * @var string|null
     */
    private \$glue;

    /**
     * @var string|null
     */
    private \$field;

    /**
     * @var string|null
     */
    private \$object;

    /**
     * @var string|null
     */
    private \$type;

    /**
     * @var string|array|bool|float|null
     */
    private \$filter;

    /**
     * @var string|null
     */
    private \$operator;

    private array \$sourceArray;

    private \$nullValue;

    /**
     * @var array|mixed[]
     */
    private array \$mergedProperty;

    public function __construct(array \$filter)
    {
        \$bcFilter               = \$filter[\x27filter\x27] ?? null;
        \$this->glue             = \$filter[\x27glue\x27] ?? null;
        \$this->field            = \$filter[\x27field\x27] ?? null;
        \$this->object           = \$filter[\x27object\x27] ?? self::CONTACT_OBJECT;
        \$this->type             = \$filter[\x27type\x27] ?? null;
        \$this->filter           = \$filter[\x27properties\x27][\x27filter\x27] ?? \$bcFilter;
        \$this->nullValue        = \$filter[\x27null_value\x27] ?? null;
        \$this->mergedProperty   = \$filter[\x27merged_property\x27] ?? [];
        \$this->sourceArray      = \$filter;

        \$this->setOperator(\$filter);
    }

    /**
     * @return string|null
     */
    public function getGlue()
    {
        return \$this->glue;
    }

    /**
     * @return string|null
     */
    public function getField()
    {
        return \$this->field;
    }

    public function isContactType(): bool
    {
        return self::CONTACT_OBJECT === \$this->object;
    }

    public function isCompanyType(): bool
    {
        return self::COMPANY_OBJECT === \$this->object;
    }

    public function isBehaviorsType(): bool
    {
        return self::BEHAVIORS_OBJECT === \$this->object;
    }

    /**
     * @return string|array|bool|float|null
     */
    public function getFilter()
    {
        \$excludeTypecastOperators = [
            OperatorOptions::INCLUDING_ANY,
            OperatorOptions::EXCLUDING_ANY,
            OperatorOptions::INCLUDING_ALL,
            OperatorOptions::EXCLUDING_ALL,
            OperatorOptions::REGEXP,
            OperatorOptions::NOT_REGEXP,
        ];

        if (!in_array(\$this->operator, \$excludeTypecastOperators, true)) {
            switch (\$this->getType()) {
                case \x27number\x27:
                    return (float) \$this->filter;
                case \x27boolean\x27:
                    return (bool) \$this->filter;
            }
        }

        return \$this->filter;
    }

    /**
     * @return string|null
     */
    public function getOperator()
    {
        return \$this->operator;
    }

    public function isBooleanType(): bool
    {
        return \x27boolean\x27 === \$this->getType();
    }

    public function isNumberType(): bool
    {
        return \x27number\x27 === \$this->getType();
    }

    public function isDateType(): bool
    {
        return \x27date\x27 === \$this->getType() || \$this->hasTimeParts();
    }

    public function hasTimeParts(): bool
    {
        return \x27datetime\x27 === \$this->getType();
    }

    /**
     * Filter value could be used directly - no modification (like regex etc.) needed.
     */
    public function filterValueDoNotNeedAdjustment(): bool
    {
        return \$this->isNumberType() || \$this->isBooleanType();
    }

    /**
     * @return string|null
     */
    public function getType()
    {
        return \$this->type;
    }

    /**
     * @return array
     */
    public function getArray()
    {
        return \$this->sourceArray;
    }

    private function setOperator(array \$filter): void
    {
        \$operator = \$filter[\x27operator\x27] ?? null;

        if (\x27multiselect\x27 === \$this->getType() && in_array(\$operator, [OperatorOptions::INCLUDING_ANY, OperatorOptions::EXCLUDING_ANY, OperatorOptions::INCLUDING_ALL, OperatorOptions::EXCLUDING_ALL])) {
            \$neg            = !str_contains(\$operator, \x27!\x27) ? \x27\x27 : \x27!\x27;
            \$this->operator = \$neg.\$this->getType();

            return;
        }
        if (\x27page_id\x27 === \$this->getField() || \x27email_id\x27 === \$this->getField() || \x27redirect_id\x27 === \$this->getField() || \x27notification\x27 === \$this->getField()) {
            \$operator = (\x27=\x27 === \$operator) === \$this->getFilter() ? \x27notEmpty\x27 : \x27empty\x27;
        }

        if (\x27=\x27 === \$operator && is_array(\$this->getFilter())) { // Fix for old segments which can have stored = instead on in operator
            \$operator = \x27in\x27;
        }

        \$this->operator = \$operator;
    }

    /**
     * @return mixed
     */
    public function getNullValue()
    {
        return \$this->nullValue;
    }

    public function getObject(): ?string
    {
        return \$this->object;
    }

    /**
     * @return array|mixed[]
     */
    public function getMergedProperty(): array
    {
        return \$this->mergedProperty;
    }

    /**
     * @param array|mixed[] \$mergedProperty
     */
    public function setMergedProperty(array \$mergedProperty): void
    {
        \$this->mergedProperty = \$mergedProperty;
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
        return "@bundles/LeadBundle/Segment/ContactSegmentFilterCrate.php";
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
        return new Source("", "@bundles/LeadBundle/Segment/ContactSegmentFilterCrate.php", "/var/www/html/mautic/app/bundles/LeadBundle/Segment/ContactSegmentFilterCrate.php");
    }
}
