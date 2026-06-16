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

/* @bundles/AssetBundle/Controller/AssetController.php */
class __TwigTemplate_36ebf97fb94b6fabab46c300610ae15a extends Template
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

namespace Mautic\\AssetBundle\\Controller;

use Mautic\\AssetBundle\\Model\\AssetModel;
use Mautic\\CoreBundle\\Controller\\FormController;
use Mautic\\CoreBundle\\Form\\Type\\DateRangeType;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\FileHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Oneup\\UploaderBundle\\Templating\\Helper\\UploaderHelper;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class AssetController extends FormController
{
    /**
     * @return JsonResponse|Response
     */
    public function indexAction(Request \$request, CoreParametersHelper \$parametersHelper, AssetModel \$assetModel, int \$page = 1)
    {
        // set some permissions
        \$permissions = \$this->security->isGranted([
            \x27asset:assets:viewown\x27,
            \x27asset:assets:viewother\x27,
            \x27asset:assets:create\x27,
            \x27asset:assets:editown\x27,
            \x27asset:assets:editother\x27,
            \x27asset:assets:deleteown\x27,
            \x27asset:assets:deleteother\x27,
            \x27asset:assets:publishown\x27,
            \x27asset:assets:publishother\x27,
        ], \x27RETURN_ARRAY\x27);

        if (!\$permissions[\x27asset:assets:viewown\x27] && !\$permissions[\x27asset:assets:viewother\x27]) {
            return \$this->accessDenied();
        }

        \$this->setListFilters();

        // Remove the \"default_assetlimit\" in Mautic 8.
        \$limit = \$request->getSession()->get(
            \x27mautic.asset.limit\x27,
            \$parametersHelper->get(\x27default_assetlimit\x27, \$parametersHelper->get(\x27default_pagelimit\x27))
        );

        \$start = (1 === \$page) ? 0 : ((\$page - 1) * \$limit);
        if (\$start < 0) {
            \$start = 0;
        }

        \$search = \$request->get(\x27search\x27, \$request->getSession()->get(\x27mautic.asset.filter\x27, \x27\x27));
        \$request->getSession()->set(\x27mautic.asset.filter\x27, \$search);

        \$filter = [\x27string\x27 => \$search, \x27force\x27 => []];

        if (!\$permissions[\x27asset:assets:viewother\x27]) {
            \$filter[\x27force\x27][] =
                [\x27column\x27 => \x27a.createdBy\x27, \x27expr\x27 => \x27eq\x27, \x27value\x27 => \$this->user->getId()];
        }

        \$orderBy    = \$request->getSession()->get(\x27mautic.asset.orderby\x27, \x27a.dateModified\x27);
        \$orderByDir = \$request->getSession()->get(\x27mautic.asset.orderbydir\x27, \$this->getDefaultOrderDirection());

        \$assets = \$assetModel->getEntities(
            [
                \x27start\x27      => \$start,
                \x27limit\x27      => \$limit,
                \x27filter\x27     => \$filter,
                \x27orderBy\x27    => \$orderBy,
                \x27orderByDir\x27 => \$orderByDir,
            ]
        );

        \$count = count(\$assets);
        if (\$count && \$count < (\$start + 1)) {
            // the number of entities are now less then the current asset so redirect to the last asset
            if (1 === \$count) {
                \$lastPage = 1;
            } else {
                \$lastPage = (ceil(\$count / \$limit)) ?: 1;
            }
            \$request->getSession()->set(\x27mautic.asset.asset\x27, \$lastPage);
            \$returnUrl = \$this->generateUrl(\x27mautic_asset_index\x27, [\x27page\x27 => \$lastPage]);

            return \$this->postActionRedirect([
                \x27returnUrl\x27       => \$returnUrl,
                \x27viewParameters\x27  => [\x27asset\x27 => \$lastPage],
                \x27contentTemplate\x27 => \x27Mautic\\AssetBundle\\Controller\\AssetController::indexAction\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_asset_index\x27,
                    \x27mauticContent\x27 => \x27asset\x27,
                ],
            ]);
        }

        // set what asset currently on so that we can return here after form submission/cancellation
        \$request->getSession()->set(\x27mautic.asset.page\x27, \$page);

        \$tmpl = \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27;

        // retrieve a list of categories
        \$categories = \$assetModel->getLookupResults(\x27category\x27, \x27\x27, 0);

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27searchValue\x27 => \$search,
                \x27items\x27       => \$assets,
                \x27categories\x27  => \$categories,
                \x27limit\x27       => \$limit,
                \x27permissions\x27 => \$permissions,
                \x27model\x27       => \$assetModel,
                \x27tmpl\x27        => \$tmpl,
                \x27page\x27        => \$page,
                \x27security\x27    => \$this->security,
            ],
            \x27contentTemplate\x27 => \x27@MauticAsset/Asset/list.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_asset_index\x27,
                \x27mauticContent\x27 => \x27asset\x27,
                \x27route\x27         => \$this->generateUrl(\x27mautic_asset_index\x27, [\x27page\x27 => \$page]),
            ],
        ]);
    }

    /**
     * Loads a specific form into the detailed panel.
     *
     * @param int \$objectId
     *
     * @return JsonResponse|Response
     */
    public function viewAction(Request \$request, AssetModel \$model, \$objectId)
    {
        \$activeAsset = \$model->getEntity(\$objectId);

        // set the asset we came from
        \$page = \$request->getSession()->get(\x27mautic.asset.page\x27, 1);

        \$tmpl = \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27details\x27) : \x27details\x27;

        // Init the date range filter form
        \$dateRangeValues = \$request->get(\x27daterange\x27, []);
        \$action          = \$this->generateUrl(\x27mautic_asset_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$objectId]);
        \$dateRangeForm   = \$this->formFactory->create(DateRangeType::class, \$dateRangeValues, [\x27action\x27 => \$action]);

        if (null === \$activeAsset) {
            // set the return URL
            \$returnUrl = \$this->generateUrl(\x27mautic_asset_index\x27, [\x27page\x27 => \$page]);

            return \$this->postActionRedirect([
                \x27returnUrl\x27       => \$returnUrl,
                \x27viewParameters\x27  => [\x27page\x27 => \$page],
                \x27contentTemplate\x27 => \x27Mautic\\AssetBundle\\Controller\\AssetController::indexAction\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_asset_index\x27,
                    \x27mauticContent\x27 => \x27asset\x27,
                ],
                \x27flashes\x27 => [
                    [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.asset.asset.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ],
                ],
            ]);
        } elseif (!\$this->security->hasEntityAccess(\x27asset:assets:viewown\x27, \x27asset:assets:viewother\x27, \$activeAsset->getCreatedBy())) {
            return \$this->accessDenied();
        }

        // Audit Log
        \$auditLogModel = \$this->getModel(\x27core.auditlog\x27);
        \\assert(\$auditLogModel instanceof AuditLogModel);
        \$logs          = \$auditLogModel->getLogForObject(\x27asset\x27, \$activeAsset->getId(), \$activeAsset->getDateAdded());

        return \$this->delegateView([
            \x27returnUrl\x27      => \$action,
            \x27viewParameters\x27 => [
                \x27activeAsset\x27 => \$activeAsset,
                \x27tmpl\x27        => \$tmpl,
                \x27permissions\x27 => \$this->security->isGranted([
                    \x27asset:assets:viewown\x27,
                    \x27asset:assets:viewother\x27,
                    \x27asset:assets:create\x27,
                    \x27asset:assets:editown\x27,
                    \x27asset:assets:editother\x27,
                    \x27asset:assets:deleteown\x27,
                    \x27asset:assets:deleteother\x27,
                    \x27asset:assets:publishown\x27,
                    \x27asset:assets:publishother\x27,
                ], \x27RETURN_ARRAY\x27),
                \x27stats\x27 => [
                    \x27downloads\x27 => [
                        \x27total\x27     => \$activeAsset->getDownloadCount(),
                        \x27unique\x27    => \$activeAsset->getUniqueDownloadCount(),
                        \x27timeStats\x27 => \$model->getDownloadsLineChartData(
                            null,
                            new \\DateTime(\$dateRangeForm->get(\x27date_from\x27)->getData()),
                            new \\DateTime(\$dateRangeForm->get(\x27date_to\x27)->getData()),
                            null,
                            [\x27asset_id\x27 => \$activeAsset->getId()]
                        ),
                    ],
                ],
                \x27security\x27         => \$this->security,
                \x27assetDownloadUrl\x27 => \$model->generateUrl(\$activeAsset, true),
                \x27logs\x27             => \$logs,
                \x27dateRangeForm\x27    => \$dateRangeForm->createView(),
            ],
            \x27contentTemplate\x27 => \x27@MauticAsset/Asset/\x27.\$tmpl.\x27.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_asset_index\x27,
                \x27mauticContent\x27 => \x27asset\x27,
            ],
        ]);
    }

    /**
     * Show a preview of the file.
     *
     * @param int \$objectId
     *
     * @return JsonResponse|Response
     */
    public function previewAction(Request \$request, AssetModel \$model, \$objectId)
    {
        \$activeAsset = \$model->getEntity(\$objectId);

        if (null === \$activeAsset || !\$this->security->hasEntityAccess(\x27asset:assets:viewown\x27, \x27asset:assets:viewother\x27, \$activeAsset->getCreatedBy())) {
            return \$this->modalAccessDenied();
        }

        \$download = \$request->query->get(\x27download\x27, 0);

        // Display the file directly in the browser just for selected extensions
        \$defaultStream = in_array(\$activeAsset->getExtension(), \$this->coreParametersHelper->get(\x27streamed_extensions\x27)) ? \x271\x27 : null;
        \$stream        = \$request->query->get(\x27stream\x27, \$defaultStream);

        if (\x271\x27 === \$download || \x271\x27 === \$stream) {
            try {
                // set the uploadDir
                \$activeAsset->setUploadDir(\$this->coreParametersHelper->get(\x27upload_dir\x27));
                \$contents = \$activeAsset->getFileContents();
            } catch (\\Exception) {
                return \$this->notFound();
            }

            \$response = new Response();
            \$response->headers->set(\x27Content-Type\x27, \$activeAsset->getFileMimeType());
            if (\x271\x27 === \$download) {
                \$response->headers->set(\x27Content-Disposition\x27, \x27attachment;filename=\"\x27.\$activeAsset->getOriginalFileName());
            }
            \$response->setContent(\$contents);

            return \$response;
        }

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27activeAsset\x27      => \$activeAsset,
                \x27assetDownloadUrl\x27 => \$model->generateUrl(\$activeAsset),
            ],
            \x27contentTemplate\x27 => \x27@MauticAsset/Modules/preview.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27route\x27 => false,
            ],
        ]);
    }

    /**
     * Generates new form and processes post data.
     *
     * @return \\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function newAction(Request \$request, CoreParametersHelper \$parametersHelper, UploaderHelper \$uploaderHelper, IntegrationHelper \$integrationHelper, AssetModel \$model, \$entity = null)
    {
        if (null == \$entity) {
            \$entity = \$model->getEntity();
        }

        \$entity->setMaxSize(FileHelper::convertMegabytesToBytes(\$this->coreParametersHelper->get(\x27max_size\x27)));

        \$method  = \$request->getMethod();
        \$session = \$request->getSession();

        if (!\$this->security->isGranted(\x27asset:assets:create\x27)) {
            return \$this->accessDenied();
        }

        \$maxSize    = \$model->getMaxUploadSize();
        \$extensions = \x27.\x27.implode(\x27, .\x27, \$this->coreParametersHelper->get(\x27allowed_extensions\x27));

        \$maxSizeError = \$this->translator->trans(\x27mautic.asset.asset.error.file.size\x27, [
            \x27%fileSize%\x27 => \x27";
        // line 296
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["filesize"]) || array_key_exists("filesize", $context) ? $context["filesize"] : (function () { throw new RuntimeError('Variable "filesize" does not exist.', 296, $this->source); })()), "html", null, true);
        yield "\x27,
            \x27%maxSize%\x27  => \x27";
        // line 297
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["maxFilesize"]) || array_key_exists("maxFilesize", $context) ? $context["maxFilesize"] : (function () { throw new RuntimeError('Variable "maxFilesize" does not exist.', 297, $this->source); })()), "html", null, true);
        yield "\x27,
        ], \x27validators\x27);

        \$extensionError = \$this->translator->trans(\x27mautic.asset.asset.error.file.extension.js\x27, [
            \x27%extensions%\x27 => \$extensions,
        ], \x27validators\x27);

        // Create temporary asset ID
        \$asset  = \$request->request->all()[\x27asset\x27] ?? [];
        \$tempId = \x27POST\x27 === \$method ? (\$asset[\x27tempId\x27] ?? \x27\x27) : uniqid(\x27tmp_\x27);
        \$entity->setTempId(\$tempId);

        // Set the page we came from
        \$page   = \$session->get(\x27mautic.asset.page\x27, 1);
        \$action = \$this->generateUrl(\x27mautic_asset_action\x27, [\x27objectAction\x27 => \x27new\x27]);

        \$uploadEndpoint = \$uploaderHelper->endpoint(\x27asset\x27);

        // create the form
        \$form = \$model->createForm(\$entity, \$this->formFactory, \$action);

        // /Check for a submitted form and process it
        if (\x27POST\x27 == \$method) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$entity->setUploadDir(\$parametersHelper->get(\x27upload_dir\x27));
                    \$entity->preUpload();
                    \$entity->upload();
                    \$entity->setDateModified(new \\DateTime());
                    // form is valid so process the data
                    \$model->saveEntity(\$entity);

                    // remove the asset from request
                    \$request->files->remove(\x27asset\x27);

                    \$this->addFlashMessage(\x27mautic.core.notice.created\x27, [
                        \x27%name%\x27      => \$entity->getTitle(),
                        \x27%menu_link%\x27 => \x27mautic_asset_index\x27,
                        \x27%url%\x27       => \$this->generateUrl(\x27mautic_asset_action\x27, [
                            \x27objectAction\x27 => \x27edit\x27,
                            \x27objectId\x27     => \$entity->getId(),
                        ]),
                    ]);

                    if (!\$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked()) {
                        // return edit view so that all the session stuff is loaded
                        return \$this->editAction(\$request, \$uploaderHelper, \$integrationHelper, \$model, \$entity->getId(), true);
                    }

                    \$viewParameters = [
                        \x27objectAction\x27 => \x27view\x27,
                        \x27objectId\x27     => \$entity->getId(),
                    ];
                    \$returnUrl = \$this->generateUrl(\x27mautic_asset_action\x27, \$viewParameters);
                    \$template  = \x27Mautic\\AssetBundle\\Controller\\AssetController::viewAction\x27;
                }
            } else {
                \$viewParameters = [\x27page\x27 => \$page];
                \$returnUrl      = \$this->generateUrl(\x27mautic_asset_index\x27, \$viewParameters);
                \$template       = \x27Mautic\\AssetBundle\\Controller\\AssetController::indexAction\x27;
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                return \$this->postActionRedirect([
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => \$viewParameters,
                    \x27contentTemplate\x27 => \$template,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27mautic_asset_index\x27,
                        \x27mauticContent\x27 => \x27asset\x27,
                    ],
                ]);
            }
        }

        // Check for integrations to cloud providers
        \$integrations = \$integrationHelper->getIntegrationObjects(null, [\x27cloud_storage\x27]);

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27form\x27             => \$form->createView(),
                \x27activeAsset\x27      => \$entity,
                \x27integrations\x27     => \$integrations,
                \x27startOnLocal\x27     => \$entity->isLocal(),
                \x27uploadEndpoint\x27   => \$uploadEndpoint,
                \x27maxSize\x27          => \$maxSize,
                \x27maxSizeError\x27     => \$maxSizeError,
                \x27extensions\x27       => \$extensions,
                \x27extensionError\x27   => \$extensionError,
            ],
            \x27contentTemplate\x27 => \x27@MauticAsset/Asset/form.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_asset_index\x27,
                \x27mauticContent\x27 => \x27asset\x27,
                \x27route\x27         => \$this->generateUrl(\x27mautic_asset_action\x27, [
                    \x27objectAction\x27 => \x27new\x27,
                ]),
            ],
        ]);
    }

    /**
     * Generates edit form and processes post data.
     *
     * @param int  \$objectId
     * @param bool \$ignorePost
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function editAction(Request \$request, UploaderHelper \$uploaderHelper, IntegrationHelper \$integrationHelper, AssetModel \$model, \$objectId, \$ignorePost = false)
    {
        \$entity = \$model->getEntity(\$objectId);

        if (!\$this->security->hasEntityAccess(\x27asset:assets:editown\x27, \x27asset:assets:editother\x27, \$entity->getCreatedBy())) {
            return \$this->accessDenied();
        }

        \$entity->setMaxSize(FileHelper::convertMegabytesToBytes(\$this->coreParametersHelper->get(\x27max_size\x27)));

        \$session    = \$request->getSession();
        \$page       = \$session->get(\x27mautic.asset.page\x27, 1);
        \$method     = \$request->getMethod();
        \$maxSize    = \$model->getMaxUploadSize();
        \$extensions = \x27.\x27.implode(\x27, .\x27, \$this->coreParametersHelper->get(\x27allowed_extensions\x27));

        \$maxSizeError = \$this->translator->trans(\x27mautic.asset.asset.error.file.size\x27, [
            \x27%fileSize%\x27 => \x27";
        // line 424
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["filesize"]) || array_key_exists("filesize", $context) ? $context["filesize"] : (function () { throw new RuntimeError('Variable "filesize" does not exist.', 424, $this->source); })()), "html", null, true);
        yield "\x27,
            \x27%maxSize%\x27  => \x27";
        // line 425
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["maxFilesize"]) || array_key_exists("maxFilesize", $context) ? $context["maxFilesize"] : (function () { throw new RuntimeError('Variable "maxFilesize" does not exist.', 425, $this->source); })()), "html", null, true);
        yield "\x27,
        ], \x27validators\x27);

        \$extensionError = \$this->translator->trans(\x27mautic.asset.asset.error.file.extension.js\x27, [
            \x27%extensions%\x27 => \$extensions,
        ], \x27validators\x27);

        // set the return URL
        \$returnUrl = \$this->generateUrl(\x27mautic_asset_index\x27, [\x27page\x27 => \$page]);

        \$uploadEndpoint = \$uploaderHelper->endpoint(\x27asset\x27);

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\AssetBundle\\Controller\\AssetController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27mautic_asset_index\x27,
                \x27mauticContent\x27 => \x27asset\x27,
            ],
        ];

        // not found
        if (null === \$entity) {
            return \$this->postActionRedirect(
                array_merge(\$postActionVars, [
                    \x27flashes\x27 => [
                        [
                            \x27type\x27    => \x27error\x27,
                            \x27msg\x27     => \x27mautic.asset.asset.error.notfound\x27,
                            \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                        ],
                    ],
                ])
            );
        } elseif (!\$this->security->hasEntityAccess(
            \x27asset:assets:viewown\x27, \x27asset:assets:viewother\x27, \$entity->getCreatedBy()
        )
        ) {
            return \$this->accessDenied();
        } elseif (\$model->isLocked(\$entity)) {
            // deny access if the entity is locked
            return \$this->isLocked(\$postActionVars, \$entity, \x27asset.asset\x27);
        }

        // Create temporary asset ID
        \$asset  = \$request->request->all()[\x27asset\x27] ?? [];
        \$tempId = \x27POST\x27 === \$method ? (\$asset[\x27tempId\x27] ?? \x27\x27) : uniqid(\x27tmp_\x27);
        \$entity->setTempId(\$tempId);

        // Create the form
        \$action = \$this->generateUrl(\x27mautic_asset_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]);
        \$form   = \$model->createForm(\$entity, \$this->formFactory, \$action);

        // /Check for a submitted form and process it
        if (!\$ignorePost && \x27POST\x27 == \$method) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$entity->setUploadDir(\$this->coreParametersHelper->get(\x27upload_dir\x27));
                    \$entity->preUpload();
                    \$entity->upload();

                    // form is valid so process the data
                    \$model->saveEntity(\$entity, \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked());

                    // remove the asset from request
                    \$request->files->remove(\x27asset\x27);

                    \$this->addFlashMessage(\x27mautic.core.notice.updated\x27, [
                        \x27%name%\x27      => \$entity->getTitle(),
                        \x27%menu_link%\x27 => \x27mautic_asset_index\x27,
                        \x27%url%\x27       => \$this->generateUrl(\x27mautic_asset_action\x27, [
                            \x27objectAction\x27 => \x27edit\x27,
                            \x27objectId\x27     => \$entity->getId(),
                        ]),
                    ]);

                    \$returnUrl = \$this->generateUrl(\x27mautic_asset_action\x27, [
                        \x27objectAction\x27 => \x27view\x27,
                        \x27objectId\x27     => \$entity->getId(),
                    ]);
                    \$viewParams = [\x27objectId\x27 => \$entity->getId()];
                    \$template   = \x27Mautic\\AssetBundle\\Controller\\AssetController::viewAction\x27;
                }
            } else {
                // clear any modified content
                \$session->remove(\x27mautic.asestbuilder.\x27.\$objectId.\x27.content\x27);
                // unlock the entity
                \$model->unlockEntity(\$entity);

                \$returnUrl  = \$this->generateUrl(\x27mautic_asset_index\x27, [\x27page\x27 => \$page]);
                \$viewParams = [\x27page\x27 => \$page];
                \$template   = \x27Mautic\\AssetBundle\\Controller\\AssetController::indexAction\x27;
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                return \$this->postActionRedirect(
                    array_merge(\$postActionVars, [
                        \x27returnUrl\x27       => \$returnUrl,
                        \x27viewParameters\x27  => \$viewParams,
                        \x27contentTemplate\x27 => \$template,
                    ])
                );
            }
        } else {
            // lock the entity
            \$model->lockEntity(\$entity);
        }

        // Check for integrations to cloud providers
        \$integrations = \$integrationHelper->getIntegrationObjects(null, [\x27cloud_storage\x27]);

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27form\x27             => \$form->createView(),
                \x27activeAsset\x27      => \$entity,
                \x27assetDownloadUrl\x27 => \$model->generateUrl(\$entity),
                \x27integrations\x27     => \$integrations,
                \x27startOnLocal\x27     => \$entity->isLocal(),
                \x27uploadEndpoint\x27   => \$uploadEndpoint,
                \x27maxSize\x27          => \$maxSize,
                \x27maxSizeError\x27     => \$maxSizeError,
                \x27extensions\x27       => \$extensions,
                \x27extensionError\x27   => \$extensionError,
            ],
            \x27contentTemplate\x27 => \x27@MauticAsset/Asset/form.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_asset_index\x27,
                \x27mauticContent\x27 => \x27asset\x27,
                \x27route\x27         => \$this->generateUrl(\x27mautic_asset_action\x27, [
                    \x27objectAction\x27 => \x27edit\x27,
                    \x27objectId\x27     => \$entity->getId(),
                ]),
            ],
        ]);
    }

    /**
     * Clone an entity.
     *
     * @param int \$objectId
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function cloneAction(Request \$request, CoreParametersHelper \$parametersHelper, UploaderHelper \$uploaderHelper, IntegrationHelper \$integrationHelper, AssetModel \$model, \$objectId)
    {
        \$entity = \$model->getEntity(\$objectId);
        \$clone  = null;

        if (null != \$entity) {
            if (!\$this->security->isGranted(\x27asset:assets:create\x27)
                || !\$this->security->hasEntityAccess(
                    \x27asset:assets:viewown\x27, \x27asset:assets:viewother\x27, \$entity->getCreatedBy()
                )
            ) {
                return \$this->accessDenied();
            }

            \$clone = clone \$entity;
            \$clone->setDownloadCount(0);
            \$clone->setUniqueDownloadCount(0);
            \$clone->setRevision(0);
            \$clone->setIsPublished(false);
        }

        return \$this->newAction(\$request, \$parametersHelper, \$uploaderHelper, \$integrationHelper, \$model, \$clone);
    }

    /**
     * Deletes the entity.
     *
     * @param int \$objectId
     *
     * @return Response
     */
    public function deleteAction(Request \$request, AssetModel \$model, \$objectId)
    {
        \$page      = \$request->getSession()->get(\x27mautic.asset.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_asset_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\AssetBundle\\Controller\\AssetController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27mautic_asset_index\x27,
                \x27mauticContent\x27 => \x27asset\x27,
            ],
        ];

        if (\x27POST\x27 === \$request->getMethod()) {
            \$entity = \$model->getEntity(\$objectId);

            if (null === \$entity) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.asset.asset.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                ];
            } elseif (!\$this->security->hasEntityAccess(
                \x27asset:assets:deleteown\x27,
                \x27asset:assets:deleteother\x27,
                \$entity->getCreatedBy()
            )
            ) {
                return \$this->accessDenied();
            } elseif (\$model->isLocked(\$entity)) {
                return \$this->isLocked(\$postActionVars, \$entity, \x27asset.asset\x27);
            }

            \$entity->removeUpload();
            \$model->deleteEntity(\$entity);

            \$flashes[] = [
                \x27type\x27    => \x27notice\x27,
                \x27msg\x27     => \x27mautic.core.notice.deleted\x27,
                \x27msgVars\x27 => [
                    \x27%name%\x27 => \$entity->getTitle(),
                    \x27%id%\x27   => \$objectId,
                ],
            ];
        } // else don\x27t do anything

        return \$this->postActionRedirect(
            array_merge(\$postActionVars, [
                \x27flashes\x27 => \$flashes,
            ])
        );
    }

    /**
     * Deletes a group of entities.
     */
    public function batchDeleteAction(Request \$request, AssetModel \$model): Response
    {
        \$page      = \$request->getSession()->get(\x27mautic.asset.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_asset_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\AssetBundle\\Controller\\AssetController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27mautic_asset_index\x27,
                \x27mauticContent\x27 => \x27asset\x27,
            ],
        ];

        if (\x27POST\x27 === \$request->getMethod()) {
            \$ids       = json_decode(\$request->query->get(\x27ids\x27, \x27{}\x27));
            \$deleteIds = [];

            // Loop over the IDs to perform access checks pre-delete
            foreach (\$ids as \$objectId) {
                \$entity = \$model->getEntity(\$objectId);

                if (null === \$entity) {
                    \$flashes[] = [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.asset.asset.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ];
                } elseif (!\$this->security->hasEntityAccess(
                    \x27asset:assets:deleteown\x27, \x27asset:assets:deleteother\x27, \$entity->getCreatedBy()
                )
                ) {
                    \$flashes[] = \$this->accessDenied(true);
                } elseif (\$model->isLocked(\$entity)) {
                    \$flashes[] = \$this->isLocked(\$postActionVars, \$entity, \x27asset\x27, true);
                } else {
                    \$deleteIds[] = \$objectId;
                }
            }

            // Delete everything we are able to
            if (!empty(\$deleteIds)) {
                \$entities = \$model->deleteEntities(\$deleteIds);

                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.asset.asset.notice.batch_deleted\x27,
                    \x27msgVars\x27 => [
                        \x27%count%\x27 => count(\$entities),
                    ],
                ];
            }
        } // else don\x27t do anything

        return \$this->postActionRedirect(
            array_merge(\$postActionVars, [
                \x27flashes\x27 => \$flashes,
            ])
        );
    }

    /**
     * Renders the container for the remote file browser.
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse
     */
    public function remoteAction(Request \$request, IntegrationHelper \$integrationHelper): Response
    {
        // Check for integrations to cloud providers
        \$integrations = \$integrationHelper->getIntegrationObjects(null, [\x27cloud_storage\x27]);

        \$tmpl = \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27;

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27integrations\x27 => \$integrations,
                \x27tmpl\x27         => \$tmpl,
            ],
            \x27contentTemplate\x27 => \x27@MauticAsset/Remote/browse.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_asset_index\x27,
                \x27mauticContent\x27 => \x27asset\x27,
                \x27route\x27         => \$this->generateUrl(\x27mautic_asset_index\x27, [\x27page\x27 => \$request->getSession()->get(\x27mautic.asset.page\x27, 1)]),
            ],
        ]);
    }

    public function getModelName(): string
    {
        return \x27asset\x27;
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
        return "@bundles/AssetBundle/Controller/AssetController.php";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  477 => 425,  473 => 424,  343 => 297,  339 => 296,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@bundles/AssetBundle/Controller/AssetController.php", "/var/www/html/mautic/app/bundles/AssetBundle/Controller/AssetController.php");
    }
}
