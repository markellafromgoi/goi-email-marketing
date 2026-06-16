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

/* @bundles/CoreBundle/Command/ApplyUpdatesCommand.php */
class __TwigTemplate_965976cfe3bfcc348f68ffc94773ff6e extends Template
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

namespace Mautic\\CoreBundle\\Command;

use Mautic\\CoreBundle\\Exception\\UpdateFailedException;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\ProgressBarHelper;
use Mautic\\CoreBundle\\Update\\StepProvider;
use Symfony\\Component\\Console\\Attribute\\AsCommand;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Helper\\ProgressBar;
use Symfony\\Component\\Console\\Helper\\SymfonyQuestionHelper;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Component\\Console\\Question\\ConfirmationQuestion;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * CLI Command to update the application.
 */
#[AsCommand(
    name: \x27mautic:update:apply\x27,
    description: \x27Updates the Mautic application\x27
)]
class ApplyUpdatesCommand extends Command
{
    public function __construct(
        private TranslatorInterface \$translator,
        private StepProvider \$stepProvider,
        private CoreParametersHelper \$coreParametersHelper,
    ) {
        parent::__construct();
    }

    protected function configure()
    {
        \$this
            ->setDefinition(
                [
                    new InputOption(
                        \x27force\x27, null, InputOption::VALUE_NONE,
                        \x27Bypasses the verification check.\x27
                    ),
                    new InputOption(
                        \x27update-package\x27,
                        \x27p\x27, InputOption::VALUE_OPTIONAL, \x27Optional full path to the update package to apply.\x27
                    ),
                    new InputOption(
                        \x27finish\x27, null, InputOption::VALUE_NONE,
                        \x27Finalize the upgrade.\x27
                    ),
                ]
            )
            ->setHelp(
                <<<\x27EOT\x27
                The <info>%command.name%</info> command updates the Mautic application.

<info>php %command.full_name%</info>

You can optionally specify to bypass the verification check with the --force option:

<info>php %command.full_name% --force</info>

To force install a local package, pass the full path to the package as follows:

<info>php %command.full_name% --update-package=/path/to/updatepackage.zip</info>
EOT
            );
    }

    protected function execute(InputInterface \$input, OutputInterface \$output): int
    {
        /** @var array<string, mixed> \$options */
        \$options = \$input->getOptions();

        // Start a progress bar, don\x27t give a max number of steps because it is conditional
        \$progressBar = ProgressBarHelper::init(\$output);
        \$progressBar->setFormat(\x27Step %current% [%bar%] <info>%message%</info>\x27);

        // Define this just in case
        if (!defined(\x27MAUTIC_ENV\x27)) {
            define(\x27MAUTIC_ENV\x27, \$options[\x27env\x27] ?? \x27prod\x27);
        }

        if (true === \$this->coreParametersHelper->get(\x27composer_updates\x27, false)) {
            \$output->writeln(\x27<error>\x27.\$this->translator->trans(\x27mautic.core.command.update.composer\x27).\x27</error>\x27);

            return Command::FAILURE;
        }

        try {
            if (empty(\$options[\x27finish\x27])) {
                \$returnCode = \$this->startUpgrade(\$input, \$output, \$progressBar);

                \$output->writeln(
                    \"\\n\\n<warning>\".\$this->translator->trans(\x27mautic.core.command.update.finalize_instructions\x27).\x27</warning>\x27
                );

                // Must hard exit here to prevent Symfony from trying to use the kernel while in the same PHP process
                exit(\$returnCode);
            }

            return \$this->finishUpgrade(\$input, \$output, \$progressBar);
        } catch (UpdateFailedException \$exception) {
            \$output->writeln(
                \"\\n\\n<error>\".\$exception->getMessage().\x27</error>\x27
            );
        }

        return Command::FAILURE;
    }

    /**
     * @throws UpdateFailedException
     */
    private function startUpgrade(InputInterface \$input, OutputInterface \$output, ProgressBar \$progressBar): int
    {
        if (!\$input->getOption(\x27force\x27)) {
            /** @var SymfonyQuestionHelper \$helper */
            \$helper   = \$this->getHelperSet()->get(\x27question\x27);
            \$question = new ConfirmationQuestion(\$this->translator->trans(\x27mautic.core.update.confirm_application_update\x27).\x27 \x27, false);

            if (!\$helper->ask(\$input, \$output, \$question)) {
                throw new UpdateFailedException(\$this->translator->trans(\x27mautic.core.update.aborted\x27));
            }
        }

        foreach (\$this->stepProvider->getInitialSteps() as \$step) {
            \$step->execute(\$progressBar, \$input, \$output);
        }

        return 0;
    }

    /**
     * @throws UpdateFailedException
     */
    private function finishUpgrade(InputInterface \$input, OutputInterface \$output, ProgressBar \$progressBar): int
    {
        foreach (\$this->stepProvider->getFinalSteps() as \$step) {
            \$step->execute(\$progressBar, \$input, \$output);
        }

        return 0;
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
        return "@bundles/CoreBundle/Command/ApplyUpdatesCommand.php";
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
        return new Source("", "@bundles/CoreBundle/Command/ApplyUpdatesCommand.php", "/var/www/html/mautic/app/bundles/CoreBundle/Command/ApplyUpdatesCommand.php");
    }
}
