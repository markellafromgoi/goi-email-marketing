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

/* @bundles/EmailBundle/Helper/MailHelper.php */
class __TwigTemplate_c80a0f568c09b1c4ebfd159217bc7452 extends Template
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

namespace Mautic\\EmailBundle\\Helper;

use Doctrine\\ORM\\EntityManagerInterface;
use Doctrine\\ORM\\Exception\\ORMException;
use Mautic\\AssetBundle\\Entity\\Asset;
use Mautic\\AssetBundle\\Model\\AssetModel;
use Mautic\\CoreBundle\\Factory\\ModelFactory;
use Mautic\\CoreBundle\\Helper\\ClickthroughHelper;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\CoreBundle\\Helper\\ThemeHelper;
use Mautic\\EmailBundle\\EmailEvents;
use Mautic\\EmailBundle\\Entity\\Copy;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\EmailBundle\\Entity\\Stat;
use Mautic\\EmailBundle\\Event\\EmailSendEvent;
use Mautic\\EmailBundle\\Exception\\InvalidEmailException;
use Mautic\\EmailBundle\\Form\\Type\\ConfigType;
use Mautic\\EmailBundle\\Helper\\DTO\\AddressDTO;
use Mautic\\EmailBundle\\Helper\\Exception\\OwnerNotFoundException;
use Mautic\\EmailBundle\\Mailer\\Exception\\BatchQueueMaxException;
use Mautic\\EmailBundle\\Mailer\\Message\\MauticMessage;
use Mautic\\EmailBundle\\Mailer\\Transport\\TokenTransportInterface;
use Mautic\\EmailBundle\\Model\\EmailModel;
use Mautic\\EmailBundle\\MonitoredEmail\\Mailbox;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\PageBundle\\Model\\RedirectModel;
use Mautic\\PageBundle\\Model\\TrackableModel;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\Mailer\\Exception\\TransportExceptionInterface;
use Symfony\\Component\\Mailer\\MailerInterface;
use Symfony\\Component\\Mailer\\Transport\\TransportInterface;
use Symfony\\Component\\Mime\\Address;
use Symfony\\Component\\Mime\\Exception\\RfcComplianceException;
use Symfony\\Component\\Mime\\Header\\HeaderInterface;
use Symfony\\Component\\Mime\\Header\\MailboxListHeader;
use Symfony\\Component\\Mime\\Header\\UnstructuredHeader;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Contracts\\EventDispatcher\\EventDispatcherInterface;
use Twig\\Environment;

class MailHelper
{
    public const QUEUE_RESET_TO           = \x27RESET_TO\x27;

    public const QUEUE_FULL_RESET         = \x27FULL_RESET\x27;

    public const QUEUE_DO_NOTHING         = \x27DO_NOTHING\x27;

    public const QUEUE_NOTHING_IF_FAILED  = \x27IF_FAILED\x27;

    public const QUEUE_RETURN_ERRORS      = \x27RETURN_ERRORS\x27;

    public const EMAIL_TYPE_TRANSACTIONAL = \x27transactional\x27;

    public const EMAIL_TYPE_MARKETING     = \x27marketing\x27;

    private const DEFAULT_BODY            = [
        \x27content\x27     => \x27\x27,
        \x27contentType\x27 => \x27text/html\x27,
        \x27charset\x27     => null,
    ];

    /**
     * @var TransportInterface
     */
    protected \$transport;

    /**
     * @var bool|MauticMessage
     */
    public \$message;

    protected ?AddressDTO \$from = null;

    protected ?AddressDTO \$systemFrom = null;

    protected ?string \$replyTo = null;

    protected ?string \$systemReplyTo = null;

    protected int \$addressLengthLimit;

    /**
     * @var string
     */
    protected \$returnPath;

    /**
     * @var array
     */
    protected \$errors = [];

    /**
     * @var array|Lead
     */
    protected \$lead;

    /**
     * @var bool
     */
    protected \$internalSend = false;

    protected ?string \$idHash = null;

    /**
     * @var bool
     */
    protected \$idHashState = true;

    /**
     * @var bool
     */
    protected \$appendTrackingPixel = false;

    /**
     * @var array
     */
    protected \$source = [];

    /**
     * @var Email|null
     */
    protected \$email;

    protected ?string \$emailType = null;

    /**
     * @var array
     */
    protected \$globalTokens = [];

    /**
     * @var array
     */
    protected \$eventTokens = [];

    /**
     * Tells the helper that the transport supports tokenized emails (likely HTTP API).
     */
    protected bool \$tokenizationEnabled;

    /**
     * Use queue mode when sending email through this mailer; this requires a transport that supports tokenization and the use of queue/flushQueue.
     *
     * @var bool
     */
    protected \$queueEnabled = false;

    /**
     * @var array
     */
    protected \$queuedRecipients = [];

    /**
     * @var array
     */
    public \$metadata = [];

    /**
     * @var string
     */
    protected \$subject              = \x27\x27;
    private ?string \$subjectInitial = null;

    /**
     * @var string
     */
    protected \$plainText              = \x27\x27;
    private ?string \$plainTextInitial = null;

    /**
     * @var bool
     */
    protected \$plainTextSet = false;

    /**
     * @var array
     */
    protected \$assets = [];

    /**
     * @var array
     */
    protected \$attachedAssets = [];

    /**
     * @var array
     */
    protected \$assetStats = [];

    /**
     * @var array
     */
    protected \$headers = [];

    /**
     * @var array
     */
    protected \$body = self::DEFAULT_BODY;

    /**
     * @var array<?string>
     */
    private ?array \$bodyInitial = null;

    /**
     * Cache for lead owners.
     *
     * @var array
     */
    protected static \$leadOwners = [];

    /**
     * @var bool
     */
    protected \$fatal = false;

    protected bool \$skip = false;

    /**
     * Simply a md5 of the content so that event listeners can easily determine if the content has been changed.
     */
    private ?string \$contentHash = null;

    private array \$copies = [];

    private array \$embedImagesReplaces = [];

    public function __construct(
        private MailerInterface \$mailer,
        private FromEmailHelper \$fromEmailHelper,
        private CoreParametersHelper \$coreParametersHelper,
        private Mailbox \$mailbox,
        private LoggerInterface \$logger,
        private MailHashHelper \$mailHashHelper,
        private RouterInterface \$router,
        private Environment \$twig,
        private ThemeHelper \$themeHelper,
        private PathsHelper \$pathsHelper,
        private EventDispatcherInterface \$dispatcher,
        private RequestStack \$requestStack,
        private EntityManagerInterface \$entityManager,
        private ModelFactory \$modelFactory, // Can not inject EmailModel due to circular reference between MailHelper and EmailModel (even through other classes, like UserModel, SendEmailToContact)
        private AssetModel \$assetModel,
        private TrackableModel \$trackableModel,
        private RedirectModel \$redirectModel,
        private SMimeHelper \$sMimeHelper,
    ) {
        \$this->transport  = \$this->getTransport();
        \$this->returnPath = \$coreParametersHelper->get(\x27mailer_return_path\x27);

        \$systemFromEmail    = (string) \$coreParametersHelper->get(\x27mailer_from_email\x27);
        \$systemReplyToEmail = \$coreParametersHelper->get(\x27mailer_reply_to_email\x27);
        \$systemFromName     = \$this->cleanName(
            \$coreParametersHelper->get(\x27mailer_from_name\x27)
        );
        \$this->addressLengthLimit = (int) \$coreParametersHelper->get(\x27mailer_address_length_limit\x27);
        \$this->setDefaultFrom(false, new AddressDTO(\$systemFromEmail, \$systemFromName));
        \$this->setDefaultReplyTo(\$systemReplyToEmail, \$this->from);

        \$this->message = \$this->getMessageInstance();

        \$this->tokenizationEnabled = \$this->isTokenizationSupported();
    }

    private function isTokenizationSupported(): bool
    {
        if (\$this->sMimeHelper->sMimeSigningEnabled()) {
            return false;
        }

        return \$this->transport instanceof TokenTransportInterface;
    }

    /**
     * @param bool \$cleanSlate
     *
     * @return \$this
     */
    public function getMailer(\$cleanSlate = true)
    {
        \$this->reset(\$cleanSlate);

        return \$this;
    }

