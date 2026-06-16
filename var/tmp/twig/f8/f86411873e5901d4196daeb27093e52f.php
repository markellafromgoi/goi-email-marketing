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

/* @bundles/CoreBundle/EventListener/RequestSubscriber.php */
class __TwigTemplate_6849ea7d3e2bc993c1bbaf1e31d1bc4d extends Template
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

use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\HttpKernel\\Event\\RequestEvent;
use Symfony\\Component\\HttpKernel\\KernelEvents;
use Symfony\\Component\\Security\\Csrf\\CsrfToken;
use Symfony\\Component\\Security\\Csrf\\CsrfTokenManagerInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;
use Twig\\Environment;

class RequestSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private CsrfTokenManagerInterface \$tokenManager,
        private TranslatorInterface \$translator,
        private Environment \$twig,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => [\x27validateCsrfTokenForAjaxPost\x27, 0],
        ];
    }

    public function validateCsrfTokenForAjaxPost(RequestEvent \$event): void
    {
        \$request = \$event->getRequest();

        if (\$this->isAjaxPost(\$request) && \$this->isSecurePath(\$request) && !\$this->isCsrfTokenFromRequestHeaderValid(\$request)) {
            \$message  = \$this->translator->trans(\x27mautic.core.error.csrf\x27, [], \x27flashes\x27);
            \$data     = [\x27flashes\x27 => [\x27error\x27 => \$message]];
            \$content  = \$this->twig->render(\x27@MauticCore/Notification/flash_messages.html.twig\x27, \$data);
            \$response = new JsonResponse([\x27flashes\x27 => \$content], Response::HTTP_OK);
            \$event->setResponse(\$response);
            \$event->stopPropagation();
        }
    }

    private function isAjaxPost(Request \$request): bool
    {
        return \$request->isXmlHttpRequest() && Request::METHOD_POST === \$request->getMethod();
    }

    private function isSecurePath(Request \$request): bool
    {
        return 1 === preg_match(\x27/^\\/s\\//\x27, \$request->getPathinfo());
    }

    private function isCsrfTokenFromRequestHeaderValid(Request \$request): bool
    {
        \$csrfRequestToken = \$request->headers->get(\x27X-CSRF-Token\x27);

        return \$this->tokenManager->isTokenValid(new CsrfToken(\x27mautic_ajax_post\x27, \$csrfRequestToken));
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
        return "@bundles/CoreBundle/EventListener/RequestSubscriber.php";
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
        return new Source("", "@bundles/CoreBundle/EventListener/RequestSubscriber.php", "/var/www/html/mautic/app/bundles/CoreBundle/EventListener/RequestSubscriber.php");
    }
}
