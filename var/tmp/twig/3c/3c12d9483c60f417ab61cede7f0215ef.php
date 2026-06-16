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

/* @bundles/SmsBundle/Controller/AjaxController.php */
class __TwigTemplate_a09751b6f434e8c6cd611ac06c93b039 extends Template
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

namespace Mautic\\SmsBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\AjaxController as CommonAjaxController;
use Mautic\\CoreBundle\\Controller\\AjaxLookupControllerTrait;
use Mautic\\CoreBundle\\Helper\\CacheStorageHelper;
use Mautic\\EmailBundle\\Model\\EmailModel;
use Mautic\\SmsBundle\\Broadcast\\BroadcastQuery;
use Mautic\\SmsBundle\\Event\\TokensBuildEvent;
use Mautic\\SmsBundle\\Model\\SmsModel;
use Mautic\\SmsBundle\\SmsEvents;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;

class AjaxController extends CommonAjaxController
{
    use AjaxLookupControllerTrait;

    public function getSmsCountStatsAction(Request \$request, BroadcastQuery \$broadcastQuery, CacheStorageHelper \$cacheStorageHelper): JsonResponse
    {
        /** @var SmsModel \$model */
        \$model = \$this->getModel(\x27sms\x27);

        \$id  = \$request->get(\x27id\x27);
        \$ids = \$request->query->all()[\x27ids\x27] ?? [];

        // Support for legacy calls
        if (!\$ids && \$id) {
            \$ids = [\$id];
        }

        \$data = [];
        foreach (\$ids as \$id) {
            if (\$sms = \$model->getEntity(\$id)) {
                if (\x27list\x27 !== \$sms->getSmsType()) {
                    continue;
                }

                \$pending = \$broadcastQuery->getPendingCount(\$sms);
                \$cacheStorageHelper->set(sprintf(\x27%s|%s|%s\x27, \x27sms\x27, \$sms->getId(), \x27pending\x27), \$pending);
                if (!\$pending) {
                    continue;
                }
                \$data[] = [
                    \x27id\x27          => \$id,
                    \x27pending\x27     => \$this->translator->trans(
                        \x27mautic.sms.stat.leadcount\x27,
                        [\x27%count%\x27 => \$pending]
                    ),
                ];
            }
        }

        // Support for legacy calls
        if (\$request->get(\x27id\x27)) {
            \$data = \$data[0];
        } else {
            \$data = [
                \x27success\x27 => 1,
                \x27stats\x27   => \$data,
            ];
        }

        return new JsonResponse(\$data);
    }

    public function getBuilderTokensAction(Request \$request, ?EventDispatcherInterface \$eventDispatcher = null): JsonResponse
    {
        \$query  = \$request->get(\x27query\x27, \x27\x27);
        \$tokens = \$this->getBuilderTokens(\$query);
        \$event  = new TokensBuildEvent(\$tokens);
        \$eventDispatcher->dispatch(\$event, SmsEvents::ON_SMS_TOKENS_BUILD);

        return \$this->sendJsonResponse([\x27tokens\x27=>\$event->getTokens()]);
    }

    /**
     * Just selected get tokens from email  builder.
     *
     * @param string|null \$query
     *
     * @return array<string,array<int|string>>
     */
    protected function getBuilderTokens(\$query): array
    {
        /** @var EmailModel \$model */
        \$model        = \$this->getModel(\x27email\x27);
        \$components   = \$model->getBuilderComponents(null, [\x27tokens\x27], \$query);
        \$findTokens   = [\x27{contactfield=\x27, \x27{assetlink\x27, \x27{pagelink\x27];
        \$returnTokens = [];
        \$tokens       = \$components[\x27tokens\x27];

        array_map(
            function (\$token, \$value) use (\$findTokens, &\$returnTokens): void {
                foreach (\$findTokens as \$findToken) {
                    if (str_starts_with(\$token, \$findToken)) {
                        \$returnTokens[\$token] = \$value;
                    }
                }
            }, array_keys(\$tokens), \$tokens);

        return \$returnTokens;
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
        return "@bundles/SmsBundle/Controller/AjaxController.php";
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
        return new Source("", "@bundles/SmsBundle/Controller/AjaxController.php", "/var/www/html/mautic/app/bundles/SmsBundle/Controller/AjaxController.php");
    }
}
