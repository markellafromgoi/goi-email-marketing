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

/* @bundles/CampaignBundle/Form/Type/ConfigType.php */
class __TwigTemplate_335ed1a62cfee794ca353195db6d484e extends Template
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

use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\NumberType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints\\Callback;
use Symfony\\Component\\Validator\\Constraints\\GreaterThanOrEqual;
use Symfony\\Component\\Validator\\Constraints\\Range;
use Symfony\\Component\\Validator\\Context\\ExecutionContextInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<mixed>
 */
class ConfigType extends AbstractType
{
    public function __construct(
        private TranslatorInterface \$translator,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27campaign_republish_behavior\x27,
            RepublishBehaviorType::class
        );

        \$builder->add(
            \x27campaign_time_wait_on_event_false\x27,
            ChoiceType::class,
            [
                \x27label\x27      => \x27mautic.campaignconfig.campaign_time_wait_on_event_false\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27help\x27       => \x27mautic.campaignconfig.campaign_time_wait_on_event_false_help\x27,
                \x27data\x27       => \$options[\x27data\x27][\x27campaign_time_wait_on_event_false\x27],
                \x27choices\x27    => [
                    \x27mautic.core.never\x27 => \x27null\x27,
                    \x2715 mn\x27             => \x27PT15M\x27,
                    \x2730 mn\x27             => \x27PT30M\x27,
                    \x2745 mn\x27             => \x27PT45M\x27,
                    \x271 h\x27               => \x27PT1H\x27,
                    \x272 h\x27               => \x27PT2H\x27,
                    \x274 h\x27               => \x27PT4H\x27,
                    \x278 h\x27               => \x27PT8H\x27,
                    \x2712 h\x27              => \x27PT12H\x27,
                    \x2724 h\x27              => \x27PT1D\x27,
                    \x273 days\x27            => \x27PT3D\x27,
                    \x275 days\x27            => \x27PT5D\x27,
                    \x271 week\x27            => \x27PT14D\x27,
                    \x273 months\x27          => \x27P3M\x27,
                ],
                \x27attr\x27              => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.campaignconfig.campaign_time_wait_on_event_false_tooltip\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27campaign_by_range\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.campaignconfig.campaign_by_range\x27,
                \x27attr\x27  => [
                    \x27tooltip\x27 => \x27mautic.campaignconfig.campaign_by_range.tooltip\x27,
                ],
                \x27data\x27  => (bool) (\$options[\x27data\x27][\x27campaign_by_range\x27] ?? false),
            ]
        );

