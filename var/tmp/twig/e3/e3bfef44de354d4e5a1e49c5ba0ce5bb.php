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

/* @bundles/FormBundle/Controller/FormController.php */
class __TwigTemplate_f527c36af509acdbe9f01b8479d49527 extends Template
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

namespace Mautic\\FormBundle\\Controller;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\CoreBundle\\Controller\\FormController as CommonFormController;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Factory\\PageHelperFactoryInterface;
use Mautic\\CoreBundle\\Form\\Type\\DateRangeType;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\ThemeHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\CoreBundle\\Twig\\Helper\\AnalyticsHelper;
use Mautic\\CoreBundle\\Twig\\Helper\\AssetsHelper;
use Mautic\\FormBundle\\Collector\\AlreadyMappedFieldCollectorInterface;
use Mautic\\FormBundle\\Collector\\MappedObjectCollector;
use Mautic\\FormBundle\\Entity\\Field;
use Mautic\\FormBundle\\Entity\\Form;
use Mautic\\FormBundle\\Exception\\ValidationException;
use Mautic\\FormBundle\\Helper\\FormFieldHelper;
use Mautic\\FormBundle\\Model\\FormModel;
use Mautic\\FormBundle\\Model\\SubmissionModel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormError;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;

class FormController extends CommonFormController
{
    public function __construct(
        FormFactoryInterface \$formFactory,
        FormFieldHelper \$fieldHelper,
        private AlreadyMappedFieldCollectorInterface \$alreadyMappedFieldCollector,
        private MappedObjectCollector \$mappedObjectCollector,
        ManagerRegistry \$doctrine,
        ModelFactory \$modelFactory,
        UserHelper \$userHelper,
        CoreParametersHelper \$coreParametersHelper,
        EventDispatcherInterface \$dispatcher,
        Translator \$translator,
        FlashBag \$flashBag,
        RequestStack \$requestStack,
        CorePermissions \$security,
    ) {
        parent::__construct(\$formFactory, \$fieldHelper, \$doctrine, \$modelFactory, \$userHelper, \$coreParametersHelper, \$dispatcher, \$translator, \$flashBag, \$requestStack, \$security);
    }

    /**
     * @param int \$page
     *
     * @return \\Symfony\\Component\\HttpFoundation\\JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function indexAction(Request \$request, PageHelperFactoryInterface \$pageHelperFactory, \$page = 1)
    {
        // set some permissions
        \$permissions = \$this->security->isGranted(
            [
                \x27form:forms:viewown\x27,
                \x27form:forms:viewother\x27,
                \x27form:forms:create\x27,
                \x27form:forms:editown\x27,
                \x27form:forms:editother\x27,
                \x27form:forms:deleteown\x27,
                \x27form:forms:deleteother\x27,
                \x27form:forms:publishown\x27,
                \x27form:forms:publishother\x27,
            ],
            \x27RETURN_ARRAY\x27
        );

        if (!\$permissions[\x27form:forms:viewown\x27] && !\$permissions[\x27form:forms:viewother\x27]) {
            return \$this->accessDenied();
        }

        \$this->setListFilters();

        \$session = \$request->getSession();

        \$pageHelper = \$pageHelperFactory->make(\x27mautic.form\x27, \$page);
        \$limit      = \$pageHelper->getLimit();
        \$start      = \$pageHelper->getStart();
        \$search     = \$request->get(\x27search\x27, \$session->get(\x27mautic.form.filter\x27, \x27\x27));
        \$filter     = [\x27string\x27 => \$search, \x27force\x27 => []];
        \$session->set(\x27mautic.form.filter\x27, \$search);

        if (!\$permissions[\x27form:forms:viewother\x27]) {
            \$filter[\x27force\x27][] = [\x27column\x27 => \x27f.createdBy\x27, \x27expr\x27 => \x27eq\x27, \x27value\x27 => \$this->user->getId()];
        }

        \$orderBy    = \$session->get(\x27mautic.form.orderby\x27, \x27f.dateModified\x27);
        \$orderByDir = \$session->get(\x27mautic.form.orderbydir\x27, \$this->getDefaultOrderDirection());
        \$forms      = \$this->getModel(\x27form.form\x27)->getEntities(
            [
                \x27start\x27      => \$start,
                \x27limit\x27      => \$limit,
                \x27filter\x27     => \$filter,
                \x27orderBy\x27    => \$orderBy,
                \x27orderByDir\x27 => \$orderByDir,
            ]
        );

        \$count = count(\$forms);

        if (\$count && \$count < (\$start + 1)) {
            // the number of entities are now less then the current page so redirect to the last page
            \$lastPage = \$pageHelper->countPage(\$count);
            \$pageHelper->rememberPage(\$lastPage);
            \$returnUrl = \$this->generateUrl(\x27mautic_form_index\x27, [\x27page\x27 => \$lastPage]);

            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$lastPage],
                    \x27contentTemplate\x27 => \x27Mautic\\FormBundle\\Controller\\FormController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27#mautic_form_index\x27,
                        \x27mauticContent\x27 => \x27form\x27,
                    ],
                ]
            );
        }

        \$pageHelper->rememberPage(\$page);

        return \$this->delegateView(
            [
                \x27viewParameters\x27  => [
                    \x27searchValue\x27 => \$search,
                    \x27items\x27       => \$forms,
                    \x27totalItems\x27  => \$count,
                    \x27page\x27        => \$page,
                    \x27limit\x27       => \$limit,
                    \x27permissions\x27 => \$permissions,
                    \x27security\x27    => \$this->security,
                    \x27tmpl\x27        => \$request->get(\x27tmpl\x27, \x27index\x27),
                ],
                \x27contentTemplate\x27 => \x27@MauticForm/Form/list.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_form_index\x27,
                    \x27mauticContent\x27 => \x27form\x27,
                    \x27route\x27         => \$this->generateUrl(\x27mautic_form_index\x27, [\x27page\x27 => \$page]),
                ],
            ]
        );
    }

    /**
     * Loads a specific form into the detailed panel.
     *
     * @param int \$objectId
     *
     * @return \\Symfony\\Component\\HttpFoundation\\JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function viewAction(Request \$request, \$objectId)
    {
        /** @var FormModel \$model */
        \$model      = \$this->getModel(\x27form\x27);
        \$activeForm = \$model->getEntity(\$objectId);

