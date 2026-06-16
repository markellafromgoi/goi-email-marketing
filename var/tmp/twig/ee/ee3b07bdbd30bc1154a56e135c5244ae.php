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

/* @bundles/CoreBundle/Doctrine/DatabasePlatform.php */
class __TwigTemplate_6f1d842ae687ae00ce80641f9d44743d extends Template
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

namespace Mautic\\CoreBundle\\Doctrine;

use Doctrine\\DBAL\\Platforms\\AbstractMySQLPlatform;
use Doctrine\\DBAL\\Platforms\\AbstractPlatform;
use Doctrine\\DBAL\\Platforms\\DB2Platform;
use Doctrine\\DBAL\\Platforms\\OraclePlatform;
use Doctrine\\DBAL\\Platforms\\PostgreSQLPlatform;
use Doctrine\\DBAL\\Platforms\\SqlitePlatform;
use Doctrine\\DBAL\\Platforms\\SQLServerPlatform;

/**
 * A workaround for deprecated \\Doctrine\\DBAL\\Platforms\\AbstractPlatform::getName.
 */
class DatabasePlatform
{
    public static function getDatabasePlatform(AbstractPlatform \$platform): string
    {
        if (\$platform instanceof AbstractMySQLPlatform) {
            return \x27mysql\x27;
        }

        if (\$platform instanceof DB2Platform) {
            return \x27db2\x27;
        }

        if (\$platform instanceof OraclePlatform) {
            return \x27oracle\x27;
        }

        if (\$platform instanceof PostgreSQLPlatform) {
            return \x27postgresql\x27;
        }

        if (\$platform instanceof SQLServerPlatform) {
            return \x27mssql\x27;
        }

        if (\$platform instanceof SqlitePlatform) {
            return \x27sqlite\x27;
        }

        throw new \\RuntimeException(\x27Unknown platform \x27.\$platform::class);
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
        return "@bundles/CoreBundle/Doctrine/DatabasePlatform.php";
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
        return new Source("", "@bundles/CoreBundle/Doctrine/DatabasePlatform.php", "/var/www/html/mautic/app/bundles/CoreBundle/Doctrine/DatabasePlatform.php");
    }
}
