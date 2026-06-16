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

/* @bundles/LeadBundle/Event/ChannelSubscriptionChange.php */
class __TwigTemplate_a9026ef271c751a7cb54797b26d046e6 extends Template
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

namespace Mautic\\LeadBundle\\Event;

use Mautic\\LeadBundle\\Entity\\DoNotContact;
use Mautic\\LeadBundle\\Entity\\Lead;
use Symfony\\Contracts\\EventDispatcher\\Event;

class ChannelSubscriptionChange extends Event
{
    /**
     * @param string \$channel
     */
    public function __construct(
        private Lead \$lead,
        private \$channel,
        private int \$oldStatus,
        private int \$newStatus,
    ) {
    }

    /**
     * @return Lead
     */
    public function getLead()
    {
        return \$this->lead;
    }

    /**
     * @return string
     */
    public function getChannel()
    {
        return \$this->channel;
    }

    public function getOldStatus(): int
    {
        return \$this->oldStatus;
    }

    public function getOldStatusVerb(): string
    {
        return \$this->getDncReasonVerb(\$this->oldStatus);
    }

    public function getNewStatus(): int
    {
        return \$this->newStatus;
    }

    public function getNewStatusVerb(): string
    {
        return \$this->getDncReasonVerb(\$this->newStatus);
    }

    private function getDncReasonVerb(\$reason): string
    {
        return match (true) {
            DoNotContact::IS_CONTACTABLE === \$reason => \x27contactable\x27,
            DoNotContact::BOUNCED === \$reason        => \x27bounced\x27,
            DoNotContact::MANUAL === \$reason         => \x27manual\x27,
            default                                  => \x27unsubscribed\x27,
        };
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
        return "@bundles/LeadBundle/Event/ChannelSubscriptionChange.php";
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
        return new Source("", "@bundles/LeadBundle/Event/ChannelSubscriptionChange.php", "/var/www/html/mautic/app/bundles/LeadBundle/Event/ChannelSubscriptionChange.php");
    }
}
