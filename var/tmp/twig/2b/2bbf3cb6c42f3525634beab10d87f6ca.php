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

/* @bundles/DynamicContentBundle/Form/Type/DynamicContentType.php */
class __TwigTemplate_f76ba3be53385b264f0b6b21446956a4 extends Template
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

namespace Mautic\\DynamicContentBundle\\Form\\Type;

use DeviceDetector\\Parser\\Device\\AbstractDeviceParser as DeviceParser;
use DeviceDetector\\Parser\\OperatingSystem;
use Doctrine\\ORM\\EntityManager;
use Mautic\\CategoryBundle\\Form\\Type\\CategoryListType;
use Mautic\\CoreBundle\\Form\\DataTransformer\\IdToEntityModelTransformer;
use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\EventListener\\FormExitSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Mautic\\CoreBundle\\Form\\Type\\PublishDownDateType;
use Mautic\\CoreBundle\\Form\\Type\\PublishUpDateType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\DynamicContentBundle\\DynamicContent\\TypeList;
use Mautic\\DynamicContentBundle\\Entity\\DynamicContent;
use Mautic\\EmailBundle\\Form\\Type\\EmailUtmTagsType;
use Mautic\\LeadBundle\\Form\\DataTransformer\\FieldFilterTransformer;
use Mautic\\LeadBundle\\Helper\\FormFieldHelper;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Model\\ListModel;
use Mautic\\LeadBundle\\Segment\\RelativeDate;
use Mautic\\ProjectBundle\\Form\\Type\\ProjectType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\CollectionType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\LocaleType;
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
 * @extends AbstractType<DynamicContent>
 */
class DynamicContentType extends AbstractType
{
    /**
     * @var mixed[]
     */
    private array \$fieldChoices;

    /**
     * @var mixed[]
     */
    private array \$countryChoices;

    /**
     * @var mixed[]
     */
    private array \$regionChoices;

    private \$timezoneChoices;

    /**
     * @var mixed[]
     */
    private array \$localeChoices;

    /**
     * @var mixed[]
     */
    private array \$deviceTypesChoices;

    private \$deviceBrandsChoices;

    /**
     * @var mixed[]
     */
    private array \$deviceOsChoices;

    /**
     * @var array<string, string>
     */
    private array \$tagChoices = [];

    /**
     * @throws \\InvalidArgumentException
     */
    public function __construct(
        private EntityManager \$em,
        ListModel \$listModel,
        private TranslatorInterface \$translator,
        private LeadModel \$leadModel,
        private TypeList \$typeList,
        private RelativeDate \$relativeDate,
    ) {
        \$this->fieldChoices    = \$listModel->getChoiceFields();
        \$this->timezoneChoices = FormFieldHelper::getTimezonesChoices();
        \$this->countryChoices  = FormFieldHelper::getCountryChoices();
        \$this->regionChoices   = FormFieldHelper::getRegionChoices();
        \$this->localeChoices   = FormFieldHelper::getLocaleChoices();
        \$this->typeList        = \$typeList;

        \$this->filterFieldChoices();

        \$tags = \$leadModel->getTagList();
        foreach (\$tags as \$tag) {
            \$this->tagChoices[\$tag[\x27value\x27]] = \$tag[\x27label\x27];
        }

        \$this->deviceTypesChoices  = array_combine(DeviceParser::getAvailableDeviceTypeNames(), DeviceParser::getAvailableDeviceTypeNames());
        \$this->deviceBrandsChoices = DeviceParser::\$deviceBrands;
        \$this->deviceOsChoices     = array_combine(
            array_keys(OperatingSystem::getAvailableOperatingSystemFamilies()),
            array_keys(OperatingSystem::getAvailableOperatingSystemFamilies())
        );
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventSubscriber(new CleanFormSubscriber([\x27content\x27 => \x27html\x27]));
        \$builder->addEventSubscriber(new FormExitSubscriber(\x27dynamicContent.dynamicContent\x27, \$options));

        \$builder->add(
            \x27name\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.dynamicContent.form.internal.name\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
            ]
        );

