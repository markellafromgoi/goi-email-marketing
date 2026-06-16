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

/* @bundles/EmailBundle/EventListener/DetermineWinnerSubscriber.php */
class __TwigTemplate_54e796d2130697d95e8e65a2fe9d67c2 extends Template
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

namespace Mautic\\EmailBundle\\EventListener;

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\CoreBundle\\Event\\DetermineWinnerEvent;
use Mautic\\EmailBundle\\EmailEvents;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\EmailBundle\\Entity\\Stat;
use Mautic\\PageBundle\\Entity\\Hit;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class DetermineWinnerSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private EntityManagerInterface \$em,
        private TranslatorInterface \$translator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            EmailEvents::ON_DETERMINE_OPEN_RATE_WINNER         => [\x27onDetermineOpenRateWinner\x27, 0],
            EmailEvents::ON_DETERMINE_CLICKTHROUGH_RATE_WINNER => [\x27onDetermineClickthroughRateWinner\x27, 0],
        ];
    }

    /**
     * Determines the winner of A/B test based on open rate.
     */
    public function onDetermineOpenRateWinner(DetermineWinnerEvent \$event): void
    {
        \$parameters = \$event->getParameters();
        \$parent     = \$parameters[\x27parent\x27];
        \$children   = \$parameters[\x27children\x27];

        /** @var \\Mautic\\EmailBundle\\Entity\\StatRepository \$repo */
        \$repo = \$this->em->getRepository(Stat::class);
        /** @var Email \$parent */
        \$ids       = \$parent->getRelatedEntityIds();
        \$startDate = \$parent->getVariantStartDate();

        if (null != \$startDate && !empty(\$ids)) {
            // get their bounce rates
            \$counts = \$repo->getOpenedRates(\$ids, \$startDate);

            \$translator = \$this->translator;

            if (\$counts) {
                \$rates      = \$support      = \$data      = [];
                \$hasResults = [];

                \$parentId = \$parent->getId();
                foreach (\$counts as \$id => \$stats) {
                    if (\$id !== \$parentId && !array_key_exists(\$id, \$children)) {
                        continue;
                    }
                    \$name = (\$parentId === \$id) ? \$parent->getName()
                        : \$children[\$id]->getName();
                    \$support[\x27labels\x27][]                                            = \$name.\x27 (\x27.\$stats[\x27readRate\x27].\x27%)\x27;
                    \$rates[\$id]                                                     = \$stats[\x27readRate\x27];
                    \$data[\$translator->trans(\x27mautic.email.abtest.label.opened\x27)][] = \$stats[\x27readCount\x27];
                    \$data[\$translator->trans(\x27mautic.email.abtest.label.sent\x27)][]   = \$stats[\x27totalCount\x27];
                    \$hasResults[]                                                   = \$id;
                }

                if (!in_array(\$parent->getId(), \$hasResults)) {
                    // make sure that parent and published children are included
                    \$support[\x27labels\x27][] = \$parent->getName().\x27 (0%)\x27;

                    \$data[\$translator->trans(\x27mautic.email.abtest.label.opened\x27)][] = 0;
                    \$data[\$translator->trans(\x27mautic.email.abtest.label.sent\x27)][]   = 0;
                }

                foreach (\$children as \$c) {
                    if (\$c->isPublished()) {
                        if (!in_array(\$c->getId(), \$hasResults)) {
                            // make sure that parent and published children are included
                            \$support[\x27labels\x27][]                                            = \$c->getName().\x27 (0%)\x27;
                            \$data[\$translator->trans(\x27mautic.email.abtest.label.opened\x27)][] = 0;
                            \$data[\$translator->trans(\x27mautic.email.abtest.label.sent\x27)][]   = 0;
                        }
                    }
                }
                \$support[\x27data\x27] = \$data;

                // set max for scales
                \$maxes = [];
                foreach (\$support[\x27data\x27] as \$data) {
                    \$maxes[] = max(\$data);
                }
                \$top                   = max(\$maxes);
                \$support[\x27step_width\x27] = (ceil(\$top / 10) * 10);

                // put in order from least to greatest just because
                asort(\$rates);

                // who\x27s the winner?
                \$max = max(\$rates);

                // get the page ids with the most number of downloads
                \$winners = (\$max > 0) ? array_keys(\$rates, \$max) : [];

                \$event->setAbTestResults([
                    \x27winners\x27         => \$winners,
                    \x27support\x27         => \$support,
                    \x27basedOn\x27         => \x27email.openrate\x27,
                    \x27supportTemplate\x27 => \x27@MauticPage/SubscribedEvents/AbTest/bargraph.html.twig\x27,
                ]);

                return;
            }
        }

        \$event->setAbTestResults([
            \x27winners\x27 => [],
            \x27support\x27 => [],
            \x27basedOn\x27 => \x27email.openrate\x27,
        ]);
    }

    /**
     * Determines the winner of A/B test based on clickthrough rates.
     */
    public function onDetermineClickthroughRateWinner(DetermineWinnerEvent \$event): void
    {
        \$parameters = \$event->getParameters();
        \$parent     = \$parameters[\x27parent\x27];
        \$children   = \$parameters[\x27children\x27];

        /** @var \\Mautic\\PageBundle\\Entity\\HitRepository \$pageRepo */
        \$pageRepo = \$this->em->getRepository(Hit::class);
        /** @var \\Mautic\\EmailBundle\\Entity\\StatRepository \$emailRepo */
        \$emailRepo = \$this->em->getRepository(Stat::class);
        /** @var Email \$parent */
        \$ids = \$parent->getRelatedEntityIds();

        \$startDate = \$parent->getVariantStartDate();
        if (null != \$startDate && !empty(\$ids)) {
            // get their bounce rates
            \$clickthroughCounts = \$pageRepo->getEmailClickthroughHitCount(\$ids, \$startDate);
            \$sentCounts         = \$emailRepo->getSentCounts(\$ids, \$startDate);

            \$translator = \$this->translator;
            if (\$clickthroughCounts) {
                \$rates      = \$support      = \$data      = [];
                \$hasResults = [];

                \$parentId = \$parent->getId();
                foreach (\$clickthroughCounts as \$id => \$count) {
                    if (\$id !== \$parentId && !array_key_exists(\$id, \$children)) {
                        continue;
                    }
                    if (!isset(\$sentCounts[\$id])) {
                        \$sentCounts[\$id] = 0;
                    }

                    \$rates[\$id] = \$sentCounts[\$id] ? round((\$count / \$sentCounts[\$id]) * 100, 2) : 0;

                    \$name                = (\$parentId === \$id) ? \$parent->getName() : \$children[\$id]->getName();
                    \$support[\x27labels\x27][] = \$name.\x27 (\x27.\$rates[\$id].\x27%)\x27;

                    \$data[\$translator->trans(\x27mautic.email.abtest.label.clickthrough\x27)][]     = \$count;
                    \$data[\$translator->trans(\x27mautic.email.abtest.label.opened\x27)][]           = \$sentCounts[\$id];
                    \$hasResults[]                                                             = \$id;
                }

                if (!in_array(\$parent->getId(), \$hasResults)) {
                    // make sure that parent and published children are included
                    \$support[\x27labels\x27][] = \$parent->getName().\x27 (0%)\x27;

                    \$data[\$translator->trans(\x27mautic.email.abtest.label.clickthrough\x27)][] = 0;
                    \$data[\$translator->trans(\x27mautic.email.abtest.label.opened\x27)][]       = 0;
                }

                foreach (\$children as \$c) {
                    if (\$c->isPublished()) {
                        if (!in_array(\$c->getId(), \$hasResults)) {
                            // make sure that parent and published children are included
                            \$support[\x27labels\x27][]                                                  = \$c->getName().\x27 (0%)\x27;
                            \$data[\$translator->trans(\x27mautic.email.abtest.label.clickthrough\x27)][] = 0;
                            \$data[\$translator->trans(\x27mautic.email.abtest.label.opened\x27)][]       = 0;
                        }
                    }
                }
                \$support[\x27data\x27] = \$data;

                // set max for scales
                \$maxes = [];
                foreach (\$support[\x27data\x27] as \$data) {
                    \$maxes[] = max(\$data);
                }
                \$top                   = max(\$maxes);
                \$support[\x27step_width\x27] = (ceil(\$top / 10) * 10);

                // put in order from least to greatest just because
                asort(\$rates);

                // who\x27s the winner?
                \$max = max(\$rates);

                // get the page ids with the most number of downloads
                \$winners = (\$max > 0) ? array_keys(\$rates, \$max) : [];

                \$event->setAbTestResults([
                    \x27winners\x27         => \$winners,
                    \x27support\x27         => \$support,
                    \x27basedOn\x27         => \x27email.clickthrough\x27,
                    \x27supportTemplate\x27 => \x27@MauticPage/SubscribedEvents/AbTest/bargraph.html.twig\x27,
                ]);

                return;
            }
        }

        \$event->setAbTestResults([
            \x27winners\x27 => [],
            \x27support\x27 => [],
            \x27basedOn\x27 => \x27email.clickthrough\x27,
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
        return "@bundles/EmailBundle/EventListener/DetermineWinnerSubscriber.php";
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
        return new Source("", "@bundles/EmailBundle/EventListener/DetermineWinnerSubscriber.php", "/var/www/html/mautic/app/bundles/EmailBundle/EventListener/DetermineWinnerSubscriber.php");
    }
}
