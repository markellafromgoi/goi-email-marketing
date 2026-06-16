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

/* @bundles/UserBundle/Controller/Api/UserApiController.php */
class __TwigTemplate_1c5ceb9a280dc3f8b59f504df940ba5f extends Template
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

namespace Mautic\\UserBundle\\Controller\\Api;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\ApiBundle\\Controller\\CommonApiController;
use Mautic\\ApiBundle\\Helper\\EntityResultHelper;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\AppVersion;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\UserBundle\\Entity\\User;
use Mautic\\UserBundle\\Model\\UserModel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException;
use Symfony\\Component\\PasswordHasher\\Hasher\\UserPasswordHasherInterface;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Component\\Security\\Core\\Authentication\\Token\\Storage\\TokenStorageInterface;

/**
 * @extends CommonApiController<User>
 */
class UserApiController extends CommonApiController
{
    /**
     * @var UserModel|null
     */
    protected \$model;

    public function __construct(
        CorePermissions \$security,
        Translator \$translator,
        EntityResultHelper \$entityResultHelper,
        RouterInterface \$router,
        FormFactoryInterface \$formFactory,
        AppVersion \$appVersion,
        private UserPasswordHasherInterface \$hasher,
        RequestStack \$requestStack,
        ManagerRegistry \$doctrine,
        ModelFactory \$modelFactory,
        EventDispatcherInterface \$dispatcher,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        \$userModel     = \$modelFactory->getModel(\x27user.user\x27);
        \\assert(\$userModel instanceof UserModel);

        \$this->model            = \$userModel;
        \$this->entityClass      = User::class;
        \$this->entityNameOne    = \x27user\x27;
        \$this->entityNameMulti  = \x27users\x27;
        \$this->serializerGroups = [\x27userDetails\x27, \x27roleList\x27, \x27publishDetails\x27];
        \$this->dataInputMasks   = [\x27signature\x27 => \x27html\x27];

        parent::__construct(\$security, \$translator, \$entityResultHelper, \$router, \$formFactory, \$appVersion, \$requestStack, \$doctrine, \$modelFactory, \$dispatcher, \$coreParametersHelper);
    }

    /**
     * Obtains the logged in user\x27s data.
     *
     * @return Response
     *
     * @throws NotFoundHttpException
     */
    public function getSelfAction(TokenStorageInterface \$tokenStorage)
    {
        \$currentUser = \$tokenStorage->getToken()->getUser();
        \$view        = \$this->view(\$currentUser, Response::HTTP_OK);

        return \$this->handleView(\$view);
    }

    /**
     * Creates a new user.
     */
    public function newEntityAction(Request \$request)
    {
        \$entity = \$this->model->getEntity();

        if (!\$this->security->isGranted(\x27user:users:create\x27)) {
            return \$this->accessDenied();
        }

        \$parameters = \$request->request->all();

        if (isset(\$parameters[\x27plainPassword\x27][\x27password\x27])) {
            \$submittedPassword = \$parameters[\x27plainPassword\x27][\x27password\x27];
            \$entity->setPassword(\$this->model->checkNewPassword(\$entity, \$this->hasher, \$submittedPassword));
        }

        return \$this->processForm(\$request, \$entity, \$parameters, \x27POST\x27);
    }

