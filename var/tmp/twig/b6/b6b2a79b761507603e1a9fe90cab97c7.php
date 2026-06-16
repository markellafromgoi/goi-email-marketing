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

/* @bundles/CoreBundle/Controller/AjaxController.php */
class __TwigTemplate_539e24cc529e41de285a1ff5b904386d extends Template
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

use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\Event\\CustomTemplateEvent;
use Mautic\\CoreBundle\\Event\\GlobalSearchEvent;
use Mautic\\CoreBundle\\Exception\\RecordNotUnpublishedException;
use Mautic\\CoreBundle\\Factory\\IpLookupFactory;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\IpLookup\\AbstractLocalDataLookup;
use Mautic\\CoreBundle\\IpLookup\\AbstractLookup;
use Mautic\\CoreBundle\\IpLookup\\IpLookupFormInterface;
use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\CoreBundle\\Service\\SearchCommandListInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\PropertyAccess\\PropertyAccess;
use Symfony\\Component\\Security\\Core\\Authorization\\AuthorizationCheckerInterface;

class AjaxController extends CommonController
{
    /**
     * @param array \$dataArray
     * @param int   \$statusCode
     * @param bool  \$addIgnoreWdt
     *
     * @throws \\Exception
     */
    protected function sendJsonResponse(\$dataArray, \$statusCode = null, \$addIgnoreWdt = true): JsonResponse
    {
        \$response = new JsonResponse();

        if (\x27dev\x27 == \$this->getParameter(\x27kernel.environment\x27) && \$addIgnoreWdt) {
            \$dataArray[\x27ignore_wdt\x27] = 1;
        }

        if (null !== \$statusCode) {
            \$response->setStatusCode(\$statusCode);
        }

        \$response->setData(\$dataArray);

        return \$response;
    }

    /**
     * Executes an action requested via ajax.
     *
     * @return Response
     */
    public function delegateAjaxAction(
        Request \$request,
        AuthorizationCheckerInterface \$authorizationChecker,
    ) {
        // process ajax actions
        \$action     = \$request->get(\x27action\x27);
        \$bundleName = null;
        if (empty(\$action)) {
            // check POST
            \$action = \$request->request->get(\x27action\x27);
        }

        if (\$authorizationChecker->isGranted(\x27IS_AUTHENTICATED_REMEMBERED\x27)) {
            if (str_contains(\$action, \x27:\x27)) {
                // call the specified bundle\x27s ajax action
                \$parts     = explode(\x27:\x27, \$action);
                \$namespace = \x27Mautic\x27;

                if (3 == count(\$parts) && \x27plugin\x27 == \$parts[\x270\x27]) {
                    \$namespace = \x27MauticPlugin\x27;
                    array_shift(\$parts);
                }

                if (2 == count(\$parts)) {
                    \$bundleName = \$parts[0];
                    \$bundle     = ucfirst(\$bundleName);
                    \$action     = \$parts[1];

                    if (!\$classExists = class_exists(\$namespace.\x27\\\\\x27.\$bundle.\x27Bundle\\\\Controller\\\\AjaxController\x27)) {
                        // Check if a plugin is prefixed with Mautic
                        \$bundle      = \x27Mautic\x27.\$bundle;
                        \$classExists = class_exists(\$namespace.\x27\\\\\x27.\$bundle.\x27Bundle\\\\Controller\\\\AjaxController\x27);
                    }

                    if (\$classExists) {
                        return \$this->forwardWithPost(
                            \$namespace.\x27\\\\\x27.\$bundle.\x27Bundle\\\\Controller\\\\AjaxController::executeAjaxAction\x27,
                            \$request->request->all(),
                            [
                                \x27action\x27  => \$action,
                                \x27bundle\x27  => \$bundleName,
                            ],
                            \$request->query->all()
                        );
                    }
                }
            }

            return \$this->executeAjaxAction(\$request, \$action, \$bundleName);
        }

        return \$this->sendJsonResponse([\x27success\x27 => 0]);
    }

    /**
     * @return Response
     */
    public function executeAjaxAction(
        Request \$request,
        \$action,
        \$bundle = null,
    ) {
        if (method_exists(\$this, \$action.\x27Action\x27)) {
            return \$this->forwardWithPost(
                static::class.\x27::\x27.\$action.\x27Action\x27,
                \$request->request->all(),
                [
                    \x27action\x27  => \$action,
                    \x27bundle\x27  => \$bundle,
                ],
                \$request->query->all()
            );
        }

        return \$this->sendJsonResponse([\x27success\x27 => 0]);
    }

