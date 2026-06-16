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

/* @bundles/CoreBundle/Controller/CommonController.php */
class __TwigTemplate_a4193cad82d6301bd3269b3cafc15d12 extends Template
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

namespace Mautic\\CoreBundle\\Controller;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\Event\\CustomTemplateEvent;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\DataExporterHelper;
use Mautic\\CoreBundle\\Helper\\ExportHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\TrailingSlashHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\AbstractCommonModel;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\PageBundle\\Model\\PageModel;
use Symfony\\Bundle\\FrameworkBundle\\Controller\\AbstractController;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\HttpFoundation\\StreamedResponse;
use Symfony\\Component\\HttpKernel\\Exception\\AccessDeniedHttpException;
use Symfony\\Component\\HttpKernel\\Exception\\BadRequestHttpException;
use Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException;
use Symfony\\Component\\HttpKernel\\HttpKernelInterface;

class CommonController extends AbstractController implements MauticController
{
    use FormThemeTrait;

    protected ?\\Mautic\\UserBundle\\Entity\\User \$user;

    /**
     * @param ModelFactory<object> \$modelFactory
     */
    public function __construct(
        protected ManagerRegistry \$doctrine,
        protected ModelFactory \$modelFactory,
        UserHelper \$userHelper,
        protected CoreParametersHelper \$coreParametersHelper,
        protected EventDispatcherInterface \$dispatcher,
        protected Translator \$translator,
        private FlashBag \$flashBag,
        private ?RequestStack \$requestStack,
        protected ?CorePermissions \$security,
    ) {
        \$this->user = \$userHelper->getUser();
    }

    protected function getCurrentRequest(): Request
    {
        \$request = null !== \$this->requestStack ? \$this->requestStack->getCurrentRequest() : null;

        if (null === \$request) {
            throw new \\RuntimeException(\x27Request is not set.\x27);
        }

        return \$request;
    }

    /**
     * Check if a security level is granted.
     */
    protected function accessGranted(\$level): bool
    {
        return in_array(\$level, \$this->getPermissions());
    }

    /**
     * Override this method in your controller
     * for easy access to the permissions.
     */
    protected function getPermissions(): array
    {
        return [];
    }

    /**
     * Get a model instance from the service container.
     *
     * @param string \$modelNameKey
     *
     * @return AbstractCommonModel<object>
     */
    protected function getModel(\$modelNameKey): \\Mautic\\CoreBundle\\Model\\MauticModelInterface
    {
        return \$this->modelFactory->getModel(\$modelNameKey);
    }

    /**
     * Forwards the request to another controller and include the POST.
     *
     * @param string \$controller The controller name (a string like BlogBundle:Post:index)
     * @param array  \$request    An array of request parameters
     * @param array  \$path       An array of path parameters
     * @param array  \$query      An array of query parameters
     *
     * @return Response A Response instance
     */
    public function forwardWithPost(\$controller, array \$request = [], array \$path = [], array \$query = [])
    {
        \$path[\x27_controller\x27] = \$controller;
        \$subRequest          = \$this->requestStack->getCurrentRequest()->duplicate(\$query, \$request, \$path);

        return \$this->container->get(\x27http_kernel\x27)->handle(\$subRequest, HttpKernelInterface::SUB_REQUEST);
    }

    /**
     * eventAwareRenderView.
     *
     * @param array<string, string> \$parameters
     */
    public function eventAwareRenderView(string &\$contentTemplate, array &\$parameters, ?Request \$request = null): string
    {
        if (\$this->dispatcher->hasListeners(CoreEvents::VIEW_INJECT_CUSTOM_TEMPLATE)) {
            \$event = \$this->dispatcher->dispatch(
                new CustomTemplateEvent(\$request, \$contentTemplate, \$parameters),
                CoreEvents::VIEW_INJECT_CUSTOM_TEMPLATE
            );

            \$contentTemplate   = \$event->getTemplate();
            \$parameters        = \$event->getVars(); // @phpstan-ignore parameterByRef.type
        }

        // It\x27s not uncommon that the vars are array of mixed. Not just strings. I beliveve this is Symfony\x27s issue.
        return \$this->renderView(\$contentTemplate, \$parameters); // @phpstan-ignore parameterByRef.type
    }

