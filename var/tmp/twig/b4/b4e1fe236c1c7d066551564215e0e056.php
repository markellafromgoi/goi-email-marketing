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

/* @bundles/LeadBundle/Form/DataTransformer/FieldFilterTransformer.php */
class __TwigTemplate_2f0fca655ee0b7cae2ec3f52749b3be3 extends Template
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

declare(strict_types=1);

namespace Mautic\\LeadBundle\\Form\\DataTransformer;

use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\LeadBundle\\Entity\\LeadListRepository;
use Mautic\\LeadBundle\\Segment\\RelativeDate;
use Symfony\\Component\\Form\\DataTransformerInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @implements DataTransformerInterface<mixed, array<mixed>|mixed>
 */
class FieldFilterTransformer implements DataTransformerInterface
{
    /**
     * @var string[]
     */
    private array \$relativeDateStrings;

    /**
     * @var string[]
     */
    private array \$defaultStrings;

    public function __construct(
        private TranslatorInterface \$translator,
        private RelativeDate \$relativeDate,
        private array \$default = [],
    ) {
        \$this->relativeDateStrings = LeadListRepository::getRelativeDateTranslationKeys();
        foreach (\$this->relativeDateStrings as &\$string) {
            \$this->defaultStrings[\$string] = \$translator->trans(\$string, [], null, \x27en_US\x27);
            \$string                        = \$translator->trans(\$string);
        }
    }

    /**
     * From DB format to form format.
     */
    public function transform(mixed \$rawFilters): mixed
    {
        if (!is_array(\$rawFilters)) {
            return [];
        }

        foreach (\$rawFilters as \$key => \$filter) {
            if (!empty(\$this->default)) {
                \$rawFilters[\$key] = array_merge(\$this->default, \$rawFilters[\$key]);
            }
            \$filterType = \$filter[\x27type\x27];
            if (\x27datetime\x27 === \$filterType || \x27date\x27 === \$filterType) {
                \$bcFilter = \$filter[\x27filter\x27] ?? \x27\x27;
                \$filter   = \$filter[\x27properties\x27][\x27filter\x27] ?? \$bcFilter;
                if (empty(\$filter) || in_array(\$filter, \$this->relativeDateStrings) || stristr(\$filter[0], \x27-\x27) || stristr(\$filter[0], \x27+\x27)) {
                    continue;
                }

                if (in_array(strtolower(\$filter), \$this->defaultStrings)) {
                    \$rawFilters[\$key][\x27properties\x27][\x27filter\x27] = \$this->translator->trans(array_search(strtolower(\$filter), \$this->defaultStrings));

                    continue;
                }

                if (!\$this->isValidAbsoluteDate(\$filter, \$filterType)) {
                    continue;
                }

                \$dateFormat = \x27datetime\x27 === \$filterType ? \x27Y-m-d H:i\x27 : \x27Y-m-d\x27;

                \$dt = new DateTimeHelper(\$filter, \$dateFormat);

                \$rawFilters[\$key][\x27properties\x27][\x27filter\x27] = \$dt->toLocalString();
            }
        }

        return \$rawFilters;
    }

    /**
     * Form format to database format.
     */
    public function reverseTransform(mixed \$rawFilters): mixed
    {
        if (!is_array(\$rawFilters)) {
            return [];
        }

        \$rawFilters = array_values(\$rawFilters);

        foreach (\$rawFilters as \$k => \$f) {
            if (\x27datetime\x27 == \$f[\x27type\x27] || \x27date\x27 === \$f[\x27type\x27]) {
                \$bcFilter = \$f[\x27filter\x27] ?? \x27\x27;
                \$filter   = \$f[\x27properties\x27][\x27filter\x27] ?? \$bcFilter;
                \$filter   = strtolower(\$filter);
                if (empty(\$filter) || stristr(\$filter[0], \x27-\x27) || stristr(\$filter[0], \x27+\x27)) {
                    continue;
                }

                if (in_array(\$filter, \$this->relativeDateStrings)) {
                    \$translationKey                         = array_search(\$filter, \$this->relativeDate->getRelativeDateStrings());
                    \$rawFilters[\$k][\x27properties\x27][\x27filter\x27] = \$this->defaultStrings[\$translationKey];

                    continue;
                }

                if (!\$this->isValidAbsoluteDate(\$filter, \$f[\x27type\x27])) {
                    continue;
                }

                \$dateFormat = \x27datetime\x27 === \$f[\x27type\x27] ? \x27Y-m-d H:i\x27 : \x27Y-m-d\x27;

                \$dt = new DateTimeHelper(\$filter, \$dateFormat, \x27local\x27);

                \$rawFilters[\$k][\x27properties\x27][\x27filter\x27] = \$dt->toUtcString();
            }
        }

        return \$rawFilters;
    }

    private function isValidAbsoluteDate(string \$value, string \$type): bool
    {
        \$formats = \x27datetime\x27 === \$type
            ? [\x27Y-m-d H:i\x27, \x27Y-m-d H:i:s\x27]
            : [\x27Y-m-d\x27];

        foreach (\$formats as \$format) {
            \$dt = \\DateTimeImmutable::createFromFormat(\$format, \$value);

            if (false !== \$dt && \$dt->format(\$format) === \$value) {
                return true;
            }
        }

        return false;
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
        return "@bundles/LeadBundle/Form/DataTransformer/FieldFilterTransformer.php";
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
        return new Source("", "@bundles/LeadBundle/Form/DataTransformer/FieldFilterTransformer.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/DataTransformer/FieldFilterTransformer.php");
    }
}
