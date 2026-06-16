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

/* @bundles/EmailBundle/MonitoredEmail/Processor/Bounce/Mapper/CategoryMapper.php */
class __TwigTemplate_e0a70d12144b7170ef928f06f501a9a0 extends Template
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

namespace Mautic\\EmailBundle\\MonitoredEmail\\Processor\\Bounce\\Mapper;

use Mautic\\EmailBundle\\MonitoredEmail\\Exception\\CategoryNotFound;
use Mautic\\EmailBundle\\MonitoredEmail\\Processor\\Bounce\\Definition\\Category;
use Mautic\\EmailBundle\\MonitoredEmail\\Processor\\Bounce\\Definition\\Type;
use Mautic\\EmailBundle\\MonitoredEmail\\Processor\\Bounce\\Mapper\\Category as CategoryObject;

class CategoryMapper
{
    /**
     * @var array
     */
    protected static \$mappings = [
        Category::ANTISPAM       => [\x27permanent\x27 => false, \x27bounce_type\x27 => Type::BLOCKED],
        Category::AUTOREPLY      => [\x27permanent\x27 => false, \x27bounce_type\x27 => Type::AUTOREPLY],
        Category::CONCURRENT     => [\x27permanent\x27 => false, \x27bounce_type\x27 => Type::SOFT],
        Category::CONTENT_REJECT => [\x27permanent\x27 => false, \x27bounce_type\x27 => Type::SOFT],
        Category::COMMAND_REJECT => [\x27permanent\x27 => true, \x27bounce_type\x27 => Type::HARD],
        Category::INTERNAL_ERROR => [\x27permanent\x27 => false, \x27bounce_type\x27 => Type::TEMPORARY],
        Category::DEFER          => [\x27permanent\x27 => false, \x27bounce_type\x27 => Type::SOFT],
        Category::DELAYED        => [\x27permanent\x27 => false, \x27bounce_type\x27 => Type::TEMPORARY],
        Category::DNS_LOOP       => [\x27permanent\x27 => true, \x27bounce_type\x27 => Type::HARD],
        Category::DNS_UNKNOWN    => [\x27permanent\x27 => true, \x27bounce_type\x27 => Type::HARD],
        Category::FULL           => [\x27permanent\x27 => false, \x27bounce_type\x27 => Type::SOFT],
        Category::INACTIVE       => [\x27permanent\x27 => true, \x27bounce_type\x27 => Type::HARD],
        Category::LATIN_ONLY     => [\x27permanent\x27 => false, \x27bounce_type\x27 => Type::SOFT],
        Category::OTHER          => [\x27permanent\x27 => true, \x27bounce_type\x27 => Type::GENERIC],
        Category::OVERSIZE       => [\x27permanent\x27 => false, \x27bounce_type\x27 => Type::SOFT],
        Category::OUTOFOFFICE    => [\x27permanent\x27 => false, \x27bounce_type\x27 => Type::SOFT],
        Category::UNKNOWN        => [\x27permanent\x27 => true, \x27bounce_type\x27 => Type::HARD],
        Category::UNRECOGNIZED   => [\x27permanent\x27 => true, \x27bounce_type\x27 => Type::HARD],
        Category::USER_REJECT    => [\x27permanent\x27 => true, \x27bounce_type\x27 => Type::HARD],
        Category::WARNING        => [\x27permanent\x27 => false, \x27bounce_type\x27 => Type::SOFT],
    ];

    /**
     * @throws CategoryNotFound
     */
    public static function map(\$category): CategoryObject
    {
        if (!isset(static::\$mappings[\$category])) {
            throw new CategoryNotFound();
        }

        \$mapping = static::\$mappings[\$category];

        return new CategoryObject(\$category, \$mapping[\x27bounce_type\x27], \$mapping[\x27permanent\x27]);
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
        return "@bundles/EmailBundle/MonitoredEmail/Processor/Bounce/Mapper/CategoryMapper.php";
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
        return new Source("", "@bundles/EmailBundle/MonitoredEmail/Processor/Bounce/Mapper/CategoryMapper.php", "/var/www/html/mautic/app/bundles/EmailBundle/MonitoredEmail/Processor/Bounce/Mapper/CategoryMapper.php");
    }
}
