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

/* @bundles/ChannelBundle/Controller/MessageController.php */
class __TwigTemplate_de2ddc29a16fc37fc3c1ef77a01c9870 extends Template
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

namespace Mautic\\ChannelBundle\\Controller;

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\ChannelBundle\\Entity\\Channel;
use Mautic\\ChannelBundle\\Model\\MessageModel;
use Mautic\\CoreBundle\\Controller\\AbstractStandardFormController;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Factory\\PageHelperFactoryInterface;
use Mautic\\CoreBundle\\Helper\\Chart\\LineChart;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\FormBundle\\Helper\\FormFieldHelper;
use Mautic\\LeadBundle\\Controller\\EntityContactsTrait;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\Form\\FormView;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpFoundation\\Response;

class MessageController extends AbstractStandardFormController
{
    use EntityContactsTrait;

    public function __construct(
        FormFactoryInterface \$formFactory,
        FormFieldHelper \$fieldHelper,
        ManagerRegistry \$doctrine,
        ModelFactory \$modelFactory,
        UserHelper \$userHelper,
        CoreParametersHelper \$coreParametersHelper,
        EventDispatcherInterface \$dispatcher,
        Translator \$translator,
        FlashBag \$flashBag,
        private RequestStack \$requestStack,
        CorePermissions \$security,
    ) {
        parent::__construct(\$formFactory, \$fieldHelper, \$doctrine, \$modelFactory, \$userHelper, \$coreParametersHelper, \$dispatcher, \$translator, \$flashBag, \$requestStack, \$security);
    }

    /**
     * @return JsonResponse|RedirectResponse
     */
    public function batchDeleteAction(Request \$request)
    {
        return \$this->batchDeleteStandard(\$request);
    }

    /**
     * @return Response|JsonResponse|RedirectResponse
     */
    public function cloneAction(Request \$request, \$objectId)
    {
        return \$this->cloneStandard(\$request, \$objectId);
    }

    /**
     * @param bool \$ignorePost
     *
     * @return Response|JsonResponse
     */
    public function editAction(Request \$request, \$objectId, \$ignorePost = false)
    {
        return \$this->editStandard(\$request, \$objectId, \$ignorePost);
    }

    /**
     * @param int \$page
     */
    public function indexAction(Request \$request, \$page = 1): Response
    {
        return \$this->indexStandard(\$request, \$page);
    }

    public function newAction(Request \$request): Response
    {
        return \$this->newStandard(\$request);
    }

    /**
     * @return array|JsonResponse|RedirectResponse|Response
     */
    public function viewAction(Request \$request, \$objectId)
    {
        return \$this->viewStandard(\$request, \$objectId, \x27message\x27, \x27channel\x27);
    }

    /**
     * @return mixed[]
     */
    protected function getViewArguments(array \$args, \$action): array
    {
        /** @var MessageModel \$model */
        \$model          = \$this->getModel(\$this->getModelName());
        \$viewParameters = [];
        switch (\$action) {
            case \x27index\x27:
                \$viewParameters = [
                    \x27headerTitle\x27 => \$this->translator->trans(\x27mautic.channel.messages\x27),
                    \x27listHeaders\x27 => [
                        [
                            \x27text\x27  => \x27mautic.core.channels\x27,
                            \x27class\x27 => \x27visible-md visible-lg\x27,
                        ],
                    ],
                    \x27listItemTemplate\x27  => \x27@MauticChannel/Message/list_item.html.twig\x27,
                    \x27enableCloneButton\x27 => true,
                ];

                break;
            case \x27view\x27:
                \$message = \$args[\x27viewParameters\x27][\x27item\x27];

                // Init the date range filter form
                \$returnUrl = \$this->generateUrl(
                    \x27mautic_message_action\x27,
                    [
                        \x27objectAction\x27 => \x27view\x27,
                        \x27objectId\x27     => \$message->getId(),
                    ]
                );

                [\$dateFrom, \$dateTo]     = \$this->getViewDateRange(\$this->requestStack->getCurrentRequest(), \$message->getId(), \$returnUrl, \x27local\x27, \$dateRangeForm);
                \$chart                   = new LineChart(null, \$dateFrom, \$dateTo);

                /** @var Channel[] \$channels */
                \$channels        = \$model->getChannels();
                \$messageChannels = \$message->getChannels();
                \$chart->setDataset(
                    \$this->translator->trans(\x27mautic.core.all\x27),
                    \$model->getLeadStatsPost(\$message->getId(), \$dateFrom, \$dateTo)
                );

                \$messagedLeads = [
                    \x27all\x27 => \$this->forward(
                        \x27Mautic\\ChannelBundle\\Controller\\MessageController::contactsAction\x27,
                        [
                            \x27objectId\x27   => \$message->getId(),
                            \x27page\x27       => \$this->requestStack->getCurrentRequest()->getSession()->get(\x27mautic.\x27.\$this->getSessionBase(\x27all\x27).\x27.contact.page\x27, 1),
                            \x27ignoreAjax\x27 => true,
                            \x27channel\x27    => \x27all\x27,
                        ]
                    )->getContent(),
                ];

                foreach (\$messageChannels as \$channel) {
                    if (\$channel->isEnabled() && isset(\$channels[\$channel->getChannel()])) {
                        \$chart->setDataset(
                            \$channels[\$channel->getChannel()][\x27label\x27],
                            \$model->getLeadStatsPost(\$message->getId(), \$dateFrom, \$dateTo, \$channel->getChannel())
                        );

                        \$messagedLeads[\$channel->getChannel()] = \$this->forward(
                            \x27Mautic\\ChannelBundle\\Controller\\MessageController::contactsAction\x27,
                            [
                                \x27objectId\x27 => \$message->getId(),
                                \x27page\x27     => \$this->requestStack->getCurrentRequest()->getSession()->get(
                                    \x27mautic.\x27.\$this->getSessionBase(\$channel->getChannel()).\x27.contact.page\x27,
                                    1
                                ),
                                \x27ignoreAjax\x27 => true,
                                \x27channel\x27    => \$channel->getChannel(),
                            ]
                        )->getContent();
                    }
                }

                \$viewParameters = [
                    \x27channels\x27        => \$channels,
                    \x27channelContents\x27 => \$model->getMessageChannels(\$message->getId()),
                    \x27dateRangeForm\x27   => \$dateRangeForm->createView(),
                    \x27eventCounts\x27     => \$chart->render(),
                    \x27messagedLeads\x27   => \$messagedLeads,
                ];
                break;
            case \x27new\x27:
            case \x27edit\x27:
                \$viewParameters = [
                    \x27channels\x27 => \$model->getChannels(),
                ];

                break;
        }

        \$args[\x27viewParameters\x27] = array_merge(\$args[\x27viewParameters\x27], \$viewParameters);

        return \$args;
    }

