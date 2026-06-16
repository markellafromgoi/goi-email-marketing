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

/* @bundles/LeadBundle/EventListener/GeneratedColumnSubscriber.php */
class __TwigTemplate_e4ef7410fdca22d2295cf36508a0a73d extends Template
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

use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\Doctrine\\GeneratedColumn\\GeneratedColumn;
use Mautic\\CoreBundle\\Event\\GeneratedColumnsEvent;
use Mautic\\LeadBundle\\Event\\LeadListFiltersChoicesEvent;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Model\\ListModel;
use Mautic\\LeadBundle\\Segment\\SegmentFilterIconTrait;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class GeneratedColumnSubscriber implements EventSubscriberInterface
{
    use SegmentFilterIconTrait;

    public function __construct(
        private ListModel \$segmentModel,
        private TranslatorInterface \$translator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CoreEvents::ON_GENERATED_COLUMNS_BUILD       => [\x27onGeneratedColumnsBuild\x27, 0],
            LeadEvents::LIST_FILTERS_CHOICES_ON_GENERATE => [\x27onGenerateSegmentFilters\x27, 0],
        ];
    }

    public function onGeneratedColumnsBuild(GeneratedColumnsEvent \$event): void
    {
        \$emailDomain = new GeneratedColumn(
            \x27leads\x27,
            \x27generated_email_domain\x27,
            \x27VARCHAR(255)\x27,
            \x27SUBSTRING(email, LOCATE(\"@\", email) + 1)\x27
        );

        \$event->addGeneratedColumn(\$emailDomain);
    }

    public function onGenerateSegmentFilters(LeadListFiltersChoicesEvent \$event): void
    {
        \$event->addChoice(\x27lead\x27, \x27generated_email_domain\x27, [
            \x27label\x27      => \$this->translator->trans(\x27mautic.email.segment.choice.generated_email_domain\x27),
            \x27properties\x27 => [\x27type\x27 => \x27text\x27],
            \x27operators\x27  => \$this->segmentModel->getOperatorsForFieldType(
                [
                    \x27include\x27 => [
                        \x27=\x27,
                        \x27!=\x27,
                        \x27empty\x27,
                        \x27!empty\x27,
                        \x27like\x27,
                        \x27!like\x27,
                        \x27regexp\x27,
                        \x27!regexp\x27,
                        \x27startsWith\x27,
                        \x27endsWith\x27,
                        \x27contains\x27,
                    ],
                ]
            ),
            \x27object\x27    => \x27lead\x27,
            \x27iconClass\x27 => \$this->getSegmentFilterIcon(\x27generated_email_domain\x27),
        ]);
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
        return "@bundles/LeadBundle/EventListener/GeneratedColumnSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/GeneratedColumnSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/GeneratedColumnSubscriber.php");
    }
}
