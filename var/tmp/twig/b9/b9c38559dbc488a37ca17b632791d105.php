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

/* @bundles/LeadBundle/Segment/Query/QueryException.php */
class __TwigTemplate_cc22e5b3864ae17bfb84e10b158486dd extends Template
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

namespace Mautic\\LeadBundle\\Segment\\Query;

/**
 * @since 2.1.4
 */
class QueryException extends \\Doctrine\\DBAL\\Exception
{
    public static function unknownAlias(\$alias, \$registeredAliases): self
    {
        return new self(\"The given alias \x27\".\$alias.\"\x27 is not part of \".
            \x27any FROM or JOIN clause table. The currently registered \x27.
            \x27aliases are: \x27.implode(\x27, \x27, \$registeredAliases).\x27.\x27);
    }

    public static function nonUniqueAlias(\$alias, \$registeredAliases): self
    {
        return new self(\"The given alias \x27\".\$alias.\"\x27 is not unique \".
            \x27in FROM and JOIN clause table. The currently registered \x27.
            \x27aliases are: \x27.implode(\x27, \x27, \$registeredAliases).\x27.\x27);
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
        return "@bundles/LeadBundle/Segment/Query/QueryException.php";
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
        return new Source("", "@bundles/LeadBundle/Segment/Query/QueryException.php", "/var/www/html/mautic/app/bundles/LeadBundle/Segment/Query/QueryException.php");
    }
}
