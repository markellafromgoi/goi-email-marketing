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

/* @bundles/ApiBundle/Controller/CommonApiController.php */
class __TwigTemplate_d8629f7eb1d0dc698d5fec7d115b1ef3 extends Template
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

namespace Mautic\\ApiBundle\\Controller;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\ApiBundle\\ApiEvents;
use Mautic\\ApiBundle\\Event\\ApiEntityEvent;
use Mautic\\ApiBundle\\Helper\\EntityResultHelper;
use Mautic\\ApiBundle\\Model\\ApiLockAwareInterface;
use Mautic\\CategoryBundle\\Entity\\Category;
use Mautic\\CoreBundle\\Exception\\DeleteEntityDependencyException;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\AppVersion;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\Routing\\RouterInterface;

/**
 * @template E of object
 *
 * @extends FetchCommonApiController<E>
 */
class CommonApiController extends FetchCommonApiController
{
    /**
     * @var array
     */
    protected \$dataInputMasks = [];

    /**
     * Model object for processing the entity.
     *
     * @var FormModel<E>|null
     */
    protected \$model;

    /**
     * @var array
     */
    protected \$routeParams = [];

    /**
     * @var array
     */
    protected \$entityRequestParameters = [];

    public function __construct(
        CorePermissions \$security,
        Translator \$translator,
        EntityResultHelper \$entityResultHelper,
        protected RouterInterface \$router,
        protected FormFactoryInterface \$formFactory,
        AppVersion \$appVersion,
        RequestStack \$requestStack,
        ManagerRegistry \$doctrine,
        ModelFactory \$modelFactory,
        EventDispatcherInterface \$dispatcher,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        parent::__construct(\$security, \$translator, \$entityResultHelper, \$appVersion, \$requestStack, \$doctrine, \$modelFactory, \$dispatcher, \$coreParametersHelper);
    }

    /**
     * Delete a batch of entities.
     *
     * @return array|Response
     */
    public function deleteEntitiesAction(Request \$request)
    {
        \$parameters = \$request->query->all();

        \$valid = \$this->validateBatchPayload(\$parameters);
        if (\$valid instanceof Response) {
            return \$valid;
        }

        \$errors            = [];
        \$entities          = \$this->getBatchEntities(\$parameters, \$errors, true);
        \$this->inBatchMode = true;

        // Generate the view before deleting so that the IDs are still populated before Doctrine removes them
        \$payload = [\$this->entityNameMulti => \$entities];
        \$view    = \$this->view(\$payload, Response::HTTP_OK);
        \$this->setSerializationContext(\$view);
        \$response = \$this->handleView(\$view);

        foreach (\$entities as \$key => \$entity) {
            if (null === \$entity || !\$entity->getId()) {
                \$this->setBatchError(\$key, \x27mautic.core.error.notfound\x27, Response::HTTP_NOT_FOUND, \$errors, \$entities, \$entity);
                continue;
            }

            if (!\$this->checkEntityAccess(\$entity, \x27delete\x27)) {
                \$this->setBatchError(\$key, \x27mautic.core.error.accessdenied\x27, Response::HTTP_FORBIDDEN, \$errors, \$entities, \$entity);
                continue;
            }

            try {
                \$this->model->deleteEntity(\$entity);
            } catch (DeleteEntityDependencyException \$e) {
                \$msg = \$this->translator->trans(\x27mautic.api.dependent.entity.delete.error\x27,
                    [\x27%id%\x27   => \$entity->getId()], \x27validators\x27);
                \$this->setBatchError(\$key, \$msg, \$e->getCode(), \$errors, \$entities, \$entity);
                continue;
            }

            \$this->doctrine->getManager()->detach(\$entity);
        }

        if (!empty(\$errors)) {
            \$content           = json_decode(\$response->getContent(), true);
            \$content[\x27errors\x27] = \$errors;
            \$response->setContent(json_encode(\$content));
        }

        return \$response;
    }

