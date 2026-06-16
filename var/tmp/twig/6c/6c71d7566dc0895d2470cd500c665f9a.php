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

/* @bundles/LeadBundle/EventListener/DoNotContactSubscriber.php */
class __TwigTemplate_9a55ef5b5308ef78df769062c4caeef3 extends Template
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

namespace Mautic\\LeadBundle\\EventListener;

use Mautic\\LeadBundle\\Event\\DoNotContactAddEvent;
use Mautic\\LeadBundle\\Event\\DoNotContactRemoveEvent;
use Mautic\\LeadBundle\\Model\\DoNotContact;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

final class DoNotContactSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private DoNotContact \$doNotContact,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            DoNotContactAddEvent::ADD_DONOT_CONTACT       => [\x27addDncForLead\x27, 0],
            DoNotContactRemoveEvent::REMOVE_DONOT_CONTACT => [\x27removeDncForLead\x27, 0],
        ];
    }

    public function removeDncForLead(DoNotContactRemoveEvent \$doNotContactRemoveEvent): void
    {
        \$this->doNotContact->removeDncForContact(
            \$doNotContactRemoveEvent->getLead()->getId(),
            \$doNotContactRemoveEvent->getChannel(),
            \$doNotContactRemoveEvent->getPersist()
        );
    }

    public function addDncForLead(DoNotContactAddEvent \$doNotContactAddEvent): void
    {
        if (empty(\$doNotContactAddEvent->getLead()->getId())) {
            \$this->doNotContact->createDncRecord(
                \$doNotContactAddEvent->getLead(),
                \$doNotContactAddEvent->getChannel(),
                \$doNotContactAddEvent->getReason(),
                \$doNotContactAddEvent->getComments()
            );
        } else {
            \$this->doNotContact->addDncForContact(
                \$doNotContactAddEvent->getLead(),
                \$doNotContactAddEvent->getChannel(),
                \$doNotContactAddEvent->getReason(),
                \$doNotContactAddEvent->getComments(),
                \$doNotContactAddEvent->isPersist(),
                \$doNotContactAddEvent->isCheckCurrentStatus(),
                \$doNotContactAddEvent->isOverride()
            );
        }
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
        return "@bundles/LeadBundle/EventListener/DoNotContactSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/DoNotContactSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/DoNotContactSubscriber.php");
    }
}