    /**
     * Send the message.
     *
     * @param bool \$dispatchSendEvent
     * @param bool \$isQueueFlush      (a tokenized/batch send via API such as Mandrill)
     *
     * @return bool
     */
    public function send(\$dispatchSendEvent = false, \$isQueueFlush = false)
    {
        if (\$this->tokenizationEnabled && !empty(\$this->queuedRecipients) && !\$isQueueFlush) {
            // This transport uses tokenization and queue()/flushQueue() was not used therefore use them in order
            // properly populate metadata for this transport

            if (\$result = \$this->queue(\$dispatchSendEvent)) {
                \$result = \$this->flushQueue([\x27To\x27, \x27Cc\x27, \x27Bcc\x27]);
            }

            return \$result;
        }

        // Set from email
        if (!\$isQueueFlush) {
            \$this->setFromForSingleMessage();
            \$this->setReplyToForSingleMessage(\$this->email);
        } // from is set in flushQueue

        if (empty(\$this->message->getReplyTo()) && !empty(\$this->getReplyTo())) {
            \$this->setMessageReplyTo(\$this->getReplyTo());
        }
        // Set system return path if applicable
        if (!\$isQueueFlush && (\$bounceEmail = \$this->generateBounceEmail())) {
            \$this->message->returnPath(\$bounceEmail);
        } elseif (!empty(\$this->returnPath)) {
            \$this->message->returnPath(\$this->returnPath);
        }

        \$this->dispatchPreSendEvent();
        if (empty(\$this->fatal)) {
            if (!\$isQueueFlush) {
                // Search/replace tokens if this is not a queue flush

                // Generate tokens from listeners
                if (\$dispatchSendEvent) {
                    \$this->dispatchSendEvent();
                }

                // Queue an asset stat if applicable
                \$this->queueAssetDownloadEntry();
            }

            \$this->message->subject(\$this->subject);
            // Only set body if not empty or if plain text is empty - this ensures an empty HTML body does not show for
            // messages only with plain text
            if (!empty(\$this->body[\x27content\x27]) || empty(\$this->plainText)) {
                \$this->message->html(\$this->body[\x27content\x27], \$this->body[\x27charset\x27] ?? \x27utf-8\x27);
            }
            \$this->setMessagePlainText();

            \$this->setMessageHeaders();

            if (!\$isQueueFlush) {
                // Replace token content
                \$tokens = \$this->getTokens();

                if (\$ownerSignature = \$this->fromEmailHelper->getSignature()) {
                    \$tokens[\x27{signature}\x27] = \$ownerSignature;
                }

                if (\$brandName = \$this->coreParametersHelper->get(\x27brand_name\x27)) {
                    \$tokens[\x27{brand=name}\x27] = \$brandName;
                }

                // Set metadata if applicable
                foreach (\$this->queuedRecipients as \$email => \$name) {
                    \$this->message->addMetadata(\$email, \$this->buildMetadata(\$name, \$tokens));
                }

                // Replace tokens
                \$search  = array_keys(\$tokens);
                \$replace = \$tokens;

                self::searchReplaceTokens(\$search, \$replace, \$this->message);
            }

            if (true === \$this->coreParametersHelper->get(\x27mailer_convert_embed_images\x27)) {
                \$this->convertEmbedImages();
            }

            // Attach assets
            /** @var Asset \$asset */
            foreach (\$this->assets as \$asset) {
                if (!in_array(\$asset->getId(), \$this->attachedAssets)) {
                    \$this->attachedAssets[] = \$asset->getId();
                    \$this->attachFile(
                        \$asset->getFilePath(),
                        \$asset->getOriginalFileName(),
                        \$asset->getMime()
                    );
                }
            }

            // Sign the message with S/MIME if enabled
            \$messageToSend = \$this->sMimeHelper->signContent(\$this->message);

            try {
                if (!\$this->skip) {
                    \$this->mailer->send(\$messageToSend);
                    \$this->message->clearMetadata();
                }
                \$this->skip = false;
            } catch (TransportExceptionInterface \$exception) {
                /*
                    The nature of symfony/mailer is working with transactional emails only
                    if a message fails to send, all the contacts on that message will be considered failed
                */
                \$failures = \$this->tokenizationEnabled ? array_keys(\$this->message->getMetadata()) : [];
                // Exception encountered when sending so all recipients are considered failures
                \$this->errors[\x27failures\x27] = array_unique(
                    array_merge(
                        \$failures,
                        array_keys((array) \$this->message->getTo()),
                        array_keys((array) \$this->message->getCc()),
                        array_keys((array) \$this->message->getBcc())
                    )
                );

                \$this->logError(\$exception->getMessage());
            }
        }

        \$error = empty(\$this->errors);

        if (!\$isQueueFlush) {
            \$this->createAssetDownloadEntries();
        } // else handled in flushQueue

        return \$error;
    }

    /**
     * If batching is supported and enabled, the message will be queued and will on be sent upon flushQueue().
     * Otherwise, the message will be sent to the transport immediately.
     *
     * @param bool   \$dispatchSendEvent
     * @param string \$returnMode        What should happen post send/queue to \$this->message after the email send is attempted.
     *                                  Options are:
     *                                  RESET_TO           resets the to recipients and resets errors
     *                                  FULL_RESET         creates a new MauticMessage instance and resets errors
     *                                  DO_NOTHING         leaves the current errors array and MauticMessage instance intact
     *                                  NOTHING_IF_FAILED  leaves the current errors array MauticMessage instance intact if it fails, otherwise reset_to
     *                                  RETURN_ERROR       return an array of [success, \$errors]; only one applicable if message is queued
     *
     * @return bool|array
     */
    public function queue(\$dispatchSendEvent = false, \$returnMode = self::QUEUE_RESET_TO)
    {
        if (\$this->tokenizationEnabled) {
            // Dispatch event to get custom tokens from listeners
            if (\$dispatchSendEvent) {
                \$this->dispatchSendEvent();
            }

            // Metadata has to be set for each recipient
            foreach (\$this->queuedRecipients as \$email => \$name) {
                \$from        = \$this->fromEmailHelper->getFromAddressConsideringOwner(\$this->getFrom(), \$this->lead, \$this->email);
                \$fromAddress = \$from->getEmail();

                \$tokens                = \$this->getTokens();
                \$tokens[\x27{signature}\x27] = \$this->fromEmailHelper->getSignature();

                if (!isset(\$this->metadata[\$fromAddress])) {
                    \$this->metadata[\$fromAddress] = [
                        \x27from\x27     => \$from,
                        \x27contacts\x27 => [],
                    ];
                }

                \$this->metadata[\$fromAddress][\x27contacts\x27][\$email] = \$this->buildMetadata(\$name, \$tokens);
            }

            // Reset recipients
            \$this->queuedRecipients = [];

            // Assume success
            return (self::QUEUE_RETURN_ERRORS) ? [true, []] : true;
        }
        \$success = \$this->send(\$dispatchSendEvent);

        // Reset the message for the next
        \$this->queuedRecipients = [];

        // Reset message
        switch (strtoupper(\$returnMode)) {
            case self::QUEUE_RESET_TO:
                \$this->message->to();
                \$this->clearErrors();
                break;
            case self::QUEUE_NOTHING_IF_FAILED:
                if (\$success) {
                    \$this->message->to();
                    \$this->clearErrors();
                }

                break;
            case self::QUEUE_FULL_RESET:
                \$this->message        = \$this->getMessageInstance();
                \$this->attachedAssets = [];
                \$this->clearErrors();
                break;
            case self::QUEUE_RETURN_ERRORS:
                \$this->message->to();
                \$errors = \$this->getErrors();
                \$this->clearErrors();

                return [\$success, \$errors];
            case self::QUEUE_DO_NOTHING:
            default:
                // Nada

                break;
        }

        return \$success;
    }

