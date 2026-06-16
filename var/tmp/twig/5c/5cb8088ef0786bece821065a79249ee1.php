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

/* @bundles/CoreBundle/Controller/AbstractFormController.php */
class __TwigTemplate_27fc00c89f5972c43d9af797e74273e7 extends Template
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

namespace Mautic\\CoreBundle\\Controller;

use Symfony\\Component\\Form\\ClickableInterface;
use Symfony\\Component\\Form\\Form;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\HttpFoundation\\Request;

abstract class AbstractFormController extends CommonController
{
    protected ?string \$permissionBase = null;

    /**
     * @return mixed
     */
    public function unlockAction(Request \$request, \$objectId, \$objectModel)
    {
        \$model                = \$this->getModel(\$objectModel);
        \$entity               = \$model->getEntity(\$objectId);
        \$this->permissionBase = \$model->getPermissionBase();

        if (\$this->canEdit(\$entity)) {
            if (null !== \$entity && null !== \$entity->getCheckedOutBy()) {
                \$model->unlockEntity(\$entity);
            }

            \$currentUrl = \$request->getUri();
            \$returnUrl  = urldecode(\$request->get(\x27returnUrl\x27));

            if (!filter_var(\$returnUrl, FILTER_VALIDATE_URL)) {
                \$returnUrl = \$this->generateUrl(\x27mautic_dashboard_index\x27);
            } else {
                \$currentHost = parse_url(\$currentUrl, PHP_URL_HOST);
                \$returnHost  = parse_url(\$returnUrl, PHP_URL_HOST);

                if (\$currentHost !== \$returnHost) {
                    \$returnUrl = \$this->generateUrl(\x27mautic_dashboard_index\x27);
                }
            }

            \$this->addFlashMessage(
                \x27mautic.core.action.entity.unlocked\x27,
                [
                    \x27%name%\x27 => htmlspecialchars(urldecode(\$request->get(\x27name\x27)), ENT_QUOTES, \x27UTF-8\x27),
                ]
            );

            return \$this->redirect(\$returnUrl);
        }

        return \$this->accessDenied();
    }

    /**
     * Returns view to index with a locked out message.
     *
     * @param array  \$postActionVars
     * @param object \$entity
     * @param string \$model
     * @param bool   \$batch          Flag if a batch action is being performed
     *
     * @return \\Symfony\\Component\\HttpFoundation\\JsonResponse|RedirectResponse|array
     */
    protected function isLocked(\$postActionVars, \$entity, \$model, \$batch = false)
    {
        \$date                   = \$entity->getCheckedOut();
        \$postActionVars         = \$this->refererPostActionVars(\$postActionVars);
        \$returnUrl              = \$postActionVars[\x27returnUrl\x27] ?? null;
        \$override               = \x27\x27;

        \$modelClass             = \$this->getModel(\$model);
        \$nameFunction           = \$modelClass->getNameGetter();
        \$this->permissionBase   = \$modelClass->getPermissionBase();

        if (\$this->canEdit(\$entity)) {
            \$override = \$this->translator->trans(
                \x27mautic.core.override.lock\x27,
                [
                    \x27%url%\x27 => \$this->generateUrl(
                        \x27mautic_core_form_action\x27,
                        [
                            \x27objectAction\x27 => \x27unlock\x27,
                            \x27objectModel\x27  => \$model,
                            \x27objectId\x27     => \$entity->getId(),
                            \x27returnUrl\x27    => \$returnUrl,
                            \x27name\x27         => urlencode(\$entity->\$nameFunction()),
                        ]
                    ),
                ]
            );
        }

        \$flash = [
            \x27type\x27    => \x27error\x27,
            \x27msg\x27     => \x27mautic.core.error.locked\x27,
            \x27msgVars\x27 => [
                \x27%name%\x27       => \$entity->\$nameFunction(),
                \x27%user%\x27       => \$entity->getCheckedOutByUser(),
                \x27%contactUrl%\x27 => \$this->generateUrl(
                    \x27mautic_user_action\x27,
                    [
                        \x27objectAction\x27 => \x27contact\x27,
                        \x27objectId\x27     => \$entity->getCheckedOutBy(),
                        \x27entity\x27       => \$model,
                        \x27id\x27           => \$entity->getId(),
                        \x27subject\x27      => \x27locked\x27,
                        \x27returnUrl\x27    => \$returnUrl,
                    ]
                ),
                \x27%date%\x27     => \$date->format(\$this->coreParametersHelper->get(\x27date_format_dateonly\x27)),
                \x27%time%\x27     => \$date->format(\$this->coreParametersHelper->get(\x27date_format_timeonly\x27)),
                \x27%datetime%\x27 => \$date->format(\$this->coreParametersHelper->get(\x27date_format_full\x27)),
                \x27%override%\x27 => \$override,
            ],
        ];

        if (\$batch) {
            return \$flash;
        }

        return \$this->postActionRedirect(
            array_merge(
                \$postActionVars,
                [
                    \x27flashes\x27 => [\$flash],
                ]
            )
        );
    }

    /**
     * Checks to see if the form was cancelled.
     */
    protected function isFormCancelled(FormInterface \$form): bool
    {
        \$request = \$this->getCurrentRequest();
        if (null === \$request) {
            throw new \\RuntimeException(\x27Request is required.\x27);
        }

        \$formData = \$request->request->all()[\$form->getName()] ?? [];

        return is_array(\$formData) && array_key_exists(\x27buttons\x27, \$formData) && array_key_exists(\x27cancel\x27, \$formData[\x27buttons\x27]);
    }