        \$builder->add(
            \x27campaign_use_summary\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.campaignconfig.use_summary\x27,
                \x27attr\x27  => [
                    \x27tooltip\x27 => \x27mautic.campaignconfig.use_summary.tooltip\x27,
                ],
                \x27data\x27  => (bool) (\$options[\x27data\x27][\x27campaign_use_summary\x27] ?? false),
            ]
        );

        \$builder->add(
            \x27campaign_email_stats_enabled\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27      => \x27mautic.campaignconfig.campaign_email_stats_enabled\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27data\x27       => \$options[\x27data\x27][\x27campaign_email_stats_enabled\x27] ?? true,
                \x27required\x27   => false,
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.campaignconfig.campaign_email_stats_enabled.tooltip\x27,
                ],
            ]
        );

        \$builder->add(
            \x27peak_interaction_timer_best_default_hour_start\x27,
            NumberType::class,
            [
                \x27label\x27      => \x27mautic.config.peak_interaction_timer.best_default_hour_start\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.config.peak_interaction_timer.best_default_hour_start.tooltip\x27,
                ],
                \x27data\x27        => \$options[\x27data\x27][\x27peak_interaction_timer_best_default_hour_start\x27] ?? 9,
                \x27constraints\x27 => [
                    new Range([
                        \x27min\x27 => 0,
                        \x27max\x27 => 23,
                    ]),
                ],
            ]
        );

        \$builder->add(
            \x27peak_interaction_timer_best_default_hour_end\x27,
            NumberType::class,
            [
                \x27label\x27      => \x27mautic.config.peak_interaction_timer.best_default_hour_end\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.config.peak_interaction_timer.best_default_hour_end.tooltip\x27,
                ],
                \x27data\x27        => \$options[\x27data\x27][\x27peak_interaction_timer_best_default_hour_end\x27] ?? 12,
                \x27constraints\x27 => [
                    new Range([
                        \x27min\x27 => 0,
                        \x27max\x27 => 23,
                    ]),
                    new Callback(
                        function (\$hourEnd, ExecutionContextInterface \$context): void {
                            \$data      = \$context->getRoot()->getData();
                            \$hourStart = \$data[\x27campaignconfig\x27][\x27peak_interaction_timer_best_default_hour_start\x27] ?? null;
                            if (null !== \$hourStart && null !== \$hourEnd && \$hourStart >= \$hourEnd) {
                                \$context->buildViolation(\x27mautic.config.peak_interaction_timer.best_default_hour.validation.range\x27)->addViolation();
                            }
                        }
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27peak_interaction_timer_best_default_days\x27,
            ChoiceType::class,
            [
                \x27label\x27      => \x27mautic.config.peak_interaction_timer.best_default_days\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.config.peak_interaction_timer.best_default_days.tooltip\x27,
                ],
                \x27choices\x27 => [
                    \x27mautic.core.date.monday\x27    => 1,
                    \x27mautic.core.date.tuesday\x27   => 2,
                    \x27mautic.core.date.wednesday\x27 => 3,
                    \x27mautic.core.date.thursday\x27  => 4,
                    \x27mautic.core.date.friday\x27    => 5,
                    \x27mautic.core.date.saturday\x27  => 6,
                    \x27mautic.core.date.sunday\x27    => 7,
                ],
                \x27data\x27     => \$options[\x27data\x27][\x27peak_interaction_timer_best_default_days\x27] ?? [2, 3, 4],
                \x27multiple\x27 => true,
                \x27required\x27 => true,
            ]
        );

        \$builder->add(
            \x27peak_interaction_timer_cache_timeout\x27,
            ChoiceType::class,
            [
                \x27label\x27      => \x27mautic.config.peak_interaction_timer.cache_timeout\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.config.peak_interaction_timer.cache_timeout.tooltip\x27,
                ],
                \x27choices\x27 => [
                    \x27mautic.config.peak_interaction_timer.cache.off\x27                                        => 0,
                    \x271 \x27.\$this->translator->trans(\x27mautic.campaign.event.intervalunit.d\x27, [\x27%count%\x27 => 1]) => 1440,
                    \x277 \x27.\$this->translator->trans(\x27mautic.campaign.event.intervalunit.d\x27, [\x27%count%\x27 => 7]) => 10080,
                    \x271 \x27.\$this->translator->trans(\x27mautic.campaign.event.intervalunit.m\x27, [\x27%count%\x27 => 1]) => 43800,
                ],
                \x27data\x27        => \$options[\x27data\x27][\x27peak_interaction_timer_cache_timeout\x27] ?? 43800,
                \x27constraints\x27 => [
                    new GreaterThanOrEqual([
                        \x27value\x27 => 0,
                    ]),
                ],
            ]
        );

        \$builder->add(
            \x27peak_interaction_timer_fetch_interactions_from\x27,
            ChoiceType::class,
            [
                \x27label\x27      => \x27mautic.config.peak_interaction_timer.fetch_interactions_from\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.config.peak_interaction_timer.fetch_interactions_from.tooltip\x27,
                ],
                \x27choices\x27 => [
                    \x27mautic.config.peak_interaction_timer.fetch.from_30_days\x27 => \x27-30 days\x27,
                    \x27mautic.config.peak_interaction_timer.fetch.from_60_days\x27 => \x27-60 days\x27,
                    \x27mautic.config.peak_interaction_timer.fetch.from_90_days\x27 => \x27-90 days\x27,
                ],
                \x27data\x27 => \$options[\x27data\x27][\x27peak_interaction_timer_fetch_interactions_from\x27] ?? \x27-60 days\x27,
            ]
        );

        \$builder->add(
            \x27peak_interaction_timer_fetch_limit\x27,
            NumberType::class,
            [
                \x27label\x27      => \x27mautic.config.peak_interaction_timer.fetch_limit\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.config.peak_interaction_timer.fetch_limit.tooltip\x27,
                ],
                \x27data\x27        => \$options[\x27data\x27][\x27peak_interaction_timer_fetch_limit\x27] ?? 50,
                \x27constraints\x27 => [
                    new GreaterThanOrEqual([
                        \x27value\x27 => 10,
                    ]),
                ],
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27campaignconfig\x27;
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
        return "@bundles/CampaignBundle/Form/Type/ConfigType.php";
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
        return new Source("", "@bundles/CampaignBundle/Form/Type/ConfigType.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Form/Type/ConfigType.php");
    }
}
