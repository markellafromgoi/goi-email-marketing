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

/* @bundles/CampaignBundle/DTO/PublishState.php */
class __TwigTemplate_c632f8e4df6f37affcdf375ffcad2feb extends Template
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

use Mautic\\CoreBundle\\Entity\\AuditLog;

final class PublishState
{
    private \\DateTimeInterface \$dateAdded;
    private ?bool \$published                 = null;
    private ?\\DateTimeInterface \$publishUp   = null;
    private ?\\DateTimeInterface \$publishDown = null;

    public function setFromAuditLog(AuditLog \$auditLog, bool \$defaultPublishState): void
    {
        \$this->dateAdded = \\DateTimeImmutable::createFromInterface(\$auditLog->getDateAdded());

        if (isset(\$auditLog->getDetails()[\x27isPublished\x27][1])) {
            \$this->published = \$auditLog->getDetails()[\x27isPublished\x27][1];
        } elseif (\x27create\x27 === \$auditLog->getAction()) {
            // FormEntity is published by default so it doesn\x27t create the change if published when created.
            \$this->published = true;
        } elseif (null === \$this->published) {
            // The current entity state is the best assumption we can make at this point.
            \$this->published = \$defaultPublishState;
        }
        // keep previous state

        if (isset(\$auditLog->getDetails()[\x27publishUp\x27][1])) {
            \$this->publishUp = (new \\DateTimeImmutable(\$auditLog->getDetails()[\x27publishUp\x27][1]))->setTimezone(new \\DateTimeZone(\x27UTC\x27));
        }

        if (\$this->publishUp < \$this->dateAdded) {
            \$this->publishUp = null; // reset if in the past
        }

        if (isset(\$auditLog->getDetails()[\x27publishDown\x27][1])) {
            \$this->publishDown = (new \\DateTimeImmutable(\$auditLog->getDetails()[\x27publishDown\x27][1]))->setTimezone(new \\DateTimeZone(\x27UTC\x27));
        }

        if (\$this->publishDown < \$this->dateAdded) {
            \$this->publishDown = null; // reset if in the past
        }
    }

    public function getPublished(): bool
    {
        return \$this->published;
    }

    public function getPublishUp(): ?\\DateTimeInterface
    {
        return \$this->publishUp;
    }

    public function getPublishDown(): ?\\DateTimeInterface
    {
        return \$this->publishDown;
    }

    public function getDateAdded(): \\DateTimeInterface
    {
        return \$this->dateAdded;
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
        return "@bundles/CampaignBundle/DTO/PublishState.php";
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
        return new Source("", "@bundles/CampaignBundle/DTO/PublishState.php", "/var/www/html/mautic/app/bundles/CampaignBundle/DTO/PublishState.php");
    }
}
