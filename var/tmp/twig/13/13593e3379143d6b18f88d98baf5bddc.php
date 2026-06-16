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

/* @bundles/IntegrationsBundle/Sync/DAO/Value/NormalizedValueDAO.php */
class __TwigTemplate_53024ac60a38a75e4d3ad57a94ed544a extends Template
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

namespace Mautic\\IntegrationsBundle\\Sync\\DAO\\Value;

class NormalizedValueDAO
{
    public const BOOLEAN_TYPE     = \x27boolean\x27;

    public const DATE_TYPE        = \x27date\x27;

    public const DATETIME_TYPE    = \x27datetime\x27;

    public const DOUBLE_TYPE      = \x27double\x27;

    public const EMAIL_TYPE       = \x27email\x27;

    public const FLOAT_TYPE       = \x27float\x27;

    public const INT_TYPE         = \x27int\x27;

    public const LOOKUP_TYPE      = \x27lookup\x27;

    public const MULTISELECT_TYPE = \x27multiselect\x27;

    public const PHONE_TYPE       = \x27phone\x27;

    public const SELECT_TYPE      = \x27select\x27;

    public const STRING_TYPE      = \x27string\x27;

    public const REGION_TYPE      = \x27region\x27;

    public const TEXT_TYPE        = \x27text\x27;

    public const TEXTAREA_TYPE    = \x27textarea\x27;

    public const TIME_TYPE        = \x27time\x27;

    public const URL_TYPE         = \x27url\x27;

    public const REFERENCE_TYPE   = \x27reference\x27;

    /**
     * @var mixed
     */
    private \$normalizedValue;

    /**
     * @param string \$type
     * @param mixed  \$value
     * @param mixed  \$normalizedValue
     */
    public function __construct(
        private \$type,
        private \$value,
        \$normalizedValue = null,
    ) {
        \$this->normalizedValue = \$normalizedValue ?: \$value;
    }

    /**
     * @return string
     */
    public function getType()
    {
        return \$this->type;
    }

    /**
     * @return mixed
     */
    public function getOriginalValue()
    {
        return \$this->value;
    }

    /**
     * @return mixed
     */
    public function getNormalizedValue()
    {
        return \$this->normalizedValue;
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
        return "@bundles/IntegrationsBundle/Sync/DAO/Value/NormalizedValueDAO.php";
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
        return new Source("", "@bundles/IntegrationsBundle/Sync/DAO/Value/NormalizedValueDAO.php", "/var/www/html/mautic/app/bundles/IntegrationsBundle/Sync/DAO/Value/NormalizedValueDAO.php");
    }
}
