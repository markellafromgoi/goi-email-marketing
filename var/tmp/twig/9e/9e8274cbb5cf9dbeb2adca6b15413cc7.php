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

/* @bundles/AssetBundle/EventListener/DetermineWinnerSubscriber.php */
class __TwigTemplate_9b61a0016d4bc865f8cb47b8e8226dfc extends Template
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

namespace Mautic\\AssetBundle\\EventListener;

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\AssetBundle\\AssetEvents;
use Mautic\\AssetBundle\\Entity\\Download;
use Mautic\\CoreBundle\\Event\\DetermineWinnerEvent;
use Mautic\\EmailBundle\\Entity\\Email;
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
            AssetEvents::ON_DETERMINE_DOWNLOAD_RATE_WINNER => [\x27onDetermineDownloadRateWinner\x27, 0],
        ];
    }

    /**
     * Determines the winner of A/B test based on number of asset downloads.
     */
    public function onDetermineDownloadRateWinner(DetermineWinnerEvent \$event): void
    {
        \$repo       = \$this->em->getRepository(Download::class);
        \$parameters = \$event->getParameters();
        \$parent     = \$parameters[\x27parent\x27];
        \$children   = \$parameters[\x27children\x27];

        // if this is an email A/B test, then link email to page to form submission
        // if it is a page A/B test, then link form submission to page
        \$type = (\$parent instanceof Email) ? \x27email\x27 : \x27page\x27;

        \$ids = [\$parent->getId()];

        foreach (\$children as \$c) {
            if (\$c->isPublished()) {
                \$id    = \$c->getId();
                \$ids[] = \$id;
            }
        }

        \$startDate = \$parent->getVariantStartDate();
        if (null != \$startDate && !empty(\$ids)) {
            \$counts = (\x27page\x27 == \$type) ? \$repo->getDownloadCountsByPage(\$ids, \$startDate) : \$repo->getDownloadCountsByEmail(\$ids, \$startDate);

            \$translator = \$this->translator;
            if (\$counts) {
                \$downloads  = \$support  = \$data  = [];
                \$hasResults = [];

                \$downloadsLabel = \$translator->trans(\x27mautic.asset.abtest.label.downloads\x27);
                \$hitsLabel      = (\x27page\x27 == \$type) ? \$translator->trans(\x27mautic.asset.abtest.label.hits\x27) : \$translator->trans(\x27mautic.asset.abtest.label.sentemils\x27);
                foreach (\$counts as \$stats) {
                    \$rate                    = (\$stats[\x27total\x27]) ? round((\$stats[\x27count\x27] / \$stats[\x27total\x27]) * 100, 2) : 0;
                    \$downloads[\$stats[\x27id\x27]] = \$rate;
                    \$data[\$downloadsLabel][] = \$stats[\x27count\x27];
                    \$data[\$hitsLabel][]      = \$stats[\x27total\x27];
                    \$support[\x27labels\x27][]     = \$stats[\x27id\x27].\x27:\x27.\$stats[\x27name\x27].\x27 (\x27.\$rate.\x27%)\x27;
                    \$hasResults[]            = \$stats[\x27id\x27];
                }

                // make sure that parent and published children are included
                if (!in_array(\$parent->getId(), \$hasResults)) {
                    \$data[\$downloadsLabel][] = 0;
                    \$data[\$hitsLabel][]      = 0;
                    \$support[\x27labels\x27][]     = \$parent->getId().\x27:\x27.((\x27page\x27 == \$type) ? \$parent->getTitle() : \$parent->getName()).\x27 (0%)\x27;
                }

                foreach (\$children as \$c) {
                    if (\$c->isPublished()) {
                        if (!in_array(\$c->getId(), \$hasResults)) {
                            \$data[\$downloadsLabel][] = 0;
                            \$data[\$hitsLabel][]      = 0;
                            \$support[\x27labels\x27][]     = \$c->getId().\x27:\x27.((\x27page\x27 == \$type) ? \$c->getTitle() : \$c->getName()).\x27 (0%)\x27;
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
                asort(\$downloads);

                // who\x27s the winner?
                \$max = max(\$downloads);

                // get the page ids with the most number of downloads
                \$winners = (\$max > 0) ? array_keys(\$downloads, \$max) : [];

                \$event->setAbTestResults([
                    \x27winners\x27         => \$winners,
                    \x27support\x27         => \$support,
                    \x27basedOn\x27         => \x27asset.downloads\x27,
                    \x27supportTemplate\x27 => \x27@MauticPage/SubscribedEvents/AbTest/bargraph.html.twig\x27,
                ]);

                return;
            }
        }

        \$event->setAbTestResults([
            \x27winners\x27 => [],
            \x27support\x27 => [],
            \x27basedOn\x27 => \x27asset.downloads\x27,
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
        return "@bundles/AssetBundle/EventListener/DetermineWinnerSubscriber.php";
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
        return new Source("", "@bundles/AssetBundle/EventListener/DetermineWinnerSubscriber.php", "/var/www/html/mautic/app/bundles/AssetBundle/EventListener/DetermineWinnerSubscriber.php");
    }
}
