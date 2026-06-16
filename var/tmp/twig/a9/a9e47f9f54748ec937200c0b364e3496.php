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

/* @bundles/NotificationBundle/Controller/AppCallbackController.php */
class __TwigTemplate_bcd4a40cafbf1be3919ea325e2e52bc3 extends Template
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

namespace Mautic\\NotificationBundle\\Controller;

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\CoreBundle\\Controller\\CommonController;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\NotificationBundle\\Entity\\Notification;
use Mautic\\NotificationBundle\\Model\\NotificationModel;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\Request;

class AppCallbackController extends CommonController
{
    public function indexAction(Request \$request, EntityManagerInterface \$em): JsonResponse
    {
        \$requestBody = json_decode(\$request->getContent(), true);
        \$contactRepo = \$em->getRepository(Lead::class);

        \$matchData   = [
            \x27email\x27 => \$requestBody[\x27email\x27],
        ];

        /** @var Lead \$contact */
        \$contact = \$contactRepo->findOneBy(\$matchData);

        if (null === \$contact) {
            \$contact = new Lead();
            \$contact->setEmail(\$requestBody[\x27email\x27]);
            \$contact->setLastActive(new \\DateTime());
        }

        \$pushIdCreated = false;

        if (array_key_exists(\x27push_id\x27, \$requestBody) && !empty(trim(\$requestBody[\x27push_id\x27]))) {
            \$pushIdCreated = true;
            \$contact->addPushIDEntry(\$requestBody[\x27push_id\x27], \$requestBody[\x27enabled\x27], true);
            \$contactRepo->saveEntity(\$contact);
        }

        \$statCreated = false;

        if (array_key_exists(\x27stat\x27, \$requestBody)) {
            \$stat             = \$requestBody[\x27stat\x27];
            \$notificationRepo = \$em->getRepository(Notification::class);

            \$notification     = \$notificationRepo->getEntity(\$stat[\x27notification_id\x27]);

            if (null !== \$notification) {
                \$statCreated       = true;
                \$notificationModel = \$this->getModel(\x27notification\x27);
                \\assert(\$notificationModel instanceof NotificationModel);
                \$notificationModel->createStatEntry(\$notification, \$contact, \$stat[\x27source\x27], \$stat[\x27source_id\x27]);
            }
        }

        return new JsonResponse([
            \x27contact_id\x27       => \$contact->getId(),
            \x27stat_recorded\x27    => \$statCreated,
            \x27push_id_recorded\x27 => \$pushIdCreated ?: \x27existing\x27,
        ]);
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
        return "@bundles/NotificationBundle/Controller/AppCallbackController.php";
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
        return new Source("", "@bundles/NotificationBundle/Controller/AppCallbackController.php", "/var/www/html/mautic/app/bundles/NotificationBundle/Controller/AppCallbackController.php");
    }
}
