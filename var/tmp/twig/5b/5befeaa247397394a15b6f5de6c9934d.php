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

/* @bundles/PluginBundle/Form/Type/FeatureSettingsType.php */
class __TwigTemplate_9252b552b8260b6288f014c84a96b4f0 extends Template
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

namespace Mautic\\PluginBundle\\Form\\Type;

use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormError;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<array<mixed>>
 */
class FeatureSettingsType extends AbstractType
{
    public function __construct(
        protected RequestStack \$requestStack,
        protected CoreParametersHelper \$coreParametersHelper,
        protected LoggerInterface \$logger,
    ) {
    }

    /**
     * @param FormBuilderInterface<array<mixed>|null> \$builder
     * @param array<string, mixed>                    \$options
     */
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$integrationObject = \$options[\x27integration_object\x27];

        // add custom feature settings
        \$integrationObject->appendToForm(\$builder, \$options[\x27data\x27], \x27features\x27);
        \$leadFields    = \$options[\x27lead_fields\x27];
        \$companyFields = \$options[\x27company_fields\x27];

        \$formModifier = function (FormInterface \$form, \$data, \$method = \x27get\x27) use (\$integrationObject, \$leadFields, \$companyFields): void {
            \$integrationName = \$integrationObject->getName();
            \$session         = \$this->requestStack->getSession();
            \$limit           = \$session->get(
                \x27mautic.plugin.\x27.\$integrationName.\x27.lead.limit\x27,
                \$this->coreParametersHelper->get(\x27default_pagelimit\x27)
            );
            \$page        = \$session->get(\x27mautic.plugin.\x27.\$integrationName.\x27.lead.page\x27, 1);
            \$companyPage = \$session->get(\x27mautic.plugin.\x27.\$integrationName.\x27.company.page\x27, 1);
            \$settings    = [
                \x27silence_exceptions\x27 => false,
                \x27feature_settings\x27   => \$data,
                \x27ignore_field_cache\x27 => (1 == \$page && \x27POST\x27 !== strtoupper(\$method)) ? true : false,
            ];

            try {
                if (empty(\$fields)) {
                    \$fields = \$integrationObject->getFormLeadFields(\$settings);
                    \$fields = \$fields[0] ?? \$fields;
                }

                if (isset(\$settings[\x27feature_settings\x27][\x27objects\x27]) and in_array(\x27company\x27, \$settings[\x27feature_settings\x27][\x27objects\x27])) {
                    if (empty(\$integrationCompanyFields)) {
                        \$integrationCompanyFields = \$integrationObject->getFormCompanyFields(\$settings);
                    }
                    if (isset(\$integrationCompanyFields[\x27company\x27])) {
                        \$integrationCompanyFields = \$integrationCompanyFields[\x27company\x27];
                    }
                }

                if (!is_array(\$fields)) {
                    \$fields = [];
                }
                \$error = \x27\x27;
            } catch (\\Exception \$e) {
                \$error = \$e->getMessage();
                \$this->logger->error(\$e);

                // Prevent pagination from confusing things by using the cache
                \$page   = 1;
                \$fields = \$integrationCompanyFields = [];
            }

            \$enableDataPriority = \$integrationObject->getDataPriority();

            \$form->add(
                \x27leadFields\x27,
                FieldsType::class,
                [
                    \x27label\x27                => \x27mautic.integration.leadfield_matches\x27,
                    \x27required\x27             => true,
                    \x27mautic_fields\x27        => \$leadFields,
                    \x27data\x27                 => \$data,
                    \x27integration_fields\x27   => \$fields,
                    \x27enable_data_priority\x27 => \$enableDataPriority,
                    \x27integration\x27          => \$integrationObject->getName(),
                    \x27integration_object\x27   => \$integrationObject,
                    \x27limit\x27                => \$limit,
                    \x27page\x27                 => \$page,
                    \x27mapped\x27               => false,
                    \x27error_bubbling\x27       => false,
                ]
            );

            if (!empty(\$integrationCompanyFields)) {
                \$form->add(
                    \x27companyFields\x27,
                    CompanyFieldsType::class,
                    [
                        \x27label\x27                => \x27mautic.integration.companyfield_matches\x27,
                        \x27required\x27             => true,
                        \x27mautic_fields\x27        => \$companyFields,
                        \x27data\x27                 => \$data,
                        \x27integration_fields\x27   => \$integrationCompanyFields,
                        \x27enable_data_priority\x27 => \$enableDataPriority,
                        \x27integration\x27          => \$integrationObject->getName(),
                        \x27integration_object\x27   => \$integrationObject,
                        \x27limit\x27                => \$limit,
                        \x27page\x27                 => \$companyPage,
                        \x27mapped\x27               => false,
                        \x27error_bubbling\x27       => false,
                    ]
                );
            }
            if (\x27get\x27 == \$method && \$error) {
                \$form->addError(new FormError(\$error));
            }
        };

        \$builder->addEventListener(
            FormEvents::PRE_SET_DATA,
            function (FormEvent \$event) use (\$formModifier): void {
                \$data = \$event->getData();
                \$formModifier(\$event->getForm(), \$data);
            }
        );

        \$builder->addEventListener(
            FormEvents::PRE_SUBMIT,
            function (FormEvent \$event) use (\$formModifier): void {
                \$data = \$event->getData();
                \$formModifier(\$event->getForm(), \$data, \x27post\x27);
            }
        );
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setRequired([\x27integration\x27, \x27integration_object\x27, \x27lead_fields\x27, \x27company_fields\x27]);
    }

    public function getBlockPrefix(): string
    {
        return \x27integration_featuresettings\x27;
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
        return "@bundles/PluginBundle/Form/Type/FeatureSettingsType.php";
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
        return new Source("", "@bundles/PluginBundle/Form/Type/FeatureSettingsType.php", "/var/www/html/mautic/app/bundles/PluginBundle/Form/Type/FeatureSettingsType.php");
    }
}
