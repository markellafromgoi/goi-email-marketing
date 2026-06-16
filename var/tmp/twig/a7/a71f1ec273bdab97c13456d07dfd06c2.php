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

/* @bundles/CampaignBundle/Controller/EventController.php */
class __TwigTemplate_991a988a16c1aa45150b0ed62c8e0830 extends Template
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

use Doctrine\\Persistence\\ManagerRegistry;
use Mautic\\CampaignBundle\\Entity\\Event;
use Mautic\\CampaignBundle\\EventCollector\\EventCollector;
use Mautic\\CampaignBundle\\Form\\Type\\EventType;
use Mautic\\CampaignBundle\\Model\\CampaignModel;
use Mautic\\CoreBundle\\Controller\\FormController as CommonFormController;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Service\\FlashBag;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\CoreBundle\\Twig\\Helper\\DateHelper;
use Mautic\\FormBundle\\Helper\\FormFieldHelper;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\JsonResponse;
use Symfony\\Component\\HttpFoundation\\ParameterBag;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpFoundation\\RequestStack;

class EventController extends CommonFormController
{
    /**
     * @var string[]
     */
    private array \$supportedEventTypes = [
        Event::TYPE_DECISION,
        Event::TYPE_ACTION,
        Event::TYPE_CONDITION,
    ];

    public function __construct(
        FormFactoryInterface \$formFactory,
        FormFieldHelper \$fieldHelper,
        private EventCollector \$eventCollector,
        private DateHelper \$dateHelper,
        ManagerRegistry \$doctrine,
        ModelFactory \$modelFactory,
        UserHelper \$userHelper,
        CoreParametersHelper \$coreParametersHelper,
        EventDispatcherInterface \$dispatcher,
        Translator \$translator,
        FlashBag \$flashBag,
        RequestStack \$requestStack,
        CorePermissions \$security,
        private CampaignModel \$campaignModel,
    ) {
        parent::__construct(\$formFactory, \$fieldHelper, \$doctrine, \$modelFactory, \$userHelper, \$coreParametersHelper, \$dispatcher, \$translator, \$flashBag, \$requestStack, \$security);
    }

    /**
     * @var array<string, array<string, mixed>>
     */
    private array \$modifiedEvents = [];

    /**
     * @var array<int, string>
     */
    private array \$deletedEvents = [];

    /**
     * Generates new form and processes post data.
     *
     * @return \\Symfony\\Component\\HttpFoundation\\RedirectResponse|\\Symfony\\Component\\HttpFoundation\\Response
     */
    public function newAction(Request \$request)
    {
        \$success = 0;
        \$valid   = \$cancelled   = false;
        \$this->setCampaignElements(\$request->request);
        if (\x271\x27 === \$request->request->get(\x27submit\x27)) {
            \$event                = \$request->request->all()[\x27campaignevent\x27] ?? [];
            \$type                 = \$event[\x27type\x27];
            \$eventType            = \$event[\x27eventType\x27];
            \$campaignId           = \$event[\x27campaignId\x27];
            \$event[\x27triggerDate\x27] = (!empty(\$event[\x27triggerDate\x27])) ? (new DateTimeHelper(\$event[\x27triggerDate\x27]))->getDateTime() : null;
        } else {
            \$type       = \$request->query->get(\x27type\x27);
            \$eventType  = \$request->query->get(\x27eventType\x27);
            \$campaignId = \$request->query->get(\x27campaignId\x27);
            \$anchorName = \$request->query->get(\x27anchor\x27, \x27\x27);
            \$event      = [
                \x27type\x27            => \$type,
                \x27eventType\x27       => \$eventType,
                \x27campaignId\x27      => \$campaignId,
                \x27anchor\x27          => \$anchorName,
                \x27anchorEventType\x27 => \$request->query->get(\x27anchorEventType\x27, \x27\x27),
            ];
        }

        // set the eventType key for events
        if (!in_array(\$eventType, \$this->supportedEventTypes)) {
            return \$this->modalAccessDenied();
        }

        // ajax only for form fields
        if (!\$type
            || !\$request->isXmlHttpRequest()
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

        // fire the builder event
        \$events = \$this->eventCollector->getEventsArray();
        \$form   = \$this->formFactory->create(
            EventType::class,
            \$event,
            [
                \x27action\x27   => \$this->generateUrl(\x27mautic_campaignevent_action\x27, [\x27objectAction\x27 => \x27new\x27]),
                \x27settings\x27 => \$events[\$eventType][\$type],
            ]
        );
        \$event[\x27settings\x27] = \$events[\$eventType][\$type];

        \$form->get(\x27campaignId\x27)->setData(\$campaignId);

        // Check for a submitted form and process it
        if (\x271\x27 === \$request->request->get(\x27submit\x27)) {
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$success = 1;

                    // form is valid so process the data
                    \$keyId = \x27new\x27.bin2hex(random_bytes(32));

                    // save the properties to return with request
                    \$modifiedEvents = \$this->getModifiedEvents();
                    \$formData       = \$form->getData();
                    \$event          = array_merge(\$event, \$formData);
                    \$event[\x27id\x27]    = \$event[\x27tempId\x27]    = \$keyId;
                    if (empty(\$event[\x27name\x27])) {
                        // set it to the event default
                        \$event[\x27name\x27] = \$this->translator->trans(\$event[\x27settings\x27][\x27label\x27]);
                    }
                    \$modifiedEvents[\$keyId] = \$event;
                    \$this->modifiedEvents   = \$modifiedEvents;
                } else {
                    \$success = 0;
                }
            }
        }

