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

/* @bundles/LeadBundle/Controller/ListController.php */
class __TwigTemplate_2a68edf72401b261453f821e26e2f79e extends Template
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

use Doctrine\\ORM\\EntityNotFoundException;
use Mautic\\CoreBundle\\Controller\\FormController;
use Mautic\\CoreBundle\\Factory\\PageHelperFactoryInterface;
use Mautic\\CoreBundle\\Form\\Type\\DateRangeType;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\LeadBundle\\Entity\\LeadList;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Model\\ListModel;
use Mautic\\LeadBundle\\Security\\Permissions\\LeadPermissions;
use Mautic\\LeadBundle\\Segment\\Stat\\SegmentCampaignShare;
use Mautic\\LeadBundle\\Segment\\Stat\\SegmentDependencies;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\HttpFoundation\\Session\\SessionInterface;
use Symfony\\Component\\Security\\Core\\Exception\\AccessDeniedException;

class ListController extends FormController
{
    use EntityContactsTrait;

    public const ROUTE_SEGMENT_CONTACTS = \x27mautic_segment_contacts\x27;

    public const SEGMENT_CONTACT_FIELDS = [\x27id\x27, \x27company\x27, \x27city\x27, \x27state\x27, \x27country\x27];

    /**
     * @var array
     */
    protected \$listFilters = [];

    /**
     * Generate\x27s default list view.
     *
     * @param int \$page
     *
     * @throws \\Exception
     */
    public function indexAction(Request \$request, \$page = 1): Response
    {
        /** @var ListModel \$model */
        \$model   = \$this->getModel(\x27lead.list\x27);
        \$session = \$request->getSession();

        // set some permissions
        \$permissionsToCheck = [
            LeadPermissions::LISTS_VIEW_OWN,
            LeadPermissions::LISTS_VIEW_OTHER,
            LeadPermissions::LISTS_EDIT_OWN,
            LeadPermissions::LISTS_EDIT_OTHER,
            LeadPermissions::LISTS_CREATE,
            LeadPermissions::LISTS_DELETE_OWN,
            LeadPermissions::LISTS_DELETE_OTHER,
            LeadPermissions::LISTS_FULL,
        ];

        \$permissions = \$this->security->isGranted(\$permissionsToCheck, \x27RETURN_ARRAY\x27);

        // If no permission set to the current user.
        if (!in_array(1, \$permissions)) {
            \$this->accessDenied();
        }

        \$this->setListFilters();

        // set limits
        \$limit = \$session->get(\x27mautic.lead.list.limit\x27, \$this->coreParametersHelper->get(\x27default_pagelimit\x27));
        \$start = (1 === \$page) ? 0 : ((\$page - 1) * \$limit);
        if (\$start < 0) {
            \$start = 0;
        }

        \$search = \$request->get(\x27search\x27, \$session->get(\x27mautic.segment.filter\x27, \x27\x27));
        \$session->set(\x27mautic.segment.filter\x27, \$search);

        // do some default filtering
        \$orderBy    = \$session->get(\x27mautic.lead.list.orderby\x27, \x27l.dateModified\x27);
        \$orderByDir = \$session->get(\x27mautic.lead.list.orderbydir\x27, \$this->getDefaultOrderDirection());

        \$filter = [
            \x27string\x27 => \$search,
        ];

        \$tmpl       = \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27;
        \$tableAlias = \$model->getRepository()->getTableAlias();

        if (!\$permissions[LeadPermissions::LISTS_VIEW_OTHER]) {
            \$filter[\x27where\x27][] = [
                \x27expr\x27 => \x27orX\x27,
                \x27val\x27  => [
                    [\x27column\x27 => \$tableAlias.\x27.createdBy\x27, \x27expr\x27 => \x27eq\x27, \x27value\x27 => \$this->user->getId()],
                    [\x27column\x27 => \$tableAlias.\x27.isGlobal\x27, \x27expr\x27 => \x27eq\x27, \x27value\x27 => 1],
                ],
            ];
        }

        \$filter[\x27force\x27][]   = [\x27column\x27 => \$tableAlias.\x27.deleted\x27, \x27expr\x27 => \x27isNull\x27];
        [\$count, \$items]     = \$this->getIndexItems(\$start, \$limit, \$filter, \$orderBy, \$orderByDir);

        if (\$count && \$count < (\$start + 1)) {
            // the number of entities are now less then the current page so redirect to the last page
            if (1 === \$count) {
                \$lastPage = 1;
            } else {
                \$lastPage = (ceil(\$count / \$limit)) ?: 1;
            }
            \$session->set(\x27mautic.segment.page\x27, \$lastPage);
            \$returnUrl = \$this->generateUrl(\x27mautic_segment_index\x27, [\x27page\x27 => \$lastPage]);

            return \$this->postActionRedirect([
                \x27returnUrl\x27      => \$returnUrl,
                \x27viewParameters\x27 => [
                    \x27page\x27 => \$lastPage,
                    \x27tmpl\x27 => \$tmpl,
                ],
                \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\ListController::indexAction\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_segment_index\x27,
                    \x27mauticContent\x27 => \x27leadlist\x27,
                ],
            ]);
        }

