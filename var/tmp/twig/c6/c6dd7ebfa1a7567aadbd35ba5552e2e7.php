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

/* @bundles/CampaignBundle/Form/Type/CampaignType.php */
class __TwigTemplate_3b08d48d3c8d1ba2b36a9301ae80caaf extends Template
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

use Mautic\\CampaignBundle\\Entity\\Campaign;
use Mautic\\CategoryBundle\\Form\\Type\\CategoryListType;
use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\EventListener\\FormExitSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\PublishDownDateType;
use Mautic\\CoreBundle\\Form\\Type\\PublishUpDateType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\ProjectBundle\\Form\\Type\\ProjectType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<Campaign>
 */
class CampaignType extends AbstractType
{
    public function __construct(
        private CorePermissions \$security,
        private TranslatorInterface \$translator,
        private CoreParametersHelper \$coreParametersHelper,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventSubscriber(new CleanFormSubscriber([\x27description\x27 => \x27html\x27]));
        \$builder->addEventSubscriber(new FormExitSubscriber(\x27campaign\x27, \$options));

        \$builder->add(\x27name\x27, TextType::class, [
            \x27label\x27      => \x27mautic.core.name\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
        ]);

        \$builder->add(\x27description\x27, TextareaType::class, [
            \x27label\x27      => \x27mautic.core.description\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27       => [\x27class\x27 => \x27form-control editor\x27],
            \x27required\x27   => false,
        ]);

        \$builder->add(\x27allowRestart\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.campaign.allow_restart\x27,
                \x27attr\x27  => [
                    \x27tooltip\x27 => \x27mautic.campaign.allow_restart.tooltip\x27,
                ],
            ]
        );

        // add category
        \$builder->add(\x27category\x27, CategoryListType::class, [
            \x27bundle\x27 => \x27campaign\x27,
        ]);

        \$attr = [];
        /** @var ?Campaign \$campaign */
        \$campaign = \$options[\x27data\x27] ?? null;
        if (\$campaign && \$campaign->getId()) {
            \$readonly          = !\$this->security->isGranted(\x27campaign:campaigns:publish\x27);
            \$data              = \$campaign->isPublished(false);
            \$republishBehavior = \$campaign->getRepublishBehavior() ?? \$this->coreParametersHelper->get(\x27campaign_republish_behavior\x27);
            \$republishBehavior = \$this->translator->trans(\x27mautic.campaignconfig.campaign_republish_behavior.\x27.\$republishBehavior);
            \$attr              = [
                \x27onchange\x27               => \x27Mautic.showCampaignConfirmation(mQuery(this));\x27,
                \x27data-toggle\x27            => \x27confirmation\x27,
                \x27data-message-publish\x27   => \$this->translator->trans(\x27mautic.campaign.form.confirmation.message.publish\x27, [\x27%republishBehavior%\x27 => \$republishBehavior]),
                \x27data-message-unpublish\x27 => \$this->translator->trans(\x27mautic.campaign.form.confirmation.message\x27),
                \x27data-confirm-text\x27      => \$this->translator->trans(\x27mautic.campaign.form.confirmation.confirm_text\x27),
                \x27data-confirm-callback\x27  => \x27dismissConfirmation\x27,
                \x27data-cancel-text\x27       => \$this->translator->trans(\x27mautic.campaign.form.confirmation.cancel_text\x27),
                \x27data-cancel-callback\x27   => \x27setPublishedButtonToYes\x27,
                \x27class\x27                  => \x27btn btn-ghost\x27,
            ];
        } elseif (!\$this->security->isGranted(\x27campaign:campaigns:publish\x27)) {
            \$readonly = true;
            \$data     = false;
        } else {
            \$readonly = false;
            \$data     = false;
        }

        \$attr[\x27readonly\x27] = \$readonly;

        \$builder->add(\x27isPublished\x27, YesNoButtonGroupType::class, [
            \x27data\x27 => \$data,
            \x27attr\x27 => \$attr,
        ]);

        \$builder->add(\x27publishUp\x27, PublishUpDateType::class);
        \$builder->add(\x27publishDown\x27, PublishDownDateType::class);

        \$builder->add(
            \x27republishBehavior\x27,
            RepublishBehaviorType::class,
            [
                \x27include_global_option\x27 => true,
            ]
        );

        \$builder->add(\x27sessionId\x27, HiddenType::class, [
            \x27mapped\x27 => false,
        ]);

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }

        \$builder->add(\x27projects\x27, ProjectType::class);

        \$builder->add(\x27buttons\x27, FormButtonsType::class, [
            \x27pre_extra_buttons\x27 => [
                [
                    \x27name\x27  => \x27builder\x27,
                    \x27label\x27 => \x27mautic.campaign.campaign.launch.builder\x27,
                    \x27attr\x27  => [
                        \x27class\x27   => \x27btn btn-tertiary btn-dnd\x27,
                        \x27icon\x27    => \x27ri-organization-chart\x27,
                        \x27onclick\x27 => \x27Mautic.launchCampaignEditor();\x27,
                    ],
                ],
            ],
        ]);

        \$builder->add(\x27version\x27, HiddenType::class, [
            \x27mapped\x27 => false,
        ]);

        \$builder->add(\x27campaignElements\x27, HiddenType::class, [
            \x27mapped\x27 => false,
        ]);
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([
            \x27data_class\x27 => Campaign::class,
        ]);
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
        return "@bundles/CampaignBundle/Form/Type/CampaignType.php";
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
        return new Source("", "@bundles/CampaignBundle/Form/Type/CampaignType.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Form/Type/CampaignType.php");
    }
}
