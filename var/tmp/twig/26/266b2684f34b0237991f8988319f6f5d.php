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

/* @bundles/EmailBundle/Form/Type/EmailType.php */
class __TwigTemplate_495bf903cfe8063226071b5785a10233 extends Template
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

namespace Mautic\\EmailBundle\\Form\\Type;

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\AssetBundle\\Form\\Type\\AssetListType;
use Mautic\\CategoryBundle\\Form\\Type\\CategoryListType;
use Mautic\\CoreBundle\\Form\\DataTransformer\\IdToEntityModelTransformer;
use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\EventListener\\FormExitSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\DynamicContentFilterType;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\PublishDownDateType;
use Mautic\\CoreBundle\\Form\\Type\\PublishUpDateType;
use Mautic\\CoreBundle\\Form\\Type\\SortableListType;
use Mautic\\CoreBundle\\Form\\Type\\ThemeListType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\ThemeHelperInterface;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\EmailBundle\\Helper\\EmailConfigInterface;
use Mautic\\FormBundle\\Form\\Type\\FormListType;
use Mautic\\LeadBundle\\Form\\Type\\LeadListType;
use Mautic\\LeadBundle\\Helper\\FormFieldHelper;
use Mautic\\PageBundle\\Form\\Type\\PreferenceCenterListType;
use Mautic\\ProjectBundle\\Form\\Type\\ProjectType;
use Mautic\\StageBundle\\Model\\StageModel;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\CollectionType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\LocaleType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\SubmitType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\Form\\FormView;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<Email>
 */
class EmailType extends AbstractType
{
    private bool \$isDraftEnabled;

    public function __construct(
        private TranslatorInterface \$translator,
        private EntityManagerInterface \$em,
        private StageModel \$stageModel,
        private CoreParametersHelper \$coreParametersHelper,
        private ThemeHelperInterface \$themeHelper,
        private CorePermissions \$corePermissions,
        EmailConfigInterface \$emailConfig,
    ) {
        \$this->isDraftEnabled = \$emailConfig->isDraftEnabled();
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventSubscriber(new CleanFormSubscriber([\x27content\x27 => \x27html\x27, \x27customHtml\x27 => \x27html\x27, \x27headers\x27 => \x27clean\x27]));
        \$builder->addEventSubscriber(new FormExitSubscriber(\x27email.email\x27, \$options));

        \$emailEntity =  \$options[\x27data\x27];
        \\assert(\$emailEntity instanceof Email);

        \$builder->add(
            \x27name\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.email.form.internal.name\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
            ]
        );

