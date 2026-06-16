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

/* @bundles/LeadBundle/Config/config.php */
class __TwigTemplate_7513beca3e3923b0ac265d84c25e3398 extends Template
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

return [
    \x27routes\x27 => [
        \x27main\x27 => [
            \x27mautic_plugin_timeline_index\x27 => [
                \x27path\x27         => \x27/plugin/{integration}/timeline/{page}\x27,
                \x27controller\x27   => \x27Mautic\\LeadBundle\\Controller\\TimelineController::pluginIndexAction\x27,
                \x27requirements\x27 => [
                    \x27integration\x27 => \x27.+\x27,
                ],
            ],
            \x27mautic_plugin_timeline_view\x27 => [
                \x27path\x27         => \x27/plugin/{integration}/timeline/view/{leadId}/{page}\x27,
                \x27controller\x27   => \x27Mautic\\LeadBundle\\Controller\\TimelineController::pluginViewAction\x27,
                \x27requirements\x27 => [
                    \x27integration\x27 => \x27.+\x27,
                    \x27leadId\x27      => \x27\\d+\x27,
                ],
            ],
            \x27mautic_segment_batch_contact_set\x27 => [
                \x27path\x27       => \x27/segments/batch/contact/set\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\BatchSegmentController::setAction\x27,
            ],
            \x27mautic_segment_batch_contact_view\x27 => [
                \x27path\x27       => \x27/segments/batch/contact/view\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\BatchSegmentController::indexAction\x27,
            ],
            \x27mautic_segment_index\x27 => [
                \x27path\x27       => \x27/segments/{page}\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\ListController::indexAction\x27,
            ],
            \x27mautic_segment_action\x27 => [
                \x27path\x27       => \x27/segments/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\ListController::executeAction\x27,
            ],
            \x27mautic_contactfield_index\x27 => [
                \x27path\x27       => \x27/contacts/fields/{page}\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\FieldController::indexAction\x27,
            ],
            \x27mautic_contactfield_action\x27 => [
                \x27path\x27       => \x27/contacts/fields/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\FieldController::executeAction\x27,
            ],
            \x27mautic_contact_index\x27 => [
                \x27path\x27       => \x27/contacts/{page}\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\LeadController::indexAction\x27,
            ],
            \x27mautic_contactnote_index\x27 => [
                \x27path\x27       => \x27/contacts/notes/{leadId}/{page}\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\NoteController::indexAction\x27,
                \x27defaults\x27   => [
                    \x27leadId\x27 => 0,
                ],
                \x27requirements\x27 => [
                    \x27leadId\x27 => \x27\\d+\x27,
                ],
            ],
            \x27mautic_contactnote_action\x27 => [
                \x27path\x27         => \x27/contacts/notes/{leadId}/{objectAction}/{objectId}\x27,
                \x27controller\x27   => \x27Mautic\\LeadBundle\\Controller\\NoteController::executeNoteAction\x27,
                \x27requirements\x27 => [
                    \x27leadId\x27 => \x27\\d+\x27,
                ],
            ],
            \x27mautic_contacttimeline_action\x27 => [
                \x27path\x27         => \x27/contacts/timeline/{leadId}/{page}\x27,
                \x27controller\x27   => \x27Mautic\\LeadBundle\\Controller\\TimelineController::indexAction\x27,
                \x27requirements\x27 => [
                    \x27leadId\x27 => \x27\\d+\x27,
                ],
            ],
            \x27mautic_contact_timeline_export_action\x27 => [
                \x27path\x27         => \x27/contacts/timeline/batchExport/{leadId}\x27,
                \x27controller\x27   => \x27Mautic\\LeadBundle\\Controller\\TimelineController::batchExportAction\x27,
                \x27requirements\x27 => [
                    \x27leadId\x27 => \x27\\d+\x27,
                ],
            ],
            \x27mautic_contact_auditlog_action\x27 => [
                \x27path\x27         => \x27/contacts/auditlog/{leadId}/{page}\x27,
                \x27controller\x27   => \x27Mautic\\LeadBundle\\Controller\\AuditlogController::indexAction\x27,
                \x27requirements\x27 => [
                    \x27leadId\x27 => \x27\\d+\x27,
                ],
            ],
            \x27mautic_contact_auditlog_export_action\x27 => [
                \x27path\x27         => \x27/contacts/auditlog/batchExport/{leadId}\x27,
                \x27controller\x27   => \x27Mautic\\LeadBundle\\Controller\\AuditlogController::batchExportAction\x27,
                \x27requirements\x27 => [
                    \x27leadId\x27 => \x27\\d+\x27,
                ],
            ],
            \x27mautic_contact_export_action\x27 => [
                \x27path\x27         => \x27/contacts/contact/export/{contactId}\x27,
                \x27controller\x27   => \x27Mautic\\LeadBundle\\Controller\\LeadController::contactExportAction\x27,
                \x27requirements\x27 => [
                    \x27contactId\x27 => \x27\\d+\x27,
                ],
            ],
            \x27mautic_import_index\x27 => [
                \x27path\x27       => \x27/{object}/import/{page}\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\ImportController::indexAction\x27,
            ],
            \x27mautic_import_action\x27 => [
                \x27path\x27       => \x27/{object}/import/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\ImportController::executeAction\x27,
            ],
            \x27mautic_contact_action\x27 => [
                \x27path\x27       => \x27/contacts/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\LeadController::executeAction\x27,
            ],
            \x27mautic_company_index\x27 => [
                \x27path\x27       => \x27/companies/{page}\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\CompanyController::indexAction\x27,
            ],
            \x27mautic_company_contacts_list\x27 => [
                \x27path\x27         => \x27/company/{objectId}/contacts/{page}\x27,
                \x27controller\x27   => \x27Mautic\\LeadBundle\\Controller\\CompanyController::contactsListAction\x27,
                \x27requirements\x27 => [
                    \x27objectId\x27 => \x27\\d+\x27,
                ],
            ],
            \x27mautic_company_graph\x27     => [
                \x27path\x27       => \x27/company/graph/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\CompanyController::graphAction\x27,
            ],
            \x27mautic_company_action\x27 => [
                \x27path\x27       => \x27/companies/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\CompanyController::executeAction\x27,
            ],
            \x27mautic_company_export_action\x27 => [
                \x27path\x27         => \x27/companies/company/export/{companyId}\x27,
                \x27controller\x27   => \x27Mautic\\LeadBundle\\Controller\\CompanyController::companyExportAction\x27,
                \x27requirements\x27 => [
                    \x27companyId\x27 => \x27\\d+\x27,
                ],
            ],
            \x27mautic_segment_contacts\x27 => [
                \x27path\x27       => \x27/segment/view/{objectId}/contact/{page}\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\ListController::contactsAction\x27,
            ],
            \x27mautic_contact_stats\x27 => [
                \x27path\x27       => \x27/contacts/view/{objectId}/stats\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\LeadController::contactStatsAction\x27,
            ],
            \x27mautic_contact_export_download\x27 => [
                \x27path\x27       => \x27/contacts/export/download/{fileName}\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\LeadController::downloadExportAction\x27,
            ],
        ],
        \x27api\x27 => [
            \x27mautic_api_contactsstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27contacts\x27,
                \x27path\x27            => \x27/contacts\x27,
                \x27controller\x27      => Mautic\\LeadBundle\\Controller\\Api\\LeadApiController::class,
            ],
            \x27mautic_api_dncaddcontact\x27 => [
                \x27path\x27       => \x27/contacts/{id}/dnc/{channel}/add\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\Api\\LeadApiController::addDncAction\x27,
                \x27method\x27     => \x27POST\x27,
                \x27defaults\x27   => [
                    \x27channel\x27 => \x27email\x27,
                ],
            ],
            \x27mautic_api_dncremovecontact\x27 => [
                \x27path\x27       => \x27/contacts/{id}/dnc/{channel}/remove\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\Api\\LeadApiController::removeDncAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
            \x27mautic_api_getcontactevents\x27 => [
                \x27path\x27       => \x27/contacts/{id}/activity\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\Api\\LeadApiController::getActivityAction\x27,
            ],
            \x27mautic_api_getcontactsevents\x27 => [
                \x27path\x27       => \x27/contacts/activity\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\Api\\LeadApiController::getAllActivityAction\x27,
            ],
            \x27mautic_api_getcontactnotes\x27 => [
                \x27path\x27       => \x27/contacts/{id}/notes\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\Api\\LeadApiController::getNotesAction\x27,
            ],
            \x27mautic_api_getcontactdevices\x27 => [
                \x27path\x27       => \x27/contacts/{id}/devices\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\Api\\LeadApiController::getDevicesAction\x27,
            ],
            \x27mautic_api_getcontactcampaigns\x27 => [
                \x27path\x27       => \x27/contacts/{id}/campaigns\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\Api\\LeadApiController::getCampaignsAction\x27,
            ],
            \x27mautic_api_getcontactssegments\x27 => [
                \x27path\x27       => \x27/contacts/{id}/segments\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\Api\\LeadApiController::getListsAction\x27,
            ],
            \x27mautic_api_getcontactscompanies\x27 => [
                \x27path\x27       => \x27/contacts/{id}/companies\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\Api\\LeadApiController::getCompaniesAction\x27,
            ],
            \x27mautic_api_utmcreateevent\x27 => [
                \x27path\x27       => \x27/contacts/{id}/utm/add\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\Api\\LeadApiController::addUtmTagsAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
            \x27mautic_api_utmremoveevent\x27 => [
                \x27path\x27       => \x27/contacts/{id}/utm/{utmid}/remove\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\Api\\LeadApiController::removeUtmTagsAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
            \x27mautic_api_getcontactowners\x27 => [
                \x27path\x27       => \x27/contacts/list/owners\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\Api\\LeadApiController::getOwnersAction\x27,
            ],
            \x27mautic_api_getcontactfields\x27 => [
                \x27path\x27       => \x27/contacts/list/fields\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\Api\\LeadApiController::getFieldsAction\x27,
            ],
            \x27mautic_api_getcontactsegments\x27 => [
                \x27path\x27       => \x27/contacts/list/segments\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\Api\\ListApiController::getListsAction\x27,
            ],
            \x27mautic_api_segmentsstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27lists\x27,
                \x27path\x27            => \x27/segments\x27,
                \x27controller\x27      => Mautic\\LeadBundle\\Controller\\Api\\ListApiController::class,
            ],
            \x27mautic_api_segmentaddcontact\x27 => [
                \x27path\x27       => \x27/segments/{id}/contact/{leadId}/add\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\Api\\ListApiController::addLeadAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
            \x27mautic_api_segmentaddcontacts\x27 => [
                \x27path\x27       => \x27/segments/{id}/contacts/add\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\Api\\ListApiController::addLeadsAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
            \x27mautic_api_segmentremovecontact\x27 => [
                \x27path\x27       => \x27/segments/{id}/contact/{leadId}/remove\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\Api\\ListApiController::removeLeadAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
            \x27mautic_api_companiesstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27companies\x27,
                \x27path\x27            => \x27/companies\x27,
                \x27controller\x27      => Mautic\\LeadBundle\\Controller\\Api\\CompanyApiController::class,
            ],
            \x27mautic_api_companyaddcontact\x27 => [
                \x27path\x27       => \x27/companies/{companyId}/contact/{contactId}/add\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\Api\\CompanyApiController::addContactAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
            \x27mautic_api_companyremovecontact\x27 => [
                \x27path\x27       => \x27/companies/{companyId}/contact/{contactId}/remove\x27,
                \x27controller\x27 => \x27Mautic\\LeadBundle\\Controller\\Api\\CompanyApiController::removeContactAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
            \x27mautic_api_fieldsstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27fields\x27,
                \x27path\x27            => \x27/fields/{object}\x27,
                \x27controller\x27      => Mautic\\LeadBundle\\Controller\\Api\\FieldApiController::class,
                \x27defaults\x27        => [
                    \x27object\x27 => \x27contact\x27,
                ],
            ],
            \x27mautic_api_notesstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27notes\x27,
                \x27path\x27            => \x27/notes\x27,
                \x27controller\x27      => Mautic\\LeadBundle\\Controller\\Api\\NoteApiController::class,
            ],
            \x27mautic_api_devicesstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27devices\x27,
                \x27path\x27            => \x27/devices\x27,
                \x27controller\x27      => Mautic\\LeadBundle\\Controller\\Api\\DeviceApiController::class,
            ],
            \x27mautic_api_tagsstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27tags\x27,
                \x27path\x27            => \x27/tags\x27,
                \x27controller\x27      => Mautic\\LeadBundle\\Controller\\Api\\TagApiController::class,
            ],
        ],
    ],
    \x27menu\x27 => [
        \x27main\x27 => [
            \x27items\x27 => [
                \x27mautic.lead.leads\x27 => [
                    \x27iconClass\x27 => \x27ri-user-6-fill\x27,
                    \x27access\x27    => [\x27lead:leads:viewown\x27, \x27lead:leads:viewother\x27],
                    \x27route\x27     => \x27mautic_contact_index\x27,
                    \x27priority\x27  => 80,
                ],
                \x27mautic.companies.menu.index\x27 => [
                    \x27route\x27     => \x27mautic_company_index\x27,
                    \x27iconClass\x27 => \x27ri-building-2-fill\x27,
                    \x27access\x27    => [\x27lead:leads:viewother\x27],
                    \x27priority\x27  => 75,
                ],
                \x27mautic.lead.list.menu.index\x27 => [
                    \x27iconClass\x27 => \x27ri-pie-chart-fill\x27,
                    \x27access\x27    => [\x27lead:lists:viewown\x27, \x27lead:lists:viewother\x27],
                    \x27route\x27     => \x27mautic_segment_index\x27,
                    \x27priority\x27  => 70,
                ],
            ],
        ],
        \x27admin\x27 => [
            \x27priority\x27 => 50,
            \x27items\x27    => [
                \x27mautic.lead.field.menu.index\x27 => [
                    \x27id\x27        => \x27mautic_lead_field\x27,
                    \x27iconClass\x27 => \x27ri-input-field\x27,
                    \x27route\x27     => \x27mautic_contactfield_index\x27,
                    \x27access\x27    => \x27lead:fields:full\x27,
                    \x27priority\x27  => 19,
                ],
            ],
        ],
    ],
    \x27categories\x27 => [
        \x27segment\x27 => [
            \x27class\x27 => Mautic\\LeadBundle\\Entity\\LeadList::class,
        ],
    ],
    \x27services\x27 => [
        \x27events\x27 => [
            \x27mautic.lead.serializer.subscriber\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\EventListener\\SerializerSubscriber::class,
                \x27arguments\x27 => [
                    \x27request_stack\x27,
                ],
                \x27tag\x27          => \x27jms_serializer.event_subscriber\x27,
                \x27tagArguments\x27 => [
                    \x27event\x27 => JMS\\Serializer\\EventDispatcher\\Events::POST_SERIALIZE,
                ],
            ],
            \x27mautic.lead.export_scheduled_audit_log_subscriber\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\EventListener\\ContactExportSchedulerAuditLogSubscriber::class,
                \x27arguments\x27 => [
                    \x27mautic.core.model.auditlog\x27,
                    \x27mautic.helper.ip_lookup\x27,
                ],
            ],
            \x27mautic.lead.export_scheduled_logger_subscriber\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\EventListener\\ContactExportSchedulerLoggerSubscriber::class,
                \x27arguments\x27 => [
                    \x27monolog.logger.mautic\x27,
                ],
            ],
            \x27mautic.lead.export_scheduled_notification_subscriber\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\EventListener\\ContactExportSchedulerNotificationSubscriber::class,
                \x27arguments\x27 => [
                    \x27mautic.core.model.notification\x27,
                    \x27translator\x27,
                ],
            ],
            \x27mautic.lead.contact_scheduled_export.subscriber\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\EventListener\\ContactScheduledExportSubscriber::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.model.export_scheduler\x27,
                ],
            ],
        ],
        \x27other\x27 => [
            \x27mautic.validator.leadlistaccess\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Form\\Validator\\Constraints\\LeadListAccessValidator::class,
                \x27arguments\x27 => [\x27mautic.lead.model.list\x27],
                \x27tag\x27       => \x27validator.constraint_validator\x27,
                \x27alias\x27     => \x27leadlist_access\x27,
            ],
            \x27mautic.validator.emailaddress\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Form\\Validator\\Constraints\\EmailAddressValidator::class,
                \x27arguments\x27 => [
                    \x27mautic.validator.email\x27,
                ],
                \x27tag\x27       => \x27validator.constraint_validator\x27,
            ],
            Mautic\\LeadBundle\\Form\\Validator\\Constraints\\FieldAliasKeywordValidator::class => [
                \x27class\x27     => Mautic\\LeadBundle\\Form\\Validator\\Constraints\\FieldAliasKeywordValidator::class,
                \x27tag\x27       => \x27validator.constraint_validator\x27,
                \x27arguments\x27 => [
                    \x27mautic.lead.model.list\x27,
                    \x27mautic.helper.field.alias\x27,
                    \x27@doctrine.orm.entity_manager\x27,
                    \x27translator\x27,
                    \x27mautic.lead.repository.lead_segment_filter_descriptor\x27,
                ],
            ],
            Mautic\\CoreBundle\\Form\\Validator\\Constraints\\FileEncodingValidator::class => [
                \x27class\x27     => Mautic\\CoreBundle\\Form\\Validator\\Constraints\\FileEncodingValidator::class,
                \x27tag\x27       => \x27validator.constraint_validator\x27,
                \x27arguments\x27 => [
                    \x27mautic.lead.model.list\x27,
                    \x27mautic.helper.field.alias\x27,
                ],
            ],
            \x27mautic.lead.constraint.alias\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Form\\Validator\\Constraints\\UniqueUserAliasValidator::class,
                \x27arguments\x27 => [\x27mautic.lead.repository.lead_list\x27, \x27mautic.helper.user\x27],
                \x27tag\x27       => \x27validator.constraint_validator\x27,
                \x27alias\x27     => \x27uniqueleadlist\x27,
            ],
            \x27mautic.lead.validator.custom_field\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Validator\\CustomFieldValidator::class,
                \x27arguments\x27 => [\x27mautic.lead.model.field\x27, \x27translator\x27],
            ],
            \x27mautic.lead_list.constraint.in_use\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Form\\Validator\\Constraints\\SegmentInUseValidator::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.model.list\x27,
                ],
                \x27tag\x27   => \x27validator.constraint_validator\x27,
                \x27alias\x27 => \x27segment_in_use\x27,
            ],
            \x27mautic.lead.validator.lead.list.campaign\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Validator\\SegmentUsedInCampaignsValidator::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.repository.lead_list\x27,
                    \x27translator\x27,
                ],
            ],
            \x27mautic.lead.constraint.validator.lead.list.campaign\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Validator\\Constraints\\SegmentUsedInCampaignsValidator::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.validator.lead.list.campaign\x27,
                ],
                \x27tag\x27       => \x27validator.constraint_validator\x27,
            ],
            \x27mautic.lead.event.dispatcher\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Helper\\LeadChangeEventDispatcher::class,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                ],
            ],
            \x27mautic.lead.merger\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Deduplicate\\ContactMerger::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.model.lead\x27,
                    \x27mautic.lead.repository.merged_records\x27,
                    \x27event_dispatcher\x27,
                    \x27monolog.logger.mautic\x27,
                ],
            ],
            \x27mautic.lead.deduper\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Deduplicate\\ContactDeduper::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.model.field\x27,
                    \x27mautic.lead.field.fields_with_unique_identifier\x27,
                    \x27mautic.lead.merger\x27,
                    \x27mautic.lead.repository.lead\x27,
                ],
            ],
            \x27mautic.lead.helper.primary_company\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Helper\\PrimaryCompanyHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.repository.company_lead\x27,
                ],
            ],
            \x27mautic.lead.validator.length\x27 => [
                \x27class\x27 => Mautic\\LeadBundle\\Validator\\Constraints\\LengthValidator::class,
                \x27tag\x27   => \x27validator.constraint_validator\x27,
            ],
            \x27mautic.lead.segment.stat.dependencies\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\Stat\\SegmentDependencies::class,
                \x27arguments\x27 => [
                    \x27mautic.email.model.email\x27,
                    \x27mautic.campaign.model.campaign\x27,
                    \x27mautic.form.model.action\x27,
                    \x27mautic.lead.model.list\x27,
                    \x27mautic.point.model.triggerevent\x27,
                    \x27mautic.report.model.report\x27,
                ],
            ],
            \x27mautic.lead.segment.stat.chart.query.factory\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\Stat\\SegmentChartQueryFactory::class,
                \x27arguments\x27 => [
                ],
            ],
            \x27mautic.lead.segment.stat.campaign.share\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\Stat\\SegmentCampaignShare::class,
                \x27arguments\x27 => [
                    \x27mautic.campaign.model.campaign\x27,
                    \x27mautic.helper.cache_storage\x27,
                    \x27@doctrine.orm.entity_manager\x27,
                ],
            ],
            \x27mautic.lead.columns.dictionary\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Services\\ContactColumnsDictionary::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.model.field\x27,
                    \x27translator\x27,
                    \x27mautic.helper.core_parameters\x27,
                ],
            ],
            \x27mautic.lead.model.lead_segment_filter_factory\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\ContactSegmentFilterFactory::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.model.lead_segment_schema_cache\x27,
                    \x27@service_container\x27,
                    \x27mautic.lead.model.lead_segment_decorator_factory\x27,
                    \x27event_dispatcher\x27,
                ],
            ],
            \x27mautic.tracker.device\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Tracker\\DeviceTracker::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.service.device_creator_service\x27,
                    \x27mautic.lead.factory.device_detector_factory\x27,
                    \x27mautic.lead.service.device_tracking_service\x27,
                    \x27monolog.logger.mautic\x27,
                ],
            ],
            \x27mautic.lead.field.custom_field_column\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Field\\CustomFieldColumn::class,
                \x27arguments\x27 => [
                    \x27mautic.schema.helper.column\x27,
                    \x27mautic.lead.field.schema_definition\x27,
                    \x27monolog.logger.mautic\x27,
                    \x27mautic.lead.field.lead_field_saver\x27,
                    \x27mautic.lead.field.custom_field_index\x27,
                    \x27mautic.lead.field.dispatcher.field_column_dispatcher\x27,
                    \x27translator\x27,
                ],
            ],
            \x27mautic.lead.field.custom_field_index\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Field\\CustomFieldIndex::class,
                \x27arguments\x27 => [
                    \x27mautic.schema.helper.index\x27,
                    \x27monolog.logger.mautic\x27,
                    \x27mautic.lead.field.fields_with_unique_identifier\x27,
                ],
            ],
            \x27mautic.lead.repository.lead_segment_filter_descriptor\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Services\\ContactSegmentFilterDictionary::class,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                ],
            ],
            \x27mautic.lead.service.segment_dependency_tree_factory\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Services\\SegmentDependencyTreeFactory::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.model.list\x27,
                    \x27router\x27,
                ],
            ],
            \x27mautic.lead.repository.lead_segment_query_builder\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\Query\\ContactSegmentQueryBuilder::class,
                \x27arguments\x27 => [
                    \x27doctrine.orm.entity_manager\x27,
                    \x27mautic.lead.model.random_parameter_name\x27,
                    \x27event_dispatcher\x27,
                ],
            ],
            \x27mautic.lead.model.lead_segment_service\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\ContactSegmentService::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.model.lead_segment_filter_factory\x27,
                    \x27mautic.lead.repository.lead_segment_query_builder\x27,
                    \x27monolog.logger.mautic\x27,
                ],
            ],
            \x27mautic.lead.model.lead_segment_schema_cache\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\TableSchemaColumnsCache::class,
                \x27arguments\x27 => [
                    \x27doctrine.orm.entity_manager\x27,
                    \x27mautic.helper.core_parameters\x27,
                ],
            ],
            \x27mautic.lead.model.relative_date\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\RelativeDate::class,
                \x27arguments\x27 => [
                    \x27translator\x27,
                ],
            ],
            \x27mautic.lead.model.lead_segment_filter_operator\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\ContactSegmentFilterOperator::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.provider.fillterOperator\x27,
                ],
            ],
            \x27mautic.lead.model.lead_segment_decorator_factory\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\Decorator\\DecoratorFactory::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.repository.lead_segment_filter_descriptor\x27,
                    \x27mautic.lead.model.lead_segment_decorator_base\x27,
                    \x27mautic.lead.model.lead_segment_decorator_custom_mapped\x27,
                    \x27mautic.lead.model.lead_segment.decorator.date.optionFactory\x27,
                    \x27mautic.lead.model.lead_segment_decorator_company\x27,
                    \x27event_dispatcher\x27,
                ],
            ],
            \x27mautic.lead.model.lead_segment_decorator_base\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\Decorator\\BaseDecorator::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.model.lead_segment_filter_operator\x27,
                    \x27mautic.lead.repository.lead_segment_filter_descriptor\x27,
                ],
            ],
            \x27mautic.lead.model.lead_segment_decorator_custom_mapped\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\Decorator\\CustomMappedDecorator::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.model.lead_segment_filter_operator\x27,
                    \x27mautic.lead.repository.lead_segment_filter_descriptor\x27,
                ],
            ],
            \x27mautic.lead.model.lead_segment_decorator_company\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\Decorator\\CompanyDecorator::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.model.lead_segment_filter_operator\x27,
                    \x27mautic.lead.repository.lead_segment_filter_descriptor\x27,
                ],
            ],
            \x27mautic.lead.model.lead_segment_decorator_date\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\Decorator\\DateDecorator::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.model.lead_segment_filter_operator\x27,
                    \x27mautic.lead.repository.lead_segment_filter_descriptor\x27,
                ],
            ],
            \x27mautic.lead.model.lead_segment.decorator.date.optionFactory\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\Decorator\\Date\\DateOptionFactory::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.model.lead_segment_decorator_date\x27,
                    \x27mautic.lead.model.relative_date\x27,
                    \x27mautic.lead.model.lead_segment.timezoneResolver\x27,
                ],
            ],
            \x27mautic.lead.model.lead_segment.timezoneResolver\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\Decorator\\Date\\TimezoneResolver::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.core_parameters\x27,
                ],
            ],
            \x27mautic.lead.provider.fillterOperator\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Provider\\FilterOperatorProvider::class,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                    \x27translator\x27,
                ],
            ],
            \x27mautic.lead.provider.typeOperator\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Provider\\TypeOperatorProvider::class,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                    \x27mautic.lead.provider.fillterOperator\x27,
                ],
            ],
            \x27mautic.lead.provider.fieldChoices\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Provider\\FieldChoicesProvider::class,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                ],
            ],
            \x27mautic.lead.provider.formAdjustments\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Provider\\FormAdjustmentsProvider::class,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                ],
            ],
            \x27mautic.lead.model.random_parameter_name\x27 => [
                \x27class\x27 => Mautic\\LeadBundle\\Segment\\RandomParameterName::class,
            ],
            \x27mautic.lead.segment.operator_options\x27 => [
                \x27class\x27 => Mautic\\LeadBundle\\Segment\\OperatorOptions::class,
            ],
            \x27mautic.lead.reportbundle.fields_builder\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Report\\FieldsBuilder::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.model.field\x27,
                    \x27mautic.lead.model.list\x27,
                    \x27mautic.user.model.user\x27,
                    \x27mautic.lead.model.lead\x27,
                    \x27mautic.lead.report.dnc_report_service\x27,
                ],
            ],
            \x27mautic.lead.factory.device_detector_factory\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Tracker\\Factory\\DeviceDetectorFactory\\DeviceDetectorFactory::class,
                \x27arguments\x27 => [
                    \x27mautic.cache.provider\x27,
                ],
            ],
            \x27mautic.lead.service.contact_tracking_service\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Tracker\\Service\\ContactTrackingService\\ContactTrackingService::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.cookie\x27,
                    \x27mautic.lead.repository.lead_device\x27,
                    \x27mautic.lead.repository.lead\x27,
                    \x27mautic.lead.repository.merged_records\x27,
                    \x27request_stack\x27,
                ],
            ],
            \x27mautic.lead.service.device_creator_service\x27 => [
                \x27class\x27 => Mautic\\LeadBundle\\Tracker\\Service\\DeviceCreatorService\\DeviceCreatorService::class,
            ],
            \x27mautic.lead.service.device_tracking_service\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Tracker\\Service\\DeviceTrackingService\\DeviceTrackingService::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.cookie\x27,
                    \x27doctrine.orm.entity_manager\x27,
                    \x27mautic.lead.repository.lead_device\x27,
                    \x27mautic.helper.random\x27,
                    \x27request_stack\x27,
                    \x27mautic.security\x27,
                ],
            ],

            \x27mautic.lead.field.schema_definition\x27 => [
                \x27class\x27 => Mautic\\LeadBundle\\Field\\SchemaDefinition::class,
            ],
            \x27mautic.lead.field.dispatcher.field_save_dispatcher\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Field\\Dispatcher\\FieldSaveDispatcher::class,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                    \x27doctrine.orm.entity_manager\x27,
                ],
            ],
            \x27mautic.lead.field.dispatcher.field_column_dispatcher\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Field\\Dispatcher\\FieldColumnDispatcher::class,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                    \x27mautic.lead.field.settings.background_settings\x27,
                ],
            ],
            \x27mautic.lead.field.dispatcher.field_column_background_dispatcher\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Field\\Dispatcher\\FieldColumnBackgroundJobDispatcher::class,
                \x27arguments\x27 => [
                    \x27event_dispatcher\x27,
                ],
            ],
            \x27mautic.lead.field.fields_with_unique_identifier\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Field\\FieldsWithUniqueIdentifier::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.field.field_list\x27,
                ],
            ],
            \x27mautic.lead.field.field_list\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Field\\FieldList::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.repository.field\x27,
                    \x27translator\x27,
                ],
            ],
            \x27mautic.lead.field.identifier_fields\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Field\\IdentifierFields::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.field.fields_with_unique_identifier\x27,
                    \x27mautic.lead.field.field_list\x27,
                ],
            ],
            \x27mautic.lead.field.lead_field_saver\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Field\\LeadFieldSaver::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.repository.field\x27,
                    \x27mautic.lead.field.dispatcher.field_save_dispatcher\x27,
                ],
            ],
            \x27mautic.lead.field.settings.background_settings\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Field\\Settings\\BackgroundSettings::class,
                \x27arguments\x27 => [
                    \x27mautic.helper.core_parameters\x27,
                ],
            ],
            \x27mautic.lead.field.notification.custom_field\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Field\\Notification\\CustomFieldNotification::class,
                \x27arguments\x27 => [
                    \x27mautic.core.model.notification\x27,
                    \x27mautic.user.model.user\x27,
                    \x27translator\x27,
                ],
            ],

            //  Segment Filter Query builders
            \x27mautic.lead.query.builder.basic\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\Query\\Filter\\BaseFilterQueryBuilder::class,
                \x27arguments\x27 => [\x27mautic.lead.model.random_parameter_name\x27, \x27event_dispatcher\x27],
            ],
            \x27mautic.lead.query.builder.foreign.value\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\Query\\Filter\\ForeignValueFilterQueryBuilder::class,
                \x27arguments\x27 => [\x27mautic.lead.model.random_parameter_name\x27, \x27event_dispatcher\x27],
            ],
            \x27mautic.lead.query.builder.foreign.func\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\Query\\Filter\\ForeignFuncFilterQueryBuilder::class,
                \x27arguments\x27 => [\x27mautic.lead.model.random_parameter_name\x27, \x27event_dispatcher\x27],
            ],
            \x27mautic.lead.query.builder.special.dnc\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\Query\\Filter\\DoNotContactFilterQueryBuilder::class,
                \x27arguments\x27 => [\x27mautic.lead.model.random_parameter_name\x27, \x27event_dispatcher\x27],
            ],
            \x27mautic.lead.query.builder.special.integration\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\Query\\Filter\\IntegrationCampaignFilterQueryBuilder::class,
                \x27arguments\x27 => [\x27mautic.lead.model.random_parameter_name\x27, \x27event_dispatcher\x27],
            ],
            \x27mautic.lead.query.builder.special.sessions\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\Query\\Filter\\SessionsFilterQueryBuilder::class,
                \x27arguments\x27 => [\x27mautic.lead.model.random_parameter_name\x27, \x27event_dispatcher\x27],
            ],
            \x27mautic.lead.query.builder.complex_relation.value\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\Query\\Filter\\ComplexRelationValueFilterQueryBuilder::class,
                \x27arguments\x27 => [\x27mautic.lead.model.random_parameter_name\x27, \x27event_dispatcher\x27],
            ],
            \x27mautic.lead.query.builder.channel_click.value\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Segment\\Query\\Filter\\ChannelClickQueryBuilder::class,
                \x27arguments\x27 => [
                    \x27mautic.lead.model.random_parameter_name\x27,
                    \x27event_dispatcher\x27,
                ],
            ],
        ],
        \x27helpers\x27 => [
            \x27mautic.helper.twig.avatar\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Twig\\Helper\\AvatarHelper::class,
                \x27arguments\x27 => [
                    \x27twig.helper.assets\x27,
                    \x27mautic.helper.paths\x27,
                    \x27mautic.helper.twig.gravatar\x27,
                    \x27mautic.helper.twig.default_avatar\x27,
                ],
                \x27alias\x27 => \x27lead_avatar\x27,
            ],
            \x27mautic.helper.twig.default_avatar\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Twig\\Helper\\DefaultAvatarHelper::class,
                \x27arguments\x27 => [
                    \x27twig.helper.assets\x27,
                ],
                \x27alias\x27 => \x27default_avatar\x27,
            ],
            \x27mautic.helper.field.alias\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Helper\\FieldAliasHelper::class,
                \x27arguments\x27 => [\x27mautic.lead.model.field\x27],
            ],
            \x27mautic.helper.twig.dnc_reason\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Twig\\Helper\\DncReasonHelper::class,
                \x27arguments\x27 => [\x27translator\x27],
                \x27alias\x27     => \x27lead_dnc_reason\x27,
            ],
        ],
        \x27fixtures\x27 => [
            \x27mautic.lead.fixture.company\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\DataFixtures\\ORM\\LoadCompanyData::class,
                \x27tag\x27       => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
                \x27arguments\x27 => [\x27mautic.lead.model.company\x27],
            ],
            \x27mautic.lead.fixture.contact\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\DataFixtures\\ORM\\LoadLeadData::class,
                \x27tag\x27       => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
                \x27arguments\x27 => [\x27mautic.helper.core_parameters\x27],
            ],
            \x27mautic.lead.fixture.segment\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\DataFixtures\\ORM\\LoadLeadListData::class,
                \x27tag\x27       => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
                \x27arguments\x27 => [\x27mautic.lead.model.list\x27],
            ],
            \x27mautic.lead.fixture.category\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\DataFixtures\\ORM\\LoadCategoryData::class,
                \x27tag\x27       => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
            ],
            \x27mautic.lead.fixture.categorizedleadlists\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\DataFixtures\\ORM\\LoadCategorizedLeadListData::class,
                \x27tag\x27       => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
            ],
            \x27mautic.lead.fixture.test.page_hit\x27 => [
                \x27class\x27    => Mautic\\LeadBundle\\Tests\\DataFixtures\\ORM\\LoadPageHitData::class,
                \x27tag\x27      => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
                \x27optional\x27 => true,
            ],
            \x27mautic.lead.fixture.test.segment\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Tests\\DataFixtures\\ORM\\LoadSegmentsData::class,
                \x27tag\x27       => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
                \x27arguments\x27 => [\x27mautic.lead.model.list\x27, \x27mautic.lead.model.lead\x27],
                \x27optional\x27  => true,
            ],
            \x27mautic.lead.fixture.test.click\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Tests\\DataFixtures\\ORM\\LoadClickData::class,
                \x27tag\x27       => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
                \x27arguments\x27 => [\x27mautic.lead.model.list\x27, \x27mautic.lead.model.lead\x27],
                \x27optional\x27  => true,
            ],
            \x27mautic.lead.fixture.test.dnc\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Tests\\DataFixtures\\ORM\\LoadDncData::class,
                \x27tag\x27       => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
                \x27arguments\x27 => [\x27mautic.lead.model.list\x27, \x27mautic.lead.model.lead\x27],
                \x27optional\x27  => true,
            ],
            \x27mautic.lead.fixture.test.tag\x27 => [
                \x27class\x27     => Mautic\\LeadBundle\\Tests\\DataFixtures\\ORM\\LoadTagData::class,
                \x27tag\x27       => Doctrine\\Bundle\\FixturesBundle\\DependencyInjection\\CompilerPass\\FixturesCompilerPass::FIXTURE_TAG,
                \x27optional\x27  => true,
            ],
        ],
    ],
    \x27parameters\x27 => [
        \x27parallel_import_limit\x27               => 1,
        \x27background_import_if_more_rows_than\x27 => 0,
        \x27contact_api_count_cache_ttl\x27         => 5, // in seconds, set null to disable.
        \x27delete_segment_in_background\x27        => false,
        \x27segment_api_count_cache_ttl\x27         => 43200, // 12 hours in seconds
        \x27contact_columns\x27                     => [
            \x270\x27 => \x27name\x27,
            \x271\x27 => \x27email\x27,
            \x272\x27 => \x27location\x27,
            \x273\x27 => \x27stage\x27,
            \x274\x27 => \x27points\x27,
            \x275\x27 => \x27last_active\x27,
            \x276\x27 => \x27id\x27,
        ],
        Mautic\\LeadBundle\\Field\\Settings\\BackgroundSettings::CREATE_CUSTOM_FIELD_IN_BACKGROUND  => false,
        \x27company_unique_identifiers_operator\x27                                                   => Doctrine\\DBAL\\Query\\Expression\\CompositeExpression::TYPE_OR,
        \x27contact_unique_identifiers_operator\x27                                                   => Doctrine\\DBAL\\Query\\Expression\\CompositeExpression::TYPE_OR,
        \x27segment_rebuild_time_warning\x27                                                          => 30,
        \x27segment_build_time_warning\x27                                                            => 30,
        \x27contact_export_in_background\x27                                                          => true,
        \x27contact_export_dir\x27                                                                    => \x27%mautic.application_dir%/media/files/temp\x27,
        \x27contact_export_batch_size\x27                                                             => 20000,
        \x27contact_export_limit\x27                                                                  => 0,
        \x27contact_allow_multiple_companies\x27                                                      => true,
        \x27import_leads_dir\x27                                                                      => \x27%kernel.project_dir%/var/import\x27,
        \x27update_segment_contact_count_in_background\x27                                            => false,
        \x27clear_export_files_after_days\x27                                                         => 7,
    ],
];
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/LeadBundle/Config/config.php";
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
        return new Source("", "@bundles/LeadBundle/Config/config.php", "/var/www/html/mautic/app/bundles/LeadBundle/Config/config.php");
    }
}