        \$builder->add(
            \x27slotName\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.dynamicContent.send.slot_name\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.dynamicContent.send.slot_name.tooltip\x27,
                ],
            ]
        );

        \$builder->add(
            \x27description\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.dynamicContent.description\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [\x27class\x27 => \x27form-control\x27],
                \x27required\x27   => false,
            ]
        );

        \$builder->add(\x27type\x27, ChoiceType::class, [
            \x27label\x27   => \x27mautic.dynamicContent.type.label\x27,
            \x27choices\x27 => \$this->typeList->getChoices(),
            \x27attr\x27    => [
                \x27class\x27    => \x27form-control\x27,
                \x27onchange\x27 => \x27Mautic.toggleContentEditor()\x27,
            ],
        ]);

        \$builder->add(\x27isPublished\x27, YesNoButtonGroupType::class, [
            \x27label\x27 => \x27mautic.core.form.available\x27,
        ]);

        \$builder->add(
            \x27isCampaignBased\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.dwc.form.is_campaign_based\x27,
                \x27data\x27  => (bool) \$options[\x27data\x27]->isCampaignBased(),
                \x27attr\x27  => [
                    \x27tooltip\x27  => \x27mautic.dwc.form.is_campaign_based.tooltip\x27,
                    \x27onchange\x27 => \x27Mautic.toggleDwcFilters()\x27,
                ],
            ]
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
                \x27required\x27 => false,
            ]
        );

        \$builder->add(\x27publishUp\x27, PublishUpDateType::class);
        \$builder->add(\x27publishDown\x27, PublishDownDateType::class);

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
                \x27required\x27   => false,
            ]
        );

        \$transformer = new IdToEntityModelTransformer(\$this->em, DynamicContent::class);
        \$builder->add(
            \$builder->create(
                \x27translationParent\x27,
                DynamicContentListType::class,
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

        \$builder->add(
            \x27category\x27,
            CategoryListType::class,
            [\x27bundle\x27 => \x27dynamicContent\x27]
        );

        \$builder->add(\x27projects\x27, ProjectType::class);

        if (!empty(\$options[\x27update_select\x27])) {
            \$builder->add(
                \x27buttons\x27,
                FormButtonsType::class,
                [\x27apply_text\x27 => false]
            );

            \$builder->add(
                \x27updateSelect\x27,
                HiddenType::class,
                [
                    \x27data\x27   => \$options[\x27update_select\x27],
                    \x27mapped\x27 => false,
                ]
            );
        } else {
            \$builder->add(
                \x27buttons\x27,
                FormButtonsType::class
            );
        }

        \$filterModalTransformer = new FieldFilterTransformer(\$this->translator, \$this->relativeDate);
        \$builder->add(
            \$builder->create(
                \x27filters\x27,
                CollectionType::class,
                [
                    \x27entry_type\x27    => DwcEntryFiltersType::class,
                    \x27entry_options\x27 => [
                        \x27countries\x27    => \$this->countryChoices,
                        \x27regions\x27      => \$this->regionChoices,
                        \x27timezones\x27    => \$this->timezoneChoices,
                        \x27locales\x27      => \$this->localeChoices,
                        \x27fields\x27       => \$this->fieldChoices,
                        \x27deviceTypes\x27  => \$this->deviceTypesChoices,
                        \x27deviceBrands\x27 => \$this->deviceBrandsChoices,
                        \x27deviceOs\x27     => \$this->deviceOsChoices,
                        \x27tags\x27         => \$this->tagChoices,
                    ],
                    \x27error_bubbling\x27 => false,
                    \x27mapped\x27         => true,
                    \x27allow_add\x27      => true,
                    \x27allow_delete\x27   => true,
                ]
            )->addModelTransformer(\$filterModalTransformer)
        );

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }

        \$builder->addEventListener(
            FormEvents::PRE_SUBMIT,
            function (FormEvent \$event): void {
                // delete default prototype values
                \$data = \$event->getData();
                unset(\$data[\x27filters\x27][\x27__name__\x27]);
                \$event->setData(\$data);
            }
        );

        \$builder->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent \$event) {
            /** @var DynamicContent|null \$dynamicContent */
            \$dynamicContent = \$event->getData();
            \$this->addContentField(\$event->getForm(), \$dynamicContent?->getType());
        });

        \$builder->get(\x27type\x27)->addEventListener(FormEvents::POST_SUBMIT, function (FormEvent \$event) {
            \$form = \$event->getForm();
            \$this->addContentField(\$form->getParent(), \$form->getData());
        });
    }

    /**
     * @throws \\Symfony\\Component\\OptionsResolver\\Exception\\AccessException
     */
    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([
            \x27data_class\x27     => DynamicContent::class,
            \x27label\x27          => false,
            \x27error_bubbling\x27 => false,
        ]);

        \$resolver->setDefined([\x27update_select\x27]);
    }

    public function buildView(FormView \$view, FormInterface \$form, array \$options): void
    {
        \$view->vars[\x27fields\x27]       = \$this->fieldChoices;
        \$view->vars[\x27countries\x27]    = \$this->countryChoices;
        \$view->vars[\x27regions\x27]      = \$this->regionChoices;
        \$view->vars[\x27timezones\x27]    = \$this->timezoneChoices;
        \$view->vars[\x27deviceTypes\x27]  = \$this->deviceTypesChoices;
        \$view->vars[\x27deviceBrands\x27] = \$this->deviceBrandsChoices;
        \$view->vars[\x27deviceOs\x27]     = \$this->deviceOsChoices;
        \$view->vars[\x27tags\x27]         = \$this->tagChoices;
        \$view->vars[\x27locales\x27]      = \$this->localeChoices;
    }

    private function filterFieldChoices(): void
    {
        unset(\$this->fieldChoices[\x27company\x27]);

        \$customFields = \$this->leadModel->getRepository()->getCustomFieldList(\x27lead\x27);

        \$this->fieldChoices[\x27lead\x27] = array_filter(
            \$this->fieldChoices[\x27lead\x27],
            fn (\$key): bool => in_array(
                \$key,
                array_merge(
                    array_keys(\$customFields[0]),
                    [\x27date_added\x27, \x27date_modified\x27, \x27device_brand\x27, \x27device_model\x27, \x27device_os\x27, \x27device_type\x27, \x27tags\x27, \x27leadlist\x27]
                ),
                true
            ),
            ARRAY_FILTER_USE_KEY
        );
    }

    /**
     * @param FormInterface<FormInterface> \$form
     */
    private function addContentField(FormInterface \$form, ?string \$type): void
    {
        \$enableEditor = TypeList::HTML === \$type;
        \$editorClass  = \x27editor editor-advanced editor-builder-tokens\x27;

        \$form->add(\x27content\x27, TextareaType::class, [
            \x27label\x27      => \x27mautic.dynamicContent.form.content\x27,
            \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
            \x27attr\x27       => [
                \x27tooltip\x27              => \x27mautic.dynamicContent.form.content.help\x27,
                \x27class\x27                => \x27form-control\x27.(\$enableEditor ? \x27 \x27.\$editorClass : \x27\x27),
                \x27rows\x27                 => 15,
                \x27data-editor-enable\x27   => \$enableEditor,
                \x27data-editor-class\x27    => \$editorClass,
                \x27data-token-callback\x27  => \x27email:getBuilderTokens\x27,
                \x27data-token-activator\x27 => \x27{\x27,
                \x27allow-full-html\x27      => true,
            ],
            \x27required\x27 => false,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return \x27dwc\x27;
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
        return "@bundles/DynamicContentBundle/Form/Type/DynamicContentType.php";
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
        return new Source("", "@bundles/DynamicContentBundle/Form/Type/DynamicContentType.php", "/var/www/html/mautic/app/bundles/DynamicContentBundle/Form/Type/DynamicContentType.php");
    }
}
