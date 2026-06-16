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

/* @bundles/LeadBundle/Command/SegmentCountCacheCommand.php */
class __TwigTemplate_6ef79a90c2339a2be6b56d95d41cdee0 extends Template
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

namespace Mautic\\LeadBundle\\Command;

use Mautic\\CoreBundle\\Helper\\ExitCode;
use Mautic\\LeadBundle\\Entity\\LeadListRepository;
use Mautic\\LeadBundle\\Helper\\SegmentCountCacheHelper;
use Psr\\Cache\\InvalidArgumentException;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Output\\OutputInterface;

class SegmentCountCacheCommand extends Command
{
    public const COMMAND_NAME = \x27lead:list:count-cache-update\x27;

    public function __construct(
        private LeadListRepository \$leadListRepository,
        private SegmentCountCacheHelper \$segmentCountCacheHelper,
    ) {
        parent::__construct();
    }

    /**
     * {@inheritdoc}
     */
    protected function configure(): void
    {
        \$this->setName(self::COMMAND_NAME)
            ->setDescription(\x27Update segment count cache for changed segments.\x27);
    }

    /**
     * @throws InvalidArgumentException
     */
    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        \$segmentsForRecount = \$this->getAllSegmentsForRecount();
        if (count(\$segmentsForRecount) > 0) {
            \$totalLeadCount = \$this->leadListRepository->getLeadCount(\$segmentsForRecount);
            if (!is_array(\$totalLeadCount)) {
                \$totalLeadCount = [\$segmentsForRecount[0] => \$totalLeadCount];
            }
            foreach (\$totalLeadCount as \$segmentId => \$leadCount) {
                \$this->segmentCountCacheHelper->setSegmentContactCount((int) \$segmentId, (int) \$leadCount);
            }
        }
        \$output->writeln(sprintf(\x27<info>%s segment\\\x27s contact count have been updated.</info>\x27, count(\$segmentsForRecount)));

        return ExitCode::SUCCESS;
    }

    /**
     * @return int[]
     */
    private function getAllSegmentsForRecount(): array
    {
        \$segmentsForRecount = [];
        \$segmentIds         = \$this->leadListRepository->getLists();
        foreach (\$segmentIds as \$segment) {
            \$segmentId = \$segment[\x27id\x27];
            if (\$this->segmentCountCacheHelper->hasSegmentIdForReCount(\$segmentId)) {
                \$segmentsForRecount[] = \$segmentId;
            }
        }

        return \$segmentsForRecount;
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
        return "@bundles/LeadBundle/Command/SegmentCountCacheCommand.php";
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
        return new Source("", "@bundles/LeadBundle/Command/SegmentCountCacheCommand.php", "/var/www/html/mautic/app/bundles/LeadBundle/Command/SegmentCountCacheCommand.php");
    }
}
