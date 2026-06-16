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

/* @bundles/CoreBundle/Monolog/Handler/FileLogHandler.php */
class __TwigTemplate_2e2fbbf2489da7a377b0838f0d9782cb extends Template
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

namespace Mautic\\CoreBundle\\Monolog\\Handler;

use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Monolog\\Formatter\\FormatterInterface;
use Monolog\\Handler\\RotatingFileHandler;
use Monolog\\Level;

class FileLogHandler extends RotatingFileHandler
{
    public function __construct(CoreParametersHelper \$coreParametersHelper, FormatterInterface \$exceptionFormatter)
    {
        \$logPath     = \$coreParametersHelper->get(\x27log_path\x27);
        \$logFileName = \$coreParametersHelper->get(\x27log_file_name\x27);
        \$maxFiles    = \$coreParametersHelper->get(\x27max_log_files\x27);
        \$debugMode   = \$coreParametersHelper->get(\x27debug\x27, false) || (defined(\x27MAUTIC_ENV\x27) && \x27dev\x27 === MAUTIC_ENV);
        \$level       = \$debugMode ? Level::Debug : Level::Notice;

        if (\$debugMode) {
            \$this->setFormatter(\$exceptionFormatter);
        }

        parent::__construct(sprintf(\x27%s/%s\x27, \$logPath, \$logFileName), \$maxFiles, \$level);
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
        return "@bundles/CoreBundle/Monolog/Handler/FileLogHandler.php";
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
        return new Source("", "@bundles/CoreBundle/Monolog/Handler/FileLogHandler.php", "/var/www/html/mautic/app/bundles/CoreBundle/Monolog/Handler/FileLogHandler.php");
    }
}
