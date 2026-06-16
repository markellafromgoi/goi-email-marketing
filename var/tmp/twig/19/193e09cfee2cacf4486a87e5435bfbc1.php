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

/* @bundles/EmailBundle/Event/EmailSendEvent.php */
class __TwigTemplate_92d3ff2444648d7446e84f26302db384 extends Template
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

namespace Mautic\\EmailBundle\\Event;

use Mautic\\CoreBundle\\Event\\CommonEvent;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\EmailBundle\\Helper\\MailHelper;
use Mautic\\EmailBundle\\Helper\\PlainTextHelper;
use Mautic\\LeadBundle\\Entity\\Lead;

class EmailSendEvent extends CommonEvent
{
    /**
     * @var Email|null
     */
    private \$email;

    private string \$content = \x27\x27;

    private string \$plainText = \x27\x27;

    private string \$subject = \x27\x27;

    /**
     * @var string|null
     */
    private \$idHash;

    /**
     * @var Lead|mixed[]|null
     */
    private \$lead;

    /**
     * @var array
     */
    private \$source;

    private array \$tokens = [];

    /**
     * @var bool
     */
    private \$internalSend = false;

    private array \$textHeaders = [];

    private bool \$fatal = false;

    private bool \$skip = false;

    /**
     * @var array<string>
     */
    private array \$errors = [];

    /**
     * @param array \$args
     * @param bool  \$isDynamicContentParsing
     */
    public function __construct(
        private ?MailHelper \$helper = null,
        \$args = [],
        private \$isDynamicContentParsing = false,
    ) {
        \$this->content     = \$args[\x27content\x27] ?? \x27\x27;
        \$this->plainText   = \$args[\x27plainText\x27] ?? \x27\x27;
        \$this->subject     = \$args[\x27subject\x27] ?? \x27\x27;
        \$this->email       = \$args[\x27email\x27] ?? null;
        \$this->idHash      = \$args[\x27idHash\x27] ?? null;
        \$this->lead        = \$args[\x27lead\x27] ?? null;
        \$this->source      = \$args[\x27source\x27] ?? [];
        \$this->tokens      = \$args[\x27tokens\x27] ?? [];
        \$this->textHeaders = \$args[\x27textHeaders\x27] ?? [];
        \$this->errors      = \$args[\x27errors\x27] ?? [];
        \$this->fatal       = \$args[\x27fatal\x27] ?? false;
        \$this->skip        = \$args[\x27skip\x27] ?? false;

        if (!\$this->subject && \$this->email instanceof Email) {
            \$this->subject = (string) \$args[\x27email\x27]->getSubject();
        }

        if (isset(\$args[\x27internalSend\x27])) {
            \$this->internalSend = \$args[\x27internalSend\x27];
        } elseif (null !== \$helper) {
            \$this->internalSend = \$helper->isInternalSend();
        }
    }

    /**
     * Check if this email is an internal send or to the lead; if an internal send, don\x27t append lead tracking.
     *
     * @return bool
     */
    public function isInternalSend()
    {
        return \$this->internalSend;
    }

    /**
     * Return if the transport and mailer is in batch mode (tokenized emails).
     */
    public function inTokenizationMode(): bool
    {
        return null !== \$this->helper && \$this->helper->inTokenizationMode();
    }

    /**
     * Returns the Email entity.
     *
     * @return ?Email
     */
    public function getEmail()
    {
        return (null !== \$this->helper) ? \$this->helper->getEmail() : \$this->email;
    }

    /**
     * Get email content.
     *
     * @return string
     */
    public function getContent(\$replaceTokens = false)
    {
        if (null !== \$this->helper) {
            \$content = \$this->helper->getBody();
        } else {
            \$content = \$this->content;
        }

        return (\$replaceTokens) ? str_replace(array_keys(\$this->getTokens()), \$this->getTokens(), \$content) : \$content;
    }

    /**
     * Set email content.
     */
    public function setContent(\$content): void
    {
        if (null !== \$this->helper) {
            \$this->helper->setBody(\$content, \x27text/html\x27, null, true);
        } else {
            \$this->content = \$content;
        }
        \$this->setGeneratedPlainText();
    }

    /**
     * Get email content.
     *
     * @return string
     */
    public function getPlainText()
    {
        if (null !== \$this->helper) {
            return \$this->helper->getPlainText();
        }

        return \$this->plainText;
    }

    public function setPlainText(\$content): void
    {
        if (null !== \$this->helper) {
            \$this->helper->setPlainText(\$content);
        } else {
            \$this->plainText = \$content;
        }
        \$this->setGeneratedPlainText();
    }

    /**
     * Check if plain text is empty. If yes, generate it.
     */
    private function setGeneratedPlainText(): void
    {
        \$htmlContent = \$this->getContent();
        if (\x27\x27 === \$this->getPlainText() && \x27\x27 !== \$htmlContent) {
            \$parser             = new PlainTextHelper();
            \$generatedPlainText = \$parser->setHtml(\$htmlContent)->getText();
            if (\x27\x27 !== \$generatedPlainText) {
                \$this->setPlainText(\$generatedPlainText);
            }
        }
    }

