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

/* @bundles/CoreBundle/Twig/Extension/StorageExtension.php */
class __TwigTemplate_56dfe326079965dc9bcd1adf0ab94708 extends Template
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

namespace Mautic\\CoreBundle\\Twig\\Extension;

use Twig\\Extension\\AbstractExtension;
use Twig\\TwigFunction;

/**
 * The main goal of this function is to save Twig\x27s context into memory
 * from child templates, so that it can be restored by parent templates.
 * This is a workaround as Twig doesn\x27t support passing back variables
 * from child to parent templates.
 */
class StorageExtension extends AbstractExtension
{
    /**
     * @var array<string,mixed>
     */
    protected array \$storage = [];

    public function getFunctions()
    {
        return [
            new TwigFunction(\x27save\x27, [\$this, \x27save\x27], [\x27needs_context\x27 => true]),
            new TwigFunction(\x27restore\x27, [\$this, \x27restore\x27], [\x27needs_context\x27 => true]),
        ];
    }

    /**
     * @param mixed \$context
     */
    public function save(\$context, string \$name): void
    {
        \$this->storage[\$name] = \$context;
    }

    /**
     * @param mixed \$context
     */
    public function restore(&\$context, string \$name): void
    {
        \$context = array_merge(\$context, \$this->storage[\$name]);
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
        return "@bundles/CoreBundle/Twig/Extension/StorageExtension.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Extension/StorageExtension.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Extension/StorageExtension.php");
    }
}
