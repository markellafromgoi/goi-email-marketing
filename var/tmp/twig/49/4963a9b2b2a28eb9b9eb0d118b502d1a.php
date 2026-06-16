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

/* @bundles/CoreBundle/ProcessSignal/Exception/SignalCaughtException.php */
class __TwigTemplate_c02485c54fb9234588e4b362f594084c extends Template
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

namespace Mautic\\CoreBundle\\ProcessSignal\\Exception;

use Mautic\\CoreBundle\\ProcessSignal\\ProcessSignalState;

class SignalCaughtException extends \\Exception
{
    public function __construct(int \$signal, private ?ProcessSignalState \$state = null)
    {
        parent::__construct(sprintf(\x27Signal received: \"%d\"\x27, \$signal), \$signal);
    }

    public function getState(): ?ProcessSignalState
    {
        return \$this->state;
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
        return "@bundles/CoreBundle/ProcessSignal/Exception/SignalCaughtException.php";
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
        return new Source("", "@bundles/CoreBundle/ProcessSignal/Exception/SignalCaughtException.php", "/var/www/html/mautic/app/bundles/CoreBundle/ProcessSignal/Exception/SignalCaughtException.php");
    }
}
