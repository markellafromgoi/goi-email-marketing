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

/* @bundles/ChannelBundle/Model/MessageModel.php */
class __TwigTemplate_20f12daaae1c4340749b2981fc29c1b9 extends Template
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

namespace Mautic\\ChannelBundle\\Model;

use Doctrine\\ORM\\EntityManager;
use Mautic\\CampaignBundle\\Model\\CampaignModel;
use Mautic\\ChannelBundle\\ChannelEvents;
use Mautic\\ChannelBundle\\Entity\\Message;
use Mautic\\ChannelBundle\\Entity\\MessageRepository;
use Mautic\\ChannelBundle\\Event\\MessageEvent;
use Mautic\\ChannelBundle\\Form\\Type\\MessageType;
use Mautic\\ChannelBundle\\Helper\\ChannelListHelper;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\AjaxLookupModelInterface;
use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\CoreBundle\\Model\\GlobalSearchInterface;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Contracts\\EventDispatcher\\Event;

/**
 * @extends FormModel<Message>
 *
 * @implements AjaxLookupModelInterface<Message>
 */
class MessageModel extends FormModel implements AjaxLookupModelInterface, GlobalSearchInterface
{
    public const CHANNEL_FEATURE = \x27marketing_messages\x27;

    protected static \$channels;

    public function __construct(
        protected ChannelListHelper \$channelListHelper,
        protected CampaignModel \$campaignModel,
        EntityManager \$em,
        CorePermissions \$security,
        EventDispatcherInterface \$dispatcher,
        UrlGeneratorInterface \$router,
        Translator \$translator,
        UserHelper \$userHelper,
        LoggerInterface \$mauticLogger,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        parent::__construct(\$em, \$security, \$dispatcher, \$router, \$translator, \$userHelper, \$mauticLogger, \$coreParametersHelper);
    }

    /**
     * @param Message \$entity
     * @param bool    \$unlock
     */
    public function saveEntity(\$entity, \$unlock = true): void
    {
        \$isNew = \$entity->isNew();

        parent::saveEntity(\$entity, \$unlock);

        if (!\$isNew) {
            // Update the channels
            \$channels = \$entity->getChannels();
            foreach (\$channels as \$channel) {
                \$channel->setMessage(\$entity);
            }
            \$this->getRepository()->saveEntities(\$channels);
        }
    }

    public function getPermissionBase(): string
    {
        return \x27channel:messages\x27;
    }

    public function getRepository(): ?MessageRepository
    {
        return \$this->em->getRepository(Message::class);
    }

    public function getEntity(\$id = null): ?Message
    {
        if (null === \$id) {
            return new Message();
        }

        return parent::getEntity(\$id);
    }

    /**
     * @param object \$entity
     * @param array  \$options
     *
     * @return \\Symfony\\Component\\Form\\FormInterface<mixed>
     */
    public function createForm(\$entity, FormFactoryInterface \$formFactory, \$action = null, \$options = []): \\Symfony\\Component\\Form\\FormInterface
    {
        if (!empty(\$action)) {
            \$options[\x27action\x27] = \$action;
        }

        return \$formFactory->create(MessageType::class, \$entity, \$options);
    }

    /**
     * @return array
     */
    public function getChannels()
    {
        if (!self::\$channels) {
            \$channels = \$this->channelListHelper->getFeatureChannels(self::CHANNEL_FEATURE);

            // Validate channel configs
            foreach (\$channels as \$channel => \$config) {
                if (!isset(\$config[\x27lookupFormType\x27]) && !isset(\$config[\x27propertiesFormType\x27])) {
                    throw new \\InvalidArgumentException(\x27lookupFormType and/or propertiesFormType are required for channel \x27.\$channel);
                }

                \$label = match (true) {
                    \$this->translator->hasId(\x27mautic.channel.\x27.\$channel)      => \$this->translator->trans(\x27mautic.channel.\x27.\$channel),
                    \$this->translator->hasId(\x27mautic.\x27.\$channel)              => \$this->translator->trans(\x27mautic.\x27.\$channel),
                    \$this->translator->hasId(\x27mautic.\x27.\$channel.\x27.\x27.\$channel) => \$this->translator->trans(\x27mautic.\x27.\$channel.\x27.\x27.\$channel),
                    default                                                   => ucfirst(\$channel),
                };
                \$config[\x27label\x27] = \$label;

                \$channels[\$channel] = \$config;
            }

            self::\$channels = \$channels;
        }

        return self::\$channels;
    }

