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

/* @bundles/CoreBundle/Exception/DeleteEntitiesDependencyException.php */
class __TwigTemplate_59ac9f18f28a5d5d362d848f2c8668da extends Template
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

final class DeleteEntitiesDependencyException extends \\Exception
{
    /**
     * @param object[] \$deletedEntities
     * @param object[] \$unableToDeleteEntities
     */
    public function __construct(
        private array \$deletedEntities,
        private array \$unableToDeleteEntities,
        string \$message = \x27\x27,
        int \$code = Response::HTTP_CONFLICT,
    ) {
        parent::__construct(\$message, \$code);
    }

    /**
     * @return object[]
     */
    public function getDeletedEntities(): array
    {
        return \$this->deletedEntities;
    }

    /**
     * @return object[]
     */
    public function getUnableToDeleteEntities(): array
    {
        return \$this->unableToDeleteEntities;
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
        return "@bundles/CoreBundle/Exception/DeleteEntitiesDependencyException.php";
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
        return new Source("", "@bundles/CoreBundle/Exception/DeleteEntitiesDependencyException.php", "/var/www/html/mautic/app/bundles/CoreBundle/Exception/DeleteEntitiesDependencyException.php");
    }
}