        \$viewParams = [\x27type\x27 => \$type];
        if (\$cancelled || \$valid) {
            \$closeModal = true;
        } else {
            \$closeModal = false;
            if (isset(\$event[\x27settings\x27][\x27formTheme\x27])) {
                \$viewParams[\x27formTheme\x27] = \$event[\x27settings\x27][\x27formTheme\x27];
            }

            \$viewParams[\x27form\x27]             = \$form->createView();
            \$viewParams[\x27eventHeader\x27]      = \$this->translator->trans(\$event[\x27settings\x27][\x27label\x27]);
            \$viewParams[\x27eventDescription\x27] = (!empty(\$event[\x27settings\x27][\x27description\x27])) ? \$this->translator->trans(
                \$event[\x27settings\x27][\x27description\x27]
            ) : \x27\x27;
        }

        \$viewParams[\x27hideTriggerMode\x27] = isset(\$event[\x27settings\x27][\x27hideTriggerMode\x27]) && \$event[\x27settings\x27][\x27hideTriggerMode\x27];

        \$passthroughVars = [
            \x27mauticContent\x27 => \x27campaignEvent\x27,
            \x27success\x27       => \$success,
            \x27formSubmitted\x27 => \$form->isSubmitted(),
            \x27route\x27         => false,
        ];

        if (1 === \$success && !empty(\$modifiedEvents)) {
            \$passthroughVars[\x27modifiedEvents\x27] = \$modifiedEvents;
        }

        if (!empty(\$keyId)) {
            \$passthroughVars = array_merge(\$passthroughVars, \$this->eventViewVars(\$event, \$campaignId, \x27new\x27));
        }

        if (\$closeModal) {
            // just close the modal
            \$passthroughVars[\x27closeModal\x27] = 1;

            return new JsonResponse(\$passthroughVars);
        }

