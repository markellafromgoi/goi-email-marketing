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

/* @bundles/CoreBundle/Doctrine/QueryFormatter/AbstractFormatter.php */
class __TwigTemplate_02ff8eb45a596ea165be204a388a2192 extends Template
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

namespace Mautic\\CoreBundle\\Doctrine\\QueryFormatter;

use Doctrine\\DBAL\\Connection;
use Mautic\\CoreBundle\\Doctrine\\DatabasePlatform;

/**
 * Help generate SQL statements to format column data.
 */
abstract class AbstractFormatter
{
    protected \\Doctrine\\DBAL\\Platforms\\AbstractPlatform \$platform;

    protected string \$name;

    /**
     * @return AbstractFormatter
     */
    public static function createFormatter(Connection \$db)
    {
        \$name  = DatabasePlatform::getDatabasePlatform(\$db->getDatabasePlatform());
        \$class = \x27\\Mautic\\CoreBundle\\Doctrine\\QueryFormatter\\\\\x27.ucfirst(\$name).\x27Formatter\x27;

        return new \$class(\$db);
    }

    public function __construct(
        protected Connection \$db,
    ) {
        \$this->platform = \$this->db->getDatabasePlatform();
        \$this->name     = DatabasePlatform::getDatabasePlatform(\$this->platform);
    }

    /**
     * Format field to datetime.
     *
     * @param string \$format
     *
     * @return mixed
     */
    abstract public function toDateTime(\$field, \$format = \x27Y-m-d H:i:s\x27);

    /**
     * Format field to date.
     *
     * @param string \$format
     *
     * @return mixed
     */
    abstract public function toDate(\$field, \$format = \x27Y-m-d\x27);

    /**
     * Format field to time.
     *
     * @param string \$format
     *
     * @return mixed
     */
    abstract public function toTime(\$field, \$format = \x27H:i:s\x27);

    /**
     * Format field to a numeric.
     *
     * @return mixed
     */
    abstract public function toNumeric(\$field);
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Doctrine/QueryFormatter/AbstractFormatter.php";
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
        return new Source("", "@bundles/CoreBundle/Doctrine/QueryFormatter/AbstractFormatter.php", "/var/www/html/mautic/app/bundles/CoreBundle/Doctrine/QueryFormatter/AbstractFormatter.php");
    }
}
