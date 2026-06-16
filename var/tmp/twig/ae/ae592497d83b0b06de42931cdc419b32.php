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

/* @bundles/LeadBundle/EventListener/SegmentFilterTypeaheadSubscriber.php */
class __TwigTemplate_c1d3c928203b3b6dd703794830a1332d extends Template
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

use Mautic\\LeadBundle\\Event\\ListTypeaheadEvent;
use Mautic\\LeadBundle\\Model\\CompanyModel;
use Mautic\\LeadBundle\\Model\\FieldModel;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

final class SegmentFilterTypeaheadSubscriber implements EventSubscriberInterface
{
    public function __construct(private LeadModel \$leadModel, private FieldModel \$fieldModel, private CompanyModel \$companyModel)
    {
    }

    /**
     * {@inheritDoc}
     */
    public static function getSubscribedEvents(): array
    {
        return [
            ListTypeaheadEvent::class => [
                [\x27onSegmentFilterAliasEmpty\x27, 1],
                [\x27onSegmentFilterAliasUser\x27, 0],
                [\x27onSegmentFilterFieldEmpty\x27, 0],
                [\x27onSegmentFilterCanProvideTypeahead\x27, 0],
                [\x27onSegmentFilterEntityByAlias\x27, 0],
            ],
        ];
    }

    public function onSegmentFilterAliasEmpty(ListTypeaheadEvent \$event): void
    {
        if (!empty(\$event->getFieldAlias())) {
            return;
        }

        \$dataArray[\x27error\x27]   = \x27Alias cannot be empty\x27;
        \$dataArray[\x27success\x27] = 0;

        \$event->setDataArray(\$dataArray);
        \$event->stopPropagation();
    }

    public function onSegmentFilterAliasUser(ListTypeaheadEvent \$event): void
    {
        if (\x27owner_id\x27 !== \$event->getFieldAlias()) {
            return;
        }

        \$results   = \$this->leadModel->getLookupResults(\x27user\x27, \$event->getFilter());

        \$dataArray = [];
        foreach (\$results as \$r) {
            \$name        = \$r[\x27firstName\x27].\x27 \x27.\$r[\x27lastName\x27];
            \$dataArray[] = [
                \x27value\x27 => \$name,
                \x27id\x27    => \$r[\x27id\x27],
            ];
        }

        \$event->setDataArray(\$dataArray);
        \$event->stopPropagation();
    }

    public function onSegmentFilterFieldEmpty(ListTypeaheadEvent \$event): void
    {
        \$field      = \$this->fieldModel->getEntityByAlias(\$event->getFieldAlias());

        if (!empty(\$field)) {
            return;
        }

        \$event->stopPropagation();
    }

    public function onSegmentFilterCanProvideTypeahead(ListTypeaheadEvent \$event): void
    {
        \$field      = \$this->fieldModel->getEntityByAlias(\$event->getFieldAlias());

        // Select field types that make sense to provide typeahead for.
        \$isLookup     = in_array(\$field->getType(), [\x27lookup\x27]);
        \$shouldLookup = in_array(\$field->getAlias(), [\x27city\x27, \x27company\x27, \x27title\x27]);

        if (\$isLookup && \$shouldLookup) {
            return;
        }

        \$event->stopPropagation();
    }

    public function onSegmentFilterEntityByAlias(ListTypeaheadEvent \$event): void
    {
        \$fieldAlias = \$event->getFieldAlias();
        \$filter     = \$event->getFilter();

        \$field      = \$this->fieldModel->getEntityByAlias(\$fieldAlias);

        \$dataArray = [];
        if (\x27lookup\x27 === \$field->getType() && !empty(\$field->getProperties()[\x27list\x27])) {
            foreach (\$field->getProperties()[\x27list\x27] as \$predefinedValue) {
                \$dataArray[] = [\x27value\x27 => \$predefinedValue];
            }
        }

        if (\x27company\x27 === \$field->getObject()) {
            \$results = \$this->companyModel->getLookupResults(\x27companyfield\x27, [\$fieldAlias, \$filter]);
            foreach (\$results as \$r) {
                \$dataArray[] = [\x27value\x27 => \$r[\x27label\x27]];
            }
        } elseif (\x27lead\x27 === \$field->getObject()) {
            \$results = \$this->fieldModel->getLookupResults(\$fieldAlias, \$filter);
            foreach (\$results as \$r) {
                \$dataArray[] = [\x27value\x27 => \$r[\$fieldAlias]];
            }
        }

        \$event->setDataArray(\$dataArray);
        \$event->stopPropagation();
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
        return "@bundles/LeadBundle/EventListener/SegmentFilterTypeaheadSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/SegmentFilterTypeaheadSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/SegmentFilterTypeaheadSubscriber.php");
    }
}
