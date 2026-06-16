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

/* @bundles/CoreBundle/Exception/DeleteEntityDependencyException.php */
class __TwigTemplate_9a1d4c19462b68ad0e18b4e73116d6b3 extends Template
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

namespace Mautic\\CoreBundle\\Exception;

use Symfony\\Component\\HttpFoundation\\Response;

final class DeleteEntityDependencyException extends \\Exception
{
    /**
     * @param string[] \$errors
     */
    public function __construct(
        private array \$errors = [],
        string \$message = \x27\x27,
        int \$code = Response::HTTP_CONFLICT,
    ) {
        parent::__construct(\$message, \$code);
    }

    /**
     * @return string[]
     */
    public function getErrors(): array
    {
        return \$this->errors;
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
        return "@bundles/CoreBundle/Exception/DeleteEntityDependencyException.php";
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
        return new Source("", "@bundles/CoreBundle/Exception/DeleteEntityDependencyException.php", "/var/www/html/mautic/app/bundles/CoreBundle/Exception/DeleteEntityDependencyException.php");
    }
}
