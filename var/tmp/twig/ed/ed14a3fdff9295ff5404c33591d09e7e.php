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

/* @bundles/MessengerBundle/Controller/AjaxController.php */
class __TwigTemplate_fc77aff7f11ba59d7ce4e0b8ba44eb0a extends Template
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

namespace Mautic\\MessengerBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\AjaxController as CommonAjaxController;
use Mautic\\MessengerBundle\\Service\\TestMessageFactory;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Messenger\\MessageBusInterface;

class AjaxController extends CommonAjaxController
{
    public function sendTestMessageAction(
        Request \$request,
        MessageBusInterface \$bus,
        TestMessageFactory \$messageFactory,
    ): Response {
        try {
            \$message = \$messageFactory->crateMessageByDsnKey((string) \$request->request->get(\x27key\x27));
        } catch (\\InvalidArgumentException) {
            return \$this->notFound();
        }

        \$data = [
            \x27success\x27 => 1,
            \x27message\x27 => \$this->translator->trans(\x27mautic.core.success\x27),
        ];

        try {
            \$bus->dispatch(\$message);
        } catch (\\Throwable \$e) {
            \$data[\x27success\x27] = 0;
            \$data[\x27message\x27] = \$this->translator->trans(\x27mautic.messenger.config.dsn.test_message_failed\x27, [\x27%message%\x27 => \$e->getMessage()]);
        }

        return \$this->sendJsonResponse(\$data);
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
        return "@bundles/MessengerBundle/Controller/AjaxController.php";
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
        return new Source("", "@bundles/MessengerBundle/Controller/AjaxController.php", "/var/www/html/mautic/app/bundles/MessengerBundle/Controller/AjaxController.php");
    }
}