    /**
     * Determines if ajax content should be returned or direct content (page refresh).
     *
     * @param array \$args
     */
    public function delegateView(\$args): Response
    {
        \$request = \$this->getCurrentRequest();
        \$bundle  = \$request->query->get(\x27bundle\x27);
        \$bundle  = \$bundle ? strtolower(InputHelper::alphanum(\$bundle)) : \x27\x27;

        // Used for error handling
        defined(\x27MAUTIC_DELEGATE_VIEW\x27) || define(\x27MAUTIC_DELEGATE_VIEW\x27, 1);

        if (!is_array(\$args)) {
            \$args = [
                \x27contentTemplate\x27 => \$args,
                \x27passthroughVars\x27 => [
                    \x27mauticContent\x27 => \$bundle,
                ],
            ];
        }

        if (!isset(\$args[\x27viewParameters\x27][\x27currentRoute\x27]) && isset(\$args[\x27passthroughVars\x27][\x27route\x27])) {
            \$args[\x27viewParameters\x27][\x27currentRoute\x27] = \$args[\x27passthroughVars\x27][\x27route\x27];
        }

        if (!isset(\$args[\x27passthroughVars\x27][\x27inBuilder\x27]) && \$inBuilder = \$request->get(\x27inBuilder\x27)) {
            \$args[\x27passthroughVars\x27][\x27inBuilder\x27] = (bool) \$inBuilder;
        }

        if (!isset(\$args[\x27viewParameters\x27][\x27mauticContent\x27])) {
            if (isset(\$args[\x27passthroughVars\x27][\x27mauticContent\x27])) {
                \$mauticContent = \$args[\x27passthroughVars\x27][\x27mauticContent\x27];
            } else {
                \$mauticContent = \$bundle;
            }
            \$args[\x27viewParameters\x27][\x27mauticContent\x27] = \$mauticContent;
        }

        if (\$request->isXmlHttpRequest() && !\$request->get(\x27ignoreAjax\x27, false)) {
            return \$this->ajaxAction(\$request, \$args);
        }

        \$parameters = \$args[\x27viewParameters\x27] ?? [];
        \$template   = \$args[\x27contentTemplate\x27];

        \$code     = \$args[\x27responseCode\x27] ?? 200;
        \$response = new Response(\x27\x27, \$code);

        if (\$this->dispatcher->hasListeners(CoreEvents::VIEW_INJECT_CUSTOM_TEMPLATE)) {
            \$event = \$this->dispatcher->dispatch(
                new CustomTemplateEvent(\$request, \$template, \$parameters),
                CoreEvents::VIEW_INJECT_CUSTOM_TEMPLATE
            );

            \$template   = \$event->getTemplate();
            \$parameters = \$event->getVars();
        }

        \$parameters[\x27mauticTemplate\x27] = \$template;

        \$parameters[\x27mauticTemplateVars\x27] = \$parameters;

        return \$this->render(\$template, \$parameters, \$response);
    }

    /**
     * Determines if a redirect response should be returned or a Json response directing the ajax call to force a page
     * refresh.
     *
     * @return JsonResponse|RedirectResponse
     */
    public function delegateRedirect(\$url)
    {
        \$request = \$this->getCurrentRequest();

        if (\$request->isXmlHttpRequest()) {
            return new JsonResponse([\x27redirect\x27 => \$url]);
        }

        return \$this->redirect(\$url);
    }

    /**
     * Redirects URLs with trailing slashes in order to prevent 404s.
     */
    public function removeTrailingSlashAction(Request \$request, TrailingSlashHelper \$trailingSlashHelper): RedirectResponse
    {
        return \$this->redirect(\$trailingSlashHelper->getSafeRedirectUrl(\$request), 301);
    }

    /**
     * Redirects /s and /s/ to /s/dashboard.
     */
    public function redirectSecureRootAction(): RedirectResponse
    {
        return \$this->redirectToRoute(\x27mautic_dashboard_index\x27, [], 301);
    }

