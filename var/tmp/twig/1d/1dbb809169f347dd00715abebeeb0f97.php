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

/* @bundles/PointBundle/EventListener/SegmentFilterSubscriber.php */
class __TwigTemplate_9c1908e051b45448d67381117d4d81e1 extends Template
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

namespace Mautic\\PointBundle\\EventListener;

use Mautic\\LeadBundle\\Event\\LeadListFiltersChoicesEvent;
use Mautic\\LeadBundle\\Event\\SegmentDictionaryGenerationEvent;
use Mautic\\LeadBundle\\LeadEvents;
use Mautic\\LeadBundle\\Provider\\TypeOperatorProviderInterface;
use Mautic\\LeadBundle\\Segment\\Query\\Filter\\ForeignValueFilterQueryBuilder;
use Mautic\\PointBundle\\Entity\\Group;
use Mautic\\PointBundle\\Entity\\GroupRepository;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class SegmentFilterSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private GroupRepository \$groupRepository,
        private TypeOperatorProviderInterface \$typeOperatorProvider,
        private TranslatorInterface \$translator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::LIST_FILTERS_CHOICES_ON_GENERATE   => [
                [\x27onGenerateSegmentFiltersAddPointGroups\x27, -10],
            ],
            LeadEvents::SEGMENT_DICTIONARY_ON_GENERATE   => [
                [\x27onSegmentDictionaryGenerate\x27, 0],
            ],
        ];
    }

    public function onGenerateSegmentFiltersAddPointGroups(LeadListFiltersChoicesEvent \$event): void
    {
        // Only show for segments and not dynamic content addressed by https://github.com/mautic/mautic/pull/9260
        if (!\$event->isForSegmentation()) {
            return;
        }

        \$groups  = \$this->groupRepository->getEntities();
        \$choices = [];

        /** @var Group \$group */
        foreach (\$groups as \$group) {
            \$choices[\x27group_points_\x27.\$group->getId()] = [
                \x27label\x27      => \$this->translator->trans(\x27mautic.lead.lead.event.grouppoints\x27, [\x27%group%\x27 => \$group->getName()]),
                \x27properties\x27 => [\x27type\x27 => \x27number\x27],
                \x27operators\x27  => \$this->typeOperatorProvider->getOperatorsForFieldType(\x27default\x27),
                \x27object\x27     => \x27lead\x27,
            ];
        }

        foreach (\$choices as \$alias => \$fieldOptions) {
            \$event->addChoice(\x27groups\x27, \$alias, \$fieldOptions);
        }
    }

    public function onSegmentDictionaryGenerate(SegmentDictionaryGenerationEvent \$event): void
    {
        \$groups = \$this->groupRepository->getEntities();

        /** @var Group \$group */
        foreach (\$groups as \$group) {
            \$event->addTranslation(\x27group_points_\x27.\$group->getId(), [
                \x27type\x27                => ForeignValueFilterQueryBuilder::getServiceId(),
                \x27foreign_table\x27       => \x27point_group_contact_score\x27,
                \x27foreign_table_field\x27 => \x27contact_id\x27,
                \x27table\x27               => \x27leads\x27,
                \x27table_field\x27         => \x27id\x27,
                \x27field\x27               => \x27score\x27,
                \x27where\x27               => \x27point_group_contact_score.group_id = \x27.\$group->getId(),
                \x27null_value\x27          => 0,
            ]);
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
        return "@bundles/PointBundle/EventListener/SegmentFilterSubscriber.php";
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
        return new Source("", "@bundles/PointBundle/EventListener/SegmentFilterSubscriber.php", "/var/www/html/mautic/app/bundles/PointBundle/EventListener/SegmentFilterSubscriber.php");
    }
}
