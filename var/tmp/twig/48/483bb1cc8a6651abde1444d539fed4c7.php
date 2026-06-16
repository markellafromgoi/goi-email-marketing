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

/* @bundles/LeadBundle/Controller/LeadController.php */
class __TwigTemplate_8dba6d5f1dd39fc0fb9601f494dacf82 extends Template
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

use Doctrine\\Common\\Collections\\ArrayCollection;
use Mautic\\CampaignBundle\\Membership\\MembershipManager;
use Mautic\\CoreBundle\\Cache\\ResultCacheOptions;
use Mautic\\CoreBundle\\Controller\\FormController;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\ExportHelper;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\IteratorExportDataModel;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\EmailBundle\\Helper\\MailHelper;
use Mautic\\EmailBundle\\Model\\EmailModel;
use Mautic\\LeadBundle\\DataObject\\LeadManipulator;
use Mautic\\LeadBundle\\Deduplicate\\ContactMerger;
use Mautic\\LeadBundle\\Deduplicate\\Exception\\SameContactException;
use Mautic\\LeadBundle\\Entity\\DoNotContact;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\LeadDevice;
use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Entity\\LeadRepository;
use Mautic\\LeadBundle\\Entity\\PointsChangeLog;
use Mautic\\LeadBundle\\Event\\ContactExportEvent;
use Mautic\\LeadBundle\\Event\\ContactExportSchedulerEvent;
use Mautic\\LeadBundle\\Form\\Type\\BatchType;
use Mautic\\LeadBundle\\Form\\Type\\ContactGroupPointsType;
use Mautic\\LeadBundle\\Form\\Type\\DncType;
use Mautic\\LeadBundle\\Form\\Type\\EmailType;
use Mautic\\LeadBundle\\Form\\Type\\MergeType;
use Mautic\\LeadBundle\\Form\\Type\\OwnerType;
use Mautic\\LeadBundle\\Form\\Type\\StageType;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Model\\CompanyModel;
use Mautic\\LeadBundle\\Model\\ContactExportSchedulerModel;
use Mautic\\LeadBundle\\Model\\DoNotContact as DoNotContactModel;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Model\\ListModel;
use Mautic\\LeadBundle\\Model\\NoteModel;
use Mautic\\LeadBundle\\Services\\ContactColumnsDictionary;
use Mautic\\LeadBundle\\Twig\\Helper\\AvatarHelper;
use Mautic\\PluginBundle\\Entity\\IntegrationEntity;
use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Mautic\\PointBundle\\Model\\PointGroupModel;
use Mautic\\UserBundle\\Model\\UserModel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormError;
use Symfony\\Component\\HttpFoundation\\File\\Exception\\FileNotFoundException;
use Symfony\\Component\\HttpFoundation\\File\\UploadedFile;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Security\\Core\\Authentication\\Token\\Storage\\TokenStorageInterface;

class LeadController extends FormController
{
    use LeadDetailsTrait;
    use FrequencyRuleTrait;