    /**
     * Deletes an entity.
     *
     * @param int \$id Entity ID
     *
     * @return Response
     */
    public function deleteEntityAction(\$id)
    {
        \$entity = \$this->model->getEntity(\$id);

        if (null === \$entity) {
            return \$this->notFound();
        }

        if (!\$this->checkEntityAccess(\$entity, \x27delete\x27)) {
            return \$this->accessDenied();
        }

        try {
            \$this->model->deleteEntity(\$entity);
        } catch (DeleteEntityDependencyException \$e) {
            \$msg = \$this->translator->trans(\x27mautic.api.dependent.entity.delete.error\x27,
                [\x27%id%\x27   => \$entity->getId()], \x27validators\x27);

            return \$this->returnError(\$msg, \$e->getCode());
        }
        \$this->preSerializeEntity(\$entity);
        \$view = \$this->view([\$this->entityNameOne => \$entity], Response::HTTP_OK);
        \$this->setSerializationContext(\$view);

        return \$this->handleView(\$view);
    }

    /**
     * Edit a batch of entities.
     *
     * @return array|Response
     */
    public function editEntitiesAction(Request \$request)
    {
        \$parameters = \$request->request->all();

        \$valid = \$this->validateBatchPayload(\$parameters);
        if (\$valid instanceof Response) {
            return \$valid;
        }

        \$errors      = [];
        \$statusCodes = [];
        \$entities    = \$this->getBatchEntities(\$parameters, \$errors);

        foreach (\$parameters as \$key => \$params) {
            \$method = \$request->getMethod();
            \$entity = \$entities[\$key] ?? null;

            \$statusCode = Response::HTTP_OK;
            if (null === \$entity || !\$entity->getId()) {
                if (\x27PATCH\x27 === \$method) {
                    // PATCH requires that an entity exists
                    \$this->setBatchError(\$key, \x27mautic.core.error.notfound\x27, Response::HTTP_NOT_FOUND, \$errors, \$entities, \$entity);
                    \$statusCodes[\$key] = Response::HTTP_NOT_FOUND;
                    continue;
                }

                // PUT can create a new entity if it doesn\x27t exist
                \$entity = \$this->model->getEntity();
                if (!\$this->checkEntityAccess(\$entity, \x27create\x27)) {
                    \$this->setBatchError(\$key, \x27mautic.core.error.accessdenied\x27, Response::HTTP_FORBIDDEN, \$errors, \$entities, \$entity);
                    \$statusCodes[\$key] = Response::HTTP_FORBIDDEN;
                    continue;
                }

                \$statusCode = Response::HTTP_CREATED;
            }

            if (!\$this->checkEntityAccess(\$entity, \x27edit\x27)) {
                \$this->setBatchError(\$key, \x27mautic.core.error.accessdenied\x27, Response::HTTP_FORBIDDEN, \$errors, \$entities, \$entity);
                \$statusCodes[\$key] = Response::HTTP_FORBIDDEN;
                continue;
            }

            \$this->processBatchForm(\$request, \$key, \$entity, \$params, \$method, \$errors, \$entities);

            if (isset(\$errors[\$key])) {
                \$statusCodes[\$key] = \$errors[\$key][\x27code\x27];
            } else {
                \$statusCodes[\$key] = \$statusCode;
            }
        }

        \$payload = [
            \$this->entityNameMulti => \$entities,
            \x27statusCodes\x27          => \$statusCodes,
        ];

        if (!empty(\$errors)) {
            \$payload[\x27errors\x27] = \$errors;
        }

        \$view = \$this->view(\$payload, Response::HTTP_OK);
        \$this->setSerializationContext(\$view);

        return \$this->handleView(\$view);
    }

    /**
     * Edits an existing entity or creates one on PUT if it doesn\x27t exist.
     *
     * @param int \$id Entity ID
     *
     * @return Response
     */
    public function editEntityAction(Request \$request, \$id)
    {
        \$entity     = \$this->model->getEntity(\$id);
        \$parameters = \$request->request->all();
        \$method     = \$request->getMethod();

        if (null === \$entity || !\$entity->getId()) {
            if (\x27PATCH\x27 === \$method) {
                // PATCH requires that an entity exists
                return \$this->notFound();
            }

            // PUT can create a new entity if it doesn\x27t exist
            \$entity = \$this->model->getEntity();
            if (!\$this->checkEntityAccess(\$entity, \x27create\x27)) {
                return \$this->accessDenied();
            }
        }

        if (!\$this->checkEntityAccess(\$entity, \x27edit\x27)) {
            return \$this->accessDenied();
        }

        return \$this->processForm(\$request, \$entity, \$parameters, \$method);
    }

