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

/* @bundles/PageBundle/EventListener/DetermineWinnerSubscriber.php */
class __TwigTemplate_e92da3cc751f6882d6249f47186cf384 extends Template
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

use Mautic\\CoreBundle\\Event\\DetermineWinnerEvent;
use Mautic\\PageBundle\\Entity\\HitRepository;
use Mautic\\PageBundle\\PageEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class DetermineWinnerSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private HitRepository \$hitRepository,
        private TranslatorInterface \$translator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            PageEvents::ON_DETERMINE_BOUNCE_RATE_WINNER => [\x27onDetermineBounceRateWinner\x27, 0],
            PageEvents::ON_DETERMINE_DWELL_TIME_WINNER  => [\x27onDetermineDwellTimeWinner\x27, 0],
        ];
    }

    /**
     * Determines the winner of A/B test based on bounce rates.
     */
    public function onDetermineBounceRateWinner(DetermineWinnerEvent \$event): void
    {
        // find the hits that did not go any further
        \$parent    = \$event->getParameters()[\x27parent\x27];
        \$children  = \$event->getParameters()[\x27children\x27];
        \$pageIds   = \$parent->getRelatedEntityIds();
        \$startDate = \$parent->getVariantStartDate();

        if (null != \$startDate && !empty(\$pageIds)) {
            // get their bounce rates
            \$counts = \$this->hitRepository->getBounces(\$pageIds, \$startDate, true);
            if (\$counts) {
                // Group by translation
                \$combined = [
                    \$parent->getId() => \$counts[\$parent->getId()],
                ];

                if (\$parent->hasTranslations()) {
                    \$translations = \$parent->getTranslationChildren()->getKeys();

                    foreach (\$translations as \$translation) {
                        \$combined[\$parent->getId()][\x27bounces\x27] += \$counts[\$translation][\x27bounces\x27];
                        \$combined[\$parent->getId()][\x27totalHits\x27] += \$counts[\$translation][\x27totalHits\x27];
                        \$combined[\$parent->getId()][\x27rate\x27] = (\$combined[\$parent->getId()][\x27totalHits\x27]) ? round(
                            (\$combined[\$parent->getId()][\x27bounces\x27] / \$combined[\$parent->getId()][\x27totalHits\x27]) * 100,
                            2
                        ) : 0;
                    }
                }

                foreach (\$children as \$child) {
                    \$combined[\$child->getId()] = \$counts[\$child->getId()];

                    if (\$child->hasTranslations()) {
                        \$translations              = \$child->getTranslationChildren()->getKeys();
                        foreach (\$translations as \$translation) {
                            \$combined[\$child->getId()][\x27bounces\x27] += \$counts[\$translation][\x27bounces\x27];
                            \$combined[\$child->getId()][\x27totalHits\x27] += \$counts[\$translation][\x27totalHits\x27];
                            \$combined[\$child->getId()][\x27rate\x27] = (\$combined[\$child->getId()][\x27totalHits\x27]) ? round(
                                (\$combined[\$child->getId()][\x27bounces\x27] / \$combined[\$child->getId()][\x27totalHits\x27]) * 100,
                                2
                            ) : 0;
                        }
                    }
                }
                unset(\$counts);

                // let\x27s arrange by rate
                \$rates             = [];
                \$support[\x27data\x27]   = [];
                \$support[\x27labels\x27] = [];
                \$bounceLabel       = \$this->translator->trans(\x27mautic.page.abtest.label.bounces\x27);

                foreach (\$combined as \$pid => \$stats) {
                    \$rates[\$pid]                     = \$stats[\x27rate\x27];
                    \$support[\x27data\x27][\$bounceLabel][] = \$rates[\$pid];
                    \$support[\x27labels\x27][]             = \$pid.\x27:\x27.\$stats[\x27title\x27];
                }

                \$min                   = min(\$rates);
                \$support[\x27step_width\x27] = (ceil(\$min / 10) * 10);

                \$winners = (\$min >= 0) ? array_keys(\$rates, \$min) : [];

                \$event->setAbTestResults([
                    \x27winners\x27         => \$winners,
                    \x27support\x27         => \$support,
                    \x27basedOn\x27         => \x27page.bouncerate\x27,
                    \x27supportTemplate\x27 => \x27@MauticPage/SubscribedEvents/AbTest/bargraph.html.twig\x27,
                ]);

                return;
            }
        }

        \$event->setAbTestResults([
            \x27winners\x27 => [],
            \x27support\x27 => [],
            \x27basedOn\x27 => \x27page.bouncerate\x27,
        ]);
    }

    /**
     * Determines the winner of A/B test based on dwell time rates.
     */
    public function onDetermineDwellTimeWinner(DetermineWinnerEvent \$event): void
    {
        // find the hits that did not go any further
        \$parent    = \$event->getParameters()[\x27parent\x27];
        \$pageIds   = \$parent->getRelatedEntityIds();
        \$startDate = \$parent->getVariantStartDate();

        if (null != \$startDate && !empty(\$pageIds)) {
            // get their bounce rates
            \$counts  = \$this->hitRepository->getDwellTimesForPages(\$pageIds, [\x27fromDate\x27 => \$startDate]);
            \$support = [];

            if (\$counts) {
                // in order to get a fair grade, we have to compare the averages here since a page that is only shown
                // 25% of the time will have a significantly lower sum than a page shown 75% of the time
                \$avgs              = [];
                \$support[\x27data\x27]   = [];
                \$support[\x27labels\x27] = [];
                foreach (\$counts as \$pid => \$stats) {
                    \$avgs[\$pid]                                                                                = \$stats[\x27average\x27];
                    \$support[\x27data\x27][\$this->translator->trans(\x27mautic.page.abtest.label.dewlltime.average\x27)][] = \$stats[\x27average\x27];
                    \$support[\x27labels\x27][]                                                                       = \$pid.\x27:\x27.\$stats[\x27title\x27];
                }

                // set max for scales
                \$max                   = max(\$avgs);
                \$support[\x27step_width\x27] = (ceil(\$max / 10) * 10);

                // get the page ids with the greatest average dwell time
                \$winners = (\$max > 0) ? array_keys(\$avgs, \$max) : [];

                \$event->setAbTestResults([
                    \x27winners\x27         => \$winners,
                    \x27support\x27         => \$support,
                    \x27basedOn\x27         => \x27page.dwelltime\x27,
                    \x27supportTemplate\x27 => \x27@MauticPage/SubscribedEvents/AbTest/bargraph.html.twig\x27,
                ]);

                return;
            }
        }

        \$event->setAbTestResults([
            \x27winners\x27 => [],
            \x27support\x27 => [],
            \x27basedOn\x27 => \x27page.dwelltime\x27,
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
        return "@bundles/PageBundle/EventListener/DetermineWinnerSubscriber.php";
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
        return new Source("", "@bundles/PageBundle/EventListener/DetermineWinnerSubscriber.php", "/var/www/html/mautic/app/bundles/PageBundle/EventListener/DetermineWinnerSubscriber.php");
    }
}