        // set the page we came from
        \$page = \$request->getSession()->get(\x27mautic.form.page\x27, 1);

        if (null === \$activeForm) {
            // set the return URL
            \$returnUrl = \$this->generateUrl(\x27mautic_form_index\x27, [\x27page\x27 => \$page]);

            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$page],
                    \x27contentTemplate\x27 => \x27Mautic\\FormBundle\\Controller\\FormController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27#mautic_form_index\x27,
                        \x27mauticContent\x27 => \x27form\x27,
                    ],
                    \x27flashes\x27 => [
                        [
                            \x27type\x27    => \x27error\x27,
                            \x27msg\x27     => \x27mautic.form.error.notfound\x27,
                            \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                        ],
                    ],
                ]
            );
        } elseif (!\$this->security->hasEntityAccess(
            \x27form:forms:viewown\x27,
            \x27form:forms:viewother\x27,
            \$activeForm->getCreatedBy()
        )
        ) {
            return \$this->accessDenied();
        }

        \$permissions = \$this->security->isGranted(
            [
                \x27form:forms:viewown\x27,
                \x27form:forms:viewother\x27,
                \x27form:forms:create\x27,
                \x27form:forms:editown\x27,
                \x27form:forms:editother\x27,
                \x27form:forms:deleteown\x27,
                \x27form:forms:deleteother\x27,
                \x27form:forms:publishown\x27,
                \x27form:forms:publishother\x27,
            ],
            \x27RETURN_ARRAY\x27
        );

        // Audit Log
        \$auditLogModel = \$this->getModel(\x27core.auditlog\x27);
        \\assert(\$auditLogModel instanceof AuditLogModel);
        \$logs = \$auditLogModel->getLogForObject(\x27form\x27, \$objectId, \$activeForm->getDateAdded());

        // Init the date range filter form
        \$dateRangeValues = \$request->query->all()[\x27daterange\x27] ?? \$request->request->all()[\x27daterange\x27] ?? [];
        \$action          = \$this->generateUrl(\x27mautic_form_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$objectId]);
        \$dateRangeForm   = \$this->formFactory->create(DateRangeType::class, \$dateRangeValues, [\x27action\x27 => \$action]);

        \$formSubmissionModel = \$this->getModel(\x27form.submission\x27);
        \\assert(\$formSubmissionModel instanceof SubmissionModel);
        // Submission stats per time period
        \$timeStats = \$formSubmissionModel->getSubmissionsLineChartData(
            null,
            new \\DateTime(\$dateRangeForm->get(\x27date_from\x27)->getData()),
            new \\DateTime(\$dateRangeForm->get(\x27date_to\x27)->getData()),
            null,
            [\x27form_id\x27 => \$objectId]
        );

        // Only show actions and fields that still exist
        \$customComponents  = \$model->getCustomComponents();
        \$activeFormActions = [];
        foreach (\$activeForm->getActions() as \$formAction) {
            if (!isset(\$customComponents[\x27actions\x27][\$formAction->getType()])) {
                continue;
            }
            \$type                          = explode(\x27.\x27, \$formAction->getType());
            \$activeFormActions[\$type[0]][] = \$formAction;
        }

        \$activeFormFields = [];
        \$availableFields  = array_flip(\$this->fieldHelper->getChoiceList(\$customComponents[\x27fields\x27]));
        foreach (\$activeForm->getFields() as \$field) {
            if (!isset(\$availableFields[\$field->getType()])) {
                continue;
            }

            \$activeFormFields[] = \$field;
        }

        \$submissionCounts = \$formSubmissionModel->getRepository()->getSubmissionCounts(\$activeForm);

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27activeForm\x27       => \$activeForm,
                    \x27submissionCounts\x27 => \$submissionCounts,
                    \x27page\x27             => \$page,
                    \x27logs\x27             => \$logs,
                    \x27permissions\x27      => \$permissions,
                    \x27stats\x27            => [
                        \x27submissionsInTime\x27 => \$timeStats,
                    ],
                    \x27dateRangeForm\x27     => \$dateRangeForm->createView(),
                    \x27activeFormActions\x27 => \$activeFormActions,
                    \x27activeFormFields\x27  => \$activeFormFields,
                    \x27formScript\x27        => htmlspecialchars(\$model->getFormScript(\$activeForm), ENT_QUOTES, \x27UTF-8\x27),
                    \x27formContent\x27       => htmlspecialchars(\$model->getContent(\$activeForm, false), ENT_QUOTES, \x27UTF-8\x27),
                    \x27availableActions\x27  => \$customComponents[\x27actions\x27],
                ],
                \x27contentTemplate\x27 => \x27@MauticForm/Form/details.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_form_index\x27,
                    \x27mauticContent\x27 => \x27form\x27,
                    \x27route\x27         => \$action,
                ],
            ]
        );
    }

    /**
     * Generates new form and processes post data.
     *
     * @return array|\\Symfony\\Component\\HttpFoundation\\JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     *
     * @throws \\Exception
     */
    public function newAction(Request \$request)
    {
        /** @var FormModel \$model */
        \$model   = \$this->getModel(\x27form\x27);
        \$entity  = \$model->getEntity();
        \$session = \$request->getSession();

        if (!\$this->security->isGranted(\x27form:forms:create\x27)) {
            return \$this->accessDenied();
        }

        // set the page we came from
        \$page       = \$request->getSession()->get(\x27mautic.form.page\x27, 1);
        \$mauticform = \$request->request->all()[\x27mauticform\x27] ?? [];
        \$sessionId  = \$mauticform[\x27sessionId\x27] ?? \x27mautic_\x27.sha1(uniqid(mt_rand(), true));

        // set added/updated fields
        \$modifiedFields = \$session->get(\x27mautic.form.\x27.\$sessionId.\x27.fields.modified\x27, []);
        \$deletedFields  = \$session->get(\x27mautic.form.\x27.\$sessionId.\x27.fields.deleted\x27, []);

        // set added/updated actions
        \$modifiedActions = \$session->get(\x27mautic.form.\x27.\$sessionId.\x27.actions.modified\x27, []);
        \$deletedActions  = \$session->get(\x27mautic.form.\x27.\$sessionId.\x27.actions.deleted\x27, []);

        \$action = \$this->generateUrl(\x27mautic_form_action\x27, [\x27objectAction\x27 => \x27new\x27]);
        \$form   = \$model->createForm(\$entity, \$this->formFactory, \$action);

        // /Check for a submitted form and process it
        if (\x27POST\x27 == \$request->getMethod()) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    // only save fields that are not to be deleted
                    \$fields = array_diff_key(\$modifiedFields, array_flip(\$deletedFields));

                    // make sure that at least one field is selected
                    if (empty(\$fields)) {
                        // set the error
                        \$form->addError(
                            new FormError(
                                \$this->translator->trans(\x27mautic.form.form.fields.notempty\x27, [], \x27validators\x27)
                            )
                        );
                        \$valid = false;
                    } else {
                        \$model->setFields(\$entity, \$fields);

                        try {
                            // Set alias to prevent SQL errors
                            \$alias = \$model->cleanAlias(\$entity->getName(), \x27\x27, 10);
                            \$entity->setAlias(\$alias);

                            // Set timestamps
                            \$model->setTimestamps(\$entity, true, false);

                            // Save the form first and new actions so that new fields are available to actions.
                            // Using the repository function to not trigger the listeners twice.

                            \$model->getRepository()->saveEntity(\$entity);

                            // Only save actions that are not to be deleted
                            \$actions = array_diff_key(\$modifiedActions, array_flip(\$deletedActions));

                            // Set and persist actions
                            \$model->setActions(\$entity, \$actions);

                            // Save and trigger listeners
                            \$model->saveEntity(\$entity, \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked());

                            \$this->addFlashMessage(
                                \x27mautic.core.notice.created\x27,
                                [
                                    \x27%name%\x27      => \$entity->getName(),
                                    \x27%menu_link%\x27 => \x27mautic_form_index\x27,
                                    \x27%url%\x27       => \$this->generateUrl(
                                        \x27mautic_form_action\x27,
                                        [
                                            \x27objectAction\x27 => \x27edit\x27,
                                            \x27objectId\x27     => \$entity->getId(),
                                        ]
                                    ),
                                ]
                            );

                            if (\$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked()) {
                                \$viewParameters = [
                                    \x27objectAction\x27 => \x27view\x27,
                                    \x27objectId\x27     => \$entity->getId(),
                                ];
                                \$returnUrl = \$this->generateUrl(\x27mautic_form_action\x27, \$viewParameters);
                                \$template  = \x27Mautic\\FormBundle\\Controller\\FormController::viewAction\x27;
                            } else {
                                // return edit view so that all the session stuff is loaded
                                return \$this->editAction(\$request, \$entity->getId(), true);
                            }
                        } catch (ValidationException \$ex) {
                            \$form->addError(
                                new FormError(
                                    \$ex->getMessage()
                                )
                            );
                            \$valid = false;
                        } catch (\\Exception \$e) {
                            \$form[\x27name\x27]->addError(
                                new FormError(\$this->translator->trans(\x27mautic.form.schema.failed\x27, [], \x27validators\x27))
                            );
                            \$valid = false;

                            if (\x27dev\x27 == \$this->getParameter(\x27kernel.environment\x27)) {
                                throw \$e;
                            }
                        }
                    }
                }
            } else {
                \$viewParameters = [\x27page\x27 => \$page];
                \$returnUrl      = \$this->generateUrl(\x27mautic_form_index\x27, \$viewParameters);
                \$template       = \x27Mautic\\FormBundle\\Controller\\FormController::indexAction\x27;
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                // clear temporary fields
                \$this->clearSessionComponents(\$request, \$sessionId);

                return \$this->postActionRedirect(
                    [
                        \x27returnUrl\x27       => \$returnUrl,
                        \x27viewParameters\x27  => \$viewParameters,
                        \x27contentTemplate\x27 => \$template,
                        \x27passthroughVars\x27 => [
                            \x27activeLink\x27    => \x27#mautic_form_index\x27,
                            \x27mauticContent\x27 => \x27form\x27,
                        ],
                    ]
                );
            }
        } else {
            // clear out existing fields in case the form was refreshed, browser closed, etc
            \$this->clearSessionComponents(\$request, \$sessionId);
            \$modifiedFields = \$modifiedActions = \$deletedActions = \$deletedFields = [];

            \$form->get(\x27sessionId\x27)->setData(\$sessionId);

            // add a submit button
            \$keyId = \x27new\x27.hash(\x27sha1\x27, uniqid(mt_rand()));
            \$field = new Field();

            \$modifiedFields[\$keyId]                    = \$field->convertToArray();
            \$modifiedFields[\$keyId][\x27label\x27]           = \$this->translator->trans(\x27mautic.core.form.submit\x27);
            \$modifiedFields[\$keyId][\x27alias\x27]           = \x27submit\x27;
            \$modifiedFields[\$keyId][\x27showLabel\x27]       = 1;
            \$modifiedFields[\$keyId][\x27type\x27]            = \x27button\x27;
            \$modifiedFields[\$keyId][\x27id\x27]              = \$keyId;
            \$modifiedFields[\$keyId][\x27inputAttributes\x27] = \x27class=\"btn btn-ghost\"\x27;
            \$modifiedFields[\$keyId][\x27formId\x27]          = \$sessionId;
            unset(\$modifiedFields[\$keyId][\x27form\x27]);
            \$session->set(\x27mautic.form.\x27.\$sessionId.\x27.fields.modified\x27, \$modifiedFields);
        }

        // fire the form builder event
        \$customComponents = \$model->getCustomComponents();

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27fields\x27         => \$this->fieldHelper->getChoiceList(\$customComponents[\x27fields\x27]),
                    \x27formFields\x27     => \$modifiedFields,
                    \x27mappedFields\x27   => \$this->mappedObjectCollector->buildCollection(...\$entity->getMappedFieldObjects()),
                    \x27deletedFields\x27  => \$deletedFields,
                    \x27viewOnlyFields\x27 => \$customComponents[\x27viewOnlyFields\x27],
                    \x27actions\x27        => \$customComponents[\x27choices\x27],
                    \x27actionSettings\x27 => \$customComponents[\x27actions\x27],
                    \x27formActions\x27    => \$modifiedActions,
                    \x27deletedActions\x27 => \$deletedActions,
                    \x27tmpl\x27           => \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27,
                    \x27activeForm\x27     => \$entity,
                    \x27form\x27           => \$form->createView(),
                    \x27inBuilder\x27      => true,
                ],
                \x27contentTemplate\x27 => \x27@MauticForm/Builder/index.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_form_index\x27,
                    \x27mauticContent\x27 => \x27form\x27,
                    \x27route\x27         => \$this->generateUrl(
                        \x27mautic_form_action\x27,
                        [
                            \x27objectAction\x27 => (!empty(\$valid) ? \x27edit\x27 : \x27new\x27), // valid means a new form was applied
                            \x27objectId\x27     => \$entity->getId(),
                        ]
                    ),
                ],
            ]
        );
    }

    /**
     * Generates edit form and processes post data.
     *
     * @param int|Form \$objectId
     * @param bool     \$ignorePost
     * @param bool     \$forceTypeSelection
     *
     * @return \\Symfony\\Component\\HttpFoundation\\JsonResponse|Response
     */
    public function editAction(Request \$request, \$objectId, \$ignorePost = false, \$forceTypeSelection = false)
    {
        /** @var FormModel \$model */
        \$model            = \$this->getModel(\x27form\x27);
        \$formData         = \$request->request->all()[\x27mauticform\x27] ?? [];
        \$sessionId        = \$formData[\x27sessionId\x27] ?? null;
        \$customComponents = \$model->getCustomComponents();
        \$modifiedFields   = [];
        \$deletedFields    = [];
        \$modifiedActions  = [];
        \$deletedActions   = [];

        if (\$objectId instanceof Form) {
            \$entity   = \$objectId;
            \$objectId = \x27mautic_\x27.sha1(uniqid(mt_rand(), true));
        } else {
            \$entity = \$model->getEntity(\$objectId);

            // Process submit of cloned form
            if (null == \$entity && \$objectId == \$sessionId) {
                \$entity = \$model->getEntity();
            }
        }

        \$session    = \$request->getSession();
        \$cleanSlate = true;

        // set the page we came from
        \$page = \$request->getSession()->get(\x27mautic.form.page\x27, 1);

        // set the return URL
        \$returnUrl = \$this->generateUrl(\x27mautic_form_index\x27, [\x27page\x27 => \$page]);

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\FormBundle\\Controller\\FormController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_form_index\x27,
                \x27mauticContent\x27 => \x27form\x27,
            ],
        ];

        // form not found
        if (null === \$entity) {
            return \$this->postActionRedirect(
                array_merge(
                    \$postActionVars,
                    [
                        \x27flashes\x27 => [
                            [
                                \x27type\x27    => \x27error\x27,
                                \x27msg\x27     => \x27mautic.form.error.notfound\x27,
                                \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                            ],
                        ],
                    ]
                )
            );
        } elseif (!\$this->security->hasEntityAccess(
            \x27form:forms:editown\x27,
            \x27form:forms:editother\x27,
            \$entity->getCreatedBy()
        )
        ) {
            return \$this->accessDenied();
        } elseif (\$model->isLocked(\$entity)) {
            // deny access if the entity is locked
            return \$this->isLocked(\$postActionVars, \$entity, \x27form.form\x27);
        }

        \$action = \$this->generateUrl(\x27mautic_form_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]);
        \$form   = \$model->createForm(\$entity, \$this->formFactory, \$action);

        // /Check for a submitted form and process it
        if (!\$ignorePost && \x27POST\x27 == \$request->getMethod()) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                // set added/updated fields
                \$modifiedFields = \$session->get(\x27mautic.form.\x27.\$objectId.\x27.fields.modified\x27, []);
                \$deletedFields  = \$session->get(\x27mautic.form.\x27.\$objectId.\x27.fields.deleted\x27, []);
                \$fields         = array_diff_key(\$modifiedFields, array_flip(\$deletedFields));

                // set added/updated actions
                \$modifiedActions = \$session->get(\x27mautic.form.\x27.\$objectId.\x27.actions.modified\x27, []);
                \$deletedActions  = \$session->get(\x27mautic.form.\x27.\$objectId.\x27.actions.deleted\x27, []);
                \$actions         = array_diff_key(\$modifiedActions, array_flip(\$deletedActions));

                if (\$valid = \$this->isFormValid(\$form)) {
                    // make sure that at least one field is selected
                    if (empty(\$fields)) {
                        // set the error
                        \$form->addError(
                            new FormError(
                                \$this->translator->trans(\x27mautic.form.form.fields.notempty\x27, [], \x27validators\x27)
                            )
                        );
                        \$valid = false;
                    } else {
                        \$model->setFields(\$entity, \$fields);
                        \$model->deleteFields(\$entity, \$deletedFields);

                        \$alias = \$entity->getAlias();

                        if (empty(\$alias)) {
                            \$alias = \$model->cleanAlias(\$entity->getName(), \x27\x27, 10);
                            \$entity->setAlias(\$alias);
                        }

                        if (!\$entity->getId()) {
                            // Set timestamps because this is a new clone
                            \$model->setTimestamps(\$entity, true, false);
                        }

                        // save the form first so that new fields are available to actions
                        // use the repository method to not trigger listeners twice
                        try {
                            \$model->getRepository()->saveEntity(\$entity);

                            if (count(\$actions)) {
                                // Now set and persist the actions
                                \$model->setActions(\$entity, \$actions);
                            }

                            // Delete deleted actions
                            \$model->deleteActions(\$entity, \$deletedActions);

                            // Persist and execute listeners
                            \$model->saveEntity(\$entity, \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked());

                            // Reset objectId to entity ID (can be session ID in case of cloned entity)
                            \$objectId = \$entity->getId();

                            \$this->addFlashMessage(
                                \x27mautic.core.notice.updated\x27,
                                [
                                    \x27%name%\x27      => \$entity->getName(),
                                    \x27%menu_link%\x27 => \x27mautic_form_index\x27,
                                    \x27%url%\x27       => \$this->generateUrl(
                                        \x27mautic_form_action\x27,
                                        [
                                            \x27objectAction\x27 => \x27edit\x27,
                                            \x27objectId\x27     => \$entity->getId(),
                                        ]
                                    ),
                                ]
                            );

                            if (\$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked()) {
                                \$viewParameters = [
                                    \x27objectAction\x27 => \x27view\x27,
                                    \x27objectId\x27     => \$entity->getId(),
                                ];
                                \$returnUrl = \$this->generateUrl(\x27mautic_form_action\x27, \$viewParameters);
                                \$template  = \x27Mautic\\FormBundle\\Controller\\FormController::viewAction\x27;
                            }
                        } catch (ValidationException \$ex) {
                            \$form->addError(
                                new FormError(
                                    \$ex->getMessage()
                                )
                            );
                            \$valid = false;
                        }
                    }
                }
            } else {
                // unlock the entity
                \$model->unlockEntity(\$entity);

                \$viewParameters = [\x27page\x27 => \$page];
                \$returnUrl      = \$this->generateUrl(\x27mautic_form_index\x27, \$viewParameters);
                \$template       = \x27Mautic\\FormBundle\\Controller\\FormController::indexAction\x27;
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                // remove fields from session
                \$this->clearSessionComponents(\$request, \$objectId);

                // Clear session items in case columns changed
                \$session->remove(\x27mautic.formresult.\x27.\$entity->getId().\x27.orderby\x27);
                \$session->remove(\x27mautic.formresult.\x27.\$entity->getId().\x27.orderbydir\x27);
                \$session->remove(\x27mautic.formresult.\x27.\$entity->getId().\x27.filters\x27);

                return \$this->postActionRedirect(
                    array_merge(
                        \$postActionVars,
                        [
                            \x27returnUrl\x27       => \$returnUrl,
                            \x27viewParameters\x27  => \$viewParameters,
                            \x27contentTemplate\x27 => \$template,
                        ]
                    )
                );
            } elseif (\$valid && \$form->get(\x27buttons\x27)->get(\x27apply\x27)->isClicked()) {
                // Rebuild everything to include new ids
                \$cleanSlate = true;
                \$reorder    = true;

                if (\$valid) {
                    // Rebuild the form with new action so that apply doesn\x27t keep creating a clone
                    \$action = \$this->generateUrl(\x27mautic_form_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$entity->getId()]);
                    \$form   = \$model->createForm(\$entity, \$this->formFactory, \$action);
                }
            }
        } else {
            \$cleanSlate = true;

            // lock the entity
            \$model->lockEntity(\$entity);
        }

        if (!\$form->isSubmitted()) {
            \$form->get(\x27sessionId\x27)->setData(\$objectId);
        }

        // Get field and action settings
        \$availableFields = \$this->fieldHelper->getChoiceList(\$customComponents[\x27fields\x27]);

        if (\$cleanSlate) {
            // clean slate
            \$this->clearSessionComponents(\$request, \$objectId);
            \$this->alreadyMappedFieldCollector->removeAllForForm(\$objectId);

            // load existing fields into session
            \$modifiedFields   = [];
            \$existingFields   = \$entity->getFields()->toArray();
            \$fieldMap         = [];
            \$submitButton     = false;

            foreach (\$existingFields as \$fieldId => \$formField) {
                // Check to see if the field still exists

                if (\x27button\x27 == \$formField->getType()) {
                    // submit button found
                    \$submitButton = true;
                }
                if (\x27button\x27 !== \$formField->getType() && !in_array(\$formField->getType(), \$availableFields)) {
                    continue;
                }

                \$id    = \$formField->getId();
                \$field = \$formField->convertToArray();

                if (!\$id) {
                    // Cloned entity
                    \$id = \$field[\x27id\x27] = \$field[\x27sessionId\x27] = \$fieldMap[\$fieldId] = \x27new\x27.hash(\x27sha1\x27, uniqid(mt_rand()));
                    if (isset(\$field[\x27parent\x27])) {
                        \$field[\x27parent\x27] = \$fieldMap[\$field[\x27parent\x27]];
                    }
                }

                unset(\$field[\x27form\x27]);

                if (isset(\$customComponents[\x27fields\x27][\$field[\x27type\x27]])) {
                    // Set the custom parameters
                    \$field[\x27customParameters\x27] = \$customComponents[\x27fields\x27][\$field[\x27type\x27]];
                }

                \$field[\x27formId\x27]     = \$objectId;
                \$modifiedFields[\$id] = \$field;

                if (!empty(\$field[\x27mappedObject\x27]) && !empty(\$field[\x27mappedField\x27]) && empty(\$field[\x27parent\x27])) {
                    \$this->alreadyMappedFieldCollector->addField(\$objectId, \$field[\x27mappedObject\x27], \$field[\x27mappedField\x27]);
                }
            }

            if (!\$submitButton) { // means something deleted the submit button from the form
                // add a submit button
                \$keyId = \x27new\x27.hash(\x27sha1\x27, uniqid(mt_rand()));
                \$field = new Field();

                \$modifiedFields[\$keyId]                    = \$field->convertToArray();
                \$modifiedFields[\$keyId][\x27label\x27]           = \$this->translator->trans(\x27mautic.core.form.submit\x27);
                \$modifiedFields[\$keyId][\x27alias\x27]           = \x27submit\x27;
                \$modifiedFields[\$keyId][\x27showLabel\x27]       = 1;
                \$modifiedFields[\$keyId][\x27type\x27]            = \x27button\x27;
                \$modifiedFields[\$keyId][\x27id\x27]              = \$keyId;
                \$modifiedFields[\$keyId][\x27inputAttributes\x27] = \x27class=\"btn btn-ghost\"\x27;
                \$modifiedFields[\$keyId][\x27formId\x27]          = \$objectId;
                unset(\$modifiedFields[\$keyId][\x27form\x27]);
            }

            if (!empty(\$reorder)) {
                uasort(
                    \$modifiedFields,
                    fn (\$a, \$b): int => \$a[\x27order\x27] <=> \$b[\x27order\x27]
                );
            }

            \$session->set(\x27mautic.form.\x27.\$objectId.\x27.fields.modified\x27, \$modifiedFields);
            \$deletedFields = [];

            // Load existing actions into session
            \$modifiedActions = [];
            \$existingActions = \$entity->getActions()->toArray();

            foreach (\$existingActions as \$formAction) {
                // Check to see if the action still exists
                if (!isset(\$customComponents[\x27actions\x27][\$formAction->getType()])) {
                    continue;
                }

                \$id     = \$formAction->getId();
                \$action = \$formAction->convertToArray();

                if (!\$id) {
                    // Cloned entity so use a random Id instead
                    \$action[\x27id\x27] = \$id = \x27new\x27.hash(\x27sha1\x27, uniqid(mt_rand()));
                }
                unset(\$action[\x27form\x27]);

                \$modifiedActions[\$id] = \$action;
            }

            if (!empty(\$reorder)) {
                uasort(
                    \$modifiedActions,
                    fn (\$a, \$b): int => \$a[\x27order\x27] <=> \$b[\x27order\x27]
                );
            }

            \$session->set(\x27mautic.form.\x27.\$objectId.\x27.actions.modified\x27, \$modifiedActions);
            \$deletedActions = [];
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27fields\x27             => \$availableFields,
                    \x27formFields\x27         => \$modifiedFields,
                    \x27deletedFields\x27      => \$deletedFields,
                    \x27mappedFields\x27       => \$this->mappedObjectCollector->buildCollection(...\$entity->getMappedFieldObjects()),
                    \x27formActions\x27        => \$modifiedActions,
                    \x27deletedActions\x27     => \$deletedActions,
                    \x27viewOnlyFields\x27     => \$customComponents[\x27viewOnlyFields\x27],
                    \x27actions\x27            => \$customComponents[\x27choices\x27],
                    \x27actionSettings\x27     => \$customComponents[\x27actions\x27],
                    \x27fieldSettings\x27      => \$customComponents[\x27fields\x27],
                    \x27tmpl\x27               => \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27,
                    \x27activeForm\x27         => \$entity,
                    \x27form\x27               => \$form->createView(),
                    \x27forceTypeSelection\x27 => \$forceTypeSelection,
                    \x27inBuilder\x27          => true,
                ],
                \x27contentTemplate\x27 => \x27@MauticForm/Builder/index.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_form_index\x27,
                    \x27mauticContent\x27 => \x27form\x27,
                    \x27route\x27         => \$this->generateUrl(
                        \x27mautic_form_action\x27,
                        [
                            \x27objectAction\x27 => \x27edit\x27,
                            \x27objectId\x27     => \$entity->getId(),
                        ]
                    ),
                ],
            ]
        );
    }

    /**
     * Clone an entity.
     *
     * @param int \$objectId
     *
     * @return \\Symfony\\Component\\HttpFoundation\\JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function cloneAction(Request \$request, \$objectId)
    {
        \$model = \$this->getModel(\x27form.form\x27);

        /** @var Form \$entity */
        \$entity = \$model->getEntity(\$objectId);

        if (null != \$entity) {
            if (!\$this->security->isGranted(\x27form:forms:create\x27)
                || !\$this->security->hasEntityAccess(
                    \x27form:forms:viewown\x27,
                    \x27form:forms:viewother\x27,
                    \$entity->getCreatedBy()
                )
            ) {
                return \$this->accessDenied();
            }

            \$entity = clone \$entity;
            \$entity->setIsPublished(false);

            // Clone the forms\x27s fields
            \$fields = \$entity->getFields()->toArray();
            /** @var Field \$field */
            foreach (\$fields as \$field) {
                \$fieldClone = clone \$field;
                \$fieldClone->setForm(\$entity);
                \$fieldClone->setSessionId(null);
                \$entity->addField(\$field->getId(), \$fieldClone);
            }

            // Clone the forms\x27s actions
            \$actions = \$entity->getActions()->toArray();
            /** @var \\Mautic\\FormBundle\\Entity\\Action \$action */
            foreach (\$actions as \$action) {
                \$actionClone = clone \$action;
                \$actionClone->setForm(\$entity);
                \$entity->addAction(\$action->getId(), \$actionClone);
            }
        }

        return \$this->editAction(\$request, \$entity, true);
    }

    /**
     * Gives a preview of the form.
     *
     * @param int \$objectId
     */
    public function previewAction(\$objectId, ThemeHelper \$themeHelper, AssetsHelper \$assetsHelper, AnalyticsHelper \$analyticsHelper): Response
    {
        /** @var FormModel \$model */
        \$model = \$this->getModel(\x27form.form\x27);
        \$form  = \$model->getEntity(\$objectId);

        if (null === \$form) {
            \$html =
                \x27<h1>\x27.
                \$this->translator->trans(\x27mautic.form.error.notfound\x27, [\x27%id%\x27 => \$objectId], \x27flashes\x27).
                \x27</h1>\x27;
        } elseif (!\$this->security->hasEntityAccess(
            \x27form:forms:editown\x27,
            \x27form:forms:editother\x27,
            \$form->getCreatedBy()
        )
        ) {
            \$html = \x27<h1>\x27.\$this->translator->trans(\x27mautic.core.error.accessdenied\x27, [], \x27flashes\x27).\x27</h1>\x27;
        } else {
            \$html = \$model->getContent(\$form, true, false);
        }

        \$model->populateValuesWithGetParameters(\$form, \$html);

        \$viewParams = [
            \x27content\x27     => \$html,
            \x27stylesheets\x27 => [],
            \x27name\x27        => \$form->getName(),
            \x27metaRobots\x27  => \x27<meta name=\"robots\" content=\"index\">\x27,
        ];

        if (\$form->getNoIndex()) {
            \$viewParams[\x27metaRobots\x27] = \x27<meta name=\"robots\" content=\"noindex\">\x27;
        }

        // Use form specific template or system-wide default theme
        \$template = \$form->getTemplate() ?? \$this->coreParametersHelper->get(\x27theme\x27);
        if (!empty(\$template)) {
            \$theme = \$themeHelper->getTheme(\$template);
            if (\$theme->getTheme() != \$template) {
                \$config = \$theme->getConfig();
                if (in_array(\x27form\x27, \$config[\x27features\x27])) {
                    \$template = \$theme->getTheme();
                } else {
                    \$template = null;
                }
            }
        }

        \$viewParams[\x27template\x27] = \$template;

        if (!empty(\$template)) {
            \$logicalName     = \$themeHelper->checkForTwigTemplate(\x27@themes/\x27.\$template.\x27/html/form.html.twig\x27);

            \$analytics = \$analyticsHelper->getCode();

            if (!empty(\$analytics)) {
                \$assetsHelper->addCustomDeclaration(\$analytics);
            }
            if (\$form->getNoIndex()) {
                \$assetsHelper->addCustomDeclaration(\x27<meta name=\"robots\" content=\"noindex\">\x27);
            }

            return new Response(\$themeHelper->renderThemeTemplate(\$logicalName, \$viewParams));
        }

        return \$this->render(\x27@MauticForm/form.html.twig\x27, \$viewParams);
    }

    /**
     * Deletes the entity.
     *
     * @param int \$objectId
     *
     * @return Response
     */
    public function deleteAction(Request \$request, \$objectId)
    {
        \$page      = \$request->getSession()->get(\x27mautic.form.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_form_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\FormBundle\\Controller\\FormController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_form_index\x27,
                \x27mauticContent\x27 => \x27form\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model = \$this->getModel(\x27form.form\x27);
            \\assert(\$model instanceof FormModel);
            \$entity = \$model->getEntity(\$objectId);

            if (null === \$entity) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.form.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                ];
            } elseif (!\$this->security->hasEntityAccess(
                \x27form:forms:deleteown\x27,
                \x27form:forms:deleteother\x27,
                \$entity->getCreatedBy()
            )
            ) {
                return \$this->accessDenied();
            } elseif (\$model->isLocked(\$entity)) {
                return \$this->isLocked(\$postActionVars, \$entity, \x27form.form\x27);
            }

            \$model->deleteEntity(\$entity);

            \$identifier = \$this->translator->trans(\$entity->getName());
            \$flashes[]  = [
                \x27type\x27    => \x27notice\x27,
                \x27msg\x27     => \x27mautic.core.notice.deleted\x27,
                \x27msgVars\x27 => [
                    \x27%name%\x27 => \$identifier,
                    \x27%id%\x27   => \$objectId,
                ],
            ];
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
        \$page      = \$request->getSession()->get(\x27mautic.form.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_form_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\FormBundle\\Controller\\FormController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_form_index\x27,
                \x27mauticContent\x27 => \x27form\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model = \$this->getModel(\x27form\x27);
            \\assert(\$model instanceof FormModel);
            \$ids       = json_decode(\$request->query->get(\x27ids\x27, \x27\x27));
            \$deleteIds = [];

            // Loop over the IDs to perform access checks pre-delete
            foreach (\$ids as \$objectId) {
                \$objectId = (int) \$objectId;
                \$entity   = \$model->getEntity(\$objectId);

                if (null === \$entity) {
                    \$flashes[] = [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.form.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ];
                } elseif (!\$this->security->hasEntityAccess(
                    \x27form:forms:deleteown\x27,
                    \x27form:forms:deleteother\x27,
                    \$entity->getCreatedBy()
                )
                ) {
                    \$flashes[] = \$this->accessDenied(true);
                } elseif (\$model->isLocked(\$entity)) {
                    \$flashes[] = \$this->isLocked(\$postActionVars, \$entity, \x27form.form\x27, true);
                } else {
                    \$deleteIds[] = \$objectId;
                }
            }

            // Delete everything we are able to
            if (!empty(\$deleteIds)) {
                \$entities = \$model->deleteEntities(\$deleteIds);

                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.form.notice.batch_deleted\x27,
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
     * Clear field and actions from the session.
     */
    public function clearSessionComponents(Request \$request, \$sessionId): void
    {
        \$session = \$request->getSession();
        \$session->remove(\x27mautic.form.\x27.\$sessionId.\x27.fields.modified\x27);
        \$session->remove(\x27mautic.form.\x27.\$sessionId.\x27.fields.deleted\x27);
        \$session->remove(\x27mautic.form.\x27.\$sessionId.\x27.actions.modified\x27);
        \$session->remove(\x27mautic.form.\x27.\$sessionId.\x27.actions.deleted\x27);

        \$this->alreadyMappedFieldCollector->removeAllForForm((string) \$sessionId);
    }

    public function batchRebuildHtmlAction(Request \$request): Response
    {
        \$page      = \$request->getSession()->get(\x27mautic.form.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_form_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\FormBundle\\Controller\\FormController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_form_index\x27,
                \x27mauticContent\x27 => \x27form\x27,
            ],
        ];

        if (\x27POST\x27 == \$request->getMethod()) {
            /** @var FormModel \$model */
            \$model = \$this->getModel(\x27form\x27);
            \$ids   = json_decode(\$request->query->get(\x27ids\x27, \x27\x27));
            \$count = 0;
            // Loop over the IDs to perform access checks pre-delete
            foreach (\$ids as \$objectId) {
                \$entity = \$model->getEntity(\$objectId);

                if (null === \$entity) {
                    \$flashes[] = [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.form.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ];
                } elseif (!\$this->security->hasEntityAccess(
                    \x27form:forms:editown\x27,
                    \x27form:forms:editother\x27,
                    \$entity->getCreatedBy()
                )
                ) {
                    \$flashes[] = \$this->accessDenied(true);
                } elseif (\$model->isLocked(\$entity)) {
                    \$flashes[] = \$this->isLocked(\$postActionVars, \$entity, \x27form.form\x27, true);
                } else {
                    \$model->generateHtml(\$entity);
                    ++\$count;
                }
            }

            \$flashes[] = [
                \x27type\x27    => \x27notice\x27,
                \x27msg\x27     => \x27mautic.form.notice.batch_html_generated\x27,
                \x27msgVars\x27 => [
                    \x27%count%\x27     => \$count,
                ],
            ];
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

    public function getModelName(): string
    {
        return \x27form\x27;
    }

    protected function getDefaultOrderDirection(): string
    {
        return \x27DESC\x27;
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
        return "@bundles/FormBundle/Controller/FormController.php";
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
        return new Source("", "@bundles/FormBundle/Controller/FormController.php", "/var/www/html/mautic/app/bundles/FormBundle/Controller/FormController.php");
    }
}
