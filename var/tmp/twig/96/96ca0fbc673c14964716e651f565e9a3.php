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

/* @bundles/CampaignBundle/DTO/PublishStateDateRange.php */
class __TwigTemplate_2e1152f3b4b189878888c233085cdb9a extends Template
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

final class PublishStateDateRange
{
    public function __construct(private bool \$published, private \\DateTimeInterface \$fromDate, private ?\\DateTimeInterface \$toDate = null)
    {
        if (\$this->toDate && \$this->fromDate > \$this->toDate) {
            \$this->toDate = null; // Invalid range: make it open-ended when fromDate is after toDate
        }
    }

    public function setToDate(?\\DateTimeInterface \$toDate): void
    {
        \$this->toDate = \$toDate;
    }

    public function getFromDate(): \\DateTimeInterface
    {
        return \$this->fromDate;
    }

    public function getToDate(): ?\\DateTimeInterface
    {
        return \$this->toDate;
    }

    public function getPublished(): bool
    {
        return \$this->published;
    }

    /**
     * Null as toDate means the range is open-ended and so the to date is considered as now and/or the future.
     */
    public function happenedWithinRange(\\DateTimeInterface \$date): bool
    {
        return \$date >= \$this->fromDate && (null === \$this->toDate || \$date <= \$this->toDate);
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
        return "@bundles/CampaignBundle/DTO/PublishStateDateRange.php";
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
        return new Source("", "@bundles/CampaignBundle/DTO/PublishStateDateRange.php", "/var/www/html/mautic/app/bundles/CampaignBundle/DTO/PublishStateDateRange.php");
    }
}