    /**
     * Create a batch of new entities.
     *
     * @return array|Response
     */
    public function newEntitiesAction(Request \$request)
    {
        \$entity = \$this->model->getEntity();

        if (!\$this->checkEntityAccess(\$entity, \x27create\x27)) {
            return \$this->accessDenied();
        }

        \$parameters = \$request->request->all();

        \$valid = \$this->validateBatchPayload(\$parameters);
        if (\$valid instanceof Response) {
            return \$valid;
        }

        \$this->inBatchMode = true;
        \$entities          = [];
        \$errors            = [];
        \$statusCodes       = [];
        foreach (\$parameters as \$key => \$params) {
            // Can be new or an existing on based on params
            \$entity       = \$this->getNewEntity(\$params);
            \$entityExists = false;
            \$method       = \x27POST\x27;
            if (\$entity->getId()) {
                \$entityExists = true;
                \$method       = \x27PATCH\x27;
                if (!\$this->checkEntityAccess(\$entity, \x27edit\x27)) {
                    \$this->setBatchError(\$key, \x27mautic.core.error.accessdenied\x27, Response::HTTP_FORBIDDEN, \$errors, \$entities, \$entity);
                    \$statusCodes[\$key] = Response::HTTP_FORBIDDEN;
                    continue;
                }
            }
            \$this->processBatchForm(\$request, \$key, \$entity, \$params, \$method, \$errors, \$entities);

            if (isset(\$errors[\$key])) {
                \$statusCodes[\$key] = \$errors[\$key][\x27code\x27];
            } elseif (\$entityExists) {
                \$statusCodes[\$key] = Response::HTTP_OK;
            } else {
                \$statusCodes[\$key] = Response::HTTP_CREATED;
            }
        }

        \$payload = [
            \$this->entityNameMulti => \$entities,
            \x27statusCodes\x27          => \$statusCodes,
        ];

        if (!empty(\$errors)) {
            \$payload[\x27errors\x27] = \$errors;
        }

        \$view = \$this->view(\$payload, Response::HTTP_CREATED);
        \$this->setSerializationContext(\$view);

        return \$this->handleView(\$view);
    }

    /**
     * Creates a new entity.
     *
     * @return Response
     */
    public function newEntityAction(Request \$request)
    {
        \$parameters = \$request->request->all();
        \$entity     = \$this->getNewEntity(\$parameters);

        if (!\$this->checkEntityAccess(\$entity, \x27create\x27)) {
            return \$this->accessDenied();
        }

        return \$this->processForm(\$request, \$entity, \$parameters, \x27POST\x27);
    }

    /**
     * @return FormInterface<mixed>
     */
    protected function createEntityForm(\$entity): FormInterface
    {
        return \$this->model->createForm(
            \$entity,
            \$this->formFactory,
            null,
            array_merge(
                [
                    \x27csrf_protection\x27    => false,
                    \x27allow_extra_fields\x27 => true,
                ],
                \$this->getEntityFormOptions()
            )
        );
    }

    /**
     * Gives child controllers opportunity to analyze and do whatever to an entity before populating the form.
     *
     * @param string \$action
     *
     * @return mixed
     */
    protected function prePopulateForm(&\$entity, \$parameters, \$action = \x27edit\x27)
    {
    }

    /**
     * Give the controller an opportunity to process the entity before persisting.
     *
     * @return mixed
     */
    protected function preSaveEntity(&\$entity, \$form, \$parameters, \$action = \x27edit\x27)
    {
    }

    /**
     * Convert posted parameters into what the form needs in order to successfully bind.
     *
     * @param mixed[] \$parameters
     * @param object  \$entity
     * @param string  \$action
     *
     * @return mixed
     */
    protected function prepareParametersForBinding(Request \$request, \$parameters, \$entity, \$action)
    {
        return \$parameters;
    }

    protected function processBatchForm(Request \$request, \$key, \$entity, \$params, \$method, &\$errors, &\$entities)
    {
        \$this->inBatchMode = true;
        \$formResponse      = \$this->processForm(\$request, \$entity, \$params, \$method);
        if (\$formResponse instanceof Response) {
            if (!\$formResponse instanceof RedirectResponse) {
                // Assume an error
                \$this->setBatchError(
                    \$key,
                    InputHelper::string(\$formResponse->getContent()),
                    \$formResponse->getStatusCode(),
                    \$errors,
                    \$entities,
                    \$entity
                );
            }
        } elseif (is_object(\$formResponse) && \$formResponse::class === \$entity::class) {
            // Success
            \$entities[\$key] = \$formResponse;
        } elseif (is_array(\$formResponse) && isset(\$formResponse[\x27code\x27], \$formResponse[\x27message\x27])) {
            // There was an error
            \$errors[\$key] = \$formResponse;
        }

        \$lastEntityIndex = -1;
        foreach (\$entities as \$index => \$moreEntities) {
            if (\$moreEntities !== \$entity) {
                continue;
            }

            \$lastEntityIndex = \$index;
        }

        if (-1 === \$lastEntityIndex || \$lastEntityIndex === \$key) {
            \$this->detachEntity(\$entity);
        }

        \$this->inBatchMode = false;
    }

