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

/* @bundles/WebhookBundle/Controller/AjaxController.php */
class __TwigTemplate_97f3dc06d279114b384e6fb671531837 extends Template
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

namespace Mautic\\WebhookBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\AjaxController as CommonAjaxController;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\WebhookBundle\\Exception\\PrivateAddressException;
use Mautic\\WebhookBundle\\Http\\Client;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class AjaxController extends CommonAjaxController
{
    public function sendHookTestAction(Request \$request, Client \$client, PathsHelper \$pathsHelper): JsonResponse
    {
        try {
            return \$this->processWebhookTest(\$request, \$client, \$pathsHelper);
        } catch (PrivateAddressException) {
            return \$this->createErrorResponse(
                \x27mautic.webhook.error.private_address\x27
            );
        } catch (\\InvalidArgumentException \$e) {
            return \$this->createErrorResponse(\$e->getMessage());
        } catch (\\Exception) {
            return \$this->createErrorResponse(
                \x27mautic.webhook.label.warning\x27
            );
        }
    }

    private function processWebhookTest(Request \$request, Client \$client, PathsHelper \$pathsHelper): JsonResponse
    {
        \$url = \$this->validateUrl(\$request);

        if (!\$url) {
            throw new \\InvalidArgumentException(\x27mautic.webhook.label.no.url\x27);
        }

        \$selectedTypes = InputHelper::cleanArray(\$request->request->all()[\x27types\x27] ?? []);

        if (!\$selectedTypes) {
            throw new \\InvalidArgumentException(\x27mautic.webhook.label.no.events\x27);
        }

        \$payloadPaths = \$this->getPayloadPaths(\$selectedTypes, \$pathsHelper);
        \$payload      = \$this->loadPayloads(\$payloadPaths);
        \$secret       = InputHelper::string(\$request->request->get(\x27secret\x27));
        \$response     = \$client->post(\$url, \$payload, \$secret);

        return \$this->createResponseFromStatusCode(\$response->getStatusCode());
    }

    private function validateUrl(Request \$request): ?string
    {
        \$url = InputHelper::url(\$request->request->get(\x27url\x27));

        return \x27\x27 !== \$url ? \$url : null;
    }

    private function createResponseFromStatusCode(int \$statusCode): JsonResponse
    {
        \$isSuccess = str_starts_with((string) \$statusCode, \x272\x27);
        \$message   = \$isSuccess
            ? \x27mautic.webhook.label.success\x27
            : \x27mautic.webhook.label.warning\x27;

        \$cssClass = \$isSuccess ? \x27has-success\x27 : \x27has-error\x27;

        return \$this->createJsonResponse(\$message, \$cssClass);
    }

    private function createErrorResponse(string \$message): JsonResponse
    {
        return \$this->createJsonResponse(\$message, \x27has-error\x27, Response::HTTP_BAD_REQUEST);
    }

    private function createJsonResponse(
        string \$message,
        string \$cssClass,
        int \$status = Response::HTTP_OK,
    ): JsonResponse {
        \$html = sprintf(
            \x27<div class=\"%s\"><span class=\"help-block\">%s</span></div>\x27,
            \$cssClass,
            \$this->translator->trans(\$message)
        );

        return \$this->sendJsonResponse(
            [\x27html\x27 => \$html],
            \$status
        );
    }

    /*
     * Get an array of all the payload paths we need to load
     *
     * @param \$types array
     * @return array
     */
    /**
     * @return non-falsy-string[]
     */
    public function getPayloadPaths(\$types, PathsHelper \$pathsHelper): array
    {
        \$payloadPaths = [];

        foreach (\$types as \$type) {
            // takes an input like mautic.lead_on_something
            // converts to array pieces using _
            \$typePath = explode(\x27_\x27, \$type);

            // pull the prefix into its own variable
            \$prefix = \$typePath[0];

            // now that we have the remove it from the array
            unset(\$typePath[0]);

            // build the event name by putting the pieces back together
            \$eventName = implode(\x27_\x27, \$typePath);

            // default the path to core
            \$payloadPath = \$pathsHelper->getSystemPath(\x27bundles\x27, true);

            // if plugin is in first part of the string this is an addon
            // input is plugin.bundlename or mautic.bundlename
            if (strpos(\x27plugin.\x27, \$prefix)) {
                \$payloadPath = \$pathsHelper->getSystemPath(\x27plugins\x27, true);
            }

            \$prefixParts = explode(\x27.\x27, \$prefix);

            \$bundleName = array_pop(\$prefixParts);

            \$payloadPath .= \x27/\x27.ucfirst(\$bundleName).\x27Bundle/Assets/WebhookPayload/\x27.\$bundleName.\x27_\x27.\$eventName.\x27.json\x27;

            \$payloadPaths[\$type] = \$payloadPath;
        }

        return \$payloadPaths;
    }

    /*
     * Iterate through the paths and get the json payloads
     *
     * @param  \$paths array
     * @return \$payload array
     */
    /**
     * @return mixed[]
     */
    public function loadPayloads(\$paths): array
    {
        \$payloads = [];

        foreach (\$paths as \$key => \$path) {
            if (file_exists(\$path)) {
                \$payloads[\$key] = json_decode(file_get_contents(\$path), true);
            }
        }

        return \$payloads;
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
        return "@bundles/WebhookBundle/Controller/AjaxController.php";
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
        return new Source("", "@bundles/WebhookBundle/Controller/AjaxController.php", "/var/www/html/mautic/app/bundles/WebhookBundle/Controller/AjaxController.php");
    }
}
