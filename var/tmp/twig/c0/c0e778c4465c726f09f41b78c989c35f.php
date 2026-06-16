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

/* @bundles/PluginBundle/EventListener/IntegrationSubscriber.php */
class __TwigTemplate_d415dd0e63b2395817264c0411e1798f extends Template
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

namespace Mautic\\PluginBundle\\EventListener;

use Mautic\\PluginBundle\\Event\\PluginIntegrationRequestEvent;
use Mautic\\PluginBundle\\Helper\\oAuthHelper;
use Mautic\\PluginBundle\\PluginEvents;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\Console\\Output\\ConsoleOutput;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

/**
 * This class can provide useful debugging information for API requests and responses.
 * The information is displayed when a command is executed from the console and the -vv flag is passed to it.
 */
class IntegrationSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private LoggerInterface \$logger,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            PluginEvents::PLUGIN_ON_INTEGRATION_RESPONSE => [\x27onResponse\x27, 0],
            PluginEvents::PLUGIN_ON_INTEGRATION_REQUEST  => [\x27onRequest\x27, 0],
        ];
    }

    /*
     * Request event
     */
    public function onRequest(PluginIntegrationRequestEvent \$event): void
    {
        \$name     = strtoupper(\$event->getIntegrationName());
        \$headers  = var_export(\$event->getHeaders(), true);
        \$params   = var_export(\$event->getParameters(), true);
        \$settings = var_export(\$event->getSettings(), true);

        if (defined(\x27IN_MAUTIC_CONSOLE\x27) && defined(\x27MAUTIC_CONSOLE_VERBOSITY\x27)
            && MAUTIC_CONSOLE_VERBOSITY >= ConsoleOutput::VERBOSITY_VERY_VERBOSE) {
            \$output = new ConsoleOutput();
            \$output->writeln(\x27<fg=magenta>REQUEST:</>\x27);
            \$output->writeln(\x27<fg=white>\x27.\$event->getMethod().\x27 \x27.\$event->getUrl().\x27</>\x27);
            \$output->writeln(\x27<fg=cyan>\x27.\$headers.\x27</>\x27);
            \$output->writeln(\x27\x27);
            \$output->writeln(\x27<fg=cyan>\x27.\$params.\x27</>\x27);
            \$output->writeln(\x27\x27);
            \$output->writeln(\x27<fg=cyan>\x27.\$settings.\x27</>\x27);
        } else {
            \$this->logger->debug(\"\$name REQUEST URL: \".\$event->getMethod().\x27 \x27.\$event->getUrl());
            if (\x27\x27 !== \$headers) {
                \$hashedHeaders  = oAuthHelper::sanitizeHeaderData(\$event->getHeaders());
                \$headers        = var_export(\$hashedHeaders, true);
                \$this->logger->debug(\"\$name REQUEST HEADERS: \\n\".\$headers.PHP_EOL);
            }
            if (\x27\x27 !== \$params) {
                \$this->logger->debug(\"\$name REQUEST PARAMS: \\n\".\$params.PHP_EOL);
            }
            if (\x27\x27 !== \$settings) {
                \$this->logger->debug(\"\$name REQUEST SETTINGS: \\n\".\$settings.PHP_EOL);
            }
        }
    }

    /*
     * Response event
     */
    public function onResponse(PluginIntegrationRequestEvent \$event): void
    {
        \$response = \$event->getResponse();
        \$headers  = var_export(\$response->getHeaders(), true);
        \$name     = strtoupper(\$event->getIntegrationName());
        \$isJson   = isset(\$response->getHeaders()[\x27Content-Type\x27]) && preg_grep(\x27/application\\/json/\x27, \$response->getHeaders()[\x27Content-Type\x27]);
        \$json     = \$isJson ? str_replace(\x27    \x27, \x27  \x27, json_encode(json_decode(\$response->getBody()), JSON_PRETTY_PRINT)) : \x27\x27;
        \$xml      = \x27\x27;
        \$isXml    = isset(\$response->getHeaders()[\x27Content-Type\x27]) && preg_grep(\x27/text\\/xml/\x27, \$response->getHeaders()[\x27Content-Type\x27]);
        if (\$isXml) {
            \$doc                     = new \\DOMDocument(\x271.0\x27);
            \$doc->preserveWhiteSpace = false;
            \$doc->formatOutput       = true;
            \$doc->loadXML(\$response->getBody());
            \$xml = \$doc->saveXML();
        }

        if (defined(\x27IN_MAUTIC_CONSOLE\x27) && defined(\x27MAUTIC_CONSOLE_VERBOSITY\x27)
            && MAUTIC_CONSOLE_VERBOSITY >= ConsoleOutput::VERBOSITY_VERY_VERBOSE) {
            \$output = new ConsoleOutput();
            \$output->writeln(sprintf(\x27<fg=magenta>RESPONSE: %d</>\x27, \$response->getStatusCode()));
            \$output->writeln(\x27<fg=cyan>\x27.\$headers.\x27</>\x27);
            \$output->writeln(\x27\x27);

            if (\$isJson) {
                \$output->writeln(\x27<fg=cyan>\x27.\$json.\x27</>\x27);
            } elseif (\$isXml) {
                \$output->writeln(\x27<fg=cyan>\x27.\$xml.\x27</>\x27);
            } else {
                \$output->writeln(\x27<fg=cyan>\x27.\$response->getBody().\x27</>\x27);
            }
        } else {
            \$this->logger->debug(\"\$name RESPONSE CODE: {\$response->getStatusCode()}\");
            if (\x27\x27 !== \$headers) {
                \$this->logger->debug(\"\$name RESPONSE HEADERS: \\n\".\$headers.PHP_EOL);
            }
            if (\x27\x27 !== \$json || \x27\x27 !== \$xml || \x27\x27 !== \$response->getBody()) {
                \$body = \"\$name RESPONSE BODY: \";
                if (\$isJson) {
                    \$body .= \$json;
                } elseif (\$isXml) {
                    \$body .= \$xml;
                } else {
                    \$body = \$response->getBody();
                }

                \$this->logger->debug(\$body);
            }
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
        return "@bundles/PluginBundle/EventListener/IntegrationSubscriber.php";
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
        return new Source("", "@bundles/PluginBundle/EventListener/IntegrationSubscriber.php", "/var/www/html/mautic/app/bundles/PluginBundle/EventListener/IntegrationSubscriber.php");
    }
}
