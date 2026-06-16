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

/* @bundles/PageBundle/Form/Type/PageType.php */
class __TwigTemplate_7ca9623666de444ba278ab481afbf5fb extends Template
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

namespace Mautic\\PageBundle\\Form\\Type;

use Doctrine\\ORM\\EntityManager;
use Mautic\\CategoryBundle\\Form\\Type\\CategoryListType;
use Mautic\\CoreBundle\\Form\\DataTransformer\\IdToEntityModelTransformer;
use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\EventListener\\FormExitSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\PublishDownDateType;
use Mautic\\CoreBundle\\Form\\Type\\PublishUpDateType;
use Mautic\\CoreBundle\\Form\\Type\\ThemeListType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\CoreBundle\\Helper\\ThemeHelperInterface;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\PageBundle\\Entity\\Page;
use Mautic\\PageBundle\\Helper\\PageConfigInterface;
use Mautic\\PageBundle\\Model\\PageModel;
use Mautic\\ProjectBundle\\Form\\Type\\ProjectType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\LocaleType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\SubmitType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\UrlType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<Page>
 */
class PageType extends AbstractType
{
    private ?\\Mautic\\UserBundle\\Entity\\User \$user;

    /**
     * @var bool
     */
    private \$canViewOther = false;

    public function __construct(
        private EntityManager \$em,
        private PageModel \$model,
        CorePermissions \$corePermissions,
        UserHelper \$userHelper,
        private ThemeHelperInterface \$themeHelper,
        private PageConfigInterface \$pageConfig,
    ) {
        \$this->canViewOther = \$corePermissions->isGranted(\x27page:pages:viewother\x27);
        \$this->user         = \$userHelper->getUser();
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventSubscriber(new CleanFormSubscriber([\x27content\x27 => \x27html\x27, \x27customHtml\x27 => \x27html\x27, \x27redirectUrl\x27 => \x27url\x27, \x27headScript\x27 => \x27html\x27, \x27footerScript\x27 => \x27html\x27]));
        \$builder->addEventSubscriber(new FormExitSubscriber(\x27page.page\x27, \$options));

        \$builder->add(
            \x27title\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.title\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
            ]
        );

        \$html = \$options[\x27data\x27]->getCustomHtml();
        if (\$this->pageConfig->isDraftEnabled() && !empty(\$options[\x27data\x27]->getId()) && \$options[\x27data\x27]->hasDraft() && !empty(\$options[\x27data\x27]->getDraft()->getHtml())) {
            \$html = \$options[\x27data\x27]->getDraft()->getHtml();
        }
        \$builder->add(
            \x27customHtml\x27,
            TextareaType::class,
            [
                \x27label\x27    => \x27mautic.page.form.customhtml\x27,
                \x27required\x27 => false,
                \x27attr\x27     => [
                    \x27tooltip\x27              => \x27mautic.page.form.customhtml.help\x27,
                    \x27class\x27                => \x27form-control editor-builder-tokens builder-html\x27,
                    \x27data-token-callback\x27  => \x27page:getBuilderTokens\x27,
                    \x27data-token-activator\x27 => \x27{\x27,
                    \x27rows\x27                 => \x2725\x27,
                ],
                \x27data\x27     => \$html,
            ]
        );

        \$template = \$options[\x27data\x27]->getTemplate() ?? \x27blank\x27;
        // If theme does not exist, set empty
        \$template = \$this->themeHelper->getCurrentTheme(\$template, \x27page\x27);
        if (\$this->pageConfig->isDraftEnabled() && !empty(\$options[\x27data\x27]->getId()) && \$options[\x27data\x27]->hasDraft() && !empty(\$options[\x27data\x27]->getDraft()->getTemplate())) {
            \$template = \$options[\x27data\x27]->getDraft()->getTemplate();
        }
        \$builder->add(
            \x27template\x27,
            ThemeListType::class,
            [
                \x27feature\x27 => \x27page\x27,
                \x27attr\x27    => [
                    \x27class\x27   => \x27form-control not-chosen hidden\x27,
                    \x27tooltip\x27 => \x27mautic.page.form.template.help\x27,
                ],
                \x27placeholder\x27 => \x27mautic.core.none\x27,
                \x27data\x27        => \$template,
            ]
        );

        \$builder->add(\x27isPublished\x27, YesNoButtonGroupType::class, [
            \x27label\x27 => \x27mautic.core.form.available\x27,
        ]);

        \$builder->add(
            \x27isPreferenceCenter\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.page.form.preference_center\x27,
                \x27data\x27  => \$options[\x27data\x27]->isPreferenceCenter() ?: false,
                \x27attr\x27  => [
                    \x27tooltip\x27 => \x27mautic.page.form.preference_center.tooltip\x27,
                ],
            ]
        );

