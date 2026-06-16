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

/* @bundles/FormBundle/Controller/ResultController.php */
class __TwigTemplate_6b44a39c58efdef48e4557d3f84cee6a extends Template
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
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\FormBundle\\Helper\\FormFieldHelper;
use Mautic\\FormBundle\\Helper\\FormUploader;
use Mautic\\FormBundle\\Model\\FieldModel;
use Mautic\\FormBundle\\Model\\FormModel;
use Mautic\\FormBundle\\Model\\SubmissionModel;
use Mautic\\FormBundle\\Model\\SubmissionResultLoader;
use Mautic\\LeadBundle\\Form\\Type\\BatchType;
use Mautic\\LeadBundle\\Model\\ListModel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Filesystem\\Filesystem;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\BinaryFileResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\HttpFoundation\\ResponseHeaderBag;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;

class ResultController extends CommonFormController
{
    public function __construct(FormFactoryInterface \$formFactory, FormFieldHelper \$fieldHelper, ManagerRegistry \$doctrine, ModelFactory \$modelFactory, UserHelper \$userHelper, CoreParametersHelper \$coreParametersHelper, EventDispatcherInterface \$dispatcher, Translator \$translator, FlashBag \$flashBag, RequestStack \$requestStack, CorePermissions \$security)
    {
        \$this->setStandardParameters(
            \x27form.submission\x27, // model name
            \x27form:forms\x27, // permission base
            \x27mautic_form\x27, // route base
            \x27mautic.formresult\x27, // session base
            \x27mautic.form.result\x27, // lang string base
            \x27@MauticForm/Result\x27, // template base
            \x27mautic_form\x27, // activeLink
            \x27formresult\x27 // mauticContent
        );

        parent::__construct(\$formFactory, \$fieldHelper, \$doctrine, \$modelFactory, \$userHelper, \$coreParametersHelper, \$dispatcher, \$translator, \$flashBag, \$requestStack, \$security);
    }

    /**
     * @return \\Symfony\\Component\\HttpFoundation\\JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function indexAction(Request \$request, PageHelperFactoryInterface \$pageHelperFacotry, int \$objectId, int \$page = 1)
    {
        /** @var FormModel \$formModel */
        \$formModel      = \$this->getModel(\x27form.form\x27);
        \$form           = \$formModel->getEntity(\$objectId);
        \$session        = \$request->getSession();
        \$formPage       = \$session->get(\x27mautic.form.page\x27, 1);
        \$returnUrl      = \$this->generateUrl(\x27mautic_form_index\x27, [\x27page\x27 => \$formPage]);
        \$viewOnlyFields = \$formModel->getCustomComponents()[\x27viewOnlyFields\x27];

