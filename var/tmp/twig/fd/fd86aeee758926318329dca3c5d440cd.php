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

/* @bundles/IntegrationsBundle/Sync/Logger/DebugLogger.php */
class __TwigTemplate_62d7965b52c40b74a782c0255ed157e7 extends Template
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

namespace Mautic\\IntegrationsBundle\\Sync\\Logger;

use Psr\\Log\\LoggerInterface;
use Psr\\Log\\LogLevel;

class DebugLogger
{
    private static ?LoggerInterface \$logger = null;

    public function __construct(LoggerInterface \$logger)
    {
        static::\$logger = \$logger;
    }

    /**
     * @param string \$integration
     * @param string \$loggedFrom
     * @param string \$message
     * @param string \$urgency
     */
    public static function log(\$integration, \$message, \$loggedFrom = null, array \$context = [], \$urgency = LogLevel::DEBUG): void
    {
        if (!static::\$logger) {
            return;
        }

        if (null !== \$loggedFrom) {
            \$context[\x27logged from\x27] = \$loggedFrom;
        }

        static::\$logger->\$urgency(strtoupper(\$integration).\x27 SYNC: \x27.\$message, \$context);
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
        return "@bundles/IntegrationsBundle/Sync/Logger/DebugLogger.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Sync/Logger/DebugLogger.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Sync/Logger/DebugLogger.php");
    }
}