    /**
     * @return string
     */
    public function getSubject()
    {
        if (null !== \$this->helper) {
            return \$this->helper->getSubject();
        }

        return \$this->subject;
    }

    /**
     * @param string \$subject
     */
    public function setSubject(\$subject): void
    {
        if (null !== \$this->helper) {
            \$this->helper->setSubject(\$subject);
        } else {
            \$this->subject = \$subject;
        }
    }

    /**
     * Get the MailHelper object.
     *
     * @return MailHelper
     */
    public function getHelper()
    {
        return \$this->helper;
    }

    /**
     * @return array|Lead|null
     */
    public function getLead()
    {
        return (null !== \$this->helper) ? \$this->helper->getLead() : \$this->lead;
    }

    /**
     * @return string
     */
    public function getIdHash()
    {
        return (null !== \$this->helper) ? \$this->helper->getIdHash() : \$this->idHash;
    }

    /**
     * @return array
     */
    public function getSource()
    {
        return (null !== \$this->helper) ? \$this->helper->getSource() : \$this->source;
    }

    public function addTokens(array \$tokens): void
    {
        \$this->tokens = array_merge(\$this->tokens, \$tokens);
    }

    public function addToken(\$key, \$value): void
    {
        \$this->tokens[\$key] = \$value;
    }

    /**
     * Get token array.
     */
    public function getTokens(\$includeGlobal = true): array
    {
        \$tokens = \$this->tokens;

        if (\$includeGlobal && null !== \$this->helper) {
            \$tokens = array_merge(\$this->helper->getGlobalTokens(), \$tokens);
        }

        return \$tokens;
    }

    public function addTextHeader(\$name, \$value): void
    {
        if (null !== \$this->helper) {
            \$this->helper->addCustomHeader(\$name, \$value);
        } else {
            \$this->textHeaders[\$name] = \$value;
        }
    }

    public function getTextHeaders(): array
    {
        return (null !== \$this->helper) ? \$this->helper->getCustomHeaders() : \$this->textHeaders;
    }

    /**
     * Check if the listener should append it\x27s own clickthrough in URLs or if the email tracking URL conversion process should take care of it.
     */
    public function shouldAppendClickthrough(): bool
    {
        return !\$this->isInternalSend() && null === \$this->getEmail();
    }

    /**
     * Generate a clickthrough array for URLs.
     */
    public function generateClickthrough(): array
    {
        \$source       = \$this->getSource();
        \$email        = \$this->getEmail();
        \$clickthrough = [
            // what entity is sending the email?
            \x27source\x27 => \$source,
            // the email being sent to be logged in page hit if applicable
            \x27email\x27     => (null != \$email) ? \$email->getId() : null,
            \x27stat\x27      => \$this->getIdHash(),
            \x27sent_time\x27 => time(),
        ];
        \$lead = \$this->getLead();
        if (null !== \$lead) {
            \$clickthrough[\x27lead\x27] = \$lead[\x27id\x27];
        }

        return \$clickthrough;
    }

    /**
     * Get the content hash to note if the content has been changed.
     *
     * @return string
     */
    public function getContentHash()
    {
        if (null !== \$this->helper) {
            return \$this->helper->getContentHash();
        }

        return md5(\$this->getContent().\$this->getPlainText());
    }

    /**
     * @return bool
     */
    public function isDynamicContentParsing()
    {
        return \$this->isDynamicContentParsing;
    }

    public function getCombinedContent(): string
    {
        \$content = \$this->getSubject();
        \$content .= \$this->getContent();
        \$content .= \$this->getPlainText();
        \$content .= \$this->getEmail() ? \$this->getEmail()->getCustomHtml() : \x27\x27;

        return \$content.implode(\x27 \x27, \$this->getTextHeaders());
    }

    public function disableSkip(): void
    {
        \$this->skip = false;
    }

    public function enableSkip(): void
    {
        \$this->skip = true;
    }

    public function isSkip(): bool
    {
        return \$this->skip;
    }

    public function enableFatal(): void
    {
        \$this->fatal = true;
    }

    public function disableFatal(): void
    {
        \$this->fatal = false;
    }

    public function isFatal(): bool
    {
        return \$this->fatal;
    }

    public function addError(string \$error): void
    {
        \$this->errors[] = \$error;
    }

    /**
     * @return array<string>
     */
    public function getErrors(): array
    {
        return \$this->errors;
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
        return "@bundles/EmailBundle/Event/EmailSendEvent.php";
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
        return new Source("", "@bundles/EmailBundle/Event/EmailSendEvent.php", "/var/www/html/mautic/app/bundles/EmailBundle/Event/EmailSendEvent.php");
    }
}