    /**
     * Edits an existing user or creates a new one on PUT if not found.
     *
     * @param int \$id User ID
     *
     * @return Response
     *
     * @throws NotFoundHttpException
     */
    public function editEntityAction(Request \$request, \$id)
    {
        \$entity     = \$this->model->getEntity(\$id);
        \$parameters = \$request->request->all();
        \$method     = \$request->getMethod();

        if (!\$this->security->isGranted(\x27user:users:edit\x27)) {
            return \$this->accessDenied();
        }

        if (null === \$entity) {
            if (\x27PATCH\x27 === \$method
                || (\x27PUT\x27 === \$method && !\$this->security->isGranted(\x27user:users:create\x27))
            ) {
                // PATCH requires that an entity exists or must have create access for PUT
                return \$this->notFound();
            }
            \$entity = \$this->model->getEntity();
            if (isset(\$parameters[\x27plainPassword\x27][\x27password\x27])) {
                \$submittedPassword = \$parameters[\x27plainPassword\x27][\x27password\x27];
                \$entity->setPassword(\$this->model->checkNewPassword(\$entity, \$this->hasher, \$submittedPassword));
            }
        } else {
            // Changing passwords via API is forbidden
            if (!empty(\$parameters[\x27plainPassword\x27])) {
                unset(\$parameters[\x27plainPassword\x27]);
            }
            if (\x27PATCH\x27 == \$method) {
                // PATCH will accept a diff so just remove the entities

                // Changing username via API is forbidden
                if (!empty(\$parameters[\x27username\x27])) {
                    unset(\$parameters[\x27username\x27]);
                }
            } else {
                // PUT requires the entire entity so overwrite the username with the original
                \$parameters[\x27username\x27] = \$entity->getUsername();
                \$parameters[\x27role\x27]     = \$entity->getRole()->getId();
            }
        }

        return \$this->processForm(\$request, \$entity, \$parameters, \$method);
    }

    protected function preSaveEntity(&\$entity, \$form, \$parameters, \$action = \x27edit\x27)
    {
        switch (\$action) {
            case \x27new\x27:
                \$submittedPassword = null;
                if (isset(\$parameters[\x27plainPassword\x27])) {
                    if (is_array(\$parameters[\x27plainPassword\x27]) && isset(\$parameters[\x27plainPassword\x27][\x27password\x27])) {
                        \$submittedPassword = \$parameters[\x27plainPassword\x27][\x27password\x27];
                    } else {
                        \$submittedPassword = \$parameters[\x27plainPassword\x27];
                    }
                }

                \$entity->setPassword(\$this->model->checkNewPassword(\$entity, \$this->hasher, \$submittedPassword, true));
                break;
        }
    }

    /**
     * Verifies if a user has permission(s) to a action.
     *
     * @param int \$id User ID
     *
     * @return Response
     *
     * @throws \\Symfony\\Component\\HttpKernel\\Exception\\BadRequestHttpException
     * @throws NotFoundHttpException
     */
    public function isGrantedAction(Request \$request, \$id)
    {
        \$entity = \$this->model->getEntity(\$id);
        if (!\$entity instanceof \$this->entityClass) {
            return \$this->notFound();
        }

        \$permissions = \$request->request->all()[\x27permissions\x27] ?? [];

        if (empty(\$permissions)) {
            return \$this->badRequest(\x27mautic.api.call.permissionempty\x27);
        } elseif (!is_array(\$permissions)) {
            \$permissions = [\$permissions];
        }

        \$return = \$this->security->isGranted(\$permissions, \x27RETURN_ARRAY\x27, \$entity);
        \$view   = \$this->view(\$return, Response::HTTP_OK);

        return \$this->handleView(\$view);
    }

    /**
     * Obtains a list of roles for user edits.
     *
     * @return Response
     */
    public function getRolesAction(Request \$request)
    {
        if (!\$this->security->isGranted(
            [\x27user:users:create\x27, \x27user:users:edit\x27],
            \x27MATCH_ONE\x27
        )
        ) {
            return \$this->accessDenied();
        }

        \$filter = \$request->query->get(\x27filter\x27, null);
        \$limit  = (int) \$request->query->get(\x27limit\x27, null);
        \$roles  = \$this->model->getLookupResults(\x27role\x27, \$filter, \$limit);

        \$view    = \$this->view(\$roles, Response::HTTP_OK);
        \$context = \$view->getContext()->setGroups([\x27roleList\x27]);
        \$view->setContext(\$context);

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
        return "@bundles/UserBundle/Controller/Api/UserApiController.php";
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
        return new Source("", "@bundles/UserBundle/Controller/Api/UserApiController.php", "/var/www/html/mautic/app/bundles/UserBundle/Controller/Api/UserApiController.php");
    }
}
