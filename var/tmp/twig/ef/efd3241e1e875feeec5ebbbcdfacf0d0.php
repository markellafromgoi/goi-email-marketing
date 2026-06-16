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

/* @bundles/EmailBundle/MonitoredEmail/Accessor/ConfigAccessor.php */
class __TwigTemplate_935f1edefaca09092f0b80296707fb40 extends Template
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

namespace Mautic\\EmailBundle\\MonitoredEmail\\Accessor;

class ConfigAccessor
{
    /**
     * @param mixed[] \$config
     */
    public function __construct(
        private array \$config,
    ) {
    }

    /**
     * @return string
     */
    public function getPath()
    {
        return \$this->getProperty(\x27imap_path\x27);
    }

    /**
     * @return string
     */
    public function getUser()
    {
        return \$this->getProperty(\x27user\x27);
    }

    /**
     * @return string
     */
    public function getHost()
    {
        return \$this->getProperty(\x27host\x27);
    }

    /**
     * @return string
     */
    public function getFolder()
    {
        return \$this->getProperty(\x27folder\x27);
    }

    public function getKey(): string
    {
        return \$this->getPath().\x27_\x27.\$this->getUser();
    }

    public function isConfigured(): bool
    {
        return \$this->getHost() && \$this->getFolder();
    }

    /**
     * @return string|null
     */
    protected function getProperty(\$property)
    {
        return \$this->config[\$property] ?? null;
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
        return "@bundles/EmailBundle/MonitoredEmail/Accessor/ConfigAccessor.php";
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
        return new Source("", "@bundles/EmailBundle/MonitoredEmail/Accessor/ConfigAccessor.php", "/var/www/html/mautic/app/bundles/EmailBundle/MonitoredEmail/Accessor/ConfigAccessor.php");
    }
}
