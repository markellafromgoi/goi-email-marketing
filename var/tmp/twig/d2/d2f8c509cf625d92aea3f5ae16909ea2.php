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

/* @bundles/CoreBundle/EventListener/CoreSubscriber.php */
class __TwigTemplate_207070824c3e49d86e10378c0de0993b extends Template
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

namespace Mautic\\CoreBundle\\EventListener;

use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\Event\\IconEvent;
use Mautic\\CoreBundle\\Event\\MenuEvent;
use Mautic\\CoreBundle\\Event\\RouteEvent;
use Mautic\\CoreBundle\\Helper\\BundleHelper;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Menu\\MenuHelper;
use Mautic\\UserBundle\\Entity\\User;
use Mautic\\UserBundle\\Event\\LoginEvent;
use Mautic\\UserBundle\\Model\\UserModel;
use Mautic\\UserBundle\\UserEvents;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\Routing\\Route;
use Symfony\\Component\\Routing\\RouteCollection;
use Symfony\\Component\\Security\\Core\\Authorization\\AuthorizationCheckerInterface;
use Symfony\\Component\\Security\\Http\\Event\\InteractiveLoginEvent;
use Symfony\\Component\\Security\\Http\\SecurityEvents;

class CoreSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private BundleHelper \$bundleHelper,
        private MenuHelper \$menuHelper,
        private UserHelper \$userHelper,
        private CoreParametersHelper \$coreParametersHelper,
        private AuthorizationCheckerInterface \$securityContext,
        private UserModel \$userModel,
        private EventDispatcherInterface \$dispatcher,
        private RequestStack \$requestStack,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CoreEvents::BUILD_MENU            => [\x27onBuildMenu\x27, 9999],
            CoreEvents::BUILD_ROUTE           => [\x27onBuildRoute\x27, 0],
            CoreEvents::FETCH_ICONS           => [\x27onFetchIcons\x27, 9999],
            SecurityEvents::INTERACTIVE_LOGIN => [\x27onSecurityInteractiveLogin\x27, 0],
        ];
    }

    /**
     * Set vars on login.
     */
    public function onSecurityInteractiveLogin(InteractiveLoginEvent \$event): void
    {
        if (defined(\x27MAUTIC_INSTALLER\x27)) {
            return;
        }

        \$session = \$event->getRequest()->getSession();
        if (\$this->securityContext->isGranted(\x27IS_AUTHENTICATED_FULLY\x27) || \$this->securityContext->isGranted(\x27IS_AUTHENTICATED_REMEMBERED\x27)) {
            /** @var User \$user */
            \$user = \$event->getAuthenticationToken()->getUser();

            // set a session var for filemanager to know someone is logged in
            \$session->set(\x27mautic.user\x27, \$user->getId());

            // mark the user as last logged in
            \$user = \$this->userHelper->getUser();
            if (\$user instanceof User) {
                \$this->userModel->getRepository()->setLastLogin(\$user);

                // Set the timezone and locale in session while we have it since Symfony dispatches the onKernelRequest prior to the
                // firewall setting the known user
                \$tz = \$user->getTimezone();
                if (empty(\$tz)) {
                    \$tz = \$this->coreParametersHelper->getDefaultTimezone();
                }
                \$session->set(\x27_timezone\x27, \$tz);

                \$locale = \$user->getLocale();
                if (empty(\$locale)) {
                    \$locale = \$this->coreParametersHelper->get(\x27locale\x27);
                }
                \$session->set(\x27_locale\x27, \$locale);
            }

            // dispatch on login events
            if (\$this->dispatcher->hasListeners(UserEvents::USER_LOGIN)) {
                \$loginEvent = new LoginEvent(\$this->userHelper->getUser());
                \$this->dispatcher->dispatch(\$loginEvent, UserEvents::USER_LOGIN);
            }
        } else {
            \$session->remove(\x27mautic.user\x27);
        }
    }

    public function onBuildMenu(MenuEvent \$event): void
    {
        \$name    = \$event->getType();
        \$bundles = \$this->bundleHelper->getMauticBundles(true);
        foreach (\$bundles as \$bundle) {
            if (!empty(\$bundle[\x27config\x27][\x27menu\x27][\$name])) {
                \$menu = \$bundle[\x27config\x27][\x27menu\x27][\$name];
                \$event->addMenuItems(
                    [
                        \x27priority\x27 => !isset(\$menu[\x27priority\x27]) ? 9999 : \$menu[\x27priority\x27],
                        \x27items\x27    => !isset(\$menu[\x27items\x27]) ? \$menu : \$menu[\x27items\x27],
                    ]
                );
            }
        }
    }

    public function onBuildRoute(RouteEvent \$event): void
    {
        \$type       = \$event->getType();
        \$bundles    = \$this->bundleHelper->getMauticBundles(true);
        \$collection = \$event->getCollection();

        foreach (\$bundles as \$bundle) {
            if (!empty(\$bundle[\x27config\x27][\x27routes\x27][\$type])) {
                foreach (\$bundle[\x27config\x27][\x27routes\x27][\$type] as \$name => \$details) {
                    if (\x27api\x27 == \$type && !empty(\$details[\x27standard_entity\x27])) {
                        \$standards = [
                            \x27getall\x27 => [
                                \x27action\x27 => \x27getEntities\x27,
                                \x27method\x27 => \x27GET\x27,
                                \x27path\x27   => \x27\x27,
                            ],
                            \x27getone\x27 => [
                                \x27action\x27 => \x27getEntity\x27,
                                \x27method\x27 => \x27GET\x27,
                                \x27path\x27   => \x27/{id}\x27,
                            ],
                            \x27new\x27 => [
                                \x27action\x27 => \x27newEntity\x27,
                                \x27method\x27 => \x27POST\x27,
                                \x27path\x27   => \x27/new\x27,
                            ],
                            \x27newbatch\x27 => [
                                \x27action\x27 => \x27newEntities\x27,
                                \x27method\x27 => \x27POST\x27,
                                \x27path\x27   => \x27/batch/new\x27,
                            ],
                            \x27editbatchput\x27 => [
                                \x27action\x27 => \x27editEntities\x27,
                                \x27method\x27 => \x27PUT\x27,
                                \x27path\x27   => \x27/batch/edit\x27,
                            ],
                            \x27editbatchpatch\x27 => [
                                \x27action\x27 => \x27editEntities\x27,
                                \x27method\x27 => \x27PATCH\x27,
                                \x27path\x27   => \x27/batch/edit\x27,
                            ],
                            \x27editput\x27 => [
                                \x27action\x27 => \x27editEntity\x27,
                                \x27method\x27 => \x27PUT\x27,
                                \x27path\x27   => \x27/{id}/edit\x27,
                            ],
                            \x27editpatch\x27 => [
                                \x27action\x27 => \x27editEntity\x27,
                                \x27method\x27 => \x27PATCH\x27,
                                \x27path\x27   => \x27/{id}/edit\x27,
                            ],
                            \x27deletebatch\x27 => [
                                \x27action\x27 => \x27deleteEntities\x27,
                                \x27method\x27 => \x27DELETE\x27,
                                \x27path\x27   => \x27/batch/delete\x27,
                            ],
                            \x27delete\x27 => [
                                \x27action\x27 => \x27deleteEntity\x27,
                                \x27method\x27 => \x27DELETE\x27,
                                \x27path\x27   => \x27/{id}/delete\x27,
                            ],
                        ];

                        foreach ([\x27name\x27, \x27path\x27, \x27controller\x27] as \$required) {
                            if (empty(\$details[\$required])) {
                                throw new \\InvalidArgumentException(\"\$bundle.\$name must have \$required defined\");
                            }
                        }

                        \$routeName  = \x27mautic_api_\x27.\$details[\x27name\x27].\x27_\x27;
                        \$pathBase   = \$details[\x27path\x27];
                        \$controller = \$details[\x27controller\x27];
                        foreach (\$standards as \$standardName => \$standardDetails) {
                            if (!empty(\$details[\x27supported_endpoints\x27]) && !in_array(\$standardName, \$details[\x27supported_endpoints\x27])) {
                                // Not supported so ignore
                                continue;
                            }

                            \$routeDetails = array_merge(
                                \$standardDetails,
                                [
                                    \x27path\x27       => \$pathBase.\$standardDetails[\x27path\x27],
                                    \x27controller\x27 => \$controller.\x27::\x27.\$standardDetails[\x27action\x27].\x27Action\x27,
                                    \x27method\x27     => \$standardDetails[\x27method\x27],
                                ]
                            );
                            \$this->addRouteToCollection(\$collection, \$type, \$routeName.\$standardName, \$routeDetails);
                        }
                    } else {
                        \$this->addRouteToCollection(\$collection, \$type, \$name, \$details);
                    }
                }
            }
        }
    }

    public function onFetchIcons(IconEvent \$event): void
    {
        \$session = \$this->requestStack->getCurrentRequest()->getSession();
        \$icons   = \$session->get(\x27mautic.menu.icons\x27, []);

        if (empty(\$icons)) {
            \$bundles = \$this->bundleHelper->getMauticBundles(true);

            foreach (\$bundles as \$bundle) {
                if (!empty(\$bundle[\x27config\x27][\x27menu\x27][\x27main\x27])) {
                    \$items = (!isset(\$bundle[\x27config\x27][\x27menu\x27][\x27main\x27][\x27items\x27]) ? \$bundle[\x27config\x27][\x27menu\x27][\x27main\x27] : \$bundle[\x27config\x27][\x27menu\x27][\x27main\x27][\x27items\x27]);
                }

                if (!empty(\$items)) {
                    \$this->menuHelper->createMenuStructure(\$items);
                    foreach (\$items as \$item) {
                        if (isset(\$item[\x27iconClass\x27]) && isset(\$item[\x27id\x27])) {
                            \$id = explode(\x27_\x27, \$item[\x27id\x27]);
                            if (isset(\$id[1])) {
                                // some bundle names are in plural, create also singular item
                                if (str_ends_with(\$id[1], \x27s\x27)) {
                                    \$event->addIcon(rtrim(\$id[1], \x27s\x27), \$item[\x27iconClass\x27]);
                                }
                                \$event->addIcon(\$id[1], \$item[\x27iconClass\x27]);
                            }
                        }
                    }
                }
            }
            unset(\$bundles);

            \$icons = \$event->getIcons();
            \$session->set(\x27mautic.menu.icons\x27, \$icons);
        } else {
            \$event->setIcons(\$icons);
        }
    }

    private function addRouteToCollection(RouteCollection \$collection, \$type, \$name, \$details): void
    {
        // Set defaults and controller
        \$defaults = (!empty(\$details[\x27defaults\x27])) ? \$details[\x27defaults\x27] : [];
        if (isset(\$details[\x27controller\x27])) {
            \$defaults[\x27_controller\x27] = \$details[\x27controller\x27];
        }
        if (isset(\$details[\x27format\x27])) {
            \$defaults[\x27_format\x27] = \$details[\x27format\x27];
        } elseif (\x27api\x27 == \$type) {
            \$defaults[\x27_format\x27] = \x27json\x27;
        }
        \$method = [];
        if (isset(\$details[\x27method\x27])) {
            \$method = (array) \$details[\x27method\x27];
        } elseif (\x27api\x27 === \$type) {
            \$method = [\x27GET\x27];
        }
        // Set requirements
        \$requirements = (!empty(\$details[\x27requirements\x27])) ? \$details[\x27requirements\x27] : [];

        // Set some very commonly used defaults and requirements
        if (str_contains(\$details[\x27path\x27], \x27{page}\x27)) {
            if (!isset(\$defaults[\x27page\x27])) {
                \$defaults[\x27page\x27] = 0;
            }
            if (!isset(\$requirements[\x27page\x27])) {
                \$requirements[\x27page\x27] = \x27\\d+\x27;
            }
        }
        if (str_contains(\$details[\x27path\x27], \x27{objectId}\x27)) {
            if (!isset(\$defaults[\x27objectId\x27])) {
                // Set default to 0 for the \"new\" actions
                \$defaults[\x27objectId\x27] = 0;
            }
            if (!isset(\$requirements[\x27objectId\x27])) {
                // Only allow alphanumeric and _- for objectId
                \$requirements[\x27objectId\x27] = \x27[a-zA-Z0-9_-]+\x27;
            }
        }
        if (\x27api\x27 == \$type) {
            if (str_contains(\$details[\x27path\x27], \x27{id}\x27)) {
                if (!isset(\$requirements[\x27page\x27])) {
                    \$requirements[\x27id\x27] = \x27\\d+\x27;
                }
            }

            if (preg_match_all(\x27/\\{(.*?Id)\\}/\x27, \$details[\x27path\x27], \$matches)) {
                // Force digits for IDs
                foreach (\$matches[1] as \$match) {
                    if (!isset(\$requirements[\$match])) {
                        \$requirements[\$match] = \x27\\d+\x27;
                    }
                }
            }
        }

        // Add the route
        \$collection->add(\$name, new Route(\$details[\x27path\x27], \$defaults, \$requirements, [], \x27\x27, [], \$method));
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
        return "@bundles/CoreBundle/EventListener/CoreSubscriber.php";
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
        return new Source("", "@bundles/CoreBundle/EventListener/CoreSubscriber.php", "/var/www/html/mautic/app/bundles/CoreBundle/EventListener/CoreSubscriber.php");
    }
}
