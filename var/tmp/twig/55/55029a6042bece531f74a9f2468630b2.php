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

/* @bundles/LeadBundle/EventListener/CampaignSubscriber.php */
class __TwigTemplate_5dc093f6b13115c54fa6f12cfc1af958 extends Template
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

namespace Mautic\\LeadBundle\\EventListener;

use Mautic\\CampaignBundle\\CampaignEvents;
use Mautic\\CampaignBundle\\Entity\\LeadEventLog;
use Mautic\\CampaignBundle\\Event\\CampaignBuilderEvent;
use Mautic\\CampaignBundle\\Event\\CampaignExecutionEvent;
use Mautic\\CampaignBundle\\Event\\PendingEvent;
use Mautic\\CampaignBundle\\Model\\CampaignModel;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\LeadBundle\\DataObject\\LeadManipulator;
use Mautic\\LeadBundle\\Entity\\Company;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\LeadDeviceRepository;
use Mautic\\LeadBundle\\Entity\\PointsChangeLog;
use Mautic\\LeadBundle\\Exception\\ImportFailedException;
use Mautic\\LeadBundle\\Form\\Type\\AddToCompanyActionType;
use Mautic\\LeadBundle\\Form\\Type\\CampaignConditionLeadPageHitType;
use Mautic\\LeadBundle\\Form\\Type\\CampaignEventLeadCampaignsType;
use Mautic\\LeadBundle\\Form\\Type\\CampaignEventLeadDeviceType;
use Mautic\\LeadBundle\\Form\\Type\\CampaignEventLeadDNCType;
use Mautic\\LeadBundle\\Form\\Type\\CampaignEventLeadFieldValueType;
use Mautic\\LeadBundle\\Form\\Type\\CampaignEventLeadOwnerType;
use Mautic\\LeadBundle\\Form\\Type\\CampaignEventLeadSegmentsType;
use Mautic\\LeadBundle\\Form\\Type\\CampaignEventLeadStagesType;
use Mautic\\LeadBundle\\Form\\Type\\CampaignEventLeadTagsType;
use Mautic\\LeadBundle\\Form\\Type\\CampaignEventPointType;
use Mautic\\LeadBundle\\Form\\Type\\ChangeOwnerType;
use Mautic\\LeadBundle\\Form\\Type\\CompanyChangeScoreActionType;
use Mautic\\LeadBundle\\Form\\Type\\ListActionType;
use Mautic\\LeadBundle\\Form\\Type\\ModifyLeadTagsType;
use Mautic\\LeadBundle\\Form\\Type\\PointActionType;
use Mautic\\LeadBundle\\Form\\Type\\UpdateCompanyActionType;
use Mautic\\LeadBundle\\Form\\Type\\UpdateLeadActionType;
use Mautic\\LeadBundle\\Helper\\CustomFieldHelper;
use Mautic\\LeadBundle\\Helper\\IdentifyCompanyHelper;
use Mautic\\LeadBundle\\Helper\\TokenHelper;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Model\\CompanyModel;
use Mautic\\LeadBundle\\Model\\DoNotContact;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Model\\ListModel;
use Mautic\\LeadBundle\\Provider\\FilterOperatorProvider;
use Mautic\\LeadBundle\\Segment\\OperatorOptions;
use Mautic\\PointBundle\\Model\\PointGroupModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class CampaignSubscriber implements EventSubscriberInterface
{
    public const ACTION_LEAD_CHANGE_OWNER = \x27lead.changeowner\x27;

    private ?array \$fields = null;

    public function __construct(
        private IpLookupHelper \$ipLookupHelper,
        private LeadModel \$leadModel,
        private FieldModel \$leadFieldModel,
        private ListModel \$listModel,
        private CompanyModel \$companyModel,
        private CampaignModel \$campaignModel,
        private CoreParametersHelper \$coreParametersHelper,
        private DoNotContact \$doNotContact,
        private PointGroupModel \$groupModel,
        private FilterOperatorProvider \$filterOperatorProvider,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CampaignEvents::CAMPAIGN_ON_BUILD      => [\x27onCampaignBuild\x27, 0],
            LeadEvents::ON_CAMPAIGN_TRIGGER_ACTION => [
                [\x27onCampaignTriggerActionChangePoints\x27, 0],
                [\x27onCampaignTriggerActionChangeLists\x27, 1],
                [\x27onCampaignTriggerActionUpdateTags\x27, 3],
                [\x27onCampaignTriggerActionAddToCompany\x27, 4],
                [\x27onCampaignTriggerActionChangeCompanyScore\x27, 4],
                [\x27onCampaignTriggerActionChangeOwner\x27, 7],
                [\x27onCampaignTriggerActionUpdateCompany\x27, 8],
                [\x27onCampaignTriggerActionSetManipulator\x27, 100],
            ],
            LeadEvents::ON_CAMPAIGN_BATCH_ACTION => [
                [\x27onCampaignTriggerActionUpdateLead\x27, 0],
            ],
            LeadEvents::ON_CAMPAIGN_TRIGGER_CONDITION => [\x27onCampaignTriggerCondition\x27, 0],
        ];
    }

    /**
     * Add event triggers and actions.
     */
    public function onCampaignBuild(CampaignBuilderEvent \$event): void
    {
        // Add actions
        \$action = [
            \x27label\x27       => \x27mautic.lead.lead.events.changepoints\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.changepoints_descr\x27,
            \x27formType\x27    => PointActionType::class,
            \x27eventName\x27   => LeadEvents::ON_CAMPAIGN_TRIGGER_ACTION,
        ];
        \$event->addAction(\x27lead.changepoints\x27, \$action);

        \$action = [
            \x27label\x27       => \x27mautic.lead.lead.events.changelist\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.changelist_descr\x27,
            \x27formType\x27    => ListActionType::class,
            \x27eventName\x27   => LeadEvents::ON_CAMPAIGN_TRIGGER_ACTION,
        ];
        \$event->addAction(\x27lead.changelist\x27, \$action);

        \$action = [
            \x27label\x27          => \x27mautic.lead.lead.events.updatelead\x27,
            \x27description\x27    => \x27mautic.lead.lead.events.updatelead_descr\x27,
            \x27formType\x27       => UpdateLeadActionType::class,
            \x27formTheme\x27      => \x27@MauticLead/FormTheme/ActionUpdateLead/_updatelead_action_widget.html.twig\x27,
            \x27batchEventName\x27 => LeadEvents::ON_CAMPAIGN_BATCH_ACTION,
        ];
        \$event->addAction(\x27lead.updatelead\x27, \$action);

        \$action = [
            \x27label\x27       => \x27mautic.lead.lead.events.updatecompany\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.updatecompany_descr\x27,
            \x27formType\x27    => UpdateCompanyActionType::class,
            \x27formTheme\x27   => \x27@MauticLead/FormTheme/ActionUpdateCompany/_updatecompany_action_widget.html.twig\x27,
            \x27eventName\x27   => LeadEvents::ON_CAMPAIGN_TRIGGER_ACTION,
        ];
        \$event->addAction(\x27lead.updatecompany\x27, \$action);

        \$action = [
            \x27label\x27       => \x27mautic.lead.lead.events.changetags\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.changetags_descr\x27,
            \x27formType\x27    => ModifyLeadTagsType::class,
            \x27eventName\x27   => LeadEvents::ON_CAMPAIGN_TRIGGER_ACTION,
        ];
        \$event->addAction(\x27lead.changetags\x27, \$action);

        \$action = [
            \x27label\x27       => \x27mautic.lead.lead.events.addtocompany\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.addtocompany_descr\x27,
            \x27formType\x27    => AddToCompanyActionType::class,
            \x27eventName\x27   => LeadEvents::ON_CAMPAIGN_TRIGGER_ACTION,
        ];
        \$event->addAction(\x27lead.addtocompany\x27, \$action);

        \$action = [
            \x27label\x27       => \x27mautic.lead.lead.events.changeowner\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.changeowner_descr\x27,
            \x27formType\x27    => ChangeOwnerType::class,
            \x27eventName\x27   => LeadEvents::ON_CAMPAIGN_TRIGGER_ACTION,
        ];
        \$event->addAction(self::ACTION_LEAD_CHANGE_OWNER, \$action);

        \$action = [
            \x27label\x27       => \x27mautic.lead.lead.events.changecompanyscore\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.changecompanyscore_descr\x27,
            \x27formType\x27    => CompanyChangeScoreActionType::class,
            \x27eventName\x27   => LeadEvents::ON_CAMPAIGN_TRIGGER_ACTION,
        ];
        \$event->addAction(\x27lead.scorecontactscompanies\x27, \$action);

        \$trigger = [
            \x27label\x27       => \x27mautic.lead.lead.events.field_value\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.field_value_descr\x27,
            \x27formType\x27    => CampaignEventLeadFieldValueType::class,
            \x27formTheme\x27   => \x27@MauticLead/FormTheme/FieldValueCondition/_campaignevent_lead_field_value_widget.html.twig\x27,
            \x27eventName\x27   => LeadEvents::ON_CAMPAIGN_TRIGGER_CONDITION,
        ];
        \$event->addCondition(\x27lead.field_value\x27, \$trigger);

        \$trigger = [
            \x27label\x27       => \x27mautic.lead.lead.events.device\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.device_descr\x27,
            \x27formType\x27    => CampaignEventLeadDeviceType::class,
            \x27eventName\x27   => LeadEvents::ON_CAMPAIGN_TRIGGER_CONDITION,
        ];

        \$event->addCondition(\x27lead.device\x27, \$trigger);

        \$trigger = [
            \x27label\x27       => \x27mautic.lead.lead.events.pageHit\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.pageHit_descr\x27,
            \x27formType\x27    => CampaignConditionLeadPageHitType::class,
            \x27eventName\x27   => LeadEvents::ON_CAMPAIGN_TRIGGER_CONDITION,
        ];

        \$event->addCondition(\x27lead.pageHit\x27, \$trigger);

        \$trigger = [
            \x27label\x27       => \x27mautic.lead.lead.events.tags\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.tags_descr\x27,
            \x27formType\x27    => CampaignEventLeadTagsType::class,
            \x27eventName\x27   => LeadEvents::ON_CAMPAIGN_TRIGGER_CONDITION,
        ];
        \$event->addCondition(\x27lead.tags\x27, \$trigger);

        \$trigger = [
            \x27label\x27       => \x27mautic.lead.lead.events.segments\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.segments_descr\x27,
            \x27formType\x27    => CampaignEventLeadSegmentsType::class,
            \x27eventName\x27   => LeadEvents::ON_CAMPAIGN_TRIGGER_CONDITION,
        ];

        \$event->addCondition(\x27lead.segments\x27, \$trigger);

        \$trigger = [
            \x27label\x27       => \x27mautic.lead.lead.events.stages\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.stages_descr\x27,
            \x27formType\x27    => CampaignEventLeadStagesType::class,
            \x27eventName\x27   => LeadEvents::ON_CAMPAIGN_TRIGGER_CONDITION,
        ];

        \$event->addCondition(\x27lead.stages\x27, \$trigger);

        \$trigger = [
            \x27label\x27       => \x27mautic.lead.lead.events.owner\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.owner_descr\x27,
            \x27formType\x27    => CampaignEventLeadOwnerType::class,
            \x27eventName\x27   => LeadEvents::ON_CAMPAIGN_TRIGGER_CONDITION,
        ];

        \$event->addCondition(\x27lead.owner\x27, \$trigger);

        \$trigger = [
            \x27label\x27       => \x27mautic.lead.lead.events.campaigns\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.campaigns_descr\x27,
            \x27formType\x27    => CampaignEventLeadCampaignsType::class,
            \x27formTheme\x27   => \x27@MauticLead/FormTheme/ContactCampaignsCondition/_campaignevent_lead_campaigns_widget.html.twig\x27,
            \x27eventName\x27   => LeadEvents::ON_CAMPAIGN_TRIGGER_CONDITION,
        ];

        \$event->addCondition(\x27lead.campaigns\x27, \$trigger);

        \$trigger = [
            \x27label\x27       => \x27mautic.lead.lead.events.condition_donotcontact\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.condition_donotcontact_descr\x27,
            \x27formType\x27    => CampaignEventLeadDNCType::class,
            \x27eventName\x27   => LeadEvents::ON_CAMPAIGN_TRIGGER_CONDITION,
        ];

        \$event->addCondition(\x27lead.dnc\x27, \$trigger);

        \$trigger = [
            \x27label\x27       => \x27mautic.lead.lead.events.points\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.points_descr\x27,
            \x27formType\x27    => CampaignEventPointType::class,
            \x27eventName\x27   => LeadEvents::ON_CAMPAIGN_TRIGGER_CONDITION,
        ];

        \$event->addCondition(\x27lead.points\x27, \$trigger);
    }

    public function onCampaignTriggerActionChangePoints(CampaignExecutionEvent \$event)
    {
        if (!\$event->checkContext(\x27lead.changepoints\x27)) {
            return;
        }

        \$lead              = \$event->getLead();
        \$points            = \$event->getConfig()[\x27points\x27];
        \$somethingHappened = false;

        if (null !== \$lead && !empty(\$points)) {
            \$pointsLogActionName      = \"{\$event->getEvent()[\x27id\x27]}: {\$event->getEvent()[\x27name\x27]}\";
            \$pointsLogEventName       = \"{\$event->getEvent()[\x27campaign\x27][\x27id\x27]}: {\$event->getEvent()[\x27campaign\x27][\x27name\x27]}\";
            \$pointGroupId             = \$event->getConfig()[\x27group\x27] ?? null;
            \$pointGroup               = \$pointGroupId ? \$this->groupModel->getEntity(\$pointGroupId) : null;

            if (!empty(\$pointGroup)) {
                \$this->groupModel->adjustPoints(\$lead, \$pointGroup, \$points);
            } else {
                \$lead->adjustPoints(\$points);
            }

            // add a lead point change log
            \$log = new PointsChangeLog();
            \$log->setDelta(\$points);
            \$log->setLead(\$lead);
            \$log->setType(\x27campaign\x27);
            \$log->setEventName(\$pointsLogEventName);
            \$log->setActionName(\$pointsLogActionName);
            \$log->setIpAddress(\$this->ipLookupHelper->getIpAddress());
            \$log->setDateAdded(new \\DateTime());
            if (\$pointGroup) {
                \$log->setGroup(\$pointGroup);
            }
            \$lead->addPointsChangeLog(\$log);

            \$this->leadModel->saveEntity(\$lead);
            \$somethingHappened = true;
        }

        return \$event->setResult(\$somethingHappened);
    }

    public function onCampaignTriggerActionChangeLists(CampaignExecutionEvent \$event)
    {
        if (!\$event->checkContext(\x27lead.changelist\x27)) {
            return;
        }

        \$addTo      = \$event->getConfig()[\x27addToLists\x27];
        \$removeFrom = \$event->getConfig()[\x27removeFromLists\x27];

        \$lead              = \$event->getLead();
        \$somethingHappened = false;

        if (!empty(\$addTo)) {
            \$this->leadModel->addToLists(\$lead, \$addTo);
            \$somethingHappened = true;
        }

        if (!empty(\$removeFrom)) {
            \$this->leadModel->removeFromLists(\$lead, \$removeFrom);
            \$somethingHappened = true;
        }

        return \$event->setResult(\$somethingHappened);
    }

    public function onCampaignTriggerActionUpdateLead(PendingEvent \$event): void
    {
        \$values = \$event->getEvent()->getProperties();
        if (!\$event->checkContext(\x27lead.updatelead\x27)) {
            return;
        }

        \$logs = \$event->getPending();

        foreach (\$logs as \$log) {
            \$this->updateLead(\$log, \$values, \$event);
        }
    }

    /**
     * @param array<mixed> \$values
     */
    private function updateLead(LeadEventLog \$log, array \$values, PendingEvent \$event): void
    {
        \$lead   = \$log->getLead();
        \$fields = \$lead->getFields(true);

        try {
            \$tokenizedValues = [];
            foreach (\$values as \$field => \$value) {
                if (is_string(\$value)) {
                    \$tokenizedValue = TokenHelper::findLeadTokens(\$value, \$lead->getProfileFields(), true);
                    \$fieldEntity    = \$this->leadFieldModel->getEntityByAlias(\$field);
                    if (\$fieldEntity && (\$charLimit = \$fieldEntity->getCharLengthLimit()) && mb_strlen(\$tokenizedValue) > \$charLimit) {
                        \$tokenizedValue = mb_substr(\$tokenizedValue, 0, \$charLimit);
                    }
                    \$tokenizedValues[\$field] = \$tokenizedValue;
                } else {
                    \$tokenizedValues[\$field] = \$value;
                }
            }
            \$this->leadModel->setFieldValues(\$lead, CustomFieldHelper::fieldsValuesTransformer(\$fields, \$tokenizedValues), false);
        } catch (ImportFailedException \$e) {
            \$event->fail(\$log, \$e->getMessage());
        }

        foreach (\$values as \$alias => &\$value) {
            if (isset(\$fields[\$alias]) && \x27boolean\x27 === \$fields[\$alias][\x27type\x27] && 0 === \$value) {
                // 0 is interpreted as \x27don\x27t change the bool field\x27 instead of setting it to false, so we change the field manually in this step
                \$lead->addUpdatedField(\$alias, 0);
            }
        }

        \$this->leadModel->setFieldValues(\$lead, CustomFieldHelper::fieldsValuesTransformer(\$fields, \$tokenizedValues), false);
        \$this->leadModel->saveEntity(\$lead);
        \$event->pass(\$log);
    }

    public function onCampaignTriggerActionChangeOwner(CampaignExecutionEvent \$event)
    {
        if (!\$event->checkContext(self::ACTION_LEAD_CHANGE_OWNER)) {
            return;
        }

        \$lead = \$event->getLead();
        \$data = \$event->getConfig();
        if (empty(\$data[\x27owner\x27])) {
            return;
        }

        \$this->leadModel->updateLeadOwner(\$lead, \$data[\x27owner\x27]);

        return \$event->setResult(true);
    }

    public function onCampaignTriggerActionUpdateTags(CampaignExecutionEvent \$event)
    {
        if (!\$event->checkContext(\x27lead.changetags\x27)) {
            return;
        }

        \$config = \$event->getConfig();
        \$lead   = \$event->getLead();

        \$addTags    = (!empty(\$config[\x27add_tags\x27])) ? \$config[\x27add_tags\x27] : [];
        \$removeTags = (!empty(\$config[\x27remove_tags\x27])) ? \$config[\x27remove_tags\x27] : [];

        \$this->leadModel->modifyTags(\$lead, \$addTags, \$removeTags);

        return \$event->setResult(true);
    }

    public function onCampaignTriggerActionAddToCompany(CampaignExecutionEvent \$event): void
    {
        if (!\$event->checkContext(\x27lead.addtocompany\x27)) {
            return;
        }

        \$company = \$event->getConfig()[\x27company\x27];
        \$lead    = \$event->getLead();

        if (!empty(\$company)) {
            \$this->leadModel->addToCompany(\$lead, \$company);
        }
    }

    public function onCampaignTriggerActionChangeCompanyScore(CampaignExecutionEvent \$event)
    {
        if (!\$event->checkContext(\x27lead.scorecontactscompanies\x27)) {
            return;
        }

        \$score = \$event->getConfig()[\x27score\x27];
        \$lead  = \$event->getLead();

        if (!\$this->leadModel->scoreContactsCompany(\$lead, \$score)) {
            return \$event->setFailed(\x27mautic.lead.no_company\x27);
        }

        return \$event->setResult(true);
    }

    public function onCampaignTriggerActionUpdateCompany(CampaignExecutionEvent \$event)
    {
        if (!\$event->checkContext(\x27lead.updatecompany\x27)) {
            return;
        }

        \$lead    = \$event->getLead();
        \$company = \$lead->getPrimaryCompany();
        \$config  = \$event->getConfig();

        if (empty(\$company[\x27id\x27])) {
            return;
        }

        \$primaryCompany =  \$this->companyModel->getEntity(\$company[\x27id\x27]);

        if (isset(\$config[\x27companyname\x27]) && \$primaryCompany->getName() != \$config[\x27companyname\x27]) {
            [\$company, \$leadAdded, \$companyEntity] = IdentifyCompanyHelper::identifyLeadsCompany(\$config, \$lead, \$this->companyModel);
            \$companyChangeLog                      = null;
            if (\$leadAdded) {
                \$companyChangeLog = \$lead->addCompanyChangeLogEntry(\x27form\x27, \x27Identify Company\x27, \x27Lead added to the company, \x27.\$company[\x27companyname\x27], \$company[\x27id\x27]);
            } elseif (\$companyEntity instanceof Company) {
                \$this->companyModel->setFieldValues(\$companyEntity, \$config);
                \$this->companyModel->saveEntity(\$companyEntity);
            }

            if (!empty(\$company)) {
                // Save after the lead in for new leads created
                \$this->companyModel->addLeadToCompany(\$companyEntity, \$lead);
                \$this->leadModel->setPrimaryCompany(\$companyEntity->getId(), \$lead->getId());
            }

            if (null !== \$companyChangeLog) {
                \$this->companyModel->getCompanyLeadRepository()->detachEntity(\$companyChangeLog);
            }
        } else {
            \$this->companyModel->setFieldValues(\$primaryCompany, \$config, false);
            \$this->companyModel->saveEntity(\$primaryCompany);
        }

        return \$event->setResult(true);
    }

    public function onCampaignTriggerCondition(CampaignExecutionEvent \$event)
    {
        \$lead   = \$event->getLead();
        \$result = false;

        if (!\$lead || !\$lead->getId()) {
            return \$event->setResult(false);
        }

        if (\$event->checkContext(\x27lead.device\x27)) {
            \$result = \$this->validateContactDevice(\$event, \$lead, \$this->leadModel->getDeviceRepository());
        } elseif (\$event->checkContext(\x27lead.tags\x27)) {
            \$tagRepo = \$this->leadModel->getTagRepository();
            \$result  = \$tagRepo->checkLeadByTags(\$lead, \$event->getConfig()[\x27tags\x27]);
        } elseif (\$event->checkContext(\x27lead.segments\x27)) {
            \$listRepo = \$this->listModel->getRepository();
            \$result   = \$listRepo->checkLeadSegmentsByIds(\$lead, \$event->getConfig()[\x27segments\x27]);
        } elseif (\$event->checkContext(\x27lead.stages\x27)) {
            \$result   = \$this->leadModel->getRepository()->isContactInOneOfStages(\$lead, \$event->getConfig()[\x27stages\x27]);
        } elseif (\$event->checkContext(\x27lead.owner\x27)) {
            \$result = \$this->leadModel->getRepository()->checkLeadOwner(\$lead, \$event->getConfig()[\x27owner\x27]);
        } elseif (\$event->checkContext(\x27lead.campaigns\x27)) {
            \$result = \$this->campaignModel->getCampaignLeadRepository()->checkLeadInCampaigns(\$lead, \$event->getConfig());
        } elseif (\$event->checkContext(\x27lead.field_value\x27)) {
            if (\x27date\x27 === \$event->getConfig()[\x27operator\x27]) {
                // Set the date in system timezone since this is triggered by cron
                \$triggerDate = new \\DateTime(\x27now\x27,
                    new \\DateTimeZone(\$this->coreParametersHelper->getDefaultTimezone()));
                \$interval    = substr(\$event->getConfig()[\x27value\x27], 1); // remove 1st character + or -

                if (str_contains(\$event->getConfig()[\x27value\x27], \x27+P\x27)) { // add date
                    \$triggerDate->add(new \\DateInterval(\$interval)); // add the today date with interval
                    \$result = \$this->compareDateValue(\$lead, \$event, \$triggerDate);
                } elseif (str_contains(\$event->getConfig()[\x27value\x27], \x27-P\x27)) { // subtract date
                    \$triggerDate->sub(new \\DateInterval(\$interval)); // subtract the today date with interval
                    \$result = \$this->compareDateValue(\$lead, \$event, \$triggerDate);
                } elseif (\x27anniversary\x27 === \$event->getConfig()[\x27value\x27]) {
                    /**
                     * note: currently mautic campaign only one time execution
                     * ( to integrate with: recursive campaign (future)).
                     */
                    \$result = \$this->leadFieldModel->getRepository()->compareDateMonthValue(
                        \$lead->getId(), \$event->getConfig()[\x27field\x27], \$triggerDate);
                }
            } else {
                \$operators = OperatorOptions::getFilterExpressionFunctions();
                \$field     = \$event->getConfig()[\x27field\x27];
                \$value     = \$event->getConfig()[\x27value\x27] ?? \x27\x27;
                \$operator  = \$event->getConfig()[\x27operator\x27];
                \$fields    = \$this->getFields(\$lead);

                \$fieldType  = \x27\x27;
                \$fieldValue = \$value;
                if (isset(\$fields[\$field])) {
                    \$fieldType  = \$fields[\$field][\x27type\x27];
                    // Keep regex values unchanged so they are evaluated as patterns
                    // Otherwise CustomFieldHelper::fieldValueTransfomer would attempt to parse
                    // the regex as a DateTime string, which would throw an error
                    if (!in_array(\$operator, [OperatorOptions::REGEXP, OperatorOptions::NOT_REGEXP])) {
                        \$fieldValue = CustomFieldHelper::fieldValueTransfomer(\$fields[\$field], \$value);
                    }
                }

                // Preventing date/datetime fields to fail on empty/notEmpty
                if (in_array(\$fieldType, [\x27date\x27, \x27datetime\x27]) && in_array(\$operator, [\x27empty\x27, \x27!empty\x27])) {
                    \$result     = \$this->leadFieldModel->getRepository()->compareEmptyDateValue(
                        \$lead->getId(),
                        \$field,
                        \$operators[\$operator][\x27expr\x27]
                    );
                } else {
                    \$result     = \$this->leadFieldModel->getRepository()->compareValue(
                        \$lead->getId(),
                        \$field,
                        \$fieldValue,
                        \$operators[\$operator][\x27expr\x27]
                    );
                }
            }
        } elseif (\$event->checkContext(\x27lead.dnc\x27)) {
            \$channels  = \$event->getConfig()[\x27channels\x27];
            \$reason    = \$event->getConfig()[\x27reason\x27] ?? null;
            foreach (\$channels as \$channel) {
                \$isLeadDNC = \$this->doNotContact->isContactable(\$lead, \$channel);
                if (!empty(\$reason)) {
                    if (\$isLeadDNC === \$reason) {
                        \$result = true;
                    } else {
                        \$result = false;
                    }
                } else {
                    if (0 !== \$isLeadDNC) {
                        \$result = true;
                    } else {
                        \$result = false;
                    }
                }
            }
        } elseif (\$event->checkContext(\x27lead.pageHit\x27)) {
            \$startDate = \$event->getConfig()[\x27startDate\x27] ?? null;
            \$endDate   = \$event->getConfig()[\x27endDate\x27] ?? null;
            \$page      = \$event->getConfig()[\x27page\x27] ?? null;
            \$url       = \$event->getConfig()[\x27page_url\x27] ?? null;

            \$filter = [
                \x27search\x27        => \x27\x27,
                \x27includeEvents\x27 => [
                    0 => \x27page.hit\x27,
                ],
                \x27excludeEvents\x27 => [],
            ];

            if (\$startDate) {
                if (!is_a(\$startDate, \x27DateTime\x27)) {
                    \$startDate = new \\DateTime(\$startDate);
                }
                \$filter[\x27dateFrom\x27] = \$startDate;
            }

            if (\$endDate) {
                if (!is_a(\$endDate, \x27DateTime\x27)) {
                    \$endDate = new \\DateTime(\$endDate);
                }
                \$filter[\x27dateTo\x27] = \$endDate->modify(\x27+1 minutes\x27);
            }

            \$orderby = [
                0 => \x27timestamp\x27,
                1 => \x27DESC\x27,
            ];

            \$leadTimeline       = \$this->leadModel->getEngagements(\$lead, \$filter, \$orderby, 1, 255, false);
            \$totalSpentTime     = \$event->getConfig()[\x27accumulative_time\x27] ?? null;
            \$eventsLeadTimeline = \$leadTimeline[0][\x27events\x27] ?? null;
            if (!empty(\$eventsLeadTimeline)) {
                foreach (\$eventsLeadTimeline as \$eventLeadTimeline) {
                    \$hit        = \$eventLeadTimeline[\x27details\x27][\x27hit\x27] ?? null;
                    \$pageHitUrl = \$hit[\x27url\x27] ?? null;
                    \$pageId     = \$hit[\x27page_id\x27] ?? null;

                    if (!empty(\$url)) {
                        \$pageUrl = html_entity_decode(\$pageHitUrl);
                        if (fnmatch(\$url, \$pageUrl)) {
                            if (\$hit[\x27dateLeft\x27] && \$totalSpentTime) {
                                \$realTotalSpentTime = (new \\DateTime(\$hit[\x27dateLeft\x27]->format(\x27Y-m-d H:i\x27)))->getTimestamp() -
                                    (new \\DateTime(\$hit[\x27dateHit\x27]->format(\x27Y-m-d H:i\x27)))->getTimestamp();
                                if (\$realTotalSpentTime >= \$totalSpentTime) {
                                    return \$event->setResult(true);
                                }
                            } elseif (!\$totalSpentTime) {
                                return \$event->setResult(true);
                            }
                        }
                    }

                    if (!empty(\$page) && (int) \$page === (int) \$pageId) {
                        if (\$hit[\x27dateLeft\x27] && \$totalSpentTime) {
                            \$realTotalSpentTime = (new \\DateTime(\$hit[\x27dateLeft\x27]->format(\x27Y-m-d H:i\x27)))->getTimestamp() -
                                (new \\DateTime(\$hit[\x27dateHit\x27]->format(\x27Y-m-d H:i\x27)))->getTimestamp();
                            if (\$realTotalSpentTime >= \$totalSpentTime) {
                                return \$event->setResult(true);
                            }
                        } elseif (!\$totalSpentTime) {
                            return \$event->setResult(true);
                        }
                    }
                }
            }
        } elseif (\$event->checkContext(\x27lead.points\x27)) {
            \$operators    = \$this->filterOperatorProvider->getAllOperators();
            \$group        = \$event->getConfig()[\x27group\x27] ?? null;
            \$score        = \$event->getConfig()[\x27score\x27];
            \$operatorExpr = \$operators[\$event->getConfig()[\x27operator\x27]][\x27expr\x27];

            if (\$group) {
                \$result = \$this->leadModel->getGroupContactScoreRepository()->compareScore(
                    \$lead->getId(), \$group, \$score, \$operatorExpr,
                );
            } else {
                \$result = \$this->leadFieldModel->getRepository()->compareValue(
                    \$lead->getId(), \x27points\x27, \$score, \$operatorExpr
                );
            }
        }

        return \$event->setResult(\$result);
    }

    public function onCampaignTriggerActionSetManipulator(CampaignExecutionEvent \$event): void
    {
        \$lead = \$event->getLead();

        if (!\$lead instanceof Lead) {
            return;
        }

        \$campaign      = \$event->getLogEntry()->getCampaign();
        \$campaignEvent = \$event->getLogEntry()->getEvent();

        \$lead->setManipulator(
            new LeadManipulator(
                \x27campaign\x27,
                \x27trigger-action\x27,
                \$campaignEvent->getId(),
                sprintf(\x27%s (%s)\x27, \$campaignEvent->getName(), \$campaign->getName())
            )
        );
    }

    /**
     * Function to compare date value.
     */
    private function compareDateValue(Lead \$lead, CampaignExecutionEvent \$event, \\DateTime \$triggerDate): bool
    {
        return \$this->leadFieldModel->getRepository()->compareDateValue(
            \$lead->getId(),
            \$event->getConfig()[\x27field\x27],
            \$triggerDate->format(\x27Y-m-d\x27)
        );
    }

    protected function getFields(Lead \$lead): array
    {
        if (!\$this->fields) {
            \$contactFields = \$lead->getFields(true);
            \$companyFields = \$this->leadFieldModel->getFieldListWithProperties(\x27company\x27);
            \$this->fields  = array_merge(\$contactFields, \$companyFields);
        }

        return \$this->fields;
    }

    /**
     * It returns true if contact device matches
     * device specified in the
     * CampaignExecutionEvent\x27s settings.
     */
    private function validateContactDevice(CampaignExecutionEvent \$campaignExecutionEvent, Lead \$contact, LeadDeviceRepository \$leadDeviceRepository): bool // @phpstan-ignore parameter.deprecatedClass
    {
        \$campaignExecutionEventConfig = \$campaignExecutionEvent->getConfig();
        \$deviceType                   = empty(\$campaignExecutionEventConfig[\x27device_type\x27]) ? null : \$campaignExecutionEventConfig[\x27device_type\x27];
        \$deviceBrands                 = empty(\$campaignExecutionEventConfig[\x27device_brand\x27]) ? null : \$campaignExecutionEventConfig[\x27device_brand\x27];
        \$deviceOs                     = empty(\$campaignExecutionEventConfig[\x27device_os\x27]) ? null : \$campaignExecutionEventConfig[\x27device_os\x27];

        return !empty(\$leadDeviceRepository->getDevice(\$contact, \$deviceType, \$deviceBrands, null, \$deviceOs));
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
        return "@bundles/LeadBundle/EventListener/CampaignSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/CampaignSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/CampaignSubscriber.php");
    }
}
