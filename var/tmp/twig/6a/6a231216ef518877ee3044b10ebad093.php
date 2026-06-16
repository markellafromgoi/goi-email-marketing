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

/* @bundles/LeadBundle/EventListener/FilterOperatorSubscriber.php */
class __TwigTemplate_2b29d7bc124879b1fc53d6920b6d9b08 extends Template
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

use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Entity\\LeadFieldRepository;
use Mautic\\LeadBundle\\Event\\LeadListFiltersChoicesEvent;
use Mautic\\LeadBundle\\Event\\LeadListFiltersOperatorsEvent;
use Mautic\\LeadBundle\\Exception\\ChoicesNotFoundException;
use Mautic\\LeadBundle\\Helper\\FormFieldHelper;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Provider\\FieldChoicesProviderInterface;
use Mautic\\LeadBundle\\Provider\\TypeOperatorProviderInterface;
use Mautic\\LeadBundle\\Segment\\OperatorOptions;
use Mautic\\LeadBundle\\Segment\\SegmentFilterIconTrait;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

final class FilterOperatorSubscriber implements EventSubscriberInterface
{
    use SegmentFilterIconTrait;

    public function __construct(
        private OperatorOptions \$operatorOptions,
        private LeadFieldRepository \$leadFieldRepository,
        private TypeOperatorProviderInterface \$typeOperatorProvider,
        private FieldChoicesProviderInterface \$fieldChoicesProvider,
        private TranslatorInterface \$translator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::LIST_FILTERS_OPERATORS_ON_GENERATE => [\x27onListOperatorsGenerate\x27, 0],
            LeadEvents::LIST_FILTERS_CHOICES_ON_GENERATE   => [
                [\x27onGenerateSegmentFiltersAddStaticFields\x27, 0],
                [\x27onGenerateSegmentFiltersAddCustomFields\x27, 0],
                [\x27onGenerateSegmentFiltersAddBehaviors\x27, 0],
                [\x27onGenerateSegmentFiltersNormalizeOperatorLabels\x27, -1000],
            ],
        ];
    }

    public function onListOperatorsGenerate(LeadListFiltersOperatorsEvent \$event): void
    {
        foreach (\$this->operatorOptions->getFilterExpressionFunctionsNonStatic() as \$operatorName => \$operatorOptions) {
            \$event->addOperator(\$operatorName, \$operatorOptions);
        }
    }

    public function onGenerateSegmentFiltersAddCustomFields(LeadListFiltersChoicesEvent \$event): void
    {
        \$this->leadFieldRepository->getListablePublishedFields()->map(function (LeadField \$field) use (\$event): void {
            \$type               = \$field->getType();
            \$properties         = \$field->getProperties();
            \$properties[\x27type\x27] = \$type;

            if (\x27boolean\x27 === \$type) {
                \$properties[\x27list\x27] = [
                    \$properties[\x27no\x27]  => 0,
                    \$properties[\x27yes\x27] => 1,
                ];
            } elseif (in_array(\$type, [\x27select\x27, \x27multiselect\x27], true)) {
                \$properties[\x27list\x27] = FormFieldHelper::parseListForChoices(\$properties[\x27list\x27] ?? []);
            } else {
                try {
                    \$properties[\x27list\x27] = \$this->fieldChoicesProvider->getChoicesForField(\$type, \$field->getAlias());
                } catch (ChoicesNotFoundException) {
                    // That\x27s fine. Not all fields should have choices.
                }
            }

            \$event->addChoice(
                \$field->getObject(),
                \$field->getAlias(),
                [
                    \x27label\x27      => \$field->getLabel(),
                    \x27properties\x27 => \$properties,
                    \x27object\x27     => \$field->getObject(),
                    \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\$type),
                    \x27iconClass\x27  => \$this->getSegmentFilterIcon(\$field->getAlias()),
                ]
            );
        });
    }

    public function onGenerateSegmentFiltersAddStaticFields(LeadListFiltersChoicesEvent \$event): void
    {
        \$event->addChoice(
            \x27lead\x27,
            \x27leadlist\x27,
            [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.lists\x27),
                \x27properties\x27 => [
                    \x27type\x27 => \x27leadlist\x27,
                    \x27list\x27 => \$this->fieldChoicesProvider->getChoicesForField(\x27multiselect\x27, \x27leadlist\x27, \$event->getSearch()),
                ],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27multiselect\x27),
                \x27object\x27     => \x27lead\x27,
                \x27iconClass\x27  => \$this->getSegmentFilterIcon(\x27leadlist\x27),
            ]
        );

        // Only show for segments and not dynamic content addressed by https://github.com/mautic/mautic/pull/9260
        if (!\$event->isForSegmentation()) {
            return;
        }

        \$this->setIncludeExcludeOperatorsToTextFilters(\$event);
        \$staticFields = [
            \x27date_added\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.core.date.added\x27),
                \x27properties\x27 => [\x27type\x27 => \x27datetime\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27default\x27),
                \x27object\x27     => \x27lead\x27,
            ],
            \x27date_identified\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.date_identified\x27),
                \x27properties\x27 => [\x27type\x27 => \x27datetime\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27default\x27),
                \x27object\x27     => \x27lead\x27,
            ],
            \x27last_active\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.last_active\x27),
                \x27properties\x27 => [\x27type\x27 => \x27datetime\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27default\x27),
                \x27object\x27     => \x27lead\x27,
            ],
            \x27date_modified\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.date_modified\x27),
                \x27properties\x27 => [\x27type\x27 => \x27datetime\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27default\x27),
                \x27object\x27     => \x27lead\x27,
            ],
            \x27owner_id\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.owner\x27),
                \x27properties\x27 => [
                    \x27type\x27     => \x27lookup_id\x27,
                    \x27callback\x27 => \x27activateSegmentFilterTypeahead\x27,
                ],
                \x27operators\x27 => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27lookup_id\x27),
                \x27object\x27    => \x27lead\x27,
            ],
            \x27points\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.lead.event.points\x27),
                \x27properties\x27 => [\x27type\x27 => \x27number\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27default\x27),
                \x27object\x27     => \x27lead\x27,
            ],
            \x27campaign\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.campaign\x27),
                \x27properties\x27 => [
                    \x27type\x27 => \x27campaign\x27,
                    \x27list\x27 => \$this->fieldChoicesProvider->getChoicesForField(\x27select\x27, \x27campaign\x27),
                ],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27multiselect\x27),
                \x27object\x27     => \x27lead\x27,
            ],
            \x27tags\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.tags\x27),
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27multiselect\x27),
                \x27object\x27     => \x27lead\x27,
                \x27properties\x27 => [
                    \x27type\x27 => \x27tags\x27,
                    \x27list\x27 => \$this->fieldChoicesProvider->getChoicesForField(\x27multiselect\x27, \x27tags\x27),
                ],
            ],
            \x27device_type\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.device_type\x27),
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27multiselect\x27),
                \x27object\x27     => \x27lead\x27,
                \x27properties\x27 => [
                    \x27type\x27 => \x27device_type\x27,
                    \x27list\x27 => \$this->fieldChoicesProvider->getChoicesForField(\x27select\x27, \x27device_type\x27),
                ],
            ],
            \x27device_brand\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.device_brand\x27),
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27multiselect\x27),
                \x27object\x27     => \x27lead\x27,
                \x27properties\x27 => [
                    \x27type\x27 => \x27device_brand\x27,
                    \x27list\x27 => \$this->fieldChoicesProvider->getChoicesForField(\x27multiselect\x27, \x27device_brand\x27),
                ],
            ],
            \x27device_os\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.device_os\x27),
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27multiselect\x27),
                \x27object\x27     => \x27lead\x27,
                \x27properties\x27 => [
                    \x27type\x27 => \x27device_os\x27,
                    \x27list\x27 => \$this->fieldChoicesProvider->getChoicesForField(\x27multiselect\x27, \x27device_os\x27),
                ],
            ],
            \x27device_model\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.device_model\x27),
                \x27properties\x27 => [\x27type\x27 => \x27text\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsIncluding([
                    OperatorOptions::EQUAL_TO,
                    OperatorOptions::LIKE,
                    OperatorOptions::REGEXP,
                ]),
                \x27object\x27 => \x27lead\x27,
            ],
            \x27dnc_bounced\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.dnc_bounced\x27),
                \x27properties\x27 => [
                    \x27type\x27 => \x27boolean\x27,
                    \x27list\x27 => \$this->fieldChoicesProvider->getChoicesForField(\x27boolean\x27, \x27dnc_bounced\x27),
                ],
                \x27operators\x27 => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27bool\x27),
                \x27object\x27    => \x27lead\x27,
            ],
            \x27dnc_unsubscribed\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.dnc_unsubscribed\x27),
                \x27properties\x27 => [
                    \x27type\x27 => \x27boolean\x27,
                    \x27list\x27 => \$this->fieldChoicesProvider->getChoicesForField(\x27boolean\x27, \x27dnc_unsubscribed\x27),
                ],
                \x27operators\x27 => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27bool\x27),
                \x27object\x27    => \x27lead\x27,
            ],
            \x27dnc_manual_email\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.dnc_manual_email\x27),
                \x27properties\x27 => [
                    \x27type\x27 => \x27boolean\x27,
                    \x27list\x27 => \$this->fieldChoicesProvider->getChoicesForField(\x27boolean\x27, \x27dnc_manual_email\x27),
                ],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27bool\x27),
                \x27object\x27     => \x27lead\x27,
            ],
            \x27dnc_bounced_sms\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.dnc_bounced_sms\x27),
                \x27properties\x27 => [
                    \x27type\x27 => \x27boolean\x27,
                    \x27list\x27 => \$this->fieldChoicesProvider->getChoicesForField(\x27boolean\x27, \x27dnc_bounced_sms\x27),
                ],
                \x27operators\x27 => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27bool\x27),
                \x27object\x27    => \x27lead\x27,
            ],
            \x27dnc_unsubscribed_sms\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.dnc_unsubscribed_sms\x27),
                \x27properties\x27 => [
                    \x27type\x27 => \x27boolean\x27,
                    \x27list\x27 => \$this->fieldChoicesProvider->getChoicesForField(\x27boolean\x27, \x27dnc_unsubscribed_sms\x27),
                ],
                \x27operators\x27 => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27bool\x27),
                \x27object\x27    => \x27lead\x27,
            ],
            \x27dnc_manual_sms\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.dnc_manual_sms\x27),
                \x27properties\x27 => [
                    \x27type\x27 => \x27boolean\x27,
                    \x27list\x27 => \$this->fieldChoicesProvider->getChoicesForField(\x27boolean\x27, \x27dnc_manual_sms\x27),
                ],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27bool\x27),
                \x27object\x27     => \x27lead\x27,
            ],
            \x27stage\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.lead.field.stage\x27),
                \x27object\x27     => \x27lead\x27,
                \x27properties\x27 => [
                    \x27type\x27 => \x27stage\x27,
                    \x27list\x27 => \$this->fieldChoicesProvider->getChoicesForField(\x27select\x27, \x27stage\x27),
                ],
                \x27operators\x27 => \$this->typeOperatorProvider->getOperatorsIncluding([
                    OperatorOptions::EQUAL_TO,
                    OperatorOptions::NOT_EQUAL_TO,
                    OperatorOptions::EMPTY,
                    OperatorOptions::NOT_EMPTY,
                ]),
            ],
            \x27globalcategory\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.categories\x27),
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27multiselect\x27),
                \x27object\x27     => \x27lead\x27,
                \x27properties\x27 => [
                    \x27type\x27     => \x27globalcategory\x27,
                ],
            ],
            \x27utm_campaign\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.utmcampaign\x27),
                \x27properties\x27 => [\x27type\x27 => \x27text\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27default\x27),
                \x27object\x27     => \x27lead\x27,
            ],
            \x27utm_content\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.utmcontent\x27),
                \x27properties\x27 => [\x27type\x27 => \x27text\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27default\x27),
                \x27object\x27     => \x27lead\x27,
            ],
            \x27utm_medium\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.utmmedium\x27),
                \x27properties\x27 => [\x27type\x27 => \x27text\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27default\x27),
                \x27object\x27     => \x27lead\x27,
            ],
            \x27utm_source\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.utmsource\x27),
                \x27properties\x27 => [\x27type\x27 => \x27text\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27default\x27),
                \x27object\x27     => \x27lead\x27,
            ],
            \x27utm_term\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.utmterm\x27),
                \x27properties\x27 => [\x27type\x27 => \x27text\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27default\x27),
                \x27object\x27     => \x27lead\x27,
            ],
        ];

        foreach (\$staticFields as \$alias => \$fieldOptions) {
            \$fieldOptions[\x27iconClass\x27] = \$this->getSegmentFilterIcon(\$alias);
            \$event->addChoice(\x27lead\x27, \$alias, \$fieldOptions);
        }
    }

    public function onGenerateSegmentFiltersAddBehaviors(LeadListFiltersChoicesEvent \$event): void
    {
        // Only show for segments and not dynamic content addressed by https://github.com/mautic/mautic/pull/9260
        if (!\$event->isForSegmentation()) {
            return;
        }

        \$this->setIncludeExcludeOperatorsToTextFilters(\$event);
        \$choices = [
            \x27lead_asset_download\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.lead_asset_download\x27),
                \x27properties\x27 => [
                    \x27type\x27 => \x27assets\x27,
                    \x27list\x27 => \$this->fieldChoicesProvider->getChoicesForField(\x27select\x27, \x27lead_asset_download\x27, \$event->getSearch()),
                ],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27multiselect\x27),
                \x27object\x27     => \x27lead\x27,
            ],
            \x27lead_email_received\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.lead_email_received\x27),
                \x27object\x27     => \x27lead\x27,
                \x27properties\x27 => [
                    \x27type\x27 => \x27lead_email_received\x27,
                    \x27list\x27 => \$this->fieldChoicesProvider->getChoicesForField(\x27select\x27, \x27lead_email_received\x27),
                ],
                \x27operators\x27 => \$this->typeOperatorProvider->getOperatorsIncluding([
                    OperatorOptions::INCLUDING_ANY,
                    OperatorOptions::EXCLUDING_ANY,
                    OperatorOptions::INCLUDING_ALL,
                    OperatorOptions::EXCLUDING_ALL,
                ]),
            ],
            \x27lead_email_sent\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.lead_email_sent\x27),
                \x27object\x27     => \x27lead\x27,
                \x27properties\x27 => [
                    \x27type\x27 => \x27lead_email_received\x27,
                    \x27list\x27 => \$this->fieldChoicesProvider->getChoicesForField(\x27select\x27, \x27lead_email_sent\x27),
                ],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsIncluding([
                    OperatorOptions::INCLUDING_ANY,
                    OperatorOptions::EXCLUDING_ANY,
                    OperatorOptions::INCLUDING_ALL,
                    OperatorOptions::EXCLUDING_ALL,
                ]),
            ],
            \x27lead_email_sent_date\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.lead_email_sent_date\x27),
                \x27object\x27     => \x27lead\x27,
                \x27properties\x27 => [\x27type\x27 => \x27datetime\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsIncluding([
                    OperatorOptions::EQUAL_TO,
                    OperatorOptions::NOT_EQUAL_TO,
                    OperatorOptions::GREATER_THAN,
                    OperatorOptions::LESS_THAN,
                    OperatorOptions::GREATER_THAN_OR_EQUAL,
                    OperatorOptions::LESS_THAN_OR_EQUAL,
                ]),
            ],
            \x27lead_email_read_date\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.lead_email_read_date\x27),
                \x27properties\x27 => [\x27type\x27 => \x27datetime\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsIncluding([
                    OperatorOptions::EQUAL_TO,
                    OperatorOptions::NOT_EQUAL_TO,
                    OperatorOptions::GREATER_THAN,
                    OperatorOptions::LESS_THAN,
                    OperatorOptions::GREATER_THAN_OR_EQUAL,
                    OperatorOptions::LESS_THAN_OR_EQUAL,
                ]),
                \x27object\x27 => \x27lead\x27,
            ],
            \x27lead_email_read_count\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.lead_email_read_count\x27),
                \x27object\x27     => \x27lead\x27,
                \x27properties\x27 => [\x27type\x27 => \x27number\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsIncluding([
                    OperatorOptions::EQUAL_TO,
                    OperatorOptions::GREATER_THAN,
                    OperatorOptions::LESS_THAN,
                    OperatorOptions::GREATER_THAN_OR_EQUAL,
                    OperatorOptions::LESS_THAN_OR_EQUAL,
                ]),
            ],
            \x27hit_url\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.visited_url\x27),
                \x27properties\x27 => [\x27type\x27 => \x27text\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsIncluding([
                    OperatorOptions::EQUAL_TO,
                    OperatorOptions::NOT_EQUAL_TO,
                    OperatorOptions::LIKE,
                    OperatorOptions::NOT_LIKE,
                    OperatorOptions::REGEXP,
                    OperatorOptions::NOT_REGEXP,
                    OperatorOptions::STARTS_WITH,
                    OperatorOptions::ENDS_WITH,
                    OperatorOptions::CONTAINS,
                ]),
                \x27object\x27 => \x27lead\x27,
            ],
            \x27hit_url_date\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.visited_url_date\x27),
                \x27properties\x27 => [\x27type\x27 => \x27datetime\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsIncluding([
                    OperatorOptions::EQUAL_TO,
                    OperatorOptions::NOT_EQUAL_TO,
                    OperatorOptions::GREATER_THAN,
                    OperatorOptions::LESS_THAN,
                    OperatorOptions::GREATER_THAN_OR_EQUAL,
                    OperatorOptions::LESS_THAN_OR_EQUAL,
                ]),
                \x27object\x27 => \x27lead\x27,
            ],
            \x27hit_url_count\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.visited_url_count\x27),
                \x27properties\x27 => [\x27type\x27 => \x27number\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsIncluding([
                    OperatorOptions::EQUAL_TO,
                    OperatorOptions::GREATER_THAN,
                    OperatorOptions::LESS_THAN,
                    OperatorOptions::GREATER_THAN_OR_EQUAL,
                    OperatorOptions::LESS_THAN_OR_EQUAL,
                ]),
                \x27object\x27 => \x27lead\x27,
            ],
            // Clicked any link from any email
            \x27email_id\x27 => [ // kept as email_id for BC
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.email_id\x27),
                \x27properties\x27 => [
                    \x27type\x27 => \x27boolean\x27,
                    \x27list\x27 => \$this->fieldChoicesProvider->getChoicesForField(\x27boolean\x27, \x27email_id\x27),
                ],
                \x27operators\x27 => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27bool\x27),
                \x27object\x27    => \x27lead\x27,
            ],
            // Clicked any link from any email relative to time
            \x27email_clicked_link_date\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.email_clicked_link_date\x27),
                \x27properties\x27 => [\x27type\x27 => \x27datetime\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsIncluding([
                    OperatorOptions::EQUAL_TO,
                    OperatorOptions::NOT_EQUAL_TO,
                    OperatorOptions::GREATER_THAN,
                    OperatorOptions::LESS_THAN,
                    OperatorOptions::GREATER_THAN_OR_EQUAL,
                    OperatorOptions::LESS_THAN_OR_EQUAL,
                ]),
                \x27object\x27 => \x27lead\x27,
            ],
            // Clicked any link from any sms
            \x27sms_clicked_link\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.sms_clicked_link\x27),
                \x27properties\x27 => [
                    \x27type\x27 => \x27boolean\x27,
                    \x27list\x27 => \$this->fieldChoicesProvider->getChoicesForField(\x27boolean\x27, \x27sms_clicked_link\x27),
                ],
                \x27operators\x27 => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27bool\x27),
                \x27object\x27    => \x27lead\x27,
            ],
            // Clicked any link from any sms relative to time
            \x27sms_clicked_link_date\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.sms_clicked_link_date\x27),
                \x27properties\x27 => [\x27type\x27 => \x27datetime\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsIncluding([
                    OperatorOptions::EQUAL_TO,
                    OperatorOptions::NOT_EQUAL_TO,
                    OperatorOptions::GREATER_THAN,
                    OperatorOptions::LESS_THAN,
                    OperatorOptions::GREATER_THAN_OR_EQUAL,
                    OperatorOptions::LESS_THAN_OR_EQUAL,
                ]),
                \x27object\x27 => \x27lead\x27,
            ],
            \x27sessions\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.session\x27),
                \x27properties\x27 => [\x27type\x27 => \x27number\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsIncluding([
                    OperatorOptions::EQUAL_TO,
                    OperatorOptions::GREATER_THAN,
                    OperatorOptions::LESS_THAN,
                    OperatorOptions::GREATER_THAN_OR_EQUAL,
                    OperatorOptions::LESS_THAN_OR_EQUAL,
                ]),
                \x27object\x27 => \x27lead\x27,
            ],
            \x27referer\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.referer\x27),
                \x27properties\x27 => [\x27type\x27 => \x27text\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsIncluding([
                    OperatorOptions::EQUAL_TO,
                    OperatorOptions::NOT_EQUAL_TO,
                    OperatorOptions::LIKE,
                    OperatorOptions::NOT_LIKE,
                    OperatorOptions::REGEXP,
                    OperatorOptions::NOT_REGEXP,
                    OperatorOptions::STARTS_WITH,
                    OperatorOptions::ENDS_WITH,
                    OperatorOptions::CONTAINS,
                ]),
                \x27object\x27 => \x27lead\x27,
            ],
            \x27url_title\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.url_title\x27),
                \x27properties\x27 => [\x27type\x27 => \x27text\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsIncluding([
                    OperatorOptions::EQUAL_TO,
                    OperatorOptions::NOT_EQUAL_TO,
                    OperatorOptions::LIKE,
                    OperatorOptions::NOT_LIKE,
                    OperatorOptions::REGEXP,
                    OperatorOptions::NOT_REGEXP,
                    OperatorOptions::STARTS_WITH,
                    OperatorOptions::ENDS_WITH,
                    OperatorOptions::CONTAINS,
                ]),
                \x27object\x27 => \x27lead\x27,
            ],
            \x27source\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.source\x27),
                \x27properties\x27 => [\x27type\x27 => \x27text\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsIncluding([
                    OperatorOptions::EQUAL_TO,
                    OperatorOptions::NOT_EQUAL_TO,
                    OperatorOptions::LIKE,
                    OperatorOptions::NOT_LIKE,
                    OperatorOptions::REGEXP,
                    OperatorOptions::NOT_REGEXP,
                    OperatorOptions::STARTS_WITH,
                    OperatorOptions::ENDS_WITH,
                    OperatorOptions::CONTAINS,
                ]),
                \x27object\x27 => \x27lead\x27,
            ],
            \x27source_id\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.source.id\x27),
                \x27properties\x27 => [\x27type\x27 => \x27number\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27default\x27),
                \x27object\x27     => \x27lead\x27,
            ],
            \x27notification\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.notification\x27),
                \x27properties\x27 => [
                    \x27type\x27 => \x27boolean\x27,
                    \x27list\x27 => \$this->fieldChoicesProvider->getChoicesForField(\x27boolean\x27, \x27notification\x27),
                ],
                \x27operators\x27 => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27bool\x27),
                \x27object\x27    => \x27lead\x27,
            ],
            \x27page_id\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.page_id\x27),
                \x27properties\x27 => [
                    \x27type\x27 => \x27boolean\x27,
                    \x27list\x27 => \$this->fieldChoicesProvider->getChoicesForField(\x27boolean\x27, \x27page_id\x27),
                ],
                \x27operators\x27 => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27bool\x27),
                \x27object\x27    => \x27lead\x27,
            ],
            \x27redirect_id\x27 => [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.list.filter.redirect_id\x27),
                \x27properties\x27 => [
                    \x27type\x27 => \x27boolean\x27,
                    \x27list\x27 => \$this->fieldChoicesProvider->getChoicesForField(\x27boolean\x27, \x27redirect_id\x27),
                ],
                \x27operators\x27 => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27bool\x27),
                \x27object\x27    => \x27lead\x27,
            ],
        ];

        foreach (\$choices as \$alias => \$fieldOptions) {
            \$fieldOptions[\x27iconClass\x27] = \$this->getSegmentFilterIcon(\$alias);
            \$event->addChoice(\x27behaviors\x27, \$alias, \$fieldOptions);
        }
    }

    private function setIncludeExcludeOperatorsToTextFilters(LeadListFiltersChoicesEvent \$event): void
    {
        \$choices = \$event->getChoices();

        foreach (\$choices as \$group => \$groups) {
            foreach (\$groups as \$alias => \$choice) {
                \$type = \$choice[\x27properties\x27][\x27type\x27] ?? null;
                if (\x27text\x27 === \$type) {
                    \$choices[\$group][\$alias][\x27operators\x27] = \$this->typeOperatorProvider->getOperatorsIncluding([
                        OperatorOptions::EQUAL_TO,
                        OperatorOptions::NOT_EQUAL_TO,
                        OperatorOptions::EMPTY,
                        OperatorOptions::NOT_EMPTY,
                        OperatorOptions::LIKE,
                        OperatorOptions::NOT_LIKE,
                        OperatorOptions::REGEXP,
                        OperatorOptions::NOT_REGEXP,
                        OperatorOptions::INCLUDING_ANY,
                        OperatorOptions::EXCLUDING_ANY,
                        OperatorOptions::STARTS_WITH,
                        OperatorOptions::ENDS_WITH,
                        OperatorOptions::CONTAINS,
                    ]);
                }
            }
        }

        \$event->setChoices(\$choices);
    }

    public function onGenerateSegmentFiltersNormalizeOperatorLabels(LeadListFiltersChoicesEvent \$event): void
    {
        \$choices = \$event->getChoices();

        foreach (\$choices as \$groupKey => \$group) {
            foreach (\$group as \$fieldKey => \$field) {
                if (in_array(\$field[\x27properties\x27][\x27type\x27] ?? \x27\x27, [\x27date\x27, \x27datetime\x27])) {
                    \$operators                                  = array_flip(\$field[\x27operators\x27] ?? []);
                    \$operators                                  = \$this->translateOperators(\$operators);
                    \$choices[\$groupKey][\$fieldKey][\x27operators\x27] = array_flip(\$operators);
                }
            }
        }

        \$event->setChoices(\$choices);
    }

    /**
     * @param array<string, string> \$operators
     *
     * @return array<string, string>
     */
    private function translateOperators(array \$operators): array
    {
        \$translationKeys = [
            \x27gt\x27  => \x27mautic.lead.list.form.operator.greaterthan.date\x27,
            \x27gte\x27 => \x27mautic.lead.list.form.operator.greaterthanequals.date\x27,
            \x27lt\x27  => \x27mautic.lead.list.form.operator.lessthan.date\x27,
            \x27lte\x27 => \x27mautic.lead.list.form.operator.lessthanequals.date\x27,
        ];

        foreach (\$operators as \$operator => \$string) {
            if (isset(\$translationKeys[\$operator])) {
                \$operators[\$operator] = \$this->translator->trans(\$translationKeys[\$operator]);
            }
        }

        return \$operators;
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
        return "@bundles/LeadBundle/EventListener/FilterOperatorSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/FilterOperatorSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/FilterOperatorSubscriber.php");
    }
}
