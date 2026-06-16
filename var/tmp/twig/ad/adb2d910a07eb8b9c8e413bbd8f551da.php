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

/* @bundles/LeadBundle/Controller/AjaxController.php */
class __TwigTemplate_b0777b5ac125462c5a71619a85ee170b extends Template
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

namespace Mautic\\LeadBundle\\Controller;

use Mautic\\CampaignBundle\\Membership\\MembershipManager;
use Mautic\\CampaignBundle\\Model\\CampaignModel;
use Mautic\\CoreBundle\\Controller\\AjaxController as CommonAjaxController;
use Mautic\\CoreBundle\\Controller\\AjaxLookupControllerTrait;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\Tree\\JsPlumbFormatter;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\EmailBundle\\Helper\\MailHelper;
use Mautic\\EmailBundle\\Model\\EmailModel;
use Mautic\\LeadBundle\\Entity\\DoNotContact;
use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Entity\\UtmTag;
use Mautic\\LeadBundle\\Event\\ListTypeaheadEvent;
use Mautic\\LeadBundle\\Form\\Type\\FieldType;
use Mautic\\LeadBundle\\Form\\Type\\FilterPropertiesType;
use Mautic\\LeadBundle\\Helper\\FormFieldHelper;
use Mautic\\LeadBundle\\Model\\CompanyModel;
use Mautic\\LeadBundle\\Model\\DoNotContact as DoNotContactModel;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Model\\ListModel;
use Mautic\\LeadBundle\\Provider\\FormAdjustmentsProviderInterface;
use Mautic\\LeadBundle\\Segment\\SegmentFilterIconTrait;
use Mautic\\LeadBundle\\Segment\\Stat\\SegmentCampaignShare;
use Mautic\\LeadBundle\\Services\\ContactColumnsDictionary;
use Mautic\\LeadBundle\\Services\\SegmentDependencyTreeFactory;
use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class AjaxController extends CommonAjaxController
{
    use AjaxLookupControllerTrait;
    use SegmentFilterIconTrait;

    public function userListAction(Request \$request): JsonResponse
    {
        \$filter    = InputHelper::clean(\$request->query->get(\x27filter\x27));
        \$leadModel = \$this->getModel(\x27lead.lead\x27);
        \\assert(\$leadModel instanceof LeadModel);
        \$results   = \$leadModel->getLookupResults(\x27user\x27, \$filter);
        \$dataArray = [];
        foreach (\$results as \$r) {
            \$name        = \$r[\x27firstName\x27].\x27 \x27.\$r[\x27lastName\x27];
            \$dataArray[] = [
                \x27label\x27 => \$name,
                \x27value\x27 => \$r[\x27id\x27],
            ];
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function contactListAction(Request \$request, LeadModel \$model, CorePermissions \$corePermissions): JsonResponse
    {
        \$filter[\x27string\x27] = InputHelper::clean(\$request->query->get(\x27filter\x27));

        // Do not show other\x27s contacts if do not have permission.
        if (!\$corePermissions->isGranted([\x27lead:leads:viewother\x27], \x27MATCH_ONE\x27)) {
            \$filter[\x27force\x27] = \x27 \x27.\$this->translator->trans(\x27mautic.core.searchcommand.ismine\x27);
        }

        \$results = \$model->getLookupResults(\x27contact\x27, \$filter);

        \$results[\x27success\x27] = 1;

        return \$this->sendJsonResponse(\$results);
    }

    public function getLeadIdsByFieldValueAction(Request \$request, LeadModel \$leadModel): JsonResponse
    {
        \$field     = InputHelper::clean(\$request->query->get(\x27field\x27));
        \$value     = InputHelper::clean(\$request->query->all()[\x27value\x27] ?? \x27\x27);
        \$ignore    = (int) \$request->query->get(\x27ignore\x27);
        \$dataArray = [\x27items\x27 => []];

        if (\$field && \$value) {
            \$repo                       = \$leadModel->getRepository();
            \$leads                      = \$repo->getLeadsByFieldValue(\$field, \$value, \$ignore);
            \$dataArray[\x27existsMessage\x27] = \$this->translator->trans(\x27mautic.lead.exists.by.field\x27).\x27: \x27;

            foreach (\$leads as \$lead) {
                \$fields = \$repo->getFieldValues(\$lead->getId());
                \$lead->setFields(\$fields);
                \$name = \$lead->getName();

                if (!\$name) {
                    \$name = \$lead->getEmail();
                }

                if (!\$name) {
                    \$name = \$this->translator->trans(\x27mautic.lead.lead.anonymous\x27);
                }

                \$leadLink = \$this->generateUrl(\x27mautic_contact_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$lead->getId()]);

                \$dataArray[\x27items\x27][] = [
                    \x27name\x27 => \$name,
                    \x27id\x27   => \$lead->getId(),
                    \x27link\x27 => \$leadLink,
                ];
            }
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function fieldListAction(Request \$request): JsonResponse
    {
        \$filter     = InputHelper::clean(\$request->query->get(\x27filter\x27));
        \$fieldAlias = InputHelper::alphanum(\$request->query->get(\x27field\x27), false, null, [\x27_\x27]);
        \$event      = new ListTypeaheadEvent(\$fieldAlias, \$filter);
        \$this->dispatcher->dispatch(\$event);

        return \$this->sendJsonResponse(\$event->getDataArray());
    }

    public function loadSegmentFilterFormAction(
        Request \$request,
        FormFactoryInterface \$formFactory,
        FormAdjustmentsProviderInterface \$formAdjustmentsProvider,
        ListModel \$listModel,
    ): JsonResponse {
        \$fieldAlias  = InputHelper::clean(\$request->request->get(\x27fieldAlias\x27));
        \$fieldObject = InputHelper::clean(\$request->request->get(\x27fieldObject\x27));
        \$operator    = InputHelper::clean(\$request->request->get(\x27operator\x27));
        \$search      = InputHelper::clean(\$request->request->get(\x27search\x27));
        \$filterNum   = (int) \$request->request->get(\x27filterNum\x27);

        \$form = \$formFactory->createNamed(\x27RENAME\x27, FilterPropertiesType::class);

        if (\$fieldAlias && \$operator) {
            \$formAdjustmentsProvider->adjustForm(
                \$form,
                \$fieldAlias,
                \$fieldObject,
                \$operator,
                \$listModel->getChoiceFields(\$search)[\$fieldObject][\$fieldAlias]
            );
        }

        \$formHtml = \$this->renderView(
            \x27@MauticLead/List/filterpropform.html.twig\x27,
            [
                // \x27form\x27 => \$this->setFormTheme(\$form, \x27@MauticLead/List/filterpropform.html.twig\x27, []),
                \x27form\x27 => \$form->createView(),
            ]
        );

        \$formHtml = str_replace(\x27id=\"RENAME\x27, \"id=\\\"leadlist_filters_{\$filterNum}_properties\", \$formHtml);
        \$formHtml = str_replace(\x27name=\"RENAME\x27, \"name=\\\"leadlist[filters][{\$filterNum}][properties]\", \$formHtml);

        return \$this->sendJsonResponse(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27 => \$formHtml,
                ],
            ]
        );
    }

    /**
     * Updates the cache and gets returns updated HTML.
     */
    public function updateSocialProfileAction(Request \$request, IntegrationHelper \$integrationHelper): JsonResponse
    {
        \$dataArray = [\x27success\x27 => 0];
        \$network   = InputHelper::clean(\$request->request->get(\x27network\x27));
        \$leadId    = InputHelper::clean(\$request->request->get(\x27lead\x27));

        if (!empty(\$leadId)) {
            // find the lead
            \$model = \$this->getModel(\x27lead.lead\x27);
            \$lead  = \$model->getEntity(\$leadId);

            if (null !== \$lead && \$this->security->hasEntityAccess(\x27lead:leads:editown\x27, \x27lead:leads:editown\x27, \$lead->getPermissionUser())) {
                \$leadFields        = \$lead->getFields();
                \$socialProfiles    = \$integrationHelper->getUserProfiles(\$lead, \$leadFields, true, \$network);
                \$socialProfileUrls = \$integrationHelper->getSocialProfileUrlRegex(false);
                \$integrations      = [];
                \$socialCount       = count(\$socialProfiles);
                if (empty(\$network) || empty(\$socialCount)) {
                    \$dataArray[\x27completeProfile\x27] = \$this->renderView(
                        \x27@MauticLead/Social/index.html.twig\x27,
                        [
                            \x27socialProfiles\x27    => \$socialProfiles,
                            \x27lead\x27              => \$lead,
                            \x27socialProfileUrls\x27 => \$socialProfileUrls,
                        ]
                    );
                    \$dataArray[\x27socialCount\x27] = \$socialCount;
                } else {
                    foreach (\$socialProfiles as \$name => \$details) {
                        if (\$integrationObject = \$integrationHelper->getIntegrationObject(\$name)) {
                            if (\$template = \$integrationObject->getSocialProfileTemplate()) {
                                \$integrations[\$name][\x27newContent\x27] = \$this->renderView(
                                    \$template,
                                    [
                                        \x27lead\x27              => \$lead,
                                        \x27details\x27           => \$details,
                                        \x27integrationName\x27   => \$name,
                                        \x27socialProfileUrls\x27 => \$socialProfileUrls,
                                    ]
                                );
                            }
                        }
                    }
                    \$dataArray[\x27profiles\x27] = \$integrations;
                }

                \$dataArray[\x27success\x27] = 1;
            }
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    /**
     * Clears the cache for a network.
     */
    public function clearSocialProfileAction(Request \$request, IntegrationHelper \$helper): JsonResponse
    {
        \$dataArray = [\x27success\x27 => 0];
        \$network   = InputHelper::clean(\$request->request->get(\x27network\x27));
        \$leadId    = InputHelper::clean(\$request->request->get(\x27lead\x27));

        if (!empty(\$leadId)) {
            // find the lead
            \$model = \$this->getModel(\x27lead.lead\x27);
            \$lead  = \$model->getEntity(\$leadId);

            if (null !== \$lead && \$this->security->hasEntityAccess(\x27lead:leads:editown\x27, \x27lead:leads:editown\x27, \$lead->getPermissionUser())) {
                \$dataArray[\x27success\x27] = 1;
                \$socialProfiles       = \$helper->clearIntegrationCache(\$lead, \$network);
                \$socialCount          = count(\$socialProfiles);

                if (empty(\$socialCount)) {
                    \$dataArray[\x27completeProfile\x27] = \$this->renderView(
                        \x27@MauticLead/Social/index.html.twig\x27,
                        [
                            \x27socialProfiles\x27    => \$socialProfiles,
                            \x27lead\x27              => \$lead,
                            \x27socialProfileUrls\x27 => \$helper->getSocialProfileUrlRegex(false),
                        ]
                    );
                }

                \$dataArray[\x27socialCount\x27] = \$socialCount;
            }
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function toggleLeadListAction(Request \$request, LeadModel \$leadModel, ListModel \$listModel): JsonResponse
    {
        \$dataArray = [\x27success\x27 => 0];
        \$leadId    = (int) \$request->request->get(\x27leadId\x27);
        \$listId    = (int) \$request->request->get(\x27listId\x27);
        \$action    = InputHelper::clean(\$request->request->get(\x27listAction\x27));

        if (!empty(\$leadId) && !empty(\$listId) && in_array(\$action, [\x27remove\x27, \x27add\x27])) {
            \$lead = \$leadModel->getEntity(\$leadId);
            \$list = \$listModel->getEntity(\$listId);

            if (null !== \$lead && null !== \$list) {
                \$class = \x27add\x27 == \$action ? \x27addToLists\x27 : \x27removeFromLists\x27;
                \$leadModel->\$class(\$lead, \$list);
                \$dataArray[\x27success\x27] = 1;
            }
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function togglePreferredLeadChannelAction(Request \$request, LeadModel \$leadModel, DoNotContactModel \$doNotContact): JsonResponse
    {
        \$dataArray = [\x27success\x27 => 0];
        \$leadId    = (int) \$request->request->get(\x27leadId\x27);
        \$channel   = InputHelper::clean(\$request->request->get(\x27channel\x27));
        \$action    = InputHelper::clean(\$request->request->get(\x27channelAction\x27));

        if (!empty(\$leadId) && !empty(\$channel) && in_array(\$action, [\x27remove\x27, \x27add\x27])) {
            \$lead = \$leadModel->getEntity(\$leadId);

            if (null !== \$lead) {
                if (\x27remove\x27 === \$action) {
                    \$doNotContact->addDncForContact(\$leadId, \$channel, DoNotContact::MANUAL, \x27user\x27);
                } elseif (\x27add\x27 === \$action) {
                    \$doNotContact->removeDncForContact(\$leadId, \$channel);
                    \$this->addFlashMessage(\x27mautic.lead.event.donotcontact_channel_contactable\x27, [\x27%channel%\x27 => \$channel], FlashBag::LEVEL_SUCCESS);
                    \$dataArray[\x27flashes\x27] = \$this->getFlashContent();
                }
                \$dataArray[\x27success\x27] = 1;
            }
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function toggleLeadCampaignAction(Request \$request, MembershipManager \$membershipManager, LeadModel \$leadModel, CampaignModel \$campaignModel): JsonResponse
    {
        \$dataArray  = [\x27success\x27 => 0];
        \$leadId     = (int) \$request->request->get(\x27leadId\x27);
        \$campaignId = (int) \$request->request->get(\x27campaignId\x27);
        \$action     = InputHelper::clean(\$request->request->get(\x27campaignAction\x27));

        if (empty(\$leadId) || empty(\$campaignId) || !in_array(\$action, [\x27remove\x27, \x27add\x27])) {
            return \$this->sendJsonResponse(\$dataArray);
        }
        \$lead     = \$leadModel->getEntity(\$leadId);
        \$campaign = \$campaignModel->getEntity(\$campaignId);

        if (null === \$lead || null === \$campaign) {
            return \$this->sendJsonResponse(\$dataArray);
        }

        if (\x27add\x27 === \$action) {
            \$membershipManager->addContact(\$lead, \$campaign);
        }

        if (\x27remove\x27 === \$action) {
            \$membershipManager->removeContact(\$lead, \$campaign);
        }

        \$dataArray[\x27success\x27] = 1;

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function toggleCompanyLeadAction(Request \$request, LeadModel \$leadModel, CompanyModel \$companyModel): JsonResponse
    {
        \$dataArray = [\x27success\x27 => 0];
        \$leadId    = (int) \$request->request->get(\x27leadId\x27);
        \$companyId = (int) \$request->request->get(\x27companyId\x27);
        \$action    = InputHelper::clean(\$request->request->get(\x27companyAction\x27));

        if (!empty(\$leadId) && !empty(\$companyId) && in_array(\$action, [\x27remove\x27, \x27add\x27])) {
            \$lead    = \$leadModel->getEntity(\$leadId);
            \$company = \$companyModel->getEntity(\$companyId);

            if (null !== \$lead && null !== \$company) {
                \$class = \x27add\x27 == \$action ? \x27addLeadToCompany\x27 : \x27removeLeadFromCompany\x27;
                \$companyModel->\$class(\$company, \$lead);
                \$dataArray[\x27success\x27] = 1;
            }
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function getImportProgressAction(Request \$request): JsonResponse
    {
        \$dataArray = [\x27success\x27 => 1];

        if (\$this->security->isGranted(\x27lead:leads:create\x27)) {
            \$session               = \$request->getSession();
            \$dataArray[\x27progress\x27] = \$session->get(\x27mautic.lead.import.progress\x27, [0, 0]);
            \$dataArray[\x27percent\x27]  = (\$dataArray[\x27progress\x27][1]) ? ceil((\$dataArray[\x27progress\x27][0] / \$dataArray[\x27progress\x27][1]) * 100) : 100;
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function removeBounceStatusAction(Request \$request, DoNotContactModel \$doNotContact, EmailModel \$emailModel): JsonResponse
    {
        \$dataArray   = [\x27success\x27 => 0];
        \$dncId       = \$request->request->get(\x27id\x27);
        \$channel     = \$request->request->get(\x27channel\x27, \x27email\x27);

        if (!empty(\$dncId)) {
            /** @var DoNotContact \$dnc */
            \$dnc = \$this->doctrine->getManager()->getRepository(DoNotContact::class)->findOneBy(
                [
                    \x27id\x27 => \$dncId,
                ]
            );

            \$lead = \$dnc->getLead();
            if (\$lead) {
                // Use lead model to trigger listeners
                \$doNotContact->removeDncForContact(\$lead->getId(), \$channel);
                \$this->addFlashMessage(\x27mautic.lead.event.donotcontact_channel_contactable\x27, [\x27%channel%\x27 => \$channel], FlashBag::LEVEL_SUCCESS);
                \$dataArray[\x27flashes\x27] = \$this->getFlashContent();
            } else {
                \$emailModel->getRepository()->deleteDoNotEmailEntry(\$dncId);
            }

            \$dataArray[\x27success\x27] = 1;
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    /**
     * Get the rows for new leads.
     *
     * @return array|JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse
     */
    public function getNewLeadsAction(Request \$request, ContactColumnsDictionary \$contactColumnsDictionary, LeadModel \$model)
    {
        \$dataArray = [\x27success\x27 => 0];
        \$maxId     = \$request->get(\x27maxId\x27);

        if (!empty(\$maxId)) {
            // set some permissions
            \$permissions = \$this->security->isGranted(
                [
                    \x27lead:leads:viewown\x27,
                    \x27lead:leads:viewother\x27,
                    \x27lead:leads:create\x27,
                    \x27lead:leads:editown\x27,
                    \x27lead:leads:editother\x27,
                    \x27lead:leads:deleteown\x27,
                    \x27lead:leads:deleteother\x27,
                ],
                \x27RETURN_ARRAY\x27
            );

            if (!\$permissions[\x27lead:leads:viewown\x27] && !\$permissions[\x27lead:leads:viewother\x27]) {
                return \$this->accessDenied(true);
            }

            \$session    = \$request->getSession();
            \$search     = \$session->get(\x27mautic.lead.filter\x27, \x27\x27);
            \$filter     = [\x27string\x27 => \$search, \x27force\x27 => []];
            \$translator = \$this->translator;
            \$anonymous  = \$translator->trans(\x27mautic.lead.lead.searchcommand.isanonymous\x27);
            \$mine       = \$translator->trans(\x27mautic.core.searchcommand.ismine\x27);
            \$indexMode  = \$session->get(\x27mautic.lead.indexmode\x27, \x27list\x27);

            \$session->set(\x27mautic.lead.indexmode\x27, \$indexMode);

            // (strpos(\$search, \"\$isCommand:\$anonymous\") === false && strpos(\$search, \"\$listCommand:\") === false)) ||
            if (\x27list\x27 != \$indexMode) {
                // remove anonymous leads unless requested to prevent clutter
                \$filter[\x27force\x27][] = \"!\$anonymous\";
            }

            if (!\$permissions[\x27lead:leads:viewother\x27]) {
                \$filter[\x27force\x27][] = \$mine;
            }

            \$filter[\x27force\x27][] = [
                \x27column\x27 => \x27l.id\x27,
                \x27expr\x27   => \x27gt\x27,
                \x27value\x27  => \$maxId,
            ];

            \$results = \$model->getEntities(
                [
                    \x27filter\x27         => \$filter,
                    \x27withTotalCount\x27 => true,
                ]
            );
            \$count = \$results[\x27count\x27];

            if (!empty(\$count)) {
                // Get the max ID of the latest lead added
                \$maxLeadId = \$model->getRepository()->getMaxLeadId();

                // We need the EmailRepository to check if a lead is flagged as do not contact
                /** @var \\Mautic\\EmailBundle\\Entity\\EmailRepository \$emailRepo */
                \$emailRepo          = \$this->getModel(\x27email\x27)->getRepository();
                \$indexMode          = \$request->get(\x27view\x27, \$session->get(\x27mautic.lead.indexmode\x27, \x27list\x27));
                \$template           = (\x27list\x27 == \$indexMode) ? \x27list_rows\x27 : \x27grid_cards\x27;
                \$dataArray[\x27leads\x27] = \$this->render(
                    \"@MauticLead/Lead/{\$template}.html.twig\",
                    [
                        \x27items\x27         => \$results[\x27results\x27],
                        \x27noContactList\x27 => \$emailRepo->getDoNotEmailList(array_keys(\$results[\x27results\x27])),
                        \x27permissions\x27   => \$permissions,
                        \x27security\x27      => \$this->security,
                        \x27highlight\x27     => true,
                        \x27currentList\x27   => null,
                        \x27columns\x27       => \$contactColumnsDictionary->getColumns(),
                    ]
                )->getContent();
                \$dataArray[\x27indexMode\x27] = \$indexMode;
                \$dataArray[\x27maxId\x27]     = \$maxLeadId;
                \$dataArray[\x27success\x27]   = 1;
            }
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function getEmailTemplateAction(Request \$request, EmailModel \$model, MailHelper \$mailHelper): JsonResponse
    {
        \$data    = [\x27success\x27 => 1, \x27body\x27 => \x27\x27, \x27subject\x27 => \x27\x27];
        \$emailId = \$request->query->get(\x27template\x27);

        /** @var \\Mautic\\EmailBundle\\Entity\\Email \$email */
        \$email = \$model->getEntity(\$emailId);

        if (null !== \$email
            && \$this->security->hasEntityAccess(
                \x27email:emails:viewown\x27,
                \x27email:emails:viewother\x27,
                \$email->getCreatedBy()
            )
        ) {
            \$mailHelper->setEmail(\$email, true, [], true);

            \$data[\x27body\x27]    = \$mailHelper->getBody();
            \$data[\x27subject\x27] = \$mailHelper->getSubject();
        }

        return \$this->sendJsonResponse(\$data);
    }

    public function updateLeadTagsAction(Request \$request, LeadModel \$leadModel): JsonResponse
    {
        \$post        = \$request->request->all()[\x27lead_tags\x27] ?? [];
        \$lead        = \$leadModel->getEntity((int) \$post[\x27id\x27]);
        \$updatedTags = (!empty(\$post[\x27tags\x27]) && is_array(\$post[\x27tags\x27])) ? \$post[\x27tags\x27] : [];
        \$data        = [\x27success\x27 => 0];

        if (null !== \$lead && \$this->security->hasEntityAccess(\x27lead:leads:editown\x27, \x27lead:leads:editother\x27, \$lead->getPermissionUser())) {
            \$leadModel->setTags(\$lead, \$updatedTags, true);

            /** @var \\Doctrine\\ORM\\PersistentCollection \$leadTags */
            \$leadTags    = \$lead->getTags();
            \$leadTagKeys = \$leadTags->getKeys();

            // Get an updated list of tags
            \$tags       = \$leadModel->getTagRepository()->getSimpleList(null, [], \x27tag\x27);
            \$tagOptions = \x27\x27;

            foreach (\$tags as \$tag) {
                \$selected = (in_array(\$tag[\x27label\x27], \$leadTagKeys)) ? \x27 selected=\"selected\"\x27 : \x27\x27;
                \$tagOptions .= \x27<option\x27.\$selected.\x27 value=\"\x27.\$tag[\x27value\x27].\x27\">\x27.\$tag[\x27label\x27].\x27</option>\x27;
            }

            \$data[\x27success\x27] = 1;
            \$data[\x27tags\x27]    = \$tagOptions;
        }

        return \$this->sendJsonResponse(\$data);
    }

    public function addLeadTagsAction(Request \$request, LeadModel \$leadModel): JsonResponse
    {
        \$tags = \$request->request->get(\x27tags\x27);
        \$tags = json_decode(\$tags, true);

        if (is_array(\$tags)) {
            \$newTags = [];

            foreach (\$tags as \$tag) {
                if (!is_numeric(\$tag)) {
                    \$newTags[] = \$leadModel->getTagRepository()->getTagByNameOrCreateNewOne(\$tag);
                }
            }

            if (!empty(\$newTags)) {
                \$leadModel->getTagRepository()->saveEntities(\$newTags);
            }

            // Get an updated list of tags
            \$allTags    = \$leadModel->getTagRepository()->getSimpleList(null, [], \x27tag\x27);
            \$tagOptions = \x27\x27;

            foreach (\$allTags as \$tag) {
                \$selected = (in_array(\$tag[\x27value\x27], \$tags) || in_array(\$tag[\x27label\x27], \$tags)) ? \x27 selected=\"selected\"\x27 : \x27\x27;
                \$tagOptions .= \x27<option\x27.\$selected.\x27 value=\"\x27.\$tag[\x27value\x27].\x27\">\x27.\$tag[\x27label\x27].\x27</option>\x27;
            }

            \$data = [
                \x27success\x27 => 1,
                \x27tags\x27    => \$tagOptions,
            ];
        } else {
            \$data = [\x27success\x27 => 0];
        }

        return \$this->sendJsonResponse(\$data);
    }

    public function addLeadUtmTagsAction(Request \$request, LeadModel \$leadModel): JsonResponse
    {
        \$utmTags = \$request->request->get(\x27utmtags\x27);
        \$utmTags = json_decode(\$utmTags, true);

        if (is_array(\$utmTags)) {
            \$newUtmTags = [];
            foreach (\$utmTags as \$utmTag) {
                if (!is_numeric(\$utmTag)) {
                    // New tag
                    \$utmTagEntity = new UtmTag();
                    \$utmTagEntity->setUtmTag(InputHelper::clean(\$utmTag));
                    \$newUtmTags[] = \$utmTagEntity;
                }
            }

            if (!empty(\$newUtmTags)) {
                \$leadModel->getUtmTagRepository()->saveEntities(\$newUtmTags);
            }

            // Get an updated list of tags
            \$allUtmTags    = \$leadModel->getUtmTagRepository()->getSimpleList(null, [], \x27utmtag\x27);
            \$utmTagOptions = \x27\x27;

            foreach (\$allUtmTags as \$utmTag) {
                \$selected = (in_array(\$utmTag[\x27value\x27], \$utmTags) || in_array(\$utmTag[\x27label\x27], \$utmTags)) ? \x27 selected=\"selected\"\x27 : \x27\x27;
                \$utmTagOptions .= \x27<option\x27.\$selected.\x27 value=\"\x27.\$utmTag[\x27value\x27].\x27\">\x27.\$utmTag[\x27label\x27].\x27</option>\x27;
            }

            \$data = [
                \x27success\x27 => 1,
                \x27tags\x27    => \$utmTagOptions,
            ];
        } else {
            \$data = [\x27success\x27 => 0];
        }

        return \$this->sendJsonResponse(\$data);
    }

    public function reorderAction(Request \$request, FieldModel \$model): JsonResponse
    {
        \$dataArray = [\x27success\x27 => 0];
        \$order     = InputHelper::clean(\$request->request->get(\x27field\x27));
        \$page      = (int) \$request->get(\x27page\x27);
        \$limit     = (int) \$request->get(\x27limit\x27);

        if (!empty(\$order)) {
            \$startAt = (\$page > 1) ? (\$page * \$limit) + 1 : 1;
            \$model->reorderFieldsByList(\$order, \$startAt);
            \$dataArray[\x27success\x27] = 1;
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function updateLeadFieldValuesAction(Request \$request, LeadModel \$leadModel): JsonResponse
    {
        \$alias     = InputHelper::clean(\$request->request->get(\x27alias\x27));
        \$operator  = InputHelper::clean(\$request->request->get(\x27operator\x27));
        \$changed   = InputHelper::clean(\$request->request->get(\x27changed\x27));
        \$dataArray = [\x27success\x27 => 0, \x27options\x27 => null, \x27optionsAttr\x27 => [], \x27operators\x27 => null, \x27disabled\x27 => false];
        \$leadField = \$this->getModel(\x27lead.field\x27)->getRepository()->findOneBy([\x27alias\x27 => \$alias]);

        if (\$leadField) {
            \$options       = null;
            \$leadFieldType = \$leadField->getType();

            \$properties = \$leadField->getProperties();
            if (!empty(\$properties[\x27list\x27])) {
                // Lookup/Select options
                \$options = FormFieldHelper::parseList(\$properties[\x27list\x27]);
            } elseif (!empty(\$properties) && \x27boolean\x27 == \$leadFieldType) {
                // Boolean options
                \$options = [
                    0 => \$properties[\x27no\x27],
                    1 => \$properties[\x27yes\x27],
                ];
            } else {
                switch (\$leadFieldType) {
                    case \x27country\x27:
                        \$options = FormFieldHelper::getCountryChoices();
                        break;
                    case \x27region\x27:
                        \$options = FormFieldHelper::getRegionChoices();
                        break;
                    case \x27timezone\x27:
                        \$options = FormFieldHelper::getTimezonesChoices();
                        break;
                    case \x27locale\x27:
                        \$options = array_flip(FormFieldHelper::getLocaleChoices());
                        break;
                    case \x27date\x27:
                    case \x27datetime\x27:
                        if (\x27date\x27 == \$operator) {
                            \$fieldHelper = new FormFieldHelper();
                            \$fieldHelper->setTranslator(\$this->translator);
                            \$options = \$fieldHelper->getDateChoices();
                            \$options = array_merge(
                                [
                                    \x27custom\x27 => \$this->translator->trans(\x27mautic.campaign.event.timed.choice.custom\x27),
                                ],
                                \$options
                            );

                            \$dataArray[\x27optionsAttr\x27][\x27custom\x27] = [
                                \x27data-custom\x27 => 1,
                            ];
                        }
                        break;
                    default:
                        \$options = (!empty(\$properties)) ? \$properties : [];
                }
            }

            \$dataArray[\x27fieldType\x27] = \$leadFieldType;
            \$dataArray[\x27options\x27]   = \$options;

            if (\x27field\x27 === \$changed) {
                \$dataArray[\x27operators\x27] = \$leadModel->getOperatorsForFieldType(\$leadFieldType, [\x27date\x27]);
                foreach (\$dataArray[\x27operators\x27] as \$value => \$label) {
                    \$dataArray[\x27operators\x27][\$value] = \$this->translator->trans(\$label);
                }
                \$operator = array_key_first(\$dataArray[\x27operators\x27]);
            }

            \$disabled = false;
            switch (\$operator) {
                case \x27empty\x27:
                case \x27!empty\x27:
                    \$disabled             = true;
                    \$dataArray[\x27options\x27] = null;
                    break;
                case \x27regexp\x27:
                case \x27!regexp\x27:
                    \$dataArray[\x27options\x27] = null;
                    break;
            }
            \$dataArray[\x27disabled\x27] = \$disabled;
        }

        \$dataArray[\x27success\x27] = 1;

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function setAsPrimaryCompanyAction(Request \$request, LeadModel \$leadModel): JsonResponse
    {
        \$dataArray[\x27success\x27] = 1;
        \$companyId            = InputHelper::clean(\$request->request->get(\x27companyId\x27));
        \$leadId               = InputHelper::clean(\$request->request->get(\x27leadId\x27));

        \$primaryCompany = \$leadModel->setPrimaryCompany(\$companyId, \$leadId);

        \$dataArray = array_merge(\$dataArray, \$primaryCompany);

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function getCampaignShareStatsAction(Request \$request, SegmentCampaignShare \$segmentCampaignShareService): JsonResponse
    {
        \$ids      = \$request->query->all()[\x27ids\x27] ?? [];
        \$entityid = \$request->query->get(\x27entityId\x27);

        \$data = \$segmentCampaignShareService->getCampaignsSegmentShare((int) \$entityid, \$ids);

        \$data = [
            \x27success\x27 => 1,
            \x27stats\x27   => \$data,
        ];

        return new JsonResponse(\$data);
    }

    /**
     * @throws \\Exception
     */
    public function getLeadCountAction(Request \$request, ListModel \$model): JsonResponse
    {
        \$id = (int) InputHelper::clean(\$request->get(\x27id\x27));

        \$leadList = \$model->getEntity(\$id);
        if (!\$leadList) {
            return new JsonResponse(\$this->prepareJsonResponse(0, false), Response::HTTP_NOT_FOUND);
        }

        \$leadCounts = \$model->getSegmentContactCount([\$id]);
        \$leadCount  = \$leadCounts[\$id];

        return new JsonResponse(
            \$this->prepareJsonResponse(
                \$leadCount,
                \$leadList->needsRebuild(),
            )
        );
    }

    public function getSegmentDependencyTreeAction(Request \$request, SegmentDependencyTreeFactory \$segmentDependencyTreeFactory, ListModel \$model): JsonResponse
    {
        \$id      = (int) \$request->get(\x27id\x27);
        \$segment = \$model->getEntity(\$id);

        if (!\$segment) {
            return new JsonResponse([\x27message\x27 => \"Segment {\$id} could not be found.\"], Response::HTTP_NOT_FOUND);
        }

        \$parentNode = \$segmentDependencyTreeFactory->buildTree(\$segment);
        \$formatter  = new JsPlumbFormatter();

        return new JsonResponse(\$formatter->format(\$parentNode));
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareJsonResponse(int \$leadCount, bool \$needsRebuild): array
    {
        return [
            \x27html\x27      => \$this->translator->trans(
                \$needsRebuild ? \x27mautic.lead.list.building\x27 : \x27mautic.lead.list.viewleads_count\x27,
                [\x27%count%\x27 => \$leadCount]
            ),
            \x27className\x27 => sprintf(\x27label %s col-count\x27, \$needsRebuild ? \x27label-info\x27 : \x27label-gray\x27),
            \x27leadCount\x27 => \$leadCount,
        ];
    }

    public function removeTagFromLeadAction(Request \$request, LeadModel \$leadModel): JsonResponse
    {
        \$leadId    = (int) \$request->request->get(\x27leadId\x27);
        \$tagId     = (int) \$request->request->get(\x27tagId\x27);

        if (!empty(\$leadId) && !empty(\$tagId)) {
            \$leadModel->removeTagFromLead(\$leadId, \$tagId);
        }

        return \$this->sendJsonResponse([]);
    }

    public function updateLeadFieldOrderChoiceListAction(Request \$request): Response
    {
        \$object = InputHelper::clean(\$request->request->get(\x27object\x27));
        \$group  = InputHelper::clean(\$request->request->get(\x27group\x27));
        \$field  = new LeadField();
        \$field->setObject(\$object);
        \$field->setGroup(\$group);
        \$form = \$this->createForm(FieldType::class, \$field);

        return \$this->render(
            \x27@MauticLead/Field/_field_order.html.twig\x27,
            [
                \x27form\x27 => \$form->createView(),
            ]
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
        return "@bundles/LeadBundle/Controller/AjaxController.php";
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
        return new Source("", "@bundles/LeadBundle/Controller/AjaxController.php", "/var/www/html/mautic/app/bundles/LeadBundle/Controller/AjaxController.php");
    }
}
