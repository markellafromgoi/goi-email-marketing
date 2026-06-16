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

/* @bundles/CoreBundle/Loader/EnvVars/ElFinderEnvVars.php */
class __TwigTemplate_ca5033bf98678f0a2e7aeb696cc0b512 extends Template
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

class ElFinderEnvVars implements EnvVarsInterface
{
    public static function load(ParameterBag \$config, ParameterBag \$defaultConfig, ParameterBag \$envVars): void
    {
        \$root = rtrim((string) \$defaultConfig->get(\x27local_root\x27), \x27/\x27) ?: \x27%kernel.project_dir%\x27;

        \$relativeImageFolderPath = trim((string) \$config->get(\x27image_path\x27), \x27/\x27);
        \$absoluteImageFolderPath = \$root.\x27/\x27.\$relativeImageFolderPath;
        \$envVars->set(\x27MAUTIC_EL_FINDER_PATH\x27, \$absoluteImageFolderPath);

        \$url = rtrim((string) \$config->get(\x27site_url\x27), \x27/\x27).\x27/\x27.\$relativeImageFolderPath;
        \$envVars->set(\x27MAUTIC_EL_FINDER_URL\x27, \$url);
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
        return "@bundles/CoreBundle/Loader/EnvVars/ElFinderEnvVars.php";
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
        return new Source("", "@bundles/CoreBundle/Loader/EnvVars/ElFinderEnvVars.php", "/var/www/html/mautic/app/bundles/CoreBundle/Loader/EnvVars/ElFinderEnvVars.php");
    }
}
