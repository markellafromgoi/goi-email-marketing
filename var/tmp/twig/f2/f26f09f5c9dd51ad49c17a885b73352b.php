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

/* @bundles/CoreBundle/EventListener/ExceptionListener.php */
class __TwigTemplate_ddd5c0ba352ed1f120e1db6cb1ca529a extends Template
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

declare(strict_types=1);

namespace Mautic\\CoreBundle\\EventListener;

use LightSaml\\Context\\Profile\\ProfileContext;
use LightSaml\\Error\\LightSamlContextException;
use LightSaml\\Error\\LightSamlException;
use LightSaml\\Model\\Protocol\\Response as LightSamlResponse;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\HttpKernel\\Event\\ExceptionEvent;
use Symfony\\Component\\HttpKernel\\EventListener\\ErrorListener;
use Symfony\\Component\\HttpKernel\\Exception\\AccessDeniedHttpException;
use Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException;
use Symfony\\Component\\HttpKernel\\HttpKernelInterface;
use Symfony\\Component\\Routing\\Router;
use Symfony\\Component\\Security\\Core\\Exception\\AccessDeniedException;
use Symfony\\Component\\Security\\Core\\Exception\\AuthenticationException;
use Symfony\\Component\\Security\\Core\\Exception\\LazyResponseException;
use Symfony\\Component\\Security\\Core\\Exception\\LogoutException;
use Symfony\\Component\\Security\\Http\\SecurityRequestAttributes;
use Symfony\\Contracts\\EventDispatcher\\EventDispatcherInterface;

class ExceptionListener extends ErrorListener
{
    /**
     * @param mixed \$controller
     */
    public function __construct(
        protected Router \$router,
        \$controller,
        ?LoggerInterface \$logger = null,
    ) {
        parent::__construct(\$controller, \$logger);
    }

    public function onKernelException(ExceptionEvent \$event, ?string \$eventName = null, ?EventDispatcherInterface \$eventDispatcher = null): void
    {
        \$exception = \$event->getThrowable();

        if (\$exception instanceof LightSamlContextException) {
            \$context = \$exception->getContext(); // Get context BEFORE overwriting \$exception
            // Convert the LightSamlException to a AuthenticationException so it can be passed in the session.
            \$exception = new AuthenticationException(\$exception->getMessage());
            // Redirect to login page with message
            if (
                \$context instanceof ProfileContext
                && \$context->getInboundContext()->getMessage() instanceof LightSamlResponse
            ) {
                \$message = \$context->getInboundContext()->getMessage();
                if (
                    method_exists(\$message, \x27getStatus\x27)
                    && \x27urn:oasis:names:tc:SAML:2.0:status:Success\x27 === \$message->getStatus()->getStatusCode()->getValue()
                ) {
                    \$session = \$event->getRequest()->attributes->get(\x27_session\x27);
                    if (\$session) {
                        \$session->clear();
                    }
                    \$event->setResponse(new RedirectResponse(\$this->router->generate(\x27mautic_saml_login_retry\x27)));

                    return;
                }
            }
        }
        // not keeping elseif statement to prevent prevent inner if condition above
        if (\$exception instanceof LightSamlException) {
            \$session = \$event->getRequest()->attributes->get(\x27_session\x27);
            if (\$session) {
                \$session->set(SecurityRequestAttributes::AUTHENTICATION_ERROR, \$exception);
            }
            \$event->setResponse(new RedirectResponse(\$this->router->generate(\x27login\x27)));

            return;
        }

        // The authentication wraps a response in the LazyResponseException @see \\Symfony\\Component\\Security\\Http\\Event\\LazyResponseEvent::setResponse
        if (\$exception instanceof LazyResponseException) {
            \$response = \$exception->getResponse();

            if (\$response instanceof RedirectResponse) {
                return;
            }
        }

        // Check for exceptions we don\x27t want to handle
        if (\$exception instanceof AuthenticationException || \$exception instanceof AccessDeniedException || \$exception instanceof LogoutException
        ) {
            return;
        }

        if (!\$exception instanceof AccessDeniedHttpException && !\$exception instanceof NotFoundHttpException) {
            \$this->logException(\$exception, sprintf(\x27Uncaught PHP Exception %s: \"%s\" at %s line %s\x27, \$exception::class, \$exception->getMessage(), \$exception->getFile(), \$exception->getLine()));
        }

        \$exception = \$event->getThrowable();
        \$request   = \$event->getRequest();
        \$request   = \$this->duplicateRequest(\$exception, \$request);
        try {
            \$response = \$event->getKernel()->handle(\$request, HttpKernelInterface::SUB_REQUEST, false);

            \$event->setResponse(\$response);
        } catch (\\Exception \$e) {
            \$this->logException(
                \$e,
                sprintf(
                    \x27Exception thrown when handling an exception (%s: %s at %s line %s)\x27,
                    \$e::class,
                    \$e->getMessage(),
                    \$e->getFile(),
                    \$e->getLine()
                )
            );

            \$wrapper = \$e;

            while (\$prev = \$wrapper->getPrevious()) {
                if (\$exception === \$wrapper = \$prev) {
                    throw \$e;
                }
            }

            \$prev = new \\ReflectionProperty(\x27Exception\x27, \x27previous\x27);
            \$prev->setValue(\$wrapper, \$exception);

            throw \$e;
        }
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
        return "@bundles/CoreBundle/EventListener/ExceptionListener.php";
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
        return new Source("", "@bundles/CoreBundle/EventListener/ExceptionListener.php", "/var/www/html/mautic/app/bundles/CoreBundle/EventListener/ExceptionListener.php");
    }
}
