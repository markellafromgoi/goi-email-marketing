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

/* @bundles/EmailBundle/DependencyInjection/EnvProcessor/MailerDsnEnvVarProcessor.php */
class __TwigTemplate_d8a176d85c7f9bb745f40afa90103091 extends Template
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

namespace Mautic\\EmailBundle\\DependencyInjection\\EnvProcessor;

use Mautic\\CoreBundle\\Helper\\Dsn\\Dsn;
use Symfony\\Component\\DependencyInjection\\EnvVarProcessorInterface;

class MailerDsnEnvVarProcessor implements EnvVarProcessorInterface
{
    public function getEnv(string \$prefix, string \$name, \\Closure \$getEnv): string
    {
        \$env = \$getEnv(\$name);
        try {
            Dsn::fromString(\$env);

            return str_replace(\x27%%\x27, \x27%\x27, \$env);
        } catch (\\InvalidArgumentException) {
            return \x27invalid://null\x27;
        }
    }

    public static function getProvidedTypes(): array
    {
        return [
            \x27mailer\x27         => \x27string\x27,
            \x27urlencoded-dsn\x27 => \x27string\x27,
        ];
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
        return "@bundles/EmailBundle/DependencyInjection/EnvProcessor/MailerDsnEnvVarProcessor.php";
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
        return new Source("", "@bundles/EmailBundle/DependencyInjection/EnvProcessor/MailerDsnEnvVarProcessor.php", "/var/www/html/mautic/app/bundles/EmailBundle/DependencyInjection/EnvProcessor/MailerDsnEnvVarProcessor.php");
    }
}
