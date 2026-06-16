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

/* @bundles/CampaignBundle/Form/Type/EventType.php */
class __TwigTemplate_b43d16ab8efb12ac3c7b386dbda3c6c1 extends Template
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

namespace Mautic\\CampaignBundle\\Form\\Type;

use Mautic\\CampaignBundle\\Executioner\\Scheduler\\Mode\\Optimized as OptimizedScheduler;
use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\ButtonGroupType;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\PropertiesTrait;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\DateTimeType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\IntegerType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class EventType extends AbstractType
{
    use PropertiesTrait;

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$masks = [];

        \$builder->add(
            \x27name\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.name\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27   => false,
            ]
        );

        \$builder->add(
            \x27anchor\x27,
            HiddenType::class,
            [
                \x27label\x27 => false,
            ]
        );

        if (in_array(\$options[\x27data\x27][\x27eventType\x27], [\x27action\x27, \x27condition\x27])) {
            \$label = \x27mautic.campaign.form.type\x27;

            \$choices = [
                \x27immediate\x27 => \x27mautic.campaign.form.type.immediate\x27,
                \x27interval\x27  => \x27mautic.campaign.form.type.interval\x27,
                \x27date\x27      => \x27mautic.campaign.form.type.date\x27,
            ];

            if (in_array(\$options[\x27data\x27][\x27type\x27], OptimizedScheduler::AVAILABLE_FOR_EVENTS)) {
                \$choices[\x27optimized\x27] = \x27mautic.campaign.form.type.optimized\x27;
            }

            if (isset(\$options[\x27data\x27][\x27anchor\x27]) && isset(\$options[\x27data\x27][\x27anchorEventType\x27])
                && \x27no\x27 === \$options[\x27data\x27][\x27anchor\x27]
                && \x27condition\x27 !== \$options[\x27data\x27][\x27anchorEventType\x27]
                && \x27condition\x27 !== \$options[\x27data\x27][\x27eventType\x27]) {
                \$label .= \x27_inaction\x27;

                unset(\$choices[\x27immediate\x27]);
                \$choices[\x27interval\x27] = \$choices[\x27interval\x27].\x27_inaction\x27;
                \$choices[\x27date\x27]     = \$choices[\x27date\x27].\x27_inaction\x27;
            }
            \$default = array_key_first(\$choices);

            \$triggerMode = (empty(\$options[\x27data\x27][\x27triggerMode\x27])) ? \$default : \$options[\x27data\x27][\x27triggerMode\x27];
            \$builder->add(
                \x27triggerMode\x27,
                ButtonGroupType::class,
                [
                    \x27choices\x27           => array_flip(\$choices),
                    \x27expanded\x27          => true,
                    \x27multiple\x27          => false,
                    \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                    \x27label\x27             => \$label,
                    \x27placeholder\x27       => false,
                    \x27required\x27          => false,
                    \x27attr\x27              => [
                        \x27onchange\x27 => \x27Mautic.campaignToggleTimeframes();\x27,
                        \x27tooltip\x27  => \x27mautic.campaign.form.type.help\x27,
                    ],
                    \x27data\x27        => \$triggerMode,
                ]
            );

            \$builder->add(
                \x27triggerDate\x27,
                DateTimeType::class,
                [
                    \x27label\x27  => false,
                    \x27attr\x27   => [
                        \x27class\x27       => \x27form-control\x27,
                        \x27preaddon\x27    => \x27ri-calendar-line\x27,
                        \x27data-toggle\x27 => \x27datetime\x27,
                    ],
                    \x27widget\x27 => \x27single_text\x27,
                    \x27html5\x27  => false,
                    \x27format\x27 => \x27yyyy-MM-dd HH:mm\x27,
                    \x27data\x27   => \$this->getTimeValue(\$options[\x27data\x27], \x27triggerDate\x27),
                ]
            );

            \$data = (!isset(\$options[\x27data\x27][\x27triggerInterval\x27]) || \x27\x27 === \$options[\x27data\x27][\x27triggerInterval\x27]
                || null === \$options[\x27data\x27][\x27triggerInterval\x27]) ? 1 : (int) \$options[\x27data\x27][\x27triggerInterval\x27];
            \$builder->add(
                \x27triggerInterval\x27,
                IntegerType::class,
                [
                    \x27label\x27 => false,
                    \x27attr\x27  => [
                        \x27class\x27    => \x27form-control\x27,
                        \x27preaddon\x27 => \x27symbol-hashtag\x27,
                    ],
                    \x27data\x27  => \$data,
                ]
            );

            \$data = (!empty(\$options[\x27data\x27][\x27triggerIntervalUnit\x27])) ? \$options[\x27data\x27][\x27triggerIntervalUnit\x27] : \x27d\x27;
            \$builder->add(
                \x27triggerIntervalUnit\x27,
                ChoiceType::class,
                [
                    \x27choices\x27     => [
                        \x27mautic.campaign.event.intervalunit.choice.i\x27 => \x27i\x27,
                        \x27mautic.campaign.event.intervalunit.choice.h\x27 => \x27h\x27,
                        \x27mautic.campaign.event.intervalunit.choice.d\x27 => \x27d\x27,
                        \x27mautic.campaign.event.intervalunit.choice.m\x27 => \x27m\x27,
                        \x27mautic.campaign.event.intervalunit.choice.y\x27 => \x27y\x27,
                    ],
                    \x27multiple\x27          => false,
                    \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                    \x27label\x27             => false,
                    \x27attr\x27              => [
                        \x27class\x27 => \x27form-control\x27,
                    ],
                    \x27placeholder\x27 => false,
                    \x27required\x27    => false,
                    \x27data\x27        => \$data,
                ]
            );

            // I could not get Doctrine TimeType does not play well with Symfony TimeType so hacking this workaround
            \$data = \$this->getTimeValue(\$options[\x27data\x27], \x27triggerHour\x27);
            \$builder->add(
                \x27triggerHour\x27,
                TextType::class,
                [
                    \x27label\x27 => false,
                    \x27attr\x27  => [
                        \x27class\x27        => \x27form-control\x27,
                        \x27data-toggle\x27  => \x27time\x27,
                        \x27data-format\x27  => \x27H:i\x27,
                        \x27autocomplete\x27 => \x27off\x27,
                    ],
                    \x27data\x27  => (\$data) ? \$data->format(\x27H:i\x27) : \$data,
                ]
            );

            \$data = \$this->getTimeValue(\$options[\x27data\x27], \x27triggerRestrictedStartHour\x27);
            \$builder->add(
                \x27triggerRestrictedStartHour\x27,
                TextType::class,
                [
                    \x27label\x27 => false,
                    \x27attr\x27  => [
                        \x27class\x27        => \x27form-control\x27,
                        \x27data-toggle\x27  => \x27time\x27,
                        \x27data-format\x27  => \x27H:i\x27,
                        \x27autocomplete\x27 => \x27off\x27,
                    ],
                    \x27data\x27  => (\$data) ? \$data->format(\x27H:i\x27) : \$data,
                ]
            );

            \$data = \$this->getTimeValue(\$options[\x27data\x27], \x27triggerRestrictedStopHour\x27);
            \$builder->add(
                \x27triggerRestrictedStopHour\x27,
                TextType::class,
                [
                    \x27label\x27 => false,
                    \x27attr\x27  => [
                        \x27class\x27        => \x27form-control\x27,
                        \x27data-toggle\x27  => \x27time\x27,
                        \x27data-format\x27  => \x27H:i\x27,
                        \x27autocomplete\x27 => \x27off\x27,
                    ],
                    \x27data\x27  => (\$data) ? \$data->format(\x27H:i\x27) : \$data,
                ]
            );

            \$builder->add(
                \x27triggerRestrictedDaysOfWeek\x27,
                ChoiceType::class,
                [
                    \x27label\x27    => true,
                    \x27attr\x27     => [
                        \x27data-toggle\x27 => \x27time\x27,
                        \x27data-format\x27 => \x27H:i\x27,
                    ],
                    \x27choices\x27  => [
                        \x27mautic.report.schedule.day.monday\x27     => 1,
                        \x27mautic.report.schedule.day.tuesday\x27    => 2,
                        \x27mautic.report.schedule.day.wednesday\x27  => 3,
                        \x27mautic.report.schedule.day.thursday\x27   => 4,
                        \x27mautic.report.schedule.day.friday\x27     => 5,
                        \x27mautic.report.schedule.day.saturday\x27   => 6,
                        \x27mautic.report.schedule.day.sunday\x27     => 0,
                        \x27mautic.report.schedule.day.week_days\x27  => -1,
                    ],
                    \x27expanded\x27          => true,
                    \x27multiple\x27          => true,
                    \x27required\x27          => false,
                ]
            );

            \$builder->add(
                \x27triggerWindow\x27,
                ChoiceType::class,
                [
                    \x27label\x27    => false,
                    \x27choices\x27  => [
                        \x27mautic.campaign.form.type.trigger_window_day\x27   => OptimizedScheduler::OPTIMIZED_TIME,
                        \x27mautic.campaign.form.type.trigger_window_week\x27  => OptimizedScheduler::OPTIMIZED_DAY_AND_TIME,
                    ],
                    \x27data\x27              => \$options[\x27data\x27][\x27triggerWindow\x27] ?? 0,
                    \x27required\x27          => false,
                    \x27expanded\x27          => true,
                    \x27placeholder\x27       => false,
                ]
            );

            \$builder->addEventListener(FormEvents::PRE_SUBMIT, function (FormEvent \$event): void {
                \$data        = \$event->getData();
                \$triggerMode = \$data[\x27triggerMode\x27] ?? \x27immediate\x27;

                // Do not set any trigger window when optimized mode is not used
                if (\x27optimized\x27 !== \$triggerMode) {
                    \$data[\x27triggerWindow\x27] = null;
                    \$event->setData(\$data);
                }
            });
        }

        if (!empty(\$options[\x27settings\x27][\x27formType\x27])) {
            \$this->addPropertiesType(\$builder, \$options, \$masks);
        }

        \$builder->add(\x27type\x27, HiddenType::class);
        \$builder->add(\x27eventType\x27, HiddenType::class);
        \$builder->add(
            \x27anchorEventType\x27,
            HiddenType::class,
            [
                \x27mapped\x27 => false,
                \x27data\x27   => \$options[\x27data\x27][\x27anchorEventType\x27] ?? \x27\x27,
            ]
        );

        \$builder->add(
            \x27canvasSettings\x27,
            EventCanvasSettingsType::class,
            [
                \x27label\x27 => false,
            ]
        );

        \$update = !empty(\$options[\x27data\x27][\x27properties\x27]);
        if (!empty(\$update)) {
            \$btnValue = \x27mautic.core.form.update\x27;
            \$btnIcon  = \x27ri-edit-line\x27;
        } else {
            \$btnValue = \x27mautic.core.form.add\x27;
            \$btnIcon  = \x27ri-add-line\x27;
        }

        \$builder->add(
            \x27buttons\x27,
            FormButtonsType::class,
            [
                \x27save_text\x27       => \$btnValue,
                \x27save_icon\x27       => \$btnIcon,
                \x27save_onclick\x27    => \x27Mautic.submitCampaignEvent(event)\x27,
                \x27cancel_onclick\x27  => \x27Mautic.cancelCampaignEvent(event)\x27,
                \x27apply_text\x27      => false,
                \x27container_class\x27 => \x27bottom-form-buttons\x27,
            ]
        );

        \$builder->add(
            \x27campaignId\x27,
            HiddenType::class,
            [
                \x27mapped\x27 => false,
            ]
        );

        \$builder->addEventSubscriber(new CleanFormSubscriber(\$masks));

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setRequired([\x27settings\x27]);
    }

    /**
     * @return \\DateTime|mixed|null
     */
    private function getTimeValue(array \$data, \$name)
    {
        if (empty(\$data[\$name])) {
            return null;
        }

        if (\$data[\$name] instanceof \\DateTime) {
            return \$data[\$name];
        }

        if (is_array(\$data[\$name]) && array_key_exists(\x27date\x27, \$data[\$name])) {
            return new \\DateTime(\$data[\$name][\x27date\x27]);
        } elseif (is_string(\$data[\$name])) {
            return new \\DateTime(\$data[\$name]);
        }
    }

    public function getBlockPrefix(): string
    {
        return \x27campaignevent\x27;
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
        return "@bundles/CampaignBundle/Form/Type/EventType.php";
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
        return new Source("", "@bundles/CampaignBundle/Form/Type/EventType.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Form/Type/EventType.php");
    }
}