    /**
     * Redirects controller if not ajax or retrieves html output for ajax request.
     *
     * @param array \$args [returnUrl, viewParameters, contentTemplate, passthroughVars, flashes, forwardController]
     */
    public function postActionRedirect(array \$args = []): RedirectResponse|Response
    {
        \$request = \$this->getCurrentRequest();

        \$returnUrl = array_key_exists(\x27returnUrl\x27, \$args) ? \$args[\x27returnUrl\x27] : \$this->generateUrl(\x27mautic_dashboard_index\x27);
        \$flashes   = array_key_exists(\x27flashes\x27, \$args) ? \$args[\x27flashes\x27] : [];

        // forward the controller by default
        \$args[\x27forwardController\x27] = (array_key_exists(\x27forwardController\x27, \$args)) ? \$args[\x27forwardController\x27] : true;

        if (!empty(\$flashes)) {
            foreach (\$flashes as \$flash) {
                \$this->addFlashMessage(
                    \$flash[\x27msg\x27],
                    !empty(\$flash[\x27msgVars\x27]) ? \$flash[\x27msgVars\x27] : [],
                    !empty(\$flash[\x27type\x27]) ? \$flash[\x27type\x27] : \x27notice\x27,
                    !empty(\$flash[\x27domain\x27]) ? \$flash[\x27domain\x27] : \x27flashes\x27
                );
            }
        }

        if (isset(\$args[\x27passthroughVars\x27][\x27closeModal\x27])) {
            \$args[\x27passthroughVars\x27][\x27updateMainContent\x27] = true;
        }

        if (!\$request->isXmlHttpRequest() || !empty(\$args[\x27ignoreAjax\x27])) {
            \$code = \$args[\x27responseCode\x27] ?? 302;

            return \$this->redirect(\$returnUrl, \$code);
        }

        // load by ajax
        return \$this->ajaxAction(\$request, \$args);
    }

