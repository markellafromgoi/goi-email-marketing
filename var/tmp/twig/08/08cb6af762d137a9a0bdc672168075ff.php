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

/* @bundles/CoreBundle/Twig/Extension/VersionExtension.php */
class __TwigTemplate_a2d87ba86e1ff122226274826bdb9849 extends Template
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

namespace Mautic\\CoreBundle\\Twig\\Extension;

use Mautic\\CoreBundle\\Helper\\AppVersion;
use Twig\\Extension\\AbstractExtension;
use Twig\\TwigFunction;

class VersionExtension extends AbstractExtension
{
    public function __construct(
        private AppVersion \$appVersion,
    ) {
    }

    public function getFunctions()
    {
        return [
            new TwigFunction(\x27mauticAppVersion\x27, [\$this, \x27getVersion\x27]),
        ];
    }

    public function getVersion(): string
    {
        return \$this->appVersion->getVersion();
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
        return "@bundles/CoreBundle/Twig/Extension/VersionExtension.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Extension/VersionExtension.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Extension/VersionExtension.php");
    }
}
