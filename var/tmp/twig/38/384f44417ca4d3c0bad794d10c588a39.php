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

/* @bundles/InstallBundle/Configurator/Step/DoctrineStep.php */
class __TwigTemplate_98d52e5b4935bbc3ca5f61d4fd799579 extends Template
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

namespace Mautic\\InstallBundle\\Configurator\\Step;

use Mautic\\CoreBundle\\Configurator\\Configurator;
use Mautic\\CoreBundle\\Configurator\\Step\\StepInterface;
use Mautic\\InstallBundle\\Configurator\\Form\\DoctrineStepType;

/**
 * @author Fabien Potencier <fabien@symfony.com>
 */
class DoctrineStep implements StepInterface
{
    /**
     * Database driver.
     */
    public \$driver = \x27pdo_mysql\x27;

    /**
     * Database host.
     */
    public \$host = \x27localhost\x27;

    /**
     * Database host. Read Only Replica.
     */
    public ?string \$host_ro = null;

    /**
     * Database table prefix.
     * Required in step.
     *
     * @var string
     */
    public \$table_prefix;

    /**
     * Database connection port.
     */
    public \$port = 3306;

    /**
     * Database name.
     */
    public \$name;

    /**
     * Database user.
     */
    public \$user;

    /**
     * Database user\x27s password.
     *
     * @var string
     */
    public \$password;

    /**
     * Backup tables if they exist; otherwise drop them.
     * Required in step.
     *
     * @var bool
     */
    public \$backup_tables = true;

    /**
     * Prefix for backup tables.
     * Required in step.
     *
     * @var string
     */
    public \$backup_prefix = \x27bak_\x27;

    public ?string \$server_version = null;

    public function __construct(Configurator \$configurator)
    {
        \$parameters = \$configurator->getParameters();

        foreach (\$parameters as \$key => \$value) {
            if (str_starts_with(\$key, \x27db_\x27)) {
                \$parameters[substr(\$key, 3)] = \$value;
                \$key                         = substr(\$key, 3);
                \$this->\$key                  = \$value;
            }
        }
    }

    public function getFormType(): string
    {
        return DoctrineStepType::class;
    }

    public function checkRequirements(): array
    {
        \$messages = [];

        if (!class_exists(\x27\\PDO\x27)) {
            \$messages[] = \x27mautic.install.pdo.mandatory\x27;
        } else {
            if (!in_array(\x27mysql\x27, \\PDO::getAvailableDrivers(), true)) {
                \$messages[] = \x27mautic.install.pdo.drivers\x27;
            }
        }

        return \$messages;
    }

    public function checkOptionalSettings(): array
    {
        return [];
    }

    /**
     * @return mixed[]
     */
    public function update(StepInterface \$data): array
    {
        \$parameters = [];

        foreach (\$data as \$key => \$value) {
            \$parameters[\x27db_\x27.\$key] = \$value;
        }

        return \$parameters;
    }

    public function getTemplate(): string
    {
        return \x27@MauticInstall/Install/doctrine.html.twig\x27;
    }

    /**
     * Return the key values of the available driver array.
     * Required in step.
     *
     * @see DoctrineStepType::buildForm()
     */
    public static function getDriverKeys(): array
    {
        return array_keys(static::getDrivers());
    }

    /**
     * Fetches the available database drivers for the environment.
     */
    public static function getDrivers(): array
    {
        \$mauticSupported = [
            \x27pdo_mysql\x27 => \x27MySQL PDO (Recommended)\x27,
        ];

        \$supported = [];

        // Add PDO drivers if supported
        if (class_exists(\x27\\PDO\x27)) {
            \$pdoDrivers = \\PDO::getAvailableDrivers();

            foreach (\$pdoDrivers as \$driver) {
                if (array_key_exists(\x27pdo_\x27.\$driver, \$mauticSupported)) {
                    \$supported[\x27pdo_\x27.\$driver] = \$mauticSupported[\x27pdo_\x27.\$driver];
                }
            }
        }

        return \$supported;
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
        return "@bundles/InstallBundle/Configurator/Step/DoctrineStep.php";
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
        return new Source("", "@bundles/InstallBundle/Configurator/Step/DoctrineStep.php", "/var/www/html/mautic/app/bundles/InstallBundle/Configurator/Step/DoctrineStep.php");
    }
}
