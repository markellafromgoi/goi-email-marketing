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

/* @bundles/IntegrationsBundle/Controller/UpdateFieldController.php */
class __TwigTemplate_6541c239335d6995eebebde0a8e583d8 extends Template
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

namespace Mautic\\IntegrationsBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\CommonController;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;

class UpdateFieldController extends CommonController
{
    public function updateAction(Request \$request, string \$integration, string \$object, string \$field): JsonResponse
    {
        // Clear the session of previously stored fields in case it got stuck
        \$session       = \$request->getSession();
        \$updatedFields = \$session->get(sprintf(\x27%s-fields\x27, \$integration), []);

        if (!isset(\$updatedFields[\$object])) {
            \$updatedFields[\$object] = [];
        }

        if (!isset(\$updatedFields[\$object][\$field])) {
            \$updatedFields[\$object][\$field] = [];
        }

        if (\$mappedField = \$request->request->get(\x27mappedField\x27)) {
            \$updatedFields[\$object][\$field][\x27mappedField\x27] = \$mappedField;
        }

        if (\$syncDirection = \$request->request->get(\x27syncDirection\x27)) {
            \$updatedFields[\$object][\$field][\x27syncDirection\x27] = \$syncDirection;
        }

        \$session->set(sprintf(\x27%s-fields\x27, \$integration), \$updatedFields);

        return new JsonResponse([]);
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
        return "@bundles/IntegrationsBundle/Controller/UpdateFieldController.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Controller/UpdateFieldController.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Controller/UpdateFieldController.php");
    }
}
