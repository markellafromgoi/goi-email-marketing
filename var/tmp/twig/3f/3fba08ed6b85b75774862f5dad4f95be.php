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

/* @bundles/ApiBundle/EventListener/ApiSubscriber.php */
class __TwigTemplate_ff77c6c1d4d3529f8667aa761e09854b extends Template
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

namespace Mautic\\ApiBundle\\EventListener;

use Mautic\\ApiBundle\\Helper\\RequestHelper;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Translation\\Translator;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpKernel\\Event\\RequestEvent;
use Symfony\\Component\\HttpKernel\\Event\\ResponseEvent;
use Symfony\\Component\\HttpKernel\\Exception\\AccessDeniedHttpException;
use Symfony\\Component\\HttpKernel\\KernelEvents;

class ApiSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private CoreParametersHelper \$coreParametersHelper,
        private Translator \$translator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST  => [\x27onKernelRequest\x27, 255],
            KernelEvents::RESPONSE => [\x27onKernelResponse\x27, 0],
        ];
    }

    /**
     * Check for API requests and throw denied access if API is disabled.
     *
     * @throws AccessDeniedHttpException
     */
    public function onKernelRequest(RequestEvent \$event): void
    {
        if (!\$event->isMainRequest()) {
            return;
        }

        \$request = \$event->getRequest();

        // Ignore if not an API request
        if (!RequestHelper::isApiRequest(\$request)) {
            return;
        }

        // Prevent access to API if disabled
        \$apiEnabled = \$this->coreParametersHelper->get(\x27api_enabled\x27);
        if (!\$apiEnabled) {
            \$response   = new JsonResponse(
                [
                    \x27errors\x27 => [
                        [
                            \x27message\x27 => \$this->translator->trans(\x27mautic.api.error.api.disabled\x27),
                            \x27code\x27    => 403,
                            \x27type\x27    => \x27api_disabled\x27,
                        ],
                    ],
                ],
                403
            );

            \$event->setResponse(\$response);

            return;
        }

        // Prevent access via basic auth if it is disabled
        \$hasBasicAuth     = RequestHelper::hasBasicAuth(\$request);
        \$basicAuthEnabled = \$this->coreParametersHelper->get(\x27api_enable_basic_auth\x27);

        if (\$hasBasicAuth && !\$basicAuthEnabled) {
            \$response   = new JsonResponse(
                [
                    \x27errors\x27 => [
                        [
                            \x27message\x27 => \$this->translator->trans(\x27mautic.api.error.basic.auth.disabled\x27),
                            \x27code\x27    => 403,
                            \x27type\x27    => \x27access_denied\x27,
                        ],
                    ],
                ],
                403
            );

            \$event->setResponse(\$response);
        }
    }

    public function onKernelResponse(ResponseEvent \$event): void
    {
        \$request      = \$event->getRequest();
        \$isApiRequest = RequestHelper::isApiRequest(\$request);
        \$hasBasicAuth = RequestHelper::hasBasicAuth(\$event->getRequest());

        // Ignore if this is not an API request
        if (!\$isApiRequest) {
            return;
        }

        // Ignore if this does not contain an error response
        \$response = \$event->getResponse();
        \$content  = \$response->getContent();
        if (!str_contains(\$content, \x27error\x27)) {
            return;
        }

        // Ignore if content is not json
        if (!\$data = json_decode(\$content, true)) {
            return;
        }

        // Ignore if an error was not found in the JSON response
        if (!isset(\$data[\x27error\x27])) {
            return;
        }

        // Override api messages with something useful
        \$type  = null;
        \$error = \$data[\x27error\x27];
        if (is_array(\$error)) {
            if (!isset(\$error[\x27message\x27])) {
                return;
            }

            // Catch useless oauth errors
            \$error = \$error[\x27message\x27];
        }

        switch (\$error) {
            case \x27access_denied\x27:
                \$type    = \$error;
                \$message = \$this->translator->trans(\x27mautic.api.auth.error.accessdenied\x27);

                if (\$hasBasicAuth) {
                    if (\$this->coreParametersHelper->get(\x27api_enable_basic_auth\x27)) {
                        \$message = \$this->translator->trans(\x27mautic.api.error.basic.auth.invalid.credentials\x27);
                    } else {
                        \$message = \$this->translator->trans(\x27mautic.api.error.basic.auth.disabled\x27);
                    }
                }

                break;
            default:
                if (isset(\$data[\x27error_description\x27])) {
                    \$message = \$data[\x27error_description\x27];
                    \$type    = \$error;
                } elseif (\$this->translator->hasId(\x27mautic.api.auth.error.\x27.\$error)) {
                    \$message = \$this->translator->trans(\x27mautic.api.auth.error.\x27.\$error);
                    \$type    = \$error;
                }
        }

        // Message was not overriden so leave as is
        if (!isset(\$message)) {
            return;
        }

        \$statusCode = \$response->getStatusCode();
        \$response   = new JsonResponse(
            [
                \x27errors\x27 => [
                    [
                        \x27message\x27 => \$message,
                        \x27code\x27    => \$response->getStatusCode(),
                        \x27type\x27    => \$type,
                    ],
                ],
            ],
            \$statusCode
        );

        \$event->setResponse(\$response);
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
        return "@bundles/ApiBundle/EventListener/ApiSubscriber.php";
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
        return new Source("", "@bundles/ApiBundle/EventListener/ApiSubscriber.php", "/var/www/html/mautic/app/bundles/ApiBundle/EventListener/ApiSubscriber.php");
    }
}