    /**
     * Checks to see if the form was applied or saved.
     */
    protected function isFormApplied(FormInterface \$form): bool
    {
        \$request = \$this->getCurrentRequest();
        if (null === \$request) {
            throw new \\RuntimeException(\x27Request is required.\x27);
        }

        \$formData = \$request->request->all()[\$form->getName()] ?? [];

        return array_key_exists(\x27buttons\x27, \$formData) && array_key_exists(\x27apply\x27, \$formData[\x27buttons\x27]);
    }

    /**
     * Binds form data, checks validity, and determines cancel request.
     */
    protected function isFormValid(FormInterface \$form): bool
    {
        \$request = \$this->getCurrentRequest();
        if (null === \$request) {
            throw new \\RuntimeException(\x27Request is required.\x27);
        }

        // bind request to the form
        \$form->handleRequest(\$request);

        return \$form->isSubmitted() && \$form->isValid();
    }

    /**
     * Decide if current user can edit or can edit specific entity if entity is provided
     * For BC, if permissionBase property is not set, it allow to edit only to administrators.
     *
     * @param object \$entity
     *
     * @return bool
     */
    protected function canEdit(\$entity = null)
    {
        if (\$this->permissionBase) {
            \$permissionBase = \$this->permissionBase;
        } else {
            \$permissionBase = \$this->getPermissionBase();
        }

        if (\$permissionBase) {
            if (\$entity && \$this->security->checkPermissionExists(\$permissionBase.\x27:editown\x27)) {
                return \$this->security->hasEntityAccess(
                    \$permissionBase.\x27:editown\x27,
                    \$permissionBase.\x27:editother\x27,
                    \$entity->getCreatedBy()
                );
            } elseif (\$this->security->checkPermissionExists(\$permissionBase.\x27:edit\x27)) {
                return \$this->security->isGranted(
                    \$permissionBase.\x27:edit\x27
                );
            }
        }

        return \$this->user->isAdmin();
    }

    protected function copyErrorsRecursively(FormInterface \$copyFrom, FormInterface \$copyTo)
    {
        foreach (\$copyFrom->getErrors() as \$error) {
            \$copyTo->addError(\$error);
        }

        foreach (\$copyFrom->all() as \$key => \$child) {
            if (\$child instanceof Form && \$copyTo->has(\$key)) {
                \$childTo = \$copyTo->get(\$key);
                \$this->copyErrorsRecursively(\$child, \$childTo);
            }
        }
    }

    /**
     * generate \$postActionVars with respect to available referer.
     *
     * @return array \$postActionVars
     */
    protected function refererPostActionVars(\$vars)
    {
        \$request = \$this->getCurrentRequest();
        if (null === \$request) {
            throw new \\RuntimeException(\x27Request is required.\x27);
        }

        if (empty(\$request->server->get(\x27HTTP_REFERER\x27))) {
            return \$vars;
        }

        \$returnUrl         = !empty(\$request->server->get(\x27HTTP_REFERER\x27)) ? \$request->server->get(\x27HTTP_REFERER\x27) : \x27\x27;
        \$vars[\x27returnUrl\x27] = \$returnUrl;

        \$urlMatcher  = explode(\x27/s/\x27, \$returnUrl);
        \$actionRoute = \$this->container->get(\x27router\x27)->match(\x27/s/\x27.\$urlMatcher[1]);
        \$objAction   = \$actionRoute[\x27objectAction\x27] ?? \x27index\x27;
        \$routeCtrlr  = explode(\x27\\\\\x27, \$actionRoute[\x27_controller\x27]);

        \$defaultContentTemplate  = \$routeCtrlr[0].\$routeCtrlr[1].\x27:\x27.ucfirst(str_replace(\x27Bundle\x27, \x27\x27, \$routeCtrlr[1])).\x27:\x27.\$objAction;
        \$vars[\x27contentTemplate\x27] ??= \$defaultContentTemplate;

        \$vars[\x27passthroughVars\x27][\x27activeLink\x27] = \x27#\x27.str_replace(\x27_action\x27, \x27_\x27.\$objAction, \$actionRoute[\x27_route\x27]);

        if (isset(\$actionRoute[\x27objectId\x27]) && \$actionRoute[\x27objectId\x27] > 0) {
            \$vars[\x27viewParameters\x27][\x27objectId\x27] = \$actionRoute[\x27objectId\x27];
        }

        return \$vars;
    }

    protected function getFormButton(FormInterface \$form, array \$elements): ClickableInterface
    {
        foreach (\$elements as \$element) {
            \$form = \$form->get(\$element);
        }

        \\assert(\$form instanceof ClickableInterface);

        return \$form;
    }

    protected function isButtonClicked(FormInterface \$form, string \$name): bool
    {
        return \$form->get(\x27buttons\x27)->has(\$name) && \$this->getFormButton(\$form, [\x27buttons\x27, \$name])->isClicked();
    }

    /**
     * @param string[] \$names
     */
    protected function isAnyOfButtonsClicked(FormInterface \$form, array \$names): bool
    {
        foreach (\$names as \$name) {
            if (\$this->isButtonClicked(\$form, \$name)) {
                return true;
            }
        }

        return false;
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
        return "@bundles/CoreBundle/Controller/AbstractFormController.php";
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
        return new Source("", "@bundles/CoreBundle/Controller/AbstractFormController.php", "/var/www/html/mautic/app/bundles/CoreBundle/Controller/AbstractFormController.php");
    }
}
