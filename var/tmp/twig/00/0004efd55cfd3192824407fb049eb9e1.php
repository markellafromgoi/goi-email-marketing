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

/* @bundles/UserBundle/UserEvents.php */
class __TwigTemplate_9ac28822f42844bca4af0caa962b5bfa extends Template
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

namespace Mautic\\UserBundle;

/**
 * Events available for UserBundle.
 */
final class UserEvents
{
    /**
     * The mautic.user_pre_save event is dispatched right before a user is persisted.
     *
     * The event listener receives a Mautic\\UserBundle\\Event\\UserEvent instance.
     *
     * @var string
     */
    public const USER_PRE_SAVE = \x27mautic.user_pre_save\x27;

    /**
     * The mautic.user_post_save event is dispatched right after a user is persisted.
     *
     * The event listener receives a Mautic\\UserBundle\\Event\\UserEvent instance.
     *
     * @var string
     */
    public const USER_POST_SAVE = \x27mautic.user_post_save\x27;

    /**
     * The mautic.user_pre_delete event is dispatched prior to when a user is deleted.
     *
     * The event listener receives a Mautic\\UserBundle\\Event\\UserEvent instance.
     *
     * @var string
     */
    public const USER_PRE_DELETE = \x27mautic.user_pre_delete\x27;

    /**
     * The mautic.user_post_delete event is dispatched after a user is deleted.
     *
     * The event listener receives a Mautic\\UserBundle\\Event\\UserEvent instance.
     *
     * @var string
     */
    public const USER_POST_DELETE = \x27mautic.user_post_delete\x27;

    /**
     * The mautic.role_pre_save event is dispatched right before a role is persisted.
     *
     * The event listener receives a Mautic\\UserBundle\\Event\\RoleEvent instance.
     *
     * @var string
     */
    public const ROLE_PRE_SAVE = \x27mautic.role_pre_save\x27;

    /**
     * The mautic.role_post_save event is dispatched right after a role is persisted.
     *
     * The event listener receives a Mautic\\UserBundle\\Event\\RoleEvent instance.
     *
     * @var string
     */
    public const ROLE_POST_SAVE = \x27mautic.role_post_save\x27;

    /**
     * The mautic.role_pre_delete event is dispatched prior a role being deleted.
     *
     * The event listener receives a Mautic\\UserBundle\\Event\\RoleEvent instance.
     *
     * @var string
     */
    public const ROLE_PRE_DELETE = \x27mautic.role_pre_delete\x27;

    /**
     * The mautic.role_post_delete event is dispatched after a role is deleted.
     *
     * The event listener receives a Mautic\\UserBundle\\Event\\RoleEvent instance.
     *
     * @var string
     */
    public const ROLE_POST_DELETE = \x27mautic.role_post_delete\x27;

    /**
     * The mautic.user_logout event is dispatched during the logout routine giving a chance to carry out tasks before
     * the session is lost.
     *
     * The event listener receives a Mautic\\UserBundle\\Event\\LogoutEvent instance.
     *
     * @var string
     */
    public const USER_LOGOUT = \x27mautic.user_logout\x27;

    /**
     * The mautic.user_login event is dispatched right after a user logs in.
     *
     * The event listener receives a Mautic\\UserBundle\\Event\\LoginEvent instance.
     *
     * @var string
     */
    public const USER_LOGIN = \x27mautic.user_login\x27;

    /**
     * The mautic.user_form_authentication event is dispatched when a user logs in so that listeners can authenticate a user, i.e. via a 3rd party service.
     *
     * The event listener receives a Mautic\\UserBundle\\Event\\AuthenticationEvent instance.
     *
     * @var string
     */
    public const USER_FORM_AUTHENTICATION = \x27mautic.user_form_authentication\x27;

    /**
     * The mautic.user_pre_authentication event is dispatched when a user browses a page under /s/ except for /login. This allows support for
     * 3rd party authentication providers outside the login form.
     *
     * The event listener receives a Mautic\\UserBundle\\Event\\AuthenticationEvent instance.
     *
     * @var string
     */
    public const USER_PRE_AUTHENTICATION = \x27mautic.user_pre_authentication\x27;

    /**
     * The mautic.user_authentication_content event is dispatched to collect HTML from plugins to be injected into the UI to assist with
     * authentication.
     *
     * The event listener receives a Mautic\\UserBundle\\Event\\AuthenticationContentEvent instance.
     *
     * @var string
     */
    public const USER_AUTHENTICATION_CONTENT = \x27mautic.user_authentication_content\x27;

    /**
     * The mautic.user_form_post_local_password_authentication event is dispatched after mautic checks if user\x27s local password is correct
     * This can be used to validate passwords, usernames, etc.
     *
     * The event listener receives a Mautic\\UserBundle\\Event\\AuthenticationContentEvent instance.
     *
     * @var string
     */
    public const USER_FORM_POST_LOCAL_PASSWORD_AUTHENTICATION =\x27mautic.user_form_post_local_password_authentication\x27;

    /**
     * The mautic.user_password_strength_validation event is dispatched after mautic checks if user\x27s password meets the strength requirements
     * This can be used to add custom password requirements.
     *
     * The event listener receives a Mautic\\UserBundle\\Event\\PasswordStrengthValidateEvent instance.
     *
     * @var string
     */
    public const USER_PASSWORD_STRENGTH_VALIDATION = \x27mautic.user_password_strength_validation\x27;
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/UserBundle/UserEvents.php";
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
        return new Source("", "@bundles/UserBundle/UserEvents.php", "/var/www/html/mautic/app/bundles/UserBundle/UserEvents.php");
    }
}
