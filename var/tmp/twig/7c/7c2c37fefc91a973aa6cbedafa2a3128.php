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

/* @bundles/CategoryBundle/Event/CategoryTypeEntityEvent.php */
class __TwigTemplate_6844b621fa82aaf2053f524e8263c5cc extends Template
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

namespace Mautic\\CategoryBundle\\Event;

use Mautic\\CoreBundle\\Event\\CommonEvent;

final class CategoryTypeEntityEvent extends CommonEvent
{
    /**
     * @var array<mixed>
     */
    protected array \$types = [];

    /**
     * Returns the array of Category Type Entity.
     *
     * @return array<class-string[]>
     */
    public function getCategoryTypeEntity(string \$type): array
    {
        if (\x27global\x27 === \$type) {
            return \$this->types;
        }

        return [\$this->types[\$type]];
    }

    /**
     * @param array<mixed>|null \$data
     */
    public function addCategoryTypeEntity(string \$type, ?array \$data): void
    {
        if (!empty(\$data)) {
            if (!isset(\$data[\x27label\x27])) {
                \$data[\x27label\x27] = \x27mautic.\x27.\$type.\x27.\x27.\$type;
            }
            \$this->types[\$type] = \$data;
        }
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
        return "@bundles/CategoryBundle/Event/CategoryTypeEntityEvent.php";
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
        return new Source("", "@bundles/CategoryBundle/Event/CategoryTypeEntityEvent.php", "/var/www/html/mautic/app/bundles/CategoryBundle/Event/CategoryTypeEntityEvent.php");
    }
}
