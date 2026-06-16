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

/* @bundles/CoreBundle/Helper/Serializer.php */
class __TwigTemplate_81f47458a86a923674b426c20b844f01 extends Template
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

namespace Mautic\\CoreBundle\\Helper;

class Serializer
{
    /**
     * Unserializing a string can be a security vulnerability as it can contain classes that can execute a PHP code.
     * PHP >=7 has the `[\x27allowed_classes\x27 => false]` option to disable classes altogether or whitelist those needed.
     * PHP <7 do not accept the second parameter, throw warning and return false so we have to handle it differently.
     * This helper method is secure for PHP >= 7 by default and handle all PHP versions.
     *
     * PHP does not recommend untrusted user input even with [\x27allowed_classes\x27 => false]
     *
     * @param string \$serializedString
     */
    public static function decode(\$serializedString, array \$options = [\x27allowed_classes\x27 => false]): mixed
    {
        if (1 === preg_match(\x27/(^|;|{|})O:\\+?[0-9]+:\"/\x27, \$serializedString)) {
            throw new \\InvalidArgumentException(sprintf(\x27The string %s contains an object.\x27, \$serializedString));
        }

        \$result = @unserialize(\$serializedString, \$options);

        if (false === \$result && \x27b:0;\x27 !== \$serializedString) {
            throw new \\ErrorException(\x27The serialized string is invalid: \x27.\$serializedString);
        }

        return \$result;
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
        return "@bundles/CoreBundle/Helper/Serializer.php";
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
        return new Source("", "@bundles/CoreBundle/Helper/Serializer.php", "/var/www/html/mautic/app/bundles/CoreBundle/Helper/Serializer.php");
    }
}
