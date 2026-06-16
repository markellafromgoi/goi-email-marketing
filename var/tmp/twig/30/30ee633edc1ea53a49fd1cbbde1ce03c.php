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

/* @bundles/NotificationBundle/Controller/JsController.php */
class __TwigTemplate_ef24454f5ad5550e8b2f1a446a6bac83 extends Template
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

namespace Mautic\\NotificationBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\CommonController;
use Symfony\\Component\\HttpFoundation\\Response;

class JsController extends CommonController
{
    /**
     * We can\x27t user JsonResponse here, because
     * it improperly encodes the data array.
     */
    public function manifestAction(): Response
    {
        \$gcmSenderId = \$this->coreParametersHelper->get(\x27gcm_sender_id\x27, \x27446150739532\x27);
        \$data        = [
            \x27start_url\x27             => \x27/\x27,
            \x27gcm_sender_id\x27         => \$gcmSenderId,
            \x27gcm_user_visible_only\x27 => true,
        ];

        return new Response(
            json_encode(\$data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
            200,
            [
                \x27Content-Type\x27 => \x27application/json\x27,
            ]
        );
    }

    public function workerAction(): Response
    {
        return new Response(
            \"importScripts(\x27https://cdn.onesignal.com/sdks/OneSignalSDK.js\x27);\",
            200,
            [
                \x27Service-Worker-Allowed\x27 => \x27/\x27,
                \x27Content-Type\x27           => \x27application/javascript\x27,
            ]
        );
    }

    public function updaterAction(): Response
    {
        return new Response(
            \"importScripts(\x27https://cdn.onesignal.com/sdks/OneSignalSDK.js\x27);\",
            200,
            [
                \x27Service-Worker-Allowed\x27 => \x27/\x27,
                \x27Content-Type\x27           => \x27application/javascript\x27,
            ]
        );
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
        return "@bundles/NotificationBundle/Controller/JsController.php";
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
        return new Source("", "@bundles/NotificationBundle/Controller/JsController.php", "/var/www/html/mautic/app/bundles/NotificationBundle/Controller/JsController.php");
    }
}
