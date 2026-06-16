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

/* @bundles/EmailBundle/Controller/Api/EmailApiController.php */
class __TwigTemplate_5ca754bd2047fcf5a32e62ebb23eaa05 extends Template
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

namespace Mautic\\EmailBundle\\Controller\\Api;

use Doctrine\\ORM\\EntityNotFoundException;
use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\ApiBundle\\Controller\\CommonApiController;
use Mautic\\ApiBundle\\Helper\\EntityResultHelper;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\AppVersion;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\RandomHelper\\RandomHelperInterface;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\EmailBundle\\Helper\\MailHelper;
use Mautic\\EmailBundle\\Model\\EmailModel;
use Mautic\\EmailBundle\\MonitoredEmail\\Processor\\Reply;
use Mautic\\LeadBundle\\Controller\\LeadAccessTrait;
use Mautic\\LeadBundle\\Entity\\Lead;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Routing\\RouterInterface;

/**
 * @extends CommonApiController<Email>
 */
class EmailApiController extends CommonApiController
{
    use LeadAccessTrait;

    /**
     * @var EmailModel|null
     */
    protected \$model;

    /**
     * @var array<string, mixed>
     */
    protected \$extraGetEntitiesArguments = [\x27ignoreListJoin\x27 => true];

    public function __construct(CorePermissions \$security, Translator \$translator, EntityResultHelper \$entityResultHelper, RouterInterface \$router, FormFactoryInterface \$formFactory, AppVersion \$appVersion, RequestStack \$requestStack, ManagerRegistry \$doctrine, ModelFactory \$modelFactory, EventDispatcherInterface \$dispatcher, CoreParametersHelper \$coreParametersHelper)
    {
        \$emailModel = \$modelFactory->getModel(\x27email\x27);
        \\assert(\$emailModel instanceof EmailModel);

        \$this->model            = \$emailModel;
        \$this->entityClass      = Email::class;
        \$this->entityNameOne    = \x27email\x27;
        \$this->entityNameMulti  = \x27emails\x27;
        \$this->serializerGroups = [
            \x27emailDetails\x27,
            \x27categoryList\x27,
            \x27publishDetails\x27,
            \x27assetList\x27,
            \x27formList\x27,
            \x27leadListList\x27,
        ];
        \$this->dataInputMasks   = [
            \x27customHtml\x27     => \x27html\x27,
            \x27dynamicContent\x27 => [
                \x27content\x27 => \x27html\x27,
                \x27filters\x27 => [
                    \x27content\x27 => \x27html\x27,
                ],
            ],
        ];

        parent::__construct(\$security, \$translator, \$entityResultHelper, \$router, \$formFactory, \$appVersion, \$requestStack, \$doctrine, \$modelFactory, \$dispatcher, \$coreParametersHelper);
    }

    /**
     * Obtains a list of emails.
     *
     * @return Response
     */
    public function getEntitiesAction(Request \$request, UserHelper \$userHelper)
    {
        // get parent level only
        \$this->listFilters[] = [
            \x27column\x27 => \x27e.variantParent\x27,
            \x27expr\x27   => \x27isNull\x27,
        ];

        return parent::getEntitiesAction(\$request, \$userHelper);
    }

    /**
     * Sends the email to it\x27s assigned lists.
     *
     * @param int \$id Email ID
     *
     * @return Response
     *
     * @throws \\Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException
     */
    public function sendAction(Request \$request, \$id)
    {
        \$entity = \$this->model->getEntity(\$id);

        if (null === \$entity || !\$entity->isPublished()) {
            return \$this->notFound();
        }

        if (!\$this->checkEntityAccess(\$entity)) {
            return \$this->accessDenied();
        }

        \$lists = \$request->request->all()[\x27lists\x27] ?? [];
        \$limit = \$request->request->get(\x27limit\x27, null);
        \$batch = \$request->request->get(\x27batch\x27, null);

        [\$count, \$failed] = \$this->model->sendEmailToLists(\$entity, \$lists, \$limit, \$batch);

        \$view = \$this->view(
            [
                \x27success\x27          => 1,
                \x27sentCount\x27        => \$count,
                \x27failedRecipients\x27 => \$failed,
            ],
            Response::HTTP_OK
        );

        return \$this->handleView(\$view);
    }

