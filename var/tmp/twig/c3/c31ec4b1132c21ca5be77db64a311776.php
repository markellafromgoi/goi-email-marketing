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

/* @bundles/CoreBundle/Service/FlashBag.php */
class __TwigTemplate_b00ba582d514d4c8bbc5f5192084ebb8 extends Template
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

namespace Mautic\\CoreBundle\\Service;

use Mautic\\CoreBundle\\Model\\NotificationModel;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Session\\Session;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * Provides translated flash messages.
 */
class FlashBag
{
    public const LEVEL_ERROR     = \x27error\x27;

    public const LEVEL_WARNING   = \x27warning\x27;

    public const LEVEL_NOTICE    = \x27notice\x27;

    public const LEVEL_SUCCESS   = \x27success\x27;

    public function __construct(
        private TranslatorInterface \$translator,
        private RequestStack \$requestStack,
        private NotificationModel \$notificationModel,
    ) {
    }

    /**
     * @param string     \$message
     * @param array|null \$messageVars
     * @param string     \$level
     * @param string     \$domain
     * @param bool       \$addNotification
     */
    public function add(\$message, \$messageVars = [], \$level = self::LEVEL_NOTICE, \$domain = \x27flashes\x27, \$addNotification = false): void
    {
        if (false === \$domain) {
            // message is already translated
            \$translatedMessage = \$message;
        } else {
            if (isset(\$messageVars[\x27pluralCount\x27]) && empty(\$messageVars[\x27%count%\x27])) {
                \$messageVars[\x27%count%\x27] = \$messageVars[\x27pluralCount\x27];
            }

            \$translatedMessage = \$this->translator->trans(\$message, \$messageVars, \$domain);
        }

        \$session = \$this->requestStack->getSession();
        if (\$session instanceof Session) {
            \$session->getFlashBag()->add(\$level, \$translatedMessage);
        }

        if (!defined(\x27MAUTIC_INSTALLER\x27) && \$addNotification) {
            \$iconClass = match (\$level) {
                self::LEVEL_WARNING => \x27text-warning ri-alert-line\x27,
                self::LEVEL_ERROR   => \x27text-danger ri-error-warning-line\x27,
                self::LEVEL_SUCCESS => \x27text-success ri-check-line\x27,
                default             => \x27ri-information-2-line\x27,
            };

            // If the user has not interacted with the browser for the last 30 seconds, consider the message unread
            \$lastActive = \$this->requestStack->getCurrentRequest()->get(\x27mauticUserLastActive\x27, 0);
            \$isRead     = \$lastActive > 30 ? 0 : 1;

            \$this->notificationModel->addNotification(\$message, \$level, \$isRead, null, \$iconClass);
        }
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
        return "@bundles/CoreBundle/Service/FlashBag.php";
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
        return new Source("", "@bundles/CoreBundle/Service/FlashBag.php", "/var/www/html/mautic/app/bundles/CoreBundle/Service/FlashBag.php");
    }
}
