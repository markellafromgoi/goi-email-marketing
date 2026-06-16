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

/* @bundles/CoreBundle/Command/ModeratedCommand.php */
class __TwigTemplate_7284735df47bb7b5bc76ab33aac2dd23 extends Template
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

use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Symfony\\Component\\Cache\\Adapter\\RedisAdapter;
use Symfony\\Component\\Console\\Command\\Command;
use Symfony\\Component\\Console\\Input\\InputInterface;
use Symfony\\Component\\Console\\Input\\InputOption;
use Symfony\\Component\\Console\\Output\\OutputInterface;
use Symfony\\Component\\Lock\\LockFactory;
use Symfony\\Component\\Lock\\Store\\FlockStore;
use Symfony\\Component\\Lock\\Store\\RedisStore;

abstract class ModeratedCommand extends Command
{
    public const MODE_PID   = \x27pid\x27;

    public const MODE_FLOCK = \x27flock\x27;

    public const MODE_REDIS = \x27redis\x27;

    /**
     * @deprecated Symfony 4 Removed LockHandler and the replacement is the lock from the Lock component so there is no need for something custom
     */
    public const MODE_LOCK = \x27file_lock\x27;

    protected \$moderationKey;

    protected \$moderationMode;

    protected \$runDirectory;

    protected \$lockExpiration;

    protected \$lockFile;

    private ?\\Symfony\\Component\\Lock\\LockInterface \$lock = null;

    /**
     * @var OutputInterface
     */
    protected \$output;

    public function __construct(
        protected PathsHelper \$pathsHelper,
        private CoreParametersHelper \$coreParametersHelper,
    ) {
        parent::__construct();
    }

    /**
     * Set moderation options.
     */
    protected function configure()
    {
        \$this
            ->addOption(\x27--bypass-locking\x27, null, InputOption::VALUE_NONE, \x27Bypass locking.\x27)
            ->addOption(
                \x27--timeout\x27,
                \x27-t\x27,
                InputOption::VALUE_REQUIRED,
                \x27If getmypid() is disabled on this system, lock files will be used. This option will assume the process is dead after the specified number of seconds and will execute anyway. This is disabled by default.\x27,
                null
            )
            ->addOption(
                \x27--lock_mode\x27,
                \x27-x\x27,
                InputOption::VALUE_REQUIRED,
                \x27Allowed value are \"pid\", \"flock\" or redis. By default, lock will try with pid, if not available will use file system\x27,
                self::MODE_PID
            )
            ->addOption(\x27--force\x27, \x27-f\x27, InputOption::VALUE_NONE, \x27Deprecated; use --bypass-locking instead.\x27);
    }

    protected function checkRunStatus(InputInterface \$input, OutputInterface \$output, \$moderationKey = \x27\x27): bool
    {
        // Bypass locking
        if ((bool) \$input->getOption(\x27bypass-locking\x27) || (bool) \$input->getOption(\x27force\x27)) {
            return true;
        }

        \$this->output = \$output;

        \$this->lockExpiration = \$input->getOption(\x27timeout\x27);
        if (null !== \$this->lockExpiration) {
            \$this->lockExpiration = (float) \$this->lockExpiration;
        }

        \$this->moderationMode = \$input->getOption(\x27lock_mode\x27);
        if (self::MODE_LOCK === \$this->moderationMode) {
            // File lock is deprecated in favor of Symfony\x27s Lock component\x27s lock
            \$this->moderationMode = \x27flock\x27;
        }
        if (!in_array(\$this->moderationMode, [self::MODE_PID, self::MODE_FLOCK, self::MODE_REDIS])) {
            \$output->writeln(\x27<error>Unknown locking method specified.</error>\x27);

            return false;
        }

        // Allow multiple runs of the same command if executing different IDs, etc
        \$this->moderationKey = \$this->getName().\$moderationKey;
        if (in_array(\$this->moderationMode, [self::MODE_PID, self::MODE_FLOCK])) {
            // Setup the run directory for lock/pid files
            \$this->runDirectory = \$this->pathsHelper->getSystemPath(\x27cache\x27).\x27/../run\x27;
            if (!file_exists(\$this->runDirectory) && !@mkdir(\$this->runDirectory)) {
                // This needs to throw an exception in order to not silently fail when there is an issue
                throw new \\RuntimeException(\$this->runDirectory.\x27 could not be created.\x27);
            }
        }

        // Check if the command is currently running
        if (!\$this->checkStatus()) {
            \$output->writeln(\x27<error>Script in progress. Can force execution by using --bypass-locking.</error>\x27);

            return false;
        }

        return true;
    }

