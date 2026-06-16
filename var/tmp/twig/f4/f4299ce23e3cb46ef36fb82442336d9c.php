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

/* @bundles/CoreBundle/Helper/TrackingPixelHelper.php */
class __TwigTemplate_3ed24b8eedbe4fde53f4688e781d7db7 extends Template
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

namespace Mautic\\CoreBundle\\Helper;

use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class TrackingPixelHelper
{
    public static function sendResponse(Request \$request): void
    {
        \$response = self::getResponse(\$request);
        \$response->send();
    }

    public static function getResponse(Request \$request): Response
    {
        \$response = new Response();

        if (\x27test\x27 === MAUTIC_ENV) {
            return \$response;
        }

        if (ini_get(\x27ignore_user_abort\x27)) {
            ignore_user_abort(true);
        }

        // turn off gzip compression
        if (function_exists(\x27apache_setenv\x27)) {
            apache_setenv(\x27no-gzip\x27, 1);
        }

        ini_set(\x27zlib.output_compression\x27, \x270\x27);

        // removing any content encoding like gzip etc.
        \$response->headers->set(\x27Content-Encoding\x27, \x27none\x27);

        // check to ses if request is a POST
        if (\x27GET\x27 == \$request->getMethod()) {
            if (\x27HTTP/1.1\x27 == \$request->getProtocolVersion()) {
                \$response->headers->set(\x27Connection\x27, \x27close\x27);
            }

            // return 1x1 pixel transparent gif
            \$response->headers->set(\x27Content-Type\x27, \x27image/gif\x27);
            // avoid cache time on browser side
            \$response->headers->set(\x27Content-Length\x27, \x2743\x27);
            \$response->headers->set(\x27Cache-Control\x27, \x27private, no-cache, no-cache=Set-Cookie, proxy-revalidate\x27);
            \$response->headers->set(\x27Expires\x27, \x27Wed, 11 Jan 2000 12:59:00 GMT\x27);
            \$response->headers->set(\x27Last-Modified\x27, \x27Wed, 11 Jan 2006 12:59:00 GMT\x27);
            \$response->headers->set(\x27Pragma\x27, \x27no-cache\x27);

            \$response->setContent(self::getImage());
        } else {
            \$response->setContent(\x27 \x27);
        }

        return \$response;
    }

    public static function getImage(): string
    {
        return base64_decode(\x27R0lGODlhAQABAJAAAP8AAAAAACH5BAUQAAAALAAAAAABAAEAAAICBAEAOw==\x27);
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
        return "@bundles/CoreBundle/Helper/TrackingPixelHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/TrackingPixelHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/TrackingPixelHelper.php");
    }
}