        \$builder->add(
            \x27subject\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.email.subject\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27onBlur\x27  => \x27Mautic.copySubjectToName(mQuery(this))\x27,
                ],
            ]
        );

        \$builder->add(
            \x27fromName\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.email.from_name\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27preaddon\x27 => \x27ri-user-6-fill\x27,
                    \x27tooltip\x27  => \x27mautic.email.from_name.tooltip\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27fromAddress\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.email.from_email\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27preaddon\x27 => \x27ri-mail-line\x27,
                    \x27tooltip\x27  => \x27mautic.email.from_email.tooltip\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27replyToAddress\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.email.reply_to_email\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27preaddon\x27 => \x27ri-mail-line\x27,
                    \x27tooltip\x27  => \x27mautic.email.reply_to_email.tooltip\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27bccAddress\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.email.bcc\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27preaddon\x27 => \x27ri-mail-line\x27,
                    \x27tooltip\x27  => \x27mautic.email.bcc.tooltip\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27useOwnerAsMailer\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27      => \x27mautic.email.use.owner.as.mailer\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27data\x27       => \$this->getUseOwnerAsMailerOrDefaultValue(\$emailEntity),
                \x27required\x27   => false,
                \x27attr\x27       => [
                    \x27data-global-mailer-is-onwer\x27 => (string) \$this->getGlobalMailerIsOwner(),
                    \x27class\x27                       => \x27form-control mailer-is-owner-local\x27,
                    \x27tooltip\x27                     => \x27mautic.email.use.owner.as.mailer.tooltip\x27,
                    \x27data-warning\x27                => \$this->translator->trans(
                        \x27mautic.email.config.mailer.is.owner.local.warning\x27,
                        [\x27%value%\x27 => \$this->translator->trans(\$this->getGlobalMailerIsOwner() ? \x27mautic.core.yes\x27 : \x27mautic.core.no\x27)]
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27utmTags\x27,
            EmailUtmTagsType::class,
            [
                \x27label\x27      => \x27mautic.email.utm_tags\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.email.utm_tags.tooltip\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27headers\x27,
            SortableListType::class,
            [
                \x27required\x27        => false,
                \x27label\x27           => \x27mautic.email.custom_headers\x27,
                \x27attr\x27            => [
                    \x27tooltip\x27 => \x27mautic.email.custom_headers.tooltip\x27,
                ],
                \x27option_required\x27 => false,
                \x27with_labels\x27     => true,
                \x27key_value_pairs\x27 => true, // do not store under a `list` key and use label as the key
            ]
        );

        \$template = \$emailEntity->getTemplate() ?? \x27blank\x27;
        if (true === \$this->isDraftEnabled && \$emailEntity->hasDraft() && !empty(\$emailEntity->getDraft()->getTemplate())) {
            \$template = \$emailEntity->getDraft()->getTemplate();
        }
        // If theme does not exist, set empty
        \$template = \$this->themeHelper->getCurrentTheme(\$template, \x27email\x27);

        \$builder->add(
            \x27template\x27,
            ThemeListType::class,
            [
                \x27feature\x27 => \x27email\x27,
                \x27attr\x27    => [
                    \x27class\x27   => \x27form-control not-chosen hidden\x27,
                    \x27tooltip\x27 => \x27mautic.email.form.template.help\x27,
                ],
                \x27data\x27 => \$template,
            ]
        );

        \$canPublish = \$this->corePermissions->hasPublishAccessForEntity(\$emailEntity, \x27email:emails:publishown\x27, \x27email:emails:publishother\x27);

        \$isPublishOptions = [
            \x27data\x27 => \$emailEntity->isNew() ? \$canPublish : \$emailEntity->getIsPublished(),
        ];

        if (!\$canPublish) {
            \$isPublishOptions[\x27disabled\x27] = true; // Duplicated here for Symfony validations
            \$isPublishOptions[\x27attr\x27]     = [\x27disabled\x27 => true]; // Duplicated here for the JS switch library
        }

        \$builder->add(\x27isPublished\x27, YesNoButtonGroupType::class, \$isPublishOptions);
        \$builder->add(\x27publishUp\x27, PublishUpDateType::class, [\x27disabled\x27 => !\$canPublish]);
        \$builder->add(\x27publishDown\x27, PublishDownDateType::class, [\x27disabled\x27 => !\$canPublish]);

        \$builder->add(
            \x27plainText\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.email.form.plaintext\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27tooltip\x27              => \x27mautic.email.form.plaintext.help\x27,
                    \x27class\x27                => \x27form-control\x27,
                    \x27rows\x27                 => \x2715\x27,
                    \x27data-token-callback\x27  => \x27email:getBuilderTokens\x27,
                    \x27data-token-activator\x27 => \x27{\x27,
                    \x27data-token-visual\x27    => \x27false\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$html = \$emailEntity->getCustomHtml();
        if (true === \$this->isDraftEnabled && \$emailEntity->hasDraft() && !empty(\$emailEntity->getDraft()->getHtml())) {
            \$html = \$emailEntity->getDraft()->getHtml();
        }
        \$builder->add(
            \x27customHtml\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.email.form.body\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27required\x27   => false,
                \x27attr\x27       => [
                    \x27tooltip\x27              => \x27mautic.email.form.body.help\x27,
                    \x27class\x27                => \x27form-control editor-builder-tokens builder-html editor-email\x27,
                    \x27data-token-callback\x27  => \x27email:getBuilderTokens\x27,
                    \x27data-token-activator\x27 => \x27{\x27,
                    \x27rows\x27                 => \x2715\x27,
                ],
                \x27data\x27 => \$html,
            ]
        );

        \$transformer = new IdToEntityModelTransformer(\$this->em, \\Mautic\\FormBundle\\Entity\\Form::class, \x27id\x27);
        \$builder->add(
            \$builder->create(
                \x27unsubscribeForm\x27,
                FormListType::class,
                [
                    \x27label\x27      => \x27mautic.email.form.unsubscribeform\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27            => \x27form-control\x27,
                        \x27tooltip\x27          => \x27mautic.email.form.unsubscribeform.tooltip\x27,
                        \x27data-placeholder\x27 => \$this->translator->trans(\x27mautic.core.form.chooseone\x27),
                    ],
                    \x27required\x27    => false,
                    \x27multiple\x27    => false,
                    \x27placeholder\x27 => \x27\x27,
                ]
            )
                ->addModelTransformer(\$transformer)
        );

        \$transformer = new IdToEntityModelTransformer(\$this->em, \\Mautic\\PageBundle\\Entity\\Page::class, \x27id\x27);
        \$builder->add(
            \$builder->create(
                \x27preferenceCenter\x27,
                PreferenceCenterListType::class,
                [
                    \x27label\x27      => \x27mautic.email.form.preference_center\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27            => \x27form-control\x27,
                        \x27tooltip\x27          => \x27mautic.email.form.preference_center.tooltip\x27,
                        \x27data-placeholder\x27 => \$this->translator->trans(\x27mautic.core.form.chooseone\x27),
                    ],
                    \x27required\x27    => false,
                    \x27multiple\x27    => false,
                    \x27placeholder\x27 => \x27\x27,
                ]
            )
                ->addModelTransformer(\$transformer)
        );

        \$transformer = new IdToEntityModelTransformer(\$this->em, Email::class);
        \$builder->add(
            \$builder->create(
                \x27variantParent\x27,
                HiddenType::class
            )->addModelTransformer(\$transformer)
        );

        \$builder->add(
            \$builder->create(
                \x27translationParent\x27,
                HiddenType::class
            )->addModelTransformer(\$transformer)
        );

        \$variantParent     = \$emailEntity->getVariantParent();
        \$translationParent = \$emailEntity->getTranslationParent();
        \$builder->add(
            \x27segmentTranslationParent\x27,
            EmailListType::class,
            [
                \x27label\x27      => \x27mautic.core.form.translation_parent\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.form.translation_parent.help\x27,
                ],
                \x27required\x27       => false,
                \x27multiple\x27       => false,
                \x27email_type\x27     => \x27list\x27,
                \x27placeholder\x27    => \x27mautic.core.form.translation_parent.empty\x27,
                \x27top_level\x27      => \x27translation\x27,
                \x27variant_parent\x27 => \$variantParent ? \$variantParent->getId() : null,
                \x27ignore_ids\x27     => [(int) \$emailEntity->getId()],
                \x27mapped\x27         => false,
                \x27data\x27           => \$translationParent ? \$translationParent->getId() : null,
            ]
        );

        \$builder->add(
            \x27templateTranslationParent\x27,
            EmailListType::class,
            [
                \x27label\x27      => \x27mautic.core.form.translation_parent\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.form.translation_parent.help\x27,
                ],
                \x27required\x27       => false,
                \x27multiple\x27       => false,
                \x27placeholder\x27    => \x27mautic.core.form.translation_parent.empty\x27,
                \x27top_level\x27      => \x27translation\x27,
                \x27variant_parent\x27 => \$variantParent ? \$variantParent->getId() : null,
                \x27email_type\x27     => \x27template\x27,
                \x27ignore_ids\x27     => [(int) \$emailEntity->getId()],
                \x27mapped\x27         => false,
                \x27data\x27           => \$translationParent ? \$translationParent->getId() : null,
            ]
        );

        \$variantSettingsModifier = function (FormEvent \$event, \$isVariant): void {
            if (\$isVariant) {
                \$event->getForm()->add(
                    \x27variantSettings\x27,
                    VariantType::class,
                    [
                        \x27label\x27 => false,
                    ]
                );
            }
        };

        // Building the form
        \$builder->addEventListener(
            FormEvents::PRE_SET_DATA,
            function (FormEvent \$event) use (\$variantSettingsModifier): void {
                \$variantSettingsModifier(
                    \$event,
                    \$event->getData()->getVariantParent()
                );
            }
        );

        // After submit
        \$builder->addEventListener(
            FormEvents::PRE_SUBMIT,
            function (FormEvent \$event) use (\$variantSettingsModifier): void {
                \$data = \$event->getData();
                \$variantSettingsModifier(
                    \$event,
                    !empty(\$data[\x27variantParent\x27])
                );

                \$emailType = \$data[\x27emailType\x27] ?? null;

                if (\x27list\x27 === \$emailType && isset(\$data[\x27segmentTranslationParent\x27])) {
                    \$data[\x27translationParent\x27] = \$data[\x27segmentTranslationParent\x27];
                } elseif (isset(\$data[\x27templateTranslationParent\x27])) {
                    \$data[\x27translationParent\x27] = \$data[\x27templateTranslationParent\x27];
                }

                \$event->setData(\$data);
            }
        );

        \$builder->add(
            \x27category\x27,
            CategoryListType::class,
            [
                \x27bundle\x27 => \x27email\x27,
            ]
        );

        \$transformer = new IdToEntityModelTransformer(\$this->em, \\Mautic\\LeadBundle\\Entity\\LeadList::class, \x27id\x27, true);
        \$builder->add(
            \$builder->create(
                \x27lists\x27,
                LeadListType::class,
                [
                    \x27label\x27      => \x27mautic.email.form.list\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27        => \x27form-control\x27,
                        \x27data-show-on\x27 => \x27{\"emailform_segmentTranslationParent\":[\"\"]}\x27,
                    ],
                    \x27multiple\x27 => true,
                    \x27expanded\x27 => false,
                    \x27required\x27 => true,
                ]
            )
                ->addModelTransformer(\$transformer)
        );

        \$builder->add(
            \$builder->create(
                \x27excludedLists\x27,
                LeadListType::class,
                [
                    \x27label\x27      => \x27mautic.email.form.excluded_list\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27 => \x27form-control\x27,
                    ],
                    \x27multiple\x27   => true,
                    \x27expanded\x27   => false,
                ]
            )
                ->addModelTransformer(\$transformer)
        );

        \$builder->add(
            \x27language\x27,
            LocaleType::class,
            [
                \x27label\x27      => \x27mautic.core.language\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control\x27,
                ],
                \x27required\x27 => true,
            ]
        );

        \$builder->add(\x27projects\x27, ProjectType::class);

        \$transformer = new IdToEntityModelTransformer(
            \$this->em,
            \\Mautic\\AssetBundle\\Entity\\Asset::class,
            \x27id\x27,
            true
        );
        \$builder->add(
            \$builder->create(
                \x27assetAttachments\x27,
                AssetListType::class,
                [
                    \x27label\x27      => \x27mautic.email.attachments\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27    => \x27form-control\x27,
                        \x27onchange\x27 => \x27Mautic.getTotalAttachmentSize();\x27,
                        \x27tooltip\x27  => \x27mautic.email.attachments.help\x27,
                    ],
                    \x27multiple\x27 => true,
                    \x27expanded\x27 => false,
                ]
            )
                ->addModelTransformer(\$transformer)
        );

        \$builder->add(\x27sessionId\x27, HiddenType::class);
        \$builder->add(\x27emailType\x27, HiddenType::class);

        \$extraButtons                      = [];
        \$extraButtons[\x27pre_extra_buttons\x27] = [
            [
                \x27name\x27  => \x27builder\x27,
                \x27label\x27 => \x27mautic.core.builder\x27,
                \x27attr\x27  => [
                    \x27class\x27   => \x27btn btn-tertiary btn-dnd btn-nospin text-interactive btn-builder\x27,
                    \x27icon\x27    => \x27ri-layout-line\x27,
                    \x27onclick\x27 => \"Mautic.launchBuilder(\x27{\$this->getBlockPrefix()}\x27, \x27email\x27);\",
                ],
            ],
        ];

        \$draftActionButtons = \$this->getDraftActionButtons(\$emailEntity);
        if (!empty(\$draftActionButtons)) {
            \$extraButtons[\x27post_extra_buttons\x27] = \$draftActionButtons;
        }
        \$builder->add(
            \x27buttons\x27,
            FormButtonsType::class,
            \$extraButtons
        );

        \$builder->add(
            \$builder->create(
                \x27preheaderText\x27,
                TextType::class,
                [
                    \x27label\x27      => \x27mautic.email.preheader_text\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27    => \x27form-control\x27,
                        \x27tooltip\x27  => \x27mautic.email.preheader_text.tooltip\x27,
                    ],
                    \x27required\x27    => false,
                ]
            )
        );

        \$builder->add(
            \$builder->create(
                \x27preheaderText\x27,
                TextType::class,
                [
                    \x27label\x27      => \x27mautic.email.preheader_text\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27    => \x27form-control\x27,
                        \x27tooltip\x27  => \x27mautic.email.preheader_text.tooltip\x27,
                    ],
                    \x27required\x27    => false,
                ]
            )
        );

        if (!empty(\$options[\x27update_select\x27])) {
            \$builder->add(
                \x27updateSelect\x27,
                HiddenType::class,
                [
                    \x27data\x27   => \$options[\x27update_select\x27],
                    \x27mapped\x27 => false,
                ]
            );
        }

        \$this->addDynamicContentField(\$builder);

        \$builder->add(\x27version\x27, HiddenType::class, [
            \x27mapped\x27 => false,
        ]);

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    /**
     * @return mixed[]
     */
    private function getDraftActionButtons(Email \$email): array
    {
        \$draftActionButtons = [];
        if (false === \$this->isDraftEnabled || empty(\$email->getId())) {
            return \$draftActionButtons;
        }

        if (\$email->hasDraft()) {
            \$draftActionButtons[] = [
                \x27name\x27  => \x27apply_draft\x27,
                \x27label\x27 => \x27mautic.core.applydraft\x27,
                \x27type\x27  => SubmitType::class,
                \x27attr\x27  => [
                    \x27class\x27   => \x27btn btn-primary btn-apply-draft\x27,
                    \x27icon\x27    => \x27fa fa-files-o text-success\x27,
                ],
            ];
            \$draftActionButtons[] = [
                \x27name\x27  => \x27discard_draft\x27,
                \x27label\x27 => \x27mautic.core.discarddraft\x27,
                \x27type\x27  => SubmitType::class,
                \x27attr\x27  => [
                    \x27class\x27   => \x27btn btn-primary btn-discard-draft\x27,
                    \x27icon\x27    => \x27fa fa-trash text-danger\x27,
                ],
            ];
        } else {
            \$draftActionButtons[] = [
                \x27name\x27  => \x27save_draft\x27,
                \x27label\x27 => \x27mautic.core.saveasdraft\x27,
                \x27type\x27  => SubmitType::class,
                \x27attr\x27  => [
                    \x27class\x27   => \x27btn btn-primary btn-save-draft\x27,
                    \x27icon\x27    => \x27fa fa-file text-success\x27,
                ],
            ];
        }

        return \$draftActionButtons;
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27data_class\x27 => Email::class,
            ]
        );

        \$resolver->setDefined([\x27update_select\x27]);
    }

    public function buildView(FormView \$view, FormInterface \$form, array \$options): void
    {
        \$stages       = \$this->stageModel->getRepository()->getSimpleList();
        \$stageChoices = [];

        foreach (\$stages as \$stage) {
            \$stageChoices[\$stage[\x27value\x27]] = \$stage[\x27label\x27];
        }

        \$view->vars[\x27countries\x27] = FormFieldHelper::getCountryChoices();
        \$view->vars[\x27regions\x27]   = FormFieldHelper::getRegionChoices();
        \$view->vars[\x27timezones\x27] = FormFieldHelper::getTimezonesChoices();
        \$view->vars[\x27locales\x27]   = FormFieldHelper::getLocaleChoices();
        \$view->vars[\x27stages\x27]    = \$stageChoices;
    }

    public function getBlockPrefix(): string
    {
        return \x27emailform\x27;
    }

    /**
     * The owner as mailer value will be taken from the email entity unless the email is new.
     * If so, it will choose the value from the global configuration as default.
     */
    private function getUseOwnerAsMailerOrDefaultValue(Email \$email): bool
    {
        return \$email->getId() ? ((bool) \$email->getUseOwnerAsMailer()) : \$this->getGlobalMailerIsOwner();
    }

    private function getGlobalMailerIsOwner(): bool
    {
        return (bool) \$this->coreParametersHelper->get(\x27mailer_is_owner\x27);
    }

    private function addDynamicContentField(FormBuilderInterface \$builder): void
    {
        \$builder->add(
            \x27dynamicContent\x27,
            CollectionType::class,
            [
                \x27entry_type\x27         => DynamicContentFilterType::class,
                \x27allow_add\x27          => true,
                \x27allow_delete\x27       => true,
                \x27label\x27              => false,
                \x27entry_options\x27      => [
                    \x27label\x27 => false,
                ],
            ]
        );

        \$builder->addEventListener(
            FormEvents::PRE_SUBMIT,
            function (FormEvent \$event): void {
                \$data = \$event->getData();
                /** @var Email \$entity */
                \$entity = \$event->getForm()->getData();

                if (empty(\$data[\x27dynamicContent\x27])) {
                    \$data[\x27dynamicContent\x27] = \$entity->getDefaultDynamicContent();
                    unset(\$data[\x27dynamicContent\x27][0][\x27filters\x27][\x27filter\x27]);
                }

                foreach (\$data[\x27dynamicContent\x27] as \$key => \$dc) {
                    if (empty(\$dc[\x27filters\x27])) {
                        \$data[\x27dynamicContent\x27][\$key][\x27filters\x27] = \$entity->getDefaultDynamicContent()[0][\x27filters\x27];
                    }
                }

                \$event->setData(\$data);
            }
        );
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
        return "@bundles/EmailBundle/Form/Type/EmailType.php";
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
        return new Source("", "@bundles/EmailBundle/Form/Type/EmailType.php", "/var/www/html/mautic/app/bundles/EmailBundle/Form/Type/EmailType.php");
    }
}