        if (null === \$form) {
            // redirect back to form list
            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$formPage],
                    \x27contentTemplate\x27 => \x27Mautic\\FormBundle\\Controller\\FormController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27mautic_form_index\x27,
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
            \$form->getCreatedBy()
        )
        ) {
            return \$this->accessDenied();
        }

        if (\x27POST\x27 === \$request->getMethod()) {
            \$this->setListFilters(\$request->query->get(\x27name\x27));
        }

        \$pageHelper        = \$pageHelperFacotry->make(\x27mautic.formresult.\x27.\$objectId, \$page);

        // set limits
        \$limit = \$pageHelper->getLimit();
        \$start = \$pageHelper->getStart();

        // Set order direction to desc if not set
        if (!\$session->get(\x27mautic.formresult.\x27.\$objectId.\x27.orderbydir\x27, null)) {
            \$session->set(\x27mautic.formresult.\x27.\$objectId.\x27.orderbydir\x27, \x27DESC\x27);
        }

        \$orderBy    = \$session->get(\x27mautic.formresult.\x27.\$objectId.\x27.orderby\x27, \x27s.date_submitted\x27);
        \$orderByDir = \$session->get(\x27mautic.formresult.\x27.\$objectId.\x27.orderbydir\x27, \x27DESC\x27);
        \$filters    = \$session->get(\x27mautic.formresult.\x27.\$objectId.\x27.filters\x27, []);
        \$model      = \$this->getModel(\x27form.submission\x27);

        if (\$request->query->has(\x27result\x27)) {
            // Force ID
            \$filters[\x27s.id\x27] = [\x27column\x27 => \x27s.id\x27, \x27expr\x27 => \x27like\x27, \x27value\x27 => (int) \$request->query->get(\x27result\x27), \x27strict\x27 => false];
            \$session->set(\"mautic.formresult.\$objectId.filters\", \$filters);
        }

        // get the results
        \$entities = \$model->getEntities(
            [
                \x27start\x27          => \$start,
                \x27limit\x27          => \$limit,
                \x27filter\x27         => [\x27force\x27 => \$filters],
                \x27orderBy\x27        => \$orderBy,
                \x27orderByDir\x27     => \$orderByDir,
                \x27form\x27           => \$form,
                \x27withTotalCount\x27 => true,
                \x27viewOnlyFields\x27 => \$viewOnlyFields,
                \x27simpleResults\x27  => true,
            ]
        );

        \$count   = \$entities[\x27count\x27];
        \$results = \$entities[\x27results\x27];
        unset(\$entities);

        if (\$count && \$count < (\$start + 1)) {
            // the number of entities are now less then the current page so redirect to the last page
            \$lastPage = \$pageHelper->countPage(\$count);
            \$pageHelper->rememberPage(\$lastPage);
            \$returnUrl = \$this->generateUrl(\x27mautic_form_results\x27, [\x27objectId\x27 => \$objectId, \x27page\x27 => \$lastPage]);

            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$lastPage],
                    \x27contentTemplate\x27 => \x27Mautic\\FormBundle\\Controller\\ResultController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27mautic_form_index\x27,
                        \x27mauticContent\x27 => \x27formresult\x27,
                    ],
                ]
            );
        }

        // set what page currently on so that we can return here if need be
        \$pageHelper->rememberPage(\$page);

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27items\x27          => \$results,
                    \x27filters\x27        => \$filters,
                    \x27form\x27           => \$form,
                    \x27viewOnlyFields\x27 => \$viewOnlyFields,
                    \x27page\x27           => \$page,
                    \x27totalCount\x27     => \$count,
                    \x27limit\x27          => \$limit,
                    \x27tmpl\x27           => \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27,
                    \x27canDelete\x27      => \$this->security->hasEntityAccess(
                        \x27form:forms:editown\x27,
                        \x27form:forms:editother\x27,
                        \$form->getCreatedBy()
                    ),
                    \x27enableExportPermission\x27=> \$this->security->isAdmin() || \$this->security->isGranted(\x27form:export:enable\x27, \x27MATCH_ONE\x27),
                ],
                \x27contentTemplate\x27 => \x27@MauticForm/Result/list.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27mautic_form_index\x27,
                    \x27mauticContent\x27 => \x27formresult\x27,
                    \x27route\x27         => \$this->generateUrl(
                        \x27mautic_form_results\x27,
                        [
                            \x27objectId\x27 => \$objectId,
                            \x27page\x27     => \$page,
                        ]
                    ),
                ],
            ]
        );
    }

    /**
     * @return BinaryFileResponse
     */
    public function downloadFileAction(int \$submissionId, string \$field, FormUploader \$formUploader)
    {
        /** @var SubmissionResultLoader \$submissionResultLoader */
        \$submissionResultLoader = \$this->getModel(\x27form.submission_result_loader\x27);
        \$submission             = \$submissionResultLoader->getSubmissionWithResult(\$submissionId);

        if (!\$submission) {
            throw \$this->createNotFoundException();
        }

        \$results     = \$submission->getResults();
        \$fieldEntity = \$submission->getFieldByAlias(\$field);

        if (empty(\$results[\$field]) || null === \$fieldEntity) {
            throw \$this->createNotFoundException();
        }

        if (empty(\$fieldEntity->getProperties()[\x27public\x27]) && !\$this->security->hasEntityAccess(
            \x27form:forms:viewown\x27,
            \x27form:forms:viewother\x27,
            \$submission->getForm()->getCreatedBy())
        ) {
            return \$this->accessDenied();
        }

        \$fileName = \$results[\$field];
        \$file     = \$formUploader->getCompleteFilePath(\$fieldEntity, \$fileName);

        \$fs = new Filesystem();
        if (!\$fs->exists(\$file)) {
            throw \$this->createNotFoundException();
        }

        \$response = new BinaryFileResponse(\$file);
        \$response::trustXSendfileTypeHeader();
        \$response->setContentDisposition(
            ResponseHeaderBag::DISPOSITION_ATTACHMENT,
            \$fileName
        );

        return \$response;
    }

    public function downloadFileByFileNameAction(string \$fieldId, string \$fileName, FieldModel \$fieldModel, FormUploader \$formUploader): Response
    {
        \$fieldEntity = \$fieldModel->getEntity(\$fieldId);

        if (empty(\$fieldEntity->getProperties()[\x27public\x27]) && !\$this->security->hasEntityAccess(
            \x27form:forms:viewown\x27,
            \x27form:forms:viewother\x27,
            \$fieldEntity->getForm()->getCreatedBy())
        ) {
            return \$this->accessDenied();
        }

        \$file = \$formUploader->getCompleteFilePath(\$fieldEntity, \$fileName);

        \$fs   = new Filesystem();
        if (!\$fs->exists(\$file)) {
            throw \$this->createNotFoundException();
        }

        \$response = new BinaryFileResponse(\$file);
        \$response::trustXSendfileTypeHeader();
        \$response->setContentDisposition(
            ResponseHeaderBag::DISPOSITION_ATTACHMENT,
            \$fileName
        );

        return \$response;
    }

    /**
     * @param int    \$objectId
     * @param string \$format
     *
     * @return Response
     *
     * @throws \\Exception
     */
    public function exportAction(Request \$request, \$objectId, \$format = \x27csv\x27)
    {
        \$formModel = \$this->getModel(\x27form.form\x27);
        \$form      = \$formModel->getEntity(\$objectId);
        \$session   = \$request->getSession();
        \$formPage  = \$session->get(\x27mautic.form.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_form_index\x27, [\x27page\x27 => \$formPage]);

        if (!\$this->security->isAdmin() && !\$this->security->isGranted(\x27form:export:enable\x27, \x27MATCH_ONE\x27)) {
            return \$this->accessDenied();
        }

        if (null === \$form) {
            // redirect back to form list
            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$formPage],
                    \x27contentTemplate\x27 => \x27Mautic\\FormBundle\\Controller\\FormController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27mautic_form_index\x27,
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
            \$form->getCreatedBy()
        )
        ) {
            return \$this->accessDenied();
        }

        \$orderBy    = \$session->get(\x27mautic.formresult.\x27.\$objectId.\x27.orderby\x27, \x27s.date_submitted\x27);
        \$orderByDir = \$session->get(\x27mautic.formresult.\x27.\$objectId.\x27.orderbydir\x27, \x27DESC\x27);
        \$filters    = \$session->get(\x27mautic.formresult.\x27.\$objectId.\x27.filters\x27, []);

        \$args = [
            \x27limit\x27      => false,
            \x27filter\x27     => [\x27force\x27 => \$filters],
            \x27orderBy\x27    => \$orderBy,
            \x27orderByDir\x27 => \$orderByDir,
            \x27form\x27       => \$form,
        ];

        /** @var SubmissionModel \$model */
        \$model = \$this->getModel(\x27form.submission\x27);

        return \$model->exportResults(\$format, \$form, \$args);
    }

    /**
     * Delete a form result.
     *
     * @return array|Response
     */
    public function deleteAction(Request \$request)
    {
        \$formId   = \$request->get(\x27formId\x27, 0);
        \$objectId = \$request->get(\x27objectId\x27, 0);
        \$session  = \$request->getSession();
        \$page     = \$session->get(\x27mautic.formresult.\x27.\$formId.\x27.page\x27, 1);
        \$flashes  = [];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model = \$this->getModel(\x27form.submission\x27);
            \\assert(\$model instanceof SubmissionModel);

            // Find the result
            \$entity = \$model->getEntity(\$objectId);

            if (null === \$entity) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.form.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                ];
            } elseif (!\$this->security->hasEntityAccess(\x27form:forms:editown\x27, \x27form:forms:editother\x27, \$entity->getCreatedBy())) {
                return \$this->accessDenied();
            } else {
                \$id = \$entity->getId();
                \$model->deleteEntity(\$entity);

                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.core.notice.deleted\x27,
                    \x27msgVars\x27 => [
                        \x27%name%\x27 => \x27#\x27.\$id,
                    ],
                ];
            }
        } // else don\x27t do anything

        \$viewParameters = [
            \x27objectId\x27 => \$formId,
            \x27page\x27     => \$page,
        ];

        return \$this->postActionRedirect(
            [
                \x27returnUrl\x27       => \$this->generateUrl(\x27mautic_form_results\x27, \$viewParameters),
                \x27viewParameters\x27  => \$viewParameters,
                \x27contentTemplate\x27 => \x27Mautic\\FormBundle\\Controller\\ResultController::indexAction\x27,
                \x27passthroughVars\x27 => [
                    \x27mauticContent\x27 => \x27formresult\x27,
                ],
                \x27flashes\x27 => \$flashes,
            ]
        );
    }

    /**
     * @return \\Symfony\\Component\\HttpFoundation\\JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse
     */
    public function batchDeleteAction(Request \$request)
    {
        return \$this->batchDeleteStandard(\$request);
    }

    protected function getModelName(): string
    {
        return \x27form.submission\x27;
    }

    protected function getIndexRoute(): string
    {
        return \x27mautic_form_results\x27;
    }

    protected function getActionRoute(): string
    {
        return \x27mautic_form_results_action\x27;
    }

    /**
     * Set the main form ID as the objectId.
     */
    protected function generateUrl(string \$route, array \$parameters = [], int \$referenceType = UrlGeneratorInterface::ABSOLUTE_PATH): string
    {
        \$formId = \$this->getFormIdFromRequest(\$parameters);
        switch (\$route) {
            case \x27mautic_form_results_action\x27:
                \$parameters[\x27formId\x27] = \$formId;
                break;
            case \x27mautic_form_results\x27:
                \$parameters[\x27objectId\x27] = \$formId;
                break;
        }

        return parent::generateUrl(\$route, \$parameters, \$referenceType);
    }

    public function getPostActionRedirectArguments(array \$args, \$action): array
    {
        switch (\$action) {
            case \x27batchDelete\x27:
                \$formId                             = \$this->getFormIdFromRequest();
                \$args[\x27viewParameters\x27][\x27objectId\x27] = \$formId;
                break;
        }

        return \$args;
    }

    /**
     * @param array \$parameters
     *
     * @return mixed
     */
    protected function getFormIdFromRequest(\$parameters = [])
    {
        \$request = \$this->getCurrentRequest();
        if (\$request->attributes->has(\x27formId\x27)) {
            \$formId = \$request->attributes->get(\x27formId\x27);
        } elseif (\$request->request->has(\x27formId\x27)) {
            \$formId = \$request->request->get(\x27formId\x27);
        } else {
            \$objectId = \$parameters[\x27objectId\x27] ?? 0;
            \$formId   = \$parameters[\x27formId\x27] ?? \$request->query->get(\x27formId\x27, \$objectId);
        }

        return \$formId;
    }

    public function addToSegmentAction(Request \$request, int \$objectId, FormModel \$formModel, SubmissionModel \$model, ListModel \$segmentModel): Response
    {
        \$form      = \$formModel->getEntity(\$objectId);
        \$session   = \$request->getSession();
        \$formPage  = \$session->get(\x27mautic.form.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_form_index\x27, [\x27page\x27 => \$formPage]);

        if (null === \$form) {
            return \$this->postActionRedirect([
                \x27returnUrl\x27       => \$returnUrl,
                \x27viewParameters\x27  => [\x27page\x27 => \$formPage],
                \x27contentTemplate\x27 => \x27Mautic\\\\FormBundle\\\\Controller\\\\FormController::indexAction\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27mautic_form_index\x27,
                    \x27mauticContent\x27 => \x27form\x27,
                ],
                \x27flashes\x27 => [
                    [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.form.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ],
                ],
            ]);
        } elseif (!\$this->security->hasEntityAccess(\x27form:forms:viewown\x27, \x27form:forms:viewother\x27, \$form->getCreatedBy())) {
            return \$this->accessDenied();
        }

        \$orderBy    = \$session->get(\x27mautic.formresult.\x27.\$objectId.\x27.orderby\x27, \x27s.date_submitted\x27);
        \$orderByDir = \$session->get(\x27mautic.formresult.\x27.\$objectId.\x27.orderbydir\x27, \x27DESC\x27);
        \$filters    = \$session->get(\x27mautic.formresult.\x27.\$objectId.\x27.filters\x27, []);

        \$viewOnlyFields = \$formModel->getCustomComponents()[\x27viewOnlyFields\x27];

        \$entities = \$model->getEntities([
            \x27limit\x27          => false,
            \x27filter\x27         => [\x27force\x27 => \$filters],
            \x27orderBy\x27        => \$orderBy,
            \x27orderByDir\x27     => \$orderByDir,
            \x27form\x27           => \$form,
            \x27viewOnlyFields\x27 => \$viewOnlyFields,
            \x27simpleResults\x27  => true,
        ]);

        if (isset(\$entities[\x27results\x27])) {
            \$entities = \$entities[\x27results\x27];
        }

        \$contactIds = [];
        foreach (\$entities as \$result) {
            if (!empty(\$result[\x27leadId\x27])) {
                \$contactIds[] = (int) \$result[\x27leadId\x27];
            }
        }

        \$contactIds = array_values(array_unique(\$contactIds));

        \$lists = \$segmentModel->getUserLists();
        \$items = [];
        foreach (\$lists as \$list) {
            \$items[\$list[\x27name\x27].\x27 (\x27.\$list[\x27id\x27].\x27)\x27] = \$list[\x27id\x27];
        }

        \$route = \$this->generateUrl(\x27mautic_segment_batch_contact_set\x27);

        \$formView = \$this->createForm(
            BatchType::class,
            [\x27ids\x27 => json_encode(\$contactIds)],
            [
                \x27items\x27  => \$items,
                \x27action\x27 => \$route,
                \x27attr\x27   => [
                    \x27data-submit-callback\x27 => \x27formResultBatchSubmit\x27,
                ],
            ]
        )->createView();

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27form\x27 => \$formView,
            ],
            \x27contentTemplate\x27 => \x27@MauticLead/Batch/form.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27mautic_form_index\x27,
                \x27mauticContent\x27 => \x27formresult\x27,
                \x27route\x27         => \$route,
            ],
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
        return "@bundles/FormBundle/Controller/ResultController.php";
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
        return new Source("", "@bundles/FormBundle/Controller/ResultController.php", "/var/www/html/mautic/app/bundles/FormBundle/Controller/ResultController.php");
    }
}