    /**
     * @return JsonResponse|RedirectResponse
     */
    public function deleteAction(Request \$request, \$objectId)
    {
        return \$this->deleteStandard(\$request, \$objectId);
    }

    protected function getTemplateBase(): string
    {
        return \x27@MauticChannel/Message\x27;
    }

    protected function getFormView(FormInterface \$form, \$view): FormView
    {
        return \$form->createView();
    }

    protected function getJsLoadMethodPrefix(): string
    {
        return \x27messages\x27;
    }

    protected function getModelName(): string
    {
        return \x27channel.message\x27;
    }

    protected function getRouteBase(): string
    {
        return \x27message\x27;
    }

    /***

     *
     * @return string
     */
    protected function getSessionBase(\$objectId = null): string
    {
        return \x27message\x27.((\$objectId) ? \x27.\x27.\$objectId : \x27\x27);
    }

    protected function getTranslationBase(): string
    {
        return \x27mautic.channel.message\x27;
    }

    /**
     * @param int \$page
     *
     * @return JsonResponse|RedirectResponse|Response
     */
    public function contactsAction(
        Request \$request,
        PageHelperFactoryInterface \$pageHelperFactory,
        \$objectId,
        \$channel,
        \$page = 1,
    ) {
        \$filter = [];
        if (\x27all\x27 !== \$channel) {
            \$returnUrl = \$this->generateUrl(
                \x27mautic_message_action\x27,
                [
                    \x27objectAction\x27 => \x27view\x27,
                    \x27objectId\x27     => \$objectId,
                ]
            );
            [\$dateFrom, \$dateTo] = \$this->getViewDateRange(\$request, \$objectId, \$returnUrl, \x27UTC\x27);

            \$filter = [
                \x27channel\x27 => \$channel,
                [
                    \x27col\x27  => \x27entity.date_triggered\x27,
                    \x27expr\x27 => \x27between\x27,
                    \x27val\x27  => [
                        \$dateFrom->format(\x27Y-m-d H:i:s\x27),
                        \$dateTo->format(\x27Y-m-d H:i:s\x27),
                    ],
                ],
            ];
        }

        return \$this->generateContactsGrid(
            \$request,
            \$pageHelperFactory,
            \$objectId,
            \$page,
            \x27channel:messages:view\x27,
            \x27message.\x27.\$channel,
            \x27campaign_lead_event_log\x27,
            \$channel,
            null,
            \$filter,
            [
                [
                    \x27type\x27       => \x27join\x27,
                    \x27from_alias\x27 => \x27entity\x27,
                    \x27table\x27      => \x27campaign_events\x27,
                    \x27alias\x27      => \x27event\x27,
                    \x27condition\x27  => \"entity.event_id = event.id and event.channel = \x27channel.message\x27 and event.channel_id = \".(int) \$objectId,
                ],
            ],
            null,
            [
                \x27channel\x27 => \$channel ?: \x27all\x27,
            ],
            \x27.message-\x27.\$channel
        );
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
        return "@bundles/ChannelBundle/Controller/MessageController.php";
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
        return new Source("", "@bundles/ChannelBundle/Controller/MessageController.php", "/var/www/html/mautic/app/bundles/ChannelBundle/Controller/MessageController.php");
    }
}
