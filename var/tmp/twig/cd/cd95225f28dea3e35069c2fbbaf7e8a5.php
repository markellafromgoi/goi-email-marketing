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

/* @bundles/PageBundle/Controller/PageController.php */
class __TwigTemplate_6d089ea297c4479da0080917654c3db2 extends Template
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

namespace Mautic\\PageBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\FormController;
use Mautic\\CoreBundle\\Controller\\FormErrorMessagesTrait;
use Mautic\\CoreBundle\\Event\\DetermineWinnerEvent;
use Mautic\\CoreBundle\\Factory\\PageHelperFactoryInterface;
use Mautic\\CoreBundle\\Form\\Type\\ContentPreviewSettingsType;
use Mautic\\CoreBundle\\Form\\Type\\DateRangeType;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\ThemeHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\CoreBundle\\Twig\\Helper\\AssetsHelper;
use Mautic\\FormBundle\\Model\\SubmissionModel;
use Mautic\\PageBundle\\Entity\\Page;
use Mautic\\PageBundle\\Event\\PageEditSubmitEvent;
use Mautic\\PageBundle\\Exception\\InvalidRenderedHtmlException;
use Mautic\\PageBundle\\Helper\\PageConfig;
use Mautic\\PageBundle\\Model\\PageModel;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Component\\Routing\\RouterInterface;

class PageController extends FormController
{
    use FormErrorMessagesTrait;

    /**
     * @param int \$page
     *
     * @return JsonResponse|Response
     */
    public function indexAction(Request \$request, PageConfig \$pageConfig, PageHelperFactoryInterface \$pageHelperFactory, PageModel \$model, \$page = 1)
    {
        // set some permissions
        \$permissions = \$this->security->isGranted([
            \x27page:pages:viewown\x27,
            \x27page:pages:viewother\x27,
            \x27page:pages:create\x27,
            \x27page:pages:editown\x27,
            \x27page:pages:editother\x27,
            \x27page:pages:deleteown\x27,
            \x27page:pages:deleteother\x27,
            \x27page:pages:publishown\x27,
            \x27page:pages:publishother\x27,
            \x27page:preference_center:viewown\x27,
            \x27page:preference_center:viewother\x27,
        ], \x27RETURN_ARRAY\x27);

        if (!\$permissions[\x27page:pages:viewown\x27] && !\$permissions[\x27page:pages:viewother\x27]) {
            return \$this->accessDenied();
        }

        \$this->setListFilters();

        \$pageHelper = \$pageHelperFactory->make(\x27mautic.page\x27, \$page);

        \$limit  = \$pageHelper->getLimit();
        \$start  = \$pageHelper->getStart();
        \$search = \$request->get(\x27search\x27, \$request->getSession()->get(\x27mautic.page.filter\x27, \x27\x27));
        \$filter = [\x27string\x27 => \$search, \x27force\x27 => []];

        \$request->getSession()->set(\x27mautic.page.filter\x27, \$search);

        if (!\$permissions[\x27page:pages:viewother\x27]) {
            \$filter[\x27force\x27][] = [\x27column\x27 => \x27p.createdBy\x27, \x27expr\x27 => \x27eq\x27, \x27value\x27 => \$this->user->getId()];
        }

        if (!\$permissions[\x27page:preference_center:viewown\x27] && !\$permissions[\x27page:preference_center:viewother\x27]) {
            \$filter[\x27where\x27][] = [
                \x27expr\x27 => \x27orX\x27,
                \x27val\x27  => [
                    [\x27column\x27 => \x27p.isPreferenceCenter\x27, \x27expr\x27 => \x27isNull\x27],
                    [\x27column\x27 => \x27p.isPreferenceCenter\x27, \x27expr\x27 => \x27eq\x27, \x27value\x27 => 0],
                ],
            ];
        } elseif (!\$permissions[\x27page:preference_center:viewother\x27]) {
            \$filter[\x27where\x27][] = [
                \x27expr\x27 => \x27orX\x27,
                \x27val\x27  => [
                    [
                        \x27expr\x27 => \x27orX\x27,
                        \x27val\x27  => [
                            [\x27column\x27 => \x27p.isPreferenceCenter\x27, \x27expr\x27 => \x27isNull\x27],
                            [\x27column\x27 => \x27p.isPreferenceCenter\x27, \x27expr\x27 => \x27eq\x27, \x27value\x27 => 0],
                        ],
                    ],
                    [
                        \x27expr\x27 => \x27andX\x27,
                        \x27val\x27  => [
                            [\x27column\x27 => \x27p.isPreferenceCenter\x27, \x27expr\x27 => \x27eq\x27, \x27value\x27 => 1],
                            [\x27column\x27 => \x27p.createdBy\x27, \x27expr\x27 => \x27eq\x27, \x27value\x27 => \$this->user->getId()],
                        ],
                    ],
                ],
            ];
        }

        \$translator = \$this->translator;

        // do not list variants in the main list
        \$filter[\x27force\x27][] = [\x27column\x27 => \x27p.variantParent\x27, \x27expr\x27 => \x27isNull\x27];

        \$langSearchCommand = \$translator->trans(\x27mautic.core.searchcommand.lang\x27);
        if (!str_contains(\$search, \"{\$langSearchCommand}:\")) {
            \$filter[\x27force\x27][] = [\x27column\x27 => \x27p.translationParent\x27, \x27expr\x27 => \x27isNull\x27];
        }

        \$orderBy    = \$request->getSession()->get(\x27mautic.page.orderby\x27, \x27p.dateModified\x27);
        \$orderByDir = \$request->getSession()->get(\x27mautic.page.orderbydir\x27, \$this->getDefaultOrderDirection());
        \$pages      = \$model->getEntities(
            [
                \x27start\x27           => \$start,
                \x27limit\x27           => \$limit,
                \x27filter\x27          => \$filter,
                \x27orderBy\x27         => \$orderBy,
                \x27orderByDir\x27      => \$orderByDir,
                \x27submissionCount\x27 => true,
            ]
        );

        \$count = count(\$pages);
        if (\$count && \$count < (\$start + 1)) {
            \$lastPage  = \$pageHelper->countPage(\$count);
            \$returnUrl = \$this->generateUrl(\x27mautic_page_index\x27, [\x27page\x27 => \$lastPage]);
            \$pageHelper->rememberPage(\$lastPage);

            return \$this->postActionRedirect([
                \x27returnUrl\x27       => \$returnUrl,
                \x27viewParameters\x27  => [\x27page\x27 => \$lastPage],
                \x27contentTemplate\x27 => \x27Mautic\\PageBundle\\Controller\\PageController::indexAction\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_page_index\x27,
                    \x27mauticContent\x27 => \x27page\x27,
                ],
            ]);
        }

        \$pageHelper->rememberPage(\$page);

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27searchValue\x27 => \$search,
                \x27items\x27       => \$pages,
                \x27categories\x27  => \$model->getLookupResults(\x27category\x27, \x27\x27, 0),
                \x27page\x27        => \$page,
                \x27limit\x27       => \$limit,
                \x27permissions\x27 => \$permissions,
                \x27model\x27       => \$model,
                \x27tmpl\x27        => \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27,
                \x27security\x27    => \$this->security,
                \x27pageConfig\x27  => \$pageConfig,
            ],
            \x27contentTemplate\x27 => \x27@MauticPage/Page/list.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_page_index\x27,
                \x27mauticContent\x27 => \x27page\x27,
                \x27route\x27         => \$this->generateUrl(\x27mautic_page_index\x27, [\x27page\x27 => \$page]),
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
    public function viewAction(Request \$request, PageConfig \$pageConfig, PageModel \$model, AuditLogModel \$auditLogModel, \$objectId)
    {
        // set some permissions
        \$activePage = \$model->getEntity(\$objectId);
        // set the page we came from
        \$page = \$request->getSession()->get(\x27mautic.page.page\x27, 1);

        if (null === \$activePage) {
            // set the return URL
            \$returnUrl = \$this->generateUrl(\x27mautic_page_index\x27, [\x27page\x27 => \$page]);

            return \$this->postActionRedirect([
                \x27returnUrl\x27       => \$returnUrl,
                \x27viewParameters\x27  => [\x27page\x27 => \$page],
                \x27contentTemplate\x27 => \x27Mautic\\PageBundle\\Controller\\PageController::indexAction\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_page_index\x27,
                    \x27mauticContent\x27 => \x27page\x27,
                ],
                \x27flashes\x27 => [
                    [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.page.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ],
                ],
            ]);
        } elseif (!\$this->security->hasEntityAccess(
            \x27page:pages:viewown\x27, \x27page:pages:viewother\x27, \$activePage->getCreatedBy()
        )
            || (\$activePage->getIsPreferenceCenter()
            && !\$this->security->hasEntityAccess(
                \x27page:preference_center:viewown\x27, \x27page:preference_center:viewother\x27, \$activePage->getCreatedBy()
            ))) {
            return \$this->accessDenied();
        }

