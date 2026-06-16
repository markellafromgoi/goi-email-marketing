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

/* @bundles/CoreBundle/Form/Type/DynamicContentFilterEntryType.php */
class __TwigTemplate_940e72dc81f507cc7a7b4cf6d5ab0f70 extends Template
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

namespace Mautic\\CoreBundle\\Form\\Type;

use Mautic\\IntegrationsBundle\\Exception\\IntegrationNotFoundException;
use Mautic\\IntegrationsBundle\\Helper\\BuilderIntegrationsHelper;
use Mautic\\LeadBundle\\Helper\\FormFieldHelper;
use Mautic\\LeadBundle\\Model\\ListModel;
use Mautic\\StageBundle\\Model\\StageModel;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\CollectionType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\Form\\FormView;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class DynamicContentFilterEntryType extends AbstractType
{
    /**
     * @var mixed[]
     */
    private array \$fieldChoices = [];

    /**
     * @var mixed[]
     */
    private array \$countryChoices;

    /**
     * @var mixed[]
     */
    private array \$regionChoices;

    /**
     * @var mixed[]
     */
    private array \$timezoneChoices;

    /**
     * @var mixed[]
     */
    private array \$localeChoices;

    public function __construct(
        ListModel \$listModel,
        private StageModel \$stageModel,
        private BuilderIntegrationsHelper \$builderIntegrationsHelper,
    ) {
        \$this->fieldChoices = \$listModel->getChoiceFields();

        \$this->filterFieldChoices();

        \$this->countryChoices            = FormFieldHelper::getCountryChoices();
        \$this->regionChoices             = FormFieldHelper::getRegionChoices();
        \$this->timezoneChoices           = FormFieldHelper::getTimezonesChoices();
        \$this->localeChoices             = FormFieldHelper::getLocaleChoices();
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$extraClasses = \x27\x27;

        try {
            \$mauticBuilder = \$this->builderIntegrationsHelper->getBuilder(\x27email\x27);
            \$mauticBuilder->getName();
        } catch (IntegrationNotFoundException) {
            // Assume legacy builder
            \$extraClasses = \x27 legacy-builder\x27;
        }

        \$builder->add(
            \x27content\x27,
            TextareaType::class,
            [
                \x27label\x27 => \x27mautic.core.dynamicContent.alt_content\x27,
                \x27attr\x27  => [
                    \x27class\x27 => \x27form-control editor editor-dynamic-content\x27.\$extraClasses,
                ],
            ]
        );

        \$builder->add(
            \$builder->create(
                \x27filters\x27,
                CollectionType::class,
                [
                    \x27entry_type\x27    => DynamicContentFilterEntryFiltersType::class,
                    \x27entry_options\x27 => [
                        \x27label\x27 => false,
                        \x27attr\x27  => [
                            \x27class\x27 => \x27form-control\x27,
                        ],
                        \x27countries\x27 => \$this->countryChoices,
                        \x27regions\x27   => \$this->regionChoices,
                        \x27timezones\x27 => \$this->timezoneChoices,
                        \x27stages\x27    => \$this->getStageList(),
                        \x27locales\x27   => \$this->localeChoices,
                        \x27fields\x27    => \$this->fieldChoices,
                    ],
                    \x27error_bubbling\x27 => false,
                    \x27mapped\x27         => true,
                    \x27allow_add\x27      => true,
                    \x27allow_delete\x27   => true,
                    \x27label\x27          => false,
                ]
            )
        );
    }

    public function buildView(FormView \$view, FormInterface \$form, array \$options): void
    {
        \$view->vars[\x27fields\x27] = \$this->fieldChoices;
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27label\x27          => false,
                \x27error_bubbling\x27 => false,
            ]
        );
    }

    private function filterFieldChoices(): void
    {
        \$this->fieldChoices[\x27lead\x27] = array_filter(
            \$this->fieldChoices[\x27lead\x27],
            fn (\$key): bool => !in_array(
                \$key,
                [
                    \x27company\x27,
                    \x27campaign\x27,
                    \x27device_type\x27,
                    \x27device_brand\x27,
                    \x27device_os\x27,
                    \x27lead_email_received\x27,
                    \x27tags\x27,
                    \x27dnc_bounced\x27,
                    \x27dnc_unsubscribed\x27,
                    \x27dnc_bounced_sms\x27,
                    \x27dnc_unsubscribed_sms\x27,
                    \x27hit_url\x27,
                ]
            ),
            ARRAY_FILTER_USE_KEY
        );
    }

    private function getStageList(): array
    {
        \$stages = \$this->stageModel->getRepository()->getSimpleList();

        foreach (\$stages as \$stage) {
            \$stages[\$stage[\x27value\x27]] = \$stage[\x27label\x27];
        }

        return \$stages;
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
        return "@bundles/CoreBundle/Form/Type/DynamicContentFilterEntryType.php";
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
        return new Source("", "@bundles/CoreBundle/Form/Type/DynamicContentFilterEntryType.php", "/var/www/html/mautic/app/bundles/CoreBundle/Form/Type/DynamicContentFilterEntryType.php");
    }
}
