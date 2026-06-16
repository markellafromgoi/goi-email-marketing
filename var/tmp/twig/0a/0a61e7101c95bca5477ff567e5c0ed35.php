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

/* @bundles/LeadBundle/Controller/CompanyController.php */
class __TwigTemplate_d5d1a6b9b5e9aea52eba8e26bb280703 extends Template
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

use Mautic\\CoreBundle\\Controller\\FormController;
use Mautic\\CoreBundle\\Factory\\PageHelperFactoryInterface;
use Mautic\\CoreBundle\\Helper\\ExportHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\LeadBundle\\Entity\\Company;
use Mautic\\LeadBundle\\Entity\\CompanyLeadRepository;
use Mautic\\LeadBundle\\Form\\Type\\CompanyMergeType;
use Mautic\\LeadBundle\\Model\\CompanyModel;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class CompanyController extends FormController
{
    use LeadDetailsTrait;

    /**
     * @param int \$page
     *
     * @return JsonResponse|Response
     */
    public function indexAction(Request \$request, PageHelperFactoryInterface \$pageHelperFactory, \$page = 1)
    {
        // set some permissions
        \$permissions = \$this->security->isGranted(
            [
                \x27lead:leads:viewown\x27,
                \x27lead:leads:viewother\x27,
                \x27lead:leads:create\x27,
                \x27lead:leads:editother\x27,
                \x27lead:leads:editown\x27,
                \x27lead:leads:deleteown\x27,
                \x27lead:leads:deleteother\x27,
            ],
            \x27RETURN_ARRAY\x27
        );

        if (!\$permissions[\x27lead:leads:viewother\x27] && !\$permissions[\x27lead:leads:viewown\x27]) {
            return \$this->accessDenied();
        }

        \$this->setListFilters();

        \$pageHelper = \$pageHelperFactory->make(\x27mautic.company\x27, \$page);

        \$limit      = \$pageHelper->getLimit();
        \$start      = \$pageHelper->getStart();
        \$search     = \$request->get(\x27search\x27, \$request->getSession()->get(\x27mautic.company.filter\x27, \x27\x27));
        \$filter     = [\x27string\x27 => \$search, \x27force\x27 => []];
        \$orderBy    = \$request->getSession()->get(\x27mautic.company.orderby\x27, \x27comp.companyname\x27);
        \$orderByDir = \$request->getSession()->get(\x27mautic.company.orderbydir\x27, \x27ASC\x27);

        \$companies = \$this->getModel(\x27lead.company\x27)->getEntities(
            [
                \x27start\x27          => \$start,
                \x27limit\x27          => \$limit,
                \x27filter\x27         => \$filter,
                \x27orderBy\x27        => \$orderBy,
                \x27orderByDir\x27     => \$orderByDir,
                \x27withTotalCount\x27 => true,
            ]
        );

        \$request->getSession()->set(\x27mautic.company.filter\x27, \$search);

        \$count     = \$companies[\x27count\x27];
        \$companies = \$companies[\x27results\x27];

        if (\$count && \$count < (\$start + 1)) {
            \$lastPage  = \$pageHelper->countPage(\$count);
            \$returnUrl = \$this->generateUrl(\x27mautic_company_index\x27, [\x27page\x27 => \$lastPage]);
            \$pageHelper->rememberPage(\$lastPage);

            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$lastPage],
                    \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\CompanyController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27#mautic_company_index\x27,
                        \x27mauticContent\x27 => \x27company\x27,
                    ],
                ]
            );
        }

        \$pageHelper->rememberPage(\$page);

        \$tmpl  = \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27;
        \$model = \$this->getModel(\x27lead.company\x27);
        \\assert(\$model instanceof CompanyModel);
        \$companyIds = array_keys(\$companies);
        \$leadCounts = (!empty(\$companyIds)) ? \$model->getRepository()->getLeadCount(\$companyIds) : [];

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27searchValue\x27 => \$search,
                    \x27leadCounts\x27  => \$leadCounts,
                    \x27items\x27       => \$companies,
                    \x27page\x27        => \$page,
                    \x27limit\x27       => \$limit,
                    \x27permissions\x27 => \$permissions,
                    \x27tmpl\x27        => \$tmpl,
                    \x27totalItems\x27  => \$count,
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/Company/list.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_company_index\x27,
                    \x27mauticContent\x27 => \x27company\x27,
                    \x27route\x27         => \$this->generateUrl(\x27mautic_company_index\x27, [\x27page\x27 => \$page]),
                ],
            ]
        );
    }

    /**
     * Refresh contacts list in company view with new parameters like order or page.
     *
     * @param int \$objectId company id
     * @param int \$page
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function contactsListAction(Request \$request, \$objectId, \$page = 1)
    {
        if (empty(\$objectId)) {
            return \$this->accessDenied();
        }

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

        \$model  = \$this->getModel(\x27lead.company\x27);
        \\assert(\$model instanceof CompanyModel);

        \$companiesRepo  = \$model->getCompanyLeadRepository();
        \$contacts       = \$companiesRepo->getCompanyLeads(\$objectId);

        \$leadIds = array_column(\$contacts, \x27lead_id\x27);

        \$data = \$this->getCompanyContacts(\$request, \$objectId, \$page, \$leadIds);

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27company_id\x27  => \$objectId,
                    \x27page\x27        => \$data[\x27page\x27],
                    \x27contacts\x27    => \$data[\x27items\x27],
                    \x27totalItems\x27  => \$data[\x27count\x27],
                    \x27limit\x27       => \$data[\x27limit\x27],
                    \x27permissions\x27 => \$permissions,
                    \x27security\x27    => \$this->security,
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/Company/list_rows_contacts.html.twig\x27,
            ]
        );
    }

    /**
     * Generates new form and processes post data.
     *
     * @param Company \$entity
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function newAction(Request \$request, \$entity = null)
    {
        \$model = \$this->getModel(\x27lead.company\x27);
        \\assert(\$model instanceof CompanyModel);

        if (!\$entity instanceof Company) {
            /** @var Company \$entity */
            \$entity = \$model->getEntity();
        }

        if (!\$this->security->isGranted(\x27lead:leads:create\x27)) {
            return \$this->accessDenied();
        }

        // set the page we came from
        \$page         = \$request->getSession()->get(\x27mautic.company.page\x27, 1);
        \$method       = \$request->getMethod();
        \$action       = \$this->generateUrl(\x27mautic_company_action\x27, [\x27objectAction\x27 => \x27new\x27]);
        \$company      = \$request->request->all()[\x27company\x27] ?? [];
        \$updateSelect = InputHelper::clean(
            \x27POST\x27 === \$method
                ? (\$company[\x27updateSelect\x27] ?? false)
                : \$request->get(\x27updateSelect\x27, false)
        );

        \$leadFieldModel = \$this->getModel(\x27lead.field\x27);
        \\assert(\$leadFieldModel instanceof FieldModel);
        \$fields = \$leadFieldModel->getPublishedFieldArrays(\x27company\x27);
        \$form   = \$model->createForm(\$entity, \$this->formFactory, \$action, [\x27fields\x27 => \$fields, \x27update_select\x27 => \$updateSelect]);

        \$viewParameters = [\x27page\x27 => \$page];
        \$returnUrl      = \$this->generateUrl(\x27mautic_company_index\x27, \$viewParameters);
        \$template       = \x27Mautic\\LeadBundle\\Controller\\CompanyController::indexAction\x27;

        // /Check for a submitted form and process it
        if (\x27POST\x27 === \$request->getMethod()) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    // form is valid so process the data
                    // get custom field values
                    \$data = \$request->request->all()[\x27company\x27] ?? [];
                    // pull the data from the form in order to apply the form\x27s formatting
                    foreach (\$form as \$f) {
                        \$data[\$f->getName()] = \$f->getData();
                    }
                    \$model->setFieldValues(\$entity, \$data, true);
                    // form is valid so process the data
                    \$model->saveEntity(\$entity);

                    \$this->addFlashMessage(
                        \x27mautic.core.notice.created\x27,
                        [
                            \x27%name%\x27      => \$entity->getName(),
                            \x27%menu_link%\x27 => \x27mautic_company_index\x27,
                            \x27%url%\x27       => \$this->generateUrl(
                                \x27mautic_company_action\x27,
                                [
                                    \x27objectAction\x27 => \x27edit\x27,
                                    \x27objectId\x27     => \$entity->getId(),
                                ]
                            ),
                        ]
                    );

                    if (\$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked()) {
                        \$viewParameters = [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$entity->getId()];
                        \$returnUrl      = \$this->generateUrl(\x27mautic_company_action\x27, \$viewParameters);
                        \$template       = \x27Mautic\\LeadBundle\\Controller\\CompanyController::viewAction\x27;
                    } else {
                        // return edit view so that all the session stuff is loaded
                        return \$this->editAction(\$request, \$entity->getId(), true);
                    }
                }
            }

            \$passthrough = [
                \x27activeLink\x27    => \x27#mautic_company_index\x27,
                \x27mauticContent\x27 => \x27company\x27,
            ];

            // Check to see if this is a popup
            if (!empty(\$form[\x27updateSelect\x27])) {
                \$template    = false;
                \$passthrough = array_merge(
                    \$passthrough,
                    [
                        \x27updateSelect\x27 => \$form[\x27updateSelect\x27]->getData(),
                        \x27id\x27           => \$entity->getId(),
                        \x27name\x27         => \$entity->getName(),
                    ]
                );
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                return \$this->postActionRedirect(
                    [
                        \x27returnUrl\x27       => \$returnUrl,
                        \x27viewParameters\x27  => \$viewParameters,
                        \x27contentTemplate\x27 => \$template,
                        \x27passthroughVars\x27 => \$passthrough,
                    ]
                );
            }
        }

        \$fields = \$model->organizeFieldsByGroup(\$fields);
        \$groups = array_keys(\$fields);
        sort(\$groups);
        \$template = \x27@MauticLead/Company/form_\x27.(\$request->get(\x27modal\x27, false) ? \x27embedded\x27 : \x27standalone\x27).\x27.html.twig\x27;

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27tmpl\x27   => \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27,
                    \x27entity\x27 => \$entity,
                    \x27form\x27   => \$form->createView(),
                    \x27fields\x27 => \$fields,
                    \x27groups\x27 => \$groups,
                ],
                \x27contentTemplate\x27 => \$template,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_company_index\x27,
                    \x27mauticContent\x27 => \x27company\x27,
                    \x27updateSelect\x27  => (\x27POST\x27 === \$request->getMethod()) ? \$updateSelect : null,
                    \x27route\x27         => \$this->generateUrl(
                        \x27mautic_company_action\x27,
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
     * @param int  \$objectId
     * @param bool \$ignorePost
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function editAction(Request \$request, \$objectId, \$ignorePost = false)
    {
        \$model = \$this->getModel(\x27lead.company\x27);
        \\assert(\$model instanceof CompanyModel);
        \$entity = \$model->getEntity(\$objectId);

        // set the page we came from
        \$page = \$request->getSession()->get(\x27mautic.company.page\x27, 1);

        \$viewParameters = [\x27page\x27 => \$page];

        // set the return URL
        \$returnUrl = \$this->generateUrl(\x27mautic_company_index\x27, [\x27page\x27 => \$page]);

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => \$viewParameters,
            \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\CompanyController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_company_index\x27,
                \x27mauticContent\x27 => \x27company\x27,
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
                                \x27msg\x27     => \x27mautic.company.error.notfound\x27,
                                \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                            ],
                        ],
                    ]
                )
            );
        } elseif (!\$this->security->hasEntityAccess(
            \x27lead:leads:editown\x27,
            \x27lead:leads:editother\x27,
            \$entity->getPermissionUser())) {
            return \$this->accessDenied();
        } elseif (\$model->isLocked(\$entity)) {
            // deny access if the entity is locked
            return \$this->isLocked(\$postActionVars, \$entity, \x27lead.company\x27);
        }

        \$action       = \$this->generateUrl(\x27mautic_company_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]);
        \$method       = \$request->getMethod();
        \$company      = \$request->request->all()[\x27company\x27] ?? [];
        \$updateSelect = \x27POST\x27 === \$method
            ? (\$company[\x27updateSelect\x27] ?? false)
            : \$request->get(\x27updateSelect\x27, false);

        \$leadFieldModel = \$this->getModel(\x27lead.field\x27);
        \\assert(\$leadFieldModel instanceof FieldModel);
        \$fields = \$leadFieldModel->getPublishedFieldArrays(\x27company\x27);
        \$form   = \$model->createForm(
            \$entity,
            \$this->formFactory,
            \$action,
            [\x27fields\x27 => \$fields, \x27update_select\x27 => \$updateSelect]
        );

        // /Check for a submitted form and process it
        if (!\$ignorePost && \x27POST\x27 === \$method) {
            \$valid = false;

            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$data = \$request->request->all()[\x27company\x27] ?? [];
                    // pull the data from the form in order to apply the form\x27s formatting
                    foreach (\$form as \$f) {
                        \$data[\$f->getName()] = \$f->getData();
                    }

                    \$model->setFieldValues(\$entity, \$data, true);

                    // form is valid so process the data
                    \$model->saveEntity(\$entity, \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked());

                    \$this->addFlashMessage(
                        \x27mautic.core.notice.updated\x27,
                        [
                            \x27%name%\x27      => \$entity->getName(),
                            \x27%menu_link%\x27 => \x27mautic_company_index\x27,
                            \x27%url%\x27       => \$this->generateUrl(
                                \x27mautic_company_action\x27,
                                [
                                    \x27objectAction\x27 => \x27view\x27,
                                    \x27objectId\x27     => \$entity->getId(),
                                ]
                            ),
                        ]
                    );

                    if (\$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked()) {
                        \$viewParameters = [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$objectId];
                        \$returnUrl      = \$this->generateUrl(\x27mautic_company_action\x27, \$viewParameters);
                        \$template       = \x27Mautic\\LeadBundle\\Controller\\CompanyController::viewAction\x27;
                    }
                }
            } else {
                // unlock the entity
                \$model->unlockEntity(\$entity);

                \$viewParameters = [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$objectId];
                \$returnUrl      = \$this->generateUrl(\x27mautic_company_action\x27, \$viewParameters);
                \$template       = \x27Mautic\\LeadBundle\\Controller\\CompanyController::viewAction\x27;
            }

            \$passthrough = [
                \x27activeLink\x27    => \x27#mautic_company_index\x27,
                \x27mauticContent\x27 => \x27company\x27,
            ];

            // Check to see if this is a popup
            if (!empty(\$form[\x27updateSelect\x27])) {
                \$template    = false;
                \$passthrough = array_merge(
                    \$passthrough,
                    [
                        \x27updateSelect\x27 => \$form[\x27updateSelect\x27]->getData(),
                        \x27id\x27           => \$entity->getId(),
                        \x27name\x27         => \$entity->getName(),
                    ]
                );
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                return \$this->postActionRedirect(
                    [
                        \x27returnUrl\x27       => \$returnUrl,
                        \x27viewParameters\x27  => \$viewParameters,
                        \x27contentTemplate\x27 => \$template,
                        \x27passthroughVars\x27 => \$passthrough,
                    ]
                );
            } elseif (\$valid) {
                // Refetch and recreate the form in order to populate data manipulated in the entity itself
                \$company = \$model->getEntity(\$objectId);
                \$form    = \$model->createForm(\$company, \$this->formFactory, \$action, [\x27fields\x27 => \$fields, \x27update_select\x27 => \$updateSelect]);
            }
        } else {
            // lock the entity
            \$model->lockEntity(\$entity);
        }

        \$fields = \$model->organizeFieldsByGroup(\$fields);
        \$groups = array_keys(\$fields);
        sort(\$groups);
        \$template = \x27@MauticLead/Company/form_\x27.(\$request->get(\x27modal\x27, false) ? \x27embedded\x27 : \x27standalone\x27).\x27.html.twig\x27;

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27tmpl\x27   => \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27,
                    \x27entity\x27 => \$entity,
                    \x27form\x27   => \$form->createView(),
                    \x27fields\x27 => \$fields,
                    \x27groups\x27 => \$groups,
                ],
                \x27contentTemplate\x27 => \$template,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_company_index\x27,
                    \x27mauticContent\x27 => \x27company\x27,
                    \x27updateSelect\x27  => InputHelper::clean(\$request->query->get(\x27updateSelect\x27)),
                    \x27route\x27         => \$this->generateUrl(
                        \x27mautic_company_action\x27,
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
     * Loads a specific company into the detailed panel.
     *
     * @return JsonResponse|Response
     */
    public function viewAction(\$objectId)
    {
        /** @var CompanyModel \$model */
        \$model  = \$this->getModel(\x27lead.company\x27);

        \$company = \$model->getEntity(\$objectId);

        // set the return URL
        \$returnUrl = \$this->generateUrl(\x27mautic_company_index\x27);

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\CompanyController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_company_index\x27,
                \x27mauticContent\x27 => \x27company\x27,
            ],
        ];

        if (null === \$company) {
            return \$this->postActionRedirect(
                array_merge(
                    \$postActionVars,
                    [
                        \x27flashes\x27 => [
                            [
                                \x27type\x27    => \x27error\x27,
                                \x27msg\x27     => \x27mautic.company.error.notfound\x27,
                                \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                            ],
                        ],
                    ]
                )
            );
        }

        /** @var Company \$company */
        \$model->getRepository()->refetchEntity(\$company);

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
            \$company->getPermissionUser()
        )
        ) {
            return \$this->accessDenied();
        }

        \$fields = \$company->getFields();

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27company\x27           => \$company,
                    \x27fields\x27            => \$fields,
                    \x27permissions\x27       => \$permissions,
                    \x27security\x27          => \$this->security,
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/Company/company.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_company_index\x27,
                    \x27mauticContent\x27 => \x27company\x27,
                    \x27route\x27         => \$this->generateUrl(
                        \x27mautic_company_action\x27,
                        [
                            \x27objectAction\x27 => \x27view\x27,
                            \x27objectId\x27     => \$objectId,
                        ]
                    ),
                ],
            ]
        );
    }

    public function graphAction(CompanyLeadRepository \$companiesRepo, int \$objectId): Response
    {
        \$contacts       = \$companiesRepo->getCompanyLeads(\$objectId);
        \$engagementData = is_array(\$contacts) ? \$this->getCompanyEngagementsForGraph(\$contacts) : [];

        return \$this->ajaxAction(
            \$this->requestStack->getCurrentRequest(),
            [
                \x27contentTemplate\x27 => \x27@MauticCore/Helper/chart.html.twig\x27,
                \x27viewParameters\x27  => [
                    \x27chartData\x27   => \$engagementData,
                    \x27chartType\x27   => \x27line\x27,
                    \x27chartHeight\x27 => 250,
                ],
            ]
        );
    }

    /**
     * Get company\x27s contacts for company view.
     *
     * @param int        \$companyId
     * @param int        \$page
     * @param array<int> \$leadIds   filter to get only company\x27s contacts
     */
    public function getCompanyContacts(Request \$request, \$companyId, \$page = 0, \$leadIds = []): array
    {
        \$this->setListFilters();

        /** @var \\Mautic\\LeadBundle\\Model\\LeadModel \$model */
        \$model   = \$this->getModel(\x27lead\x27);
        \$session = \$request->getSession();
        // set limits
        \$limit = \$session->get(\x27mautic.company.\x27.\$companyId.\x27.contacts.limit\x27, \$this->coreParametersHelper->get(\x27default_pagelimit\x27));
        \$start = (1 === \$page) ? 0 : ((\$page - 1) * \$limit);
        if (\$start < 0) {
            \$start = 0;
        }

        // do some default sorting
        \$orderBy    = \$session->get(\x27mautic.company.\x27.\$companyId.\x27.contacts.orderby\x27, \x27l.last_active\x27);
        \$orderByDir = \$session->get(\x27mautic.company.\x27.\$companyId.\x27.contacts.orderbydir\x27, \x27DESC\x27);

        // filter by company contacts
        \$filter = [
            \x27force\x27 => [
                [\x27column\x27 => \x27l.id\x27, \x27expr\x27 => \x27in\x27, \x27value\x27 => \$leadIds],
            ],
        ];

        \$results = \$model->getEntities([
            \x27start\x27          => \$start,
            \x27limit\x27          => \$limit,
            \x27filter\x27         => \$filter,
            \x27orderBy\x27        => \$orderBy,
            \x27orderByDir\x27     => \$orderByDir,
            \x27withTotalCount\x27 => true,
        ]);

        \$count = \$results[\x27count\x27];
        unset(\$results[\x27count\x27]);

        \$leads = \$results[\x27results\x27];
        unset(\$results);

        return [
            \x27items\x27 => \$leads,
            \x27page\x27  => \$page,
            \x27count\x27 => \$count,
            \x27limit\x27 => \$limit,
        ];
    }

    /**
     * Clone an entity.
     *
     * @param int \$objectId
     *
     * @return array|JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function cloneAction(Request \$request, \$objectId)
    {
        \$model  = \$this->getModel(\x27lead.company\x27);
        \$entity = \$model->getEntity(\$objectId);

        if (null != \$entity) {
            if (!\$this->security->isGranted(\x27lead:leads:create\x27)) {
                return \$this->accessDenied();
            }

            \$entity = clone \$entity;
        }

        return \$this->newAction(\$request, \$entity);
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
        \$page      = \$request->getSession()->get(\x27mautic.company.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_company_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\CompanyController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_company_index\x27,
                \x27mauticContent\x27 => \x27company\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model = \$this->getModel(\x27lead.company\x27);
            \\assert(\$model instanceof CompanyModel);
            \$entity = \$model->getEntity(\$objectId);

            if (null === \$entity) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.company.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                ];
            } elseif (!\$this->security->isGranted(\x27lead:leads:deleteother\x27)) {
                return \$this->accessDenied();
            } elseif (\$model->isLocked(\$entity)) {
                return \$this->isLocked(\$postActionVars, \$entity, \x27lead.company\x27);
            }

            \$model->deleteEntity(\$entity);

            \$flashes[] = [
                \x27type\x27    => \x27notice\x27,
                \x27msg\x27     => \x27mautic.core.notice.deleted\x27,
                \x27msgVars\x27 => [
                    \x27%name%\x27 => \$entity->getName(),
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
        \$page      = \$request->getSession()->get(\x27mautic.company.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_company_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\CompanyController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_company_index\x27,
                \x27mauticContent\x27 => \x27company\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model = \$this->getModel(\x27lead.company\x27);
            \\assert(\$model instanceof CompanyModel);
            \$ids       = json_decode(\$request->query->get(\x27ids\x27, \x27{}\x27));
            \$deleteIds = [];

            // Loop over the IDs to perform access checks pre-delete
            foreach (\$ids as \$objectId) {
                \$entity = \$model->getEntity(\$objectId);

                if (null === \$entity) {
                    \$flashes[] = [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.company.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ];
                } elseif (!\$this->security->isGranted(\x27lead:leads:deleteother\x27)) {
                    \$flashes[] = \$this->accessDenied(true);
                } elseif (\$model->isLocked(\$entity)) {
                    \$flashes[] = \$this->isLocked(\$postActionVars, \$entity, \x27lead.company\x27, true);
                } else {
                    \$deleteIds[] = \$objectId;
                }
            }

            // Delete everything we are able to
            if (!empty(\$deleteIds)) {
                \$entities = \$model->deleteEntities(\$deleteIds);
                \$deleted  = count(\$entities);
                \$this->addFlashMessage(
                    \x27mautic.company.notice.batch_deleted\x27,
                    [
                        \x27%count%\x27     => \$deleted,
                    ]
                );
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
     * Company Merge function.
     *
     * @return array|JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function mergeAction(Request \$request, \$objectId)
    {
        // set some permissions
        \$permissions = \$this->security->isGranted(
            [
                \x27lead:leads:viewown\x27,
                \x27lead:leads:viewother\x27,
                \x27lead:leads:create\x27,
                \x27lead:leads:editother\x27,
                \x27lead:leads:deleteother\x27,
            ],
            \x27RETURN_ARRAY\x27
        );

        if (!\$permissions[\x27lead:leads:viewown\x27] && !\$permissions[\x27lead:leads:viewother\x27]) {
            return \$this->accessDenied();
        }

        /** @var CompanyModel \$model */
        \$model            = \$this->getModel(\x27lead.company\x27);
        \$secondaryCompany = \$model->getEntity(\$objectId);
        \$page             = \$request->getSession()->get(\x27mautic.lead.page\x27, 1);

        // set the return URL
        \$returnUrl = \$this->generateUrl(\x27mautic_company_index\x27, [\x27page\x27 => \$page]);

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\CompanyController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_company_index\x27,
                \x27mauticContent\x27 => \x27company\x27,
            ],
        ];

        if (null === \$secondaryCompany) {
            return \$this->postActionRedirect(
                array_merge(
                    \$postActionVars,
                    [
                        \x27flashes\x27 => [
                            [
                                \x27type\x27    => \x27error\x27,
                                \x27msg\x27     => \x27mautic.company.error.notfound\x27,
                                \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                            ],
                        ],
                    ]
                )
            );
        }

        \$action = \$this->generateUrl(\x27mautic_company_action\x27, [\x27objectAction\x27 => \x27merge\x27, \x27objectId\x27 => \$secondaryCompany->getId()]);

        \$form = \$this->formFactory->create(
            CompanyMergeType::class,
            [],
            [
                \x27action\x27              => \$action,
                \x27main_entity\x27         => \$secondaryCompany->getId(),
                \x27model_lookup_method\x27 => \x27getSimpleLookupResults\x27,
            ]
        );

        if (\x27POST\x27 === \$request->getMethod()) {
            \$valid = true;
            if (!\$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$data           = \$form->getData();
                    \$primaryMergeId = \$data[\x27company_to_merge\x27];
                    \$primaryCompany = \$model->getEntity(\$primaryMergeId);

                    if (null === \$primaryCompany) {
                        return \$this->postActionRedirect(
                            array_merge(
                                \$postActionVars,
                                [
                                    \x27flashes\x27 => [
                                        [
                                            \x27type\x27    => \x27error\x27,
                                            \x27msg\x27     => \x27mautic.company.error.notfound\x27,
                                            \x27msgVars\x27 => [\x27%id%\x27 => \$primaryCompany->getId()],
                                        ],
                                    ],
                                ]
                            )
                        );
                    } elseif (!\$permissions[\x27lead:leads:editother\x27]) {
                        return \$this->accessDenied();
                    } elseif (\$model->isLocked(\$secondaryCompany)) {
                        // deny access if the entity is locked
                        return \$this->isLocked(\$postActionVars, \$primaryCompany, \x27lead.company\x27);
                    } elseif (\$model->isLocked(\$primaryCompany)) {
                        // deny access if the entity is locked
                        return \$this->isLocked(\$postActionVars, \$primaryCompany, \x27lead.company\x27);
                    }

                    // Both leads are good so now we merge them
                    \$model->companyMerge(\$primaryCompany, \$secondaryCompany);
                }

                if (\$valid) {
                    \$this->addFlashMessage(
                        \x27mautic.company.notice.merged\x27,
                        [
                            \x27%primary%\x27   => \$primaryCompany->getName(),
                            \x27%secondary%\x27 => \$secondaryCompany->getName(),
                        ]
                    );
                    \$viewParameters = [
                        \x27objectId\x27     => \$primaryCompany->getId(),
                        \x27objectAction\x27 => \x27view\x27,
                    ];
                }
            } else {
                \$viewParameters = [
                    \x27objectId\x27     => \$secondaryCompany->getId(),
                    \x27objectAction\x27 => \x27view\x27,
                ];
            }

            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$this->generateUrl(\x27mautic_company_action\x27, \$viewParameters),
                    \x27viewParameters\x27  => \$viewParameters,
                    \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\CompanyController::viewAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27closeModal\x27 => 1,
                    ],
                ]
            );
        }

        \$tmpl = \$request->get(\x27tmpl\x27, \x27index\x27);

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27tmpl\x27         => \$tmpl,
                    \x27action\x27       => \$action,
                    \x27form\x27         => \$form->createView(),
                    \x27currentRoute\x27 => \$this->generateUrl(
                        \x27mautic_company_action\x27,
                        [
                            \x27objectAction\x27 => \x27merge\x27,
                            \x27objectId\x27     => \$secondaryCompany->getId(),
                        ]
                    ),
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/Company/merge.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27route\x27  => false,
                    \x27target\x27 => (\x27update\x27 == \$tmpl) ? \x27.company-merge-options\x27 : null,
                ],
            ]
        );
    }

    /**
     * Export company\x27s data.
     *
     * @return array|JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|\\Symfony\\Component\\HttpFoundation\\StreamedResponse
     */
    public function companyExportAction(Request \$request, ExportHelper \$exportHelper, \$companyId)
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
        }

        /** @var CompanyModel \$companyModel */
        \$companyModel  = \$this->getModel(\x27lead.company\x27);
        \$company       = \$companyModel->getEntity(\$companyId);
        \$dataType      = \$request->get(\x27filetype\x27, \x27csv\x27);

        if (empty(\$company)) {
            return \$this->notFound();
        }

        \$companyFields = \$company->getProfileFields();
        \$export        = [];
        foreach (\$companyFields as \$alias=>\$companyField) {
            \$export[] = [
                \x27alias\x27 => \$alias,
                \x27value\x27 => \$companyField,
            ];
        }

        return \$this->exportResultsAs(\$export, \$dataType, \x27company_data_\x27.(\$companyFields[\x27companyemail\x27] ?: \$companyFields[\x27id\x27]), \$exportHelper);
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
        return "@bundles/LeadBundle/Controller/CompanyController.php";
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
        return new Source("", "@bundles/LeadBundle/Controller/CompanyController.php", "/var/www/html/mautic/app/bundles/LeadBundle/Controller/CompanyController.php");
    }
}
