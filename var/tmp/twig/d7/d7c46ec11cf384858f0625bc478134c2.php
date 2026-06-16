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

/* @bundles/FormBundle/Controller/PublicController.php */
class __TwigTemplate_5d78fc71b6bd0aee82c5275e6b346230 extends Template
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

namespace Mautic\\FormBundle\\Controller;

use Mautic\\CoreBundle\\Controller\\FormController as CommonFormController;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\ThemeHelper;
use Mautic\\CoreBundle\\Twig\\Helper\\AnalyticsHelper;
use Mautic\\CoreBundle\\Twig\\Helper\\AssetsHelper;
use Mautic\\CoreBundle\\Twig\\Helper\\DateHelper;
use Mautic\\FormBundle\\Event\\SubmissionEvent;
use Mautic\\FormBundle\\Model\\FieldModel;
use Mautic\\FormBundle\\Model\\FormModel;
use Mautic\\FormBundle\\Model\\SubmissionModel;
use Mautic\\LeadBundle\\Helper\\TokenHelper;
use Mautic\\LeadBundle\\Model\\CompanyModel;
use Mautic\\PageBundle\\Helper\\TokenHelper as PageTokenHelper;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class PublicController extends CommonFormController
{
    private array \$tokens = [];

    /**
     * @return RedirectResponse|Response
     */
    public function submitAction(Request \$request, DateHelper \$dateTemplateHelper, PageTokenHelper \$pageTokenHelper)
    {
        if (\x27POST\x27 !== \$request->getMethod()) {
            return \$this->accessDenied();
        }
        \$isAjax        = \$request->query->get(\x27ajax\x27);
        \$form          = null;
        \$post          = \$request->request->all()[\x27mauticform\x27] ?? [];
        \$messengerMode = (!empty(\$post[\x27messenger\x27]));
        \$server        = \$request->server->all();
        \$return        = \$post[\x27return\x27] ?? false;

        if (empty(\$return)) {
            // try to get it from the HTTP_REFERER
            \$return = \$server[\x27HTTP_REFERER\x27] ?? false;
        }

        if (!empty(\$return)) {
            // remove mauticError and mauticMessage from the referer so it doesn\x27t get sent back
            \$return = InputHelper::url(\$return, null, null, null, [\x27mauticError\x27, \x27mauticMessage\x27], true);
            \$query  = (!str_contains(\$return, \x27?\x27)) ? \x27?\x27 : \x27&\x27;
        }

        \$translator = \$this->translator;

        // check to ensure there is a formId
        if (!isset(\$post[\x27formId\x27])) {
            \$error = \$translator->trans(\x27mautic.form.submit.error.unavailable\x27, [], \x27flashes\x27);
        } else {
            \$formModel = \$this->getModel(\x27form.form\x27);
            \$form      = \$formModel->getEntity(\$post[\x27formId\x27]);

            // check to see that the form was found
            if (null === \$form) {
                \$error = \$translator->trans(\x27mautic.form.submit.error.unavailable\x27, [], \x27flashes\x27);
            } else {
                // get what to do immediately after successful post
                \$postAction         = \$form->getPostAction();
                \$postActionProperty = \$form->getPostActionProperty();

                // check to ensure the form is published
                \$status             = \$form->getPublishStatus();
                if (\x27pending\x27 == \$status) {
                    \$error = \$translator->trans(
                        \x27mautic.form.submit.error.pending\x27,
                        [
                            \x27%date%\x27 => \$dateTemplateHelper->toFull(\$form->getPublishUp()),
                        ],
                        \x27flashes\x27
                    );
                } elseif (\x27expired\x27 == \$status) {
                    \$error = \$translator->trans(
                        \x27mautic.form.submit.error.expired\x27,
                        [
                            \x27%date%\x27 => \$dateTemplateHelper->toFull(\$form->getPublishDown()),
                        ],
                        \x27flashes\x27
                    );
                } elseif (\x27published\x27 != \$status) {
                    \$error = \$translator->trans(\x27mautic.form.submit.error.unavailable\x27, [], \x27flashes\x27);
                } else {
                    \$formSubmissionModel = \$this->getModel(\x27form.submission\x27);
                    \\assert(\$formSubmissionModel instanceof SubmissionModel);
                    \$result = \$formSubmissionModel->saveSubmission(\$post, \$server, \$form, \$request, true);
                    if (!empty(\$result[\x27errors\x27])) {
                        if (\$messengerMode || \$isAjax) {
                            \$error = \$result[\x27errors\x27];
                        } else {
                            \$error = (\$result[\x27errors\x27]) ?
                                \$this->translator->trans(\x27mautic.form.submission.errors\x27).\x27<br /><ol><li>\x27.
                                implode(\x27</li><li>\x27, \$result[\x27errors\x27]).\x27</li></ol>\x27 : false;
                        }
                    } elseif (!empty(\$result[\x27callback\x27])) {
                        /** @var SubmissionEvent \$submissionEvent */
                        \$submissionEvent   = \$result[\x27callback\x27];
                        \$callbackResponses = \$submissionEvent->getPostSubmitCallbackResponse();
                        // These submit actions have requested a callback after all is said and done
                        \$callbacksRequested = \$submissionEvent->getPostSubmitCallback();
                        foreach (\$callbacksRequested as \$key => \$callbackRequested) {
                            \$callbackRequested[\x27messengerMode\x27] = \$messengerMode;
                            \$callbackRequested[\x27ajaxMode\x27]      = \$isAjax;

                            if (isset(\$callbackRequested[\x27eventName\x27])) {
                                \$submissionEvent->setPostSubmitCallback(\$key, \$callbackRequested);
                                \$submissionEvent->setContext(\$key);

                                \$this->dispatcher->dispatch(\$submissionEvent, \$callbackRequested[\x27eventName\x27]);
                            }

                            if (\$submissionEvent->isPropagationStopped() && \$submissionEvent->hasPostSubmitResponse()) {
                                if (\$messengerMode) {
                                    \$callbackResponses[\$key] = \$submissionEvent->getPostSubmitResponse();
                                } else {
                                    return \$submissionEvent->getPostSubmitResponse();
                                }
                            }
                        }
                    } elseif (isset(\$result[\x27submission\x27])) {
                        /** @var SubmissionEvent \$submissionEvent */
                        \$submissionEvent = \$result[\x27submission\x27];
                    }
                }
            }
        }

        if (isset(\$submissionEvent) && !empty(\$postActionProperty)) {
            // Replace post action property with tokens to support custom redirects, etc
            \$postActionProperty = \$this->replacePostSubmitTokens(\$postActionProperty, \$submissionEvent, \$pageTokenHelper);
        }

        if (\$messengerMode || \$isAjax) {
            // Return the call via postMessage API
            \$data = [\x27success\x27 => 1];
            if (!empty(\$error)) {
                if (is_array(\$error)) {
                    \$data[\x27validationErrors\x27] = \$error;
                } else {
                    \$data[\x27errorMessage\x27] = \$error;
                }
                \$data[\x27success\x27] = 0;
            } else {
                // Include results in ajax response for JS callback use
                if (isset(\$submissionEvent)) {
                    \$data[\x27results\x27] = \$submissionEvent->getResults();
                }

                switch (\$postAction) {
                    case \x27redirect\x27:
                        \$data[\x27redirect\x27] = \$postActionProperty;
                        break;
                    case \x27hideform\x27:
                        \$data[\x27hideform\x27] = true;
                        // no break
                    default:
                        if (!empty(\$postActionProperty)) {
                            \$data[\x27successMessage\x27] = [\$postActionProperty];
                        }
                        break;
                }

                if (!empty(\$callbackResponses)) {
                    foreach (\$callbackResponses as \$response) {
                        // Convert the responses to something useful for a JS response
                        if (\$response instanceof RedirectResponse && !isset(\$data[\x27redirect\x27])) {
                            \$data[\x27redirect\x27] = \$response->getTargetUrl();
                        } elseif (\$response instanceof Response) {
                            if (!isset(\$data[\x27successMessage\x27])) {
                                \$data[\x27successMessage\x27] = [];
                            }
                            \$data[\x27successMessage\x27][] = \$response->getContent();
                        } elseif (is_array(\$response)) {
                            \$data = array_merge(\$data, \$response);
                        } elseif (is_string(\$response)) {
                            if (!isset(\$data[\x27successMessage\x27])) {
                                \$data[\x27successMessage\x27] = [];
                            }
                            \$data[\x27successMessage\x27][] = \$response;
                        } // ignore anything else
                    }
                }

                // Combine all messages into one
                if (isset(\$data[\x27successMessage\x27])) {
                    \$data[\x27successMessage\x27] = implode(\x27<br /><br />\x27, \$data[\x27successMessage\x27]);
                }
            }

            if (isset(\$post[\x27formName\x27])) {
                \$data[\x27formName\x27] = \$post[\x27formName\x27];
            }

            if (\$isAjax) {
                // Post via ajax so return a json response
                return new JsonResponse(\$data);
            }
            \$response = json_encode(\$data);

            return \$this->render(\x27@MauticForm/messenger.html.twig\x27, [\x27response\x27 => \$response]);
        }
        if (!empty(\$error)) {
            if (\$return) {
                \$hash = (null !== \$form) ? \x27#\x27.strtolower(\$form->getAlias()) : \x27\x27;

                return \$this->redirect(\$return.\$query.\x27mauticError=\x27.rawurlencode(\$error).\$hash);
            }
            \$msg     = \$error;
            \$msgType = \x27error\x27;
        } elseif (\x27redirect\x27 == \$postAction) {
            return \$this->redirect(\$postActionProperty);
        } elseif (\x27return\x27 == \$postAction) {
            if (!empty(\$return)) {
                if (!empty(\$postActionProperty)) {
                    \$return .= \$query.\x27mauticMessage=\x27.rawurlencode(\$postActionProperty);
                }

                return \$this->redirect(\$return);
            }
            \$msg = \$this->translator->trans(\x27mautic.form.submission.thankyou\x27);
        } else {
            \$msg = \$postActionProperty;
        }

        \$session = \$request->getSession();
        \$session->set(
            \x27mautic.emailbundle.message\x27,
            [
                \x27message\x27 => \$msg,
                \x27type\x27    => (empty(\$msgType)) ? \x27notice\x27 : \$msgType,
            ]
        );

        return \$this->redirectToRoute(\x27mautic_form_postmessage\x27);
    }

    /**
     * Displays a message.
     */
    public function messageAction(Request \$request, AnalyticsHelper \$analyticsHelper, AssetsHelper \$assetsHelper, ThemeHelper \$themeHelper): Response
    {
        \$session = \$request->getSession();
        \$message = \$session->get(\x27mautic.emailbundle.message\x27, []);

        \$msg     = (!empty(\$message[\x27message\x27])) ? \$message[\x27message\x27] : \x27\x27;
        \$msgType = (!empty(\$message[\x27type\x27])) ? \$message[\x27type\x27] : \x27notice\x27;

        \$analytics = \$analyticsHelper->getCode();

        if (!empty(\$analytics)) {
            \$assetsHelper->addCustomDeclaration(\$analytics);
        }

        \$logicalName = \$themeHelper->checkForTwigTemplate(\x27@themes/\x27.\$this->coreParametersHelper->get(\x27theme\x27).\x27/html/message.html.twig\x27);

        return new Response(\$themeHelper->renderThemeTemplate(\$logicalName, [
            \x27message\x27  => \$msg,
            \x27type\x27     => \$msgType,
            \x27template\x27 => \$this->coreParametersHelper->get(\x27theme\x27),
        ]));
    }

    /**
     * Gives a preview of the form.
     *
     * @return Response
     *
     * @throws \\Exception
     * @throws \\Mautic\\CoreBundle\\Exception\\FileNotFoundException
     */
    public function previewAction(Request \$request, AnalyticsHelper \$analyticsHelper, AssetsHelper \$assetsHelper, ThemeHelper \$themeHelper, int \$id = 0)
    {
        \$model = \$this->getModel(\x27form.form\x27);
        \\assert(\$model instanceof FormModel);
        \$objectId          = (empty(\$id)) ? (int) \$request->get(\x27id\x27) : \$id;
        \$css               = InputHelper::string((string) \$request->get(\x27css\x27));
        \$form              = \$model->getEntity(\$objectId);
        \$customStylesheets = (!empty(\$css)) ? explode(\x27,\x27, \$css) : [];
        \$template          = null;

        if (null === \$form || !\$form->isPublished()) {
            return \$this->notFound();
        }
        \$html = \$model->getContent(\$form);

        \$model->populateValuesWithGetParameters(\$form, \$html);

        \$viewParams = [
            \x27content\x27     => \$html,
            \x27stylesheets\x27 => \$customStylesheets,
            \x27name\x27        => \$form->getName(),
            \x27metaRobots\x27  => \x27<meta name=\"robots\" content=\"index\">\x27,
        ];

        if (\$form->getNoIndex()) {
            \$viewParams[\x27metaRobots\x27] = \x27<meta name=\"robots\" content=\"noindex\">\x27;
        }

        // Use form specific template or system-wide default theme
        \$template = \$form->getTemplate() ?? \$this->coreParametersHelper->get(\x27theme\x27);
        if (!empty(\$template)) {
            \$theme = \$themeHelper->getTheme(\$template);
            if (\$theme->getTheme() != \$template) {
                \$config = \$theme->getConfig();
                if (in_array(\x27form\x27, \$config[\x27features\x27])) {
                    \$template = \$theme->getTheme();
                } else {
                    \$template = null;
                }
            }
        }

        \$viewParams[\x27template\x27] = \$template;

        if (!empty(\$template)) {
            \$logicalName  = \$themeHelper->checkForTwigTemplate(\x27@themes/\x27.\$template.\x27/html/form.html.twig\x27);
            \$analytics    = \$analyticsHelper->getCode();

            foreach (\$customStylesheets as \$css) {
                \$assetsHelper->addStylesheet(\$css);
            }

            if (!empty(\$analytics)) {
                \$assetsHelper->addCustomDeclaration(\$analytics);
            }
            if (\$form->getNoIndex()) {
                \$assetsHelper->addCustomDeclaration(\x27<meta name=\"robots\" content=\"noindex\">\x27);
            }

            return new Response(\$themeHelper->renderThemeTemplate(\$logicalName, \$viewParams));
        }

        return \$this->render(\x27@MauticForm/form.html.twig\x27, \$viewParams);
    }

    /**
     * Generates JS file for automatic form generation.
     */
    public function generateAction(Request \$request): Response
    {
        // Don\x27t store a visitor with this request
        defined(\x27MAUTIC_NON_TRACKABLE_REQUEST\x27) || define(\x27MAUTIC_NON_TRACKABLE_REQUEST\x27, 1);

        \$formId = (int) \$request->get(\x27id\x27);

        \$model = \$this->getModel(\x27form.form\x27);
        \\assert(\$model instanceof FormModel);
        \$form  = \$model->getEntity(\$formId);
        \$js    = \x27\x27;

        if (null !== \$form) {
            \$status = \$form->getPublishStatus();
            if (\x27published\x27 === \$status) {
                \$js = \$model->getAutomaticJavascript(\$form);
            }
        }

        \$response = new Response();
        \$response->setContent(\$js);
        \$response->setStatusCode(Response::HTTP_OK);
        \$response->headers->set(\x27Content-Type\x27, \x27text/javascript\x27);

        return \$response;
    }

    /**
     * @return Response
     */
    public function embedAction(Request \$request)
    {
        \$formId = (int) \$request->get(\x27id\x27);
        /** @var FormModel \$model */
        \$model = \$this->getModel(\x27form\x27);
        \$form  = \$model->getEntity(\$formId);

        if (null !== \$form) {
            \$status = \$form->getPublishStatus();
            if (\x27published\x27 === \$status) {
                if (\$request->get(\x27video\x27)) {
                    return \$this->render(
                        \x27@MauticForm/Public/videoembed.html.twig\x27,
                        [\x27form\x27 => \$form, \x27fieldSettings\x27 => \$model->getCustomComponents()[\x27fields\x27]]
                    );
                }

                \$content = \$model->getContent(\$form, false, true);

                return new Response(\$content);
            }
        }

        return new Response(\x27\x27, Response::HTTP_NOT_FOUND);
    }

    /**
     * @return string|string[]
     */
    private function replacePostSubmitTokens(\$string, SubmissionEvent \$submissionEvent, PageTokenHelper \$pageTokenHelper): string|array
    {
        if (count(\$this->tokens)) {
            return \$this->tokens;
        }

        if (\$lead = \$submissionEvent->getLead()) {
            \$this->tokens = array_merge(
                \$submissionEvent->getTokens(),
                TokenHelper::findLeadTokens(
                    \$string,
                    \$lead->getProfileFields()
                )
            );
        }

        \$this->tokens = array_merge(
            \$this->tokens,
            \$pageTokenHelper->findPageTokens(\$string)
        );

        return str_replace(array_keys(\$this->tokens), array_values(\$this->tokens), \$string);
    }

    public function lookupCompanyAction(Request \$request, FieldModel \$fieldModel, CompanyModel \$companyModel): JsonResponse
    {
        \$parameters = json_decode(\$request->getContent(), true);
        \$search     = InputHelper::clean(\$parameters[\x27search\x27] ?? \x27\x27);
        \$formId     = (int) (\$parameters[\x27formId\x27] ?? 0);

        // Intentionally vague message as the JS takes care of this.
        // Make it hard to abuse this public endpoint.
        \$vagueErrorMessage = [\x27error\x27 => \x27Invalid request param\x27];

        if (mb_strlen(\$search) < 3 || !\$formId) {
            return new JsonResponse(\$vagueErrorMessage, JsonResponse::HTTP_BAD_REQUEST);
        }

        if (!\$fieldModel->getRepository()->fieldExistsByFormAndType(\$formId, \x27companyLookup\x27)) {
            return new JsonResponse(\$vagueErrorMessage, JsonResponse::HTTP_BAD_REQUEST);
        }

        return new JsonResponse(\$companyModel->getRepository()->getCompanyLookupData(\$search));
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
        return "@bundles/FormBundle/Controller/PublicController.php";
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
        return new Source("", "@bundles/FormBundle/Controller/PublicController.php", "/var/www/html/mautic/app/bundles/FormBundle/Controller/PublicController.php");
    }
}
