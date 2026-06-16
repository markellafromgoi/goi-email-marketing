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

/* @bundles/LeadBundle/EventListener/OwnerSubscriber.php */
class __TwigTemplate_fa8976f9193686510df563914f0b7336 extends Template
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

namespace Mautic\\LeadBundle\\EventListener;

use Mautic\\CoreBundle\\Event\\TokenReplacementEvent;
use Mautic\\EmailBundle\\EmailEvents;
use Mautic\\EmailBundle\\Event\\EmailBuilderEvent;
use Mautic\\EmailBundle\\Event\\EmailSendEvent;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\SmsBundle\\Event\\TokensBuildEvent;
use Mautic\\SmsBundle\\SmsEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class OwnerSubscriber implements EventSubscriberInterface
{
    private const OWNER_COLUMNS = [\x27email\x27, \x27firstname\x27, \x27lastname\x27, \x27position\x27, \x27signature\x27];

    private string \$ownerFieldSprintf = \x27{ownerfield=%s}\x27;

    private ?array \$owners = null;

    public function __construct(
        private LeadModel \$leadModel,
        private TranslatorInterface \$translator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            EmailEvents::EMAIL_ON_BUILD    => [\x27onEmailBuild\x27, 0],
            EmailEvents::EMAIL_ON_SEND     => [\x27onEmailGenerate\x27, 0],
            EmailEvents::EMAIL_ON_DISPLAY  => [\x27onEmailDisplay\x27, 0],
            SmsEvents::ON_SMS_TOKENS_BUILD => [\x27onSmsTokensBuild\x27, 0],
            SmsEvents::TOKEN_REPLACEMENT   => [\x27onSmsTokenReplacement\x27, 0],
        ];
    }

    public function onEmailBuild(EmailBuilderEvent \$event): void
    {
        \$event->addTokens(\$this->getTokens());
    }

    public function onEmailDisplay(EmailSendEvent \$event): void
    {
        \$this->onEmailGenerate(\$event);
    }

    public function onEmailGenerate(EmailSendEvent \$event): void
    {
        \$event->addTokens(\$this->getGeneratedTokens(\$event));
    }

    public function onSmsTokensBuild(TokensBuildEvent \$event): void
    {
        \$tokens = array_merge(\$event->getTokens(), \$this->getTokens());
        \$event->setTokens(\$tokens);
    }

    public function onSmsTokenReplacement(TokenReplacementEvent \$event): void
    {
        \$contact             = \$event->getLead()->getProfileFields();
        \$contact[\x27owner_id\x27] = \$event->getLead()->getOwner() ? \$event->getLead()->getOwner()->getId() : null;
        if (empty(\$contact[\x27id\x27]) && \$event->getEntity()) {
            return;
        }
        \$ownerTokens = \$this->getOwnerTokens(\$contact, \$event->getContent());
        \$content     = str_replace(array_keys(\$ownerTokens), \$ownerTokens, \$event->getContent());
        \$event->setContent(\$content);
    }

    /**
     * Generates an array of tokens based on the given token.
     *
     * * If contact[owner_id] === 0, then we need fake data
     * * If contact[owner_id] === null, then we should blank out tokens
     * * If contact[owner_id] > 0 AND User exists, then we should fill in tokens
     */
    private function getGeneratedTokens(EmailSendEvent \$event): array
    {
        if (\$event->isInternalSend()) {
            return \$this->getFakeTokens();
        }

        \$contact = \$event->getLead();

        return \$this->getOwnerTokens(\$contact, \$event->getCombinedContent());
    }

    /**
     * Used to replace all owner tokens with emptiness so not to email out tokens.
     */
    private function getEmptyTokens(): array
    {
        \$tokens = [];

        foreach (self::OWNER_COLUMNS as \$ownerColumn) {
            \$tokens[\$this->buildToken(\$ownerColumn)] = \x27\x27;
        }

        return \$tokens;
    }

    /**
     * Used to replace all owner tokens with emptiness so not to email out tokens.
     */
    private function getFakeTokens(): array
    {
        \$tokens = [];

        foreach (self::OWNER_COLUMNS as \$ownerColumn) {
            \$tokens[\$this->buildToken(\$ownerColumn)] = \x27[\x27.\$this->buildLabel(\$ownerColumn).\x27]\x27;
        }

        return \$tokens;
    }

    /**
     * Creates a token using defined pattern.
     *
     * @param string \$field
     */
    private function buildToken(\$field): string
    {
        return sprintf(\$this->ownerFieldSprintf, \$field);
    }

    /**
     * Creates translation ready label Owner Firstname etc.
     *
     * @param string \$field
     */
    private function buildLabel(\$field): string
    {
        return sprintf(
            \x27%s %s\x27,
            \$this->translator->trans(\x27mautic.lead.list.filter.owner\x27),
            \$this->translator->trans(\x27mautic.core.\x27.\$field)
        );
    }

    /**
     * @return array|null
     */
    private function getOwner(\$ownerId)
    {
        if (!isset(\$this->owners[\$ownerId])) {
            \$this->owners[\$ownerId] = \$this->leadModel->getRepository()->getLeadOwner(\$ownerId);
        }

        return \$this->owners[\$ownerId];
    }

    /**
     * @param array<int|string> \$contact
     *
     * @return array|string[]
     */
    private function getOwnerTokens(\$contact, string \$content): array
    {
        if (empty(\$contact[\x27owner_id\x27])) {
            return \$this->getEmptyTokens();
        }

        \$owner = \$this->getOwner(\$contact[\x27owner_id\x27]);
        if (!\$owner) {
            return \$this->getEmptyTokens();
        }

        \$tokens = [];
        foreach (self::OWNER_COLUMNS as \$ownerColumn) {
            \$token = \$this->buildToken(\$ownerColumn);
            if (str_contains(\$content, \$token)) {
                \$ownerColumnNormalized = \$this->getOwnerColumnNormalized(\$ownerColumn);
                \$tokens[\$token]        = \$owner[\$ownerColumnNormalized] ?? null;
            }
        }

        return \$tokens;
    }

    /**
     * @return array<string>
     */
    private function getTokens(): array
    {
        \$tokens = [];
        foreach (self::OWNER_COLUMNS as \$ownerColumn) {
            \$tokens[\$this->buildToken(\$ownerColumn)] = \$this->buildLabel(\$ownerColumn);
        }

        return \$tokens;
    }

    /**
     * @return array|string|string[]
     */
    protected function getOwnerColumnNormalized(string \$ownerColumn): string|array
    {
        return str_replace([\x27firstname\x27, \x27lastname\x27], [\x27first_name\x27, \x27last_name\x27], \$ownerColumn);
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
        return "@bundles/LeadBundle/EventListener/OwnerSubscriber.php";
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
        return new Source("", "@bundles/LeadBundle/EventListener/OwnerSubscriber.php", "/var/www/html/mautic/app/bundles/LeadBundle/EventListener/OwnerSubscriber.php");
    }
}