        // get A/B test information
        [\$parent, \$children]     = \$activePage->getVariants();
        \$properties              = [];
        \$variantError            = false;
        \$weight                  = 0;
        if (count(\$children)) {
            foreach (\$children as \$c) {
                \$variantSettings = \$c->getVariantSettings();

                if (is_array(\$variantSettings) && isset(\$variantSettings[\x27winnerCriteria\x27])) {
                    if (\$c->isPublished()) {
                        if (!isset(\$lastCriteria)) {
                            \$lastCriteria = \$variantSettings[\x27winnerCriteria\x27];
                        }

                        // make sure all the variants are configured with the same criteria
                        if (\$lastCriteria != \$variantSettings[\x27winnerCriteria\x27]) {
                            \$variantError = true;
                        }

                        \$weight += \$variantSettings[\x27weight\x27];
                    }
                } else {
                    \$variantSettings[\x27winnerCriteria\x27] = \x27\x27;
                    \$variantSettings[\x27weight\x27]         = 0;
                }

                \$properties[\$c->getId()] = \$variantSettings;
            }

            \$properties[\$parent->getId()][\x27weight\x27]         = 100 - \$weight;
            \$properties[\$parent->getId()][\x27winnerCriteria\x27] = \x27\x27;
        }

        \$abTestResults = [];
        \$criteria      = \$model->getBuilderComponents(\$activePage, \x27abTestWinnerCriteria\x27);
        if (!empty(\$lastCriteria) && empty(\$variantError)) {
            // there is a criteria to compare the pages against so let\x27s shoot the page over to the criteria function to do its thing
            if (isset(\$criteria[\x27criteria\x27][\$lastCriteria])) {
                \$testSettings = \$criteria[\x27criteria\x27][\$lastCriteria];

                \$args = [
                    \x27page\x27       => \$activePage,
                    \x27parent\x27     => \$parent,
                    \x27children\x27   => \$children,
                    \x27properties\x27 => \$properties,
                ];

                \$event = new DetermineWinnerEvent(\$args);
                \$this->dispatcher->dispatch(
                    \$event,
                    \$testSettings[\x27event\x27]
                );

                \$abTestResults = \$event->getAbTestResults();
            }
        }

