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

/* @bundles/ProjectBundle/DTO/DetailRoute.php */
class __TwigTemplate_f1528ffc6d2371cb2a78a7618c752e27 extends Template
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

namespace Mautic\\ProjectBundle\\DTO;

final readonly class DetailRoute
{
    /**
     * @param array<string, scalar|\\Stringable|null> \$otherParameters
     */
    public function __construct(
        public string \$route,
        private string \$idParameterName,
        private array \$otherParameters = [],
    ) {
    }

    /**
     * @return array<string, scalar|\\Stringable|null>
     */
    public function getParameters(int|string|\\Stringable \$id): array
    {
        return [\$this->idParameterName => \$id] + \$this->otherParameters;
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
        return "@bundles/ProjectBundle/DTO/DetailRoute.php";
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
        return new Source("", "@bundles/ProjectBundle/DTO/DetailRoute.php", "/var/www/html/mautic/app/bundles/ProjectBundle/DTO/DetailRoute.php");
    }
}