    /**
     * Generates html for ajax request.
     *
     * @param array \$args [parameters, contentTemplate, passthroughVars, forwardController]
     */
    public function ajaxAction(Request \$request, \$args = []): Response
    {
        defined(\x27MAUTIC_AJAX_VIEW\x27) || define(\x27MAUTIC_AJAX_VIEW\x27, 1);

        \$parameters      = array_key_exists(\x27viewParameters\x27, \$args) ? \$args[\x27viewParameters\x27] : [];
        \$contentTemplate = array_key_exists(\x27contentTemplate\x27, \$args) ? \$args[\x27contentTemplate\x27] : \x27\x27;
        \$passthrough     = array_key_exists(\x27passthroughVars\x27, \$args) ? \$args[\x27passthroughVars\x27] : [];
        \$forward         = array_key_exists(\x27forwardController\x27, \$args) ? \$args[\x27forwardController\x27] : false;
        \$code            = array_key_exists(\x27responseCode\x27, \$args) ? \$args[\x27responseCode\x27] : 200;

        /*
         * Return json response if this is a modal
         */
        if (!empty(\$passthrough[\x27closeModal\x27]) && empty(\$passthrough[\x27updateModalContent\x27]) && empty(\$passthrough[\x27updateMainContent\x27])) {
            return new JsonResponse(\$passthrough);
        }

        // set the route to the returnUrl
        if (empty(\$passthrough[\x27route\x27]) && !empty(\$args[\x27returnUrl\x27])) {
            \$passthrough[\x27route\x27] = \$args[\x27returnUrl\x27];
        }

        if (!empty(\$passthrough[\x27route\x27])) {
            // Add the ajax route to the request so that the desired route is fed to plugins rather than the current request
            \$baseUrl       = \$request->getBaseUrl();
            \$routePath     = str_replace(\$baseUrl, \x27\x27, \$passthrough[\x27route\x27]);
            \$ajaxRouteName = false;

            try {
                \$routeParams   = \$this->container->get(\x27router\x27)->match(\$routePath);
                \$ajaxRouteName = \$routeParams[\x27_route\x27];

                \$request->attributes->set(\x27ajaxRoute\x27,
                    [
                        \x27_route\x27        => \$ajaxRouteName,
                        \x27_route_params\x27 => \$routeParams,
                    ]
                );
            } catch (\\Exception) {
                // do nothing
            }

            // breadcrumbs may fail as it will retrieve the crumb path for currently loaded URI so we must override
            \$request->query->set(\x27overrideRouteUri\x27, \$passthrough[\x27route\x27]);
            if (\$ajaxRouteName) {
                if (isset(\$routeParams[\x27objectAction\x27])) {
                    // action urls share same route name so tack on the action to differentiate
                    \$ajaxRouteName .= \"|{\$routeParams[\x27objectAction\x27]}\";
                }
                \$request->query->set(\x27overrideRouteName\x27, \$ajaxRouteName);
            }
        }

        // Ajax call so respond with json
        \$newContent = \x27\x27;
        \$ignoreAjax = \$request->get(\x27ignoreAjax\x27, false); // get the value here as the forward can overwrite it.
        if (\$contentTemplate) {
            if (\$forward) {
                // the content is from another controller action so we must retrieve the response from it instead of
                // directly parsing the template
                \$query                 = [\x27ignoreAjax\x27 => true, \x27subrequest\x27 => true];
                \$parameters[\x27request\x27] = \$request;
                \$newContentResponse    = \$this->forward(\$contentTemplate, \$parameters, \$query);
                if (\$newContentResponse instanceof RedirectResponse) {
                    \$passthrough[\x27redirect\x27] = \$newContentResponse->getTargetUrl();
                    \$passthrough[\x27route\x27]    = false;
                } else {
                    \$newContent = \$newContentResponse->getContent();
                }
            } else {
                \$parameters[\x27mauticTemplate\x27]     = \$contentTemplate;
                \$parameters[\x27mauticTemplateVars\x27] = \$parameters;

                \$GLOBALS[\x27MAUTIC_AJAX_DIRECT_RENDER\x27] = 1; // for error handling
                \$newContent                           = \$this->eventAwareRenderView(\$contentTemplate, \$parameters, \$request);

                unset(\$GLOBALS[\x27MAUTIC_AJAX_DIRECT_RENDER\x27]);
            }
        }

        // there was a redirect within the controller leading to a double call of this function so just return the content
        // to prevent newContent from being json
        if (\$ignoreAjax) {
            return new Response(\$newContent, \$code);
        }

        // render flashes
        \$passthrough[\x27flashes\x27] = \$this->getFlashContent();

        if (!defined(\x27MAUTIC_INSTALLER\x27)) {
            // Prevent error in case installer is loaded via dev environment
            \$passthrough[\x27notifications\x27] = \$this->getNotificationContent();
        }

        \$tmpl = \$parameters[\x27tmpl\x27] ?? \$request->get(\x27tmpl\x27, \x27index\x27);
        if (\x27index\x27 == \$tmpl) {
            \$updatedContent = [];
            if (!empty(\$newContent)) {
                \$updatedContent[\x27newContent\x27] = \$newContent;
            }

            \$dataArray = array_merge(
                \$passthrough,
                \$updatedContent
            );
        } else {
            // just retrieve the content
            \$dataArray = array_merge(
                \$passthrough,
                [\x27newContent\x27 => \$newContent]
            );
        }

        if (\$newContent instanceof Response) {
            \$response = \$newContent;
        } else {
            \$response = new JsonResponse(\$dataArray, \$code);
        }

        return \$response;
    }

    /**
     * Get\x27s the content of error page.
     *
     * @return Response
     */
    public function renderException(\\Exception \$e)
    {
        \$request = \$this->getCurrentRequest();

        \$parameters = [\x27exception\x27 => \$e];
        \$query      = [\x27ignoreAjax\x27 => true, \x27subrequest\x27 => true];

        return \$this->forwardWithPost(
            \x27Mautic\\CoreBundle\\Controller\\ExceptionController::showAction\x27,
            \$request->request->all(),
            \$parameters,
            array_merge(\$query, \$request->query->all())
        );
    }

    /**
     * Executes an action defined in route.
     *
     * @param string \$objectAction
     * @param int    \$objectId
     * @param int    \$objectSubId
     * @param string \$objectModel
     *
     * @return Response
     */
    public function executeAction(Request \$request, \$objectAction, \$objectId = 0, \$objectSubId = 0, \$objectModel = \x27\x27)
    {
        if (method_exists(\$this, \$objectAction.\x27Action\x27)) {
            return \$this->forward(
                static::class.\x27::\x27.\$objectAction.\x27Action\x27,
                array_merge(
                    [
                        \x27objectId\x27    => \$objectId,
                        \x27objectModel\x27 => \$objectModel,
                    ],
                    \$request->attributes->all(),
                ),
                \$request->query->all()
            );
        }

        return \$this->notFound();
    }

