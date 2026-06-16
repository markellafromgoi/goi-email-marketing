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

/* @bundles/LeadBundle/EventListener/MaintenanceSubscriber.php */
class __TwigTemplate_b38940f36b745a96447cbb5692120944 extends Template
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

namespace Mautic\\LeadBundle\\EventListener;

use Doctrine\\DBAL\\Connection;
use Mautic\\CoreBundle\\CoreEvents;
use Mautic\\CoreBundle\\Event\\MaintenanceEvent;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class MaintenanceSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private Connection \$db,
        private TranslatorInterface \$translator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CoreEvents::MAINTENANCE_CLEANUP_DATA => [\x27onDataCleanup\x27, 0],
        ];
    }

    public function onDataCleanup(MaintenanceEvent \$event): void
    {
        \$qb = \$this->db->createQueryBuilder()
            ->setParameter(\x27date\x27, \$event->getDate()->format(\x27Y-m-d H:i:s\x27));

        if (\$event->isDryRun()) {
            \$qb->select(\x27count(*) as records\x27)
              ->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27)
              ->where(\$qb->expr()->lte(\x27l.last_active\x27, \x27:date\x27));

            if (false === \$event->isGdpr()) {
                \$qb->andWhere(\$qb->expr()->isNull(\x27l.date_identified\x27));
            } else {
                \$qb->orWhere(
                    \$qb->expr()->and(
                        \$qb->expr()->lte(\x27l.date_added\x27, \x27:date2\x27),
                        \$qb->expr()->isNull(\x27l.last_active\x27)
                    ));
                \$qb->setParameter(\x27date2\x27, \$event->getDate()->format(\x27Y-m-d H:i:s\x27));
            }
            \$rows = \$qb->executeQuery()->fetchOne();
        } else {
            \$qb->select(\x27l.id\x27)->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27)
              ->where(\$qb->expr()->lte(\x27l.last_active\x27, \x27:date\x27));

            if (false === \$event->isGdpr()) {
                \$qb->andWhere(\$qb->expr()->isNull(\x27l.date_identified\x27));
            } else {
                \$qb->orWhere(
                    \$qb->expr()->and(
                        \$qb->expr()->lte(\x27l.date_added\x27, \x27:date2\x27),
                        \$qb->expr()->isNull(\x27l.last_active\x27)
                    ));
                \$qb->setParameter(\x27date2\x27, \$event->getDate()->format(\x27Y-m-d H:i:s\x27));
            }

            \$rows = 0;
            \$qb->setMaxResults(10000)->setFirstResult(0);

            \$qb2 = \$this->db->createQueryBuilder();
            while (true) {
                \$leadsIds = array_column(\$qb->executeQuery()->fetchAllAssociative(), \x27id\x27);
                if (0 === sizeof(\$leadsIds)) {
                    break;
                }
                foreach (\$leadsIds as \$leadId) {
                    \$rows += \$qb2->delete(MAUTIC_TABLE_PREFIX.\x27leads\x27)
                      ->where(
                          \$qb2->expr()->eq(
                              \x27id\x27, \$leadId
                          )
                      )->executeStatement();
                }
            }
        }

        \$event->setStat(\$this->translator->trans(\x27mautic.maintenance.visitors\x27), \$rows, \$qb->getSQL(), \$qb->getParameters());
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
        return "@bundles/LeadBundle/EventListener/MaintenanceSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/MaintenanceSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/MaintenanceSubscriber.php");
    }
}
