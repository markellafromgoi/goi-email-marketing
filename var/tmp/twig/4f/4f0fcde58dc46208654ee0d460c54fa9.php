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

/* @bundles/CoreBundle/Twig/Sandbox/ThemeSandboxPolicy.php */
class __TwigTemplate_be085974a09ff4f8c538b093b8a8be76 extends Template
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

namespace Mautic\\CoreBundle\\Twig\\Sandbox;

use Twig\\Sandbox\\SecurityError;
use Twig\\Sandbox\\SecurityNotAllowedFilterError;
use Twig\\Sandbox\\SecurityNotAllowedFunctionError;
use Twig\\Sandbox\\SecurityPolicyInterface;

/**
 * Denylist-based sandbox policy for user-uploaded theme templates.
 *
 * Blocks only dangerous functions and filters that could lead to
 * RCE or data leakage (GHSA-9fx4-7cmj-47vg), while allowing all
 * legitimate Mautic and plugin Twig functions.
 */
final class ThemeSandboxPolicy implements SecurityPolicyInterface
{
    /**
     * Twig functions that must never execute in theme templates.
     * These can leak credentials, read files, or execute OS commands.
     *
     * @var string[]
     */
    private const DENIED_FUNCTIONS = [
        \x27configGetParameter\x27, // leaks DB password, secret key, etc.
        \x27getEntity\x27,          // arbitrary ORM data extraction
        \x27getEntities\x27,        // arbitrary ORM data extraction
        \x27source\x27,             // arbitrary file read
        \x27ini_get\x27,            // PHP config leakage
        \x27is_file\x27,            // filesystem probing
        \x27get_class\x27,          // reflection
        \x27method_exists\x27,      // reflection
        \x27is_class\x27,           // reflection
        \x27is_extension_loaded\x27, // system probing
        \x27is_function\x27,        // reflection
    ];

    /**
     * Twig filters that must never execute in theme templates.
     * map/reduce/filter accept PHP callable strings, enabling RCE.
     *
     * @var string[]
     */
    private const DENIED_FILTERS = [
        \x27map\x27,    // ";
        // line 48
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::join(Twig\Extension\CoreExtension::map($this->env, $this->env->hasExtension(\Twig\Extension\SandboxExtension::class) && $this->env->getExtension(\Twig\Extension\SandboxExtension::class)->isSandboxed($this->source), ["id"], "system")), "html", null, true);
        yield " → RCE
        \x27reduce\x27, // ";
        // line 49
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::reduce($this->env, $this->env->hasExtension(\Twig\Extension\SandboxExtension::class) && $this->env->getExtension(\Twig\Extension\SandboxExtension::class)->isSandboxed($this->source), ["id"], "system"), "html", null, true);
        yield " → RCE
        \x27filter\x27, // ";
        // line 50
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::filter($this->env, $this->env->hasExtension(\Twig\Extension\SandboxExtension::class) && $this->env->getExtension(\Twig\Extension\SandboxExtension::class)->isSandboxed($this->source), ["id"], "system"), "html", null, true);
        yield " → RCE
    ];

    /**
     * @param string[] \$tags
     * @param string[] \$filters
     * @param string[] \$functions
     *
     * @throws SecurityError
     */
    public function checkSecurity(\$tags, \$filters, \$functions): void
    {
        foreach (\$filters as \$filter) {
            if (in_array(\$filter, self::DENIED_FILTERS, true)) {
                throw new SecurityNotAllowedFilterError(sprintf(\x27Filter \"%s\" is not allowed in theme templates.\x27, \$filter), \$filter);
            }
        }

        foreach (\$functions as \$function) {
            if (in_array(\$function, self::DENIED_FUNCTIONS, true)) {
                throw new SecurityNotAllowedFunctionError(sprintf(\x27Function \"%s\" is not allowed in theme templates.\x27, \$function), \$function);
            }
        }
    }

    public function checkMethodAllowed(\$obj, \$method): void
    {
        // All method calls allowed — methods are not exploitable via SSTI
    }

    public function checkPropertyAllowed(\$obj, \$property): void
    {
        // All property access allowed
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
        return "@bundles/CoreBundle/Twig/Sandbox/ThemeSandboxPolicy.php";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  99 => 50,  95 => 49,  91 => 48,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@bundles/CoreBundle/Twig/Sandbox/ThemeSandboxPolicy.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Sandbox/ThemeSandboxPolicy.php");
    }
}