    /**
     * Generates access denied message.
     *
     * @param bool   \$batch Flag if a batch action is being performed
     * @param string \$msg   Message that is logged
     *
     * @return JsonResponse|RedirectResponse|array
     *
     * @throws AccessDeniedHttpException
     */
    public function accessDenied(\$batch = false, \$msg = \x27mautic.core.url.error.401\x27)
    {
        \$request = \$this->getCurrentRequest();

        \$anonymous = \$this->security->isAnonymous();

        if (\$anonymous || !\$batch) {
            throw new AccessDeniedHttpException(\$this->translator->trans(\$msg, [\x27%url%\x27 => \$request->getRequestUri()]));
        }

        if (\$batch) {
            return [
                \x27type\x27 => \x27error\x27,
                \x27msg\x27  => \$this->translator->trans(\x27mautic.core.error.accessdenied\x27, [], \x27flashes\x27),
            ];
        }
    }

    /**
     * Generate 404 not found message.
     *
     * @param string \$msg
     *
     * @return Response
     */
    public function notFound(\$msg = \x27mautic.core.url.error.404\x27)
    {
        \$request = \$this->getCurrentRequest();
        \$page404 = \$this->coreParametersHelper->get(\x27404_page\x27);
        if (!empty(\$page404)) {
            \$pageModel = \$this->getModel(\x27page\x27);
            \\assert(\$pageModel instanceof PageModel);
            \$page = \$pageModel->getEntity(\$page404);
            if (!empty(\$page) && \$page->getIsPublished() && !empty(\$page->getCustomHtml())) {
                \$slug     = \$pageModel->generateSlug(\$page);
                \$response = \$this->forward(
                    \x27Mautic\\PageBundle\\Controller\\PublicController::indexAction\x27,
                    [
                        \x27slug\x27            => \$slug,
                        \x27ignore_mismatch\x27 => true,
                    ]
                );

                return new Response(\$response->getContent(), Response::HTTP_NOT_FOUND, \$response->headers->all());
            }
        }

        return \$this->renderException(
            new NotFoundHttpException(
                \$this->translator->trans(\$msg,
                    [
                        \x27%url%\x27 => \$request->getRequestUri(),
                    ]
                )
            )
        );
    }

    /**
     * Returns a json encoded access denied error for modal windows.
     *
     * @param string \$msg
     */
    public function modalAccessDenied(\$msg = \x27mautic.core.error.accessdenied\x27): JsonResponse
    {
        return new JsonResponse([
            \x27error\x27 => \$this->translator->trans(\$msg, [], \x27flashes\x27),
        ]);
    }