        // set what page currently on so that we can return here after form submission/cancellation
        \$session->set(\x27mautic.segment.page\x27, \$page);

        \$listIds    = array_keys(\$items->getIterator()->getArrayCopy());
        \$leadCounts = (!empty(\$listIds)) ? \$model->getSegmentContactCountFromCache(\$listIds) : [];

        \$parameters = [
            \x27items\x27                          => \$items,
            \x27leadCounts\x27                     => \$leadCounts,
            \x27page\x27                           => \$page,
            \x27limit\x27                          => \$limit,
            \x27permissions\x27                    => \$permissions,
            \x27security\x27                       => \$this->security,
            \x27tmpl\x27                           => \$tmpl,
            \x27currentUser\x27                    => \$this->user,
            \x27searchValue\x27                    => \$search,
            \x27segmentRebuildWarningThreshold\x27 => \$this->coreParametersHelper->get(\x27segment_rebuild_time_warning\x27),
            \x27segmentBuildWarningThreshold\x27   => \$this->coreParametersHelper->get(\x27segment_build_time_warning\x27),
        ];

        return \$this->delegateView(
            \$this->getViewArguments([
                \x27viewParameters\x27  => \$parameters,
                \x27contentTemplate\x27 => \x27@MauticLead/List/list.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_segment_index\x27,
                    \x27route\x27         => \$this->generateUrl(\x27mautic_segment_index\x27, [\x27page\x27 => \$page]),
                    \x27mauticContent\x27 => \x27leadlist\x27,
                ],
            ],
                \x27index\x27
            )
        );
    }

    /**
     * Generate\x27s new form and processes post data.
     *
     * @return JsonResponse|RedirectResponse|Response
     */
    public function newAction(Request \$request, SegmentDependencies \$segmentDependencies, SegmentCampaignShare \$segmentCampaignShare, ListModel \$listModel, AuditLogModel \$auditLogModel)
    {
        if (!\$this->security->isGranted(LeadPermissions::LISTS_CREATE)) {
            return \$this->accessDenied();
        }

        // retrieve the entity
        \$list = new LeadList();

        return \$this->createSegmentNewResponse(
            \$request,
            \$list,
            \$segmentDependencies,
            \$segmentCampaignShare,
            \$listModel,
            \$auditLogModel,
            [],
            \$this->generateUrl(\x27mautic_segment_action\x27, [\x27objectAction\x27 => \x27new\x27]),
            false
        );
    }

    /**
     * Generate\x27s clone form and processes post data.
     *
     * @param int  \$objectId
     * @param bool \$ignorePost
     *
     * @return Response
     */
    public function cloneAction(Request \$request, SegmentDependencies \$segmentDependencies, SegmentCampaignShare \$segmentCampaignShare, ListModel \$listModel, AuditLogModel \$auditLogModel, \$objectId, \$ignorePost = false)
    {
        if (!\$this->security->isGranted(LeadPermissions::LISTS_CREATE)) {
            return \$this->accessDenied();
        }
        \$postActionVars = \$this->getPostActionVars(\$request, \$objectId);

        try {
            \$segment = \$this->getSegment(\$objectId, LeadPermissions::LISTS_VIEW_OWN, LeadPermissions::LISTS_VIEW_OTHER);

            return \$this->createSegmentNewResponse(
                \$request,
                clone \$segment,
                \$segmentDependencies,
                \$segmentCampaignShare,
                \$listModel,
                \$auditLogModel,
                \$postActionVars,
                \$this->generateUrl(\x27mautic_segment_action\x27, [\x27objectAction\x27 => \x27clone\x27, \x27objectId\x27 => \$objectId]),
                \$ignorePost
            );
        } catch (AccessDeniedException) {
            return \$this->accessDenied();
        } catch (EntityNotFoundException) {
            return \$this->postActionRedirect(
                array_merge(\$postActionVars, [
                    \x27flashes\x27 => [
                        [
                            \x27type\x27    => \x27error\x27,
                            \x27msg\x27     => \x27mautic.lead.list.error.notfound\x27,
                            \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                        ],
                    ],
                ])
            );
        }
    }

    /**
     * Generate\x27s edit form and processes post data.
     *
     * @param int  \$objectId
     * @param bool \$ignorePost
     *
     * @return Response
     */
    public function editAction(Request \$request, SegmentDependencies \$segmentDependencies, SegmentCampaignShare \$segmentCampaignShare, ListModel \$listModel, AuditLogModel \$auditLogModel, \$objectId, \$ignorePost = false, bool \$isNew = false)
    {
        \$postActionVars = \$this->getPostActionVars(\$request, \$objectId);

        try {
            \$segment = \$this->getSegment(\$objectId, LeadPermissions::LISTS_EDIT_OWN, LeadPermissions::LISTS_EDIT_OTHER);

            if (\$isNew) {
                \$segment->setNew();
            }

            return \$this->createSegmentModifyResponse(
                \$request,
                \$segment,
                \$segmentDependencies,
                \$segmentCampaignShare,
                \$listModel,
                \$auditLogModel,
                \$postActionVars,
                \$this->generateUrl(\x27mautic_segment_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]),
                \$ignorePost
            );
        } catch (AccessDeniedException) {
            return \$this->accessDenied();
        } catch (EntityNotFoundException) {
            return \$this->postActionRedirect(
                array_merge(\$postActionVars, [
                    \x27flashes\x27 => [
                        [
                            \x27type\x27    => \x27error\x27,
                            \x27msg\x27     => \x27mautic.lead.list.error.notfound\x27,
                            \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                        ],
                    ],
                ])
            );
        }
    }

    /**
     * Return segment if exists and user has access.
     *
     * @throws EntityNotFoundException
     * @throws AccessDeniedException
     */
    private function getSegment(int \$segmentId, string \$ownPermission, string \$otherPermission): LeadList
    {
        \$segment = \$this->getModel(\x27lead.list\x27)->getEntity(\$segmentId);

        // Check if exists
        if (!\$segment instanceof LeadList) {
            throw new EntityNotFoundException(sprintf(\x27Segment with id %d not found.\x27, \$segmentId));
        }

        if (!\$this->security->hasEntityAccess(
            \$ownPermission, \$otherPermission, \$segment->getCreatedBy()
        )) {
            throw new AccessDeniedException(sprintf(\x27User has not access on segment with id %d\x27, \$segmentId));
        }

        return \$segment;
    }

    /**
     * Create new response for segments - new/clone.
     *
     * @param array<string, string> \$postActionVars
     */
    private function createSegmentNewResponse(Request \$request, LeadList \$segment, SegmentDependencies \$segmentDependencies, SegmentCampaignShare \$segmentCampaignShare, ListModel \$segmentModel, AuditLogModel \$auditLogModel, array \$postActionVars, string \$action, bool \$ignorePost): Response
    {
        // set the page we came from
        \$page = \$request->getSession()->get(\x27mautic.segment.page\x27, 1);
        // set the return URL for post actions
        \$returnUrl = \$this->generateUrl(\x27mautic_segment_index\x27, [\x27page\x27 => \$page]);

        // get the user form factory
        \$form = \$segmentModel->createForm(\$segment, \$this->formFactory, \$action);

        // Check for a submitted form and process it
        if (!\$ignorePost && Request::METHOD_POST == \$request->getMethod()) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    // form is valid so process the data
                    \$segmentModel->saveEntity(\$segment);

                    \$this->addFlashMessage(\x27mautic.core.notice.created\x27, [
                        \x27%name%\x27      => \$segment->getName().\x27 (\x27.\$segment->getAlias().\x27)\x27,
                        \x27%menu_link%\x27 => \x27mautic_segment_index\x27,
                        \x27%url%\x27       => \$this->generateUrl(\x27mautic_segment_action\x27, [
                            \x27objectAction\x27 => \x27edit\x27,
                            \x27objectId\x27     => \$segment->getId(),
                        ]),
                    ]);
                }
            }

            if (\$cancelled || (\$valid && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked())) {
                return \$this->postActionRedirect(array_merge(\$postActionVars, [
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$page],
                    \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\ListController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27#mautic_segment_index\x27,
                        \x27mauticContent\x27 => \x27leadlist\x27,
                    ],
                ]));
            } elseif (\$valid) {
                return \$this->editAction(\$request, \$segmentDependencies, \$segmentCampaignShare, \$segmentModel, \$auditLogModel, \$segment->getId(), true);
            }
        }

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27form\x27 => \$form->createView(),
            ],
            \x27contentTemplate\x27 => \x27@MauticLead/List/form.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_segment_index\x27,
                \x27route\x27         => \$action,
                \x27mauticContent\x27 => \x27leadlist\x27,
            ],
        ]);
    }

    /**
     * Create modifying response for segments - edit.
     *
     * @param string \$action
     * @param bool   \$ignorePost
     *
     * @return Response
     */
    private function createSegmentModifyResponse(Request \$request, LeadList \$segment, SegmentDependencies \$segmentDependencies, SegmentCampaignShare \$segmentCampaignShare, ListModel \$segmentModel, AuditLogModel \$auditLogModel, array \$postActionVars, \$action, \$ignorePost)
    {
        if (\$segmentModel->isLocked(\$segment)) {
            return \$this->isLocked(\$postActionVars, \$segment, \x27lead.list\x27);
        }

        \$form = \$segmentModel->createForm(\$segment, \$this->formFactory, \$action);

        // /Check for a submitted form and process it
        if (!\$ignorePost && \x27POST\x27 === \$request->getMethod()) {
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$this->isFormValid(\$form)) {
                    // form is valid so process the data
                    \$segmentModel->saveEntity(\$segment, \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked());

                    \$this->addFlashMessage(\x27mautic.core.notice.updated\x27, [
                        \x27%name%\x27      => \$segment->getName().\x27 (\x27.\$segment->getAlias().\x27)\x27,
                        \x27%menu_link%\x27 => \x27mautic_segment_index\x27,
                        \x27%url%\x27       => \$this->generateUrl(\x27mautic_segment_action\x27, [
                            \x27objectAction\x27 => \x27edit\x27,
                            \x27objectId\x27     => \$segment->getId(),
                        ]),
                    ]);

                    if (\$form->get(\x27buttons\x27)->get(\x27apply\x27)->isClicked()) {
                        \$contentTemplate                     = \x27@MauticLead/List/form.html.twig\x27;
                        \$postActionVars[\x27contentTemplate\x27]   = \$contentTemplate;
                        \$postActionVars[\x27forwardController\x27] = false;
                        \$postActionVars[\x27returnUrl\x27]         = \$this->generateUrl(\x27mautic_segment_action\x27, [
                            \x27objectAction\x27 => \x27edit\x27,
                            \x27objectId\x27     => \$segment->getId(),
                        ]);

                        \$form = \$segmentModel->createForm(\$segment, \$this->formFactory, \$postActionVars[\x27returnUrl\x27]);

                        \$postActionVars[\x27viewParameters\x27] = [
                            \x27objectAction\x27 => \x27edit\x27,
                            \x27objectId\x27     => \$segment->getId(),
                            \x27form\x27         => \$form->createView(),
                        ];

                        return \$this->postActionRedirect(\$postActionVars);
                    }

                    return \$this->viewAction(\$request, \$segmentDependencies, \$segmentCampaignShare, \$segmentModel, \$auditLogModel, \$segment->getId());
                }
            } else {
                // unlock the entity
                \$segmentModel->unlockEntity(\$segment);
            }

            if (\$cancelled) {
                return \$this->postActionRedirect(\$postActionVars);
            }
        } else {
            // lock the entity
            \$segmentModel->lockEntity(\$segment);
        }

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27form\x27          => \$form->createView(),
                \x27currentListId\x27 => \$segment->getId(),
            ],
            \x27contentTemplate\x27 => \x27@MauticLead/List/form.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_segment_index\x27,
                \x27route\x27         => \$action,
                \x27mauticContent\x27 => \x27leadlist\x27,
            ],
        ]);
    }

    /**
     * Get variables for POST action.
     *
     * @param int|null \$objectId
     */
    private function getPostActionVars(Request \$request, \$objectId = null): array
    {
        // set the return URL
        if (\$objectId) {
            \$returnUrl       = \$this->generateUrl(\x27mautic_segment_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27=> \$objectId]);
            \$viewParameters  = [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27=> \$objectId];
            \$contentTemplate = \x27Mautic\\LeadBundle\\Controller\\ListController::viewAction\x27;
        } else {
            // set the page we came from
            \$page            = \$request->getSession()->get(\x27mautic.segment.page\x27, 1);
            \$returnUrl       = \$this->generateUrl(\x27mautic_segment_index\x27, [\x27page\x27 => \$page]);
            \$viewParameters  = [\x27page\x27 => \$page];
            \$contentTemplate = \x27Mautic\\LeadBundle\\Controller\\ListController::indexAction\x27;
        }

        return [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => \$viewParameters,
            \x27contentTemplate\x27 => \$contentTemplate,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_segment_index\x27,
                \x27mauticContent\x27 => \x27leadlist\x27,
            ],
        ];
    }

    /**
     * Delete a list.
     *
     * @return Response
     */
    public function deleteAction(Request \$request, \$objectId)
    {
        /** @var ListModel \$model */
        \$model     = \$this->getModel(\x27lead.list\x27);
        \$page      = \$request->getSession()->get(\x27mautic.segment.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_segment_index\x27, [\x27page\x27 => \$page]);

        \$flashes = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\ListController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_segment_index\x27,
                \x27mauticContent\x27 => \x27lead\x27,
            ],
        ];

        \$dependents = \$model->getSegmentsWithDependenciesOnSegment(\$objectId);

        if (!empty(\$dependents)) {
            \$flashes[] = [
                \x27type\x27    => \x27error\x27,
                \x27msg\x27     => \x27mautic.lead.list.error.cannot.delete\x27,
                \x27msgVars\x27 => [\x27%segments%\x27 => implode(\x27, \x27, \$dependents)],
            ];

            return \$this->postActionRedirect(
                array_merge(\$postActionVars, [
                    \x27flashes\x27 => \$flashes,
                ])
            );
        }

        if (\x27POST\x27 === \$request->getMethod()) {
            /** @var ListModel \$model */
            \$model = \$this->getModel(\x27lead.list\x27);
            \$list  = \$model->getEntity(\$objectId);

            if (null === \$list) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.lead.list.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                ];
            } elseif (!\$this->security->hasEntityAccess(
                LeadPermissions::LISTS_DELETE_OWN, LeadPermissions::LISTS_DELETE_OTHER, \$list->getCreatedBy()
            )
            ) {
                return \$this->accessDenied();
            } elseif (\$model->isLocked(\$list)) {
                return \$this->isLocked(\$postActionVars, \$list, \x27lead.list\x27);
            } else {
                \$model->deleteEntity(\$list);

                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.core.notice.deleted\x27,
                    \x27msgVars\x27 => [
                        \x27%name%\x27 => \$list->getName(),
                        \x27%id%\x27   => \$objectId,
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
     * Deletes a group of entities.
     */
    public function batchDeleteAction(Request \$request): Response
    {
        \$page      = \$request->getSession()->get(\x27mautic.segment.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_segment_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\ListController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_segment_index\x27,
                \x27mauticContent\x27 => \x27lead\x27,
            ],
        ];

        if (\x27POST\x27 === \$request->getMethod()) {
            /** @var ListModel \$model */
            \$model           = \$this->getModel(\x27lead.list\x27);
            \$ids             = json_decode(\$request->query->get(\x27ids\x27, \x27{}\x27));
            \$canNotBeDeleted = \$model->canNotBeDeleted(\$ids);

            if (!empty(\$canNotBeDeleted)) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.lead.list.error.cannot.delete.batch\x27,
                    \x27msgVars\x27 => [\x27%segments%\x27 => implode(\x27, \x27, \$canNotBeDeleted)],
                ];
            }

            \$toBeDeleted = array_diff(\$ids, array_keys(\$canNotBeDeleted));
            \$deleteIds   = [];

            // Loop over the IDs to perform access checks pre-delete
            foreach (\$toBeDeleted as \$objectId) {
                \$entity = \$model->getEntity(\$objectId);

                if (null === \$entity) {
                    \$flashes[] = [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.lead.list.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ];
                } elseif (!\$this->security->hasEntityAccess(
                    LeadPermissions::LISTS_DELETE_OWN, LeadPermissions::LISTS_DELETE_OTHER, \$entity->getCreatedBy()
                )) {
                    \$flashes[] = \$this->accessDenied(true);
                } elseif (\$model->isLocked(\$entity)) {
                    \$flashes[] = \$this->isLocked(\$postActionVars, \$entity, \x27lead.list\x27, true);
                } else {
                    \$deleteIds[] = \$objectId;
                }
            }

            // Delete everything we are able to
            if (!empty(\$deleteIds)) {
                \$entities = \$model->deleteEntities(\$deleteIds);

                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.lead.list.notice.batch_deleted\x27,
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
     * @return Response
     */
    public function removeLeadAction(Request \$request, \$objectId)
    {
        return \$this->changeList(\$request, \$objectId, \x27remove\x27);
    }

    /**
     * @return Response
     */
    public function addLeadAction(Request \$request, \$objectId)
    {
        return \$this->changeList(\$request, \$objectId, \x27add\x27);
    }

    /**
     * @return Response
     */
    protected function changeList(Request \$request, \$listId, \$action)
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

        \$leadId = \$request->get(\x27leadId\x27);
        if (!empty(\$leadId) && \x27POST\x27 === \$request->getMethod()) {
            /** @var ListModel \$model */
            \$model = \$this->getModel(\x27lead.list\x27);
            /** @var LeadList \$list */
            \$list = \$model->getEntity(\$listId);
            /** @var LeadModel \$leadModel */
            \$leadModel = \$this->getModel(\x27lead\x27);
            \$lead      = \$leadModel->getEntity(\$leadId);

            if (null === \$lead) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.lead.lead.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$leadId],
                ];
            } elseif (!\$this->security->hasEntityAccess(
                LeadPermissions::LISTS_EDIT_OWN, LeadPermissions::LISTS_EDIT_OTHER, \$lead->getPermissionUser()
            )) {
                return \$this->accessDenied();
            } elseif (null === \$list) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.lead.list.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$listId],
                ];
            } elseif (!\$list->isGlobal() && !\$this->security->hasEntityAccess(
                LeadPermissions::LISTS_VIEW_OWN, LeadPermissions::LISTS_VIEW_OTHER, \$list->getCreatedBy()
            )) {
                return \$this->accessDenied();
            } elseif (\$model->isLocked(\$lead)) {
                return \$this->isLocked(\$postActionVars, \$lead, \x27lead\x27);
            } else {
                \$function = (\x27remove\x27 == \$action) ? \x27removeLead\x27 : \x27addLead\x27;
                \$model->\$function(\$lead, \$list, true);

                \$identifier = \$this->translator->trans(\$lead->getPrimaryIdentifier());
                \$flashes[]  = [
                    \x27type\x27 => \x27notice\x27,
                    \x27msg\x27  => (\x27remove\x27 == \$action) ? \x27mautic.lead.lead.notice.removedfromlists\x27 :
                        \x27mautic.lead.lead.notice.addedtolists\x27,
                    \x27msgVars\x27 => [
                        \x27%name%\x27 => \$identifier,
                        \x27%id%\x27   => \$leadId,
                        \x27%list%\x27 => \$list->getName(),
                        \x27%url%\x27  => \$this->generateUrl(\x27mautic_contact_action\x27, [
                            \x27objectAction\x27 => \x27edit\x27,
                            \x27objectId\x27     => \$leadId,
                        ]),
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
     * Loads a specific form into the detailed panel.
     *
     * @return JsonResponse|Response
     */
    public function viewAction(Request \$request, SegmentDependencies \$segmentDependencies, SegmentCampaignShare \$segmentCampaignShare, ListModel \$listModel, AuditLogModel \$auditLogModel, \$objectId)
    {
        /** @var LeadList \$list */
        \$list = \$listModel->getEntity(\$objectId);
        // set the page we came from
        \$page = \$request->getSession()->get(\x27mautic.segment.page\x27, 1);

        if (\x27POST\x27 === \$request->getMethod() && \$request->request->has(\x27includeEvents\x27)) {
            \$filters = [
                \x27includeEvents\x27 => InputHelper::clean(\$request->request->all()[\x27includeEvents\x27] ?? []),
            ];
            \$request->getSession()->set(\x27mautic.segment.filters\x27, \$filters);
        } else {
            \$filters = [];
        }

        if (null === \$list) {
            // set the return URL
            \$returnUrl = \$this->generateUrl(\x27mautic_segment_index\x27, [\x27page\x27 => \$page]);

            return \$this->postActionRedirect([
                \x27returnUrl\x27       => \$returnUrl,
                \x27viewParameters\x27  => [\x27page\x27 => \$page],
                \x27contentTemplate\x27 => \x27Mautic\\LeadBundle\\Controller\\ListController::indexAction\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_segment_index\x27,
                    \x27mauticContent\x27 => \x27list\x27,
                ],
                \x27flashes\x27 => [
                    [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.lead.list.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ],
                ],
            ]);
        } elseif (!\$this->security->hasEntityAccess(
            LeadPermissions::LISTS_VIEW_OWN,
            LeadPermissions::LISTS_VIEW_OTHER,
            \$list->getCreatedBy()
        )
        ) {
            return \$this->accessDenied();
        }

        \$dateRangeValues              = \$request->query->all()[\x27daterange\x27] ?? \$request->request->all()[\x27daterange\x27] ?? [];
        \$action                       = \$this->generateUrl(\x27mautic_segment_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$objectId]);
        \$dateRangeForm                = \$this->formFactory->create(DateRangeType::class, \$dateRangeValues, [\x27action\x27 => \$action]);
        \$segmentContactsLineChartData = \$listModel->getSegmentContactsLineChartData(
            null,
            new \\DateTime(\$dateRangeForm->get(\x27date_from\x27)->getData()),
            new \\DateTime(\$dateRangeForm->get(\x27date_to\x27)->getData()),
            null,
            [
                \x27leadlist_id\x27 => [
                    \x27value\x27            => \$objectId,
                    \x27list_column_name\x27 => \x27t.lead_id\x27,
                ],
                \x27t.leadlist_id\x27 => \$objectId,
            ]
        );

        \$permissions = [LeadPermissions::LISTS_CREATE, LeadPermissions::LISTS_VIEW_OWN, LeadPermissions::LISTS_VIEW_OTHER, LeadPermissions::LISTS_EDIT_OWN, LeadPermissions::LISTS_EDIT_OTHER, LeadPermissions::LISTS_DELETE_OWN, LeadPermissions::LISTS_DELETE_OTHER];

        // Audit Log
        \$logs = \$auditLogModel->getLogForObject(\x27segment\x27, \$list->getId(), \$list->getDateAdded());

        return \$this->delegateView([
            \x27returnUrl\x27      => \$this->generateUrl(\x27mautic_segment_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$list->getId()]),
            \x27viewParameters\x27 => [
                \x27logs\x27               => \$logs,
                \x27usageStats\x27         => \$segmentDependencies->getChannelsIds(\$list->getId()),
                \x27campaignStats\x27      => \$segmentCampaignShare->getCampaignList(\$list->getId()),
                \x27stats\x27              => \$segmentContactsLineChartData,
                \x27list\x27               => \$list,
                \x27segmentCount\x27       => \$listModel->getRepository()->getLeadCount(\$list->getId()),
                \x27activeSegmentCount\x27 => \$listModel->getActiveSegmentContactCount(\$list->getId()),
                \x27permissions\x27        => \$this->security->isGranted(\$permissions, \x27RETURN_ARRAY\x27),
                \x27security\x27           => \$this->security,
                \x27dateRangeForm\x27      => \$dateRangeForm->createView(),
                \x27events\x27             => [
                    \x27filters\x27 => \$filters,
                    \x27types\x27   => [
                        \x27manually_added\x27   => \$this->translator->trans(\x27mautic.segment.contact.manually.added\x27),
                        \x27manually_removed\x27 => \$this->translator->trans(\x27mautic.segment.contact.manually.removed\x27),
                        \x27filter_added\x27     => \$this->translator->trans(\x27mautic.segment.contact.filter.added\x27),
                    ],
                ],
            ],
            \x27contentTemplate\x27 => \x27@MauticLead/List/details.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_segment_index\x27,
                \x27mauticContent\x27 => \x27list\x27,
            ],
        ]);
    }

    /**
     * Get the permission base from the model.
     */
    protected function getPermissionBase(): string
    {
        return \$this->getModel(\x27lead.list\x27)->getPermissionBase();
    }

    /**
     * Get List Model.
     */
    protected function getListModel(): ListModel
    {
        /** @var ListModel \$model */
        \$model = \$this->getModel(\x27lead.list\x27);

        return \$model;
    }

    protected function getModelName(): string
    {
        return \x27lead.list\x27;
    }

    protected function getIndexItems(\$start, \$limit, \$filter, \$orderBy, \$orderByDir, array \$args = []): array
    {
        \$request        = \$this->getCurrentRequest();
        \$session        = \$request->getSession();
        \$currentFilters = \$session->get(\x27mautic.lead.list.list_filters\x27, []);
        \$updatedFilters = \$request->get(\x27filters\x27, false);

        \$sourceLists = \$this->getListModel()->getSourceLists();
        \$listFilters = [
            \x27filters\x27 => [
                \x27placeholder\x27 => \$this->translator->trans(\x27mautic.lead.list.filter.placeholder\x27),
                \x27multiple\x27    => true,
                \x27groups\x27      => [
                    \x27mautic.lead.list.source.segment.category\x27 => [
                        \x27options\x27 => \$sourceLists[\x27categories\x27],
                        \x27prefix\x27  => \x27category\x27,
                    ],
                ],
            ],
        ];

        if (\$updatedFilters) {
            // Filters have been updated

            // Parse the selected values
            \$newFilters     = [];
            \$updatedFilters = json_decode(\$updatedFilters, true);

            if (\$updatedFilters) {
                foreach (\$updatedFilters as \$updatedFilter) {
                    [\$clmn, \$fltr] = explode(\x27:\x27, \$updatedFilter);

                    \$newFilters[\$clmn][] = \$fltr;
                }

                \$currentFilters = \$newFilters;
            } else {
                \$currentFilters = [];
            }
        }
        \$session->set(\x27mautic.lead.list.list_filters\x27, \$currentFilters);

        \$joinCategories = false;
        if (!empty(\$currentFilters)) {
            \$catIds = [];
            foreach (\$currentFilters as \$type => \$typeFilters) {
                \$listFilters[\x27filters\x27][\x27groups\x27][\x27mautic.lead.list.source.segment.\x27.\$type][\x27values\x27] = \$typeFilters;

                foreach (\$typeFilters as \$fltr) {
                    if (\x27category\x27 == \$type) {
                        \$catIds[] = (int) \$fltr;
                    } // else for other group filters
                }
            }

            if (!empty(\$catIds)) {
                \$joinCategories    = true;
                \$filter[\x27force\x27][] = [\x27column\x27 => \x27cat.id\x27, \x27expr\x27 => \x27in\x27, \x27value\x27 => \$catIds];
            }
        }

        // Store for customizeViewArguments
        \$this->listFilters = \$listFilters;

        return parent::getIndexItems(
            \$start,
            \$limit,
            \$filter,
            \$orderBy,
            \$orderByDir,
            [
                \x27joinCategories\x27 => \$joinCategories,
            ]
        );
    }

    public function getViewArguments(array \$args, \$action): array
    {
        switch (\$action) {
            case \x27index\x27:
                \$args[\x27viewParameters\x27][\x27filters\x27] = \$this->listFilters;
                break;
        }

        return \$args;
    }

    /**
     * @param int \$objectId
     * @param int \$page
     *
     * @return JsonResponse|RedirectResponse|Response
     */
    public function contactsAction(Request \$request, PageHelperFactoryInterface \$pageHelperFactory, \$objectId, \$page = 1)
    {
        \$session = \$request->getSession();
        \\assert(\$session instanceof SessionInterface);
        \$session->set(\x27mautic.segment.contact.page\x27, \$page);

        \$manuallyRemoved = 0;
        \$listFilters     = [\x27manually_removed\x27 => \$manuallyRemoved];
        if (\x27POST\x27 === \$request->getMethod() && \$request->request->has(\x27includeEvents\x27)) {
            \$filters = [
                \x27includeEvents\x27 => InputHelper::clean(\$request->query->all()[\x27includeEvents\x27] ?? \$request->request->all()[\x27includeEvents\x27] ?? []),
            ];
            \$request->getSession()->set(\x27mautic.segment.filters\x27, \$filters);
        } else {
            \$filters = [];
        }

        if (!empty(\$filters)) {
            if (isset(\$filters[\x27includeEvents\x27]) && in_array(\x27manually_added\x27, \$filters[\x27includeEvents\x27])) {
                \$listFilters = array_merge(\$listFilters, [\x27manually_added\x27 => 1]);
            }
            if (isset(\$filters[\x27includeEvents\x27]) && in_array(\x27manually_removed\x27, \$filters[\x27includeEvents\x27])) {
                \$listFilters = array_merge(\$listFilters, [\x27manually_removed\x27 => 1]);
            }
            if (isset(\$filters[\x27includeEvents\x27]) && in_array(\x27filter_added\x27, \$filters[\x27includeEvents\x27])) {
                \$listFilters = array_merge(\$listFilters, [\x27manually_added\x27 => 0]);
            }
        }

        return \$this->generateContactsGrid(
            \$request,
            \$pageHelperFactory,
            \$objectId,
            \$page,
            LeadPermissions::LISTS_VIEW,
            \x27segment\x27,
            \x27lead_lists_leads\x27,
            null,
            \x27leadlist_id\x27,
            \$listFilters
        );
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
        return "@bundles/LeadBundle/Controller/ListController.php";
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
        return new Source("", "@bundles/LeadBundle/Controller/ListController.php", "/var/www/html/mautic/app/bundles/LeadBundle/Controller/ListController.php");
    }
}
