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

/* @bundles/LeadBundle/Form/Type/ContactChannelsType.php */
class __TwigTemplate_ff2c24807b7987c392a5c59ab6667bf5 extends Template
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

namespace Mautic\\LeadBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\LeadBundle\\Entity\\FrequencyRule;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\DateType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\IntegerType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class ContactChannelsType extends AbstractType
{
    public function __construct(
        private CoreParametersHelper \$coreParametersHelper,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$showContactFrequency         = \$this->coreParametersHelper->get(\x27show_contact_frequency\x27);
        \$showContactPauseDates        = \$this->coreParametersHelper->get(\x27show_contact_pause_dates\x27);
        \$showContactPreferredChannels = \$this->coreParametersHelper->get(\x27show_contact_preferred_channels\x27);

        \$builder->add(
            \x27subscribed_channels\x27,
            ChoiceType::class,
            [
                \x27choices\x27           => \$options[\x27channels\x27],
                \x27expanded\x27          => true,
                \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27              => [\x27onClick\x27 => \x27Mautic.togglePreferredChannel(this.value);\x27],
                \x27multiple\x27          => true,
                \x27label\x27             => false,
                \x27required\x27          => false,
            ]
        );

        if (!\$options[\x27public_view\x27] || \$showContactPreferredChannels) {
            \$builder->add(
                \x27preferred_channel\x27,
                ChoiceType::class,
                [
                    \x27choices\x27           => \$options[\x27channels\x27],
                    \x27expanded\x27          => false,
                    \x27multiple\x27          => false,
                    \x27label\x27             => \x27mautic.lead.list.frequency.preferred.channel\x27,
                    \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                    \x27placeholder\x27       => false,
                    \x27required\x27          => false,
                    \x27attr\x27              => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.lead.list.frequency.preferred.channel\x27,
                    ],
                ]
            );
        }

        if (!\$options[\x27public_view\x27] || \$showContactFrequency || \$showContactPauseDates) {
            foreach (\$options[\x27channels\x27] as \$channel) {
                \$attr = (isset(\$options[\x27data\x27][\x27subscribed_channels\x27]) && !in_array(\$channel, \$options[\x27data\x27][\x27subscribed_channels\x27]))
                    ? [\x27disabled\x27 => \x27disabled\x27] : [];

                \$builder->add(
                    \x27frequency_number_\x27.\$channel,
                    IntegerType::class,
                    [
                        \x27label\x27      => \x27mautic.lead.list.frequency.number\x27,
                        \x27label_attr\x27 => [\x27class\x27 => \x27text-secondary fw-n label1\x27],
                        \x27attr\x27       => array_merge(
                            \$attr,
                            [
                                \x27class\x27 => \x27frequency form-control\x27,
                            ]
                        ),
                        \x27required\x27 => false,
                    ]
                );

                \$builder->add(
                    \x27frequency_time_\x27.\$channel,
                    ChoiceType::class,
                    [
                        \x27choices\x27           => [
                            \x27mautic.core.time.days\x27   => FrequencyRule::TIME_DAY,
                            \x27mautic.core.time.weeks\x27  => FrequencyRule::TIME_WEEK,
                            \x27mautic.core.time.months\x27 => FrequencyRule::TIME_MONTH,
                        ],
                        \x27label\x27      => \x27mautic.lead.list.frequency.times\x27,
                        \x27label_attr\x27 => [\x27class\x27 => \x27text-secondary fw-n frequency-label label2\x27],
                        \x27multiple\x27   => false,
                        \x27required\x27   => false,
                        \x27attr\x27       => array_merge(
                            \$attr,
                            [
                                \x27class\x27 => \x27form-control\x27,
                            ]
                        ),
                    ]
                );

                if (false == \$options[\x27public_view\x27]) {
                    \$attributes = array_merge(
                        \$attr,
                        [
                            \x27data-toggle\x27 => \x27date\x27,
                            \x27class\x27       => \x27frequency-date form-control\x27,
                        ]
                    );
                } else {
                    \$attributes = array_merge(
                        \$attr,
                        [
                            \x27class\x27 => \x27form-control\x27,
                        ]
                    );
                }

                if (!\$options[\x27public_view\x27] || \$showContactPauseDates) {
                    \$builder->add(
                        \x27contact_pause_start_date_\x27.\$channel,
                        DateType::class,
                        \$this->configureDateTypeOptions([
                            \x27widget\x27     => \x27single_text\x27,
                            \x27label\x27      => false,
                            \x27label_attr\x27 => [\x27class\x27 => \x27text-secondary fw-n label3\x27],
                            \x27attr\x27       => \$attributes,
                            \x27required\x27   => false,
                        ], \$options[\x27public_view\x27])
                    );
                    \$builder->add(
                        \x27contact_pause_end_date_\x27.\$channel,
                        DateType::class,
                        \$this->configureDateTypeOptions([
                            \x27widget\x27     => \x27single_text\x27,
                            \x27label\x27      => \x27mautic.lead.frequency.contact.end.date\x27,
                            \x27label_attr\x27 => [\x27class\x27 => \x27frequency-label text-secondary fw-n label4\x27],
                            \x27attr\x27       => \$attributes,
                            \x27required\x27   => false,
                        ], \$options[\x27public_view\x27])
                    );
                }
            }
        }

        if (isset(\$options[\x27save_button\x27]) && true === \$options[\x27save_button\x27]) {
            \$builder->add(
                \x27ids\x27,
                HiddenType::class
            );

            \$builder->add(
                \x27buttons\x27,
                FormButtonsType::class,
                [
                    \x27apply_text\x27     => false,
                    \x27save_text\x27      => \x27mautic.core.form.save\x27,
                    \x27cancel_onclick\x27 => \x27javascript:void(0);\x27,
                    \x27cancel_attr\x27    => [
                        \x27data-dismiss\x27 => \x27modal\x27,
                    ],
                ]
            );
        }

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setRequired([\x27channels\x27]);
        \$resolver->setDefaults(
            [
                \x27public_view\x27               => false,
                \x27save_button\x27               => false,
            ]
        );
    }

    /**
     * @param array<string,string|bool|mixed[]> \$options
     *
     * @return array<string,string|bool|mixed[]>
     */
    private function configureDateTypeOptions(array \$options, bool \$useHtml5): array
    {
        \$options[\x27html5\x27] = \$useHtml5;

        if (!\$useHtml5) {
            \$options[\x27format\x27] = \x27yyyy-MM-dd\x27;
        }

        return \$options;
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
        return "@bundles/LeadBundle/Form/Type/ContactChannelsType.php";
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
        return new Source("", "@bundles/LeadBundle/Form/Type/ContactChannelsType.php", "/var/www/html/mautic/app/bundles/LeadBundle/Form/Type/ContactChannelsType.php");
    }
}
