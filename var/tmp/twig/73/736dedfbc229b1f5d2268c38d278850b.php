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

/* @bundles/LeadBundle/EventListener/TypeOperatorSubscriber.php */
class __TwigTemplate_5ba57dedd22eafbc6afb362374bf8768 extends Template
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

declare(strict_types=1);

namespace Mautic\\LeadBundle\\EventListener;

use DeviceDetector\\Parser\\Device\\AbstractDeviceParser as DeviceParser;
use DeviceDetector\\Parser\\OperatingSystem;
use Mautic\\AssetBundle\\Model\\AssetModel;
use Mautic\\CampaignBundle\\Model\\CampaignModel;
use Mautic\\CategoryBundle\\Model\\CategoryModel;
use Mautic\\CoreBundle\\Form\\Type\\AlertType;
use Mautic\\EmailBundle\\Model\\EmailModel;
use Mautic\\LeadBundle\\Entity\\OperatorListTrait;
use Mautic\\LeadBundle\\Event\\FormAdjustmentEvent;
use Mautic\\LeadBundle\\Event\\ListFieldChoicesEvent;
use Mautic\\LeadBundle\\Event\\TypeOperatorsEvent;
use Mautic\\LeadBundle\\Form\\Type\\GlobalCategoryType;
use Mautic\\LeadBundle\\Form\\Validator\\Constraints\\DbRegex;
use Mautic\\LeadBundle\\Helper\\FormFieldHelper;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Model\\ListModel;
use Mautic\\LeadBundle\\Segment\\OperatorOptions;
use Mautic\\StageBundle\\Model\\StageModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

final class TypeOperatorSubscriber implements EventSubscriberInterface
{
    use OperatorListTrait;

    private const EMAIL_ALIAS = \x27email\x27;

