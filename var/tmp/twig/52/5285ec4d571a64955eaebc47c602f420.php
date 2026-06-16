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

/* @bundles/PageBundle/Event/UrlTokenReplaceEvent.php */
class __TwigTemplate_23983b0f2c5b976600a26b0b0fa82694 extends Template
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

use Mautic\\LeadBundle\\Entity\\Lead;
use Symfony\\Contracts\\EventDispatcher\\Event;

/**
 * Event dispatched when replacing tokens in a URL, allowing modifications before the final redirect.
 */
final class UrlTokenReplaceEvent extends Event
{
    public function __construct(
        private string \$content,
        private Lead \$lead,
        private ?int \$emailId = null,
    ) {
    }

    /**
     * Get the URL content.
     */
    public function getContent(): string
    {
        return \$this->content;
    }

    /**
     * Set the URL content.
     */
    public function setContent(string \$content): void
    {
        \$this->content = \$content;
    }

    /**
     * Get the lead entity.
     */
    public function getLead(): Lead
    {
        return \$this->lead;
    }

    /**
     * Get the email ID.
     */
    public function getEmailId(): ?int
    {
        return \$this->emailId;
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
        return "@bundles/PageBundle/Event/UrlTokenReplaceEvent.php";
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
        return new Source("", "@bundles/PageBundle/Event/UrlTokenReplaceEvent.php", "/var/www/html/mautic/app/bundles/PageBundle/Event/UrlTokenReplaceEvent.php");
    }
}
