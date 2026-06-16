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

/* @bundles/ApiBundle/Security/Voter/ApiPermissionVoter.php */
class __TwigTemplate_c9360be2d5c842b933fa1ee9fe9ec714 extends Template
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

namespace Mautic\\ApiBundle\\Security\\Voter;

use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Symfony\\Component\\Security\\Core\\Authentication\\Token\\TokenInterface;
use Symfony\\Component\\Security\\Core\\Authorization\\Voter\\Voter;
use Symfony\\Component\\Security\\Core\\User\\UserInterface;

class ApiPermissionVoter extends Voter
{
    public function __construct(private CorePermissions \$security)
    {
    }

    protected function supports(string \$attribute, mixed \$subject): bool
    {
        // Support Mautic permission format like \x27focus:items:viewown\x27
        return str_contains(\$attribute, \x27:\x27);
    }

    protected function voteOnAttribute(string \$attribute, mixed \$subject, TokenInterface \$token): bool
    {
        \$user = \$token->getUser();

        if (!\$user instanceof UserInterface) {
            return false;
        }

        if (is_object(\$subject) && \$this->isOwnershipScopedPermission(\$attribute)) {
            \$ownerId         = \$this->resolveOwner(\$subject) ?? 0;
            \$ownPermission   = \$this->isOwnScopePermission(\$attribute) ? \$attribute : \$this->toOwnScopePermission(\$attribute);
            \$otherPermission = \$this->isOwnScopePermission(\$attribute) ? \$this->toOtherScopePermission(\$attribute) : \$attribute;

            return \$this->security->hasEntityAccess(
                \$ownPermission,
                \$otherPermission,
                \$ownerId
            );
        }

        // Fallback to permission bit checks for non-owner scoped permissions.
        return \$this->security->isGranted(\$attribute);
    }

    private function isOwnScopePermission(string \$attribute): bool
    {
        \$parts = explode(\x27:\x27, \$attribute);
        \$level = end(\$parts);

        return is_string(\$level) && str_ends_with(\$level, \x27own\x27);
    }

    private function isOtherScopePermission(string \$attribute): bool
    {
        \$parts = explode(\x27:\x27, \$attribute);
        \$level = end(\$parts);

        return is_string(\$level) && str_ends_with(\$level, \x27other\x27);
    }

    private function isOwnershipScopedPermission(string \$attribute): bool
    {
        return \$this->isOwnScopePermission(\$attribute) || \$this->isOtherScopePermission(\$attribute);
    }

    private function toOtherScopePermission(string \$attribute): string
    {
        return substr(\$attribute, 0, -3).\x27other\x27;
    }

    private function toOwnScopePermission(string \$attribute): string
    {
        return substr(\$attribute, 0, -5).\x27own\x27;
    }

    private function resolveOwner(mixed \$subject): mixed
    {
        if (!is_object(\$subject)) {
            return null;
        }

        // Try getPermissionUser() first (for child entities like Form\\Action, Form\\Field, etc.)
        if (method_exists(\$subject, \x27getPermissionUser\x27)) {
            return \$subject->getPermissionUser();
        }

        // Fallback to getCreatedBy() (most common case)
        if (method_exists(\$subject, \x27getCreatedBy\x27)) {
            return \$subject->getCreatedBy();
        }

        // Final fallback to getOwner()
        if (method_exists(\$subject, \x27getOwner\x27)) {
            return \$subject->getOwner();
        }

        return null;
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
        return "@bundles/ApiBundle/Security/Voter/ApiPermissionVoter.php";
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
        return new Source("", "@bundles/ApiBundle/Security/Voter/ApiPermissionVoter.php", "/var/www/html/mautic/app/bundles/ApiBundle/Security/Voter/ApiPermissionVoter.php");
    }
}