    /**
     * Send batched mail to mailer.
     *
     * @param array \$resetEmailTypes Array of email types to clear after flusing the queue
     *
     * @return bool
     */
    public function flushQueue(\$resetEmailTypes = [\x27To\x27, \x27Cc\x27, \x27Bcc\x27])
    {
        // Assume true unless there was a fatal error configuring the mailer because if tokenizationEnabled is false, the send happened in queue()
        \$flushed = empty(\$this->fatal);
        if (\$this->tokenizationEnabled && count(\$this->metadata) && \$flushed) {
            \$errors             = \$this->errors;
            \$errors[\x27failures\x27] = [];
            \$flushed            = false;

            foreach (\$this->metadata as \$metadatum) {
                // Whatever is in the message \"to\" should be ignored as we will send to the contacts grouped by from addresses
                // This prevents mailers such as sparkpost from sending duplicates to contacts
                \$this->message->to();
                \$this->errors = [];

                \$email = \$this->getEmail();

                if (\$email && \$email->getUseOwnerAsMailer()) {
                    \$this->setFrom(\$metadatum[\x27from\x27]->getEmail(), \$metadatum[\x27from\x27]->getName());
                    \$this->setMessageFrom(new AddressDTO(\$metadatum[\x27from\x27]->getEmail(), \$metadatum[\x27from\x27]->getName()));
                } else {
                    \$this->setMessageFrom(\$this->fromEmailHelper->getFrom(\$email));
                }

                foreach (\$metadatum[\x27contacts\x27] as \$email => \$contact) {
                    \$this->message->addMetadata(\$email, \$contact);

                    // Add asset stats if applicable
                    if (!empty(\$contact[\x27leadId\x27])) {
                        \$this->queueAssetDownloadEntry(\$email, \$contact);
                    }
                    \$this->message->to(new Address(\$email, \$contact[\x27name\x27] ?? \x27\x27));
                }

                \$flushed = \$this->send(false, true);

                // Merge errors
                if (isset(\$this->errors[\x27failures\x27])) {
                    \$errors[\x27failures\x27] = array_merge(\$errors[\x27failures\x27], \$this->errors[\x27failures\x27]);
                    unset(\$this->errors[\x27failures\x27]);
                }

                if (!empty(\$this->errors)) {
                    \$errors = array_merge(\$errors, \$this->errors);
                }

                // Clear metadata for the previous recipients
                \$this->message->clearMetadata();
            }

            \$this->errors = \$errors;

            // Clear queued to recipients
            \$this->queuedRecipients = [];
            \$this->metadata         = [];
        }

        foreach (\$resetEmailTypes as \$type) {
            \$this->message->{\$type}();
        }

        return \$flushed;
    }

    /**
     * Resets the mailer.
     *
     * @param bool \$cleanSlate
     */
    public function reset(\$cleanSlate = true): void
    {
        \$this->eventTokens      = [];
        \$this->queuedRecipients = [];
        \$this->errors           = [];
        \$this->lead             = null;
        \$this->idHash           = null;
        \$this->contentHash      = null;
        \$this->internalSend     = false;
        \$this->fatal            = false;
        \$this->idHashState      = true;

        if (\$cleanSlate) {
            \$this->appendTrackingPixel = false;
            \$this->queueEnabled        = false;
            \$this->from                = \$this->getSystemFrom();
            \$this->replyTo             = \$this->getSystemReplyTo();
            \$this->headers             = [];
            \$this->source              = [];
            \$this->assets              = [];
            \$this->globalTokens        = [];
            \$this->attachedAssets      = [];
            \$this->email               = null;
            \$this->copies              = [];
            \$this->message             = \$this->getMessageInstance();
            \$this->subject             = \x27\x27;
            \$this->subjectInitial      = null;
            \$this->plainText           = \x27\x27;
            \$this->plainTextInitial    = null;
            \$this->plainTextSet        = false;
            \$this->body                = self::DEFAULT_BODY;
            \$this->bodyInitial         = null;
        }
    }

    /**
     * Search and replace tokens
     * Adapted from \\Swift_Plugins_DecoratorPlugin.
     *
     * @param array \$search
     * @param array \$replace
     */
    public static function searchReplaceTokens(\$search, \$replace, MauticMessage &\$message): void
    {
        // Body
        \$body         = \$message->getHtmlBody();
        \$bodyReplaced = str_ireplace(\$search, \$replace, (string) \$body, \$updated);
        if (\$updated) {
            \$message->html(\$bodyReplaced);
        }
        unset(\$body, \$bodyReplaced);

        // Subject
        \$subject      = \$message->getSubject();
        \$bodyReplaced = str_ireplace(\$search, \$replace, \$subject, \$updated);

        if (\$updated) {
            \$message->subject(\$bodyReplaced);
        }
        unset(\$subject, \$bodyReplaced);

        // Headers
        /** @var HeaderInterface \$header */
        foreach (\$message->getHeaders()->all() as \$header) {
            // It only makes sense to tokenize headers that can be interpreted as text.
            if (!\$header instanceof UnstructuredHeader) {
                continue;
            }
            \$headerBody   = \$header->getBody();
            \$bodyReplaced = str_ireplace(\$search, \$replace, \$headerBody);
            \$header->setBody(\$bodyReplaced);
        }

        // Parts (plaintext)
        \$textBody     = \$message->getTextBody() ?? \x27\x27;
        \$bodyReplaced = str_ireplace(\$search, \$replace, \$textBody);
        if (\$textBody != \$bodyReplaced) {
            \$textBody = strip_tags(\$bodyReplaced);
            \$message->text(\$textBody);
        }
    }

    public static function getBlankPixel(): string
    {
        return \x27data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=\x27;
    }

    /**
     * Add an attachment to email.
     *
     * @param string \$filePath
     * @param string \$fileName
     * @param string \$contentType
     * @param bool   \$inline
     */
    public function attachFile(\$filePath, \$fileName = null, \$contentType = null, \$inline = false): void
    {
        if (true === \$inline) {
            \$this->message->embedFromPath(\$filePath, \$fileName, \$contentType);

            return;
        }
        \$this->message->attachFromPath(\$filePath, \$fileName, \$contentType);
    }

    /**
     * @param int|Asset \$asset
     */
    public function attachAsset(\$asset): void
    {
        if (!\$asset instanceof Asset) {
            \$asset = \$this->assetModel->getEntity(\$asset);

            if (null == \$asset) {
                return;
            }
        }

        if (\$asset->isPublished()) {
            \$asset->setUploadDir(\$this->coreParametersHelper->get(\x27upload_dir\x27));
            \$this->assets[\$asset->getId()] = \$asset;
        }
    }

    /**
     * Use a template as the body.
     *
     * @param string \$template
     * @param array  \$vars
     * @param bool   \$returnContent
     *
     * @return void|string
     */
    public function setTemplate(\$template, \$vars = [], \$returnContent = false, \$charset = null)
    {
        \$content = \$this->twig->render(\$template, \$vars);

        unset(\$vars);

        if (\$returnContent) {
            return \$content;
        }

        \$this->setBody(\$content, \x27text/html\x27, \$charset);
        unset(\$content);
    }

    public function setSubject(\$subject): void
    {
        \$this->subject = \$subject;
    }

    /**
     * @return string
     */
    public function getSubject()
    {
        return \$this->subject;
    }

    /**
     * Set a plain text part.
     */
    public function setPlainText(\$content): void
    {
        \$this->plainText = \$content;

        // Update the identifier for the content
        \$this->contentHash = md5(\$this->body[\x27content\x27].\$this->plainText);
    }

    /**
     * @return string
     */
    public function getPlainText()
    {
        return \$this->plainText;
    }

    /**
     * Set plain text for \$this->message, replacing if necessary.
     */
    protected function setMessagePlainText()
    {
        if (\$this->tokenizationEnabled && \$this->plainTextSet) {
            // No need to find and replace since tokenization happens at the transport level

            return;
        }
        \$this->message->text(\$this->plainText);
        \$this->plainTextSet = true;
    }

