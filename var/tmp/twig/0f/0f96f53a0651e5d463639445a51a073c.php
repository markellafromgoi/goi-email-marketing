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

/* @bundles/CampaignBundle/Controller/SourceController.php */
class __TwigTemplate_383207442dd7e888f0e18fe27a07ab5b extends Template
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

namespace Mautic\\CampaignBundle\\Controller;

use Mautic\\CampaignBundle\\Form\\Type\\CampaignLeadSourceType;
use Mautic\\CampaignBundle\\Model\\CampaignModel;
use Mautic\\CoreBundle\\Controller\\FormController as CommonFormController;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\ParameterBag;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class SourceController extends CommonFormController
{
    /**
     * @var string[]
     */
    private array \$supportedSourceTypes = [\x27lists\x27, \x27forms\x27];

    /**
     * @var mixed
     */
    private \$modifiedSources = [];

    /**
     * @param int \$objectId
     *
     * @return Response
     */
    public function newAction(Request \$request, \$objectId = 0)
    {
        \$success = 0;
        \$valid   = \$cancelled   = false;
        \$this->setCampaignElements(\$request->request);
        if (\x271\x27 === \$request->request->get(\x27submit\x27)) {
            \$source     = \$request->request->all()[\x27campaign_leadsource\x27] ?? [];
            \$sourceType = \$source[\x27sourceType\x27];
        } else {
            \$sourceType = \$request->query->get(\x27sourceType\x27);
            \$source     = [
                \x27sourceType\x27 => \$sourceType,
            ];
        }

        // set the sourceType key for sources
        if (!in_array(\$sourceType, \$this->supportedSourceTypes)) {
            return \$this->modalAccessDenied();
        }

        // ajax only for form fields
        if (!\$request->isXmlHttpRequest()
            || !\$this->security->isGranted(
                [
                    \x27campaign:campaigns:edit\x27,
                    \x27campaign:campaigns:create\x27,
                ],
                \x27MATCH_ONE\x27
            )
        ) {
            return \$this->modalAccessDenied();
        }

        \$campaignModel = \$this->getModel(\x27campaign\x27);
        \\assert(\$campaignModel instanceof CampaignModel);
        \$sourceList = \$campaignModel->getSourceLists(\$sourceType, false, true);
        \$form       = \$this->formFactory->create(
            CampaignLeadSourceType::class,
            \$source,
            [
                \x27action\x27         => \$this->generateUrl(\x27mautic_campaignsource_action\x27, [\x27objectAction\x27 => \x27new\x27, \x27objectId\x27 => \$objectId]),
                \x27source_choices\x27 => \$sourceList,
            ]
        );

        \$modifiedSources = \$this->modifiedSources;
        // Check for a submitted form and process it
        if (\x271\x27 === \$request->request->get(\x27submit\x27)) {
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$success                      = 1;
                    \$modifiedSources[\$sourceType] = \$this->buildSubmittedSourceMap(\$form[\$sourceType]->getData());
                } else {
                    \$success = 0;
                }
            }
        }

        \$passthroughVars = [
            \x27mauticContent\x27 => \x27campaignSource\x27,
            \x27success\x27       => \$success,
            \x27route\x27         => false,
        ];

        if (1 === \$success && !empty(\$modifiedSources)) {
            \$passthroughVars[\x27modifiedSources\x27] = \$modifiedSources;
        }

        if (\$cancelled || \$valid) {
            if (\$valid) {
                \$passthroughVars[\x27sourceHtml\x27] = \$this->renderView(
                    \x27@MauticCampaign/Source/_index.html.twig\x27,
                    [
                        \x27sourceType\x27 => \$sourceType,
                        \x27campaignId\x27 => \$objectId,
                        \x27names\x27      => implode(\x27, \x27, array_intersect_key(\$sourceList, \$modifiedSources[\$sourceType])),
                    ]
                );
                \$passthroughVars[\x27sourceType\x27] = \$sourceType;
            }

            // just close the modal
            \$passthroughVars[\x27closeModal\x27] = 1;

            return new JsonResponse(\$passthroughVars);
        }
        \$viewParams = [
            \x27sourceType\x27 => \$sourceType,
            \x27form\x27       => \$form->createView(),
        ];

        return \$this->ajaxAction(
            \$request,
            [
                \x27contentTemplate\x27 => \x27@MauticCampaign/Source/form.html.twig\x27,
                \x27viewParameters\x27  => \$viewParams,
                \x27passthroughVars\x27 => \$passthroughVars,
            ]
        );
    }

    /**
     * @return Response
     */
    public function editAction(Request \$request, \$objectId)
    {
        \$this->setCampaignElements(\$request->request);
        \$modifiedSources = \$this->modifiedSources;

        if (\x271\x27 === \$request->request->get(\x27submit\x27)) {
            \$source     = \$request->request->all()[\x27campaign_leadsource\x27] ?? [];
            \$sourceType = \$source[\x27sourceType\x27];
        } else {
            \$sourceType = \$request->query->get(\x27sourceType\x27);
            \$source     = [
                \x27sourceType\x27 => \$sourceType,
                \$sourceType  => array_flip(\$modifiedSources[\$sourceType]),
            ];
        }

        \$success = 0;
        \$valid   = \$cancelled   = false;

        if (!in_array(\$sourceType, \$this->supportedSourceTypes)) {
            return \$this->modalAccessDenied();
        }

        // ajax only for form fields
        if (!\$request->isXmlHttpRequest()
            || !\$this->security->isGranted(
                [
                    \x27campaign:campaigns:edit\x27,
                    \x27campaign:campaigns:create\x27,
                ],
                \x27MATCH_ONE\x27
            )
        ) {
            return \$this->modalAccessDenied();
        }

        \$campaignModel = \$this->getModel(\x27campaign\x27);
        \\assert(\$campaignModel instanceof CampaignModel);
        \$sourceList = \$campaignModel->getSourceLists(\$sourceType, false, true);
        \$form       = \$this->formFactory->create(
            CampaignLeadSourceType::class,
            \$source,
            [
                \x27action\x27         => \$this->generateUrl(\x27mautic_campaignsource_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]),
                \x27source_choices\x27 => \$sourceList,
            ]
        );

        // Check for a submitted form and process it
        if (\x271\x27 === \$request->request->get(\x27submit\x27)) {
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$success = 1;

                    // save the properties to session
                    \$modifiedSources[\$sourceType] = \$this->buildSubmittedSourceMap(\$form[\$sourceType]->getData());
                } else {
                    \$success = 0;
                }
            }
        }

        \$passthroughVars = [
            \x27mauticContent\x27 => \x27campaignSource\x27,
            \x27success\x27       => \$success,
            \x27route\x27         => false,
        ];

        if (1 === \$success && !empty(\$modifiedSources)) {
            \$passthroughVars[\x27modifiedSources\x27] = \$modifiedSources;
        }

        if (\$cancelled || \$valid) {
            if (\$valid) {
                \$passthroughVars[\x27updateHtml\x27] = \$this->renderView(
                    \x27@MauticCampaign/Source/_index.html.twig\x27,
                    [
                        \x27sourceType\x27 => \$sourceType,
                        \x27campaignId\x27 => \$objectId,
                        \x27names\x27      => implode(\x27, \x27, array_intersect_key(\$sourceList, \$modifiedSources[\$sourceType])),
                        \x27update\x27     => true,
                    ]
                );
                \$passthroughVars[\x27sourceType\x27] = \$sourceType;
            }

            // just close the modal
            \$passthroughVars[\x27closeModal\x27] = 1;

            return new JsonResponse(\$passthroughVars);
        }
        \$viewParams = [
            \x27sourceType\x27 => \$sourceType,
            \x27form\x27       => \$form->createView(),
        ];

        return \$this->ajaxAction(
            \$request,
            [
                \x27contentTemplate\x27 => \x27@MauticCampaign/Source/form.html.twig\x27,
                \x27viewParameters\x27  => \$viewParams,
                \x27passthroughVars\x27 => \$passthroughVars,
            ]
        );
    }

    /**
     * Deletes the entity.
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse
     */
    public function deleteAction(Request \$request, \$objectId)
    {
        \$this->setCampaignElements(\$request->request);
        \$modifiedSources = \$this->modifiedSources;
        \$sourceType      = \$request->get(\x27sourceType\x27);

        // ajax only for form fields
        if (!\$request->isXmlHttpRequest()
            || !\$this->security->isGranted(
                [
                    \x27campaign:campaigns:edit\x27,
                    \x27campaign:campaigns:create\x27,
                ],
                \x27MATCH_ONE\x27
            )
        ) {
            return \$this->accessDenied();
        }

        if (\x27POST\x27 == \$request->getMethod()) {
            // Add the field to the delete list
            if (isset(\$modifiedSources[\$sourceType])) {
                unset(\$modifiedSources[\$sourceType]);
            }

            \$dataArray = [
                \x27mauticContent\x27     => \x27campaignSource\x27,
                \x27success\x27           => 1,
                \x27route\x27             => false,
                \x27sourceType\x27        => \$sourceType,
                \x27deleted\x27           => 1,
                \x27modifiedSources\x27   => \$modifiedSources,
            ];
        } else {
            \$dataArray = [\x27success\x27 => 0];
        }

        return new JsonResponse(\$dataArray);
    }

    private function setCampaignElements(ParameterBag \$request): void
    {
        if (\$request->get(\x27modifiedSources\x27)) {
            \$this->modifiedSources = json_decode(\$request->get(\x27modifiedSources\x27), true);
        }
    }

    /**
     * @param array<int, int|string> \$submittedSources
     *
     * @return array<int, bool>
     */
    private function buildSubmittedSourceMap(array \$submittedSources): array
    {
        return array_fill_keys(\$submittedSources, true);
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
        return "@bundles/CampaignBundle/Controller/SourceController.php";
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
        return new Source("", "@bundles/CampaignBundle/Controller/SourceController.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Controller/SourceController.php");
    }
}
