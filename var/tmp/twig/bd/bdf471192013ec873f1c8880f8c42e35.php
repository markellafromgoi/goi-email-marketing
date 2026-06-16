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

/* @bundles/CoreBundle/Form/RequestTrait.php */
class __TwigTemplate_822fd20589a55976383247d90c7da818 extends Template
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

namespace Mautic\\CoreBundle\\Form;

use Mautic\\CoreBundle\\Form\\Type\\BooleanType;
use Mautic\\CoreBundle\\Form\\Type\\CountryType;
use Mautic\\CoreBundle\\Form\\Type\\LocaleType;
use Mautic\\CoreBundle\\Form\\Type\\MultiselectType;
use Mautic\\CoreBundle\\Form\\Type\\RegionType;
use Mautic\\CoreBundle\\Form\\Type\\SelectType;
use Mautic\\CoreBundle\\Form\\Type\\TimezoneType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\CoreBundle\\Helper\\ArrayHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\LeadBundle\\Form\\Type\\HtmlType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\DateTimeType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\DateType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TimeType;
use Symfony\\Component\\Form\\Form;
use Symfony\\Component\\Form\\FormInterface;

trait RequestTrait
{
    /**
     * @param FormInterface<mixed> \$form
     * @param array<mixed>         \$params
     * @param array<mixed>         \$masks
     * @param array<mixed>         \$fields
     *
     * @throws \\Exception
     */
    protected function prepareParametersFromRequest(FormInterface \$form, array &\$params, ?object \$entity = null, array \$masks = [], array \$fields = []): void
    {
        // ungroup fields if need it
        foreach (\$fields as \$key=>\$field) {
            if (is_array(\$field)) {
                foreach (\$field as \$k=>\$f) {
                    \$fields[\$k]=\$f;
                }
                unset(\$fields[\$key]);
                continue;
            }
        }

        // Special handling of some fields
        foreach (\$form as \$name => \$child) {
            if (!isset(\$params[\$name])) {
                continue;
            }

            \$type = \$child->getConfig()->getType()->getInnerType();
            switch (\$type::class) {
                case YesNoButtonGroupType::class:
                case BooleanType::class:
                    if (!is_object(\$entity)) {
                        break;
                    }

                    \$setter = \x27set\x27.ucfirst(\$name);
                    // Symfony fails to recognize true values on PATCH and add support for all boolean types (on, off, true, false, 1, 0)
                    // If value is array and count 1, return value of array as string
                    if (is_array(\$params[\$name]) && 1 == count(\$params[\$name])) {
                        \$params[\$name] = end(\$params[\$name]);
                    }

                    if (\x27\x27 === \$params[\$name]) {
                        break;
                    }

                    // find property by value
                    if (!empty(\$fields)) {
                        \$properties = ArrayHelper::getValue(\x27properties\x27, \$fields[\$name]);
                        if (is_array(\$properties)) {
                            \$valuesAsKeys = array_flip(array_values(\$properties));
                            if (isset(\$valuesAsKeys[\$params[\$name]])) {
                                \$params[\$name] = \$valuesAsKeys[\$params[\$name]];
                            }
                        }
                    }

                    \$data = filter_var(\$params[\$name], FILTER_VALIDATE_BOOLEAN);
                    \$data = (bool) \$data;
                    try {
                        \$entity->\$setter(\$data);
                        // Manually handled so remove from form processing
                        unset(\$form[\$name], \$params[\$name]);
                        break;
                    } catch (\\InvalidArgumentException) {
                    }

                    // If not manually handled cast to int because Symfony form processing take false as empty
                    \$params[\$name] = (int) \$data;

                    break;
                case ChoiceType::class:
                case CountryType::class:
                case LocaleType::class:
                case MultiselectType::class:
                case RegionType::class:
                case SelectType::class:
                case TimezoneType::class:
                    if (!\$child->getConfig()->getOption(\x27multiple\x27)) {
                        break;
                    }

                    // Ensure the value is an array
                    if (!is_array(\$params[\$name])) {
                        \$params[\$name] = (str_contains(\$params[\$name], \x27|\x27)) ? explode(\x27|\x27, \$params[\$name]) : (\$params[\$name] ? [\$params[\$name]] : []);
                    }

                    break;
                case DateTimeType::class:
                case DateType::class:
                case TimeType::class:
                    // Prevent zero based date placeholders
                    \$dateTest = (int) str_replace([\x27/\x27, \x27-\x27, \x27 \x27], \x27\x27, \$params[\$name]);

                    if (!\$dateTest) {
                        // Date placeholder was used so just ignore it to allow import of the field
                        unset(\$params[\$name]);
                        break;
                    }

                    if (false === (\$timestamp = strtotime(\$params[\$name]))) {
                        \$timestamp = null;
                    }

                    if (!\$timestamp) {
                        unset(\$params[\$name]);
                        break;
                    }

                    switch (\$type::class) {
                        case DateTimeType::class:
                            \$params[\$name] = (new \\DateTime(date(\x27Y-m-d H:i:s\x27, \$timestamp)))->format(\x27Y-m-d H:i:s\x27);
                            break;
                        case DateType::class:
                            \$params[\$name] = (new \\DateTime(date(\x27Y-m-d\x27, \$timestamp)))->format(\x27Y-m-d\x27);
                            break;
                        case TimeType::class:
                            \$params[\$name] = (new \\DateTime(date(\x27H:i:s\x27, \$timestamp)))->format(\x27H:i:s\x27);
                            break;
                    }
                    break;
                case HtmlType::class:
                    \$masks[\$name] = \x27html\x27;
                    break;
            }
        }

        if (!isset(\$masks[\x27description\x27])) {
            // Add description to support strict HTML
            \$masks[\x27description\x27] = \x27strict_html\x27;
        }

        if (!isset(\$masks[\x27content\x27])) {
            // Assume HTML
            \$masks[\x27description\x27] = \x27html\x27;
        }

        \$params = InputHelper::_(\$params, \$masks);
    }

