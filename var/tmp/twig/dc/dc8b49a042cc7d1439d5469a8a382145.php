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

/* @bundles/PageBundle/EventListener/MaintenanceSubscriber.php */
class __TwigTemplate_432a69b3bafd039f6c99de5b5baaf371 extends Template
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

namespace Mautic\\PageBundle\\EventListener;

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
            CoreEvents::MAINTENANCE_CLEANUP_DATA => [\x27onDataCleanup\x27, 10], // Cleanup before visitors are processed
        ];
    }

    public function onDataCleanup(MaintenanceEvent \$event): void
    {
        \$this->cleanData(\$event, \x27page_hits\x27);
        \$this->cleanData(\$event, \x27lead_utmtags\x27);
    }

    private function cleanData(MaintenanceEvent \$event, \$table): void
    {
        \$qb = \$this->db->createQueryBuilder()
            ->setParameter(\x27date\x27, \$event->getDate()->format(\x27Y-m-d H:i:s\x27));

        if (\$event->isDryRun()) {
            \$qb->select(\x27count(*) as records\x27)
              ->from(MAUTIC_TABLE_PREFIX.\$table, \x27h\x27)
              ->join(\x27h\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27h.lead_id = l.id\x27)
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
            \$subQb = \$this->db->createQueryBuilder();
            \$subQb->select(\x27id\x27)->from(MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27)
              ->where(\$qb->expr()->lte(\x27l.last_active\x27, \x27:date\x27));

            if (false === \$event->isGdpr()) {
                \$subQb->andWhere(\$qb->expr()->isNull(\x27l.date_identified\x27));
            } else {
                \$subQb->orWhere(
                    \$subQb->expr()->and(
                        \$subQb->expr()->lte(\x27l.date_added\x27, \x27:date2\x27),
                        \$subQb->expr()->isNull(\x27l.last_active\x27)
                    ));
                \$subQb->setParameter(\x27date2\x27, \$event->getDate()->format(\x27Y-m-d H:i:s\x27));
            }
            \$rows = 0;
            \$loop = 0;
            \$subQb->setParameter(\x27date\x27, \$event->getDate()->format(\x27Y-m-d H:i:s\x27));
            while (true) {
                \$subQb->setMaxResults(10000)->setFirstResult(\$loop * 10000);

                \$leadsIds = array_column(\$subQb->executeQuery()->fetchAllAssociative(), \x27id\x27);

                if (0 === sizeof(\$leadsIds)) {
                    break;
                }

                \$rows += \$qb->delete(MAUTIC_TABLE_PREFIX.\$table)
                  ->where(
                      \$qb->expr()->in(
                          \x27lead_id\x27, \$leadsIds
                      )
                  )
                  ->executeStatement();
                ++\$loop;
            }
        }
        \$event->setStat(\$this->translator->trans(\x27mautic.maintenance.\x27.\$table), \$rows, \$qb->getSQL(), \$qb->getParameters());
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
        return "@bundles/PageBundle/EventListener/MaintenanceSubscriber.php";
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
        return new Source("", "@bundles/PageBundle/EventListener/MaintenanceSubscriber.php", "/var/www/html/mautic/app/bundles/PageBundle/EventListener/MaintenanceSubscriber.php");
    }
}