    /**
     * @param string \$contentType
     * @param bool   \$ignoreTrackingPixel
     */
    public function setBody(\$content, \$contentType = \x27text/html\x27, \$charset = null, \$ignoreTrackingPixel = false): void
    {
        if (!\$ignoreTrackingPixel && \$this->coreParametersHelper->get(\x27mailer_append_tracking_pixel\x27)) {
            // Append tracking pixel
            \$trackingImg = \x27<img height=\"1\" width=\"1\" src=\"{tracking_pixel}\" alt=\"\" />\x27;
            if (str_contains((string) \$content, \x27</body>\x27)) {
                \$content = str_replace(\x27</body>\x27, \$trackingImg.\x27</body>\x27, \$content);
            } else {
                \$content .= \$trackingImg;
            }
        }

        // Update the identifier for the content
        \$this->contentHash = md5(\$content.\$this->plainText);

        \$this->body = [
            \x27content\x27     => \$content,
            \x27contentType\x27 => \$contentType,
            \x27charset\x27     => \$charset,
        ];
    }

    private function convertEmbedImages(): void
    {
        \$content = \$this->message->getHtmlBody();
        \$matches = [];
        \$content = strtr(\$content, \$this->embedImagesReplaces);
        \$tokens  = \$this->getTokens();
        if (preg_match_all(\x27/<img.+?src=[\\\"\\\x27](.+?)[\\\"\\\x27].*?>/i\x27, \$content, \$matches) > 0) {
            foreach (\$matches[1] as \$match) {
                // skip items that already embedded, or have token {tracking_pixel}
                if (str_contains(\$match, \x27cid:\x27) || str_contains(\$match, \x27{tracking_pixel}\x27) || array_key_exists(\$match, \$this->embedImagesReplaces)) {
                    continue;
                }

                // skip images with tracking pixel that are already replaced.
                if (isset(\$tokens[\x27{tracking_pixel}\x27]) && \$match === \$tokens[\x27{tracking_pixel}\x27]) {
                    continue;
                }

                \$path = \$match;
                // if the path contains the site url, make it an absolute path, so it can be fetched.
                if (str_starts_with(\$match, \$this->coreParametersHelper->get(\x27site_url\x27))) {
                    \$path = str_replace(\$this->coreParametersHelper->get(\x27site_url\x27), \x27\x27, \$match);
                    \$path = \$this->pathsHelper->getSystemPath(\x27root\x27, true).\$path;
                }

                if (\$imageContent = file_get_contents(\$path)) {
                    \$this->message->embed(\$imageContent, md5(\$match));
                    \$this->embedImagesReplaces[\$match] = \x27cid:\x27.md5(\$match);
                }
            }
            \$content = strtr(\$content, \$this->embedImagesReplaces);
        }

        \$this->message->html(\$content);
    }

    /**
     * Get a copy of the raw body.
     *
     * @return mixed
     */
    public function getBody()
    {
        return \$this->body[\x27content\x27];
    }

    /**
     * Return the content identifier.
     *
     * @return string
     */
    public function getContentHash()
    {
        return \$this->contentHash;
    }

    /**
     * Set to address(es).
     */
    public function setTo(\$addresses, \$name = null): bool
    {
        \$name = \$this->cleanName(\$name);

        if (!is_array(\$addresses)) {
            \$addresses = [\$addresses => \$name];
        } elseif (0 === array_keys(\$addresses)[0]) {
            // We need an array of \$email => \$name pairs
            \$addresses = array_reduce(\$addresses, function (\$address, \$item) use (\$name) {
                \$address[\$item] = \$name;

                return \$address;
            }, []);
        }

        \$this->checkBatchMaxRecipients(count(\$addresses));

        // Convert to array of Address objects
        \$toAddresses = array_map(fn (string \$address, ?string \$name): Address => new Address(\$address, \$name ?? \x27\x27), array_keys(\$addresses), \$addresses);

        try {
            \$this->message->to(...\$toAddresses);
            \$this->queuedRecipients = array_merge(\$this->queuedRecipients, \$addresses);

            return true;
        } catch (\\Exception \$e) {
            \$this->logError(\$e, \x27to\x27);

            return false;
        }
    }

    /**
     * Add to address.
     *
     * @param string      \$address
     * @param string|null \$name
     */
    public function addTo(\$address, \$name = null): bool
    {
        \$this->checkBatchMaxRecipients();

        try {
            \$fullAddress          = (new AddressDTO(\$address, \$name))->toMailerAddress();
            \$encodedAddressLength = strlen((new MailboxListHeader(\x27To\x27, [\$fullAddress]))->getBodyAsString());

            if (\$encodedAddressLength > \$this->addressLengthLimit) {
                // When encoded address with name length doesn\x27t meet the limit, use only the email
                \$shortAddress = (new AddressDTO(\$address))->toMailerAddress();
                \$this->message->addTo(\$shortAddress);
            } else {
                \$this->message->addTo(\$fullAddress);
            }
            \$this->queuedRecipients[\$address] = \$name;

            return true;
        } catch (\\Exception \$e) {
            \$this->logError(\$e, \x27to\x27);

            return false;
        }
    }

    /**
     * Helper method to set CC or BCC recipients.
     *
     * @param string                    \$type      Type of recipient (cc or bcc)
     * @param array<string|int,?string> \$addresses Array of emails as values or keys
     * @param ?string                   \$name      Default name for addresses without specified names
     */
    private function setRecipients(string \$type, \$addresses, \$name = null): bool
    {
        \$this->checkBatchMaxRecipients(count(\$addresses), \$type);

        try {
            \$recipientAddresses = [];

            foreach (\$addresses as \$key => \$value) {
                // Check if we have an indexed array (numeric keys)
                if (is_numeric(\$key)) {
                    \$address     = \$value;
                    \$addressName = \$name;
                } else {
                    // We have an associative array (email => name)
                    \$address     = \$key;
                    \$addressName = \$value ?: \$name; // Use provided name or default
                }

                \$recipientAddresses[] = (new AddressDTO(\$address, \$addressName))->toMailerAddress();
            }

            if (\x27cc\x27 === \$type) {
                \$this->message->cc(...\$recipientAddresses);
            } else {
                \$this->message->bcc(...\$recipientAddresses);
            }

            return true;
        } catch (\\Exception \$e) {
            \$this->logError(\$e, \$type);

            return false;
        }
    }

    /**
     * Set CC address(es).
     *
     * @param array<string|int,?string> \$addresses Array of emails as values or keys
     * @param ?string                   \$name      Default name for addresses without specified names
     */
    public function setCc(\$addresses, \$name = null): bool
    {
        return \$this->setRecipients(\x27cc\x27, \$addresses, \$name);
    }

    /**
     * Add cc address.
     *
     * @param string  \$address
     * @param ?string \$name
     */
    public function addCc(\$address, \$name = null): bool
    {
        \$this->checkBatchMaxRecipients(1, \x27cc\x27);

        try {
            \$this->message->addCc((new AddressDTO(\$address, \$name ?? \x27\x27))->toMailerAddress());

            return true;
        } catch (\\Exception \$e) {
            \$this->logError(\$e, \x27cc\x27);

            return false;
        }
    }

    /**
     * Set BCC address(es).
     *
     * @param array<string|int,?string> \$addresses Array of emails as values or keys
     * @param ?string                   \$name      Default name for addresses without specified names
     */
    public function setBcc(\$addresses, \$name = null): bool
    {
        return \$this->setRecipients(\x27bcc\x27, \$addresses, \$name);
    }

    /**
     * Add bcc address.
     *
     * @param string  \$address
     * @param ?string \$name
     */
    public function addBcc(\$address, \$name = null): bool
    {
        \$this->checkBatchMaxRecipients(1, \x27bcc\x27);

        try {
            \$this->message->addBcc((new AddressDTO(\$address, \$name))->toMailerAddress());

            return true;
        } catch (\\Exception \$e) {
            \$this->logError(\$e, \x27bcc\x27);

            return false;
        }
    }

    /**
     * @param int    \$toBeAdded
     * @param string \$type
     *
     * @throws BatchQueueMaxException
     */
    protected function checkBatchMaxRecipients(\$toBeAdded = 1, \$type = \x27to\x27)
    {
        if (\$this->queueEnabled && \$this->transport instanceof TokenTransportInterface) {
            // Check if max batching has been hit
            \$maxAllowed = \$this->transport->getMaxBatchLimit();

            if (\$maxAllowed > 0) {
                \$currentCount = \$this->transport->getBatchRecipientCount(\$this->message, \$toBeAdded, \$type);
                if (\$currentCount > \$maxAllowed) {
                    throw new BatchQueueMaxException();
                }
            }
        }
    }

    /**
     * Set reply to address(es) for this mailer instance.
     *
     * @param array<string>|string \$addresses
     * @param string               \$name
     */
    public function setReplyTo(\$addresses, \$name = null): void
    {
        \$this->replyTo = \$addresses;
    }

    /**
     * Set Reply to for the current message we are sending. Can be in the middle of the sending loop.
     */
    private function setMessageReplyTo(string \$addresses, ?string \$name = null): void
    {
        if (str_contains(\$addresses, \x27,\x27)) {
            \$addresses = explode(\x27,\x27, \$addresses);
        }

        try {
            foreach ((array) \$addresses as \$address) {
                \$this->message->replyTo((new AddressDTO(\$address, \$name))->toMailerAddress());
            }
        } catch (\\Exception \$e) {
            \$this->logError(\$e, \x27reply to\x27);
        }
    }

    /**
     * Set a custom return path.
     *
     * @param string \$address
     */
    public function setReturnPath(\$address): void
    {
        try {
            \$this->message->returnPath(\$address);
        } catch (\\Exception \$e) {
            \$this->logError(\$e, \x27return path\x27);
        }
    }

    /**
     * Sets FROM for the mailer which can overwrite the system default.
     *
     * @param string|array \$fromEmail
     * @param string       \$fromName
     */
    public function setFrom(\$fromEmail, \$fromName = null): void
    {
        if (is_array(\$fromEmail)) {
            \$this->from = AddressDTO::fromAddressArray(\$fromEmail);
            \$this->from->setName(\$fromName);
        } else {
            \$this->from = new AddressDTO(\$fromEmail, \$fromName);
        }
    }

    /**
     * Sets FROM for the concreste message that we are currently sending. Can be in the middle of the loop of sending.
     */
    private function setMessageFrom(AddressDTO \$from): void
    {
        try {
            \$this->message->from(\$from->toMailerAddress());
            \$this->message->sender(\$from->toMailerAddress());
        } catch (\\Exception \$e) {
            \$this->logError(\$e, \x27from\x27);
        }
    }

    /**
     * @return string|null
     */
    public function getIdHash()
    {
        return \$this->idHash;
    }

    /**
     * @param string|null \$idHash
     * @param bool        \$statToBeGenerated Pass false if a stat entry is not to be created
     */
    public function setIdHash(\$idHash = null, \$statToBeGenerated = true): void
    {
        if (null === \$idHash) {
            \$idHash = str_replace(\x27.\x27, \x27\x27, uniqid(\x27\x27, true));
        }

        \$this->idHash      = \$idHash;
        \$this->idHashState = \$statToBeGenerated;

        // Append pixel to body before send
        \$this->appendTrackingPixel = true;

        // Add the trackingID to the \$message object in order to update the stats if the email failed to send
        \$this->message->updateLeadIdHash(\$idHash);
    }

    /**
     * @return array|Lead
     */
    public function getLead()
    {
        return \$this->lead;
    }

    /**
     * @param array|Lead \$lead
     */
    public function setLead(\$lead, \$interalSend = false): void
    {
        \$this->lead         = \$lead;
        \$this->internalSend = \$interalSend;
    }

    /**
     * Check if this is not being send directly to the lead.
     *
     * @return bool
     */
    public function isInternalSend()
    {
        return \$this->internalSend;
    }

    /**
     * @return array
     */
    public function getSource()
    {
        return \$this->source;
    }

    /**
     * @param array \$source
     */
    public function setSource(\$source): void
    {
        \$this->source = \$source;
    }

    public function getEmailType(): ?string
    {
        return \$this->emailType;
    }

    public function setEmailType(?string \$emailType): void
    {
        \$this->emailType = \$emailType;
    }

    /**
     * @return Email|null
     */
    public function getEmail()
    {
        return \$this->email;
    }

    /**
     * @param bool  \$allowBcc            Honor BCC if set in email
     * @param array \$assetAttachments    Assets to send
     * @param bool  \$ignoreTrackingPixel Do not append tracking pixel HTML
     *
     * @return bool Returns false if there were errors with the email configuration
     */
    public function setEmail(Email \$email, \$allowBcc = true, \$assetAttachments = [], \$ignoreTrackingPixel = false): bool
    {
        if (\$this->coreParametersHelper->get(ConfigType::MINIFY_EMAIL_HTML)) {
            \$email->setCustomHtml(InputHelper::minifyHTML(\$email->getCustomHtml()));
        }

        \$this->email = \$email;

        \$subject = \$email->getSubject();

        // Set message settings from the email
        \$this->setSubject(\$subject);

        if (\$allowBcc) {
            \$bccAddress = \$email->getBccAddress();
            if (!empty(\$bccAddress)) {
                \$addresses = array_fill_keys(array_map(\x27trim\x27, explode(\x27,\x27, \$bccAddress)), null);
                foreach (\$addresses as \$bccAddress => \$name) {
                    \$this->addBcc(\$bccAddress, \$name);
                }
            }
        }

        if (\$plainText = \$email->getPlainText()) {
            \$this->setPlainText(\$plainText);
        }

        \$template   = \$email->getTemplate();
        \$customHtml = \$email->getCustomHtml();
        // Process emails created by Mautic v1
        if (empty(\$customHtml) && \$template) {
            \$logicalName = \$this->themeHelper->checkForTwigTemplate(\x27@themes/\x27.\$template.\x27/html/email.html.twig\x27);

            \$customHtml = \$this->themeHelper->renderThemeTemplate(\$logicalName, [
                \x27content\x27  => \$email->getContent(),
                \x27email\x27    => \$email,
                \x27template\x27 => \$template,
            ]);
        }

        \$this->setBody(\$customHtml, \x27text/html\x27, null, \$ignoreTrackingPixel);

        // Reset attachments
        \$this->assets = \$this->attachedAssets = [];
        if (empty(\$assetAttachments)) {
            if (\$assets = \$email->getAssetAttachments()) {
                foreach (\$assets as \$asset) {
                    \$this->attachAsset(\$asset);
                }
            }
        } else {
            foreach (\$assetAttachments as \$asset) {
                \$this->attachAsset(\$asset);
            }
        }

        // Set custom headers
        if (\$headers = \$email->getHeaders()) {
            // HTML decode headers
            \$headers = array_map(\x27html_entity_decode\x27, \$headers);

            foreach (\$headers as \$name => \$value) {
                \$this->addCustomHeader(\$name, \$value);
            }
        }

        return empty(\$this->errors);
    }

    /**
     * Set custom headers.
     *
     * @param bool \$merge
     */
    public function setCustomHeaders(array \$headers, \$merge = true): void
    {
        if (\$merge) {
            \$this->headers = array_merge(\$this->headers, \$headers);

            return;
        }

        \$this->headers = \$headers;
    }

    public function addCustomHeader(\$name, \$value): void
    {
        \$this->headers[\$name] = \$value;
    }

    public function getCustomHeaders(): array
    {
        \$headers = array_merge(\$this->headers, \$this->getSystemHeaders());

        // Personal and transactional emails do not contain unsubscribe header
        \$email = \$this->getEmail();
        if (empty(\$email) || self::EMAIL_TYPE_TRANSACTIONAL === \$this->getEmailType()) {
            return \$headers;
        }

        \$listUnsubscribeHeader = \$this->getUnsubscribeHeader();
        if (\$listUnsubscribeHeader) {
            if (!empty(\$headers[\x27List-Unsubscribe\x27])) {
                if (!str_contains(\$headers[\x27List-Unsubscribe\x27], \$listUnsubscribeHeader)) {
                    // Ensure Mautic\x27s is always part of this header
                    \$headers[\x27List-Unsubscribe\x27] = \$listUnsubscribeHeader.\x27,\x27.\$headers[\x27List-Unsubscribe\x27];
                }
            } else {
                \$headers[\x27List-Unsubscribe\x27] = \$listUnsubscribeHeader;
            }
            \$headers[\x27List-Unsubscribe-Post\x27] = \x27List-Unsubscribe=One-Click\x27;
        }

        return \$headers;
    }

    /**
     * @return bool|string
     */
    private function getUnsubscribeHeader()
    {
        if (\$this->idHash) {
            \$lead    = \$this->getLead();
            \$toEmail = null;
            if (is_array(\$lead) && array_key_exists(\x27email\x27, \$lead) && is_string(\$lead[\x27email\x27])) {
                \$toEmail = \$lead[\x27email\x27];
            } elseif (\$lead instanceof Lead && is_string(\$lead->getEmail())) {
                \$toEmail = \$lead->getEmail();
            }

            if (\$toEmail) {
                \$unsubscribeHash = \$this->mailHashHelper->getEmailHash(\$toEmail);
                \$url             = \$this->router->generate(\x27mautic_email_unsubscribe\x27,
                    [\x27idHash\x27 => \$this->idHash, \x27urlEmail\x27 => \$toEmail, \x27secretHash\x27 => \$unsubscribeHash],
                    UrlGeneratorInterface::ABSOLUTE_URL
                );
            } else {
                \$url             = \$this->router->generate(\x27mautic_email_unsubscribe\x27,
                    [\x27idHash\x27 => \$this->idHash],
                    UrlGeneratorInterface::ABSOLUTE_URL
                );
            }

            return \"<\$url>\";
        }

        if (!empty(\$this->queuedRecipients) || !empty(\$this->lead)) {
            return \x27<{unsubscribe_url}>\x27;
        }

        return false;
    }

    /**
     * Append tokens.
     */
    public function addTokens(array \$tokens): void
    {
        \$this->globalTokens = array_merge(\$this->globalTokens, \$tokens);
    }

    public function setTokens(array \$tokens): void
    {
        \$this->globalTokens = \$tokens;
    }

    /**
     * @return mixed[]
     */
    public function getTokens(): array
    {
        \$tokens = array_merge(\$this->globalTokens, \$this->eventTokens);

        // Include the tracking pixel token as it\x27s auto appended to the body
        if (\$this->appendTrackingPixel) {
            \$tokens[\x27{tracking_pixel}\x27] = \$this->router->generate(
                \x27mautic_email_tracker\x27,
                [
                    \x27idHash\x27 => \$this->idHash,
                ],
                UrlGeneratorInterface::ABSOLUTE_URL
            ).\x27?ct=\x27.ClickthroughHelper::encodeArrayForUrl([\x27sent_time\x27 => time()]);
        } else {
            \$tokens[\x27{tracking_pixel}\x27] = self::getBlankPixel();
        }

        return \$tokens;
    }

    /**
     * @return array
     */
    public function getGlobalTokens()
    {
        return \$this->globalTokens;
    }

    /**
     * Parses html into basic plaintext.
     *
     * @param string \$content
     */
    public function parsePlainText(\$content = null): void
    {
        if (null == \$content) {
            if (!\$content = \$this->message->getHtmlBody()) {
                \$content = \$this->body[\x27content\x27];
            }
        }

        \$request = \$this->requestStack->getMainRequest();
        if (null !== \$request) {
            \$baseUrl = \$request->getSchemeAndHttpHost().\$request->getBasePath();
        } else {
            \$baseUrl = \$this->coreParametersHelper->get(\x27site_url\x27);
        }

        \$parser  = new PlainTextHelper([
            \x27base_url\x27 => \$baseUrl,
        ]);

        \$this->plainText = \$parser->setHtml(\$content)->getText();
    }

    /**
     * Enables queue mode if the transport supports tokenization.
     *
     * @param bool \$enabled
     */
    public function enableQueue(\$enabled = true): void
    {
        if (\$this->tokenizationEnabled) {
            \$this->queueEnabled = \$enabled;
        }
    }

    /**
     * Dispatch send event to generate tokens.
     */
    public function dispatchSendEvent(): void
    {
        if (null === \$this->bodyInitial) {
            \$this->bodyInitial = \$this->body;
        }

        if (null === \$this->plainTextInitial) {
            \$this->plainTextInitial = \$this->plainText;
        }

        if (null === \$this->subjectInitial) {
            \$this->subjectInitial = \$this->subject;
        }

        // Reset body, text, subject and tokens, so the latter listeners use the same data as the former ones.
        \$this->setBody(\$this->bodyInitial[\x27content\x27], \$this->bodyInitial[\x27contentType\x27], \$this->bodyInitial[\x27charset\x27], true);
        \$this->setPlainText(\$this->plainTextInitial);
        \$this->setSubject(\$this->subjectInitial);
        \$this->eventTokens = [];

        \$event = new EmailSendEvent(\$this);
        \$this->dispatcher->dispatch(\$event, EmailEvents::EMAIL_ON_SEND);
        \$this->eventTokens = \$event->getTokens(false);
    }

    /**
     * Log exception.
     */
    protected function logError(\$error, \$context = null)
    {
        if (\$error instanceof \\Exception) {
            \$exceptionContext = [\x27exception\x27 => \$error];
            \$errorMessage     = \$error->getMessage();
            \$error            = (\x27dev\x27 === MAUTIC_ENV) ? (string) \$error : \$errorMessage;

            // Clean up the error message
            \$errorMessage = trim(preg_replace(\x27/(.*?)Log data:(.*)\$/is\x27, \x27\$1\x27, \$errorMessage));

            \$this->fatal = true;
        } else {
            \$exceptionContext = [];
            \$errorMessage     = trim(\$error);
        }

        if (\$context) {
            \$error .= \" (\$context)\";

            if (\x27send\x27 === \$context) {
                \$error .= \x27; \x27.implode(\x27, \x27, \$this->errors[\x27failures\x27]);
            }
        }

        \$this->errors[] = \$errorMessage;

        \$this->logger->log(\x27error\x27, \x27[MAIL ERROR] \x27.\$error, \$exceptionContext);
    }

    /**
     * Get list of errors.
     *
     * @param bool \$reset Resets the error array in preparation for the next mail send or else it\x27ll fail
     *
     * @return array
     */
    public function getErrors(\$reset = true)
    {
        \$errors = \$this->errors;

        if (\$reset) {
            \$this->clearErrors();
        }

        return \$errors;
    }

    /**
     * Clears the errors from a previous send.
     */
    public function clearErrors(): void
    {
        \$this->errors = [];
        \$this->fatal  = false;
    }

    /**
     * @return TransportInterface
     */
    public function getTransport()
    {
        \$reflectedMailer     = new \\ReflectionClass(\$this->mailer);
        \$reflectedTransports = \$reflectedMailer->getProperty(\x27transport\x27);
        \$allTransports       = \$reflectedTransports->getValue(\$this->mailer);

        \$reflectedTransports = new \\ReflectionClass(\$allTransports);
        \$reflectedTransport  = \$reflectedTransports->getProperty(\x27transports\x27);

        \$currentTransport = \$reflectedTransport->getValue(\$allTransports);

        return \$currentTransport[\x27main\x27];
    }

    /**
     * Creates a download stat for the asset.
     */
    protected function createAssetDownloadEntries()
    {
        // Nothing was sent out so bail
        if (\$this->fatal || empty(\$this->assetStats)) {
            return;
        }

        if (isset(\$this->errors[\x27failures\x27])) {
            // Remove the failures from the asset queue
            foreach (\$this->errors[\x27failures\x27] as \$failed) {
                unset(\$this->assetStats[\$failed]);
            }
        }

        // Create a download entry if there is an Asset attachment
        if (!empty(\$this->assetStats)) {
            foreach (\$this->assets as \$asset) {
                foreach (\$this->assetStats as \$stat) {
                    \$this->assetModel->trackDownload(
                        \$asset,
                        null,
                        200,
                        \$stat
                    );
                }

                \$this->assetModel->upDownloadCount(\$asset, count(\$this->assetStats), true);
            }
        }

        // Reset the stat
        \$this->assetStats = [];
    }

    /**
     * Queues the details to note if a lead received an asset if no errors are generated.
     */
    protected function queueAssetDownloadEntry(\$contactEmail = null, ?array \$metadata = null)
    {
        if (\$this->internalSend || empty(\$this->assets)) {
            return;
        }

        if (null === \$contactEmail) {
            if (!\$this->lead) {
                return;
            }

            \$contactEmail = \$this->lead[\x27email\x27];
            \$contactId    = \$this->lead[\x27id\x27];
            \$emailId      = \$this->email->getId();
            \$idHash       = \$this->idHash;
        } else {
            \$contactId = \$metadata[\x27leadId\x27];
            \$emailId   = \$metadata[\x27emailId\x27];
            \$idHash    = \$metadata[\x27hashId\x27];
        }

        \$this->assetStats[\$contactEmail] = [
            \x27lead\x27        => \$contactId,
            \x27email\x27       => \$emailId,
            \x27source\x27      => [\x27email\x27, \$emailId],
            \x27tracking_id\x27 => \$idHash,
        ];
    }

    /**
     * Returns if the mailer supports and is in tokenization mode.
     *
     * @return bool
     */
    public function inTokenizationMode()
    {
        return \$this->tokenizationEnabled;
    }

    /**
     * @return \\Mautic\\PageBundle\\Entity\\Redirect|object|null
     */
    public function getTrackableLink(\$url)
    {
        // Ensure a valid URL and that it has not already been found
        if (!str_starts_with(\$url, \x27http\x27) && !str_starts_with(\$url, \x27ftp\x27)) {
            return null;
        }

        if (\$this->email) {
            // Get a Trackable which is channel aware
            \$trackable = \$this->trackableModel->getTrackableByUrl(\$url, \x27email\x27, \$this->email->getId());

            return \$trackable->getRedirect();
        }

        return \$this->redirectModel->getRedirectByUrl(\$url);
    }

    /**
     * Create an email stat.
     *
     * @param bool|true   \$persist
     * @param string|null \$emailAddress
     */
    public function createEmailStat(\$persist = true, \$emailAddress = null, \$listId = null): Stat
    {
        \$stat = new Stat();
        \$stat->setDateSent(new \\DateTime());
        \$emailExists = \$this->email && \$this->email->getId();

        if (\$emailExists) {
            \$stat->setEmail(\$this->email);
        }

        // Note if a lead
        if (null !== \$this->lead) {
            try {
                \$stat->setLead(\$this->entityManager->getReference(Lead::class, \$this->lead[\x27id\x27]));
            } catch (ORMException) {
                // keep IDE happy
            }
            \$emailAddress = \$this->lead[\x27email\x27];
        }

        // Find email if applicable
        if (null === \$emailAddress) {
            // Use the last address set
            \$emailAddresses = \$this->message->getTo();

            if (count(\$emailAddresses)) {
                \$emailAddress = array_key_last(\$emailAddresses);
            }
        }
        \$stat->setEmailAddress(\$emailAddress);

        // Note if sent from a lead list
        if (null !== \$listId) {
            try {
                \$stat->setList(\$this->entityManager->getReference(\\Mautic\\LeadBundle\\Entity\\LeadList::class, \$listId));
            } catch (ORMException) {
                // keep IDE happy
            }
        }

        \$stat->setTrackingHash(\$this->idHash);
        if (!empty(\$this->source)) {
            \$stat->setSource(\$this->source[0]);
            \$stat->setSourceId(\$this->source[1]);
        }

        \$stat->setTokens(\$this->getTokens());

        \$emailModel = \$this->modelFactory->getModel(EmailModel::class);
        \\assert(\$emailModel instanceof EmailModel);

        // Save a copy of the email - use email ID if available simply to prevent from having to rehash over and over
        \$id = \$emailExists ? \$this->email->getId() : md5(\$this->subject.\$this->body[\x27content\x27]);
        if (!isset(\$this->copies[\$id])) {
            \$hash = (32 !== strlen(\$id)) ? md5(\$this->subject.\$this->body[\x27content\x27]) : \$id;

            \$copy        = \$emailModel->getCopyRepository()->findByHash(\$hash);
            \$copyCreated = false;
            if (null === \$copy) {
                \$contentToPersist = strtr(\$this->body[\x27content\x27], array_flip(\$this->embedImagesReplaces));
                if (!\$emailModel->getCopyRepository()->saveCopy(\$hash, \$this->subject, \$contentToPersist, \$this->plainText)) {
                    // Try one more time to find the ID in case there was overlap when creating
                    \$copy = \$emailModel->getCopyRepository()->findByHash(\$hash);
                } else {
                    \$copyCreated = true;
                }
            }

            if (\$copy || \$copyCreated) {
                \$this->copies[\$id] = \$hash;
            }
        }

        if (isset(\$this->copies[\$id])) {
            try {
                \$stat->setStoredCopy(\$this->entityManager->getReference(Copy::class, \$this->copies[\$id]));
            } catch (ORMException) {
                // keep IDE happy
            }
        }

        if (\$persist) {
            \$emailModel->saveEmailStat(\$stat);
        }

        return \$stat;
    }

    /**
     * Check to see if a monitored email box is enabled and configured.
     *
     * @return bool|array
     */
    public function isMontoringEnabled(\$bundleKey, \$folderKey)
    {
        if (\$this->mailbox->isConfigured(\$bundleKey, \$folderKey)) {
            return \$this->mailbox->getMailboxSettings();
        }

        return false;
    }

    /**
     * Generate bounce email for the lead.
     *
     * @return bool|string
     */
    public function generateBounceEmail(\$idHash = null)
    {
        \$monitoredEmail = false;

        if (\$settings = \$this->isMontoringEnabled(\x27EmailBundle\x27, \x27bounces\x27)) {
            // Append the bounce notation
            [\$email, \$domain] = explode(\x27@\x27, \$settings[\x27address\x27]);
            \$email .= \x27+bounce\x27;
            if (\$idHash || \$this->idHash) {
                \$email .= \x27_\x27.(\$idHash ?: \$this->idHash);
            }
            \$monitoredEmail = \$email.\x27@\x27.\$domain;
        }

        return \$monitoredEmail;
    }

    /**
     * Generate an unsubscribe email for the lead.
     *
     * @return bool|string
     */
    public function generateUnsubscribeEmail(\$idHash = null)
    {
        \$monitoredEmail = false;

        if (\$settings = \$this->isMontoringEnabled(\x27EmailBundle\x27, \x27unsubscribes\x27)) {
            // Append the bounce notation
            [\$email, \$domain] = explode(\x27@\x27, \$settings[\x27address\x27]);
            \$email .= \x27+unsubscribe\x27;
            if (\$idHash || \$this->idHash) {
                \$email .= \x27_\x27.(\$idHash ?: \$this->idHash);
            }
            \$monitoredEmail = \$email.\x27@\x27.\$domain;
        }

        return \$monitoredEmail;
    }

    /**
     * Clean the name - if empty, set as null to ensure pretty headers.
     *
     * @return string|null
     */
    protected function cleanName(\$name)
    {
        if (null === \$name) {
            return \$name;
        }

        \$name = trim(html_entity_decode(\$name, ENT_QUOTES));

        // If empty, replace with null so that email clients do not show empty name because of To: \x27\x27 <email@domain.com>
        if (empty(\$name)) {
            \$name = null;
        }

        return \$name;
    }

    /**
     * @return array<string,string>
     */
    private function getSystemHeaders(): array
    {
        /**
         * This section is stopped, because it is preventing global headers from being merged
         *         if (\$this->email) {
         *           // We are purposively ignoring system headers if using an Email entity
         *           return [];
         *      }.
         */
        if (!\$systemHeaders = \$this->coreParametersHelper->get(\x27mailer_custom_headers\x27, [])) {
            return [];
        }

        // HTML decode headers
        \$systemHeaders = array_map(\x27html_entity_decode\x27, \$systemHeaders);

        return \$systemHeaders;
    }

    /**
     * Merge system headers into custom headers if applicable.
     */
    private function setMessageHeaders(): void
    {
        \$headers = \$this->getCustomHeaders();

        // Set custom headers
        if (!empty(\$headers)) {
            \$tokens = \$this->getTokens();
            // Replace tokens
            \$messageHeaders = \$this->message->getHeaders();
            foreach (\$headers as \$headerKey => \$headerValue) {
                \$headerValue = str_ireplace(array_keys(\$tokens), \$tokens, \$headerValue);

                if (!\$headerValue) {
                    \$messageHeaders->remove(\$headerKey);
                    continue;
                }

                try {
                    if (in_array(strtolower(\$headerKey), [\x27from\x27, \x27to\x27, \x27cc\x27, \x27bcc\x27, \x27reply-to\x27])) {
                        // Handling headers that require MailboxListHeader
                        \$headerValue = array_map(fn (\$address): Address => new Address(\$address),
                            explode(\x27,\x27, \$headerValue));
                    }
                    if (\$messageHeaders->has(\$headerKey)) {
                        \$header = \$messageHeaders->get(\$headerKey);
                        \$header->setBody(\$headerValue);
                    } else {
                        \$messageHeaders->addHeader(\$headerKey, \$headerValue);
                    }
                } catch (RfcComplianceException) {
                    \$messageHeaders->remove(\$headerKey);
                }
            }
        }

        if (array_key_exists(\x27List-Unsubscribe\x27, \$headers)) {
            unset(\$headers[\x27List-Unsubscribe\x27]);
            \$this->setCustomHeaders(\$headers, false);
        }
    }

    private function buildMetadata(\$name, array \$tokens): array
    {
        return [
            \x27name\x27        => \$name,
            \x27leadId\x27      => (!empty(\$this->lead)) ? \$this->lead[\x27id\x27] : null,
            \x27emailId\x27     => (!empty(\$this->email)) ? \$this->email->getId() : null,
            \x27emailName\x27   => (!empty(\$this->email)) ? \$this->email->getName() : null,
            \x27hashId\x27      => \$this->idHash,
            \x27hashIdState\x27 => \$this->idHashState,
            \x27source\x27      => \$this->source,
            \x27tokens\x27      => \$tokens,
            \x27utmTags\x27     => (!empty(\$this->email)) ? \$this->email->getUtmTags() : [],
        ];
    }

    /**
     * Validates a given address to ensure RFC 2822, 3.6.2 specs.
     *
     * @deprecated 2.11.0 to be removed in 3.0; use Mautic\\EmailBundle\\Helper\\EmailValidator
     *
     * @throws InvalidEmailException
     */
    public static function validateEmail(\$address): void
    {
        \$invalidChar = strpbrk(\$address, \x27\\\x27^&*%\x27);
        if (false !== \$invalidChar) {
            throw new InvalidEmailException(\x27Email address [\x27.\$address.\x27] contains this invalid character: \x27.substr(\$invalidChar, 0, 1));
        }
        if (!filter_var(\$address, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidEmailException(\x27Email address [\x27.\$address.\x27] is invalid\x27);
        }
    }

    private function setDefaultFrom(\$overrideFrom, AddressDTO \$systemFrom): void
    {
        if (is_array(\$overrideFrom)) {
            \$fromEmail    = key(\$overrideFrom);
            \$fromName     = \$this->cleanName(\$overrideFrom[\$fromEmail]);
            \$overrideFrom = [\$fromEmail => \$fromName];
        } elseif (!empty(\$overrideFrom)) {
            \$overrideFrom = [\$overrideFrom => null];
        }

        \$this->systemFrom = \$overrideFrom ?: \$systemFrom;
        \$this->from       = \$this->systemFrom;
    }

    private function setDefaultReplyTo(\$systemReplyToEmail = null, ?AddressDTO \$systemFromEmail = null): void
    {
        \$fromEmail = null;
        if (\$systemFromEmail) {
            \$fromEmail = \$systemFromEmail->getEmail();
        }

        \$this->systemReplyTo = \$systemReplyToEmail ?: \$fromEmail;
        \$this->replyTo       = \$this->systemReplyTo;
    }

    private function setFromForSingleMessage(): void
    {
        \$email = \$this->getEmail();

        if (\$this->lead && \$email && \$email->getUseOwnerAsMailer()) {
            if (!isset(\$this->lead[\x27owner_id\x27])) {
                \$this->lead[\x27owner_id\x27] = 0;
            }

            \$from = \$this->fromEmailHelper->getFromAddressConsideringOwner(\$this->getFrom(), \$this->lead, \$email);
            \$this->setMessageFrom(\$from);

            return;
        }

        if (\$email) {
            \$fromEmail = \$email->getFromAddress();
            \$fromName  = \$email->getFromName();
            if (!empty(\$fromEmail) || !empty(\$fromName)) {
                if (empty(\$fromName)) {
                    \$fromName = \$this->getFrom()->getName();
                } elseif (empty(\$fromEmail)) {
                    \$fromEmail = \$this->getFrom()->getEmail();
                }

                \$this->from = new AddressDTO(\$fromEmail, \$fromName);
            }
        }

        \$from = \$this->fromEmailHelper->getFromAddressDto(\$this->getFrom(), \$this->lead, \$email);

        \$this->setMessageFrom(\$from);
    }

    private function setReplyToForSingleMessage(?Email \$emailToSend): void
    {
        // 1. Set the reply to address from the email \"reply-to\" setting if set.
        if (\$emailToSend && null !== \$emailToSend->getReplyToAddress()) {
            \$this->setMessageReplyTo(\$emailToSend->getReplyToAddress());

            return;
        }

        // 2. Set the reply to address from the lead owner if set.
        if (!empty(\$this->lead[\x27owner_id\x27])) {
            try {
                \$owner = \$this->fromEmailHelper->getContactOwner((int) \$this->lead[\x27owner_id\x27], \$emailToSend);
                \$this->setMessageReplyTo(\$owner[\x27email\x27]);
            } catch (OwnerNotFoundException) {
                \$this->setMessageReplyTo(\$this->getSystemReplyTo());
            }

            return;
        }

        // 3. Set the reply to address from the email \"from\" setting if set.
        if (\$emailToSend && null !== \$emailToSend->getFromAddress() && empty(\$this->coreParametersHelper->get(\x27mailer_reply_to_email\x27))) {
            \$this->setMessageReplyTo(\$emailToSend->getFromAddress());

            return;
        }

        // 4. Set the reply to address from the global config if nothing from above is set.
        \$this->setMessageReplyTo(\$this->getReplyTo());
    }

    private function getMessageInstance(): MauticMessage
    {
        return new MauticMessage();
    }

    private function getReplyTo(): string
    {
        return \$this->replyTo ?? \$this->getSystemReplyTo();
    }

    private function getSystemReplyTo(): string
    {
        if (!\$this->systemReplyTo) {
            \$fromEmailAddress    = \$this->from ? \$this->from->getEmail() : null;
            \$this->systemReplyTo = \$this->coreParametersHelper->get(\x27mailer_reply_to_email\x27) ?? \$fromEmailAddress ?? \$this->getSystemFrom()->getEmail();
        }

        return \$this->systemReplyTo;
    }

    private function getFrom(): AddressDTO
    {
        return \$this->from ?? \$this->getSystemFrom();
    }

    private function getSystemFrom(): AddressDTO
    {
        if (!\$this->systemFrom || \$this->systemFrom->isEmpty()) {
            \$this->systemFrom = new AddressDTO(\$this->coreParametersHelper->get(\x27mailer_from_email\x27), \$this->coreParametersHelper->get(\x27mailer_from_name\x27));
            \$this->fromEmailHelper->setDefaultFrom(\$this->systemFrom);
        }

        return \$this->systemFrom;
    }

    public function dispatchPreSendEvent(): void
    {
        \$event = new EmailSendEvent(\$this);
        \$this->dispatcher->dispatch(\$event, EmailEvents::EMAIL_PRE_SEND);

        \$this->skip               = \$event->isSkip();
        \$this->fatal              = \$event->isFatal();
        \$errors                   = \$event->getErrors();
        if (!empty(\$errors)) {
            \$currentErrors = [];
            if (isset(\$this->errors[\x27failures\x27]) && is_array(\$this->errors[\x27failures\x27])) {
                \$currentErrors = \$this->errors[\x27failures\x27];
            }
            \$this->errors[\x27failures\x27] = array_merge(\$errors, \$currentErrors);
        }

        unset(\$event);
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
        return "@bundles/EmailBundle/Helper/MailHelper.php";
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
        return new Source("", "@bundles/EmailBundle/Helper/MailHelper.php", "/var/www/html/mautic/app/bundles/EmailBundle/Helper/MailHelper.php");
    }
}
