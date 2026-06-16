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

/* @bundles/PageBundle/Event/PageEditSubmitEvent.php */
class __TwigTemplate_8fdc6af158ea2ae1c4f7270a4b14275b extends Template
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

namespace Mautic\\PageBundle\\Event;

use Mautic\\CoreBundle\\Event\\CommonEvent;
use Mautic\\PageBundle\\Entity\\Page;

final class PageEditSubmitEvent extends CommonEvent
{
    public function __construct(
        private Page \$previousPage,
        private Page \$currentPage,
        private bool \$saveAndClose,
        private bool \$apply,
        private bool \$saveAsDraft,
        private bool \$applyDraft,
        private bool \$discardDraft,
    ) {
    }

    public function getPreviousPage(): Page
    {
        return \$this->previousPage;
    }

    public function getCurrentPage(): Page
    {
        return \$this->currentPage;
    }

    public function isSaveAndClose(): bool
    {
        return \$this->saveAndClose;
    }

    public function isApply(): bool
    {
        return \$this->apply;
    }

    public function isSaveAsDraft(): bool
    {
        return \$this->saveAsDraft;
    }

    public function isApplyDraft(): bool
    {
        return \$this->applyDraft;
    }

    public function isDiscardDraft(): bool
    {
        return \$this->discardDraft;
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
        return "@bundles/PageBundle/Event/PageEditSubmitEvent.php";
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
        return new Source("", "@bundles/PageBundle/Event/PageEditSubmitEvent.php", "/var/www/html/mautic/app/bundles/PageBundle/Event/PageEditSubmitEvent.php");
    }
}
