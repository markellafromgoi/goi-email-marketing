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

/* @bundles/EmailBundle/Controller/EmailController.php */
class __TwigTemplate_d6c8f27ca75f2e2a20ca585e72962940 extends Template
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

namespace Mautic\\EmailBundle\\Controller;

use Mautic\\AssetBundle\\Model\\AssetModel;
use Mautic\\CoreBundle\\Controller\\FormController;
use Mautic\\CoreBundle\\Controller\\FormErrorMessagesTrait;
use Mautic\\CoreBundle\\Event\\DetermineWinnerEvent;
use Mautic\\CoreBundle\\Factory\\PageHelperFactoryInterface;
use Mautic\\CoreBundle\\Form\\Type\\ContentPreviewSettingsType;
use Mautic\\CoreBundle\\Form\\Type\\DateRangeType;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\ThemeHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\EmailBundle\\EmailEvents;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\EmailBundle\\Event\\EmailEditSubmitEvent;
use Mautic\\EmailBundle\\Event\\ManualWinnerEvent;
use Mautic\\EmailBundle\\Form\\Type\\BatchSendType;
use Mautic\\EmailBundle\\Form\\Type\\ExampleSendType;
use Mautic\\EmailBundle\\Form\\Type\\ScheduleSendType;
use Mautic\\EmailBundle\\Helper\\EmailConfig;
use Mautic\\EmailBundle\\Helper\\PlainTextHelper;
use Mautic\\EmailBundle\\Model\\EmailModel;
use Mautic\\LeadBundle\\Controller\\EntityContactsTrait;
use Mautic\\LeadBundle\\Helper\\FakeContactHelper;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Model\\ListModel;
use Mautic\\PageBundle\\Exception\\InvalidRenderedHtmlException;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;

class EmailController extends FormController
{
    use FormErrorMessagesTrait;
    use EntityContactsTrait;

    public const EXAMPLE_EMAIL_SUBJECT_PREFIX = \x27[TEST]\x27;

    private bool \$invalidHtmlError = false;

