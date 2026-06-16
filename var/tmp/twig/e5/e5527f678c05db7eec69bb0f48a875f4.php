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

/* @bundles/UserBundle/Security/Authenticator/Passport/Badge/PasswordStrengthBadge.php */
class __TwigTemplate_8f535cb38c86f4527c97df9a93993384 extends Template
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

namespace Mautic\\UserBundle\\Security\\Authenticator\\Passport\\Badge;

use Symfony\\Component\\Security\\Http\\Authenticator\\Passport\\Badge\\BadgeInterface;

class PasswordStrengthBadge implements BadgeInterface
{
    private bool \$resolved = false;

    public function __construct(private ?string \$presentedPassword)
    {
    }

    public function getPresentedPassword(): ?string
    {
        return \$this->presentedPassword;
    }

    public function setResolved(): void
    {
        \$this->resolved = true;
    }

    public function isResolved(): bool
    {
        return \$this->resolved;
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
        return "@bundles/UserBundle/Security/Authenticator/Passport/Badge/PasswordStrengthBadge.php";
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
        return new Source("", "@bundles/UserBundle/Security/Authenticator/Passport/Badge/PasswordStrengthBadge.php", "/var/www/html/mautic/app/bundles/UserBundle/Security/Authenticator/Passport/Badge/PasswordStrengthBadge.php");
    }
}
