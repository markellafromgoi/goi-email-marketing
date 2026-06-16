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

/* @bundles/EmailBundle/EventListener/EmailSubscriber.php */
class __TwigTemplate_8d891aaf3252300183fc56f36527d6c8 extends Template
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

namespace Mautic\\EmailBundle\\EventListener;

use Doctrine\\ORM\\EntityManager;
use Mautic\\CoreBundle\\Helper\\EmojiHelper;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\EmailBundle\\EmailEvents;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\EmailBundle\\Event as Events;
use Mautic\\EmailBundle\\Event\\EmailEditSubmitEvent;
use Mautic\\EmailBundle\\Event\\EmailEvent;
use Mautic\\EmailBundle\\Model\\EmailDraftModel;
use Mautic\\EmailBundle\\Model\\EmailModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class EmailSubscriber implements EventSubscriberInterface
{
    public const PREHEADER_HTML_ELEMENT_BEFORE  = \x27<div class=\"preheader\" style=\"font-size:1px;line-height:1px;display:none;color:#fff;max-height:0;max-width:0;opacity:0;overflow:hidden\">\x27;
    public const PREHEADER_HTML_ELEMENT_AFTER   = \x27</div>\x27;
    public const PREHEADER_HTML_SEARCH_PATTERN  = \x27/<body[^>]*>.*?<div class=\"preheader\"[^>]*>(.*?)<\\/div>/s\x27;
    public const PREHEADER_HTML_REPLACE_PATTERN = \x27/<div class=\"preheader\"[^>]*>(.*?)<\\/div>/s\x27;

    private const RETRY_COUNT = 3;

    public function __construct(
        private IpLookupHelper \$ipLookupHelper,
        private AuditLogModel \$auditLogModel,
        private EmailModel \$emailModel,
        private TranslatorInterface \$translator,
        private EntityManager \$entityManager,
        private EmailDraftModel \$emailDraftModel,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            EmailEvents::EMAIL_POST_SAVE      => [\x27onEmailPostSave\x27, 0],
            EmailEvents::EMAIL_ON_SEND        => [\x27onEmailSendAddPreheaderText\x27, 200],
            EmailEvents::EMAIL_ON_DISPLAY     => [\x27onEmailSendAddPreheaderText\x27, 200],
            EmailEvents::EMAIL_POST_DELETE    => [\x27onEmailDelete\x27, 0],
            EmailEvents::EMAIL_FAILED         => [\x27onEmailFailed\x27, 0],
            EmailEvents::EMAIL_RESEND         => [\x27onEmailResend\x27, 0],
            EmailEvents::ON_EMAIL_EDIT_SUBMIT => [\x27manageEmailDraft\x27],
            EmailEvents::EMAIL_PRE_DELETE     => [\x27deleteEmailDraft\x27],
        ];
    }

    /**
     * Add an entry to the audit log.
     */
    public function onEmailPostSave(EmailEvent \$event): void
    {
        \$email = \$event->getEmail();
        if (\$details = \$event->getChanges()) {
            \$log = [
                \x27bundle\x27    => \x27email\x27,
                \x27object\x27    => \x27email\x27,
                \x27objectId\x27  => \$email->getId(),
                \x27action\x27    => (\$event->isNew()) ? \x27create\x27 : \x27update\x27,
                \x27details\x27   => \$details,
                \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
            ];
            \$this->auditLogModel->writeToLog(\$log);
        }
    }

    /**
     * Add preheader text to email body.
     */
    public function onEmailSendAddPreheaderText(Events\\EmailSendEvent \$event): void
    {
        \$email = \$event->getEmail();
        \$html  = \$event->getContent();

        if (\$email && \$email->getPreheaderText()) {
            \$preheaderTextElement = self::PREHEADER_HTML_ELEMENT_BEFORE.\$email->getPreheaderText().self::PREHEADER_HTML_ELEMENT_AFTER;
            \$preheaderExists      = preg_match(self::PREHEADER_HTML_SEARCH_PATTERN, \$html, \$preheaderMatches);
            if (\$preheaderExists) {
                \$html = preg_replace(self::PREHEADER_HTML_REPLACE_PATTERN, \$preheaderTextElement, \$html);
            } elseif (preg_match(\x27/(<body[^\\>]*>)/i\x27, \$html, \$contentMatches)) {
                \$html = str_ireplace(\$contentMatches[0], \$contentMatches[0].\"\\n\".\$preheaderTextElement, \$html);
            }
            \$event->setContent(\$html);
        }
    }

    /**
     * Add a delete entry to the audit log.
     */
    public function onEmailDelete(EmailEvent \$event): void
    {
        \$email = \$event->getEmail();
        \$log   = [
            \x27bundle\x27    => \x27email\x27,
            \x27object\x27    => \x27email\x27,
            \x27objectId\x27  => \$email->deletedId,
            \x27action\x27    => \x27delete\x27,
            \x27details\x27   => [\x27name\x27 => \$email->getName()],
            \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
        ];
        \$this->auditLogModel->writeToLog(\$log);
    }

    /**
     * Process if an email has failed.
     */
    public function onEmailFailed(Events\\QueueEmailEvent \$event): void
    {
        \$message    = \$event->getMessage();
        \$leadIdHash = \$message->getLeadIdHash();

        if (isset(\$leadIdHash)) {
            \$stat = \$this->emailModel->getEmailStatus(\$leadIdHash);

            if (null !== \$stat) {
                \$reason = \$this->translator->trans(\x27mautic.email.dnc.failed\x27, [
                    \x27%subject%\x27 => EmojiHelper::toShort(\$message->getSubject()),
                ]);
                \$this->emailModel->setDoNotContact(\$stat, \$reason);
            }
        }
    }

    /**
     * Process if an email is resent.
     */
    public function onEmailResend(Events\\QueueEmailEvent \$event): void
    {
        \$message = \$event->getMessage();

        if (empty(\$message->getLeadIdHash())) {
            return;
        }

        \$stat = \$this->emailModel->getEmailStatus(\$message->getLeadIdHash());

        if (!\$stat) {
            return;
        }

        \$stat->upRetryCount();

        if (\$stat->getRetryCount() > self::RETRY_COUNT) {
            // tried too many times so just fail
            \$reason = \$this->translator->trans(\x27mautic.email.dnc.retries\x27, [
                \x27%subject%\x27 => EmojiHelper::toShort(\$message->getSubject()),
            ]);
            \$this->emailModel->setDoNotContact(\$stat, \$reason);
        } else {
            // set it to try again
            \$event->tryAgain();
        }

        \$this->emailModel->saveEmailStat(\$stat);
    }

    public function manageEmailDraft(EmailEditSubmitEvent \$event): void
    {
        \$liveEmail   = \$event->getPreviousEmail();
        \$editedEmail = \$event->getCurrentEmail();

        if (
            ((true === \$event->isSaveAndClose()) || (true === \$event->isApply()))
            && \$editedEmail->hasDraft()
        ) {
            \$emailDraft = \$editedEmail->getDraft();
            \$emailDraft->setHtml(\$editedEmail->getCustomHtml());
            \$emailDraft->setTemplate(\$editedEmail->getTemplate());
            \$editedEmail->setCustomHtml(\$liveEmail->getCustomHtml());
            \$editedEmail->setTemplate(\$liveEmail->getTemplate());
            \$this->entityManager->persist(\$emailDraft);
            \$this->entityManager->persist(\$editedEmail);
        }

        if (true === \$event->isSaveAsDraft()) {
            \$emailDraft = \$this
                ->emailDraftModel
                ->createDraft(\$editedEmail, \$editedEmail->getCustomHtml(), \$editedEmail->getTemplate());

            \$editedEmail->setCustomHtml(\$liveEmail->getCustomHtml());
            \$editedEmail->setTemplate(\$liveEmail->getTemplate());
            \$editedEmail->setDraft(\$emailDraft);
            \$this->emailModel->saveEntity(\$editedEmail);
        }

        if (true === \$event->isDiscardDraft()) {
            \$this->revertEmailModifications(\$liveEmail, \$editedEmail);
            \$this->emailDraftModel->deleteDraft(\$editedEmail);
            \$editedEmail->setDraft(null);
            \$this->entityManager->persist(\$editedEmail);
        }

        if (true === \$event->isApplyDraft()) {
            \$this->emailDraftModel->deleteDraft(\$editedEmail);
            \$editedEmail->setDraft(null);
        }

        \$this->entityManager->flush();
    }

    public function deleteEmailDraft(EmailEvent \$event): void
    {
        try {
            \$this->emailDraftModel->deleteDraft(\$event->getEmail());
        } catch (NotFoundHttpException) {
            // No associated draft found for deletion. We have nothing to do here. Return.
            return;
        }
    }

    private function revertEmailModifications(Email \$liveEmail, Email \$editedEmail): void
    {
        \$liveEmailReflection   = new \\ReflectionObject(\$liveEmail);
        \$editedEmailReflection = new \\ReflectionObject(\$editedEmail);
        foreach (\$liveEmailReflection->getProperties() as \$property) {
            if (in_array(\$property->getName(), [\x27id\x27, \x27emailType\x27])) {
                continue;
            }

            \$name                = \$property->getName();
            \$value               = \$property->getValue(\$liveEmail);
            \$editedEmailProperty = \$editedEmailReflection->getProperty(\$name);
            \$editedEmailProperty->setValue(\$editedEmail, \$value);
        }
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
        return "@bundles/EmailBundle/EventListener/EmailSubscriber.php";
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
        return new Source("", "@bundles/EmailBundle/EventListener/EmailSubscriber.php", "/var/www/html/mautic/app/bundles/EmailBundle/EventListener/EmailSubscriber.php");
    }
}