    public function globalSearchAction(Request \$request): JsonResponse
    {
        \$dataArray = [\x27success\x27 => 1];
        \$searchStr = \$request->query->get(\x27global_search\x27, \x27\x27);
        \$request->getSession()->set(\x27mautic.global_search\x27, \$searchStr);

        \$event = new GlobalSearchEvent(\$searchStr, \$this->translator);
        \$this->dispatcher->dispatch(\$event, CoreEvents::GLOBAL_SEARCH);

        \$dataArray[\x27newContent\x27] = \$this->renderView(
            \x27@MauticCore/GlobalSearch/results.html.twig\x27,
            [\x27results\x27 => \$event->getResults()]
        );

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function commandListAction(Request \$request): JsonResponse
    {
        \$model      = InputHelper::clean(\$request->query->get(\x27model\x27));
        \$commands   = \$this->getModel(\$model)->getCommandList();
        \$dataArray  = [];
        \$translator = \$this->translator;
        foreach (\$commands as \$k => \$c) {
            if (is_array(\$c)) {
                foreach (\$c as \$subc) {
                    \$command = \$translator->trans(\$k);
                    \$command = (!str_contains(\$command, \x27:\x27)) ? \$command.\x27:\x27 : \$command;

                    \$dataArray[\$command.\$translator->trans(\$subc)] = [\x27value\x27 => \$command.\$translator->trans(\$subc)];
                }
            } else {
                \$command = \$translator->trans(\$c);
                \$command = (!str_contains(\$command, \x27:\x27)) ? \$command.\x27:\x27 : \$command;

                \$dataArray[\$command] = [\x27value\x27 => \$command];
            }
        }
        sort(\$dataArray);

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function globalCommandListAction(SearchCommandListInterface \$searchCommandList): JsonResponse
    {
        \$allCommands = \$searchCommandList->getList();
        \$translator  = \$this->translator;
        \$dataArray   = [];
        \$dupChecker  = [];
        foreach (\$allCommands as \$commands) {
            // @todo if/when figure out a way for typeahead dynamic headers
            // \$header = \$translator->trans(\$header);
            // \$dataArray[\$header] = array();
            foreach (\$commands as \$k => \$c) {
                if (is_array(\$c)) {
                    \$command = \$translator->trans(\$k);
                    \$command = (!str_contains(\$command, \x27:\x27)) ? \$command.\x27:\x27 : \$command;

                    foreach (\$c as \$subc) {
                        \$subcommand = \$command.\$translator->trans(\$subc);
                        if (!in_array(\$subcommand, \$dupChecker)) {
                            \$dataArray[]  = [\x27value\x27 => \$subcommand];
                            \$dupChecker[] = \$subcommand;
                        }
                    }
                } else {
                    \$command = \$translator->trans(\$k);
                    \$command = (!str_contains(\$command, \x27:\x27)) ? \$command.\x27:\x27 : \$command;

                    if (!in_array(\$command, \$dupChecker)) {
                        \$dataArray[]  = [\x27value\x27 => \$command];
                        \$dupChecker[] = \$command;
                    }
                }
            }
            // sort(\$dataArray[\$header]);
        }
        // ksort(\$dataArray);
        sort(\$dataArray);

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function togglePublishStatusAction(Request \$request): JsonResponse
    {
        \$dataArray      = [\x27success\x27 => 0];
        \$name           = InputHelper::clean(\$request->request->get(\x27model\x27));
        \$id             = InputHelper::clean(\$request->request->get(\x27id\x27));
        \$customToggle   = InputHelper::clean(\$request->request->get(\x27customToggle\x27));
        \$model          = \$this->getModel(\$name);
        \$status         = Response::HTTP_OK;

        \$post = \$request->request->all();
        unset(\$post[\x27model\x27], \$post[\x27id\x27], \$post[\x27action\x27]);
        if (!empty(\$post)) {
            \$extra = http_build_query(\$post);
        } else {
            \$extra = \x27\x27;
        }

        \$entity = \$model->getEntity(\$id);
        if (null !== \$entity) {
            \$permissionBase = \$model->getPermissionBase();

            \$security  = \$this->security;
            \$createdBy = (method_exists(\$entity, \x27getCreatedBy\x27)) ? \$entity->getCreatedBy() : null;

            if (\$security->checkPermissionExists(\$permissionBase.\x27:publishown\x27)) {
                \$hasPermission = \$security->hasEntityAccess(\$permissionBase.\x27:publishown\x27, \$permissionBase.\x27:publishother\x27, \$createdBy);
            } elseif (\$security->checkPermissionExists(\$permissionBase.\x27:publish\x27)) {
                \$hasPermission = \$security->isGranted(\$permissionBase.\x27:publish\x27);
            } elseif (\$security->checkPermissionExists(\$permissionBase.\x27:manage\x27)) {
                \$hasPermission = \$security->isGranted(\$permissionBase.\x27:manage\x27);
            } elseif (\$security->checkPermissionExists(\$permissionBase.\x27:full\x27)) {
                \$hasPermission = \$security->isGranted(\$permissionBase.\x27:full\x27);
            } elseif (\$security->checkPermissionExists(\$permissionBase.\x27:editown\x27)) {
                \$hasPermission = \$security->hasEntityAccess(\$permissionBase.\x27:editown\x27, \$permissionBase.\x27:editother\x27, \$createdBy);
            } elseif (\$security->checkPermissionExists(\$permissionBase.\x27:edit\x27)) {
                \$hasPermission = \$security->isGranted(\$permissionBase.\x27:edit\x27);
            } else {
                \$hasPermission = false;
            }

            if (\$hasPermission) {
                try {
                    \$dataArray[\x27success\x27] = 1;
                    // toggle permission state
                    if (\$customToggle) {
                        \$accessor = PropertyAccess::createPropertyAccessor();
                        \$accessor->setValue(\$entity, \$customToggle, !\$accessor->getValue(\$entity, \$customToggle));
                        \$model->getRepository()->saveEntity(\$entity);
                    } else {
                        \\assert(\$model instanceof FormModel);
                        \$refresh = \$model->togglePublishStatus(\$entity);
                    }
                    if (!empty(\$refresh)) {
                        \$dataArray[\x27reload\x27] = 1;
                    } else {
                        // get updated icon HTML
                        \$html = \$this->renderView(
                            \x27@MauticCore/Helper/publishstatus_icon.html.twig\x27,
                            [
                                \x27item\x27  => \$entity,
                                \x27model\x27 => \$name,
                                \x27query\x27 => \$extra,
                                \x27size\x27  => \$post[\x27size\x27] ?? \x27\x27,
                            ]
                        );
                        \$dataArray[\x27statusHtml\x27] = \$html;
                    }
                } catch (RecordNotUnpublishedException \$exception) {
                    \$this->addFlash(FlashBag::LEVEL_ERROR, \$exception->getMessage());
                    \$status = Response::HTTP_UNPROCESSABLE_ENTITY;
                }
            } else {
                \$this->addFlashMessage(\x27mautic.core.error.access.denied\x27);
                \$status = Response::HTTP_FORBIDDEN;
            }
        }

        \$dataArray[\x27flashes\x27] = \$this->getFlashContent();

        return \$this->sendJsonResponse(\$dataArray, \$status);
    }

    /**
     * Unlock an entity locked by the current user.
     */
    public function unlockEntityAction(Request \$request): JsonResponse
    {
        \$dataArray   = [\x27success\x27 => 0];
        \$name        = InputHelper::clean(\$request->request->get(\x27model\x27));
        \$id          = (int) \$request->request->get(\x27id\x27);
        \$extra       = InputHelper::clean(\$request->request->all()[\x27parameter\x27]);
        \$model       = \$this->getModel(\$name);
        \$entity      = \$model->getEntity(\$id);
        \$currentUser = \$this->user;

        if (method_exists(\$entity, \x27getCheckedOutBy\x27)) {
            \$checkedOut = \$entity->getCheckedOutBy();
            if (!empty(\$checkedOut) && \$checkedOut === \$currentUser->getId()) {
                // entity exists, is checked out, and is checked out by the current user so go ahead and unlock
                \\assert(\$model instanceof FormModel);
                \$model->unlockEntity(\$entity, \$extra);
                \$dataArray[\x27success\x27] = 1;
            }
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    public function clearNotificationAction(Request \$request): JsonResponse
    {
        \$id = (int) \$request->get(\x27id\x27, 0);

        /** @var \\Mautic\\CoreBundle\\Model\\NotificationModel \$model */
        \$model = \$this->getModel(\x27core.notification\x27);
        \$model->clearNotification(\$id, 200);

        return \$this->sendJsonResponse([\x27success\x27 => 1]);
    }

    public function getBuilderTokensAction(Request \$request): JsonResponse
    {
        \$tokens = [];

        if (method_exists(\$this, \x27getBuilderTokens\x27)) {
            \$query  = \$request->get(\x27query\x27);
            \$tokens = \$this->getBuilderTokens(\$query);
        }

        return \$this->sendJsonResponse(\$tokens);
    }

    /**
     * Fetch remote data store.
     */
    public function downloadIpLookupDataStoreAction(Request \$request, IpLookupFactory \$ipServiceFactory): JsonResponse
    {
        \$dataArray = [\x27success\x27 => 0];

        if (\$request->request->has(\x27service\x27)) {
            \$serviceName = \$request->request->get(\x27service\x27);
            \$serviceAuth = \$request->request->get(\x27auth\x27);

            \$ipService = \$ipServiceFactory->getService(\$serviceName, \$serviceAuth);

            if (\$ipService instanceof AbstractLocalDataLookup) {
                if (\$ipService->downloadRemoteDataStore()) {
                    \$dataArray[\x27success\x27] = 1;
                    \$dataArray[\x27message\x27] = \$this->translator->trans(\x27mautic.core.success\x27);
                } else {
                    \$remoteUrl = \$ipService->getRemoteDateStoreDownloadUrl();
                    \$localPath = \$ipService->getLocalDataStoreFilepath();

                    if (\$remoteUrl && \$localPath) {
                        \$dataArray[\x27error\x27] = \$this->translator->trans(
                            \x27mautic.core.ip_lookup.remote_fetch_error\x27,
                            [
                                \x27%remoteUrl%\x27 => \$remoteUrl,
                                \x27%localPath%\x27 => \$localPath,
                            ]
                        );
                    } else {
                        \$dataArray[\x27error\x27] = \$this->translator->trans(
                            \x27mautic.core.ip_lookup.remote_fetch_error_generic\x27
                        );
                    }
                }
            }
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    /**
     * Fetch IP Lookup form.
     */
    public function getIpLookupFormAction(Request \$request, FormFactoryInterface \$formFactory, IpLookupFactory \$ipServiceFactory): JsonResponse
    {
        \$dataArray = [\x27html\x27 => \x27\x27, \x27attribution\x27 => \x27\x27];

        if (\$request->request->has(\x27service\x27)) {
            \$serviceName = \$request->request->get(\x27service\x27);

            \$ipService = \$ipServiceFactory->getService(\$serviceName);

            if (\$ipService instanceof AbstractLookup) {
                \$dataArray[\x27attribution\x27] = \$ipService->getAttribution();
                if (\$ipService instanceof IpLookupFormInterface) {
                    if (\$formType = \$ipService->getConfigFormService()) {
                        \$themes   = \$ipService->getConfigFormThemes();
                        \$themes[] = \x27@MauticCore/FormTheme/Config/config_layout.html.twig\x27;

                        \$form = \$formFactory->create(\$formType, [], [\x27ip_lookup_service\x27 => \$ipService]);
                        \$html = \$this->renderView(
                            \x27@MauticCore/FormTheme/Config/ip_lookup_config_row.html.twig\x27,
                            [
                                \x27form\x27       => \$form->createView(),
                                \x27formThemes\x27 => \$themes,
                            ]
                        );

                        \$html              = str_replace(\$formType.\x27_\x27, \x27config_coreconfig_ip_lookup_config_\x27, \$html);
                        \$html              = str_replace(\$formType, \x27config[coreconfig][ip_lookup_config]\x27, \$html);
                        \$dataArray[\x27html\x27] = \$html;
                    }
                }
            }
        }

        return \$this->sendJsonResponse(\$dataArray);
    }

    /**
     * @param mixed[] \$parameters
     */
    protected function renderView(string \$view, array \$parameters = []): string
    {
        \$event = \$this->dispatcher->dispatch(
            new CustomTemplateEvent(\$this->getCurrentRequest(), \$view, \$parameters),
            CoreEvents::VIEW_INJECT_CUSTOM_TEMPLATE
        );

        return parent::renderView(\$event->getTemplate(), \$event->getVars());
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
        return "@bundles/CoreBundle/Controller/AjaxController.php";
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
        return new Source("", "@bundles/CoreBundle/Controller/AjaxController.php", "/var/www/html/mautic/app/bundles/CoreBundle/Controller/AjaxController.php");
    }
}
