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

/* @bundles/CampaignBundle/DTO/EventLogStatsDto.php */
class __TwigTemplate_d3b90d8e7998587a40ec06f4915eaf34 extends Template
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

namespace Mautic\\CampaignBundle\\DTO;

final readonly class EventLogStatsDto
{
    public function __construct(
        public int \$totalExecutions = 0,
        public int \$uniqueExecutions = 0,
        public int \$pendingExecutions = 0,
        public int \$maxRotations = 0,
        public int \$negativePathCount = 0,
        public int \$positivePathCount = 0,
        public ?\\DateTimeImmutable \$firstExecutionDate = null,
        public ?\\DateTimeImmutable \$lastExecutionDate = null,
    ) {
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
        return "@bundles/CampaignBundle/DTO/EventLogStatsDto.php";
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
        return new Source("", "@bundles/CampaignBundle/DTO/EventLogStatsDto.php", "/var/www/html/mautic/app/bundles/CampaignBundle/DTO/EventLogStatsDto.php");
    }
}