    /**
     * Complete this run.
     */
    protected function completeRun(): void
    {
        if (\$this->lock) {
            \$this->lock->release();
        }

        // Attempt to keep things tidy
        if (\$this->lockFile && file_exists(\$this->lockFile)) {
            unlink(\$this->lockFile);
        }
    }

    private function checkStatus(): bool
    {
        if (self::MODE_PID === \$this->moderationMode && \$this->isPidSupported()) {
            return \$this->checkPid();
        }

        return \$this->checkFlock();
    }

    private function checkPid(): bool
    {
        \$this->lockFile = sprintf(
            \x27%s/sf.%s.%s.lock\x27,
            \$this->runDirectory,
            preg_replace(\x27/[^a-z0-9\\._-]+/i\x27, \x27-\x27, \$this->moderationKey),
            hash(\x27sha256\x27, \$this->moderationKey)
        );

        // Check if the PID is still running
        \$fp = fopen(\$this->lockFile, \x27c+\x27);
        if (!flock(\$fp, LOCK_EX)) {
            \$this->output->writeln(\"<error>Failed to lock {\$this->lockFile}.</error>\");

            return false;
        }

        \$pid = fgets(\$fp, 8192);
        if (\$pid && posix_getpgid((int) \$pid)) {
            \$this->output->writeln(\x27<info>Script with pid \x27.\$pid.\x27 in progress.</info>\x27);

            flock(\$fp, LOCK_UN);
            fclose(\$fp);

            return false;
        }

        // Write current PID to lock file
        ftruncate(\$fp, 0);
        rewind(\$fp);

        fputs(\$fp, (string) getmypid());
        fflush(\$fp);

        flock(\$fp, LOCK_UN);
        fclose(\$fp);

        return true;
    }

    private function checkFlock(): bool
    {
        switch (\$this->moderationMode) {
            case self::MODE_REDIS:
                \$cacheAdapterConfig = \$this->coreParametersHelper->get(\x27cache_adapter_redis\x27);
                \$redisDsn           = \$cacheAdapterConfig[\x27dsn\x27] ?? null;
                \$redisOptions       = \$cacheAdapterConfig[\x27options\x27] ?? [];
                \$redis              = RedisAdapter::createConnection(\$redisDsn, \$redisOptions);
                \$store              = new RedisStore(\$redis, \$this->lockExpiration ?? 3600);
                break;
            default:
                \$store = new FlockStore(\$this->runDirectory);
        }

        \$factory    = new LockFactory(\$store);
        \$this->lock = \$factory->createLock(\$this->moderationKey, \$this->lockExpiration);

        return \$this->lock->acquire();
    }

    public function isPidSupported(): bool
    {
        // getmypid may be disabled and posix_getpgid is not available on Windows machines
        if (!function_exists(\x27getmypid\x27) || !function_exists(\x27posix_getpgid\x27)) {
            return false;
        }

        \$disabled = explode(\x27,\x27, ini_get(\x27disable_functions\x27));
        if (in_array(\x27getmypid\x27, \$disabled) || in_array(\x27posix_getpgid\x27, \$disabled)) {
            return false;
        }

        return true;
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
        return "@bundles/CoreBundle/Command/ModeratedCommand.php";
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
        return new Source("", "@bundles/CoreBundle/Command/ModeratedCommand.php", "/var/www/html/mautic/app/bundles/CoreBundle/Command/ModeratedCommand.php");
    }
}