    /**
     * Sends the email to a specific lead.
     *
     * @param int \$id     Email ID
     * @param int \$leadId Lead ID
     *
     * @return Response
     *
     * @throws \\Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException
     */
    public function sendLeadAction(Request \$request, \$id, \$leadId)
    {
        \$entity = \$this->model->getEntity(\$id);

        if (!\$entity) {
            return \$this->notFound();
        }

        if (!\$this->checkEntityAccess(\$entity)) {
            return \$this->accessDenied();
        }

        /** @var Lead \$lead */
        \$lead = \$this->checkLeadAccess(\$leadId, \x27edit\x27);
        if (\$lead instanceof Response) {
            return \$lead;
        }

        \$post       = \$request->request->all();
        \$tokens     = (!empty(\$post[\x27tokens\x27])) ? \$post[\x27tokens\x27] : [];
        \$assetsIds  = (!empty(\$post[\x27assetAttachments\x27])) ? \$post[\x27assetAttachments\x27] : [];
        \$response   = [\x27success\x27 => false];

        \$cleanTokens = [];

        foreach (\$tokens as \$token => \$value) {
            \$value = InputHelper::html(\$value);
            if (!preg_match(\x27/^{.*?}\$/\x27, \$token)) {
                \$token = \x27{\x27.\$token.\x27}\x27;
            }

            \$cleanTokens[\$token] = \$value;
        }

        \$leadFields = array_merge([\x27id\x27 => \$leadId], \$lead->getProfileFields());
        // Set owner_id to support the \"Owner is mailer\" feature
        if (\$lead->getOwner()) {
            \$leadFields[\x27owner_id\x27] = \$lead->getOwner()->getId();
        }

        \$result = \$this->model->sendEmail(
            \$entity,
            \$leadFields,
            [
                \x27source\x27            => [\x27api\x27, 0],
                \x27tokens\x27            => \$cleanTokens,
                \x27assetAttachments\x27  => \$assetsIds,
                \x27return_errors\x27     => true,
                \x27ignoreDNC\x27         => true,
                \x27email_type\x27        => MailHelper::EMAIL_TYPE_TRANSACTIONAL,
            ]
        );

        if (is_bool(\$result)) {
            \$response[\x27success\x27] = \$result;
        } else {
            \$response[\x27failed\x27] = \$result;
        }

        \$view = \$this->view(\$response, Response::HTTP_OK);

        return \$this->handleView(\$view);
    }

    /**
     * @param string \$trackingHash
     *
     * @return Response
     */
    public function replyAction(Reply \$replyService, RandomHelperInterface \$randomHelper, \$trackingHash)
    {
        try {
            \$replyService->createReplyByHash(\$trackingHash, \"api-{\$randomHelper->generate()}\");
        } catch (EntityNotFoundException \$e) {
            return \$this->notFound(\$e->getMessage());
        }

        return \$this->handleView(
            \$this->view([\x27success\x27 => true], Response::HTTP_CREATED)
        );
    }

    protected function prepareParametersFromRequest(FormInterface \$form, array &\$params, ?object \$entity = null, array \$masks = [], array \$fields = []): void
    {
        if (isset(\$params[\x27publicPreview\x27]) && \$entity instanceof Email) {
            \$entity->setPublicPreview(InputHelper::boolean(\$params[\x27publicPreview\x27]) ?? false);
            unset(\$params[\x27publicPreview\x27]);
        }
        parent::prepareParametersFromRequest(\$form, \$params, \$entity, \$masks, \$fields);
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
        return "@bundles/EmailBundle/Controller/Api/EmailApiController.php";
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
        return new Source("", "@bundles/EmailBundle/Controller/Api/EmailApiController.php", "/var/www/html/mautic/app/bundles/EmailBundle/Controller/Api/EmailApiController.php");
    }
}
