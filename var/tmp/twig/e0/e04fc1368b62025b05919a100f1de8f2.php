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

/* @bundles/CoreBundle/Twig/Extension/SearchCommandListExtension.php */
class __TwigTemplate_eb68ed4a057e18267b0377d1d8c568f5 extends Template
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

use Mautic\\CoreBundle\\Service\\SearchCommandListInterface;
use Twig\\Extension\\AbstractExtension;
use Twig\\TwigFunction;

class SearchCommandListExtension extends AbstractExtension
{
    public function __construct(
        protected SearchCommandListInterface \$searchCommandList,
    ) {
    }

    public function getFunctions()
    {
        return [
            new TwigFunction(\x27searchCommandList\x27, [\$this, \x27getSearchCommandList\x27], [\x27is_safe\x27 => [\x27all\x27]]),
        ];
    }

    /**
     * @return mixed[]
     */
    public function getSearchCommandList(): array
    {
        return \$this->searchCommandList->getList();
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
        return "@bundles/CoreBundle/Twig/Extension/SearchCommandListExtension.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Extension/SearchCommandListExtension.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Extension/SearchCommandListExtension.php");
    }
}
