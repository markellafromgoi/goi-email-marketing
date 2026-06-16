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

/* @bundles/CoreBundle/Helper/CoreParametersHelper.php */
class __TwigTemplate_59c5c1315c52bbe4e93142038c003f2c extends Template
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

use Mautic\\CoreBundle\\Loader\\ParameterLoader;
use Symfony\\Component\\DependencyInjection\\ContainerInterface;

class CoreParametersHelper
{
    private \\Symfony\\Component\\HttpFoundation\\ParameterBag \$parameters;

    private ?array \$resolvedParameters = null;

    public function __construct(
        private ContainerInterface \$container,
    ) {
        \$loader = new ParameterLoader();

        \$this->parameters = \$loader->getParameterBag();

        \$this->resolveParameters();
    }

    /**
     * @param string \$name
     * @param mixed  \$default
     *
     * @return mixed
     */
    public function get(\$name, \$default = null)
    {
        \$name = \$this->stripMauticPrefix(\$name);

        if (\x27db_table_prefix\x27 === \$name && defined(\x27MAUTIC_TABLE_PREFIX\x27)) {
            // use the constant in case in the installer
            return MAUTIC_TABLE_PREFIX;
        }

        // First check the container so that Symfony will resolve container parameters within Mautic config values
        \$containerName = sprintf(\x27mautic.%s\x27, \$name);
        if (\$this->container->hasParameter(\$containerName)) {
            return \$this->container->getParameter(\$containerName);
        }

        return \$this->parameters->get(\$name, \$default);
    }

    /**
     * @param string \$name
     */
    public function has(\$name): bool
    {
        return \$this->parameters->has(\$this->stripMauticPrefix(\$name));
    }

    public function all(): array
    {
        return \$this->resolvedParameters;
    }

    private function stripMauticPrefix(string \$name): string
    {
        return str_replace(\x27mautic.\x27, \x27\x27, \$name);
    }

    private function resolveParameters(): void
    {
        \$all = \$this->parameters->all();

        foreach (\$all as \$key => \$value) {
            \$this->resolvedParameters[\$key] = \$this->get(\$key, \$value);
        }
    }

    public function getDefaultTimezone(): string
    {
        if (!empty(\$this->get(\x27default_timezone\x27))) {
            return \$this->get(\x27default_timezone\x27);
        }

        return \x27UTC\x27;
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
        return "@bundles/CoreBundle/Helper/CoreParametersHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/CoreParametersHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/CoreParametersHelper.php");
    }
}
