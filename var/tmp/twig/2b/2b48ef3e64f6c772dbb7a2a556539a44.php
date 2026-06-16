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

/* @bundles/LeadBundle/Segment/Decorator/CustomMappedDecorator.php */
class __TwigTemplate_9fe9d9a363fedeafa2deb2dc8c99e269 extends Template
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

namespace Mautic\\LeadBundle\\Segment\\Decorator;

use Doctrine\\DBAL\\Query\\Expression\\CompositeExpression;
use Mautic\\LeadBundle\\Exception\\FilterNotFoundException;
use Mautic\\LeadBundle\\Segment\\ContactSegmentFilterCrate;
use Mautic\\LeadBundle\\Segment\\ContactSegmentFilterOperator;
use Mautic\\LeadBundle\\Services\\ContactSegmentFilterDictionary;

class CustomMappedDecorator extends BaseDecorator implements ContactDecoratorForeignInterface
{
    public function __construct(
        ContactSegmentFilterOperator \$contactSegmentFilterOperator,
        protected ContactSegmentFilterDictionary \$dictionary,
    ) {
        parent::__construct(\$contactSegmentFilterOperator);
    }

    /**
     * @return string|null
     */
    public function getField(ContactSegmentFilterCrate \$contactSegmentFilterCrate)
    {
        \$originalField = \$contactSegmentFilterCrate->getField();

        try {
            return \$this->dictionary->getFilterProperty(\$originalField, \x27field\x27);
        } catch (FilterNotFoundException) {
            return parent::getField(\$contactSegmentFilterCrate);
        }
    }

    public function getTable(ContactSegmentFilterCrate \$contactSegmentFilterCrate): string
    {
        \$originalField = \$contactSegmentFilterCrate->getField();

        try {
            return MAUTIC_TABLE_PREFIX.\$this->dictionary->getFilterProperty(\$originalField, \x27foreign_table\x27);
        } catch (FilterNotFoundException) {
            return parent::getTable(\$contactSegmentFilterCrate);
        }
    }

    public function getQueryType(ContactSegmentFilterCrate \$contactSegmentFilterCrate): string
    {
        \$originalField = \$contactSegmentFilterCrate->getField();

        try {
            return \$this->dictionary->getFilterProperty(\$originalField, \x27type\x27);
        } catch (FilterNotFoundException) {
            return parent::getQueryType(\$contactSegmentFilterCrate);
        }
    }

    public function getAggregateFunc(ContactSegmentFilterCrate \$contactSegmentFilterCrate): string|bool
    {
        \$originalField = \$contactSegmentFilterCrate->getField();

        try {
            return \$this->dictionary->getFilterProperty(\$originalField, \x27func\x27);
        } catch (FilterNotFoundException) {
            return false;
        }
    }

    public function getWhere(ContactSegmentFilterCrate \$contactSegmentFilterCrate): CompositeExpression|string|null
    {
        \$originalField = \$contactSegmentFilterCrate->getField();

        try {
            return \$this->dictionary->getFilterProperty(\$originalField, \x27where\x27);
        } catch (FilterNotFoundException) {
            return parent::getWhere(\$contactSegmentFilterCrate);
        }
    }

    /**
     * Get foreign table field used in JOIN condition.
     */
    public function getForeignContactColumn(ContactSegmentFilterCrate \$contactSegmentFilterCrate): string
    {
        \$originalField = \$contactSegmentFilterCrate->getField();

        try {
            return \$this->dictionary->getFilterProperty(\$originalField, \x27foreign_table_field\x27);
        } catch (FilterNotFoundException) {
            return \x27lead_id\x27;
        }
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
        return "@bundles/LeadBundle/Segment/Decorator/CustomMappedDecorator.php";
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
        return new Source("", "@bundles/LeadBundle/Segment/Decorator/CustomMappedDecorator.php", "/var/www/html/mautic/app/bundles/LeadBundle/Segment/Decorator/CustomMappedDecorator.php");
    }
}