    /**
     * @param int \$page
     *
     * @return JsonResponse|Response
     */
    public function indexAction(
        Request \$request,
        DoNotContactModel \$leadDNCModel,
        ContactColumnsDictionary \$contactColumnsDictionary,
        \$page = 1,
    ) {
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
                \x27lead:imports:view\x27,
                \x27lead:imports:create\x27,
            ],
            \x27RETURN_ARRAY\x27
        );

        if (!\$permissions[\x27lead:leads:viewown\x27] && !\$permissions[\x27lead:leads:viewother\x27]) {
            return \$this->accessDenied();
        }

        \$this->setListFilters();

        /** @var LeadModel \$model */
        \$model   = \$this->getModel(\x27lead\x27);
        \$session = \$request->getSession();
        // set limits
        \$limit = \$session->get(\x27mautic.lead.limit\x27, \$this->coreParametersHelper->get(\x27default_pagelimit\x27));
        \$start = (1 === \$page) ? 0 : ((\$page - 1) * \$limit);
        if (\$start < 0) {
            \$start = 0;
        }

        \$search = \$request->get(\x27search\x27, \$session->get(\x27mautic.lead.filter\x27, \x27\x27));
        \$session->set(\x27mautic.lead.filter\x27, \$search);

        // do some default filtering
        \$orderBy    = \$session->get(\x27mautic.lead.orderby\x27, \x27l.last_active\x27);
        // Add an id field to orderBy. Prevent Null-value ordering
        \$orderById  = \x27l.id\x27 !== \$orderBy ? \x27, l.id\x27 : \x27\x27;
        \$orderBy    = \$orderBy.\$orderById;
        \$orderByDir = \$session->get(\x27mautic.lead.orderbydir\x27, \x27DESC\x27);

        \$filter      = [\x27string\x27 => \$search, \x27force\x27 => \x27\x27];
        \$translator  = \$this->translator;
        \$anonymous   = \$translator->trans(\x27mautic.lead.lead.searchcommand.isanonymous\x27);
        \$listCommand = \$translator->trans(\x27mautic.lead.lead.searchcommand.list\x27);
        \$mine        = \$translator->trans(\x27mautic.core.searchcommand.ismine\x27);
        \$indexMode   = \$request->get(\x27view\x27, \$session->get(\x27mautic.lead.indexmode\x27, \x27list\x27));

        \$session->set(\x27mautic.lead.indexmode\x27, \$indexMode);

        \$anonymousShowing = false;
        if (\x27list\x27 != \$indexMode || (\x27list\x27 == \$indexMode && !str_contains(\$search, \$anonymous))) {
            // remove anonymous leads unless requested to prevent clutter
            \$filter[\x27force\x27] .= \" !\$anonymous\";
        } elseif (str_contains(\$search, \$anonymous) && !str_contains(\$search, \x27!\x27.\$anonymous)) {
            \$anonymousShowing = true;
        }

        if (!\$permissions[\x27lead:leads:viewother\x27]) {
            \$filter[\x27force\x27] .= \" \$mine\";
        }

        \$results = \$model->getEntities([
            \x27start\x27           => \$start,
            \x27limit\x27           => \$limit,
            \x27filter\x27          => \$filter,
            \x27orderBy\x27         => \$orderBy,
            \x27orderByDir\x27      => \$orderByDir,
            \x27withTotalCount\x27  => true,
            \x27joinIpAddresses\x27 => false,
        ]);

        \$count = \$results[\x27count\x27];
        unset(\$results[\x27count\x27]);

        \$leads = \$results[\x27results\x27];
        unset(\$results);

        if (\$count && \$count < (\$start + 1)) {
            // the number of entities are now less then the current page so redirect to the last page
            if (1 === \$count) {
                \$lastPage = 1;
            } else {
                \$lastPage = (ceil(\$count / \$limit)) ?: 1;
            }
            \$session->set(\x27mautic.lead.page\x27, \$lastPage);
            \$returnUrl = \$this->generateUrl(\x27mautic_contact_index\x27, [\x27page\x27 => \$lastPage]);

            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$lastPage],
                    \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\LeadController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27#mautic_contact_index\x27,
                        \x27mauticContent\x27 => \x27lead\x27,
                    ],
                ]
            );
        }

        // set what page currently on so that we can return here after form submission/cancellation
        \$session->set(\x27mautic.lead.page\x27, \$page);

        \$tmpl = \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27;

        \$listArgs = [];
        if (!\$this->security->isGranted(\x27lead:lists:viewother\x27)) {
            \$listArgs[\x27filter\x27][\x27force\x27] = \" \$mine\";
        }

        \$leadListModel = \$this->getModel(\x27lead.list\x27);
        \\assert(\$leadListModel instanceof ListModel);
        \$lists = \$leadListModel->getUserLists();

        // check to see if in a single list
        \$inSingleList = (1 === substr_count(\$search, \"\$listCommand:\")) ? true : false;
        \$list         = [];
        if (\$inSingleList) {
            preg_match(\"/\$listCommand:(.*?)(?=\\s|\$)/\", \$search, \$matches);

            if (!empty(\$matches[1])) {
                \$alias = \$matches[1];
                foreach (\$lists as \$l) {
                    if (\$alias === \$l[\x27alias\x27]) {
                        \$list = \$l;
                        break;
                    }
                }
            }
        }

        // Get the max ID of the latest lead added
        \$maxLeadId = \$model->getRepository()->getMaxLeadId();

        \\assert(\$leadDNCModel instanceof DoNotContactModel);
        \$dncRepository = \$leadDNCModel->getDncRepo();

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27searchValue\x27      => \$search,
                    \x27columns\x27          => \$contactColumnsDictionary->getColumns(),
                    \x27items\x27            => \$leads,
                    \x27page\x27             => \$page,
                    \x27totalItems\x27       => \$count,
                    \x27limit\x27            => \$limit,
                    \x27permissions\x27      => \$permissions,
                    \x27tmpl\x27             => \$tmpl,
                    \x27indexMode\x27        => \$indexMode,
                    \x27lists\x27            => \$lists,
                    \x27currentList\x27      => \$list,
                    \x27security\x27         => \$this->security,
                    \x27inSingleList\x27     => \$inSingleList,
                    \x27noContactList\x27    => \$dncRepository->getChannelList(null, array_keys(\$leads)),
                    \x27maxLeadId\x27        => \$maxLeadId,
                    \x27anonymousShowing\x27 => \$anonymousShowing,
                ],
                \x27contentTemplate\x27 => \"@MauticLead/Lead/{\$indexMode}.html.twig\",
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_contact_index\x27,
                    \x27mauticContent\x27 => \x27lead\x27,
                    \x27route\x27         => \$this->generateUrl(\x27mautic_contact_index\x27, [\x27page\x27 => \$page]),
                ],
            ]
        );
    }

    public function quickAddAction(Request \$request, TokenStorageInterface \$tokenStorage): Response
    {
        // set some permissions
        \$permissions = \$this->security->isGranted(
            [
                \x27lead:leads:viewown\x27,
                \x27lead:leads:viewother\x27,
                \x27lead:leads:create\x27,
                \x27lead:leads:editown\x27,
                \x27lead:leads:editother\x27,
            ],
            \x27RETURN_ARRAY\x27
        );

        if (
            !\$permissions[\x27lead:leads:viewown\x27]
            && !\$permissions[\x27lead:leads:viewother\x27]
            && !\$permissions[\x27lead:leads:create\x27]
            && !\$permissions[\x27lead:leads:editown\x27]
            && !\$permissions[\x27lead:leads:editother\x27]
        ) {
            return \$this->accessDenied();
        }
        /** @var LeadModel \$model */
        \$model = \$this->getModel(\x27lead.lead\x27);

        // Get the quick add form
        \$action = \$this->generateUrl(\x27mautic_contact_action\x27, [\x27objectAction\x27 => \x27new\x27, \x27qf\x27 => 1]);

        \$fields = \$this->getModel(\x27lead.field\x27)->getEntities(
            [
                \x27filter\x27 => [
                    \x27force\x27 => [
                        [
                            \x27column\x27 => \x27f.isPublished\x27,
                            \x27expr\x27   => \x27eq\x27,
                            \x27value\x27  => true,
                        ],
                        [
                            \x27column\x27 => \x27f.isShortVisible\x27,
                            \x27expr\x27   => \x27eq\x27,
                            \x27value\x27  => true,
                        ],
                        [
                            \x27column\x27 => \x27f.object\x27,
                            \x27expr\x27   => \x27like\x27,
                            \x27value\x27  => \x27lead\x27,
                        ],
                    ],
                    \x27order\x27 => [
                        [
                            \x27col\x27 => \x27f.isFixed\x27,
                            \x27dir\x27 => \x27DESC\x27,
                        ],
                        [
                            \x27col\x27 => \x27f.order\x27,
                            \x27dir\x27 => \x27ASC\x27,
                        ],
                    ],
                ],
                \x27hydration_mode\x27 => \x27HYDRATE_ARRAY\x27,
                \x27result_cache\x27   => new ResultCacheOptions(LeadField::CACHE_NAMESPACE),
            ]
        );

        \$quickForm = \$model->createForm(\$model->getEntity(), \$this->formFactory, \$action, [\x27fields\x27 => \$fields, \x27isShortForm\x27 => true]);

        // set the default owner to the currently logged in user
        \$currentUser = \$tokenStorage->getToken()->getUser();
        \$quickForm->get(\x27owner\x27)->setData(\$currentUser);

        if (\$request->isMethod(Request::METHOD_POST)) {
            \$quickForm->handleRequest(\$request);
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27quickForm\x27 => \$quickForm->createView(),
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/Lead/quickadd.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_contact_index\x27,
                    \x27mauticContent\x27 => \x27lead\x27,
                    \x27route\x27         => false,
                ],
            ]
        );
    }

    /**
     * Loads a specific lead into the detailed panel.
     *
     * @return JsonResponse|Response
     */
    public function viewAction(Request \$request, IntegrationHelper \$integrationHelper, PointGroupModel \$pointGroupModel, CoreParametersHelper \$coreParametersHelper, \$objectId)
    {
        /** @var LeadModel \$model */
        \$model = \$this->getModel(\x27lead.lead\x27);

        \$lead = \$model->getEntity(\$objectId);

        if (null === \$lead) {
            // get the page we came from
            \$page = \$request->getSession()->get(\x27mautic.lead.page\x27, 1);

            // set the return URL
            \$returnUrl = \$this->generateUrl(\x27mautic_contact_index\x27, [\x27page\x27 => \$page]);

            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$page],
                    \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\LeadController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27#mautic_contact_index\x27,
                        \x27mauticContent\x27 => \x27contact\x27,
                    ],
                    \x27flashes\x27 => [
                        [
                            \x27type\x27    => \x27error\x27,
                            \x27msg\x27     => \x27mautic.lead.lead.error.notfound\x27,
                            \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                        ],
                    ],
                ]
            );
        }

        /** @var Lead \$lead */
        \$model->getRepository()->refetchEntity(\$lead);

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

        if (!\$this->security->hasEntityAccess(
            \x27lead:leads:viewown\x27,
            \x27lead:leads:viewother\x27,
            \$lead->getPermissionUser()
        )
        ) {
            return \$this->accessDenied();
        }

        \$fields            = \$lead->getFields();
        \$socialProfiles    = (array) \$integrationHelper->getUserProfiles(\$lead, \$fields);
        \$socialProfileUrls = \$integrationHelper->getSocialProfileUrlRegex(false);

        \$companyModel = \$this->getModel(\x27lead.company\x27);
        \\assert(\$companyModel instanceof CompanyModel);
        \$companiesRepo = \$companyModel->getRepository();
        \$companies     = \$companiesRepo->getCompaniesByLeadId(\$objectId);
        // Set the social profile templates
        foreach (\$socialProfiles as \$integration => &\$details) {
            if (\$integrationObject = \$integrationHelper->getIntegrationObject(\$integration)) {
                if (\$template = \$integrationObject->getSocialProfileTemplate()) {
                    \$details[\x27social_profile_template\x27] = \$template;
                }
            }

            if (!isset(\$details[\x27social_profile_template\x27])) {
                // No profile template found
                unset(\$socialProfiles[\$integration]);
            }
        }

        // We need the DoNotContact repository to check if a lead is flagged as do not contact
        \$dnc = \$this->doctrine->getManager()->getRepository(DoNotContact::class)->getEntriesByLeadAndChannel(\$lead, \x27email\x27);

        \$dncSms = \$this->doctrine->getManager()->getRepository(DoNotContact::class)->getEntriesByLeadAndChannel(\$lead, \x27sms\x27);

        \$integrationRepo = \$this->doctrine->getRepository(IntegrationEntity::class);

        \$model = \$this->getModel(\x27lead.list\x27);
        \\assert(\$model instanceof ListModel);
        \$lists         = \$model->getRepository()->getLeadLists([\$lead], true, true);
        \$leadNoteModel = \$this->getModel(\x27lead.note\x27);
        \\assert(\$leadNoteModel instanceof NoteModel);

        \$leadDeviceRepository = \$this->doctrine->getRepository(LeadDevice::class);

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27lead\x27                   => \$lead,
                    \x27avatarPanelState\x27       => \$request->cookies->get(\x27mautic_lead_avatar_panel\x27, \x27expanded\x27),
                    \x27fields\x27                 => \$fields,
                    \x27companies\x27              => \$companies,
                    \x27lists\x27                  => \$lists,
                    \x27socialProfiles\x27         => \$socialProfiles,
                    \x27socialProfileUrls\x27      => \$socialProfileUrls,
                    \x27places\x27                 => \$this->getPlaces(\$lead),
                    \x27permissions\x27            => \$permissions,
                    \x27events\x27                 => \$this->getEngagements(\$lead),
                    \x27upcomingEvents\x27         => \$this->getScheduledCampaignEvents(\$lead),
                    \x27engagementData\x27         => \$this->getEngagementData(\$lead),
                    \x27noteCount\x27              => \$leadNoteModel->getNoteCount(\$lead, true),
                    \x27integrations\x27           => \$integrationRepo->getIntegrationEntityByLead(\$lead->getId()),
                    \x27devices\x27                => \$leadDeviceRepository->getLeadDevices(\$lead),
                    \x27auditlog\x27               => \$this->getAuditlogs(\$lead),
                    \x27doNotContact\x27           => end(\$dnc),
                    \x27doNotContactSms\x27        => end(\$dncSms),
                    \x27pointGroups\x27            => \$pointGroupModel->getEntities(),
                    \x27enableExportPermission\x27 => \$this->security->isAdmin() || \$this->security->isGranted(\x27lead:export:enable\x27, \x27MATCH_ONE\x27),
                    // \x27leadNotes\x27         => \$this->forward(
                    //    \x27Mautic\\LeadBundle\\Controller\\NoteController::indexAction\x27,
                    //    [
                    //        \x27leadId\x27     => \$lead->getId(),
                    //        \x27ignoreAjax\x27 => 1,
                    //    ]
                    // )->getContent(),
                ],
                \x27allowMultipleCompanies\x27 => \$coreParametersHelper->get(\x27contact_allow_multiple_companies\x27),
                \x27contentTemplate\x27        => \x27@MauticLead/Lead/lead.html.twig\x27,
                \x27passthroughVars\x27        => [
                    \x27activeLink\x27    => \x27#mautic_contact_index\x27,
                    \x27mauticContent\x27 => \x27lead\x27,
                    \x27route\x27         => \$this->generateUrl(
                        \x27mautic_contact_action\x27,
                        [
                            \x27objectAction\x27 => \x27view\x27,
                            \x27objectId\x27     => \$lead->getId(),
                        ]
                    ),
                ],
            ]
        );
    }

    /**
     * Generates new form and processes post data.
     *
     * @return \\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function newAction(Request \$request, UserHelper \$userHelper, AvatarHelper \$avatarHelper, TokenStorageInterface \$tokenStorage)
    {
        /** @var LeadModel \$model */
        \$model = \$this->getModel(\x27lead.lead\x27);
        \$lead  = \$model->getEntity();

        if (!\$this->security->isGranted(\x27lead:leads:create\x27)) {
            return \$this->accessDenied();
        }

        // set the page we came from
        \$page           = \$request->getSession()->get(\x27mautic.lead.page\x27, 1);
        \$action         = \$this->generateUrl(\x27mautic_contact_action\x27, [\x27objectAction\x27 => \x27new\x27]);
        \$leadFieldModel = \$this->getModel(\x27lead.field\x27);
        \\assert(\$leadFieldModel instanceof FieldModel);
        \$fields = \$leadFieldModel->getPublishedFieldArrays(\x27lead\x27);
        \$form   = \$model->createForm(\$lead, \$this->formFactory, \$action, [\x27fields\x27 => \$fields]);

        // /Check for a submitted form and process it
        if (Request::METHOD_POST === \$request->getMethod()) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    // get custom field values
                    \$data = \$request->request->all()[\x27lead\x27] ?? [];

                    // pull the data from the form in order to apply the form\x27s formatting
                    foreach (\$form as \$f) {
                        if (\x27companies\x27 !== \$f->getName()) {
                            \$data[\$f->getName()] = \$f->getData();
                        }
                    }

                    \$companies = [];
                    if (isset(\$data[\x27companies\x27])) {
                        \$companies = \$data[\x27companies\x27];
                        unset(\$data[\x27companies\x27]);

                        if (!is_array(\$companies)) {
                            \$companies = [\$companies];
                        }
                    }

                    \$model->setFieldValues(\$lead, \$data, true);

                    // form is valid so process the data
                    \$lead->setManipulator(new LeadManipulator(
                        \x27lead\x27,
                        \x27lead\x27,
                        null,
                        \$userHelper->getUser()->getName()
                    ));

                    /** @var LeadRepository \$contactRepository */
                    \$contactRepository = \$this->doctrine->getManager()->getRepository(Lead::class);

                    // Save here as we need the entity with an ID for the company code bellow.
                    \$contactRepository->saveEntity(\$lead);

                    if (!empty(\$companies)) {
                        \$model->modifyCompanies(\$lead, \$companies);
                    }

                    // Save here through the model to trigger all subscribers.
                    \$model->saveEntity(\$lead);

                    // Upload avatar if applicable
                    \$image = \$form[\x27preferred_profile_image\x27]->getData();
                    if (\x27custom\x27 === \$image) {
                        // Check for a file
                        if (\$form[\x27custom_avatar\x27]->getData()) {
                            \$this->uploadAvatar(\$request, \$avatarHelper, \$lead);
                        }
                    }

                    \$identifier = \$this->translator->trans(\$lead->getPrimaryIdentifier());

                    \$this->addFlashMessage(
                        \x27mautic.core.notice.created\x27,
                        [
                            \x27%name%\x27      => \$identifier,
                            \x27%menu_link%\x27 => \x27mautic_contact_index\x27,
                            \x27%url%\x27       => \$this->generateUrl(
                                \x27mautic_contact_action\x27,
                                [
                                    \x27objectAction\x27 => \x27edit\x27,
                                    \x27objectId\x27     => \$lead->getId(),
                                ]
                            ),
                        ]
                    );

                    \$inQuickForm = \$request->get(\x27qf\x27, false);

                    if (\$inQuickForm) {
                        \$viewParameters = [\x27page\x27 => \$page];
                        \$returnUrl      = \$this->generateUrl(\x27mautic_contact_index\x27, \$viewParameters);
                        \$template       = \x27Mautic\\LeadBundle\\Controller\\LeadController::indexAction\x27;
                    } elseif (\$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked()) {
                        \$viewParameters = [
                            \x27objectAction\x27 => \x27view\x27,
                            \x27objectId\x27     => \$lead->getId(),
                        ];
                        \$returnUrl = \$this->generateUrl(\x27mautic_contact_action\x27, \$viewParameters);
                        \$template  = \x27Mautic\\LeadBundle\\Controller\\LeadController::viewAction\x27;
                    } else {
                        return \$this->editAction(\$request, \$userHelper, \$avatarHelper, \$lead->getId(), true);
                    }
                } else {
                    if (\$request->get(\x27qf\x27, false)) {
                        return \$this->quickAddAction(\$request, \$tokenStorage);
                    }

                    \$formErrors = \$this->getFormErrorMessages(\$form);
                    \$this->addFlashMessage(
                        \$this->getFormErrorMessage(\$formErrors),
                        [],
                        \x27error\x27
                    );
                }
            } else {
                \$viewParameters = [\x27page\x27 => \$page];
                \$returnUrl      = \$this->generateUrl(\x27mautic_contact_index\x27, \$viewParameters);
                \$template       = \x27Mautic\\LeadBundle\\Controller\\LeadController::indexAction\x27;
            }

            if (\$cancelled || \$valid) { // cancelled or success
                return \$this->postActionRedirect(
                    [
                        \x27returnUrl\x27       => \$returnUrl,
                        \x27viewParameters\x27  => \$viewParameters,
                        \x27contentTemplate\x27 => \$template,
                        \x27passthroughVars\x27 => [
                            \x27activeLink\x27    => \x27#mautic_contact_index\x27,
                            \x27mauticContent\x27 => \x27lead\x27,
                            \x27closeModal\x27    => 1, // just in case in quick form
                        ],
                    ]
                );
            }
        } else {
            // set the default owner to the currently logged in user
            \$currentUser = \$tokenStorage->getToken()->getUser();
            \$form->get(\x27owner\x27)->setData(\$currentUser);
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27   => \$form->createView(),
                    \x27lead\x27   => \$lead,
                    \x27fields\x27 => \$model->organizeFieldsByGroup(\$fields),
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/Lead/form.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_contact_index\x27,
                    \x27mauticContent\x27 => \x27lead\x27,
                    \x27route\x27         => \$this->generateUrl(
                        \x27mautic_contact_action\x27,
                        [
                            \x27objectAction\x27 => \x27new\x27,
                        ]
                    ),
                ],
            ]
        );
    }

    /**
     * Generates edit form.
     *
     * @param bool|false \$ignorePost
     *
     * @return array|JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function editAction(Request \$request, UserHelper \$userHelper, AvatarHelper \$avatarHelper, \$objectId, \$ignorePost = false)
    {
        /** @var LeadModel \$model */
        \$model = \$this->getModel(\x27lead.lead\x27);
        \$lead  = \$model->getEntity(\$objectId);

        // set the page we came from
        \$page = \$request->getSession()->get(\x27mautic.lead.page\x27, 1);

        // set the return URL
        \$returnUrl = \$this->generateUrl(\x27mautic_contact_index\x27, [\x27page\x27 => \$page]);

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\LeadController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_contact_index\x27,
                \x27mauticContent\x27 => \x27lead\x27,
            ],
        ];
        // lead not found
        if (null === \$lead) {
            return \$this->postActionRedirect(
                array_merge(
                    \$postActionVars,
                    [
                        \x27flashes\x27 => [
                            [
                                \x27type\x27    => \x27error\x27,
                                \x27msg\x27     => \x27mautic.lead.lead.error.notfound\x27,
                                \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                            ],
                        ],
                    ]
                )
            );
        } elseif (!\$this->security->hasEntityAccess(
            \x27lead:leads:editown\x27,
            \x27lead:leads:editother\x27,
            \$lead->getPermissionUser()
        )
        ) {
            return \$this->accessDenied();
        } elseif (\$model->isLocked(\$lead)) {
            // deny access if the entity is locked
            return \$this->isLocked(\$postActionVars, \$lead, \x27lead.lead\x27);
        }

        \$action         = \$this->generateUrl(\x27mautic_contact_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]);
        \$leadFieldModel = \$this->getModel(\x27lead.field\x27);
        \\assert(\$leadFieldModel instanceof FieldModel);
        \$fields = \$leadFieldModel->getPublishedFieldArrays(\x27lead\x27);
        \$form   = \$model->createForm(\$lead, \$this->formFactory, \$action, [\x27fields\x27 => \$fields]);

        // /Check for a submitted form and process it
        if (!\$ignorePost && \x27POST\x27 === \$request->getMethod()) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$data = \$request->request->all()[\x27lead\x27] ?? [];

                    // pull the data from the form in order to apply the form\x27s formatting
                    foreach (\$form as \$f) {
                        if ((\x27companies\x27 !== \$f->getName()) && (\x27company\x27 !== \$f->getName())) {
                            \$data[\$f->getName()] = \$f->getData();
                        }
                    }

                    \$companies = [];
                    if (isset(\$data[\x27companies\x27])) {
                        \$companies = \$data[\x27companies\x27];
                        unset(\$data[\x27companies\x27]);

                        if (!is_array(\$companies)) {
                            \$companies = [\$companies];
                        }
                    }
                    \$model->setFieldValues(\$lead, \$data, true);

                    // form is valid so process the data
                    \$lead->setManipulator(new LeadManipulator(
                        \x27lead\x27,
                        \x27lead\x27,
                        \$objectId,
                        \$userHelper->getUser()->getName()
                    ));
                    \$model->modifyCompanies(\$lead, \$companies);
                    \$model->saveEntity(\$lead, \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked());

                    // Upload avatar if applicable
                    \$image = \$form[\x27preferred_profile_image\x27]->getData();
                    if (\x27custom\x27 == \$image) {
                        // Check for a file
                        /** @var UploadedFile \$file */
                        if (\$file = \$form[\x27custom_avatar\x27]->getData()) {
                            \$this->uploadAvatar(\$request, \$avatarHelper, \$lead);

                            // Note the avatar update so that it can be forced to update
                            \$request->getSession()->set(\x27mautic.lead.avatar.updated\x27, true);
                        }
                    }

                    \$identifier = \$this->translator->trans(\$lead->getPrimaryIdentifier());

                    \$this->addFlashMessage(
                        \x27mautic.core.notice.updated\x27,
                        [
                            \x27%name%\x27      => \$identifier,
                            \x27%menu_link%\x27 => \x27mautic_contact_index\x27,
                            \x27%url%\x27       => \$this->generateUrl(
                                \x27mautic_contact_action\x27,
                                [
                                    \x27objectAction\x27 => \x27edit\x27,
                                    \x27objectId\x27     => \$lead->getId(),
                                ]
                            ),
                        ]
                    );
                } else {
                    \$formErrors = \$this->getFormErrorMessages(\$form);
                    \$this->addFlashMessage(
                        \$this->getFormErrorMessage(\$formErrors),
                        [],
                        \x27error\x27
                    );
                }
            } else {
                // unlock the entity
                \$model->unlockEntity(\$lead);
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                \$viewParameters = [
                    \x27objectAction\x27 => \x27view\x27,
                    \x27objectId\x27     => \$lead->getId(),
                ];

                return \$this->postActionRedirect(
                    array_merge(
                        \$postActionVars,
                        [
                            \x27returnUrl\x27       => \$this->generateUrl(\x27mautic_contact_action\x27, \$viewParameters),
                            \x27viewParameters\x27  => \$viewParameters,
                            \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\LeadController::viewAction\x27,
                        ]
                    )
                );
            } elseif (\$valid) {
                // Refetch and recreate the form in order to populate data manipulated in the entity itself
                \$lead = \$model->getEntity(\$objectId);
                \$form = \$model->createForm(\$lead, \$this->formFactory, \$action, [\x27fields\x27 => \$fields]);
            }
        } else {
            // lock the entity
            \$model->lockEntity(\$lead);
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27   => \$form->createView(),
                    \x27lead\x27   => \$lead,
                    \x27fields\x27 => \$lead->getFields(), // pass in the lead fields as they are already organized by [\x27group\x27][\x27alias\x27]
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/Lead/form.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_contact_index\x27,
                    \x27mauticContent\x27 => \x27lead\x27,
                    \x27route\x27         => \$this->generateUrl(
                        \x27mautic_contact_action\x27,
                        [
                            \x27objectAction\x27 => \x27edit\x27,
                            \x27objectId\x27     => \$lead->getId(),
                        ]
                    ),
                ],
            ]
        );
    }

    /**
     * Upload an asset.
     */
    private function uploadAvatar(Request \$request, AvatarHelper \$avatarHelper, Lead \$lead): void
    {
        \$leadInformation = \$request->files->get(\x27lead\x27, []);
        \$file            = \$leadInformation[\x27custom_avatar\x27] ?? null;
        \$avatarDir       = \$avatarHelper->getAvatarPath(true);

        if (!file_exists(\$avatarDir)) {
            mkdir(\$avatarDir);
        }

        \$file->move(\$avatarDir, \x27avatar\x27.\$lead->getId());

        // remove the file from request
        \$request->files->remove(\x27lead\x27);
    }

    /**
     * Generates merge form and action.
     *
     * @return array|JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function mergeAction(Request \$request, ContactMerger \$contactMerger, \$objectId)
    {
        /** @var LeadModel \$model */
        \$model    = \$this->getModel(\x27lead\x27);
        \$mainLead = \$model->getEntity(\$objectId);
        \$page     = \$request->getSession()->get(\x27mautic.lead.page\x27, 1);

        // set the return URL
        \$returnUrl = \$this->generateUrl(\x27mautic_contact_index\x27, [\x27page\x27 => \$page]);

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\LeadController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_contact_index\x27,
                \x27mauticContent\x27 => \x27lead\x27,
            ],
        ];

        if (null === \$mainLead) {
            return \$this->postActionRedirect(
                array_merge(
                    \$postActionVars,
                    [
                        \x27flashes\x27 => [
                            [
                                \x27type\x27    => \x27error\x27,
                                \x27msg\x27     => \x27mautic.lead.lead.error.notfound\x27,
                                \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                            ],
                        ],
                    ]
                )
            );
        }

        // do some default filtering
        \$session = \$request->getSession();
        \$search  = \$request->get(\x27search\x27, \$session->get(\x27mautic.lead.merge.filter\x27, \x27\x27));
        \$session->set(\x27mautic.lead.merge.filter\x27, \$search);
        \$leads = [];

        if (!empty(\$search)) {
            \$filter = [
                \x27string\x27 => \$search,
                \x27force\x27  => [
                    [
                        \x27column\x27 => \x27l.date_identified\x27,
                        \x27expr\x27   => \x27isNotNull\x27,
                        \x27value\x27  => \$mainLead->getId(),
                    ],
                    [
                        \x27column\x27 => \x27l.id\x27,
                        \x27expr\x27   => \x27neq\x27,
                        \x27value\x27  => \$mainLead->getId(),
                    ],
                ],
            ];

            \$leads = \$model->getEntities(
                [
                    \x27limit\x27          => 25,
                    \x27filter\x27         => \$filter,
                    \x27orderBy\x27        => \x27l.firstname,l.lastname,l.company,l.email\x27,
                    \x27orderByDir\x27     => \x27ASC\x27,
                    \x27withTotalCount\x27 => false,
                ]
            );
        }

        \$leadChoices = [];
        foreach (\$leads as \$l) {
            \$leadChoices[\$l->getPrimaryIdentifier()] = \$l->getId();
        }

        \$action = \$this->generateUrl(\x27mautic_contact_action\x27, [\x27objectAction\x27 => \x27merge\x27, \x27objectId\x27 => \$mainLead->getId()]);

        \$form = \$this->formFactory->create(
            MergeType::class,
            [],
            [
                \x27action\x27 => \$action,
                \x27leads\x27  => \$leadChoices,
            ]
        );

        if (\x27POST\x27 === \$request->getMethod()) {
            \$valid = true;
            if (!\$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$data      = \$form->getData();
                    \$secLeadId = \$data[\x27lead_to_merge\x27];
                    \$secLead   = \$model->getEntity(\$secLeadId);

                    if (null === \$secLead) {
                        return \$this->postActionRedirect(
                            array_merge(
                                \$postActionVars,
                                [
                                    \x27flashes\x27 => [
                                        [
                                            \x27type\x27    => \x27error\x27,
                                            \x27msg\x27     => \x27mautic.lead.lead.error.notfound\x27,
                                            \x27msgVars\x27 => [\x27%id%\x27 => \$secLead->getId()],
                                        ],
                                    ],
                                ]
                            )
                        );
                    } elseif (
                        !\$this->security->hasEntityAccess(\x27lead:leads:editown\x27, \x27lead:leads:editother\x27, \$mainLead->getPermissionUser())
                        || !\$this->security->hasEntityAccess(\x27lead:leads:editown\x27, \x27lead:leads:editother\x27, \$secLead->getPermissionUser())
                    ) {
                        return \$this->accessDenied();
                    } elseif (\$model->isLocked(\$mainLead)) {
                        // deny access if the entity is locked
                        return \$this->isLocked(\$postActionVars, \$secLead, \x27lead\x27);
                    } elseif (\$model->isLocked(\$secLead)) {
                        // deny access if the entity is locked
                        return \$this->isLocked(\$postActionVars, \$secLead, \x27lead\x27);
                    }

                    // Both leads are good so now we merge them
                    try {
                        \$mainLead = \$contactMerger->merge(\$mainLead, \$secLead);
                    } catch (SameContactException) {
                    }
                }
            }

            if (\$valid) {
                \$viewParameters = [
                    \x27objectId\x27     => \$mainLead->getId(),
                    \x27objectAction\x27 => \x27view\x27,
                ];

                return \$this->postActionRedirect(
                    [
                        \x27returnUrl\x27       => \$this->generateUrl(\x27mautic_contact_action\x27, \$viewParameters),
                        \x27viewParameters\x27  => \$viewParameters,
                        \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\LeadController::viewAction\x27,
                        \x27passthroughVars\x27 => [
                            \x27closeModal\x27 => 1,
                        ],
                        \x27flashes\x27 => [
                            [
                                \x27type\x27 => \x27notice\x27,
                                \x27msg\x27  => \x27mautic.lead.lead.notice.merged\x27,
                            ],
                        ],
                    ]
                );
            }
        }

        \$tmpl = \$request->get(\x27tmpl\x27, \x27index\x27);

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27tmpl\x27         => \$tmpl,
                    \x27leads\x27        => \$leads,
                    \x27searchValue\x27  => \$search,
                    \x27action\x27       => \$action,
                    \x27form\x27         => \$form->createView(),
                    \x27currentRoute\x27 => \$this->generateUrl(
                        \x27mautic_contact_action\x27,
                        [
                            \x27objectAction\x27 => \x27merge\x27,
                            \x27objectId\x27     => \$mainLead->getId(),
                        ]
                    ),
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/Lead/merge.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27route\x27  => false,
                    \x27target\x27 => (\x27update\x27 == \$tmpl) ? \x27.lead-merge-options\x27 : null,
                ],
            ]
        );
    }

    /**
     * Generates contact frequency rules form and action.
     *
     * @return array|JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function contactFrequencyAction(Request \$request, \$objectId)
    {
        /** @var LeadModel \$model */
        \$model = \$this->getModel(\x27lead\x27);
        \$lead  = \$model->getEntity(\$objectId);

        if (null === \$lead
            || !\$this->security->hasEntityAccess(
                \x27lead:leads:editown\x27,
                \x27lead:leads:editother\x27,
                \$lead->getPermissionUser()
            )
        ) {
            return \$this->accessDenied();
        }

        \$viewParameters = [
            \x27objectId\x27     => \$lead->getId(),
            \x27objectAction\x27 => \x27view\x27,
        ];

        \$form = \$this->getFrequencyRuleForm(
            \$lead,
            \$viewParameters,
            \$data,
            false,
            \$this->generateUrl(\x27mautic_contact_action\x27, [\x27objectAction\x27 => \x27contactFrequency\x27, \x27objectId\x27 => \$lead->getId()])
        );

        if (true === \$form) {
            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27 => \$this->generateUrl(\x27mautic_contact_action\x27, [
                        \x27objectId\x27     => \$lead->getId(),
                        \x27objectAction\x27 => \x27view\x27,
                    ]),
                    \x27viewParameters\x27  => \$viewParameters,
                    \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\LeadController::viewAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27closeModal\x27 => 1,
                    ],
                ]
            );
        }

        \$tmpl = \$request->get(\x27tmpl\x27, \x27index\x27);

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => array_merge(
                    [
                        \x27tmpl\x27         => \$tmpl,
                        \x27form\x27         => \$form->createView(),
                        \x27currentRoute\x27 => \$this->generateUrl(
                            \x27mautic_contact_action\x27,
                            [
                                \x27objectAction\x27 => \x27contactFrequency\x27,
                                \x27objectId\x27     => \$lead->getId(),
                            ]
                        ),
                        \x27lead\x27 => \$lead,
                    ],
                    \$viewParameters
                ),
                \x27contentTemplate\x27 => \x27@MauticLead/Lead/frequency.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27route\x27  => false,
                    \x27target\x27 => (\x27update\x27 == \$tmpl) ? \x27.lead-frequency-options\x27 : null,
                ],
            ]
        );
    }

    /**
     * Deletes the entity.
     *
     * @return Response
     */
    public function deleteAction(Request \$request, \$objectId)
    {
        \$page      = \$request->getSession()->get(\x27mautic.lead.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_contact_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\LeadController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_contact_index\x27,
                \x27mauticContent\x27 => \x27lead\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model = \$this->getModel(\x27lead.lead\x27);
            \\assert(\$model instanceof LeadModel);
            \$entity = \$model->getEntity(\$objectId);

            if (null === \$entity) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.lead.lead.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                ];
            } elseif (!\$this->security->hasEntityAccess(
                \x27lead:leads:deleteown\x27,
                \x27lead:leads:deleteother\x27,
                \$entity->getPermissionUser()
            )
            ) {
                return \$this->accessDenied();
            } elseif (\$model->isLocked(\$entity)) {
                return \$this->isLocked(\$postActionVars, \$entity, \x27lead.lead\x27);
            } else {
                \$model->deleteEntity(\$entity);

                \$identifier = \$this->translator->trans(\$entity->getPrimaryIdentifier());
                \$flashes[]  = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.core.notice.deleted\x27,
                    \x27msgVars\x27 => [
                        \x27%name%\x27 => \$identifier,
                        \x27%id%\x27   => \$objectId,
                    ],
                ];
            }
        } // else don\x27t do anything

        return \$this->postActionRedirect(
            array_merge(
                \$postActionVars,
                [
                    \x27flashes\x27 => \$flashes,
                ]
            )
        );
    }

    /**
     * Deletes a group of entities.
     */
    public function batchDeleteAction(Request \$request): Response
    {
        \$page      = \$request->getSession()->get(\x27mautic.lead.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_contact_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\LeadController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_contact_index\x27,
                \x27mauticContent\x27 => \x27lead\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model = \$this->getModel(\x27lead\x27);
            \\assert(\$model instanceof LeadModel);
            \$ids       = json_decode(\$request->query->get(\x27ids\x27, \x27{}\x27));
            \$deleteIds = [];

            // Loop over the IDs to perform access checks pre-delete
            foreach (\$ids as \$objectId) {
                \$entity = \$model->getEntity(\$objectId);

                if (null === \$entity) {
                    \$flashes[] = [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.lead.lead.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ];
                } elseif (!\$this->security->hasEntityAccess(
                    \x27lead:leads:deleteown\x27,
                    \x27lead:leads:deleteother\x27,
                    \$entity->getPermissionUser()
                )
                ) {
                    \$flashes[] = \$this->accessDenied(true);
                } elseif (\$model->isLocked(\$entity)) {
                    \$flashes[] = \$this->isLocked(\$postActionVars, \$entity, \x27lead\x27, true);
                } else {
                    \$deleteIds[] = \$objectId;
                }
            }

            // Delete everything we are able to
            if (!empty(\$deleteIds)) {
                \$entities = \$model->deleteEntities(\$deleteIds);

                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.lead.lead.notice.batch_deleted\x27,
                    \x27msgVars\x27 => [
                        \x27%count%\x27 => count(\$entities),
                    ],
                ];
            }
        } // else don\x27t do anything

        return \$this->postActionRedirect(
            array_merge(
                \$postActionVars,
                [
                    \x27flashes\x27 => \$flashes,
                ]
            )
        );
    }

    /**
     * Add/remove lead from a list.
     */
    public function listAction(\$objectId): Response
    {
        /** @var LeadModel \$model */
        \$model = \$this->getModel(\x27lead\x27);
        \$lead  = \$model->getEntity(\$objectId);

        if (null != \$lead
            && \$this->security->hasEntityAccess(
                \x27lead:leads:editown\x27,
                \x27lead:leads:editother\x27,
                \$lead->getPermissionUser()
            )
        ) {
            /** @var ListModel \$listModel */
            \$listModel = \$this->getModel(\x27lead.list\x27);
            \$lists     = \$listModel->getUserLists();

            // Get a list of lists for the lead
            \$leadsLists = \$model->getLists(\$lead, true, true);
        } else {
            \$lists = \$leadsLists = [];
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27lists\x27      => \$lists,
                    \x27leadsLists\x27 => \$leadsLists,
                    \x27lead\x27       => \$lead,
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/LeadLists/index.html.twig\x27,
            ]
        );
    }

    /**
     * Add/remove lead from a company.
     */
    public function companyAction(\$objectId): Response
    {
        /** @var LeadModel \$model */
        \$model = \$this->getModel(\x27lead\x27);
        \$lead  = \$model->getEntity(\$objectId);

        if (null != \$lead
            && \$this->security->hasEntityAccess(
                \x27lead:leads:editown\x27,
                \x27lead:leads:editother\x27,
                \$lead->getOwner()
            )
        ) {
            \$companyModel = \$this->getModel(\x27lead.company\x27);
            \\assert(\$companyModel instanceof CompanyModel);
            \$companies = \$companyModel->getUserCompanies();

            // Get a list of lists for the lead
            \$companyLeads = \$lead->getCompanies();
            foreach (\$companyLeads as \$cl) {
                \$companyLead[\$cl->getId()] = \$cl->getId();
            }
        } else {
            \$companies = \$companyLead = [];
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27companies\x27   => \$companies,
                    \x27companyLead\x27 => \$companyLead,
                    \x27lead\x27        => \$lead,
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/Lead/company.html.twig\x27,
            ]
        );
    }

    /**
     * Add/remove lead from a campaign.
     */
    public function campaignAction(\$objectId): Response
    {
        \$model = \$this->getModel(\x27lead\x27);
        \$lead  = \$model->getEntity(\$objectId);

        if (null != \$lead
            && \$this->security->hasEntityAccess(
                \x27lead:leads:editown\x27,
                \x27lead:leads:editother\x27,
                \$lead->getPermissionUser()
            )
        ) {
            /** @var \\Mautic\\CampaignBundle\\Model\\CampaignModel \$campaignModel */
            \$campaignModel  = \$this->getModel(\x27campaign\x27);
            \$campaigns      = \$campaignModel->getPublishedCampaigns(true);
            \$leadsCampaigns = \$campaignModel->getLeadCampaigns(\$lead, true);

            foreach (\$campaigns as \$c) {
                \$campaigns[\$c[\x27id\x27]][\x27inCampaign\x27] = (isset(\$leadsCampaigns[\$c[\x27id\x27]])) ? true : false;
            }
        } else {
            \$campaigns = [];
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27campaigns\x27 => \$campaigns,
                    \x27lead\x27      => \$lead,
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/LeadCampaigns/index.html.twig\x27,
            ]
        );
    }

    /**
     * @param int \$objectId
     */
    public function emailAction(Request \$request, UserHelper \$userHelper, MailHelper \$mailHelper, LeadModel \$leadModel, EmailModel \$emailModel, \$objectId = 0): JsonResponse|Response
    {
        \$valid = \$cancelled = false;

        /** @var LeadModel \$model */
        \$model = \$this->getModel(\x27lead\x27);

        /** @var Lead \$lead */
        \$lead = \$model->getEntity(\$objectId);

        if (null === \$lead
            || !\$this->security->hasEntityAccess(
                \x27lead:leads:viewown\x27,
                \x27lead:leads:viewother\x27,
                \$lead->getPermissionUser()
            )
        ) {
            return \$this->modalAccessDenied();
        }

        \$leadFields       = \$lead->getProfileFields();
        \$leadFields[\x27id\x27] = \$lead->getId();
        \$leadEmail        = \$leadFields[\x27email\x27];
        \$leadName         = \$leadFields[\x27firstname\x27].\x27 \x27.\$leadFields[\x27lastname\x27];
        \$mailerIsOwner    = \$this->coreParametersHelper->get(\x27mailer_is_owner\x27);

        // Set onwer ID to be the current user ID so it will use his signature
        \$leadFields[\x27owner_id\x27] = \$userHelper->getUser()->getId();

        \$inList = (\x27GET\x27 === \$request->getMethod())
            ? \$request->get(\x27list\x27, 0)
            : \$request->request->get(
                \x27lead_quickemail[list]\x27,
                0
            );
        \$email = [\x27list\x27 => \$inList];

        // Try set owner If should be mailer
        if (\$lead->getOwner()) {
            \$leadFields[\x27owner_id\x27] = \$lead->getOwner()->getId();
            if (\$mailerIsOwner) {
                \$email[\x27fromname\x27] = sprintf(
                    \x27%s %s\x27,
                    \$lead->getOwner()->getFirstName(),
                    \$lead->getOwner()->getLastName()
                );
                \$email[\x27from\x27] = \$lead->getOwner()->getEmail();
            }
        }

        // Hydrate contacts with company profile fields
        \$leadFields = \$emailModel->enrichedContactWithCompanies(\$leadFields);

        // Check if lead has a bounce status
        \$dnc    = \$this->doctrine->getManager()->getRepository(DoNotContact::class)->getEntriesByLeadAndChannel(\$lead, \x27email\x27);

        \$action = \$this->generateUrl(\x27mautic_contact_action\x27, [\x27objectAction\x27 => \x27email\x27, \x27objectId\x27 => \$objectId]);
        \$form   = \$this->formFactory->create(EmailType::class, \$email, [\x27action\x27 => \$action]);

        if (\x27POST\x27 === \$request->getMethod()) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$email = \$form->getData();

                    \$mailer      = \$mailHelper->getMailer();
                    \$emailEntity = null;
                    \$subject     = \$email[\x27subject\x27];

                    // Set default settings for email.
                    \$mailer->setEmailType(MailHelper::EMAIL_TYPE_TRANSACTIONAL);
                    \$mailer->setReplyTo(\$email[\x27from\x27]);
                    \$mailer->setBody(\$email[\x27body\x27]);
                    \$mailer->parsePlainText(\$email[\x27body\x27]);
                    \$mailer->setLead(\$leadFields);
                    \$mailer->setIdHash();
                    \$mailer->setSubject(\$subject);

                    // Set the email entity template so the email configuration like preheader would apply.
                    if (\$email[\x27templates\x27]) {
                        \$emailEntity = \$this->doctrine->getManager()->getRepository(Email::class)->find(\$email[\x27templates\x27]);
                    }

                    // Overwrite the mailer with the values from the form.
                    \$mailer->addTo(\$leadEmail, \$leadName);

                    if (!empty(\$email[EmailType::REPLY_TO_ADDRESS])) {
                        \$emailEntity ??= new Email();
                        \$emailEntity->setReplyToAddress(\$email[EmailType::REPLY_TO_ADDRESS]);
                    }

                    if (!empty(\$email[\x27from\x27])) {
                        \$emailEntity ??= new Email();
                        \$emailEntity->setFromAddress(\$email[\x27from\x27]);
                    }

                    if (!empty(\$email[\x27fromname\x27])) {
                        \$emailEntity ??= new Email();
                        \$emailEntity->setFromName(\$email[\x27fromname\x27]);
                    }

                    if (\$emailEntity) {
                        \$emailEntity->setSubject(\$subject);
                        \$emailEntity->setCustomHtml(\$email[\x27body\x27]);
                        \$mailer->setEmail(\$emailEntity);
                    }

                    // Ensure safe emoji for notification
                    if (\$mailer->send(true, false)) {
                        \$mailer->createEmailStat();
                        \$this->addFlashMessage(
                            \x27mautic.lead.email.notice.sent\x27,
                            [
                                \x27%subject%\x27 => \$subject,
                                \x27%email%\x27   => \$leadEmail,
                            ]
                        );
                    } else {
                        \$errors = \$mailer->getErrors();

                        // Unset the array of failed email addresses
                        if (isset(\$errors[\x27failures\x27])) {
                            unset(\$errors[\x27failures\x27]);
                        }

                        \$form->addError(
                            new FormError(
                                \$this->translator->trans(
                                    \x27mautic.lead.email.error.failed\x27,
                                    [
                                        \x27%subject%\x27 => \$subject,
                                        \x27%email%\x27   => \$leadEmail,
                                        \x27%error%\x27   => implode(\x27<br />\x27, \$errors),
                                    ],
                                    \x27flashes\x27
                                )
                            )
                        );
                        \$valid = false;
                    }
                }
            }
        }

        if (empty(\$leadEmail) || \$valid || \$cancelled) {
            if (\$inList) {
                \$route          = \x27mautic_contact_index\x27;
                \$viewParameters = [
                    \x27page\x27 => \$request->getSession()->get(\x27mautic.lead.page\x27, 1),
                ];
                \$func = \x27index\x27;
            } else {
                \$route          = \x27mautic_contact_action\x27;
                \$viewParameters = [
                    \x27objectAction\x27 => \x27view\x27,
                    \x27objectId\x27     => \$objectId,
                ];
                \$func = \x27view\x27;
            }

            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$this->generateUrl(\$route, \$viewParameters),
                    \x27viewParameters\x27  => \$viewParameters,
                    \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\LeadController::\x27.\$func.\x27Action\x27,
                    \x27passthroughVars\x27 => [
                        \x27mauticContent\x27 => \x27lead\x27,
                        \x27closeModal\x27    => 1,
                    ],
                ]
            );
        }

        return \$this->ajaxAction(
            \$request,
            [
                \x27contentTemplate\x27 => \x27@MauticLead/Lead/email.html.twig\x27,
                \x27viewParameters\x27  => [
                    \x27form\x27 => \$form->createView(),
                    \x27dnc\x27  => end(\$dnc),
                ],
                \x27passthroughVars\x27 => [
                    \x27mauticContent\x27 => \x27leadEmail\x27,
                    \x27route\x27         => false,
                ],
            ]
        );
    }

    /**
     * Bulk edit lead campaigns.
     *
     * @param int \$objectId
     *
     * @return JsonResponse|Response
     */
    public function batchCampaignsAction(Request \$request, MembershipManager \$membershipManager, \$objectId = 0)
    {
        /** @var \\Mautic\\CampaignBundle\\Model\\CampaignModel \$campaignModel */
        \$campaignModel = \$this->getModel(\x27campaign\x27);

        if (\x27POST\x27 === \$request->getMethod()) {
            /** @var LeadModel \$model */
            \$model = \$this->getModel(\x27lead\x27);
            \$data  = \$request->request->all()[\x27lead_batch\x27] ?? [];
            \$ids   = json_decode(\$data[\x27ids\x27], true);

            \$entities = [];
            if (is_array(\$ids)) {
                \$entities = \$model->getEntities(
                    [
                        \x27filter\x27 => [
                            \x27force\x27 => [
                                [
                                    \x27column\x27 => \x27l.id\x27,
                                    \x27expr\x27   => \x27in\x27,
                                    \x27value\x27  => \$ids,
                                ],
                            ],
                        ],
                        \x27ignore_paginator\x27 => true,
                    ]
                );
            }

            foreach (\$entities as \$key => \$lead) {
                if (!\$this->security->hasEntityAccess(\x27lead:leads:editown\x27, \x27lead:leads:editother\x27, \$lead->getPermissionUser())) {
                    unset(\$entities[\$key]);
                }
            }

            \$add    = (!empty(\$data[\x27add\x27])) ? \$data[\x27add\x27] : [];
            \$remove = (!empty(\$data[\x27remove\x27])) ? \$data[\x27remove\x27] : [];

            if (\$count = count(\$entities)) {
                \$campaigns = \$campaignModel->getEntities(
                    [
                        \x27filter\x27 => [
                            \x27force\x27 => [
                                [
                                    \x27column\x27 => \x27c.id\x27,
                                    \x27expr\x27   => \x27in\x27,
                                    \x27value\x27  => array_merge(\$add, \$remove),
                                ],
                            ],
                        ],
                        \x27ignore_paginator\x27 => true,
                    ]
                );

                if (!empty(\$add)) {
                    foreach (\$add as \$cid) {
                        \$membershipManager->addContacts(new ArrayCollection(\$entities), \$campaigns[\$cid]);
                    }
                }

                if (!empty(\$remove)) {
                    foreach (\$remove as \$cid) {
                        \$membershipManager->removeContacts(new ArrayCollection(\$entities), \$campaigns[\$cid]);
                    }
                }
            }

            \$this->addFlashMessage(
                \x27mautic.lead.batch_leads_affected\x27,
                [
                    \x27%count%\x27     => \$count,
                ]
            );

            return new JsonResponse(
                [
                    \x27closeModal\x27 => true,
                    \x27flashes\x27    => \$this->getFlashContent(),
                ]
            );
        }
        // Get a list of campaigns
        \$campaigns = \$campaignModel->getPublishedCampaigns(true);
        \$items     = [];
        foreach (\$campaigns as \$campaign) {
            \$items[\$campaign[\x27name\x27].\x27 (\x27.\$campaign[\x27id\x27].\x27)\x27] = \$campaign[\x27id\x27];
        }

        \$route = \$this->generateUrl(
            \x27mautic_contact_action\x27,
            [
                \x27objectAction\x27 => \x27batchCampaigns\x27,
            ]
        );

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27 => \$this->createForm(
                        BatchType::class,
                        [],
                        [
                            \x27items\x27  => \$items,
                            \x27action\x27 => \$route,
                        ]
                    )->createView(),
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/Batch/form.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_contact_index\x27,
                    \x27mauticContent\x27 => \x27leadBatch\x27,
                    \x27route\x27         => \$route,
                ],
            ]
        );
    }

    /**
     * Bulk add leads to the DNC list.
     *
     * @return JsonResponse|Response
     */
    public function batchDncAction(Request \$request, DoNotContactModel \$doNotContact, LeadModel \$model)
    {
        if (Request::METHOD_POST === \$request->getMethod()) {
            \$data = \$request->request->all()[\x27lead_batch_dnc\x27] ?? [];
            \$ids  = json_decode(\$data[\x27ids\x27], true);

            \$entities = [];
            if (is_array(\$ids)) {
                \$entities = \$model->getEntities(
                    [
                        \x27filter\x27 => [
                            \x27force\x27 => [
                                [
                                    \x27column\x27 => \x27l.id\x27,
                                    \x27expr\x27   => \x27in\x27,
                                    \x27value\x27  => \$ids,
                                ],
                            ],
                        ],
                        \x27ignore_paginator\x27 => true,
                    ]
                );
            }

            \$count = count(\$entities);

            if (\$count) {
                foreach (\$entities as \$lead) {
                    if (\$this->security->hasEntityAccess(\x27lead:leads:editown\x27, \x27lead:leads:editother\x27, \$lead->getPermissionUser())) {
                        \$doNotContact->addDncForContact(\$lead->getId(), \x27email\x27, DoNotContact::MANUAL, \$data[\x27reason\x27]);
                    }
                }
            }

            \$this->addFlashMessage(
                \x27mautic.lead.batch_leads_affected\x27,
                [
                    \x27%count%\x27 => \$count,
                ]
            );

            return new JsonResponse(
                [
                    \x27closeModal\x27 => true,
                    \x27flashes\x27    => \$this->getFlashContent(),
                ]
            );
        }

        \$route = \$this->generateUrl(
            \x27mautic_contact_action\x27,
            [
                \x27objectAction\x27 => \x27batchDnc\x27,
            ]
        );

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27 => \$this->createForm(DncType::class, [], [\x27action\x27 => \$route])->createView(),
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/Batch/form.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_contact_index\x27,
                    \x27mauticContent\x27 => \x27leadBatch\x27,
                    \x27route\x27         => \$route,
                ],
            ]
        );
    }

    /**
     * Bulk edit lead stages.
     *
     * @param int \$objectId
     *
     * @return JsonResponse|Response
     */
    public function batchStagesAction(Request \$request, \$objectId = 0)
    {
        if (\x27POST\x27 === \$request->getMethod()) {
            /** @var LeadModel \$model */
            \$model = \$this->getModel(\x27lead\x27);
            \$data  = \$request->request->all()[\x27lead_batch_stage\x27] ?? [];
            \$ids   = json_decode(\$data[\x27ids\x27], true);

            \$entities = [];
            if (is_array(\$ids)) {
                \$entities = \$model->getEntities(
                    [
                        \x27filter\x27 => [
                            \x27force\x27 => [
                                [
                                    \x27column\x27 => \x27l.id\x27,
                                    \x27expr\x27   => \x27in\x27,
                                    \x27value\x27  => \$ids,
                                ],
                            ],
                        ],
                        \x27ignore_paginator\x27 => true,
                    ]
                );
            }

            \$count = 0;
            foreach (\$entities as \$lead) {
                if (\$this->security->hasEntityAccess(\x27lead:leads:editown\x27, \x27lead:leads:editother\x27, \$lead->getPermissionUser())) {
                    ++\$count;

                    if (!empty(\$data[\x27addstage\x27])) {
                        \$stageModel = \$this->getModel(\x27stage\x27);

                        \$stage = \$stageModel->getEntity((int) \$data[\x27addstage\x27]);
                        \$model->addToStages(\$lead, \$stage);
                    }

                    if (!empty(\$data[\x27removestage\x27])) {
                        \$stage = \$stageModel->getEntity(\$data[\x27removestage\x27]);
                        \$model->removeFromStages(\$lead, \$stage);
                    }
                }
            }
            // Save entities
            \$model->saveEntities(\$entities);
            \$this->addFlashMessage(
                \x27mautic.lead.batch_leads_affected\x27,
                [
                    \x27%count%\x27     => \$count,
                ]
            );

            return new JsonResponse(
                [
                    \x27closeModal\x27 => true,
                    \x27flashes\x27    => \$this->getFlashContent(),
                ]
            );
        }
        // Get a list of lists
        /** @var \\Mautic\\StageBundle\\Model\\StageModel \$model */
        \$model  = \$this->getModel(\x27stage\x27);
        \$stages = \$model->getUserStages();
        \$items  = [];
        foreach (\$stages as \$stage) {
            \$items[\$stage[\x27name\x27].\x27 (\x27.\$stage[\x27id\x27].\x27)\x27] = \$stage[\x27id\x27];
        }

        \$route = \$this->generateUrl(
            \x27mautic_contact_action\x27,
            [
                \x27objectAction\x27 => \x27batchStages\x27,
            ]
        );

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27 => \$this->createForm(
                        StageType::class,
                        [],
                        [
                            \x27items\x27  => \$items,
                            \x27action\x27 => \$route,
                        ]
                    )->createView(),
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/Batch/form.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_contact_index\x27,
                    \x27mauticContent\x27 => \x27leadBatch\x27,
                    \x27route\x27         => \$route,
                ],
            ]
        );
    }

    /**
     * Bulk edit lead owner.
     *
     * @param int \$objectId
     *
     * @return JsonResponse|Response
     */
    public function batchOwnersAction(Request \$request, \$objectId = 0)
    {
        if (!\$this->security->isGranted(\x27user:users:view\x27)) {
            return \$this->accessDenied();
        }

        if (\x27POST\x27 == \$request->getMethod()) {
            /** @var LeadModel \$model */
            \$model = \$this->getModel(\x27lead\x27);
            \$data  = \$request->request->all()[\x27lead_batch_owner\x27] ?? [];
            \$ids   = json_decode(\$data[\x27ids\x27], true);

            \$entities = [];
            if (is_array(\$ids)) {
                \$entities = \$model->getEntities(
                    [
                        \x27filter\x27 => [
                            \x27force\x27 => [
                                [
                                    \x27column\x27 => \x27l.id\x27,
                                    \x27expr\x27   => \x27in\x27,
                                    \x27value\x27  => \$ids,
                                ],
                            ],
                        ],
                        \x27ignore_paginator\x27 => true,
                    ]
                );
            }
            \$count = 0;
            foreach (\$entities as \$lead) {
                if (\$this->security->hasEntityAccess(\x27lead:leads:editown\x27, \x27lead:leads:editother\x27, \$lead->getPermissionUser())) {
                    ++\$count;

                    if (!empty(\$data[\x27addowner\x27])) {
                        \$userModel = \$this->getModel(\x27user\x27);
                        \$user      = \$userModel->getEntity((int) \$data[\x27addowner\x27]);
                        \$lead->setOwner(\$user);
                    }
                }
            }
            // Save entities
            \$model->saveEntities(\$entities);
            \$this->addFlashMessage(
                \x27mautic.lead.batch_leads_affected\x27,
                [
                    \x27%count%\x27     => \$count,
                ]
            );

            return new JsonResponse(
                [
                    \x27closeModal\x27 => true,
                    \x27flashes\x27    => \$this->getFlashContent(),
                ]
            );
        }
        \$userModel = \$this->getModel(\x27user.user\x27);
        \\assert(\$userModel instanceof UserModel);
        \$users = \$userModel->getRepository()->getUserList(\x27\x27, 0);
        \$items = [];
        foreach (\$users as \$user) {
            \$items[\$user[\x27firstName\x27].\x27 \x27.\$user[\x27lastName\x27].\x27 (\x27.\$user[\x27id\x27].\x27)\x27] = \$user[\x27id\x27];
        }

        \$route = \$this->generateUrl(
            \x27mautic_contact_action\x27,
            [
                \x27objectAction\x27 => \x27batchOwners\x27,
            ]
        );

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27 => \$this->createForm(
                        OwnerType::class,
                        [],
                        [
                            \x27items\x27  => \$items,
                            \x27action\x27 => \$route,
                        ]
                    )->createView(),
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/Batch/form.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_contact_index\x27,
                    \x27mauticContent\x27 => \x27leadBatch\x27,
                    \x27route\x27         => \$route,
                ],
            ]
        );
    }

    /**
     * Bulk export contacts.
     *
     * @throws \\Exception
     */
    public function batchExportAction(Request \$request, ExportHelper \$exportHelper, EventDispatcherInterface \$dispatcher): Response
    {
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
            return \$this->accessDenied();
        } elseif (!\$this->security->isAdmin() && !\$this->security->isGranted(\x27lead:export:enable\x27, \x27MATCH_ONE\x27)) {
            return \$this->accessDenied();
        }

        \$fileType = \$request->get(\x27filetype\x27, \x27csv\x27);

        /** @var LeadModel \$model */
        \$model      = \$this->getModel(\x27lead\x27);
        \$session    = \$request->getSession();
        \$search     = \$session->get(\x27mautic.lead.filter\x27, \x27\x27);
        \$orderBy    = \$session->get(\x27mautic.lead.orderby\x27, \x27l.last_active\x27);
        // Add an id field to orderBy. Prevent Null-value ordering
        \$orderById  = \x27l.id\x27 !== \$orderBy ? \x27, l.id\x27 : \x27\x27;
        \$orderBy    = \$orderBy.\$orderById;
        \$orderByDir = \$session->get(\x27mautic.lead.orderbydir\x27, \x27DESC\x27);
        \$ids        = \$request->get(\x27ids\x27);

        \$filter     = [\x27string\x27 => \$search, \x27force\x27 => \x27\x27];
        \$translator = \$this->translator;
        \$anonymous  = \$translator->trans(\x27mautic.lead.lead.searchcommand.isanonymous\x27);
        \$mine       = \$translator->trans(\x27mautic.core.searchcommand.ismine\x27);
        \$indexMode  = \$session->get(\x27mautic.lead.indexmode\x27, \x27list\x27);

        if (!empty(\$ids)) {
            \$filter[\x27force\x27] = [
                [
                    \x27column\x27 => \x27l.id\x27,
                    \x27expr\x27   => \x27in\x27,
                    \x27value\x27  => json_decode(\$ids, true),
                ],
            ];
        } else {
            if (\x27list\x27 != \$indexMode || (\x27list\x27 == \$indexMode && !str_contains(\$search, \$anonymous))) {
                // remove anonymous leads unless requested to prevent clutter
                \$filter[\x27force\x27] .= \" !\$anonymous\";
            }

            if (!\$permissions[\x27lead:leads:viewother\x27]) {
                \$filter[\x27force\x27] .= \" \$mine\";
            }
        }

        \$args = [
            \x27start\x27          => 0,
            \x27limit\x27          => 200,
            \x27filter\x27         => \$filter,
            \x27orderBy\x27        => \$orderBy,
            \x27orderByDir\x27     => \$orderByDir,
            \x27withTotalCount\x27 => true,
        ];

        // First, get the total count without creating the iterator
        \$totalContacts      = \$model->getEntities(\$args)[\x27count\x27];
        \$contactExportLimit = \$this->coreParametersHelper->get(\x27contact_export_limit\x27, 0);
        // Check if export limit is exceeded
        if (\$contactExportLimit > 0 && \$totalContacts > \$contactExportLimit) {
            \$messageVars = [
                \x27%limit%\x27 => number_format(\$contactExportLimit),
                \x27%total%\x27 => number_format(\$totalContacts),
            ];
            \$this->addFlashMessage(\x27mautic.lead.export.limit.exceeded\x27, \$messageVars, FlashBag::LEVEL_ERROR);
            \$response[\x27message\x27] = \$this->translator->trans(\x27mautic.lead.export.limit.exceeded\x27, \$messageVars, \x27flashes\x27);
            \$response[\x27flashes\x27] = \$this->getFlashContent();

            return new JsonResponse(\$response, Response::HTTP_BAD_REQUEST);
        }

        if (\x27csv\x27 === \$fileType && \$this->coreParametersHelper->get(\x27contact_export_in_background\x27, false)) {
            return \$this->contactExportCSVScheduler(\$dispatcher, \$permissions);
        }

        \$iterator = new IteratorExportDataModel(
            \$model,
            \$args,
            fn (\$contact) => \$exportHelper->parseLeadToExport(\$contact)
        );
        \$response = \$this->exportResultsAs(\$iterator, \$fileType, \x27contacts\x27, \$exportHelper);

        \$details[\x27total\x27] = \$iterator->getTotal();
        \$details[\x27args\x27]  = \$iterator->getArgs();

        \$dispatcher->dispatch(
            new ContactExportEvent(\$details, \x27ContactExports\x27),
            LeadEvents::POST_CONTACT_EXPORT
        );

        return \$response;
    }

    /**
     * @return array|JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|\\Symfony\\Component\\HttpFoundation\\StreamedResponse
     */
    public function contactExportAction(Request \$request, ExportHelper \$exportHelper, EventDispatcherInterface \$dispatcher, \$contactId)
    {
        // set some permissions
        \$permissions = \$this->security->isGranted(
            [
                \x27lead:leads:viewown\x27,
                \x27lead:leads:viewother\x27,
            ],
            \x27RETURN_ARRAY\x27
        );

        if (!\$permissions[\x27lead:leads:viewown\x27] && !\$permissions[\x27lead:leads:viewother\x27]) {
            return \$this->accessDenied();
        } elseif (!\$this->security->isAdmin() && !\$this->security->isGranted(\x27lead:export:enable\x27, \x27MATCH_ONE\x27)) {
            return \$this->accessDenied();
        }

        /** @var LeadModel \$leadModel */
        \$leadModel = \$this->getModel(\x27lead.lead\x27);
        \$lead      = \$leadModel->getEntity(\$contactId);
        \$dataType  = \$request->get(\x27filetype\x27, \x27csv\x27);

        if (empty(\$lead)) {
            return \$this->notFound();
        }

        \$contactFields = \$lead->getProfileFields();
        \$args[]        = [
            \x27lead\x27          => \$contactId,
            \x27dataType\x27      => \$dataType,
        ];

        \$export        = [];
        foreach (\$contactFields as \$alias => \$contactField) {
            \$export[] = [
                \x27alias\x27 => \$alias,
                \x27value\x27 => \$contactField,
            ];
        }

        \$dispatcher->dispatch(
            new ContactExportEvent(\$args, \x27ContactExport\x27),
            LeadEvents::POST_CONTACT_EXPORT
        );

        return \$this->exportResultsAs(\$export, \$dataType, \x27contact_data_\x27.(\$contactFields[\x27email\x27] ?: \$contactFields[\x27id\x27]), \$exportHelper);
    }

    public function downloadExportAction(string \$fileName = \x27\x27): Response
    {
        \$permissions = \$this->security
            ->isGranted([\x27lead:leads:viewown\x27, \x27lead:leads:viewother\x27], \x27RETURN_ARRAY\x27);

        if (!\$permissions[\x27lead:leads:viewown\x27] && !\$permissions[\x27lead:leads:viewother\x27]) {
            return \$this->accessDenied();
        }

        /** @var ContactExportSchedulerModel \$model */
        \$model = \$this->getModel(\x27lead.export_scheduler\x27);

        try {
            return \$model->getExportFileToDownload(\$fileName);
        } catch (FileNotFoundException) {
            return \$this->notFound();
        }
    }

    /**
     * @param array<mixed> \$permissions
     */
    private function contactExportCSVScheduler(EventDispatcherInterface \$dispatcher, array \$permissions): Response
    {
        /** @var ContactExportSchedulerModel \$model */
        \$model                  = \$this->getModel(\x27lead.export_scheduler\x27);
        \$data                   = \$model->prepareData(\$permissions);
        \$contactExportScheduler = \$model->saveEntity(\$data);

        \$dispatcher->dispatch(
            new ContactExportSchedulerEvent(\$contactExportScheduler),
            LeadEvents::POST_CONTACT_EXPORT_SCHEDULED
        );

        \$this->addFlashMessage(\x27mautic.lead.export.being.prepared\x27, [\x27%user_email%\x27 => \$this->user->getEmail()]);
        \$response[\x27message\x27] = \x27Contact export scheduled for CSV file type.\x27;
        \$response[\x27flashes\x27] = \$this->getFlashContent();

        return new JsonResponse(\$response);
    }

    /**
     * Loads a specific lead statistic info.
     *
     * @return JsonResponse|Response
     */
    public function contactStatsAction(int \$objectId)
    {
        /** @var LeadModel \$model */
        \$model = \$this->getModel(\x27lead.lead\x27);

        /** @var Lead \$lead */
        \$lead = \$model->getEntity(\$objectId);

        if (!\$this->security->hasEntityAccess(
            \x27lead:leads:viewown\x27,
            \x27lead:leads:viewother\x27,
            \$lead->getPermissionUser()
        )
        ) {
            return \$this->accessDenied();
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27emailStats\x27 => \$model->getLeadEmailStats(\$lead),
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/Lead/lead_stats.html.twig\x27,
            ]
        );
    }

    public function contactGroupPointsAction(
        Request \$request,
        LeadModel \$model,
        PointGroupModel \$pointGroupModel,
        IpLookupHelper \$ipLookupHelper,
        int \$objectId): Response
    {
        \$lead  = \$model->getEntity(\$objectId);
        if (null === \$lead
            || !\$this->security->hasEntityAccess(
                \x27lead:leads:editown\x27,
                \x27lead:leads:editother\x27,
                \$lead->getPermissionUser()
            )
        ) {
            return \$this->accessDenied();
        }

        \$pointGroups = \$pointGroupModel->getEntities();
        \$fields      = [];
        foreach (\$pointGroups as \$group) {
            \$fields[] = ContactGroupPointsType::getFieldKey(\$group->getId());
        }

        \$initData = [];
        foreach (\$lead->getGroupScores() as \$score) {
            \$initData[ContactGroupPointsType::getFieldKey(\$score->getGroup()->getId())] = \$score->getScore();
        }

        \$form = \$this->formFactory->create(ContactGroupPointsType::class, \$initData, [
            \x27action\x27 => \$this->generateUrl(\x27mautic_contact_action\x27, [
                \x27objectAction\x27 => \x27contactGroupPoints\x27,
                \x27objectId\x27     => \$objectId,
            ]),
            \x27point_groups\x27 => \$pointGroups,
        ]);

        if (Request::METHOD_POST === \$request->getMethod()) {
            if (!\$this->isFormCancelled(\$form)) {
                if (\$this->isFormValid(\$form)) {
                    \$leadUpdated = false;
                    \$postData    = \$form->getData();
                    foreach (\$pointGroups as \$group) {
                        \$scoreKey = ContactGroupPointsType::getFieldKey(\$group->getId());
                        \$oldScore = \$initData[\$scoreKey] ?? null;
                        \$newScore = \$postData[\$scoreKey];
                        if (!is_null(\$oldScore) && is_null(\$newScore)) {
                            // set 0 when the new score is not present, but the record exists
                            \$newScore = 0;
                        }

                        if (!is_null(\$newScore) && \$newScore !== \$oldScore) {
                            \$pointGroupModel->adjustPoints(\$lead, \$group, \$newScore, Lead::POINTS_SET);
                            \$delta = \$newScore - (\$oldScore ?? 0);

                            // add a lead point change log
                            \$log = new PointsChangeLog();
                            \$log->setDelta(\$delta);
                            \$log->setLead(\$lead);
                            \$log->setType(\x27manual\x27);
                            \$log->setEventName(\$this->translator->trans(\x27mautic.point.event.manual_change\x27));
                            \$log->setActionName(\x27\x27);
                            \$log->setIpAddress(\$ipLookupHelper->getIpAddress());
                            \$log->setDateAdded(new \\DateTime());
                            \$log->setGroup(\$group);
                            \$lead->addPointsChangeLog(\$log);
                            \$leadUpdated = true;
                        }
                    }

                    if (\$leadUpdated) {
                        \$model->saveEntity(\$lead);
                    }

                    return \$this->postActionRedirect(
                        [
                            \x27returnUrl\x27 => \$this->generateUrl(\x27mautic_contact_action\x27, [
                                \x27objectId\x27     => \$lead->getId(),
                                \x27objectAction\x27 => \x27view\x27,
                            ]),
                            \x27viewParameters\x27  => [
                                \x27objectId\x27     => \$lead->getId(),
                                \x27objectAction\x27 => \x27view\x27,
                            ],
                            \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\LeadController::viewAction\x27,
                            \x27passthroughVars\x27 => [
                                \x27closeModal\x27 => 1,
                            ],
                        ]
                    );
                }
            }
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => array_merge(
                    [
                        \x27fields\x27 => \$fields,
                        \x27form\x27   => \$form->createView(),
                        \x27lead\x27   => \$lead,
                    ],
                ),
                \x27contentTemplate\x27 => \x27@MauticLead/Lead/group_points.html.twig\x27,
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
        return "@bundles/LeadBundle/Controller/LeadController.php";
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
        return new Source("", "@bundles/LeadBundle/Controller/LeadController.php", "/var/www/html/mautic/app/bundles/LeadBundle/Controller/LeadController.php");
    }
}