        \$builder->add(
            \x27noIndex\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.page.config.no_index\x27,
                \x27data\x27  => \$options[\x27data\x27]->getNoIndex() ?: false,
            ]
        );

        \$builder->add(\x27publishUp\x27, PublishUpDateType::class);
        \$builder->add(\x27publishDown\x27, PublishDownDateType::class);
        \$builder->add(\x27sessionId\x27, HiddenType::class);

        // Custom field for redirect URL
        \$this->model->getRepository()->setCurrentUser(\$this->user);

        \$redirectUrlDataOptions = \x27\x27;
        \$pages                  = \$this->model->getRepository()->getPageList(\x27\x27, 0, 0, \$this->canViewOther, \x27variant\x27, [\$options[\x27data\x27]->getId()]);
        foreach (\$pages as \$page) {
            \$redirectUrlDataOptions .= \"|{\$page[\x27alias\x27]}\";
        }

        \$transformer = new IdToEntityModelTransformer(\$this->em, Page::class);
        \$builder->add(
            \$builder->create(
                \x27variantParent\x27,
                HiddenType::class
            )->addModelTransformer(\$transformer)
        );

        \$builder->add(
            \$builder->create(
                \x27translationParent\x27,
                PageListType::class,
                [
                    \x27label\x27      => \x27mautic.core.form.translation_parent\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.core.form.translation_parent.help\x27,
                    ],
                    \x27required\x27    => false,
                    \x27multiple\x27    => false,
                    \x27placeholder\x27 => \x27mautic.core.form.translation_parent.empty\x27,
                    \x27top_level\x27   => \x27translation\x27,
                    \x27ignore_ids\x27  => [(int) \$options[\x27data\x27]->getId()],
                ]
            )->addModelTransformer(\$transformer)
        );

        \$formModifier = function (FormInterface \$form, \$isVariant): void {
            if (\$isVariant) {
                \$form->add(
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
            function (FormEvent \$event) use (\$formModifier): void {
                \$formModifier(
                    \$event->getForm(),
                    \$event->getData()->getVariantParent()
                );
            }
        );

        // After submit
        \$builder->addEventListener(
            FormEvents::PRE_SUBMIT,
            function (FormEvent \$event) use (\$formModifier): void {
                \$data = \$event->getData();
                if (isset(\$data[\x27variantParent\x27])) {
                    \$formModifier(
                        \$event->getForm(),
                        \$data[\x27variantParent\x27]
                    );
                }
            }
        );

        \$builder->add(
            \x27metaDescription\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.page.form.metadescription\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27, \x27maxlength\x27 => 160],
                \x27required\x27   => false,
            ]
        );

        \$builder->add(
            \x27headScript\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.page.form.headscript\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27rows\x27    => \x278\x27,
                    \x27tooltip\x27 => \x27mautic.page.form.script.help\x27,
                ],
                \x27required\x27   => false,
            ]
        );

        \$builder->add(
            \x27footerScript\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.page.form.footerscript\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27rows\x27    => \x278\x27,
                    \x27tooltip\x27 => \x27mautic.page.form.script.help\x27,
                ],
                \x27required\x27   => false,
            ]
        );

        \$builder->add(
            \x27redirectType\x27,
            RedirectListType::class,
            [
                \x27feature\x27 => \x27page\x27,
                \x27attr\x27    => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.page.form.redirecttype.help\x27,
                ],
                \x27placeholder\x27 => \x27mautic.page.form.redirecttype.none\x27,
            ]
        );

        \$builder->add(
            \x27redirectUrl\x27,
            UrlType::class,
            [
                \x27required\x27   => true,
                \x27label\x27      => \x27mautic.page.form.redirecturl\x27,
                \x27label_attr\x27 => [
                    \x27class\x27 => \x27control-label\x27,
                ],
                \x27attr\x27 => [
                    \x27class\x27        => \x27form-control\x27,
                    \x27maxlength\x27    => 200,
                    \x27tooltip\x27      => \x27mautic.page.form.redirecturl.help\x27,
                    \x27data-hide-on\x27 => \x27{\"page_redirectType\":\"\"}\x27,
                    \x27data-toggle\x27  => \x27field-lookup\x27,
                    \x27data-action\x27  => \x27page:fieldList\x27,
                    \x27data-target\x27  => \x27redirectUrl\x27,
                    \x27data-options\x27 => \$redirectUrlDataOptions,
                ],
                \x27default_protocol\x27 => null,
            ]
        );

        \$builder->add(
            \x27alias\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.alias\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.page.help.alias\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        // add category
        \$builder->add(
            \x27category\x27,
            CategoryListType::class,
            [
                \x27bundle\x27 => \x27page\x27,
            ]
        );

        \$builder->add(\x27projects\x27, ProjectType::class);

        \$builder->add(
            \x27language\x27,
            LocaleType::class,
            [
                \x27label\x27      => \x27mautic.core.language\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.page.form.language.help\x27,
                ],
                \x27required\x27   => true,
            ]
        );

        \$builder->add(\x27version\x27, HiddenType::class, [
            \x27mapped\x27 => false,
        ]);

        \$extraButtons[\x27pre_extra_buttons\x27] = [
            [
                \x27name\x27  => \x27builder\x27,
                \x27label\x27 => \x27mautic.core.builder\x27,
                \x27attr\x27  => [
                    \x27class\x27   => \x27btn btn-tertiary btn-dnd btn-nospin btn-builder text-interactive\x27,
                    \x27icon\x27    => \x27ri-layout-line\x27,
                    \x27onclick\x27 => \"Mautic.launchBuilder(\x27page\x27);\",
                ],
            ],
        ];

        \$draftActionButtons = \$this->getDraftActionButtons(\$options[\x27data\x27]);
        if (!empty(\$draftActionButtons)) {
            \$extraButtons[\x27post_extra_buttons\x27] = \$draftActionButtons;
        }
        \$builder->add(\x27buttons\x27,
            FormButtonsType::class,
            \$extraButtons
        );

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    /**
     * @return array<mixed>
     */
    private function getDraftActionButtons(Page \$page): array
    {
        \$draftActionButtons = [];
        if (!\$this->pageConfig->isDraftEnabled() || empty(\$page->getId())) {
            return \$draftActionButtons;
        }

        if (\$page->hasDraft()) {
            \$draftActionButtons[] = [
                \x27name\x27  => \x27apply_draft\x27,
                \x27label\x27 => \x27mautic.core.applydraft\x27,
                \x27type\x27  => SubmitType::class,
                \x27attr\x27  => [
                    \x27class\x27   => \x27btn btn-primary btn-apply-draft btn-copy\x27,
                    \x27icon\x27    => \x27fa fa-files-o text-success\x27,
                ],
            ];
            \$draftActionButtons[] = [
                \x27name\x27  => \x27discard_draft\x27,
                \x27label\x27 => \x27mautic.core.discarddraft\x27,
                \x27type\x27  => SubmitType::class,
                \x27attr\x27  => [
                    \x27class\x27   => \x27btn btn-primary btn-apply-draft btn-copy\x27,
                    \x27icon\x27    => \x27fa fa-trash text-danger\x27,
                ],
            ];
        } else {
            \$draftActionButtons[] = [
                \x27name\x27  => \x27save_draft\x27,
                \x27label\x27 => \x27mautic.core.saveasdraft\x27,
                \x27type\x27  => SubmitType::class,
                \x27attr\x27  => [
                    \x27class\x27   => \x27btn btn-primary btn-default text-primary btn-save-draft\x27,
                    \x27icon\x27    => \x27fa fa-file text-success\x27,
                ],
            ];
        }

        return \$draftActionButtons;
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([
            \x27data_class\x27 => Page::class,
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
        return "@bundles/PageBundle/Form/Type/PageType.php";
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
        return new Source("", "@bundles/PageBundle/Form/Type/PageType.php", "/var/www/html/mautic/app/bundles/PageBundle/Form/Type/PageType.php");
    }
}
