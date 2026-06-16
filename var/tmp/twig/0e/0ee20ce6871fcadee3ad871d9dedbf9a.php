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

/* @bundles/LeadBundle/Helper/FormFieldHelper.php */
class __TwigTemplate_c38b7c3a799ddda4c116ab0d32e95c0f extends Template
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

namespace Mautic\\LeadBundle\\Helper;

use Mautic\\CoreBundle\\Helper\\AbstractFormFieldHelper;
use Symfony\\Component\\Intl\\Locales;

class FormFieldHelper extends AbstractFormFieldHelper
{
    private static array \$types = [
        \x27text\x27 => [
            \x27properties\x27 => [],
        ],
        \x27textarea\x27 => [
            \x27properties\x27 => [],
        ],
        \x27multiselect\x27 => [
            \x27properties\x27 => [
                \x27list\x27 => [
                    \x27required\x27  => true,
                    \x27error_msg\x27 => \x27mautic.lead.field.select.listmissing\x27,
                ],
            ],
        ],
        \x27select\x27 => [
            \x27properties\x27 => [
                \x27list\x27 => [
                    \x27required\x27  => true,
                    \x27error_msg\x27 => \x27mautic.lead.field.select.listmissing\x27,
                ],
            ],
        ],
        \x27boolean\x27 => [
            \x27properties\x27 => [
                \x27yes\x27 => [
                    \x27required\x27  => true,
                    \x27error_msg\x27 => \x27mautic.lead.field.boolean.yesmissing\x27,
                ],
                \x27no\x27 => [
                    \x27required\x27  => true,
                    \x27error_msg\x27 => \x27mautic.lead.field.boolean.nomissing\x27,
                ],
            ],
        ],
        \x27lookup\x27 => [
            \x27properties\x27 => [
                \x27list\x27 => [],
            ],
        ],
        \x27date\x27 => [
            \x27properties\x27 => [
                \x27format\x27 => [],
            ],
        ],
        \x27datetime\x27 => [
            \x27properties\x27 => [
                \x27format\x27 => [],
            ],
        ],
        \x27time\x27 => [
            \x27properties\x27 => [],
        ],
        \x27timezone\x27 => [
            \x27properties\x27 => [],
        ],
        \x27email\x27 => [
            \x27properties\x27 => [],
        ],
        \x27html\x27 => [
            \x27properties\x27 => [],
        ],
        \x27number\x27 => [
            \x27properties\x27 => [
                \x27roundmode\x27 => [],
                \x27scale\x27     => [],
            ],
        ],
        \x27tel\x27 => [
            \x27properties\x27 => [],
        ],
        \x27url\x27 => [
            \x27properties\x27 => [],
        ],
        \x27country\x27 => [
            \x27properties\x27 => [],
        ],
        \x27region\x27 => [
            \x27properties\x27 => [],
        ],
        \x27locale\x27 => [
            \x27properties\x27 => [],
        ],
    ];

    /**
     * Set the translation key prefix.
     */
    public function setTranslationKeyPrefix(): void
    {
        \$this->translationKeyPrefix = \x27mautic.lead.field.type.\x27;
    }

    /**
     * @return array
     */
    public function getTypes()
    {
        return self::\$types;
    }

    public static function getListTypes(): array
    {
        return [\x27select\x27, \x27multiselect\x27, \x27boolean\x27, \x27lookup\x27, \x27country\x27, \x27region\x27, \x27timezone\x27, \x27locale\x27];
    }

    /**
     * @return array{0: bool, 1:string}
     */
    public static function validateProperties(\$type, &\$properties): array
    {
        if (!array_key_exists(\$type, self::\$types)) {
            // ensure the field type is supported
            return [false, \x27mautic.lead.field.typenotrecognized\x27];
        }

        \$fieldType = self::\$types[\$type][\x27properties\x27];
        foreach (\$fieldType as \$key => \$property) {
            \$value = array_key_exists(\$key, \$properties) ? \$properties[\$key] : null;
            if (!empty(\$property[\x27required\x27]) && empty(\$value)) {
                return [false, \$property[\x27error_msg\x27]];
            }
        }

        return [true, \x27\x27];
    }

    /**
     * @return array<string, string>
     */
    public static function getCountryChoices(): array
    {
        \$customFile = \$_ENV[\x27MAUTIC_UPLOAD_DIR\x27].\x27/countries.json\x27;
        \$listFile   = file_exists(\$customFile) ? \$customFile : __DIR__.\x27/../../CoreBundle/Assets/json/countries.json\x27;
        \$json       = file_get_contents(\$listFile);
        \$countries  = json_decode(\$json);

        return array_combine(\$countries, \$countries);
    }

    /**
     * @return array<string, array<string, string>>
     */
    public static function getRegionChoices(): array
    {
        \$customFile = \$_ENV[\x27MAUTIC_UPLOAD_DIR\x27].\x27/regions.json\x27;
        \$listFile   = file_exists(\$customFile) ? \$customFile : __DIR__.\x27/../../CoreBundle/Assets/json/regions.json\x27;
        \$json       = file_get_contents(\$listFile);
        \$regions    = json_decode(\$json);

        \$choices = [];

        foreach (\$regions as \$country => \$regionGroup) {
            \$choices[\$country] = array_combine(\$regionGroup, \$regionGroup);
        }

        return \$choices;
    }

    /**
     * Symfony deprecated and changed Symfony\\Component\\Form\\Extension\\Core\\Type\\TimezoneType::getTimezones to private
     * in 3.0 - so duplicated code here.
     *
     * @return array<string, mixed>
     */
    public static function getTimezonesChoices()
    {
        static \$timezones;

        if (null === \$timezones) {
            \$timezones = [];

            foreach (\\DateTimeZone::listIdentifiers() as \$timezone) {
                \$parts = explode(\x27/\x27, \$timezone);

                if (count(\$parts) > 2) {
                    \$region = \$parts[0];
                    \$name   = \$parts[1].\x27 - \x27.\$parts[2];
                } elseif (count(\$parts) > 1) {
                    \$region = \$parts[0];
                    \$name   = \$parts[1];
                } else {
                    \$region = \x27Other\x27;
                    \$name   = \$parts[0];
                }

                \$timezones[\$region][str_replace(\x27_\x27, \x27 \x27, \$name)] = \$timezone;
            }
        }

        return \$timezones;
    }

    /**
     * Get locale choices.
     *
     * @return array<string, string>
     */
    public static function getLocaleChoices(): array
    {
        return array_flip(Locales::getNames());
    }

    /**
     * Get date field choices.
     */
    public function getDateChoices(): array
    {
        return [
            \x27anniversary\x27 => \$this->translator->trans(\x27mautic.campaign.event.timed.choice.anniversary\x27),
            \x27+P0D\x27        => \$this->translator->trans(\x27mautic.campaign.event.timed.choice.today\x27),
            \x27-P1D\x27        => \$this->translator->trans(\x27mautic.campaign.event.timed.choice.yesterday\x27),
            \x27+P1D\x27        => \$this->translator->trans(\x27mautic.campaign.event.timed.choice.tomorrow\x27),
        ];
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
        return "@bundles/LeadBundle/Helper/FormFieldHelper.php";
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
        return new Source("", "@bundles/LeadBundle/Helper/FormFieldHelper.php", "/var/www/html/mautic/app/bundles/LeadBundle/Helper/FormFieldHelper.php");
    }
}
