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

/* @bundles/CoreBundle/Helper/Update/PreUpdateChecks/AbstractPreUpdateCheck.php */
class __TwigTemplate_6532278591e289e512a454db0c23a954 extends Template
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

namespace Mautic\\CoreBundle\\Helper\\Update\\PreUpdateChecks;

use Mautic\\CoreBundle\\Release\\Metadata;

abstract class AbstractPreUpdateCheck
{
    private Metadata \$updateCandidateMetadata;

    abstract public function runCheck(): PreUpdateCheckResult;

    /**
     * Sets the Metadata object so that pre-update checks have the new
     * version\x27s metadata available to perform checks against.
     */
    public function setUpdateCandidateMetadata(Metadata \$metadata): void
    {
        \$this->updateCandidateMetadata = \$metadata;
    }

    /**
     * Gets the metadata of the Mautic version that we\x27re trying to update to.
     */
    public function getUpdateCandidateMetadata(): Metadata
    {
        return \$this->updateCandidateMetadata;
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
        return "@bundles/CoreBundle/Helper/Update/PreUpdateChecks/AbstractPreUpdateCheck.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/Update/PreUpdateChecks/AbstractPreUpdateCheck.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/Update/PreUpdateChecks/AbstractPreUpdateCheck.php");
    }
}
