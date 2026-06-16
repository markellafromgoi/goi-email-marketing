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

/* @bundles/LeadBundle/EventListener/FormSubscriber.php */
class __TwigTemplate_db8b2aeb09032bfbec4cef45419eae8d extends Template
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

use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\FormBundle\\Crate\\FieldCrate;
use Mautic\\FormBundle\\Crate\\ObjectCrate;
use Mautic\\FormBundle\\Event\\FieldCollectEvent;
use Mautic\\FormBundle\\Event\\FormBuilderEvent;
use Mautic\\FormBundle\\Event\\ObjectCollectEvent;
use Mautic\\FormBundle\\Event\\SubmissionEvent;
use Mautic\\FormBundle\\FormEvents;
use Mautic\\LeadBundle\\Entity\\LeadFieldRepository;
use Mautic\\LeadBundle\\Entity\\PointsChangeLog;
use Mautic\\LeadBundle\\Entity\\UtmTag;
use Mautic\\LeadBundle\\Form\\Type\\ActionAddUtmTagsType;
use Mautic\\LeadBundle\\Form\\Type\\ActionRemoveDoNotContact;
use Mautic\\LeadBundle\\Form\\Type\\CompanyChangeScoreActionType;
use Mautic\\LeadBundle\\Form\\Type\\FormSubmitActionPointsChangeType;
use Mautic\\LeadBundle\\Form\\Type\\ListActionType;
use Mautic\\LeadBundle\\Form\\Type\\ModifyLeadTagsType;
use Mautic\\LeadBundle\\Form\\Type\\UpdateLeadActionType;
use Mautic\\LeadBundle\\Helper\\CustomFieldHelper;
use Mautic\\LeadBundle\\Helper\\TokenHelper;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Model\\DoNotContact;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Tracker\\ContactTracker;
use Mautic\\PointBundle\\Model\\PointGroupModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class FormSubscriber implements EventSubscriberInterface
{
    public function __construct(
        protected LeadModel \$leadModel,
        protected ContactTracker \$contactTracker,
        protected IpLookupHelper \$ipLookupHelper,
        protected LeadFieldRepository \$leadFieldRepository,
        private PointGroupModel \$groupModel,
        private DoNotContact \$doNotContact,
        private FieldModel \$leadFieldModel,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            FormEvents::FORM_ON_BUILD                    => [\x27onFormBuilder\x27, 0],
            FormEvents::ON_OBJECT_COLLECT                => [\x27onObjectCollect\x27, 0],
            FormEvents::ON_FIELD_COLLECT                 => [\x27onFieldCollect\x27, 0],
            LeadEvents::LEAD_ON_SEGMENTS_CHANGE          => [\x27onLeadSegmentsChange\x27, 0],
            FormEvents::ON_EXECUTE_SUBMIT_ACTION         => [
                [\x27onFormSubmitActionChangePoints\x27, 0],
                [\x27onFormSubmitActionChangeList\x27, 1],
                [\x27onFormSubmitActionChangeTags\x27, 2],
                [\x27onFormSubmitActionAddUtmTags\x27, 3],
                [\x27onFormSubmitActionScoreContactsCompanies\x27, 4],
                [\x27onFormSubmitActionRemoveFromDoNotContact\x27, 5],
                [\x27onFormSubmitActionUpdateLead\x27, 5],
            ],
        ];
    }

    /**
     * Add a lead generation action to available form submit actions.
     */
    public function onFormBuilder(FormBuilderEvent \$event): void
    {
        \$event->addSubmitAction(\x27lead.pointschange\x27, [
            \x27group\x27       => \x27mautic.lead.lead.submitaction\x27,
            \x27label\x27       => \x27mautic.lead.lead.submitaction.changepoints\x27,
            \x27description\x27 => \x27mautic.lead.lead.submitaction.changepoints_descr\x27,
            \x27formType\x27    => FormSubmitActionPointsChangeType::class,
            \x27formTheme\x27   => \x27@MauticLead/FormTheme/FormActionChangePoints/_formaction_properties_row.html.twig\x27,
            \x27eventName\x27   => FormEvents::ON_EXECUTE_SUBMIT_ACTION,
            \x27template\x27    => \x27@MauticLead/Action/points.html.twig\x27,
        ]);

        \$event->addSubmitAction(\x27lead.changelist\x27, [
            \x27group\x27       => \x27mautic.lead.lead.submitaction\x27,
            \x27label\x27       => \x27mautic.lead.lead.events.changelist\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.changelist_descr\x27,
            \x27formType\x27    => ListActionType::class,
            \x27eventName\x27   => FormEvents::ON_EXECUTE_SUBMIT_ACTION,
            \x27template\x27    => \x27@MauticLead/Action/segments.html.twig\x27,
        ]);

        \$event->addSubmitAction(\x27lead.changetags\x27, [
            \x27group\x27       => \x27mautic.lead.lead.submitaction\x27,
            \x27label\x27       => \x27mautic.lead.lead.events.changetags\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.changetags_descr\x27,
            \x27formType\x27    => ModifyLeadTagsType::class,
            \x27eventName\x27   => FormEvents::ON_EXECUTE_SUBMIT_ACTION,
            \x27template\x27    => \x27@MauticLead/Action/tags.html.twig\x27,
        ]);

        \$event->addSubmitAction(\x27lead.addutmtags\x27, [
            \x27group\x27       => \x27mautic.lead.lead.submitaction\x27,
            \x27label\x27       => \x27mautic.lead.lead.events.addutmtags\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.addutmtags_descr\x27,
            \x27formType\x27    => ActionAddUtmTagsType::class,
            \x27formTheme\x27   => \x27@MauticLead/FormTheme/FormActionAddUtmTags/_formaction_properties_row.html.twig\x27,
            \x27eventName\x27   => FormEvents::ON_EXECUTE_SUBMIT_ACTION,
        ]);

        \$event->addSubmitAction(\x27lead.remove_do_not_contact\x27, [
            \x27group\x27       => \x27mautic.lead.lead.submitaction\x27,
            \x27label\x27       => \x27mautic.lead.lead.events.removedonotcontact\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.removedonotcontact_descr\x27,
            \x27formType\x27    => ActionRemoveDoNotContact::class,
            \x27eventName\x27   => FormEvents::ON_EXECUTE_SUBMIT_ACTION,
        ]);

        \$event->addSubmitAction(\x27lead.scorecontactscompanies\x27, [
            \x27group\x27       => \x27mautic.lead.lead.submitaction\x27,
            \x27label\x27       => \x27mautic.lead.lead.events.changecompanyscore\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.changecompanyscore_descr\x27,
            \x27formType\x27    => CompanyChangeScoreActionType::class,
            \x27eventName\x27   => FormEvents::ON_EXECUTE_SUBMIT_ACTION,
            \x27template\x27    => \x27@MauticLead/Action/points.html.twig\x27,
        ]);

        \$event->addSubmitAction(\x27lead.updatelead\x27, [
            \x27group\x27       => \x27mautic.lead.lead.submitaction\x27,
            \x27label\x27       => \x27mautic.lead.lead.events.updatelead\x27,
            \x27description\x27 => \x27mautic.lead.lead.events.updatelead_descr\x27,
            \x27formType\x27    => UpdateLeadActionType::class,
            \x27formTheme\x27   => \x27@MauticLead/FormTheme/FormActionUpdateLead/_formaction_properties_row.html.twig\x27,
            \x27eventName\x27   => FormEvents::ON_EXECUTE_SUBMIT_ACTION,
        ]);
    }

    public function onObjectCollect(ObjectCollectEvent \$event): void
    {
        \$event->appendObject(new ObjectCrate(\x27contact\x27, \x27mautic.lead.contact\x27));
        \$event->appendObject(new ObjectCrate(\x27company\x27, \x27mautic.core.company\x27));
    }

    public function onFieldCollect(FieldCollectEvent \$event): void
    {
        \$object = \x27contact\x27 === \$event->getObject() ? \x27lead\x27 : \$event->getObject(); // BC conversion.
        \$fields = \$this->leadFieldRepository->getFieldsForObject(\$object);

        foreach (\$fields as \$field) {
            \$event->appendField(
                new FieldCrate(
                    \$field->getAlias(),
                    \$field->getLabel(),
                    \$field->getType(),
                    \$field->getProperties()
                )
            );
        }

        // Add the owner and stage fields to the form
        if (\x27lead\x27 === \$object) {
            \$event->appendField(new FieldCrate(\x27ownerbyemail\x27, \x27mautic.lead.field.ownerbyemail\x27, \x27email\x27, []));
            \$event->appendField(new FieldCrate(\x27ownerbyid\x27, \x27mautic.lead.field.ownerbyid\x27, \x27text\x27, []));
            \$event->appendField(new FieldCrate(\x27stagebyname\x27, \x27mautic.lead.field.stagebyname\x27, \x27text\x27, []));
        }
    }

    public function onFormSubmitActionChangePoints(SubmissionEvent \$event): void
    {
        if (false === \$event->checkContext(\x27lead.pointschange\x27)) {
            return;
        }

        if (!\$contact = \$this->contactTracker->getContact()) {
            return;
        }

        \$form = \$event->getSubmission()->getForm();

        \$pointsChangeLog = new PointsChangeLog();
        \$pointsChangeLog->setType(\x27form\x27);
        \$pointsChangeLog->setEventName(\$form->getId().\x27:\x27.\$form->getName());
        \$pointsChangeLog->setActionName(\$event->getAction()->getName());
        \$pointsChangeLog->setIpAddress(\$this->ipLookupHelper->getIpAddress());
        \$pointsChangeLog->setDateAdded(new \\DateTime());
        \$pointsChangeLog->setLead(\$contact);

        \$oldPoints  = \$contact->getPoints();
        \$properties = \$event->getActionConfig();

        \$operator     = \$properties[\x27operator\x27];
        \$pointGroupId = \$properties[\x27group\x27] ?? null;
        \$pointGroup   = \$pointGroupId ? \$this->groupModel->getEntity(\$pointGroupId) : null;
        \$points       = \$properties[\x27points\x27];

        if (!empty(\$pointGroup)) {
            \$this->groupModel->adjustPoints(\$contact, \$pointGroup, \$points, \$operator);
        } else {
            \$contact->adjustPoints(\$points, \$operator);
        }

        \$newPoints = \$contact->getPoints();

        \$pointsChangeLog->setDelta(\$newPoints - \$oldPoints);
        \$contact->addPointsChangeLog(\$pointsChangeLog);

        \$this->leadModel->saveEntity(\$contact, false);

        \$event->getSubmission()->getLead()->setPoints(\$contact->getPoints());
    }

    public function onFormSubmitActionChangeList(SubmissionEvent \$event): void
    {
        if (false === \$event->checkContext(\x27lead.changelist\x27)) {
            return;
        }

        if (!\$contact = \$this->contactTracker->getContact()) {
            return;
        }

        \$properties = \$event->getAction()->getProperties();
        \$addTo      = \$properties[\x27addToLists\x27] ?? null;
        \$removeFrom = \$properties[\x27removeFromLists\x27] ?? null;

        if (!empty(\$addTo)) {
            \$this->leadModel->addToLists(\$contact, \$addTo);
        }

        if (!empty(\$removeFrom)) {
            \$this->leadModel->removeFromLists(\$contact, \$removeFrom);
        }
    }

    public function onFormSubmitActionChangeTags(SubmissionEvent \$event): void
    {
        if (false === \$event->checkContext(\x27lead.changetags\x27)) {
            return;
        }

        if (!\$contact = \$this->contactTracker->getContact()) {
            return;
        }

        \$properties = \$event->getAction()->getProperties();
        \$addTags    = \$properties[\x27add_tags\x27] ?: [];
        \$removeTags = \$properties[\x27remove_tags\x27] ?: [];

        \$this->leadModel->modifyTags(\$contact, \$addTags, \$removeTags);
    }

    public function onFormSubmitActionAddUtmTags(SubmissionEvent \$event): void
    {
        if (false === \$event->checkContext(\x27lead.addutmtags\x27)) {
            return;
        }

        if (!\$contact = \$this->contactTracker->getContact()) {
            return;
        }

        \$queryReferer = \$queryArray = [];

        parse_str(\$event->getRequest()->server->get(\x27QUERY_STRING\x27), \$queryArray);
        \$refererURL       = \$event->getRequest()->server->get(\x27HTTP_REFERER\x27);
        \$refererParsedUrl = parse_url(\$refererURL);

        if (isset(\$refererParsedUrl[\x27query\x27])) {
            parse_str(\$refererParsedUrl[\x27query\x27], \$queryReferer);
        }

        \$utmValues = new UtmTag();
        \$utmValues->setLead(\$contact);
        \$utmValues->setQuery(\$event->getRequest()->query->all());
        \$utmValues->setReferer(\$refererURL);
        \$utmValues->setUrl(\$event->getRequest()->server->get(\x27REQUEST_URI\x27));
        \$utmValues->setDateAdded(new \\DateTime());
        \$utmValues->setRemoteHost(\$refererParsedUrl[\x27host\x27] ?? null);
        \$utmValues->setUserAgent(\$event->getRequest()->server->get(\x27HTTP_USER_AGENT\x27) ?? null);
        \$utmValues->setUtmCampaign(\$queryArray[\x27utm_campaign\x27] ?? \$queryReferer[\x27utm_campaign\x27] ?? null);
        \$utmValues->setUtmContent(\$queryArray[\x27utm_content\x27] ?? \$queryReferer[\x27utm_content\x27] ?? null);
        \$utmValues->setUtmMedium(\$queryArray[\x27utm_medium\x27] ?? \$queryReferer[\x27utm_medium\x27] ?? null);
        \$utmValues->setUtmSource(\$queryArray[\x27utm_source\x27] ?? \$queryReferer[\x27utm_source\x27] ?? null);
        \$utmValues->setUtmTerm(\$queryArray[\x27utm_term\x27] ?? \$queryReferer[\x27utm_term\x27] ?? null);

        if (\$utmValues->hasUtmTags()) {
            \$this->leadModel->getUtmTagRepository()->saveEntity(\$utmValues);
            \$this->leadModel->setUtmTags(\$utmValues->getLead(), \$utmValues);
        }
    }

    public function onFormSubmitActionScoreContactsCompanies(SubmissionEvent \$event): void
    {
        if (false === \$event->checkContext(\x27lead.scorecontactscompanies\x27)) {
            return;
        }

        if (!\$contact = \$this->contactTracker->getContact()) {
            return;
        }

        \$properties = \$event->getActionConfig();

        if (!empty(\$properties[\x27score\x27])) {
            \$this->leadModel->scoreContactsCompany(\$contact, \$properties[\x27score\x27]);
        }
    }

    public function onFormSubmitActionRemoveFromDoNotContact(SubmissionEvent \$event): void
    {
        if (false === \$event->checkContext(\x27lead.remove_do_not_contact\x27)) {
            return;
        }

        if (\$event->getLead()) {
            \$this->doNotContact->removeDncForContact(\$event->getLead()->getId(), \x27email\x27);
        }
    }

    public function onLeadSegmentsChange(SubmissionEvent \$event): void
    {
        \$properties = \$event->getActionConfig();

        \$lead       = \$this->contactTracker->getContact();
        \$addTo      = \$properties[\x27addToLists\x27];
        \$removeFrom = \$properties[\x27removeFromLists\x27];

        if (!empty(\$addTo)) {
            \$this->leadModel->addToLists(\$lead, \$addTo);
        }

        if (!empty(\$removeFrom)) {
            \$this->leadModel->removeFromLists(\$lead, \$removeFrom);
        }
    }

    public function onFormSubmitActionUpdateLead(SubmissionEvent \$event): void
    {
        if (false === \$event->checkContext(\x27lead.updatelead\x27)) {
            return;
        }

        if (!\$lead = \$this->contactTracker->getContact()) {
            return;
        }

        \$actionValues         = \$event->getActionConfig();
        \$contactFieldMatches  = \$event->getContactFieldMatches();
        \$fields               = \$lead->getFields(true);

        \$mergedValues = array_merge(\$actionValues, array_filter(
            \$contactFieldMatches,
            static fn (\$value) => \x27\x27 !== \$value && null !== \$value
        ));

        \$processedValues = [];
        foreach (\$mergedValues as \$alias => \$value) {
            if (isset(\$fields[\$alias]) && \x27boolean\x27 === \$fields[\$alias][\x27type\x27] && 0 === \$value) {
                // 0 is interpreted as \x27don\x27t change the bool field\x27 instead of setting it to false, so we change the field manually in this step
                \$lead->addUpdatedField(\$alias, 0);
            }
            if (is_string(\$value)) {
                \$processedValue = TokenHelper::findLeadTokens(\$value, \$lead->getProfileFields(), true);
                \$fieldEntity    = \$this->leadFieldModel->getEntityByAlias(\$alias);

                if (\$fieldEntity && (\$charLimit = \$fieldEntity->getCharLengthLimit()) && mb_strlen(\$processedValue) > \$charLimit) {
                    \$processedValue = mb_substr(\$processedValue, 0, \$charLimit);
                }
                \$processedValues[\$alias] = \$processedValue;
            } else {
                \$processedValues[\$alias] = \$value;
            }
        }

        \$this->leadModel->setFieldValues(\$lead, CustomFieldHelper::fieldsValuesTransformer(\$fields, \$processedValues), false);
        \$this->leadModel->saveEntity(\$lead);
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
        return "@bundles/LeadBundle/EventListener/FormSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/FormSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/FormSubscriber.php");
    }
}