    public function __construct(
        private LeadModel \$leadModel,
        private ListModel \$listModel,
        private CampaignModel \$campaignModel,
        private EmailModel \$emailModel,
        private StageModel \$stageModel,
        private CategoryModel \$categoryModel,
        private AssetModel \$assetModel,
        private TranslatorInterface \$translator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::COLLECT_OPERATORS_FOR_FIELD_TYPE           => [\x27onTypeOperatorsCollect\x27, 0],
            LeadEvents::COLLECT_FILTER_CHOICES_FOR_LIST_FIELD_TYPE => [\x27onTypeListCollect\x27, 0],
            LeadEvents::ADJUST_FILTER_FORM_TYPE_FOR_FIELD          => [
                [\x27onSegmentFilterFormHandleTags\x27, 1000],
                [\x27onSegmentFilterFormHandleLookupId\x27, 800],
                [\x27onSegmentFilterFormHandleLookup\x27, 600],
                [\x27onSegmentFilterFormHandleGlobalCategory\x27, 400],
                [\x27onSegmentFilterFormHandleSelect\x27, 200],
                [\x27onSegmentFilterFormHandleDefault\x27, 0],
            ],
        ];
    }

    public function onTypeOperatorsCollect(TypeOperatorsEvent \$event): void
    {
        // Subscribe basic field types.
        foreach (\$this->typeOperators as \$typeName => \$operatorOptions) {
            \$event->setOperatorsForFieldType(\$typeName, \$operatorOptions);
        }

        // Subscribe aliases
        \$event->setOperatorsForFieldType(\x27boolean\x27, \$this->typeOperators[\x27bool\x27]);
        \$event->setOperatorsForFieldType(\x27datetime\x27, \$this->typeOperators[\x27date\x27]);

        foreach ([\x27country\x27, \x27timezone\x27, \x27region\x27, \x27locale\x27] as \$selectAlias) {
            \$event->setOperatorsForFieldType(\$selectAlias, \$this->typeOperators[\x27select\x27]);
        }

        foreach ([\x27lookup\x27, \x27text\x27, \x27email\x27, \x27url\x27, \x27tel\x27] as \$textAlias) {
            \$event->setOperatorsForFieldType(\$textAlias, \$this->typeOperators[\x27text\x27]);
        }
    }

    public function onTypeListCollect(ListFieldChoicesEvent \$event): void
    {
        \$event->setChoicesForFieldType(
            \x27boolean\x27,
            [
                \$this->translator->trans(\x27mautic.core.form.no\x27)  => 0,
                \$this->translator->trans(\x27mautic.core.form.yes\x27) => 1,
            ]
        );

        \$emails = \$this->emailModel->getLookupResults(\x27email\x27, \x27\x27, 0, 0, [\x27name_is_key\x27 => true]);

        \$event->setChoicesForFieldAlias(\x27lead_asset_download\x27, \$this->getAssetChoices(\$event->getSearchTerm()));
        \$event->setChoicesForFieldAlias(\x27campaign\x27, \$this->getCampaignChoices());
        \$event->setChoicesForFieldAlias(\x27leadlist\x27, \$this->getSegmentChoices());
        \$event->setChoicesForFieldAlias(\x27tags\x27, \$this->getTagChoices());
        \$event->setChoicesForFieldAlias(\x27stage\x27, \$this->getStageChoices());
        \$event->setChoicesForFieldAlias(\x27globalcategory\x27, \$this->getCategoryChoices());
        \$event->setChoicesForFieldAlias(\x27lead_email_received\x27, \$emails);
        \$event->setChoicesForFieldAlias(\x27lead_email_sent\x27, \$emails);
        \$event->setChoicesForFieldAlias(\x27device_type\x27, array_combine(DeviceParser::getAvailableDeviceTypeNames(), DeviceParser::getAvailableDeviceTypeNames()));
        \$event->setChoicesForFieldAlias(\x27device_brand\x27, array_flip(DeviceParser::\$deviceBrands));
        \$event->setChoicesForFieldAlias(\x27device_os\x27, array_combine(array_keys(OperatingSystem::getAvailableOperatingSystemFamilies()), array_keys(OperatingSystem::getAvailableOperatingSystemFamilies())));
        \$event->setChoicesForFieldType(\x27country\x27, FormFieldHelper::getCountryChoices());
        \$event->setChoicesForFieldType(\x27locale\x27, FormFieldHelper::getLocaleChoices());
        \$event->setChoicesForFieldType(\x27region\x27, FormFieldHelper::getRegionChoices());
        \$event->setChoicesForFieldType(\x27timezone\x27, FormFieldHelper::getTimezonesChoices());
    }

    public function onSegmentFilterFormHandleTags(FormAdjustmentEvent \$event): void
    {
        if (\x27tags\x27 !== \$event->getFieldAlias()) {
            return;
        }

        \$form = \$event->getForm();

        \$form->add(
            \x27filter\x27,
            ChoiceType::class,
            [
                \x27label\x27                     => false,
                \x27data\x27                      => \$form->getData()[\x27filter\x27] ?? [],
                \x27choices\x27                   => FormFieldHelper::parseList(\$event->getFieldChoices()),
                \x27multiple\x27                  => true,
                \x27choice_translation_domain\x27 => false,
                \x27disabled\x27                  => \$event->filterShouldBeDisabled(),
                \x27constraints\x27               => \$event->filterShouldBeDisabled() ? [] : [new NotBlank([\x27message\x27 => \x27mautic.core.value.required\x27])],
                \x27attr\x27                      => [
                    \x27class\x27                => \x27form-control\x27,
                    \x27data-placeholder\x27     => \$this->translator->trans(\x27mautic.lead.tags.select_or_create\x27),
                    \x27data-no-results-text\x27 => \$this->translator->trans(\x27mautic.lead.tags.enter_to_create\x27),
                    \x27data-allow-add\x27       => true,
                    \x27onchange\x27             => \x27Mautic.createLeadTag(this)\x27,
                ],
            ]
        );
        \$event->stopPropagation();
    }

    /**
     * For fields where users search by label but we need the ID. Example: owner.
     */
    public function onSegmentFilterFormHandleLookupId(FormAdjustmentEvent \$event): void
    {
        if (!\$event->fieldTypeIsOneOf(\x27lookup_id\x27) || !\$event->operatorIsOneOf(OperatorOptions::EQUAL_TO, OperatorOptions::NOT_EQUAL_TO)) {
            return;
        }

        \$form        = \$event->getForm();
        \$properties  = \$event->getFieldDetails()[\x27properties\x27] ?? [];
        \$displayAttr = [
            \x27class\x27               => \x27form-control\x27,
            \x27data-field-callback\x27 => \$properties[\x27callback\x27] ?? \x27activateSegmentFilterTypeahead\x27,
            \x27data-target\x27         => \$event->getFieldAlias(),
            \x27placeholder\x27         => \$this->translator->trans(
                \x27mautic.lead.list.form.startTyping\x27
            ),
            \x27data-no-record-message\x27=> \$this->translator->trans(
                \x27mautic.core.form.nomatches\x27
            ),
        ];

        if (isset(\$properties[\x27data-action\x27])) {
            \$displayAttr[\x27data-action\x27] = \$properties[\x27data-action\x27];
        }

        // This field will hold the label of the lookup item.
        \$form->add(
            \x27display\x27,
            TextType::class,
            [
                \x27label\x27       => false,
                \x27required\x27    => true,
                \x27data\x27        => \$form->getData()[\x27display\x27] ?? \x27\x27,
                \x27attr\x27        => \$displayAttr,
                \x27constraints\x27 => [
                    new NotBlank(
                        [\x27message\x27 => \x27mautic.core.value.required\x27]
                    ),
                ],
            ]
        );

        // This field will hold the ID of the lookup item.
        \$form->add(
            \x27filter\x27,
            HiddenType::class,
            [
                \x27label\x27       => false,
                \x27required\x27    => true,
                \x27data\x27        => \$form->getData()[\x27filter\x27] ?? \x27\x27,
                \x27attr\x27        => [\x27class\x27 => \x27form-control\x27],
                \x27disabled\x27    => \$event->filterShouldBeDisabled(),
                \x27constraints\x27 => [
                    new NotBlank(
                        [\x27message\x27 => \x27mautic.core.value.required\x27]
                    ),
                ],
            ]
        );
        \$event->stopPropagation();
    }

    public function onSegmentFilterFormHandleLookup(FormAdjustmentEvent \$event): void
    {
        if (!\$event->fieldTypeIsOneOf(\x27lookup\x27)) {
            return;
        }

        \$form = \$event->getForm();

        \$form->add(
            \x27filter\x27,
            TextType::class,
            [
                \x27label\x27    => false,
                \x27disabled\x27 => \$event->filterShouldBeDisabled(),
                \x27data\x27     => \$form->getData()[\x27filter\x27] ?? \x27\x27,
                \x27attr\x27     => [
                    \x27class\x27        => \x27form-control\x27,
                    \x27data-toggle\x27  => \x27field-lookup\x27,
                    \x27data-options\x27 => \$event->getFieldChoices(),
                    \x27data-target\x27  => \$event->getFieldAlias(),
                    \x27data-action\x27  => \x27lead:fieldList\x27,
                    \x27placeholder\x27  => \$this->translator->trans(\x27mautic.lead.list.form.filtervalue\x27),
                ],
            ]
        );

        \$event->stopPropagation();
    }

    public function onSegmentFilterFormHandleGlobalCategory(FormAdjustmentEvent \$event): void
    {
        if (!\$event->fieldTypeIsOneOf(\x27globalcategory\x27)) {
            return;
        }

        \$form = \$event->getForm();

        // This field will hold the label of the lookup item.
        \$form->add(
            \x27filter\x27,
            GlobalCategoryType::class,
            [
                \x27label\x27       => false,
                \x27multiple\x27    => true,
                \x27required\x27    => \$event->filterShouldBeRequired(),
                \x27disabled\x27    => \$event->filterShouldBeDisabled(),
                \x27constraints\x27 => \$event->filterShouldBeRequired() ? [
                    new NotBlank(
                        [\x27message\x27 => \$this->translator->trans(\x27mautic.core.value.required\x27)]
                    ),
                ] : [],
            ]
        );

        \$event->stopPropagation();
    }

    public function onSegmentFilterFormHandleSelect(FormAdjustmentEvent \$event): void
    {
        \$form       = \$event->getForm();
        \$data       = \$form->getData();
        \$multiple   = \$event->operatorIsOneOf(
            OperatorOptions::INCLUDING_ANY,
            OperatorOptions::EXCLUDING_ANY,
            OperatorOptions::INCLUDING_ALL,
            OperatorOptions::EXCLUDING_ALL,
        )
            || \$event->fieldTypeIsOneOf(\x27multiselect\x27);
        \$mustBeText = \$event->operatorIsOneOf(OperatorOptions::REGEXP, OperatorOptions::NOT_REGEXP, OperatorOptions::STARTS_WITH, OperatorOptions::ENDS_WITH, OperatorOptions::CONTAINS, OperatorOptions::LIKE, OperatorOptions::NOT_LIKE);
        \$isSelect   = \$event->fieldTypeIsOneOf(\x27select\x27, \x27multiselect\x27, \x27boolean\x27, \x27country\x27, \x27locale\x27, \x27region\x27, \x27timezone\x27, \x27leadlist\x27, \x27campaign\x27, \x27device_type\x27, \x27device_brand\x27, \x27device_os\x27, \x27stage\x27, \x27globalcategory\x27, \x27assets\x27, \x27lead_email_received\x27);

        if (!\$mustBeText && \$isSelect) {
            \$filter = \$data[\x27filter\x27] ?? \x27\x27;

            // Conversion between select and multiselect values.
            if (\$multiple) {
                if (!isset(\$data[\x27filter\x27])) {
                    \$filter = [];
                } elseif (!is_array(\$data[\x27filter\x27])) {
                    \$filter = [\$data[\x27filter\x27]];
                }
            }

            \$form->add(
                \x27filter\x27,
                ChoiceType::class,
                [
                    \x27label\x27                     => false,
                    \x27attr\x27                      => [\x27class\x27 => \x27form-control\x27],
                    \x27data\x27                      => \$filter,
                    \x27choices\x27                   => \$event->getFieldChoices(),
                    \x27multiple\x27                  => \$multiple,
                    \x27choice_translation_domain\x27 => false,
                    \x27disabled\x27                  => \$event->filterShouldBeDisabled(),
                    \x27constraints\x27               => \$event->filterShouldBeDisabled() ? [] : [new NotBlank([\x27message\x27 => \x27mautic.core.value.required\x27])],
                ]
            );
            \$event->stopPropagation();
        }
    }

    public function onSegmentFilterFormHandleDefault(FormAdjustmentEvent \$event): void
    {
        \$form        = \$event->getForm();
        \$constraints = [];

        if (in_array(\$event->getOperator(), [OperatorOptions::REGEXP, OperatorOptions::NOT_REGEXP], true)) {
            \$constraints[] = new DbRegex();
        }

        \$form->add(
            \x27filter\x27,
            TextType::class,
            [
                \x27label\x27       => false,
                \x27attr\x27        => [\x27class\x27 => \x27form-control\x27],
                \x27disabled\x27    => \$event->filterShouldBeDisabled(),
                \x27data\x27        => \$form->getData()[\x27filter\x27] ?? \x27\x27,
                \x27constraints\x27 => \$constraints,
            ]
        );
        \$this->showOperatorsBasedAlertMessages(\$event);
        \$event->stopPropagation();
    }

    private function showOperatorsBasedAlertMessages(FormAdjustmentEvent \$event): void
    {
        switch (\$event->getOperator()) {
            case OperatorOptions::REGEXP:
            case OperatorOptions::NOT_REGEXP:
                \$alertText = \$this->translator->trans(\x27mautic.lead_list.filter.alert.regexp\x27);
                break;
            case OperatorOptions::ENDS_WITH:
                \$alertText = \$this->translator->trans(\x27mautic.lead_list.filter.alert.endwith\x27);
                break;
            case OperatorOptions::CONTAINS:
                \$alertText = \$this->translator->trans(\x27mautic.lead_list.filter.alert.contain\x27);
                break;
            case OperatorOptions::LIKE:
            case OperatorOptions::NOT_LIKE:
                \$alertText = \$this->translator->trans(\x27mautic.lead_list.filter.alert.like\x27);
                break;
            default:
                return;
        }

        if (self::EMAIL_ALIAS === \$event->getFieldAlias()) {
            \$alertText .= \x27 \x27.\$this->translator->trans(\x27mautic.lead_list.filter.alert.email\x27);
        }

        \$event->getForm()->add(\x27alert\x27, AlertType::class, [
            \x27message\x27      => \$alertText,
            \x27message_type\x27 => \x27warning\x27,
        ]);
    }

    /**
     * @return mixed[]
     */
    private function getCampaignChoices(): array
    {
        return \$this->makeChoices(\$this->campaignModel->getPublishedCampaigns(true), \x27name\x27, \x27id\x27);
    }

    /**
     * @return mixed[]
     */
    private function getSegmentChoices(): array
    {
        return \$this->makeChoices(\$this->listModel->getUserLists(), \x27name\x27, \x27id\x27);
    }

    /**
     * @return mixed[]
     */
    private function getTagChoices(): array
    {
        return \$this->makeChoices(\$this->leadModel->getTagList(), \x27label\x27, \x27value\x27);
    }

    /**
     * @return mixed[]
     */
    private function getStageChoices(): array
    {
        return \$this->makeChoices(\$this->stageModel->getRepository()->getSimpleList(), \x27label\x27, \x27value\x27);
    }

    /**
     * @return mixed[]
     */
    private function getCategoryChoices(): array
    {
        return \$this->makeChoices(\$this->categoryModel->getLookupResults(\x27global\x27, \x27\x27, 300), \x27title\x27, \x27id\x27);
    }

    /**
     * @return mixed[]
     */
    private function getAssetChoices(string \$filter = \x27\x27): array
    {
        return \$this->makeChoices(\$this->assetModel->getLookupResults(\x27asset\x27, \$filter), \x27title\x27, \x27id\x27);
    }

    /**
     * @param mixed[] \$items
     *
     * @return mixed[]
     */
    private function makeChoices(array \$items, string \$labelName, string \$keyName): array
    {
        \$choices = [];

        foreach (\$items as \$item) {
            \$choices[\$item[\$labelName]] = \$item[\$keyName];
        }

        return \$choices;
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
        return "@bundles/LeadBundle/EventListener/TypeOperatorSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/TypeOperatorSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/TypeOperatorSubscriber.php");
    }
}