    /**
     * @param string \$filter
     * @param int    \$limit
     * @param int    \$start
     * @param array  \$options
     */
    public function getLookupResults(\$type, \$filter = \x27\x27, \$limit = 10, \$start = 0, \$options = []): array
    {
        \$results = [];
        switch (\$type) {
            case \x27channel.message\x27:
                \$entities = \$this->getRepository()->getMessageList(
                    \$filter,
                    \$limit,
                    \$start
                );

                foreach (\$entities as \$entity) {
                    \$results[] = [
                        \x27label\x27 => \$entity[\x27name\x27],
                        \x27value\x27 => \$entity[\x27id\x27],
                    ];
                }

                break;
        }

        return \$results;
    }

    public function getMessageChannels(\$messageId): array
    {
        return \$this->getRepository()->getMessageChannels(\$messageId);
    }

    /**
     * @return array
     */
    public function getChannelMessageByChannelId(\$channelId)
    {
        return \$this->getRepository()->getChannelMessageByChannelId(\$channelId);
    }

    public function getLeadStatsPost(\$messageId, \$dateFrom = null, \$dateTo = null, \$channel = null): array
    {
        \$eventLog = \$this->campaignModel->getCampaignLeadEventLogRepository();

        return \$eventLog->getChartQuery(
            [
                \x27type\x27       => \x27message.send\x27,
                \x27dateFrom\x27   => \$dateFrom,
                \x27dateTo\x27     => \$dateTo,
                \x27channel\x27    => \x27channel.message\x27,
                \x27channelId\x27  => \$messageId,
                \x27logChannel\x27 => \$channel,
            ]
        );
    }

    /**
     * @return mixed
     */
    public function getMarketingMessagesEventLogs(\$messageId, \$dateFrom = null, \$dateTo = null)
    {
        \$eventLog = \$this->campaignModel->getCampaignLeadEventLogRepository();

        return \$eventLog->getEventLogs([\x27type\x27 => \x27message.send\x27, \x27dateFrom\x27 => \$dateFrom, \x27dateTo\x27 => \$dateTo, \x27channel\x27 => \x27message\x27, \x27channelId\x27 => \$messageId]);
    }

    /**
     * Get the channel name from the database.
     *
     * @template T of object
     *
     * @param int             \$id
     * @param class-string<T> \$entityName
     * @param string          \$nameColumn
     *
     * @return string|null
     */
    public function getChannelName(\$id, \$entityName, \$nameColumn = \x27name\x27)
    {
        if (!\$id || !\$entityName || !\$nameColumn) {
            return null;
        }

        \$repo = \$this->em->getRepository(\$entityName);
        \$qb   = \$repo->createQueryBuilder(\x27e\x27)
            ->select(\x27e.\x27.\$nameColumn)
            ->where(\x27e.id = :id\x27)
            ->setParameter(\x27id\x27, (int) \$id);
        \$result = \$qb->getQuery()->getOneOrNullResult();

        return \$result[\$nameColumn] ?? null;
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    protected function dispatchEvent(\$action, &\$entity, \$isNew = false, ?Event \$event = null): ?Event
    {
        if (!\$entity instanceof Message) {
            throw new MethodNotAllowedHttpException([\x27Message\x27]);
        }

        switch (\$action) {
            case \x27pre_save\x27:
                \$name = ChannelEvents::MESSAGE_PRE_SAVE;
                break;
            case \x27post_save\x27:
                \$name = ChannelEvents::MESSAGE_POST_SAVE;
                break;
            case \x27pre_delete\x27:
                \$name = ChannelEvents::MESSAGE_PRE_DELETE;
                break;
            case \x27post_delete\x27:
                \$name = ChannelEvents::MESSAGE_POST_DELETE;
                break;
            default:
                return null;
        }

        if (\$this->dispatcher->hasListeners(\$name)) {
            if (empty(\$event)) {
                \$event = new MessageEvent(\$entity, \$isNew);
            }
            \$this->dispatcher->dispatch(\$event, \$name);

            return \$event;
        }

        return null;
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
        return "@bundles/ChannelBundle/Model/MessageModel.php";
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
        return new Source("", "@bundles/ChannelBundle/Model/MessageModel.php", "/var/www/html/mautic/app/bundles/ChannelBundle/Model/MessageModel.php");
    }
}
