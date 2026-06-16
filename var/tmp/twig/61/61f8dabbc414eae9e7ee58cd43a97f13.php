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

/* @bundles/CoreBundle/Update/Step/FinalizeUpdateStep.php */
class __TwigTemplate_6b7b114624570d6941b581da1bf63253 extends Template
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

namespace Mautic\\CoreBundle\\Update\\Step;

use Mautic\\CoreBundle\\Helper\\AppVersion;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Symfony\\Component\\Console\\Helper\\ProgressBar;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

final class FinalizeUpdateStep implements StepInterface
{
    public function __construct(
        private TranslatorInterface \$translator,
        private PathsHelper \$pathsHelper,
        private RequestStack \$requestStack,
        private AppVersion \$appVersion,
    ) {
    }

    public function getOrder(): int
    {
        return 60;
    }

    public function shouldExecuteInFinalStage(): bool
    {
        return true;
    }

    public function execute(ProgressBar \$progressBar, InputInterface \$input, OutputInterface \$output): void
    {
        \$progressBar->setMessage(\$this->translator->trans(\x27mautic.core.command.update.step.wrapping_up\x27));
        \$progressBar->advance();

        // Clear the cached update data and the download package now that we\x27ve updated
        @unlink(\$this->pathsHelper->getRootPath().\x27/upgrade.php\x27);
        @unlink(\$this->pathsHelper->getCachePath().\x27/lastUpdateCheck.txt\x27);

        // Update successful
        \$progressBar->setMessage(
            \$this->translator->trans(\x27mautic.core.update.update_successful\x27, [\x27%version%\x27 => \$this->appVersion->getVersion()]).\"\\n\\n\"
        );
        \$progressBar->finish();

        // Check for a post install message from migrations
        \$request = \$this->requestStack->getCurrentRequest();
        if (\$request && \$request->hasSession()) {
            if (\$postMessage = \$this->requestStack->getSession()->get(\x27post_upgrade_message\x27)) {
                \$postMessage = strip_tags(\$postMessage);
                \$this->requestStack->getSession()->remove(\x27post_upgrade_message\x27);
                \$output->writeln(\"\\n\\n<info>\$postMessage</info>\");
            }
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
        return "@bundles/CoreBundle/Update/Step/FinalizeUpdateStep.php";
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
        return new Source("", "@bundles/CoreBundle/Update/Step/FinalizeUpdateStep.php", "/var/www/html/mautic/app/bundles/CoreBundle/Update/Step/FinalizeUpdateStep.php");
    }
}
