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

/* @bundles/SmsBundle/Controller/Api/SmsApiController.php */
class __TwigTemplate_95189e45a561d2eee64d2acd1e801b4b extends Template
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

namespace Mautic\\SmsBundle\\Controller\\Api;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\ApiBundle\\Controller\\CommonApiController;
use Mautic\\ApiBundle\\Helper\\EntityResultHelper;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\AppVersion;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Controller\\LeadAccessTrait;
use Mautic\\SmsBundle\\Entity\\Sms;
use Mautic\\SmsBundle\\Model\\SmsModel;
use Mautic\\SmsBundle\\Sms\\TransportChain;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Routing\\RouterInterface;

/**
 * @extends CommonApiController<Sms>
 */
class SmsApiController extends CommonApiController
{
    use LeadAccessTrait;

    /**
     * @var SmsModel|null
     */
    protected \$model;

    public function __construct(CorePermissions \$security, Translator \$translator, EntityResultHelper \$entityResultHelper, RouterInterface \$router, FormFactoryInterface \$formFactory, AppVersion \$appVersion, RequestStack \$requestStack, ManagerRegistry \$doctrine, ModelFactory \$modelFactory, EventDispatcherInterface \$dispatcher, CoreParametersHelper \$coreParametersHelper)
    {
        \$smsModel = \$modelFactory->getModel(\x27sms\x27);
        \\assert(\$smsModel instanceof SmsModel);

        \$this->model           = \$smsModel;
        \$this->entityClass     = Sms::class;
        \$this->entityNameOne   = \x27sms\x27;
        \$this->entityNameMulti = \x27smses\x27;

        \$this->serializerGroups = [
            \x27smsDetails\x27,
            \x27categoryList\x27,
            \x27publishDetails\x27,
            \x27leadListList\x27,
        ];

        parent::__construct(\$security, \$translator, \$entityResultHelper, \$router, \$formFactory, \$appVersion, \$requestStack, \$doctrine, \$modelFactory, \$dispatcher, \$coreParametersHelper);
    }

    /**
     * @return JsonResponse|Response
     */
    public function sendAction(TransportChain \$transportChain, LoggerInterface \$mauticLogger, \$id, \$contactId)
    {
        if (!\$transportChain->getEnabledTransports()) {
            return new JsonResponse(json_encode([\x27error\x27 => [\x27message\x27 => \x27SMS transport is disabled.\x27, \x27code\x27 => Response::HTTP_EXPECTATION_FAILED]]));
        }

        \$message = \$this->model->getEntity((int) \$id);

        if (is_null(\$message)) {
            return \$this->notFound();
        }

        \$contact = \$this->checkLeadAccess(\$contactId, \x27edit\x27);

        if (\$contact instanceof Response) {
            return \$this->accessDenied();
        }

        \$mauticLogger->debug(\"Sending SMS #{\$id} to contact #{\$contactId}\", [\x27originator\x27 => \x27api\x27]);

        try {
            \$response = \$this->model->sendSms(\$message, \$contact, [\x27channel\x27 => \x27api\x27])[\$contact->getId()];
        } catch (\\Exception \$e) {
            \$mauticLogger->error(\$e->getMessage(), [\x27error\x27 => (array) \$e]);

            return new Response(\x27Interval server error\x27, Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        \$success = !empty(\$response[\x27sent\x27]);

        if (!\$success) {
            \$mauticLogger->error(\x27Failed to send SMS.\x27, [\x27error\x27 => \$response[\x27status\x27]]);
        }

        \$view = \$this->view(
            [
                \x27success\x27 => \$success,
                \x27status\x27  => \$this->translator->trans(\$response[\x27status\x27]),
                \x27result\x27  => \$response,
                \x27errors\x27  => \$success ? [] : [[\x27message\x27 => \$response[\x27status\x27]]],
            ],
            Response::HTTP_OK  //  200 - is legacy, we cannot change it yet
        );

        return \$this->handleView(\$view);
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
        return "@bundles/SmsBundle/Controller/Api/SmsApiController.php";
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
        return new Source("", "@bundles/SmsBundle/Controller/Api/SmsApiController.php", "/var/www/html/mautic/app/bundles/SmsBundle/Controller/Api/SmsApiController.php");
    }
}
