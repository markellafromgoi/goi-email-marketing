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

/* @bundles/FormBundle/Helper/BlockedFreeEmailProvidersHelper.php */
class __TwigTemplate_eee9bef2d970be7a8530ee5798def98c extends Template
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

namespace Mautic\\FormBundle\\Helper;

final class BlockedFreeEmailProvidersHelper
{
    private const JSON_FILE_PATH = __DIR__.\x27/../Assets/json/blocked_free_email_providers.json\x27;

    /**
     * Load blocked free email providers from JSON file.
     *
     * @return array<string>
     */
    public static function load(): array
    {
        \$providers = self::loadRaw();

        return is_array(\$providers) ? array_map(\x27strtolower\x27, \$providers) : [];
    }

    /**
     * @return array<string>|null
     */
    private static function loadRaw(): ?array
    {
        \$decoded = null;
        if (file_exists(self::JSON_FILE_PATH) && is_readable(self::JSON_FILE_PATH)) {
            \$content = file_get_contents(self::JSON_FILE_PATH);
            if (false !== \$content) {
                \$decoded = json_decode(\$content, true);
                if (JSON_ERROR_NONE !== json_last_error() || !is_array(\$decoded)) {
                    \$decoded = null;
                }
            }
        }

        return \$decoded;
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
        return "@bundles/FormBundle/Helper/BlockedFreeEmailProvidersHelper.php";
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
        return new Source("", "@bundles/FormBundle/Helper/BlockedFreeEmailProvidersHelper.php", "/var/www/html/mautic/app/bundles/FormBundle/Helper/BlockedFreeEmailProvidersHelper.php");
    }
}