    /**
     * @param array<mixed> \$fieldData
     * @param array<mixed> \$leadField
     */
    public function cleanFields(array &\$fieldData, array \$leadField): void
    {
        // This will catch null values or non-existent values to prevent null from converting to false/0
        if (!isset(\$fieldData[\$leadField[\x27alias\x27]])) {
            return;
        }

        switch (\$leadField[\x27type\x27]) {
            case \x27boolean\x27:
                \$fieldData[\$leadField[\x27alias\x27]] = InputHelper::boolean(\$fieldData[\$leadField[\x27alias\x27]]);
                break;
                // Ensure date/time entries match what symfony expects
            case \x27datetime\x27:
            case \x27date\x27:
            case \x27time\x27:
                // Prevent zero based date placeholders
                \$dateTest = (int) str_replace([\x27/\x27, \x27-\x27, \x27 \x27], \x27\x27, \$fieldData[\$leadField[\x27alias\x27]]);
                if (!\$dateTest) {
                    // Date placeholder was used so just ignore it to allow import of the field
                    unset(\$fieldData[\$leadField[\x27alias\x27]]);
                } else {
                    if (false === (\$timestamp = strtotime(\$fieldData[\$leadField[\x27alias\x27]]))) {
                        \$timestamp = null;
                    }
                    if (\$timestamp) {
                        switch (\$leadField[\x27type\x27]) {
                            case \x27datetime\x27:
                                \$fieldData[\$leadField[\x27alias\x27]] = (new \\DateTime(date(\x27Y-m-d H:i:s\x27, \$timestamp)))->format(\x27Y-m-d H:i:s\x27);
                                break;
                            case \x27date\x27:
                                \$fieldData[\$leadField[\x27alias\x27]] = (new \\DateTime(date(\x27Y-m-d\x27, \$timestamp)))->format(\x27Y-m-d\x27);
                                break;
                            case \x27time\x27:
                                \$fieldData[\$leadField[\x27alias\x27]] = (new \\DateTime(date(\x27H:i:s\x27, \$timestamp)))->format(\x27H:i:s\x27);
                                break;
                        }
                    }
                }
                break;
            case \x27multiselect\x27:
                if (!is_array(\$fieldData[\$leadField[\x27alias\x27]])) {
                    if (str_contains(\$fieldData[\$leadField[\x27alias\x27]], \x27|\x27)) {
                        \$fieldData[\$leadField[\x27alias\x27]] = explode(\x27|\x27, \$fieldData[\$leadField[\x27alias\x27]]);
                    } else {
                        \$fieldData[\$leadField[\x27alias\x27]] = [\$fieldData[\$leadField[\x27alias\x27]]];
                    }
                }
                break;
            case \x27number\x27:
                \$fieldData[\$leadField[\x27alias\x27]] = (float) \$fieldData[\$leadField[\x27alias\x27]];
                break;
            case \x27email\x27:
                \$fieldData[\$leadField[\x27alias\x27]] = InputHelper::email(\$fieldData[\$leadField[\x27alias\x27]]);
                break;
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
        return "@bundles/CoreBundle/Form/RequestTrait.php";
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
        return new Source("", "@bundles/CoreBundle/Form/RequestTrait.php", "/var/www/html/mautic/app/bundles/CoreBundle/Form/RequestTrait.php");
    }
}
