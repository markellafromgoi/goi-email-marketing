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

/* @bundles/CoreBundle/Loader/EnvVars/SAMLEnvVars.php */
class __TwigTemplate_54854aca6f86acdd21735b21bec85e5c extends Template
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

class SAMLEnvVars implements EnvVarsInterface
{
    public static function load(ParameterBag \$config, ParameterBag \$defaultConfig, ParameterBag \$envVars): void
    {
        if (\$entityId = \$config->get(\x27saml_idp_entity_id\x27)) {
            \$samlEntityId = \$entityId;
        } elseif (\$siteUrl = \$config->get(\x27site_url\x27)) {
            \$parts        = parse_url(\$siteUrl);
            \$scheme       = !empty(\$parts[\x27scheme\x27]) ? \$parts[\x27scheme\x27] : \x27http\x27;
            \$samlEntityId = \$scheme.\x27://\x27.\$parts[\x27host\x27];
        } else {
            \$samlEntityId = \x27mautic\x27;
        }

        \$envVars->set(\x27MAUTIC_SAML_ENTITY_ID\x27, \$samlEntityId);

        \$samlEnabled = (bool) \$config->get(\x27saml_idp_metadata\x27);
        \$envVars->set(\x27MAUTIC_SAML_ENABLED\x27, \$samlEnabled);

        \$envVars->set(\x27MAUTIC_SAML_LOGIN_PATH\x27, \x27/s/saml/login\x27);
        \$envVars->set(\x27MAUTIC_SAML_LOGIN_CHECK_PATH\x27, \x27/s/saml/login_check\x27);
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
        return "@bundles/CoreBundle/Loader/EnvVars/SAMLEnvVars.php";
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
        return new Source("", "@bundles/CoreBundle/Loader/EnvVars/SAMLEnvVars.php", "/var/www/html/mautic/app/bundles/CoreBundle/Loader/EnvVars/SAMLEnvVars.php");
    }
}
