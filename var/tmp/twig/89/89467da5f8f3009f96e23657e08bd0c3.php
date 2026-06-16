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

/* @bundles/CoreBundle/Helper/TrailingSlashHelper.php */
class __TwigTemplate_56fc544cea96f016dc5d4f733306cba2 extends Template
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

use Symfony\\Component\\HttpFoundation\\Request;

class TrailingSlashHelper
{
    public function __construct(
        private CoreParametersHelper \$coreParametersHelper,
    ) {
    }

    public function getSafeRedirectUrl(Request \$request): string
    {
        \$siteUrl  = \$this->coreParametersHelper->get(\x27site_url\x27);
        \$pathInfo = substr(\$request->getPathInfo(), 0, -1);

        return rtrim(\$siteUrl, \x27/\x27).\x27/\x27.ltrim(\$pathInfo, \x27/\x27);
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
        return "@bundles/CoreBundle/Helper/TrailingSlashHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/TrailingSlashHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/TrailingSlashHelper.php");
    }
}
