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

/* @bundles/CoreBundle/Loader/EnvVars/SiteUrlEnvVars.php */
class __TwigTemplate_001b9efea5666da630cb7b154d3b19e8 extends Template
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

namespace Mautic\\CoreBundle\\Loader\\EnvVars;

use Symfony\\Component\\HttpFoundation\\ParameterBag;

class SiteUrlEnvVars implements EnvVarsInterface
{
    public static function load(ParameterBag \$config, ParameterBag \$defaultConfig, ParameterBag \$envVars): void
    {
        // Default all to null so that they are defined
        self::setNull(\$envVars);

        if (!\$siteUrl = \$config->get(\x27site_url\x27)) {
            return;
        }

        \$parts = parse_url(\$siteUrl);

        // Host
        if (empty(\$parts[\x27host\x27])) {
            return;
        }
        \$envVars->set(\x27MAUTIC_REQUEST_CONTEXT_HOST\x27, \$parts[\x27host\x27]);

        // Scheme
        \$scheme = !empty(\$parts[\x27scheme\x27]) ? \$parts[\x27scheme\x27] : \x27http\x27;
        \$envVars->set(\x27MAUTIC_REQUEST_CONTEXT_SCHEME\x27, \$scheme);

        // Path
        if (!empty(\$parts[\x27path\x27])) {
            \$path = str_replace([\x27index.php\x27], \x27\x27, \$parts[\x27path\x27]);

            // Check and remove trailing slash to prevent double // in Symfony cli generated URLs
            if (str_ends_with(\$path, \x27/\x27)) {
                \$path = substr(\$path, 0, -1);
            }

            \$envVars->set(\x27MAUTIC_REQUEST_CONTEXT_BASE_URL\x27, \$path);
        }

        // Port
        if (!empty(\$parts[\x27port\x27])) {
            \$portKey = (\x27http\x27 === \$scheme) ? \x27MAUTIC_REQUEST_CONTEXT_HTTP_PORT\x27 : \x27MAUTIC_REQUEST_CONTEXT_HTTPS_PORT\x27;
            \$envVars->set(\$portKey, \$parts[\x27port\x27]);
        }
    }

    private static function setNull(ParameterBag \$envVars): void
    {
        \$envVars->set(\x27MAUTIC_REQUEST_CONTEXT_HOST\x27, null);
        \$envVars->set(\x27MAUTIC_REQUEST_CONTEXT_SCHEME\x27, null);
        \$envVars->set(\x27MAUTIC_REQUEST_CONTEXT_BASE_URL\x27, null);
        \$envVars->set(\x27MAUTIC_REQUEST_CONTEXT_HTTP_PORT\x27, 80);
        \$envVars->set(\x27MAUTIC_REQUEST_CONTEXT_HTTPS_PORT\x27, 443);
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
        return "@bundles/CoreBundle/Loader/EnvVars/SiteUrlEnvVars.php";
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
        return new Source("", "@bundles/CoreBundle/Loader/EnvVars/SiteUrlEnvVars.php", "/var/www/html/mautic/app/bundles/CoreBundle/Loader/EnvVars/SiteUrlEnvVars.php");
    }
}