    /**
     * Processes API Form.
     *
     * @param array<mixed>|null \$parameters
     * @param string            \$method
     *
     * @return mixed
     */
    protected function processForm(Request \$request, \$entity, \$parameters = null, \$method = \x27PUT\x27)
    {
        \$categoryId = null;

        if (null === \$parameters) {
            // get from request
            \$parameters = \$request->request->all();
        }

        // Store the original parameters from the request so that callbacks can have access to them as needed
        \$this->entityRequestParameters = \$parameters;

        // unset the ID in the parameters if set as this will cause the form to fail
        if (isset(\$parameters[\x27id\x27])) {
            unset(\$parameters[\x27id\x27]);
        }

        // is an entity being updated or created?
        if (\$entity->getId()) {
            \$statusCode = Response::HTTP_OK;
            \$action     = \x27edit\x27;
        } else {
            \$statusCode = Response::HTTP_CREATED;
            \$action     = \x27new\x27;

            // All the properties have to be defined in order for validation to work
            // Bug reported https://github.com/symfony/symfony/issues/19788
            \$defaultProperties = \$this->getEntityDefaultProperties(\$entity);
            \$parameters        = array_merge(\$defaultProperties, \$parameters);
        }

        if (\$this->model instanceof ApiLockAwareInterface
            && \$entity->getId()
            && \$this->model->isApiLocked(\$entity)
        ) {
            \$date = \$entity->getCheckedOut();

            // Use model name getter for entity display name
            \$nameGetter = \$this->model->getNameGetter();

            \$name = method_exists(\$entity, \$nameGetter)
                ? \$entity->{\$nameGetter}()
                : \x27\x27;

            return \$this->returnError(
                \$this->translator->trans(
                    \x27mautic.api.error.entity.locked\x27,
                    [
                        \x27%name%\x27 => \$name,
                        \x27%user%\x27 => \$entity->getCheckedOutByUser(),
                        \x27%date%\x27 => \$date->format(\$this->coreParametersHelper->get(\x27date_format_dateonly\x27)),
                        \x27%time%\x27 => \$date->format(\$this->coreParametersHelper->get(\x27date_format_timeonly\x27)),
                    ]
                ),
                Response::HTTP_CONFLICT,
                [
                    \x27checkedOutBy\x27     => \$entity->getCheckedOutByUser(),
                    \x27checkedOut\x27       => \$entity->getCheckedOut()->format(\x27Y-m-d H:i:s T\x27),
                ]
            );
        }

        // Check if user has access to publish
        if (
            (
                array_key_exists(\x27isPublished\x27, \$parameters)
                || array_key_exists(\x27publishUp\x27, \$parameters)
                || array_key_exists(\x27publishDown\x27, \$parameters)
            )
            && \$this->security->checkPermissionExists(\$this->permissionBase.\x27:publish\x27)) {
            if (\$this->security->checkPermissionExists(\$this->permissionBase.\x27:publishown\x27)) {
                if (!\$this->checkEntityAccess(\$entity, \x27publish\x27)) {
                    if (\x27new\x27 === \$action) {
                        \$parameters[\x27isPublished\x27] = 0;
                        unset(\$parameters[\x27publishUp\x27], \$parameters[\x27publishDown\x27]);
                    } else {
                        unset(\$parameters[\x27isPublished\x27], \$parameters[\x27publishUp\x27], \$parameters[\x27publishDown\x27]);
                    }
                }
            }
        }

        \$form         = \$this->createEntityForm(\$entity);
        \$submitParams = \$this->prepareParametersForBinding(\$request, \$parameters, \$entity, \$action);

        if (\$submitParams instanceof Response) {
            return \$submitParams;
        }

        // Remove category from the payload because it will cause form validation error.
        if (isset(\$submitParams[\x27category\x27])) {
            \$categoryId = (int) \$submitParams[\x27category\x27];
            unset(\$submitParams[\x27category\x27]);
        }

        \$this->prepareParametersFromRequest(\$form, \$submitParams, \$entity, \$this->dataInputMasks);

        \$form->submit(\$submitParams, \x27PATCH\x27 !== \$method);

        if (\$form->isSubmitted() && \$form->isValid()) {
            \$this->setCategory(\$entity, \$categoryId);
            \$preSaveError = \$this->preSaveEntity(\$entity, \$form, \$submitParams, \$action);

            if (\$preSaveError instanceof Response) {
                return \$preSaveError;
            }

            try {
                if (\$this->dispatcher->hasListeners(ApiEvents::API_ON_ENTITY_PRE_SAVE)) {
                    \$this->dispatcher->dispatch(new ApiEntityEvent(\$entity, \$this->entityRequestParameters, \$request), ApiEvents::API_ON_ENTITY_PRE_SAVE);
                }
            } catch (\\Exception \$e) {
                return \$this->returnError(\$e->getMessage(), \$e->getCode());
            }

            \$statusCode = \$this->saveEntity(\$entity, \$statusCode);

            \$headers = [];
            // return the newly created entities location if applicable
            if (in_array(\$statusCode, [Response::HTTP_CREATED, Response::HTTP_ACCEPTED])) {
                \$route = (null !== \$this->router->getRouteCollection()->get(\x27mautic_api_\x27.\$this->entityNameMulti.\x27_getone\x27))
                    ? \x27mautic_api_\x27.\$this->entityNameMulti.\x27_getone\x27 : \x27mautic_api_get\x27.\$this->entityNameOne;
                \$headers[\x27Location\x27] = \$this->generateUrl(
                    \$route,
                    array_merge([\x27id\x27 => \$entity->getId()], \$this->routeParams),
                    true
                );
            }

            try {
                if (\$this->dispatcher->hasListeners(ApiEvents::API_ON_ENTITY_POST_SAVE)) {
                    \$this->dispatcher->dispatch(new ApiEntityEvent(\$entity, \$this->entityRequestParameters, \$request), ApiEvents::API_ON_ENTITY_POST_SAVE);
                }
            } catch (\\Exception \$e) {
                return \$this->returnError(\$e->getMessage(), \$e->getCode());
            }

            \$this->preSerializeEntity(\$entity, \$action);

            if (\$this->inBatchMode) {
                return \$entity;
            }
            \$view = \$this->view([\$this->entityNameOne => \$entity], \$statusCode, \$headers);

            \$this->setSerializationContext(\$view);
        } else {
            \$formErrors     = \$this->getFormErrorMessages(\$form);
            \$formErrorCodes = \$this->getFormErrorCodes(\$form);
            \$msg            = \$this->getFormErrorMessage(\$formErrors);

            if (!\$msg) {
                \$msg = \$this->translator->trans(\x27mautic.core.error.badrequest\x27, [], \x27flashes\x27);
            }

            \$responseCode = in_array(Response::HTTP_UNPROCESSABLE_ENTITY, \$formErrorCodes) ? Response::HTTP_UNPROCESSABLE_ENTITY : Response::HTTP_BAD_REQUEST;

            return \$this->returnError(\$msg, \$responseCode, \$formErrors);
        }

        return \$this->handleView(\$view);
    }

    protected function saveEntity(\$entity, int \$statusCode): int
    {
        \$this->model->saveEntity(\$entity);

        return \$statusCode;
    }

    /**
     * @param object \$entity
     * @param int    \$categoryId
     *
     * @throws \\UnexpectedValueException
     */
    protected function setCategory(\$entity, \$categoryId)
    {
        if (!empty(\$categoryId) && method_exists(\$entity, \x27setCategory\x27)) {
            \$category = \$this->doctrine->getManager()->find(Category::class, \$categoryId);

            if (null === \$category) {
                throw new \\UnexpectedValueException(\"Category \$categoryId does not exist\");
            }

            \$entity->setCategory(\$category);
        }
    }

    /**
     * Entity not to be detached in case of Lead Batch API.
     */
    protected function detachEntity(object \$entity): void
    {
        \$this->doctrine->getManager()->detach(\$entity);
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
        return "@bundles/ApiBundle/Controller/CommonApiController.php";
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
        return new Source("", "@bundles/ApiBundle/Controller/CommonApiController.php", "/var/www/html/mautic/app/bundles/ApiBundle/Controller/CommonApiController.php");
    }
}
