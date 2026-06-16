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

/* @bundles/CoreBundle/Helper/Tree/JsPlumbFormatter.php */
class __TwigTemplate_a24d34ffab0a08424f87b4f803b779e1 extends Template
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

namespace Mautic\\CoreBundle\\Helper\\Tree;

/**
 * Will generate this structure:.
 *
 * [
 *  \"levels\":[
 *    \"nodes\":[
 *      { \"id\":\"1\", \"name\":\"foo\" },
 *      { \"id\":\"2\", \"name\":\"bar\" }
 *    ],
 *  ],
 *  \"edges\":[
 *    { \"source\":\"1\", \"target\":\"2\" }
 *  ]
 *];
 */
class JsPlumbFormatter implements NodeFormatterInterface
{
    /**
     * @return mixed[]
     */
    public function format(NodeInterface \$node): array
    {
        \$iterator = new \\RecursiveIteratorIterator(\$node, \\RecursiveIteratorIterator::SELF_FIRST);
        \$data     = \$this->addNodeAndEdges(\$node, [\x27levels\x27 => [], \x27edges\x27 => []], 0);

        foreach (\$iterator as \$childNode) {
            \$data = \$this->addNodeAndEdges(\$childNode, \$data, \$iterator->getDepth() + 1);
        }

        return \$data;
    }

    /**
     * @param mixed[] \$data
     *
     * @return mixed[]
     */
    private function addNodeAndEdges(NodeInterface \$parentNode, array \$data, int \$depth): array
    {
        \$parentParentId = \$parentNode->getParent() ? \$parentNode->getParent()->getValue() : 0;
        \$id             = \"{\$parentParentId}-{\$parentNode->getValue()}\";
        \$node           = [
            \x27id\x27   => \$id,
            \x27name\x27 => \$parentNode->getParam(\x27name\x27),
            \x27link\x27 => \$parentNode->getParam(\x27link\x27),
        ];

        if (\$message = \$parentNode->getParam(\x27message\x27)) {
            \$node[\x27message\x27] = \$message;
        }

        \$data[\x27levels\x27][\$depth][\x27nodes\x27][] = \$node;

        foreach (\$parentNode->getChildrenArray() as \$childNode) {
            \$data[\x27edges\x27][] = [\x27source\x27 => \$id, \x27target\x27 => \"{\$parentNode->getValue()}-{\$childNode->getValue()}\"];
        }

        return \$data;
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
        return "@bundles/CoreBundle/Helper/Tree/JsPlumbFormatter.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/Tree/JsPlumbFormatter.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/Tree/JsPlumbFormatter.php");
    }
}
