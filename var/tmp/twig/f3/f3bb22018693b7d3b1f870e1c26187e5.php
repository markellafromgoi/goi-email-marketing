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

/* @bundles/AssetBundle/Event/AssetExportListEvent.php */
class __TwigTemplate_6e311bc5beda338101516a8b58f9e3b7 extends Template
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

namespace Mautic\\AssetBundle\\Event;

use Mautic\\CoreBundle\\Event\\CommonEvent;

final class AssetExportListEvent extends CommonEvent
{
    /**
     * @var array<string>
     */
    private array \$list = [];

    /**
     * @param list<array<string, array<string, mixed>>> \$data
     */
    public function __construct(private array \$data)
    {
    }

    /**
     * @return list<array<string, array<string, mixed>>>
     */
    public function getEntityData(): array
    {
        return \$this->data;
    }

    public function setList(string \$item): void
    {
        if (!in_array(\$item, \$this->list)) {
            \$this->list[] = \$item;
        }
    }

    /**
     * @return array<string>|null
     */
    public function getList(): ?array
    {
        return \$this->list ?? null;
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
        return "@bundles/AssetBundle/Event/AssetExportListEvent.php";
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
        return new Source("", "@bundles/AssetBundle/Event/AssetExportListEvent.php", "/var/www/html/mautic/app/bundles/AssetBundle/Event/AssetExportListEvent.php");
    }
}