        // Init the date range filter form
        \$dateRangeValues = \$request->query->all()[\x27daterange\x27] ?? \$request->request->all()[\x27daterange\x27] ?? [];
        \$action          = \$this->generateUrl(\x27mautic_page_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$objectId]);
        \$dateRangeForm   = \$this->formFactory->create(DateRangeType::class, \$dateRangeValues, [\x27action\x27 => \$action]);

        \$logs = \$auditLogModel->getLogForObject(\x27page\x27, \$activePage->getId(), \$activePage->getDateAdded());

        \$pageviews = \$model->getHitsLineChartData(
            null,
            new \\DateTime(\$dateRangeForm->get(\x27date_from\x27)->getData()),
            new \\DateTime(\$dateRangeForm->get(\x27date_to\x27)->getData()),
            null,
            [\x27page_id\x27 => \$activePage->getId(), \x27flag\x27 => \x27total_and_unique\x27]
        );

        // get related translations
        [\$translationParent, \$translationChildren] = \$activePage->getTranslations();
        \$draftPreviewUrl                           = null;
        if (\$pageConfig->isDraftEnabled() && \$activePage->hasDraft()) {
            \$draftPreviewUrl = \$this->generateUrl(
                \x27mautic_page_preview\x27,
                [
                    \x27id\x27         => \$activePage->getId(),
                    \x27objectType\x27 => \x27draft\x27,
                ],
            );
        }

        \$variants = [
            \x27parent\x27             => \$parent,
            \x27children\x27           => \$children,
            \x27properties\x27         => \$properties,
            \x27criteria\x27           => \$criteria[\x27criteria\x27],
        ];

        \$translations = [
            \x27parent\x27   => \$translationParent,
            \x27children\x27 => \$translationChildren,
        ];

        return \$this->delegateView([
            \x27returnUrl\x27 => \$this->generateUrl(\x27mautic_page_action\x27, [
                \x27objectAction\x27 => \x27view\x27,
                \x27objectId\x27     => \$activePage->getId(), ]
            ),
            \x27viewParameters\x27 => [
                \x27activePage\x27   => \$activePage,
                \x27variants\x27     => \$variants,
                \x27translations\x27 => \$translations,
                \x27permissions\x27  => \$this->security->isGranted([
                    \x27page:pages:viewown\x27,
                    \x27page:pages:viewother\x27,
                    \x27page:pages:create\x27,
                    \x27page:pages:editown\x27,
                    \x27page:pages:editother\x27,
                    \x27page:pages:deleteown\x27,
                    \x27page:pages:deleteother\x27,
                    \x27page:pages:publishown\x27,
                    \x27page:pages:publishother\x27,
                    \x27page:preference_center:viewown\x27,
                    \x27page:preference_center:viewother\x27,
                ], \x27RETURN_ARRAY\x27),
                \x27stats\x27 => [
                    \x27pageviews\x27 => \$pageviews,
                    \x27hits\x27      => [
                        \x27total\x27  => \$activePage->getHits(),
                        \x27unique\x27 => \$activePage->getUniqueHits(),
                    ],
                ],
                \x27abTestResults\x27   => \$abTestResults,
                \x27security\x27        => \$this->security,
                \x27pageUrl\x27         => \$model->generateUrl(\$activePage),
                \x27draftPreviewUrl\x27 => \$draftPreviewUrl,
                \x27previewUrl\x27      => \$this->generateUrl(\x27mautic_page_preview\x27, [\x27id\x27 => \$objectId], UrlGeneratorInterface::ABSOLUTE_URL),
                \x27logs\x27            => \$logs,
                \x27dateRangeForm\x27   => \$dateRangeForm->createView(), \x27previewSettingsForm\x27 => \$this->createForm(
                    ContentPreviewSettingsType::class,
                    null,
                    [
                        \x27type\x27         => ContentPreviewSettingsType::TYPE_PAGE,
                        \x27objectId\x27     => \$activePage->getId(),
                        \x27variants\x27     => \$variants,
                        \x27translations\x27 => \$translations,
                    ]
                )->createView(),
            ],
            \x27contentTemplate\x27 => \x27@MauticPage/Page/details.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_page_index\x27,
                \x27mauticContent\x27 => \x27page\x27,
            ],
        ]);
    }

    /**
     * Generates new form and processes post data.
     *
     * @param Page|null \$entity
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function newAction(Request \$request, PageConfig \$pageConfig, AssetsHelper \$assetsHelper, Translator \$translator, RouterInterface \$routerHelper, CoreParametersHelper \$coreParametersHelper, ThemeHelper \$themeHelper, PageModel \$model, \$entity = null)
    {
        if (!\$entity instanceof Page) {
            \$entity = \$model->getEntity();
        }

        \$method  = \$request->getMethod();
        \$session = \$request->getSession();
        if (!\$this->security->isGranted(\x27page:pages:create\x27)) {
            return \$this->accessDenied();
        }

        // set the page we came from
        \$page   = \$session->get(\x27mautic.page.page\x27, 1);
        \$action = \$this->generateUrl(\x27mautic_page_action\x27, [\x27objectAction\x27 => \x27new\x27]);

        // create the form
        \$form = \$model->createForm(\$entity, \$this->formFactory, \$action);

        // /Check for a submitted form and process it
        if (\x27POST\x27 == \$method) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$content = \$entity->getCustomHtml();
                    \$entity->setCustomHtml(\$content);
                    \$entity->setDateModified(new \\DateTime());

                    try {
                        // form is valid so process the data
                        \$model->saveEntity(\$entity);

                        \$this->addFlashMessage(\x27mautic.core.notice.created\x27, [
                            \x27%name%\x27      => \$entity->getTitle(),
                            \x27%menu_link%\x27 => \x27mautic_page_index\x27,
                            \x27%url%\x27       => \$this->generateUrl(\x27mautic_page_action\x27, [
                                \x27objectAction\x27 => \x27edit\x27,
                                \x27objectId\x27     => \$entity->getId(),
                            ]),
                        ]);

                        if (\$this->isButtonClicked(\$form, \x27save\x27)) {
                            \$viewParameters = [
                                \x27objectAction\x27 => \x27view\x27,
                                \x27objectId\x27     => \$entity->getId(),
                            ];
                            \$returnUrl = \$this->generateUrl(\x27mautic_page_action\x27, \$viewParameters);
                            \$template  = \x27Mautic\\PageBundle\\Controller\\PageController::viewAction\x27;
                        } else {
                            // return edit view so that all the session stuff is loaded
                            return \$this->editAction(\$request, \$pageConfig, \$model, \$themeHelper, \$entity->getId(), true);
                        }
                    } catch (InvalidRenderedHtmlException \$e) {
                        \$valid = false;
                        \$this->addFlash(\x27error\x27, \$e->getMessage());
                    }
                }
            } else {
                \$viewParameters = [\x27page\x27 => \$page];
                \$returnUrl      = \$this->generateUrl(\x27mautic_page_index\x27, \$viewParameters);
                \$template       = \x27Mautic\\PageBundle\\Controller\\PageController::indexAction\x27;
                // clear any modified content
                \$session->remove(\x27mautic.pagebuilder.\x27.\$entity->getSessionId().\x27.content\x27);
            }

            if (\$cancelled || (\$valid && \$this->isButtonClicked(\$form, \x27save\x27))) {
                return \$this->postActionRedirect([
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => \$viewParameters,
                    \x27contentTemplate\x27 => \$template,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27mautic_page_index\x27,
                        \x27mauticContent\x27 => \x27page\x27,
                    ],
                ]);
            }
        }

        // set some permissions
        \$permissions = \$this->security->isGranted(
            [
                \x27page:preference_center:editown\x27,
                \x27page:preference_center:editother\x27,
            ],
            \x27RETURN_ARRAY\x27
        );

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27form\x27          => \$form->createView(),
                \x27isVariant\x27     => \$entity->isVariant(true),
                \x27tokens\x27        => \$model->getBuilderComponents(\$entity, \x27tokens\x27),
                \x27activePage\x27    => \$entity,
                \x27themes\x27        => \$themeHelper->getInstalledThemes(\x27page\x27, true),
                \x27permissions\x27   => \$permissions,
            ],
            \x27contentTemplate\x27 => \x27@MauticPage/Page/form.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_page_index\x27,
                \x27mauticContent\x27 => \x27page\x27,
                \x27route\x27         => \$this->generateUrl(\x27mautic_page_action\x27, [
                    \x27objectAction\x27 => \x27new\x27,
                ]),
                \x27validationError\x27 => \$this->getFormErrorForBuilder(\$form),
            ],
        ]);
    }

    /**
     * Generates edit form and processes post data.
     *
     * @return JsonResponse|Response
     */
    public function editAction(
        Request \$request,
        PageConfig \$pageConfig,
        PageModel \$model,
        ThemeHelper \$themeHelper,
        int \$objectId,
        bool \$ignorePost = false,
    ) {
        \$entity     = \$model->getEntity(\$objectId);
        \$session    = \$request->getSession();
        \$page       = \$request->getSession()->get(\x27mautic.page.page\x27, 1);

        // set the return URL
        \$returnUrl = \$this->generateUrl(\x27mautic_page_index\x27, [\x27page\x27 => \$page]);

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\PageBundle\\Controller\\PageController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27mautic_page_index\x27,
                \x27mauticContent\x27 => \x27page\x27,
            ],
        ];

        // not found
        if (null === \$entity) {
            return \$this->postActionRedirect(
                array_merge(\$postActionVars, [
                    \x27flashes\x27 => [
                        [
                            \x27type\x27    => \x27error\x27,
                            \x27msg\x27     => \x27mautic.page.error.notfound\x27,
                            \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                        ],
                    ],
                ])
            );
        } elseif (!\$this->security->hasEntityAccess(
            \x27page:pages:viewown\x27, \x27page:pages:viewother\x27, \$entity->getCreatedBy()
        )
            || (\$entity->getIsPreferenceCenter() && !\$this->security->hasEntityAccess(
                \x27page:preference_center:viewown\x27, \x27page:preference_center:viewother\x27, \$entity->getCreatedBy()
            ))) {
            return \$this->accessDenied();
        } elseif (\$model->isLocked(\$entity)) {
            // deny access if the entity is locked
            return \$this->isLocked(\$postActionVars, \$entity, \x27page.page\x27);
        }

        // Create the form
        \$action = \$this->generateUrl(\x27mautic_page_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]);
        \$form   = \$model->createForm(\$entity, \$this->formFactory, \$action);
        \$this->setOptimisticLockVersion(\$entity, \$form);
        \$existingPage = clone \$entity;
        \$this->restoreNullifiedFieldsDuringClone(\$existingPage, \$entity);
        // /Check for a submitted form and process it
        if (!\$ignorePost && \x27POST\x27 == \$request->getMethod()) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = (\$this->isFormValid(\$form) && \$this->checkOptimisticLockVersion(\$entity, \$form, false))) {
                    \$content = \$entity->getCustomHtml();
                    \$entity->setCustomHtml(\$content);

                    try {
                        // form is valid so process the data
                        \$model->saveEntity(\$entity, \$this->isButtonClicked(\$form, \x27save\x27));

                        if (\$pageConfig->isDraftEnabled() && !empty(\$entity->getId())) {
                            \$this->dispatcher->dispatch(new PageEditSubmitEvent(
                                \$existingPage,
                                \$entity,
                                \$this->isButtonClicked(\$form, \x27save\x27),
                                \$this->isButtonClicked(\$form, \x27apply\x27),
                                \$this->isButtonClicked(\$form, \x27save_draft\x27),
                                \$this->isButtonClicked(\$form, \x27apply_draft\x27),
                                \$this->isButtonClicked(\$form, \x27discard_draft\x27),
                            ));
                        }

                        \$this->addFlashMessage(\x27mautic.core.notice.updated\x27, [
                            \x27%name%\x27      => \$entity->getTitle(),
                            \x27%menu_link%\x27 => \x27mautic_page_index\x27,
                            \x27%url%\x27       => \$this->generateUrl(\x27mautic_page_action\x27, [
                                \x27objectAction\x27 => \x27edit\x27,
                                \x27objectId\x27     => \$entity->getId(),
                            ]),
                        ]);
                    } catch (InvalidRenderedHtmlException \$e) {
                        \$valid = false;
                        \$this->addFlash(\x27error\x27, \$e->getMessage());
                    }
                }
            } else {
                // clear any modified content
                \$session->remove(\x27mautic.pagebuilder.\x27.\$objectId.\x27.content\x27);
                // unlock the entity
                \$model->unlockEntity(\$entity);
            }

            if (\$cancelled || (\$valid && \$this->isAnyOfButtonsClicked(\$form, [\x27save\x27, \x27save_draft\x27, \x27apply_draft\x27, \x27discard_draft\x27]))) {
                \$viewParameters = [
                    \x27objectAction\x27 => \x27view\x27,
                    \x27objectId\x27     => \$entity->getId(),
                ];

                return \$this->postActionRedirect(
                    array_merge(\$postActionVars, [
                        \x27returnUrl\x27       => \$this->generateUrl(\x27mautic_page_action\x27, \$viewParameters),
                        \x27viewParameters\x27  => \$viewParameters,
                        \x27contentTemplate\x27 => \x27Mautic\\PageBundle\\Controller\\PageController::viewAction\x27,
                    ])
                );
            } elseif (\$valid) {
                // Rebuild the form in the case apply is clicked so that DEC content is properly populated if all were removed
                \$form = \$model->createForm(\$entity, \$this->formFactory, \$action);
                \$this->setOptimisticLockVersion(\$entity, \$form);
            }
        } else {
            // lock the entity
            \$model->lockEntity(\$entity);

            // clear any modified content
            \$session->remove(\x27mautic.pagebuilder.\x27.\$objectId.\x27.content\x27);

            // set the lookup values
            \$parent = \$entity->getTranslationParent();
            if (\$parent instanceof Page && isset(\$form[\x27translationParent_lookup\x27])) {
                \$form->get(\x27translationParent_lookup\x27)->setData(\$parent->getTitle());
            }

            // Set to view content
            \$template = \$entity->getTemplate();
            if (empty(\$template)) {
                \$content = \$entity->getCustomHtml();
                \$form[\x27customHtml\x27]->setData(\$content);
            }
        }

        \$draftEnabled    = \$pageConfig->isDraftEnabled() && !empty(\$entity->getId());
        \$draftPreviewUrl = null;
        if (\$draftEnabled && \$entity->hasDraft()) {
            \$draftPreviewUrl = \$this->generateUrl(
                \x27mautic_page_preview\x27,
                [\x27id\x27             => \$entity->getId(),
                    \x27objectType\x27  => \x27draft\x27,
                ],
            );
        }

        \$route = \$this->generateUrl(\x27mautic_page_action\x27, [
            \x27objectAction\x27 => \x27edit\x27,
            \x27objectId\x27     => \$entity->getId(),
        ]);
        \$error = \$this->getFormErrorForBuilder(\$form);
        \$data  = [\x27version\x27 => \$error ? \$form[\x27version\x27]->getData() : \$entity->getVersion()];

        if (\$optimizedResponse = \$this->returnOptimizedResponse(\$request, \$form, \x27#mautic_page_index\x27, \x27page\x27, \$route, \$data)) {
            return \$optimizedResponse;
        }

        return \$this->delegateView([
            \x27viewParameters\x27 => [
                \x27form\x27            => \$form->createView(),
                \x27isVariant\x27       => \$entity->isVariant(true),
                \x27tokens\x27          => \$model->getBuilderComponents(\$entity, \x27tokens\x27),
                \x27activePage\x27      => \$entity,
                \x27themes\x27          => \$themeHelper->getInstalledThemes(\x27page\x27, true),
                \x27previewUrl\x27      => \$this->generateUrl(\x27mautic_page_preview\x27, [\x27id\x27 => \$objectId]),
                \x27draftPreviewUrl\x27 => \$draftPreviewUrl,
                \x27permissions\x27     => \$this->security->isGranted(
                    [
                        \x27page:preference_center:editown\x27,
                        \x27page:preference_center:editother\x27,
                    ],
                    \x27RETURN_ARRAY\x27
                ),
                \x27security\x27      => \$this->security,
            ],
            \x27contentTemplate\x27 => \x27@MauticPage/Page/form.html.twig\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_page_index\x27,
                \x27mauticContent\x27 => \x27page\x27,
                \x27route\x27         => \$this->generateUrl(\x27mautic_page_action\x27, [
                    \x27objectAction\x27 => \x27edit\x27,
                    \x27objectId\x27     => \$entity->getId(),
                ]),
                \x27validationError\x27 => \$error,
            ],
        ]);
    }

    /**
     * Clone an entity.
     *
     * @param int \$objectId
     *
     * @return JsonResponse|Response
     */
    public function cloneAction(Request \$request, PageConfig \$pageConfig, AssetsHelper \$assetsHelper, Translator \$translator, RouterInterface \$routerHelper, CoreParametersHelper \$coreParametersHelper, ThemeHelper \$themeHelper, PageModel \$model, \$objectId)
    {
        \$entity = \$model->getEntity(\$objectId);

        if (null != \$entity) {
            if (!\$this->security->isGranted(\x27page:pages:create\x27)
                || !\$this->security->hasEntityAccess(
                    \x27page:pages:viewown\x27, \x27page:pages:viewother\x27, \$entity->getCreatedBy()
                )
            ) {
                return \$this->accessDenied();
            }

            \$entity = clone \$entity;
            \$entity->setHits(0);
            \$entity->setUniqueHits(0);
            \$entity->setRevision(0);
            \$entity->setVariantStartDate(null);
            \$entity->setVariantHits(0);
            \$entity->setIsPublished(false);

            \$session     = \$request->getSession();
            \$contentName = \x27mautic.pagebuilder.\x27.\$entity->getSessionId().\x27.content\x27;

            \$session->set(\$contentName, \$entity->getCustomHtml());
        }

        return \$this->newAction(\$request, \$pageConfig, \$assetsHelper, \$translator, \$routerHelper, \$coreParametersHelper, \$themeHelper, \$model, \$entity);
    }

    /**
     * Deletes the entity.
     *
     * @return Response
     */
    public function deleteAction(Request \$request, PageModel \$model, \$objectId)
    {
        \$page      = \$request->getSession()->get(\x27mautic.page.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_page_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\PageBundle\\Controller\\PageController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27mautic_page_index\x27,
                \x27mauticContent\x27 => \x27page\x27,
            ],
        ];

        if (\x27POST\x27 === \$request->getMethod()) {
            \$entity = \$model->getEntity(\$objectId);

            if (null === \$entity) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.page.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                ];
            } elseif (!\$this->security->hasEntityAccess(
                \x27page:pages:deleteown\x27,
                \x27page:pages:deleteother\x27,
                \$entity->getCreatedBy()
            )) {
                return \$this->accessDenied();
            } elseif (\$model->isLocked(\$entity)) {
                return \$this->isLocked(\$postActionVars, \$entity, \x27page.page\x27);
            }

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
    public function batchDeleteAction(Request \$request): Response
    {
        \$page      = \$request->getSession()->get(\x27mautic.page.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_page_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\PageBundle\\Controller\\PageController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27mautic_page_index\x27,
                \x27mauticContent\x27 => \x27page\x27,
            ],
        ];

        if (\x27POST\x27 == \$request->getMethod()) {
            /** @var PageModel \$model */
            \$model     = \$this->getModel(\x27page\x27);
            \$ids       = json_decode(\$request->query->get(\x27ids\x27, \x27{}\x27));
            \$deleteIds = [];

            // Loop over the IDs to perform access checks pre-delete
            foreach (\$ids as \$objectId) {
                \$entity = \$model->getEntity(\$objectId);

                if (null === \$entity) {
                    \$flashes[] = [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.page.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ];
                } elseif (!\$this->security->hasEntityAccess(
                    \x27page:pages:deleteown\x27, \x27page:pages:deleteother\x27, \$entity->getCreatedBy()
                )) {
                    \$flashes[] = \$this->accessDenied(true);
                } elseif (\$model->isLocked(\$entity)) {
                    \$flashes[] = \$this->isLocked(\$postActionVars, \$entity, \x27page\x27, true);
                } else {
                    \$deleteIds[] = \$objectId;
                }
            }

            // Delete everything we are able to
            if (!empty(\$deleteIds)) {
                \$entities = \$model->deleteEntities(\$deleteIds);

                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.page.notice.batch_deleted\x27,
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
     * Activate the builder.
     *
     * @param int \$objectId
     *
     * @return Response
     */
    public function builderAction(Request \$request, ThemeHelper \$themeHelper, PageModel \$model, \$objectId)
    {
        // permission check
        if (str_contains((string) \$objectId, \x27new\x27)) {
            \$isNew = true;
            if (!\$this->security->isGranted(\x27page:pages:create\x27)) {
                return \$this->accessDenied();
            }
            \$entity = \$model->getEntity();
            \$entity->setSessionId(\$objectId);
        } else {
            \$isNew  = false;
            \$entity = \$model->getEntity(\$objectId);
            if (null == \$entity || !\$this->security->hasEntityAccess(
                \x27page:pages:viewown\x27, \x27page:pages:viewother\x27, \$entity->getCreatedBy()
            )) {
                return \$this->accessDenied();
            }
        }

        \$template = InputHelper::clean(\$request->query->get(\x27template\x27));
        if (empty(\$template)) {
            throw new \\InvalidArgumentException(\x27No template found\x27);
        }

        \$logicalName = \$themeHelper->checkForTwigTemplate(\x27@themes/\x27.\$template.\x27/html/page.html.twig\x27);

        return new Response(\$themeHelper->renderThemeTemplate(
            \$logicalName,
            [
                \x27isNew\x27       => \$isNew,
                \x27formFactory\x27 => \$this->formFactory,
                \x27content\x27     => \$entity->getContent(),
                \x27page\x27        => \$entity,
                \x27template\x27    => \$template,
                \x27basePath\x27    => \$request->getBasePath(),
            ]
        ));
    }

    /**
     * @param int \$objectId
     *
     * @return JsonResponse|Response
     */
    public function abtestAction(Request \$request, PageConfig \$pageConfig, AssetsHelper \$assetsHelper, Translator \$translator, RouterInterface \$routerHelper, CoreParametersHelper \$coreParametersHelper, ThemeHelper \$themeHelper, PageModel \$model, \$objectId)
    {
        \$entity = \$model->getEntity(\$objectId);

        if (!\$entity) {
            return \$this->notFound();
        }

        \$parent = \$entity->getVariantParent();

        if (\$parent || !\$this->security->isGranted(\x27page:pages:create\x27)
                || !\$this->security->hasEntityAccess(
                    \x27page:pages:viewown\x27, \x27page:pages:viewother\x27, \$entity->getCreatedBy()
                )
        ) {
            return \$this->accessDenied();
        }

        \$clone = clone \$entity;

        // reset
        \$clone->setHits(0);
        \$clone->setRevision(0);
        \$clone->setVariantHits(0);
        \$clone->setUniqueHits(0);
        \$clone->setVariantStartDate(null);
        \$clone->setIsPublished(false);
        \$clone->setVariantParent(\$entity);

        return \$this->newAction(\$request, \$pageConfig, \$assetsHelper, \$translator, \$routerHelper, \$coreParametersHelper, \$themeHelper, \$model, \$clone);
    }

    /**
     * Make the variant the main.
     *
     * @return Response
     */
    public function winnerAction(Request \$request, PageModel \$model, \$objectId)
    {
        // todo - add confirmation to button click
        \$page      = \$request->getSession()->get(\x27mautic.page.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_page_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\PageBundle\\Controller\\PageController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27mautic_page_index\x27,
                \x27mauticContent\x27 => \x27page\x27,
            ],
        ];

        if (\x27POST\x27 === \$request->getMethod()) {
            \$entity = \$model->getEntity(\$objectId);

            if (null === \$entity) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.page.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                ];
            } elseif (!\$this->security->hasEntityAccess(
                \x27page:pages:editown\x27,
                \x27page:pages:editother\x27,
                \$entity->getCreatedBy()
            )) {
                return \$this->accessDenied();
            } elseif (\$model->isLocked(\$entity)) {
                return \$this->isLocked(\$postActionVars, \$entity, \x27page.page\x27);
            }

            \$model->convertVariant(\$entity);

            \$flashes[] = [
                \x27type\x27    => \x27notice\x27,
                \x27msg\x27     => \x27mautic.page.notice.activated\x27,
                \x27msgVars\x27 => [
                    \x27%name%\x27 => \$entity->getTitle(),
                    \x27%id%\x27   => \$objectId,
                ],
            ];

            \$postActionVars[\x27viewParameters\x27] = [
                \x27objectAction\x27 => \x27view\x27,
                \x27objectId\x27     => \$objectId,
            ];
            \$postActionVars[\x27returnUrl\x27]       = \$this->generateUrl(\x27mautic_page_action\x27, \$postActionVars[\x27viewParameters\x27]);
            \$postActionVars[\x27contentTemplate\x27] = \x27Mautic\\PageBundle\\Controller\\PageController::viewAction\x27;
        } // else don\x27t do anything

        return \$this->postActionRedirect(
            array_merge(\$postActionVars, [
                \x27flashes\x27 => \$flashes,
            ])
        );
    }

    /**
     * Show submissions inside page.
     *
     * @param int \$objectId
     * @param int \$page
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function resultsAction(Request \$request, PageModel \$pageModel, SubmissionModel \$submissionModel, \$objectId, \$page = 1)
    {
        \$activePage   = \$pageModel->getEntity(\$objectId);
        \$session      = \$request->getSession();
        \$pageListPage = \$session->get(\x27mautic.page.page\x27, 1);
        \$returnUrl    = \$this->generateUrl(\x27mautic_page_index\x27, [\x27page\x27 => \$pageListPage]);

        if (null === \$activePage) {
            // redirect back to page list
            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$pageListPage],
                    \x27contentTemplate\x27 => \x27Mautic\\PageBundle\\Controller\\PageController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27mautic_page_index\x27,
                        \x27mauticContent\x27 => \x27page\x27,
                    ],
                    \x27flashes\x27 => [
                        [
                            \x27type\x27    => \x27error\x27,
                            \x27msg\x27     => \x27mautic.page.error.notfound\x27,
                            \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                        ],
                    ],
                ]
            );
        } elseif (!\$this->security->hasEntityAccess(
            \x27page:pages:viewown\x27,
            \x27page:pages:viewother\x27,
            \$activePage->getCreatedBy()
        )
        ) {
            return \$this->accessDenied();
        }

        if (\x27POST\x27 == \$request->getMethod()) {
            \$this->setListFilters(\$request->query->get(\x27name\x27));
        }

        // set limits
        \$limit = \$session->get(\x27mautic.pageresult.\x27.\$objectId.\x27.limit\x27, \$this->coreParametersHelper->get(\x27default_pagelimit\x27));

        \$page  = \$page ?: 0;
        \$start = (\$page <= 1) ? 0 : ((\$page - 1) * \$limit);

        // Set order direction to desc if not set
        if (!\$session->get(\x27mautic.pageresult.\x27.\$objectId.\x27.orderbydir\x27, null)) {
            \$session->set(\x27mautic.pageresult.\x27.\$objectId.\x27.orderbydir\x27, \x27DESC\x27);
        }

        \$orderBy    = \$session->get(\x27mautic.pageresult.\x27.\$objectId.\x27.orderby\x27, \x27s.date_submitted\x27);
        \$orderByDir = \$session->get(\x27mautic.pageresult.\x27.\$objectId.\x27.orderbydir\x27, \x27DESC\x27);
        \$filters    = \$session->get(\x27mautic.pageresult.\x27.\$objectId.\x27.filters\x27, []);

        if (\$request->query->has(\x27result\x27)) {
            // Force ID
            \$filters[\x27s.id\x27] = [\x27column\x27 => \x27s.id\x27, \x27expr\x27 => \x27like\x27, \x27value\x27 => (int) \$request->query->get(\x27result\x27), \x27strict\x27 => false];
            \$session->set(\"mautic.pageresult.\$objectId.filters\", \$filters);
        }
        // get the results
        \$entities = \$submissionModel->getEntitiesByPage(
            [
                \x27start\x27          => \$start,
                \x27limit\x27          => \$limit,
                \x27filter\x27         => [\x27force\x27 => \$filters],
                \x27orderBy\x27        => \$orderBy,
                \x27orderByDir\x27     => \$orderByDir,
                \x27withTotalCount\x27 => true,
                \x27simpleResults\x27  => true,
                \x27activePage\x27     => \$activePage,
            ]
        );

        \$count   = \$entities[\x27count\x27];
        \$results = \$entities[\x27results\x27];
        unset(\$entities);

        if (\$count && \$count < (\$start + 1)) {
            // the number of entities are now less then the current page so redirect to the last page
            \$lastPage = (1 === \$count) ? 1 : (((ceil(\$count / \$limit)) ?: 1) ?: 1);
            \$session->set(\x27mautic.pageresult.page\x27, \$lastPage);
            \$returnUrl = \$this->generateUrl(\x27mautic_page_results\x27, [\x27objectId\x27 => \$objectId, \x27page\x27 => \$lastPage]);

            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$lastPage],
                    \x27contentTemplate\x27 => \x27Mautic\\PageBundle\\Controller\\PageController::resultsAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27mautic_page_index\x27,
                        \x27mauticContent\x27 => \x27pageresult\x27,
                    ],
                ]
            );
        }

        // set what page currently on so that we can return here if need be
        \$session->set(\x27mautic.pageresult.page\x27, \$page);

        \$tmpl = \$request->isXmlHttpRequest() ? \$request->get(\x27tmpl\x27, \x27index\x27) : \x27index\x27;

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27items\x27      => \$results,
                    \x27filters\x27    => \$filters,
                    \x27activePage\x27 => \$activePage,
                    \x27page\x27       => \$page,
                    \x27totalCount\x27 => \$count,
                    \x27limit\x27      => \$limit,
                    \x27tmpl\x27       => \$tmpl,
                ],
                \x27contentTemplate\x27 => \x27@MauticPage/Result/list.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27mautic_page_index\x27,
                    \x27mauticContent\x27 => \x27pageresult\x27,
                    \x27route\x27         => \$this->generateUrl(
                        \x27mautic_page_results\x27,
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
     * Export submissions from a page.
     *
     * @param int    \$objectId
     * @param string \$format
     *
     * @return \\Symfony\\Component\\HttpFoundation\\StreamedResponse|Response
     *
     * @throws \\Exception
     */
    public function exportAction(Request \$request, PageModel \$pageModel, SubmissionModel \$submissionModel, \$objectId, \$format = \x27csv\x27)
    {
        \$activePage   = \$pageModel->getEntity(\$objectId);
        \$session      = \$request->getSession();
        \$pageListPage = \$session->get(\x27mautic.page.page\x27, 1);
        \$returnUrl    = \$this->generateUrl(\x27mautic_page_index\x27, [\x27page\x27 => \$pageListPage]);

        if (null === \$activePage) {
            // redirect back to page list
            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$pageListPage],
                    \x27contentTemplate\x27 => \x27Mautic\\PageBundle\\Controller\\PageController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27mautic_page_index\x27,
                        \x27mauticContent\x27 => \x27page\x27,
                    ],
                    \x27flashes\x27 => [
                        [
                            \x27type\x27    => \x27error\x27,
                            \x27msg\x27     => \x27mautic.page.error.notfound\x27,
                            \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                        ],
                    ],
                ]
            );
        } elseif (!\$this->security->hasEntityAccess(
            \x27page:pages:viewown\x27,
            \x27page:pages:viewother\x27,
            \$activePage->getCreatedBy()
        )
        ) {
            return \$this->accessDenied();
        }

        \$orderBy    = \$session->get(\x27mautic.pageresult.\x27.\$objectId.\x27.orderby\x27, \x27s.date_submitted\x27);
        \$orderByDir = \$session->get(\x27mautic.pageresult.\x27.\$objectId.\x27.orderbydir\x27, \x27DESC\x27);
        \$filters    = \$session->get(\x27mautic.pageresult.\x27.\$objectId.\x27.filters\x27, []);

        \$args = [
            \x27limit\x27      => false,
            \x27filter\x27     => [\x27force\x27 => \$filters],
            \x27orderBy\x27    => \$orderBy,
            \x27orderByDir\x27 => \$orderByDir,
            \x27activePage\x27 => \$activePage,
        ];

        return \$submissionModel->exportResultsForPage(\$format, \$activePage, \$args);
    }

    public function getModelName(): string
    {
        return \x27page\x27;
    }

    protected function getDefaultOrderDirection(): string
    {
        return \x27DESC\x27;
    }

    private function restoreNullifiedFieldsDuringClone(Page \$clonedPage, Page \$cloningPage): void
    {
        \$clonedPage->setTranslationParent(\$cloningPage->getTranslationParent());
        foreach (\$cloningPage->getTranslationChildren() as \$translationChild) {
            \$clonedPage->addTranslationChild(\$translationChild);
        }
        \$clonedPage->setVariantParent(\$cloningPage->getVariantParent());
        foreach (\$cloningPage->getVariantChildren() as \$variantChild) {
            \$clonedPage->addVariantChild(\$variantChild);
        }
        \$clonedPage->setDraft(\$cloningPage->getDraft());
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
        return "@bundles/PageBundle/Controller/PageController.php";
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
        return new Source("", "@bundles/PageBundle/Controller/PageController.php", "/var/www/html/mautic/app/bundles/PageBundle/Controller/PageController.php");
    }
}