    /**
     * @param int \$page
     *
     * @return JsonResponse|Response
     */
    public function indexAction(Request \$request, EmailModel \$model, EmailConfig \$emailConfig, ThemeHelper \$themeHelper, \$page = 1)
    {
        \$isDraftEnabled = \$emailConfig->isDraftEnabled();
        // set some permissions
        \$permissions = \$this->security->isGranted(
            [
                \x27email:emails:viewown\x27,
                \x27email:emails:viewother\x27,
                \x27email:emails:create\x27,
                \x27email:emails:editown\x27,
                \x27email:emails:editother\x27,
                \x27email:emails:deleteown\x27,
                \x27email:emails:deleteother\x27,
                \x27email:emails:publishown\x27,
                \x27email:emails:publishother\x27,
            ],
            \x27RETURN_ARRAY\x27
        );

        if (!\$permissions[\x27email:emails:viewown\x27] && !\$permissions[\x27email:emails:viewother\x27]) {
            return \$this->accessDenied();
        }

        \$this->setListFilters();

        \$session = \$request->getSession();

        \$listFilters = [
            \x27filters\x27 => [
                \x27placeholder\x27 => \$this->translator->trans(\x27mautic.email.filter.placeholder\x27),
                \x27multiple\x27    => true,
            ],
        ];

        // Reset available groups
        \$listFilters[\x27filters\x27][\x27groups\x27] = [];

        // set limits
        \$limit = \$session->get(\x27mautic.email.limit\x27, \$this->coreParametersHelper->get(\x27default_pagelimit\x27));
        \$start = (1 === \$page) ? 0 : ((\$page - 1) * \$limit);
        if (\$start < 0) {
            \$start = 0;
        }

        \$search = \$request->get(\x27search\x27, \$session->get(\x27mautic.email.filter\x27, \x27\x27));
        \$session->set(\x27mautic.email.filter\x27, \$search);

        \$filter = [
            \x27string\x27 => \$search,
            \x27force\x27  => [
                [\x27column\x27 => \x27e.variantParent,e.translationParent\x27, \x27expr\x27 => \x27isNull\x27],
            ],
        ];
        if (!\$permissions[\x27email:emails:viewother\x27]) {
            \$filter[\x27force\x27][] =
                [\x27column\x27 => \x27e.createdBy\x27, \x27expr\x27 => \x27eq\x27, \x27value\x27 => \$this->user->getId()];
        }

        // retrieve a list of Lead Lists
        \$leadListModel = \$this->getModel(\x27lead.list\x27);
        \\assert(\$leadListModel instanceof ListModel);
        \$listFilters[\x27filters\x27][\x27groups\x27][\x27mautic.core.filter.lists\x27] = [
            \x27options\x27 => \$leadListModel->getUserLists(),
            \x27prefix\x27  => \x27list\x27,
        ];

        // retrieve a list of themes
        \$listFilters[\x27filters\x27][\x27groups\x27][\x27mautic.core.filter.themes\x27] = [
            \x27options\x27 => \$themeHelper->getInstalledThemes(\x27email\x27),
            \x27prefix\x27  => \x27theme\x27,
        ];

        \$currentFilters = \$session->get(\x27mautic.email.list_filters\x27, []);
        \$updatedFilters = \$request->get(\x27filters\x27, false);
        \$ignoreListJoin = true;

        if (\$updatedFilters) {
            // Filters have been updated

            // Parse the selected values
            \$newFilters     = [];
            \$updatedFilters = json_decode(\$updatedFilters, true);

            if (\$updatedFilters) {
                foreach (\$updatedFilters as \$updatedFilter) {
                    [\$column, \$filter] = explode(\x27:\x27, \$updatedFilter);

                    \$newFilters[\$column][] = \$filter;
                }

                \$currentFilters = \$newFilters;
            } else {
                \$currentFilters = [];
            }
        }
        \$session->set(\x27mautic.email.list_filters\x27, \$currentFilters);

        if (!empty(\$currentFilters)) {
            \$listIds = \$catIds = \$templates = [];
            foreach (\$currentFilters as \$type => \$typeFilters) {
                switch (\$type) {
                    case \x27list\x27:
                        \$key = \x27lists\x27;
                        break;
                    case \x27category\x27:
                        \$key = \x27categories\x27;
                        break;
                    case \x27theme\x27:
                        \$key = \x27themes\x27;
                        break;
                }

                \$listFilters[\x27filters\x27][\x27groups\x27][\x27mautic.core.filter.\x27.\$key][\x27values\x27] = \$typeFilters;

                foreach (\$typeFilters as \$fltr) {
                    switch (\$type) {
                        case \x27list\x27:
                            \$listIds[] = (int) \$fltr;
                            break;
                        case \x27category\x27:
                            \$catIds[] = (int) \$fltr;
                            break;
                        case \x27theme\x27:
                            \$templates[] = \$fltr;
                            break;
                    }
                }
            }

            if (!empty(\$listIds)) {
                \$filter[\x27force\x27][] = [\x27column\x27 => \x27l.id\x27, \x27expr\x27 => \x27in\x27, \x27value\x27 => \$listIds];
                \$ignoreListJoin    = false;
            }

            if (!empty(\$catIds)) {
                \$filter[\x27force\x27][] = [\x27column\x27 => \x27c.id\x27, \x27expr\x27 => \x27in\x27, \x27value\x27 => \$catIds];
            }

            if (!empty(\$templates)) {
                \$filter[\x27force\x27][] = [\x27column\x27 => \x27e.template\x27, \x27expr\x27 => \x27in\x27, \x27value\x27 => \$templates];
            }
        }

        \$orderBy    = \$session->get(\x27mautic.email.orderby\x27, \x27e.dateModified\x27);
        \$orderByDir = \$session->get(\x27mautic.email.orderbydir\x27, \$this->getDefaultOrderDirection());

        \$emails = \$model->getEntities(
            [
                \x27start\x27          => \$start,
                \x27limit\x27          => \$limit,
                \x27filter\x27         => \$filter,
                \x27orderBy\x27        => \$orderBy,
                \x27orderByDir\x27     => \$orderByDir,
                \x27ignoreListJoin\x27 => \$ignoreListJoin,
            ]
        );

        \$count = count(\$emails);
        if (\$count && \$count < (\$start + 1)) {
            // the number of entities are now less then the current page so redirect to the last page
            if (1 === \$count) {
                \$lastPage = 1;
            } else {
                \$lastPage = (floor(\$count / \$limit)) ?: 1;
            }

            \$session->set(\x27mautic.email.page\x27, \$lastPage);
            \$returnUrl = \$this->generateUrl(\x27mautic_email_index\x27, [\x27page\x27 => \$lastPage]);

            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$lastPage],
                    \x27contentTemplate\x27 => \x27Mautic\\EmailBundle\\Controller\\EmailController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27#mautic_email_index\x27,
                        \x27mauticContent\x27 => \x27email\x27,
                    ],
                ]
            );
        }
        \$session->set(\x27mautic.email.page\x27, \$page);

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27searchValue\x27    => \$search,
                    \x27filters\x27        => \$listFilters,
                    \x27items\x27          => \$emails,
                    \x27totalItems\x27     => \$count,
                    \x27page\x27           => \$page,
                    \x27limit\x27          => \$limit,
                    \x27tmpl\x27           => \$request->get(\x27tmpl\x27, \x27index\x27),
                    \x27permissions\x27    => \$permissions,
                    \x27model\x27          => \$model,
                    \x27isDraftEnabled\x27 => \$isDraftEnabled,
                ],
                \x27contentTemplate\x27 => \x27@MauticEmail/Email/list.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_email_index\x27,
                    \x27mauticContent\x27 => \x27email\x27,
                    \x27route\x27         => \$this->generateUrl(\x27mautic_email_index\x27, [\x27page\x27 => \$page]),
                ],
            ]
        );
    }

    /**
     * Loads a specific form into the detailed panel.
     *
     * @return JsonResponse|Response
     */
    public function viewAction(Request \$request, EmailModel \$model, EmailConfig \$emailConfig, \$objectId)
    {
        \$security = \$this->security;

        /** @var Email \$email */
        \$email = \$model->getEntity(\$objectId);
        // set the page we came from
        \$page = \$request->getSession()->get(\x27mautic.email.page\x27, 1);

        // Init the date range filter form
        \$dateRangeValues = \$request->query->all()[\x27daterange\x27] ?? \$request->request->all()[\x27daterange\x27] ?? [];
        \$action          = \$this->generateUrl(\x27mautic_email_action\x27, [\x27objectAction\x27 => \x27view\x27, \x27objectId\x27 => \$objectId]);
        \$dateRangeForm   = \$this->formFactory->create(DateRangeType::class, \$dateRangeValues, [\x27action\x27 => \$action]);

        if (null === \$email) {
            // set the return URL
            \$returnUrl = \$this->generateUrl(\x27mautic_email_index\x27, [\x27page\x27 => \$page]);

            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27       => \$returnUrl,
                    \x27viewParameters\x27  => [\x27page\x27 => \$page],
                    \x27contentTemplate\x27 => \x27Mautic\\EmailBundle\\Controller\\EmailController::indexAction\x27,
                    \x27passthroughVars\x27 => [
                        \x27activeLink\x27    => \x27#mautic_email_index\x27,
                        \x27mauticContent\x27 => \x27email\x27,
                    ],
                    \x27flashes\x27 => [
                        [
                            \x27type\x27    => \x27error\x27,
                            \x27msg\x27     => \x27mautic.email.error.notfound\x27,
                            \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                        ],
                    ],
                ]
            );
        } elseif (!\$this->security->hasEntityAccess(
            \x27email:emails:viewown\x27,
            \x27email:emails:viewother\x27,
            \$email->getCreatedBy()
        )
        ) {
            return \$this->accessDenied();
        }

        // get A/B test information
        [\$parent, \$children]     = \$email->getVariants();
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
        \$criteria      = \$model->getBuilderComponents(\$email, \x27abTestWinnerCriteria\x27);
        if (!empty(\$lastCriteria) && empty(\$variantError)) {
            if (isset(\$criteria[\x27criteria\x27][\$lastCriteria])) {
                \$testSettings = \$criteria[\x27criteria\x27][\$lastCriteria];

                \$args = [
                    \x27email\x27      => \$email,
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

        // get related translations
        [\$translationParent, \$translationChildren] = \$email->getTranslations();

        // Audit Log
        \$auditLog = \$this->getModel(\x27core.auditlog\x27);
        \\assert(\$auditLog instanceof AuditLogModel);
        \$logs = \$auditLog->getLogForObject(\x27email\x27, \$email->getId(), \$email->getDateAdded());

        // Get click through stats
        \$trackableLinks  = \$model->getEmailClickStats(\$email->getId());
        \$draftPreviewUrl = null;
        if (\$emailConfig->isDraftEnabled() && \$email->hasDraft()) {
            \$draftPreviewUrl = \$this->generateUrl(
                \x27mautic_email_preview\x27,
                [
                    \x27objectId\x27   => \$email->getId(),
                    \x27objectType\x27 => \x27draft\x27,
                ]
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

        \$plainTextHelper = new PlainTextHelper();
        \$plainTextHelper->setHtml(\$email->getCustomHtml());
        \$emailPreview = \$plainTextHelper->getPreview();

        return \$this->delegateView(
            [
                \x27returnUrl\x27 => \$this->generateUrl(
                    \x27mautic_email_action\x27,
                    [
                        \x27objectAction\x27 => \x27view\x27,
                        \x27objectId\x27     => \$email->getId(),
                    ]
                ),
                \x27viewParameters\x27 => [
                    \x27email\x27        => \$email,
                    \x27emailPreview\x27 => \$emailPreview,
                    \x27trackables\x27   => \$trackableLinks,
                    \x27logs\x27         => \$logs,
                    \x27isEmbedded\x27   => \$request->get(\x27isEmbedded\x27) ?: false,
                    \x27variants\x27     => \$variants,
                    \x27translations\x27 => \$translations,
                    \x27permissions\x27  => \$security->isGranted(
                        [
                            \x27email:emails:viewown\x27,
                            \x27email:emails:viewother\x27,
                            \x27email:emails:create\x27,
                            \x27email:emails:editown\x27,
                            \x27email:emails:editother\x27,
                            \x27email:emails:deleteown\x27,
                            \x27email:emails:deleteother\x27,
                            \x27email:emails:publishown\x27,
                            \x27email:emails:publishother\x27,
                        ],
                        \x27RETURN_ARRAY\x27
                    ),
                    \x27abTestResults\x27   => \$abTestResults,
                    \x27security\x27        => \$security,
                    \x27draftPreviewUrl\x27 => \$draftPreviewUrl,
                    \x27previewUrl\x27      => \$this->generateUrl(
                        \x27mautic_email_preview\x27,
                        [\x27objectId\x27 => \$email->getId()],
                        UrlGeneratorInterface::ABSOLUTE_URL
                    ),
                    \x27contacts\x27 => \$this->forward(
                        \x27Mautic\\EmailBundle\\Controller\\EmailController::contactsAction\x27,
                        [
                            \x27objectId\x27   => \$email->getId(),
                            \x27page\x27       => \$request->getSession()->get(\x27mautic.email.contact.page\x27, 1),
                            \x27ignoreAjax\x27 => true,
                        ]
                    )->getContent(),
                    \x27dateRangeForm\x27       => \$dateRangeForm->createView(),
                    \x27previewSettingsForm\x27 => \$this->createForm(
                        ContentPreviewSettingsType::class,
                        null,
                        [
                            \x27type\x27         => ContentPreviewSettingsType::TYPE_EMAIL,
                            \x27objectId\x27     => \$email->getId(),
                            \x27variants\x27     => \$variants,
                            \x27translations\x27 => \$translations,
                        ]
                    )->createView(),
                ],
                \x27contentTemplate\x27 => \x27@MauticEmail/Email/details.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27    => \x27#mautic_email_index\x27,
                    \x27mauticContent\x27 => \x27email\x27,
                ],
            ]
        );
    }

    /**
     * Generates new form and processes post data.
     *
     * @param Email \$entity
     *
     * @return \\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function newAction(
        Request \$request,
        AssetModel \$assetModel,
        CorePermissions \$corePermissions,
        EmailConfig \$emailConfig,
        EmailModel \$model,
        ThemeHelper \$themeHelper,
        \$entity = null,
    ) {
        if (!\$entity instanceof Email) {
            \$entity = \$model->getEntity();
        }

        \$method  = \$request->getMethod();
        \$session = \$request->getSession();

        if (!\$this->security->isGranted(\x27email:emails:create\x27)) {
            return \$this->accessDenied();
        }

        // set the page we came from
        \$page         = \$session->get(\x27mautic.email.page\x27, 1);
        \$action       = \$this->generateUrl(\x27mautic_email_action\x27, [\x27objectAction\x27 => \x27new\x27]);
        \$emailForm    = \$request->request->all()[\x27emailform\x27] ?? [];
        \$updateSelect = \x27POST\x27 === \$method
            ? (\$emailForm[\x27updateSelect\x27] ?? false)
            : \$request->get(\x27updateSelect\x27, false);

        if (\$updateSelect) {
            // Force type to template
            \$entity->setEmailType(\x27template\x27);
        }

        // create the form
        \$form = \$model->createForm(\$entity, \$this->formFactory, \$action, [\x27update_select\x27 => \$updateSelect]);

        // /Check for a submitted form and process it
        if (\x27POST\x27 === \$method) {
            \$valid = false;

            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$content = \$entity->getCustomHtml();

                    \$entity->setCustomHtml(\$content);

                    \$this->unpublishIfLackingPermission(\$entity, \$corePermissions);

                    try {
                        // form is valid so process the data
                        \$model->saveEntity(\$entity);

                        \$this->addFlashMessage(
                            \x27mautic.core.notice.created\x27,
                            [
                                \x27%name%\x27      => \$entity->getName(),
                                \x27%menu_link%\x27 => \x27mautic_email_index\x27,
                                \x27%url%\x27       => \$this->generateUrl(
                                    \x27mautic_email_action\x27,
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
                            \$returnUrl = \$this->generateUrl(\x27mautic_email_action\x27, \$viewParameters);
                            \$template  = \x27Mautic\\EmailBundle\\Controller\\EmailController::viewAction\x27;
                        } else {
                            // return edit view so that all the session stuff is loaded
                            return \$this->editAction(\$request, \$assetModel, \$corePermissions, \$emailConfig, \$model, \$themeHelper, \$entity->getId(), true);
                        }
                    } catch (InvalidRenderedHtmlException \$e) {
                        \$valid                  = false;
                        \$this->invalidHtmlError = true;
                        \$this->addFlashMessage(\$e->getMessage(), [], \x27error\x27);
                    }
                }
            } else {
                \$viewParameters = [\x27page\x27 => \$page];
                \$returnUrl      = \$this->generateUrl(\x27mautic_email_index\x27, \$viewParameters);
                \$template       = \x27Mautic\\EmailBundle\\Controller\\EmailController::indexAction\x27;
                // clear any modified content
                \$session->remove(\x27mautic.emailbuilder.\x27.\$entity->getSessionId().\x27.content\x27);
            }

            \$passthrough = [
                \x27activeLink\x27    => \x27mautic_email_index\x27,
                \x27mauticContent\x27 => \x27email\x27,
            ];

            // Check to see if this is a popup
            if (isset(\$form[\x27updateSelect\x27])) {
                \$template    = false;
                \$passthrough = array_merge(
                    \$passthrough,
                    [
                        \x27updateSelect\x27 => \$form[\x27updateSelect\x27]->getData(),
                        \x27id\x27           => \$entity->getId(),
                        \x27name\x27         => \$entity->getName(),
                        \x27group\x27        => \$entity->getLanguage(),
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

        \$routeParams = [
            \x27objectAction\x27 => \x27new\x27,
        ];
        if (\$updateSelect) {
            \$routeParams[\x27updateSelect\x27] = \$updateSelect;
            \$routeParams[\x27contentOnly\x27]  = 1;
        }

        // set some permissions
        \$permissions = \$this->security->isGranted(
            [
                \x27page:preference_center:viewown\x27,
                \x27page:preference_center:viewother\x27,
            ],
            \x27RETURN_ARRAY\x27
        );

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27              => \$form->createView(),
                    \x27isVariant\x27         => \$entity->isVariant(true),
                    \x27email\x27             => \$entity,
                    \x27themes\x27            => \$themeHelper->getInstalledThemes(\x27email\x27, true),
                    \x27updateSelect\x27      => \$updateSelect,
                    \x27permissions\x27       => \$permissions,
                    \x27invalidHtmlError\x27  => \$this->invalidHtmlError,
                ],
                \x27contentTemplate\x27 => \x27@MauticEmail/Email/form.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27      => \x27#mautic_email_index\x27,
                    \x27mauticContent\x27   => \x27email\x27,
                    \x27updateSelect\x27    => \$updateSelect,
                    \x27route\x27           => \$this->generateUrl(\x27mautic_email_action\x27, \$routeParams),
                    \x27validationError\x27 => \$this->getFormErrorForBuilder(\$form),
                ],
            ]
        );
    }

    /**
     * @param bool \$ignorePost
     * @param bool \$forceTypeSelection
     *
     * @return array|JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function editAction(
        Request \$request,
        AssetModel \$assetModel,
        CorePermissions \$corePermissions,
        EmailConfig \$emailConfig,
        EmailModel \$model,
        ThemeHelper \$themeHelper,
        \$objectId,
        \$ignorePost = false,
        \$forceTypeSelection = false,
    ) {
        \$method  = \$request->getMethod();
        \$entity  = \$model->getEntity(\$objectId);
        \$session = \$request->getSession();
        \$page    = \$request->getSession()->get(\x27mautic.email.page\x27, 1);

        // set the return URL
        \$returnUrl = \$this->generateUrl(\x27mautic_email_index\x27, [\x27page\x27 => \$page]);

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\EmailBundle\\Controller\\EmailController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27mautic_email_index\x27,
                \x27mauticContent\x27 => \x27email\x27,
            ],
        ];

        // not found
        if (null === \$entity) {
            return \$this->postActionRedirect(
                array_merge(
                    \$postActionVars,
                    [
                        \x27flashes\x27 => [
                            [
                                \x27type\x27    => \x27error\x27,
                                \x27msg\x27     => \x27mautic.email.error.notfound\x27,
                                \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                            ],
                        ],
                    ]
                )
            );
        } elseif (!\$this->security->hasEntityAccess(
            \x27email:emails:editown\x27,
            \x27email:emails:editother\x27,
            \$entity->getCreatedBy()
        )
        ) {
            return \$this->accessDenied();
        } elseif (\$model->isLocked(\$entity)) {
            // deny access if the entity is locked
            return \$this->isLocked(\$postActionVars, \$entity, \x27email\x27);
        }

        // Create the form
        \$action       = \$this->generateUrl(\x27mautic_email_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]);
        \$emailform    = \$request->request->all()[\x27emailform\x27] ?? [];
        \$updateSelect = \x27POST\x27 === \$method
            ? (\$emailform[\x27updateSelect\x27] ?? false)
            : \$request->get(\x27updateSelect\x27, false);

        if (\$updateSelect) {
            // Force type to template
            \$entity->setEmailType(\x27template\x27);
        }
        \$form = \$model->createForm(\$entity, \$this->formFactory, \$action, [\x27update_select\x27 => \$updateSelect]);
        \$this->setOptimisticLockVersion(\$entity, \$form);

        // /Check for a submitted form and process it
        if (!\$ignorePost && \x27POST\x27 === \$method) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                \$existingEmail = clone \$entity;
                \$this->restoreNullifiedFieldsDuringClone(\$existingEmail, \$entity);
                if (\$valid = (\$this->isFormValid(\$form) && \$this->checkOptimisticLockVersion(\$entity, \$form, false))) {
                    \$content = \$entity->getCustomHtml();
                    \$entity->setCustomHtml(\$content);

                    \$this->unpublishIfLackingPermission(\$entity, \$corePermissions);

                    // form is valid so process the data
                    try {
                        \$model->saveEntity(\$entity, \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked());

                        if (true === \$emailConfig->isDraftEnabled() && !empty(\$entity->getId())) {
                            \$this->dispatcher->dispatch(new EmailEditSubmitEvent(
                                \$existingEmail,
                                \$entity,
                                \$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked(),
                                \$this->getFormButton(\$form, [\x27buttons\x27, \x27apply\x27])->isClicked(),
                                \$form->get(\x27buttons\x27)->has(\x27save_draft\x27) && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save_draft\x27])->isClicked(),
                                \$form->get(\x27buttons\x27)->has(\x27apply_draft\x27) && \$this->getFormButton(\$form, [\x27buttons\x27, \x27apply_draft\x27])->isClicked(),
                                \$form->get(\x27buttons\x27)->has(\x27discard_draft\x27) && \$this->getFormButton(\$form, [\x27buttons\x27, \x27discard_draft\x27])->isClicked()
                            ), EmailEvents::ON_EMAIL_EDIT_SUBMIT);
                        }

                        \$this->addFlashMessage(
                            \x27mautic.core.notice.updated\x27,
                            [
                                \x27%name%\x27      => \$entity->getName(),
                                \x27%menu_link%\x27 => \x27mautic_email_index\x27,
                                \x27%url%\x27       => \$this->generateUrl(
                                    \x27mautic_email_action\x27,
                                    [
                                        \x27objectAction\x27 => \x27edit\x27,
                                        \x27objectId\x27     => \$entity->getId(),
                                    ]
                                ),
                            ]
                        );
                    } catch (InvalidRenderedHtmlException \$e) {
                        \$valid                  = false;
                        \$this->invalidHtmlError = true;
                        \$this->addFlashMessage(\$e->getMessage(), [], \x27error\x27);
                    }
                }
            } else {
                // clear any modified content
                \$session->remove(\x27mautic.emailbuilder.\x27.\$objectId.\x27.content\x27);
                // unlock the entity
                \$model->unlockEntity(\$entity);
            }

            \$template    = \x27Mautic\\EmailBundle\\Controller\\EmailController::viewAction\x27;
            \$passthrough = [
                \x27activeLink\x27    => \x27mautic_email_index\x27,
                \x27mauticContent\x27 => \x27email\x27,
            ];

            // Check to see if this is a popup
            if (isset(\$form[\x27updateSelect\x27])) {
                \$template    = false;
                \$passthrough = array_merge(
                    \$passthrough,
                    [
                        \x27updateSelect\x27 => \$form[\x27updateSelect\x27]->getData(),
                        \x27id\x27           => \$entity->getId(),
                        \x27name\x27         => \$entity->getName(),
                        \x27group\x27        => \$entity->getLanguage(),
                    ]
                );
            }

            if (\$cancelled
                || (\$valid && (\$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked()
                    || (\$form->get(\x27buttons\x27)->has(\x27save_draft\x27) && \$this->getFormButton(\$form, [\x27buttons\x27, \x27save_draft\x27])->isClicked())
                    || (\$form->get(\x27buttons\x27)->has(\x27apply_draft\x27) && \$this->getFormButton(\$form, [\x27buttons\x27, \x27apply_draft\x27])->isClicked())
                    || (\$form->get(\x27buttons\x27)->has(\x27discard_draft\x27) && \$this->getFormButton(\$form, [\x27buttons\x27, \x27discard_draft\x27])->isClicked())))
            ) {
                \$viewParameters = [
                    \x27objectAction\x27 => \x27view\x27,
                    \x27objectId\x27     => \$entity->getId(),
                ];

                return \$this->postActionRedirect(
                    array_merge(
                        \$postActionVars,
                        [
                            \x27returnUrl\x27       => \$this->generateUrl(\x27mautic_email_action\x27, \$viewParameters),
                            \x27viewParameters\x27  => \$viewParameters,
                            \x27contentTemplate\x27 => \$template,
                            \x27passthroughVars\x27 => \$passthrough,
                        ]
                    )
                );
            } elseif (\$valid) {
                // Rebuild the form in the case apply is clicked so that DEC content is properly populated if all were removed
                \$form = \$model->createForm(\$entity, \$this->formFactory, \$action, [\x27update_select\x27 => \$updateSelect]);
                \$this->setOptimisticLockVersion(\$entity, \$form);
            }
        } else {
            // lock the entity
            \$model->lockEntity(\$entity);

            // clear any modified content
            \$session->remove(\x27mautic.emailbuilder.\x27.\$objectId.\x27.content\x27);

            // Set to view content
            \$template = \$entity->getTemplate();
            if (empty(\$template)) {
                \$content = \$entity->getCustomHtml();
                \$form[\x27customHtml\x27]->setData(\$content);
            }
        }

        \$assets         = \$form[\x27assetAttachments\x27]->getData();
        \$attachmentSize = \$assetModel->getTotalFilesize(\$assets);

        \$routeParams = [
            \x27objectAction\x27 => \x27edit\x27,
            \x27objectId\x27     => \$entity->getId(),
        ];
        if (\$updateSelect) {
            \$routeParams[\x27updateSelect\x27] = \$updateSelect;
            \$routeParams[\x27contentOnly\x27]  = 1;
        }

        // set some permissions
        \$permissions = \$this->security->isGranted(
            [
                \x27page:preference_center:viewown\x27,
                \x27page:preference_center:viewother\x27,
            ],
            \x27RETURN_ARRAY\x27
        );
        \$draftPreviewUrl = \x27\x27;
        if (true === \$emailConfig->isDraftEnabled() && \$entity->hasDraft()) {
            \$draftPreviewUrl = \$this->generateUrl(
                \x27mautic_email_preview\x27,
                [\x27objectId\x27       => \$entity->getId(),
                    \x27objectType\x27  => \x27draft\x27,
                ]
            );
        }

        \$route = \$this->generateUrl(\x27mautic_email_action\x27, \$routeParams);
        \$error = \$this->getFormErrorForBuilder(\$form);
        \$data  = [\x27version\x27 => \$error ? \$form[\x27version\x27]->getData() : \$entity->getVersion()];

        if (\$optimizedResponse = \$this->returnOptimizedResponse(\$request, \$form, \x27#mautic_email_index\x27, \x27email\x27, \$route, \$data)) {
            return \$optimizedResponse;
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27               => \$form->createView(),
                    \x27isVariant\x27          => \$entity->isVariant(true),
                    \x27themes\x27             => \$themeHelper->getInstalledThemes(\x27email\x27, true),
                    \x27email\x27              => \$entity,
                    \x27forceTypeSelection\x27 => \$forceTypeSelection,
                    \x27attachmentSize\x27     => \$attachmentSize,
                    \x27permissions\x27        => \$permissions,
                    \x27draftPreviewUrl\x27    => \$draftPreviewUrl,
                    \x27invalidHtmlError\x27   => \$this->invalidHtmlError,
                    \x27previewUrl\x27         => \$this->generateUrl(
                        \x27mautic_email_preview\x27,
                        [\x27objectId\x27 => \$entity->getId()],
                        UrlGeneratorInterface::ABSOLUTE_URL
                    ),
                ],
                \x27contentTemplate\x27 => \x27@MauticEmail/Email/form.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27      => \x27#mautic_email_index\x27,
                    \x27mauticContent\x27   => \x27email\x27,
                    \x27updateSelect\x27    => InputHelper::clean(\$request->query->get(\x27updateSelect\x27)),
                    \x27route\x27           => \$this->generateUrl(\x27mautic_email_action\x27, \$routeParams),
                    \x27validationError\x27 => \$error,
                ],
            ]
        );
    }

    /**
     * Clone an entity.
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function cloneAction(Request \$request, EmailModel \$model, ThemeHelper \$themeHelper, \$objectId)
    {
        \$emailEntity  = \$model->getEntity(\$objectId);
        \$entity       = null;
        if (\$emailEntity) {
            \$entity       = clone \$emailEntity;
        }
        \$method  = \$request->getMethod();
        \$session = \$request->getSession();
        \$page    = \$session->get(\x27mautic.email.page\x27, 1);

        \$returnUrl = \$this->generateUrl(\x27mautic_email_index\x27, [\x27page\x27 => \$page]);

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\EmailBundle\\Controller\\EmailController::viewAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27mautic_email_index\x27,
                \x27mauticContent\x27 => \x27email\x27,
            ],
        ];

        // not found
        if (null === \$entity) {
            return \$this->postActionRedirect(
                array_merge(
                    \$postActionVars,
                    [
                        \x27flashes\x27 => [
                            [
                                \x27type\x27    => \x27error\x27,
                                \x27msg\x27     => \x27mautic.email.error.notfound\x27,
                                \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                            ],
                        ],
                    ]
                )
            );
        } elseif (!\$this->security->isGranted(\x27email:emails:create\x27)
            || !\$this->security->hasEntityAccess(
                \x27email:emails:viewown\x27,
                \x27email:emails:viewother\x27,
                \$emailEntity->getCreatedBy()
            )
        ) {
            return \$this->accessDenied();
        } elseif (\$model->isLocked(\$entity)) {
            // deny access if the entity is locked
            return \$this->isLocked(\$postActionVars, \$entity, \x27email\x27);
        }

        // Create the form
        \$action = \$this->generateUrl(\x27mautic_email_action\x27, [\x27objectAction\x27 => \x27clone\x27, \x27objectId\x27 => \$objectId]);
        \$form   = \$model->createForm(\$entity, \$this->formFactory, \$action);

        // /Check for a submitted form and process it
        if (\x27POST\x27 === \$method) {
            \$valid = false;
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$content = \$entity->getCustomHtml();
                    \$entity->setCustomHtml(\$content);

                    try {
                        // form is valid so process the data
                        \$model->saveEntity(\$entity);

                        \$this->addFlashMessage(
                            \x27mautic.core.notice.created\x27,
                            [
                                \x27%name%\x27      => \$entity->getName(),
                                \x27%menu_link%\x27 => \x27mautic_email_index\x27,
                                \x27%url%\x27       => \$this->generateUrl(
                                    \x27mautic_email_action\x27,
                                    [
                                        \x27objectAction\x27 => \x27edit\x27,
                                        \x27objectId\x27     => \$entity->getId(),
                                    ]
                                ),
                            ],
                            \x27warning\x27
                        );
                        if (\$this->getFormButton(\$form, [\x27buttons\x27, \x27save\x27])->isClicked()) {
                            \$viewParameters = [
                                \x27objectAction\x27 => \x27view\x27,
                                \x27objectId\x27     => \$entity->getId(),
                            ];
                            \$returnUrl = \$this->generateUrl(\x27mautic_email_action\x27, \$viewParameters);
                            \$template  = \x27Mautic\\EmailBundle\\Controller\\EmailController::viewAction\x27;
                        } else {
                            return \$this->forward(static::class.\x27::editAction\x27, [
                                \x27objectId\x27   => \$entity->getId(),
                                \x27ignorePost\x27 => true,
                            ]);
                        }
                    } catch (InvalidRenderedHtmlException \$e) {
                        \$valid                  = false;
                        \$this->invalidHtmlError = true;
                        \$this->addFlashMessage(\$e->getMessage(), [], \x27error\x27);
                    }
                }
            } else {
                \$viewParameters = [\x27page\x27 => \$page];
                \$returnUrl      = \$this->generateUrl(\x27mautic_email_index\x27, \$viewParameters);
                \$template       = \x27Mautic\\EmailBundle\\Controller\\EmailController::indexAction\x27;
                // clear any modified content
                \$session->remove(\x27mautic.emailbuilder.\x27.\$entity->getSessionId().\x27.content\x27);
            }

            \$passthrough = [
                \x27activeLink\x27    => \x27mautic_email_index\x27,
                \x27mauticContent\x27 => \x27email\x27,
            ];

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

        // set some permissions
        \$permissions = \$this->security->isGranted(
            [
                \x27page:preference_center:viewown\x27,
                \x27page:preference_center:viewother\x27,
            ],
            \x27RETURN_ARRAY\x27
        );

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27              => \$form->createView(),
                    \x27isVariant\x27         => \$entity->isVariant(true),
                    \x27email\x27             => \$entity,
                    \x27themes\x27            => \$themeHelper->getInstalledThemes(\x27email\x27, true),
                    \x27permissions\x27       => \$permissions,
                    \x27invalidHtmlError\x27  => \$this->invalidHtmlError,
                ],
                \x27contentTemplate\x27 => \x27@MauticEmail/Email/form.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27activeLink\x27      => \x27#mautic_email_index\x27,
                    \x27mauticContent\x27   => \x27email\x27,
                    \x27route\x27           => \$action,
                    \x27validationError\x27 => \$this->getFormErrorForBuilder(\$form),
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
        \$page      = \$request->getSession()->get(\x27mautic.email.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_email_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\EmailBundle\\Controller\\EmailController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27mautic_email_index\x27,
                \x27mauticContent\x27 => \x27email\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model = \$this->getModel(\x27email\x27);
            \\assert(\$model instanceof EmailModel);
            \$entity = \$model->getEntity(\$objectId);

            if (null === \$entity) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.email.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                ];
            } elseif (!\$this->security->hasEntityAccess(
                \x27email:emails:deleteown\x27,
                \x27email:emails:deleteother\x27,
                \$entity->getCreatedBy()
            )
            ) {
                return \$this->accessDenied();
            } elseif (\$model->isLocked(\$entity)) {
                return \$this->isLocked(\$postActionVars, \$entity, \x27email\x27);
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
     * Activate the builder.
     *
     * @return array|JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     *
     * @throws \\Exception
     * @throws \\Mautic\\CoreBundle\\Exception\\FileNotFoundException
     */
    public function builderAction(Request \$request, ThemeHelper \$themeHelper, \$objectId)
    {
        /** @var EmailModel \$model */
        \$model = \$this->getModel(\x27email\x27);

        // permission check
        if (str_contains(\$objectId, \x27new\x27)) {
            \$isNew = true;
            if (!\$this->security->isGranted(\x27email:emails:create\x27)) {
                return \$this->accessDenied();
            }
            \$entity = \$model->getEntity();
            \$entity->setSessionId(\$objectId);
        } else {
            \$isNew  = false;
            \$entity = \$model->getEntity(\$objectId);
            if (null == \$entity
                || !\$this->security->hasEntityAccess(
                    \x27email:emails:viewown\x27,
                    \x27email:emails:viewother\x27,
                    \$entity->getCreatedBy()
                )
            ) {
                return \$this->accessDenied();
            }
        }

        \$template = InputHelper::clean(\$request->query->get(\x27template\x27));

        // merge any existing changes
        \$newContent = \$request->getSession()->get(\x27mautic.emailbuilder.\x27.\$objectId.\x27.content\x27, []);
        \$content    = \$entity->getContent();

        if (is_array(\$newContent)) {
            \$content = array_merge(\$content, \$newContent);
            // Update the content for processSlots
            \$entity->setContent(\$content);
        }

        \$logicalName = \$themeHelper->checkForTwigTemplate(\x27@themes/\x27.\$template.\x27/html/email.html.twig\x27);

        return new Response(\$themeHelper->renderThemeTemplate(
            \$logicalName,
            [
                \x27isNew\x27    => \$isNew,
                \x27content\x27  => \$content,
                \x27email\x27    => \$entity,
                \x27template\x27 => \$template,
                \x27basePath\x27 => \$request->getBasePath(),
            ]
        ));
    }

    /**
     * Create an AB test.
     *
     * @return array|JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function abtestAction(
        Request \$request,
        AssetModel \$assetModel,
        CorePermissions \$corePermissions,
        EmailConfig \$emailConfig,
        EmailModel \$model,
        ThemeHelper \$themeHelper, \$objectId,
    ) {
        \$entity = \$model->getEntity(\$objectId);

        if (null != \$entity) {
            \$parent = \$entity->getVariantParent();

            if (\$parent || !\$this->security->isGranted(\x27email:emails:create\x27)
                || !\$this->security->hasEntityAccess(
                    \x27email:emails:viewown\x27,
                    \x27email:emails:viewother\x27,
                    \$entity->getCreatedBy()
                )
            ) {
                return \$this->accessDenied();
            }

            // Note this since it\x27s cleared on __clone()
            \$emailType = \$entity->getEmailType();

            \$clone = clone \$entity;

            \$clone->setIsPublished(false);
            \$clone->setEmailType(\$emailType);
            \$clone->setVariantParent(\$entity);
        }

        return \$this->newAction(\$request, \$assetModel, \$corePermissions, \$emailConfig, \$model, \$themeHelper, \$clone);
    }

    /**
     * Make the variant the main.
     *
     * @return array|Response
     */
    public function winnerAction(Request \$request, \$objectId)
    {
        // todo - add confirmation to button click
        \$page      = \$request->getSession()->get(\x27mautic.email\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_email_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\EmailBundle\\Controller\\EmailController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27mautic_email_index\x27,
                \x27mauticContent\x27 => \x27page\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model = \$this->getModel(\x27email\x27);
            \\assert(\$model instanceof EmailModel);
            \$entity = \$model->getEntity(\$objectId);

            if (null === \$entity) {
                \$flashes[] = [
                    \x27type\x27    => \x27error\x27,
                    \x27msg\x27     => \x27mautic.email.error.notfound\x27,
                    \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                ];
            } elseif (!\$this->security->hasEntityAccess(
                \x27email:emails:editown\x27,
                \x27email:emails:editother\x27,
                \$entity->getCreatedBy()
            )
            ) {
                return \$this->accessDenied();
            } elseif (\$model->isLocked(\$entity)) {
                return \$this->isLocked(\$postActionVars, \$entity, \x27email\x27);
            }

            // setting parent here, as the parent will be removed by the code below.
            \$parent = \$entity->getVariantParent() ?? \$entity;
            \\assert(\$parent instanceof Email);

            \$model->convertVariant(\$entity);

            \$this->dispatcher->dispatch(new ManualWinnerEvent(\$parent));

            \$flashes[] = [
                \x27type\x27    => \x27notice\x27,
                \x27msg\x27     => \x27mautic.email.notice.activated\x27,
                \x27msgVars\x27 => [
                    \x27%name%\x27 => \$entity->getName(),
                    \x27%id%\x27   => \$objectId,
                ],
            ];

            \$postActionVars[\x27viewParameters\x27] = [
                \x27objectAction\x27 => \x27view\x27,
                \x27objectId\x27     => \$objectId,
            ];
            \$postActionVars[\x27returnUrl\x27]       = \$this->generateUrl(\x27mautic_page_action\x27, \$postActionVars[\x27viewParameters\x27]);
            \$postActionVars[\x27contentTemplate\x27] = \x27Mautic\\EmailBundle\\Controller\\EmailController::viewAction\x27;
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
     * Manually sends emails.
     *
     * @return Response
     */
    public function sendAction(Request \$request, \$objectId)
    {
        /** @var EmailModel \$model */
        \$model   = \$this->getModel(\x27email\x27);
        \$entity  = \$model->getEntity(\$objectId);
        \$session = \$request->getSession();
        \$page    = \$session->get(\x27mautic.email.page\x27, 1);

        // set the return URL
        \$returnUrl = \$this->generateUrl(\x27mautic_email_index\x27, [\x27page\x27 => \$page]);

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\EmailBundle\\Controller\\EmailController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27mautic_email_index\x27,
                \x27mauticContent\x27 => \x27email\x27,
            ],
        ];

        // not found
        if (null === \$entity) {
            return \$this->postActionRedirect(
                array_merge(
                    \$postActionVars,
                    [
                        \x27flashes\x27 => [
                            [
                                \x27type\x27    => \x27error\x27,
                                \x27msg\x27     => \x27mautic.email.error.notfound\x27,
                                \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                            ],
                        ],
                    ]
                )
            );
        }

        if (!\$entity->isPublished()) {
            return \$this->postActionRedirect(
                array_merge(
                    \$postActionVars,
                    [
                        \x27flashes\x27 => [
                            [
                                \x27type\x27    => \x27error\x27,
                                \x27msg\x27     => \x27mautic.email.error.send.unpublished\x27,
                                \x27msgVars\x27 => [
                                    \x27%id%\x27   => \$objectId,
                                    \x27%name%\x27 => \$entity->getName(),
                                ],
                            ],
                        ],
                    ]
                )
            );
        }

        if (\x27template\x27 == \$entity->getEmailType()
            || !\$this->security->hasEntityAccess(
                \x27email:emails:viewown\x27,
                \x27email:emails:viewother\x27,
                \$entity->getCreatedBy()
            )
        ) {
            return \$this->accessDenied();
        }

        // Check that the parent is getting sent
        if (\$variantParent = \$entity->getVariantParent()) {
            return \$this->redirectToRoute(\x27mautic_email_action\x27, [
                \x27objectAction\x27 => \x27send\x27,
                \x27objectId\x27     => \$variantParent->getId(),
            ]);
        }

        \$translationParent = \$entity->getTranslationParent();

        if (\$translationParent instanceof Email) {
            return \$this->redirectToRoute(\x27mautic_email_action\x27, [
                \x27objectAction\x27 => \x27send\x27,
                \x27objectId\x27     => \$translationParent->getId(),
            ]);
        }

        \$action   = \$this->generateUrl(\x27mautic_email_action\x27, [\x27objectAction\x27 => \x27send\x27, \x27objectId\x27 => \$objectId]);
        \$pending  = \$model->getPendingLeads(\$entity, null, true);
        \$form     = \$this->formFactory->create(BatchSendType::class, [], [\x27action\x27 => \$action]);
        \$complete = \$request->request->get(\x27complete\x27, false);

        if (\x27POST\x27 == \$request->getMethod() && (\$complete || \$this->isFormValid(\$form))) {
            if (!\$complete) {
                \$progress = [0, (int) \$pending];
                \$session->set(\x27mautic.email.send.progress\x27, \$progress);

                \$stats = [\x27sent\x27 => 0, \x27failed\x27 => 0, \x27failedRecipients\x27 => []];
                \$session->set(\x27mautic.email.send.stats\x27, \$stats);

                \$status     = \x27inprogress\x27;

                \$session->set(\x27mautic.email.send.active\x27, false);
            } else {
                \$stats      = \$session->get(\x27mautic.email.send.stats\x27);
                \$progress   = \$session->get(\x27mautic.email.send.progress\x27);
                \$status     = (!empty(\$stats[\x27failed\x27])) ? \x27with_errors\x27 : \x27success\x27;
            }

            \$batchlimit      = \$this->coreParametersHelper->get(\x27mailer_memory_msg_limit\x27);
            \$contentTemplate = \x27@MauticEmail/Send/progress.html.twig\x27;
            \$viewParameters  = [
                \x27progress\x27   => \$progress,
                \x27stats\x27      => \$stats,
                \x27status\x27     => \$status,
                \x27email\x27      => \$entity,
                \x27batchlimit\x27 => \$batchlimit,
            ];
        } else {
            // process and send
            \$contentTemplate = \x27@MauticEmail/Send/form.html.twig\x27;
            \$viewParameters  = [
                \x27form\x27    => \$form->createView(),
                \x27email\x27   => \$entity,
                \x27pending\x27 => \$pending,
            ];
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27  => \$viewParameters,
                \x27contentTemplate\x27 => \$contentTemplate,
                \x27passthroughVars\x27 => [
                    \x27mauticContent\x27 => \x27emailSend\x27,
                    \x27route\x27         => \$action,
                ],
            ]
        );
    }

    /**
     * Deletes a group of entities.
     */
    public function batchDeleteAction(Request \$request): Response
    {
        \$page      = \$request->getSession()->get(\x27mautic.email.page\x27, 1);
        \$returnUrl = \$this->generateUrl(\x27mautic_email_index\x27, [\x27page\x27 => \$page]);
        \$flashes   = [];

        \$postActionVars = [
            \x27returnUrl\x27       => \$returnUrl,
            \x27viewParameters\x27  => [\x27page\x27 => \$page],
            \x27contentTemplate\x27 => \x27Mautic\\EmailBundle\\Controller\\EmailController::indexAction\x27,
            \x27passthroughVars\x27 => [
                \x27activeLink\x27    => \x27#mautic_email_index\x27,
                \x27mauticContent\x27 => \x27email\x27,
            ],
        ];

        if (Request::METHOD_POST === \$request->getMethod()) {
            \$model = \$this->getModel(\x27email\x27);
            \\assert(\$model instanceof EmailModel);
            \$ids = json_decode(\$request->query->get(\x27ids\x27, \x27{}\x27));

            \$deleteIds = [];

            // Loop over the IDs to perform access checks pre-delete
            foreach (\$ids as \$objectId) {
                \$entity = \$model->getEntity(\$objectId);

                if (null === \$entity) {
                    \$flashes[] = [
                        \x27type\x27    => \x27error\x27,
                        \x27msg\x27     => \x27mautic.email.error.notfound\x27,
                        \x27msgVars\x27 => [\x27%id%\x27 => \$objectId],
                    ];
                } elseif (!\$this->security->hasEntityAccess(
                    \x27email:emails:viewown\x27,
                    \x27email:emails:viewother\x27,
                    \$entity->getCreatedBy()
                )
                ) {
                    \$flashes[] = \$this->accessDenied(true);
                } elseif (\$model->isLocked(\$entity)) {
                    \$flashes[] = \$this->isLocked(\$postActionVars, \$entity, \x27email\x27, true);
                } else {
                    \$deleteIds[] = \$objectId;
                }
            }

            // Delete everything we are able to
            if (!empty(\$deleteIds)) {
                \$entities = \$model->deleteEntities(\$deleteIds);

                \$flashes[] = [
                    \x27type\x27    => \x27notice\x27,
                    \x27msg\x27     => \x27mautic.email.notice.batch_deleted\x27,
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

    public function scheduleSendAction(CorePermissions \$security, EmailModel \$model, Request \$request, int \$objectId): JsonResponse|Response
    {
        \$entity = \$model->getEntity(\$objectId);

        // not found or not allowed
        if (null === \$entity
            || (!\$security->hasEntityAccess(
                \x27email:emails:viewown\x27,
                \x27email:emails:viewother\x27,
                \$entity->getCreatedBy()
            ))
        ) {
            return \$this->postActionRedirect(
                [
                    \x27passthroughVars\x27 => [
                        \x27closeModal\x27 => 1,
                        \x27route\x27      => false,
                    ],
                ]
            );
        }

        // Get the quick add form
        \$action = \$this->generateUrl(\x27mautic_email_action\x27, [\x27objectAction\x27 => \x27scheduleSend\x27, \x27objectId\x27 => \$objectId]);

        \$data = [
            \x27publishUp\x27       => \$entity->getPublishUp(),
            \x27publishDown\x27     => \$entity->getPublishDown(),
            \x27continueSending\x27 => \$entity->getContinueSending(),
        ];

        \$form = \$this->createForm(ScheduleSendType::class, \$data, [\x27action\x27 => \$action]);

        if (\x27POST\x27 === \$request->getMethod()) {
            \$isCancelled = \$this->isFormCancelled(\$form);
            \$isValid     = \$this->isFormValid(\$form);
            if (!\$isCancelled && \$isValid) {
                \$data = \$form->getData();
                if (\$form->get(\x27buttons\x27)->has(\x27apply\x27) && \$this->getFormButton(\$form, [\x27buttons\x27, \x27apply\x27])->isClicked()) {
                    \$entity->setPublishUp(null);
                    \$entity->setPublishDown(null);
                    \$entity->setContinueSending(false);

                    \$this->addFlashMessage(\x27mautic.email.notice.schedule.cancel\x27);
                } else {
                    \$entity->setPublishUp(\$data[\x27publishUp\x27]);
                    \$entity->setPublishDown(\$data[\x27publishDown\x27]);
                    \$entity->setContinueSending(\$data[\x27continueSending\x27] ?? false);
                    \$entity->setIsPublished(true);

                    \$this->addFlashMessage(\x27mautic.email.notice.schedule.sent\x27);
                }

                \$model->saveEntity(\$entity);
            }

            if (\$isValid || \$isCancelled) {
                \$viewParameters = [
                    \x27objectAction\x27 => \x27view\x27,
                    \x27objectId\x27     => \$objectId,
                ];

                return \$this->postActionRedirect(
                    [
                        \x27returnUrl\x27       => \$this->generateUrl(\x27mautic_email_action\x27, \$viewParameters),
                        \x27viewParameters\x27  => \$viewParameters,
                        \x27contentTemplate\x27 => \x27Mautic\\EmailBundle\\Controller\\EmailController::viewAction\x27,
                        \x27passthroughVars\x27 => [
                            \x27mauticContent\x27 => \x27email\x27,
                            \x27closeModal\x27    => 1,
                        ],
                    ]
                );
            }
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27 => \$form->createView(),
                ],
                \x27contentTemplate\x27 => \x27@MauticEmail/Email/schedule.html.twig\x27,
            ]
        );
    }

    /**
     * Generating the modal box content for
     * the send multiple example email option.
     */
    public function sendExampleAction(Request \$request, \$objectId, CorePermissions \$security, EmailModel \$model, LeadModel \$leadModel, FakeContactHelper \$fakeLeadHelper): Response
    {
        \$entity = \$model->getEntity(\$objectId);

        // not found or not allowed
        if (null === \$entity
            || (!\$this->security->hasEntityAccess(
                \x27email:emails:viewown\x27,
                \x27email:emails:viewother\x27,
                \$entity->getCreatedBy()
            ))
        ) {
            return \$this->postActionRedirect(
                [
                    \x27passthroughVars\x27 => [
                        \x27closeModal\x27 => 1,
                        \x27route\x27      => false,
                    ],
                ]
            );
        }

        // Get the quick add form
        \$action = \$this->generateUrl(\x27mautic_email_action\x27, [\x27objectAction\x27 => \x27sendExample\x27, \x27objectId\x27 => \$objectId]);
        \$user   = \$this->user;

        // We have to add prefix to example emails
        \$subject = sprintf(\x27%s %s\x27, static::EXAMPLE_EMAIL_SUBJECT_PREFIX, \$entity->getSubject());
        \$entity->setSubject(\$subject);

        \$form = \$this->createForm(ExampleSendType::class, [\x27emails\x27 => [\x27list\x27 => [\$user->getEmail()]]], [\x27action\x27 => \$action]);

        if (\x27POST\x27 === \$request->getMethod()) {
            \$isCancelled = \$this->isFormCancelled(\$form);
            \$isValid     = \$this->isFormValid(\$form);
            if (!\$isCancelled && \$isValid) {
                \$emails              = \$form[\x27emails\x27]->getData()[\x27list\x27];
                \$previewForContactId = null;

                // Use this contact data to fill email body content
                if (\$form->has(\x27contact_id\x27)) {
                    \$previewForContactId = (int) \$form->getData()[\x27contact_id\x27];
                }

                if (\$previewForContactId
                    && (!\$security->isAdmin()
                        || !\$security->hasEntityAccess(\x27lead:leads:viewown\x27, \x27lead:leads:viewother\x27, \$user->getId())
                    )
                ) {
                    // disallow displaying contact information
                    \$previewForContactId = null;
                }

                if (\$previewForContactId) {
                    // We have one from request parameter
                    \$fields = \$leadModel->getRepository()->getLead(\$previewForContactId);
                    \$fields = \$model->enrichedContactWithCompanies(\$fields);
                }

                if (!isset(\$fields)) {
                    // Prepare a fake contact
                    \$fields = \$fakeLeadHelper->prepareFakeContactWithPrimaryCompany();
                }

                \$errors = [];
                foreach (\$emails as \$email) {
                    if (!empty(\$email)) {
                        \$users = [
                            [
                                // Setting the id, firstname and lastname to null as this is a unknown user
                                \x27id\x27        => \x27\x27,
                                \x27firstname\x27 => \x27\x27,
                                \x27lastname\x27  => \x27\x27,
                                \x27email\x27     => \$email,
                            ],
                        ];

                        // Send to current user
                        \$error = \$model->sendSampleEmailToUser(\$entity, \$users, \$fields, [], [], false);
                        if (count(\$error)) {
                            array_push(\$errors, \$error[0]);
                        }
                    }
                }

                if (0 != count(\$errors)) {
                    \$this->addFlashMessage(implode(\x27; \x27, \$errors));
                } else {
                    \$this->addFlashMessage(\x27mautic.email.notice.test_sent_multiple.success\x27);
                }
            }

            if (\$isValid || \$isCancelled) {
                return \$this->postActionRedirect(
                    [
                        \x27passthroughVars\x27 => [
                            \x27closeModal\x27 => 1,
                            \x27route\x27      => false,
                        ],
                    ]
                );
            }
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27form\x27 => \$form->createView(),
                ],
                \x27contentTemplate\x27 => \x27@MauticEmail/Email/recipients.html.twig\x27,
            ]
        );
    }

    /**
     * @param int \$page
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse|Response
     */
    public function contactsAction(
        Request \$request,
        PageHelperFactoryInterface \$pageHelperFactory,
        \$objectId,
        \$page = 1,
    ) {
        \$permissions = [
            \x27lead:leads:viewown\x27,
            \x27lead:leads:viewother\x27,
            \x27email:emails:viewown\x27,
            \x27email:emails:viewother\x27,
        ];

        return \$this->generateContactsGrid(
            \$request,
            \$pageHelperFactory,
            \$objectId,
            \$page,
            \$permissions,
            \x27email\x27,
            \x27email_stats\x27,
            \x27email\x27,
            \x27email_id\x27
        );
    }

    public function getModelName(): string
    {
        return \x27email\x27;
    }

    protected function getDefaultOrderDirection(): string
    {
        return \x27DESC\x27;
    }

    private function restoreNullifiedFieldsDuringClone(Email \$clonedEmail, Email \$cloningEmail): void
    {
        \$clonedEmail->setTranslationParent(\$cloningEmail->getTranslationParent());
        foreach (\$cloningEmail->getTranslationChildren() as \$translationChild) {
            \$clonedEmail->addTranslationChild(\$translationChild);
        }
        \$clonedEmail->setVariantParent(\$cloningEmail->getVariantParent());
        foreach (\$cloningEmail->getVariantChildren() as \$variantChild) {
            \$clonedEmail->addVariantChild(\$variantChild);
        }
        \$clonedEmail->setSentCount(\$cloningEmail->getSentCount());
        \$clonedEmail->setReadCount(\$cloningEmail->getReadCount());
        \$clonedEmail->setRevision(\$cloningEmail->getRevision());
        \$clonedEmail->setVariantSentCount(\$cloningEmail->getVariantSentCount());
        \$clonedEmail->setVariantReadCount(\$cloningEmail->getVariantReadCount());
        \$clonedEmail->setVariantStartDate(\$cloningEmail->getVariantStartDate());
        \$clonedEmail->setEmailType(\$cloningEmail->getEmailType());
        \$clonedEmail->setDraft(\$cloningEmail->getDraft());
    }

    private function unpublishIfLackingPermission(Email \$entity, CorePermissions \$corePermissions): Email
    {
        \$canPublish = \$corePermissions->hasPublishAccessForEntity(
            \$entity,
            \x27email:emails:publishown\x27,
            \x27email:emails:publishother\x27
        );
        if (\$entity->isNew() && !\$canPublish) {
            \$entity->setIsPublished(false);
        }

        return \$entity;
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
        return "@bundles/EmailBundle/Controller/EmailController.php";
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
        return new Source("", "@bundles/EmailBundle/Controller/EmailController.php", "/var/www/html/mautic/app/bundles/EmailBundle/Controller/EmailController.php");
    }
}
