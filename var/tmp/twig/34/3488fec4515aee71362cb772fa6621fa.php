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

/* @bundles/FormBundle/EventListener/DetermineWinnerSubscriber.php */
class __TwigTemplate_370edce4ad7b36724394e1c4d512d15e extends Template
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

namespace Mautic\\FormBundle\\EventListener;

use Mautic\\CoreBundle\\Event\\DetermineWinnerEvent;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\FormBundle\\Entity\\SubmissionRepository;
use Mautic\\FormBundle\\FormEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class DetermineWinnerSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private SubmissionRepository \$submissionRepository,
        private TranslatorInterface \$translator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            FormEvents::ON_DETERMINE_SUBMISSION_RATE_WINNER => [\x27onDetermineSubmissionWinner\x27, 0],
        ];
    }

    /**
     * Determines the winner of A/B test based on number of form submissions.
     */
    public function onDetermineSubmissionWinner(DetermineWinnerEvent \$event): void
    {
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
            \$counts = (\x27page\x27 == \$type) ? \$this->submissionRepository->getSubmissionCountsByPage(\$ids, \$startDate) : \$this->submissionRepository->getSubmissionCountsByEmail(\$ids, \$startDate);

            if (\$counts) {
                \$submissions = \$support = \$data = [];
                \$hasResults  = [];

                \$submissionLabel = \$this->translator->trans(\x27mautic.form.abtest.label.submissions\x27);
                \$hitLabel        = (\x27page\x27 == \$type) ? \$this->translator->trans(\x27mautic.form.abtest.label.hits\x27) : \$this->translator->trans(\x27mautic.form.abtest.label.sentemils\x27);

                foreach (\$counts as \$stats) {
                    \$submissionRate            = (\$stats[\x27total\x27]) ? round((\$stats[\x27count\x27] / \$stats[\x27total\x27]) * 100, 2) : 0;
                    \$submissions[\$stats[\x27id\x27]] = \$submissionRate;
                    \$data[\$submissionLabel][]  = \$stats[\x27count\x27];
                    \$data[\$hitLabel][]         = \$stats[\x27total\x27];
                    \$support[\x27labels\x27][]       = \$stats[\x27id\x27].\x27:\x27.\$stats[\x27name\x27].\x27 (\x27.\$submissionRate.\x27%)\x27;
                    \$hasResults[]              = \$stats[\x27id\x27];
                }

                // make sure that parent and published children are included
                if (!in_array(\$parent->getId(), \$hasResults)) {
                    \$data[\$submissionLabel][] = 0;
                    \$data[\$hitLabel][]        = 0;
                    \$support[\x27labels\x27][]      = ((\x27page\x27 == \$type) ? \$parent->getTitle() : \$parent->getName()).\x27 (0%)\x27;
                }

                foreach (\$children as \$c) {
                    if (\$c->isPublished()) {
                        if (!in_array(\$c->getId(), \$hasResults)) {
                            \$data[\$submissionLabel][] = 0;
                            \$data[\$hitLabel][]        = 0;
                            \$support[\x27labels\x27][]      = ((\x27page\x27 == \$type) ? \$c->getTitle() : \$c->getName()).\x27 (0%)\x27;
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
                asort(\$submissions);

                // who\x27s the winner?
                \$max = max(\$submissions);

                // get the page ids with the most number of submissions
                \$winners = array_keys(\$submissions, \$max);

                \$event->setAbTestResults([
                    \x27winners\x27         => \$winners,
                    \x27support\x27         => \$support,
                    \x27basedOn\x27         => \x27form.submissions\x27,
                    \x27supportTemplate\x27 => \x27@MauticPage/SubscribedEvents/AbTest/bargraph.html.twig\x27,
                ]);

                return;
            }
        }

        \$event->setAbTestResults([
            \x27winners\x27 => [],
            \x27support\x27 => [],
            \x27basedOn\x27 => \x27form.submissions\x27,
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
        return "@bundles/FormBundle/EventListener/DetermineWinnerSubscriber.php";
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
        return new Source("", "@bundles/FormBundle/EventListener/DetermineWinnerSubscriber.php", "/var/www/html/mautic/app/bundles/FormBundle/EventListener/DetermineWinnerSubscriber.php");
    }
}