    /**
     * Updates list filters, order, limit.
     *
     * @param string|null \$name
     */
    protected function setListFilters(\$name = null)
    {
        \$request = \$this->getCurrentRequest();

        \$session = \$request->getSession();

        if (empty(\$name)) {
            \$name = InputHelper::clean(\$request->query->get(\x27name\x27));
        }
        \$name = \x27mautic.\x27.\$name;

        if (false === \$request->query->has(\x27orderby\x27) && false === \$session->has(\"\$name.orderbydir\")) {
            \$session->set(\"\$name.orderbydir\", \$this->getDefaultOrderDirection());
        }

        if (\$request->query->has(\x27orderby\x27)) {
            \$orderBy = InputHelper::clean(\$request->query->get(\x27orderby\x27), true);
            \$dir     = \$session->get(\"\$name.orderbydir\", \x27ASC\x27);
            \$dir     = \$orderBy === \$session->get(\"\$name.orderby\") || false == \$session->has(\"\$name.orderby\") ? ((\x27ASC\x27 == \$dir) ? \x27DESC\x27 : \x27ASC\x27) : \$dir;
            \$session->set(\"\$name.orderby\", \$orderBy);
            \$session->set(\"\$name.orderbydir\", \$dir);
        }

        if (\$request->query->has(\x27limit\x27)) {
            \$limit = (int) \$request->query->get(\x27limit\x27);
            \$session->set(\"\$name.limit\", \$limit);
        }

        if (\$request->query->has(\x27filterby\x27)) {
            \$filter  = InputHelper::clean(\$request->query->get(\x27filterby\x27), true);
            \$value   = InputHelper::clean(\$request->query->get(\x27value\x27), true);
            \$filters = \$session->get(\"\$name.filters\", []);

            if (\x27\x27 == \$value) {
                if (isset(\$filters[\$filter])) {
                    unset(\$filters[\$filter]);
                }
            } else {
                \$filters[\$filter] = [
                    \x27column\x27 => \$filter,
                    \x27expr\x27   => \x27like\x27,
                    \x27value\x27  => \$value,
                    \x27strict\x27 => false,
                ];
            }

            \$session->set(\"\$name.filters\", \$filters);
        }
    }

    /**
     * Renders flashes\x27 HTML.
     */
    protected function getFlashContent(): string
    {
        return \$this->renderView(\x27@MauticCore/Notification/flash_messages.html.twig\x27);
    }

    /**
     * Renders notification info for ajax.
     */
    protected function getNotificationContent(?Request \$request = null): array
    {
        if (null === \$request) {
            \$request = \$this->getCurrentRequest();
        }

        \$afterId = \$request->get(\x27mauticLastNotificationId\x27, null);

        /** @var \\Mautic\\CoreBundle\\Model\\NotificationModel \$model */
        \$model = \$this->getModel(\x27core.notification\x27);

        [\$notifications, \$showNewIndicator, \$updateMessage] = \$model->getNotificationContent(\$afterId, false, 200);

        \$lastNotification = reset(\$notifications);

        return [
            \x27content\x27 => (\$notifications || \$updateMessage) ? \$this->renderView(\x27@MauticCore/Notification/notification_messages.html.twig\x27, [
                \x27notifications\x27 => \$notifications,
                \x27updateMessage\x27 => \$updateMessage,
            ]) : \x27\x27,
            \x27lastId\x27              => (!empty(\$lastNotification)) ? \$lastNotification[\x27id\x27] : \$afterId,
            \x27hasNewNotifications\x27 => \$showNewIndicator,
            \x27updateAvailable\x27     => (!empty(\$updateMessage)),
        ];
    }

    /**
     * @param string       \$message
     * @param array<mixed> \$messageVars
     * @param string|null  \$level
     * @param string|null  \$domain
     * @param bool|null    \$addNotification
     */
    public function addFlashMessage(\$message, \$messageVars = [], \$level = FlashBag::LEVEL_NOTICE, \$domain = \x27flashes\x27, \$addNotification = false): void
    {
        \$this->flashBag->add(\$message, \$messageVars, \$level, \$domain, \$addNotification);
    }

    /**
     * @param array|\\Iterator \$toExport
     */
    public function exportResultsAs(\$toExport, \$type, \$filename, ExportHelper \$exportHelper): StreamedResponse
    {
        if (!in_array(\$type, \$exportHelper->getSupportedExportTypes())) {
            throw new BadRequestHttpException(\$this->translator->trans(\x27mautic.error.invalid.export.type\x27, [\x27%type%\x27 => \$type]));
        }

        \$dateFormat = \$this->coreParametersHelper->get(\x27date_format_dateonly\x27);
        \$dateFormat = str_replace(\x27--\x27, \x27-\x27, preg_replace(\x27/[^a-zA-Z]/\x27, \x27-\x27, \$dateFormat));
        \$filename   = strtolower(\$filename.\x27_\x27.(new \\DateTime())->format(\$dateFormat).\x27.\x27.\$type);
        if (empty(\$toExport)) {
            \$toExport[] = [\$this->translator->trans(\x27mautic.core.noresults.header\x27)];
        }

        return \$exportHelper->exportDataAs(\$toExport, \$type, \$filename);
    }

    /**
     * Standard function to generate an array of data via any model\x27s \"getEntities\" method.
     *
     * Overwrite in your controller if required.
     *
     * @param AbstractCommonModel<object> \$model
     *
     * @return array
     */
    protected function getDataForExport(AbstractCommonModel \$model, array \$args, ?callable \$resultsCallback = null, ?int \$start = 0)
    {
        \$data = new DataExporterHelper();

        return \$data->getDataForExport(\$start, \$model, \$args, \$resultsCallback);
    }

    /**
     * @return string
     */
    protected function getDefaultOrderDirection()
    {
        return \x27ASC\x27;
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
        return "@bundles/CoreBundle/Controller/CommonController.php";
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
        return new Source("", "@bundles/CoreBundle/Controller/CommonController.php", "/var/www/html/mautic/app/bundles/CoreBundle/Controller/CommonController.php");
    }
}
