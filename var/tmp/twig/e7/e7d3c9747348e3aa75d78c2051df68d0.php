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

/* @bundles/CoreBundle/Controller/ExceptionController.php */
class __TwigTemplate_9af7154f49d209afa77bdc35b10ee0e7 extends Template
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

use Mautic\\ApiBundle\\Helper\\RequestHelper;
use Mautic\\CoreBundle\\Helper\\ThemeHelper;
use Symfony\\Component\\ErrorHandler\\Exception\\FlattenException;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\HttpKernel\\Log\\DebugLoggerInterface;

class ExceptionController extends CommonController
{
    public function showAction(Request \$request, \\Throwable \$exception, ThemeHelper \$themeHelper, ?DebugLoggerInterface \$logger = null)
    {
        \$exception      = FlattenException::createFromThrowable(\$exception, \$exception->getCode(), \$request->headers->all());
        \$class          = \$exception->getClass();
        \$currentContent = \$this->getAndCleanOutputBuffering(\$request->headers->get(\x27X-Php-Ob-Level\x27, -1));
        \$layout         = \x27prod\x27 == MAUTIC_ENV ? \x27Error\x27 : \x27Exception\x27;
        \$code           = \$exception->getStatusCode();

        // All valid status codes are within the range of 100 to 599, inclusive
        // @see https://www.rfc-editor.org/rfc/rfc9110.html#name-status-codes
        if (\$code < 100 || \$code > 599) {
            // thrown exception that didn\x27t set a code
            \$code = 500;
        }

        // Special handling for oauth and api urls
        if (
            (str_contains(\$request->getUri(), \x27/oauth\x27) && !str_contains(\$request->getUri(), \x27authorize\x27))
            || RequestHelper::isApiRequest(\$request)
            || (!defined(\x27MAUTIC_AJAX_VIEW\x27) && str_contains(\$request->server->get(\x27HTTP_ACCEPT\x27, \x27\x27), \x27application/json\x27))
        ) {
            \$allowRealMessage =
                \x27dev\x27 === MAUTIC_ENV
                || str_contains(\$class, \x27UnexpectedValueException\x27)
                || str_contains(\$class, \x27NotFoundHttpException\x27)
                || str_contains(\$class, \x27AccessDeniedHttpException\x27);

            \$message   = \$allowRealMessage
                ? \$exception->getMessage()
                : \$this->translator->trans(
                    \x27mautic.core.error.generic\x27,
                    [\x27%code%\x27 => \$code]
                );
            \$dataArray = [
                \x27errors\x27 => [
                    [
                        \x27message\x27 => \$message,
                        \x27code\x27    => \$code,
                        \x27type\x27    => null,
                    ],
                ],
            ];

            if (\x27dev\x27 == MAUTIC_ENV) {
                \$dataArray[\x27trace\x27] = \$exception->getTrace();
            }

            // Normal behavior in Symfony dev mode is to send 200 with error message,
            // but this is used in prod mode for all \"/api\" requests too. (#224)
            return new JsonResponse(\$dataArray, \$code);
        }

        if (\$request->get(\x27prod\x27)) {
            \$layout = \x27Error\x27;
        }

        \$anonymous    = \$this->security->isAnonymous();
        \$baseTemplate = \x27@MauticCore/Default/slim.html.twig\x27;
        if (\$anonymous) {
            if (\$templatePage = \$themeHelper->getTheme()->getErrorPageTemplate((string) \$code)) {
                \$baseTemplate = \$templatePage;
            }
        }

        \$template   = \"@MauticCore/{\$layout}/{\$code}.html.twig\";
        if (!\$this->container->get(\x27twig\x27)->getLoader()->exists(\$template)) {
            \$template = \"@MauticCore/{\$layout}/base.html.twig\";
        }

        \$statusText = Response::\$statusTexts[\$code] ?? \x27\x27;

        \$url      = \$request->getRequestUri();
        \$urlParts = parse_url(\$url);

        return \$this->delegateView(
            [
                \x27viewParameters\x27  => [
                    \x27baseTemplate\x27   => \$baseTemplate,
                    \x27status_code\x27    => \$code,
                    \x27status_text\x27    => \$statusText,
                    \x27exception\x27      => \$exception,
                    \x27logger\x27         => \$logger,
                    \x27currentContent\x27 => \$currentContent,
                    \x27isPublicPage\x27   => \$anonymous,
                ],
                \x27contentTemplate\x27 => \$template,
                \x27passthroughVars\x27 => [
                    \x27error\x27 => [
                        \x27code\x27      => \$code,
                        \x27text\x27      => \$statusText,
                        \x27exception\x27 => (\x27dev\x27 == MAUTIC_ENV) ? \$exception->getMessage() : \x27\x27,
                        \x27trace\x27     => (\x27dev\x27 == MAUTIC_ENV) ? \$exception->getTrace() : \x27\x27,
                    ],
                    \x27route\x27 => \$urlParts[\x27path\x27] ?? \$url,
                ],
                \x27responseCode\x27    => \$code,
            ]
        );
    }

    /**
     * @param int \$startObLevel
     */
    protected function getAndCleanOutputBuffering(\$startObLevel): string|false
    {
        if (ob_get_level() <= \$startObLevel) {
            return \x27\x27;
        }

        Response::closeOutputBuffers(\$startObLevel + 1, true);

        return ob_get_clean();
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
        return "@bundles/CoreBundle/Controller/ExceptionController.php";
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
        return new Source("", "@bundles/CoreBundle/Controller/ExceptionController.php", "/var/www/html/mautic/app/bundles/CoreBundle/Controller/ExceptionController.php");
    }
}
