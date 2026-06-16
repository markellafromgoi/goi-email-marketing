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

/* @bundles/ReportBundle/Model/ExportResponse.php */
class __TwigTemplate_a1eebcd2373dcced2af217fa4a66fa1c extends Template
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

namespace Mautic\\ReportBundle\\Model;

use Symfony\\Component\\HttpFoundation\\Response;

class ExportResponse
{
    /**
     * @param string \$fileName
     */
    public static function setResponseHeaders(Response \$response, \$fileName): void
    {
        \$response->headers->set(\x27Content-Type\x27, \x27application/octet-stream\x27);
        \$response->headers->set(\x27Content-Disposition\x27, \x27attachment; filename=\"\x27.\$fileName.\x27\"\x27);
        \$response->headers->set(\x27Expires\x27, \x270\x27);
        \$response->headers->set(\x27Cache-Control\x27, \x27must-revalidate\x27);
        \$response->headers->set(\x27Pragma\x27, \x27public\x27);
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
        return "@bundles/ReportBundle/Model/ExportResponse.php";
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
        return new Source("", "@bundles/ReportBundle/Model/ExportResponse.php", "/var/www/html/mautic/app/bundles/ReportBundle/Model/ExportResponse.php");
    }
}