        return \$this->ajaxAction(
            \$request,
            [
                \x27contentTemplate\x27 => \x27@MauticCampaign/Event/form.html.twig\x27,
                \x27viewParameters\x27  => \$viewParams,
                \x27passthroughVars\x27 => \$passthroughVars,
            ]
        );
    }

    /**
     * Generates edit form and processes post data.
     *
     * @return \\Symfony\\Component\\HttpFoundation\\RedirectResponse|\\Symfony\\Component\\HttpFoundation\\Response
     */
    public function editAction(Request \$request, \$objectId)
    {
        \$valid         = \$cancelled = false;
        \$method        = \$request->getMethod();
        \$campaignEvent = \$request->request->all()[\x27campaignevent\x27] ?? [];
        \$campaignId    = \x27POST\x27 === \$method && !empty(\$campaignEvent[\x27campaignId\x27])
            ? \$campaignEvent[\x27campaignId\x27]
            : \$request->query->get(\x27campaignId\x27);

        \$this->setCampaignElements(\$request->request);
        \$event = \$this->modifiedEvents[\$objectId] ?? [];
        if (empty(\$event)) {
            \$eventEntity = \$this->getModel(\x27campaign.event\x27)->getEntity(\$objectId);
            if (null === \$eventEntity) {
                return \$this->modalAccessDenied();
            }
            \$event = \$eventEntity->convertToArray();
        }

        if (\x271\x27 === \$request->request->get(\x27submit\x27)) {
            \$event = array_merge(\$event, [
                \x27anchor\x27          => \$campaignEvent[\x27anchor\x27] ?? \x27\x27,
                \x27anchorEventType\x27 => \$campaignEvent[\x27anchorEventType\x27] ?? \x27\x27,
            ]);
        } else {
            if (!isset(\$event[\x27anchor\x27]) && !empty(\$event[\x27decisionPath\x27])) {
                // Used to generate label
                \$event[\x27anchor\x27] = \$event[\x27decisionPath\x27];
            }

            if (\$request->query->has(\x27anchor\x27)) {
                // Override the anchor
                \$event[\x27anchor\x27] = \$request->get(\x27anchor\x27);
            }

            if (\$request->query->has(\x27anchorEventType\x27)) {
                // Override the anchorEventType
                \$event[\x27anchorEventType\x27] = \$request->get(\x27anchorEventType\x27);
            }
        }

        /*
         * If we don\x27t have an event, don\x27t support the event type, this is not an
         * AJAX request, or we are not granted campaign edit/create, deny access.
         */
        if (empty(\$event)
            || empty(\$event[\x27eventType\x27])
            || !in_array(\$event[\x27eventType\x27], \$this->supportedEventTypes)
            || !isset(\$event[\x27type\x27])
            || !\$request->isXmlHttpRequest()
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

        /**
         * Fire the CampaignBuilderEvent event to get all events.
         *
         * We can directly dereference the return value here to get
         * the supported events for this type because we already made
         * sure that we\x27re accessing a supported event type above.
         *
         * Method getEventsArray() returns translated labels & descriptions
         */
        \$supportedEvents = \$this->eventCollector->getEventsArray()[\$event[\x27eventType\x27]];
        \$form            = \$this->formFactory->create(
            EventType::class,
            (array) \$event,
            [
                \x27action\x27   => \$this->generateUrl(\x27mautic_campaignevent_action\x27, [\x27objectAction\x27 => \x27edit\x27, \x27objectId\x27 => \$objectId]),
                \x27settings\x27 => \$supportedEvents[\$event[\x27type\x27]],
            ]
        );
        \$event[\x27settings\x27] = \$supportedEvents[\$event[\x27type\x27]];

        \$form->get(\x27campaignId\x27)->setData(\$campaignId);
        \$modifiedEvents = \$this->getModifiedEvents();

        // Check for a submitted form and process it
        if (\x271\x27 === \$request->request->get(\x27submit\x27)) {
            if (!\$cancelled = \$this->isFormCancelled(\$form)) {
                if (\$valid = \$this->isFormValid(\$form)) {
                    \$formData = \$form->getData();
                    \$event    = array_merge(\$event, \$formData);

                    // Set the name to the event default if not known.
                    if (empty(\$event[\x27name\x27])) {
                        \$event[\x27name\x27] = \$event[\x27settings\x27][\x27label\x27];
                    }
                    \$modifiedEvents[\$objectId] = \$event;
                }
            }
        }

        \$viewParams = [
            \x27type\x27            => \$event[\x27type\x27],
            \x27hideTriggerMode\x27 => isset(\$event[\x27settings\x27][\x27hideTriggerMode\x27]) && \$event[\x27settings\x27][\x27hideTriggerMode\x27],
        ];

        \$passthroughVars = [
            \x27mauticContent\x27 => \x27campaignEvent\x27,
            \x27success\x27       => !\$cancelled && \$valid,
            \x27formSubmitted\x27 => \$form->isSubmitted(),
            \x27route\x27         => false,
            \x27modifiedEvents\x27=> \$modifiedEvents,
            \x27eventId\x27       => \$event[\x27id\x27] ?? \x27\x27,
            \x27event\x27         => \$event,
        ];

        if (!\$cancelled && !\$valid) {
            if (isset(\$event[\x27settings\x27][\x27formTheme\x27])) {
                \$viewParams[\x27formTheme\x27] = \$event[\x27settings\x27][\x27formTheme\x27];
            }

            \$viewParams = array_merge(\$viewParams, [
                \x27form\x27             => \$form->createView(),
                \x27eventHeader\x27      => \$event[\x27settings\x27][\x27label\x27],
                \x27eventDescription\x27 => \$event[\x27settings\x27][\x27description\x27],
            ]);

            return \$this->ajaxAction(
                \$request,
                [
                    \x27contentTemplate\x27 => \x27@MauticCampaign/Event/form.html.twig\x27,
                    \x27viewParameters\x27  => \$viewParams,
                    \x27passthroughVars\x27 => \$passthroughVars,
                ]
            );
        }

        if (!\$cancelled && \$valid) {
            \$passthroughVars = array_merge(\$passthroughVars, \$this->eventViewVars(\$event, \$campaignId, \x27edit\x27));
        }

        // Just close the modal
        \$passthroughVars[\x27closeModal\x27] = 1;

        return new JsonResponse(\$passthroughVars);
    }

    /**
     * Deletes the entity.
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse
     */
    public function deleteAction(Request \$request, \$objectId)
    {
        \$this->setCampaignElements(\$request->request);
        \$modifiedEvents = \$this->getModifiedEvents();
        \$deletedEvents  = \$this->deletedEvents;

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

        \$event = (array_key_exists(\$objectId, \$modifiedEvents)) ? \$modifiedEvents[\$objectId] : null;

        if (\x27POST\x27 == \$request->getMethod() && null !== \$event) {
            \$events = \$this->eventCollector->getEventsArray();
            if (isset(\$event[\x27eventType\x27], \$event[\x27type\x27]) && isset(\$events[\$event[\x27eventType\x27]][\$event[\x27type\x27]])) {
                \$event[\x27settings\x27] = \$events[\$event[\x27eventType\x27]][\$event[\x27type\x27]];
            }

            // Add the field to the delete list
            if (!in_array(\$objectId, \$deletedEvents)) {
                // If event is new don\x27t add to deleted list
                if (!str_contains(\$objectId, \x27new\x27)) {
                    \$redirectEvent = \$request->get(\x27redirectTo\x27);

                    \$deletedEvents[] = [
                        \x27id\x27            => \$objectId,
                        \x27redirectEvent\x27 => \$redirectEvent ?: null,
                    ];
                }

                // Always remove from modified list if deleted
                if (isset(\$modifiedEvents[\$objectId])) {
                    unset(\$modifiedEvents[\$objectId]);
                }
            }

            \$dataArray = [
                \x27mauticContent\x27 => \x27campaignEvent\x27,
                \x27success\x27       => 1,
                \x27route\x27         => false,
                \x27eventId\x27       => \$objectId,
                \x27deleted\x27       => 1,
                \x27event\x27         => \$event,
                \x27deletedEvents\x27 => \$deletedEvents,
            ];
        } else {
            \$dataArray = [\x27success\x27 => 0];
        }

        return new JsonResponse(\$dataArray);
    }

    /**
     * Undeletes the entity.
     *
     * @return JsonResponse|\\Symfony\\Component\\HttpFoundation\\RedirectResponse
     */
    public function undeleteAction(Request \$request, \$objectId)
    {
        \$campaignId     = \$request->query->get(\x27campaignId\x27);
        \$this->setCampaignElements(\$request->request);
        \$modifiedEvents = \$this->getModifiedEvents();
        \$deletedEvents  = \$this->deletedEvents;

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

        \$event = (array_key_exists(\$objectId, \$modifiedEvents)) ? \$modifiedEvents[\$objectId] : null;

        if (\x27POST\x27 == \$request->getMethod() && null !== \$event) {
            \$events = \$this->eventCollector->getEventsArray();
            if (isset(\$event[\x27eventType\x27], \$event[\x27type\x27]) && isset(\$events[\$event[\x27eventType\x27]][\$event[\x27type\x27]])) {
                \$event[\x27settings\x27] = \$events[\$event[\x27eventType\x27]][\$event[\x27type\x27]];
            }

            // add the field to the delete list
            foreach (\$deletedEvents as \$key => \$deleteInfo) {
                if (isset(\$deleteInfo[\x27id\x27]) && \$deleteInfo[\x27id\x27] === \$objectId) {
                    unset(\$deletedEvents[\$key]);
                    break;
                }
            }

            \$template = (empty(\$event[\x27settings\x27][\x27template\x27])) ? \x27@MauticCampaign/Event/_generic.html.twig\x27
                : \$event[\x27settings\x27][\x27template\x27];

            // prevent undefined errors
            \$entity = new Event();
            \$blank  = \$entity->convertToArray();
            \$event  = array_merge(\$blank, \$event);

            \$dataArray = [
                \x27mauticContent\x27 => \x27campaignEvent\x27,
                \x27success\x27       => 1,
                \x27route\x27         => false,
                \x27eventId\x27       => \$objectId,
                \x27eventHtml\x27     => \$this->renderView(
                    \$template,
                    [
                        \x27event\x27      => \$event,
                        \x27id\x27         => \$objectId,
                        \x27campaignId\x27 => \$campaignId,
                    ]
                ),
                \x27deletedEvents\x27 => \$deletedEvents,
            ];
        } else {
            \$dataArray = [\x27success\x27 => 0];
        }

        return new JsonResponse(\$dataArray);
    }

    public function cloneAction(Request \$request, string \$objectId): JsonResponse
    {
        \$campaignId     = \$request->query->get(\x27campaignId\x27);
        \$session        = \$request->getSession();
        \$this->setCampaignElements(\$request->request);
        \$modifiedEvents = \$this->getModifiedEvents();
        \$campaign       = \$this->campaignModel->getEntity(\$campaignId);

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

        \$event = (array_key_exists(\$objectId, \$modifiedEvents)) ? \$modifiedEvents[\$objectId] : null;

        if (\x27POST\x27 == \$request->getMethod() && null !== \$event) {
            \$keyId          = \x27new\x27.hash(\x27sha1\x27, uniqid((string) mt_rand()));
            \$event[\x27id\x27]    = \$event[\x27tempId\x27]    = \$keyId;
            \$session->set(\x27mautic.campaign.events.clone.storage\x27, \$event);

            \$dataArray = [
                \x27success\x27       => 1,
                \x27mauticContent\x27 => \x27campaignEventClone\x27,
                \x27route\x27         => false,
                \x27eventId\x27       => \$objectId,
                \x27eventName\x27     => \$event[\x27name\x27],
                \x27eventType\x27     => \$event[\x27eventType\x27],
                \x27type\x27          => \$event[\x27type\x27],
                \x27campaignId\x27    => \$campaign ? \$campaign->getId() : \$campaignId,
                \x27campaignName\x27  => \$campaign ? \$campaign->getName() : \$this->translator->trans(\x27mautic.campaign.event.clone.new.campaign\x27),
            ];
        } else {
            \$dataArray = [\x27success\x27 => 0];
        }

        return new JsonResponse(\$dataArray);
    }

    public function insertAction(Request \$request): JsonResponse
    {
        \$campaignId     = \$request->query->get(\x27campaignId\x27);
        \$session        = \$request->getSession();
        \$this->setCampaignElements(\$request->request);
        \$event          = \$session->get(\x27mautic.campaign.events.clone.storage\x27);

        if (empty(\$event)) {
            return new JsonResponse([
                \x27error\x27 => \$this->translator->trans(\x27mautic.campaign.event.clone.request.missing\x27),
            ], 400);
        }
        \$session->remove(\x27mautic.campaign.events.clone.storage\x27);

        \$keyId          = \x27new\x27.hash(\x27sha1\x27, uniqid((string) mt_rand()));
        \$event[\x27id\x27]    = \$event[\x27tempId\x27] = \$keyId;

        \$modifiedEvents[\$keyId] = \$event;
        \$this->modifiedEvents   = \$modifiedEvents;

        \$passThroughVars               = [
            \x27mauticContent\x27     => \x27campaignEvent\x27,
            \x27clearCloneStorage\x27 => true,
            \x27success\x27           => 1,
            \x27route\x27             => false,
        ];

        \$passThroughVars = array_merge(\$passThroughVars, \$this->eventViewVars(\$event, \$campaignId, \x27insert\x27));

        return new JsonResponse(\$passThroughVars);
    }

    /**
     * @param array<string, mixed> \$event
     *
     * @return array<string, mixed>
     */
    private function eventViewVars(
        array \$event,
        string \$campaignId,
        string \$action,
    ): array {
        // Merge default event properties with provided event data
        \$event = array_merge((new Event())->convertToArray(), \$event);

        // Determine the template
        \$template = \$event[\x27settings\x27][\x27template\x27] ?? \x27@MauticCampaign/Event/_generic.html.twig\x27;

        // Prepare common template variables
        \$templateVars = [
            \x27event\x27      => \$event,
            \x27id\x27         => \$event[\x27id\x27],
            \x27campaignId\x27 => \$campaignId,
        ];
        if (\x27edit\x27 === \$action) {
            \$templateVars[\x27update\x27]        = true;
        }

        // Render the template and store it in the appropriate variable
        \$passThroughKey                   = (\x27edit\x27 === \$action) ? \x27updateHtml\x27 : \x27eventHtml\x27;
        \$passThroughVars[\$passThroughKey] = \$this->renderView(\$template, \$templateVars);

        // Pass through event-related variables
        \$passThroughVars += [
            \x27event\x27     => \$event,
            \x27eventId\x27   => \$event[\x27id\x27],
            \x27eventType\x27 => \$event[\x27eventType\x27],
        ];

        // Handle trigger mode interval
        if (Event::TRIGGER_MODE_INTERVAL === \$event[\x27triggerMode\x27]) {
            \$label = \x27mautic.campaign.connection.trigger.interval.label\x27;

            if (Event::PATH_INACTION === \$event[\x27anchor\x27]) {
                \$label .= \x27_inaction\x27;
            }

            \$passThroughVars[\x27label\x27] = \$this->translator->trans(
                \$label,
                [
                    \x27%number%\x27 => \$event[\x27triggerInterval\x27],
                    \x27%unit%\x27   => \$this->translator->trans(
                        \x27mautic.campaign.event.intervalunit.\x27.\$event[\x27triggerIntervalUnit\x27],
                        [\x27%count%\x27 => \$event[\x27triggerInterval\x27]]
                    ),
                ]
            );
        }

        // Handle trigger mode date
        if (Event::TRIGGER_MODE_DATE === \$event[\x27triggerMode\x27]) {
            \$label = \x27mautic.campaign.connection.trigger.date.label\x27;

            if (Event::PATH_INACTION === \$event[\x27anchor\x27]) {
                \$label .= \x27_inaction\x27;
            }

            \$passThroughVars[\x27label\x27] = \$this->translator->trans(
                \$label,
                [
                    \x27%full%\x27 => \$this->dateHelper->toFull(\$event[\x27triggerDate\x27]),
                    \x27%time%\x27 => \$this->dateHelper->toTime(\$event[\x27triggerDate\x27]),
                    \x27%date%\x27 => \$this->dateHelper->toShort(\$event[\x27triggerDate\x27]),
                ]
            );
        }

        return \$passThroughVars;
    }

    private function setCampaignElements(ParameterBag \$request): void
    {
        if (\$request->get(\x27modifiedEvents\x27)) {
            \$this->modifiedEvents = json_decode(\$request->get(\x27modifiedEvents\x27), true);
        }
        if (\$request->get(\x27deletedEvents\x27)) {
            \$this->deletedEvents = json_decode(\$request->get(\x27deletedEvents\x27), true);
        }
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function getModifiedEvents(): array
    {
        return \$this->modifiedEvents;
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
        return "@bundles/CampaignBundle/Controller/EventController.php";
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
        return new Source("", "@bundles/CampaignBundle/Controller/EventController.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Controller/EventController.php");
    }
}
