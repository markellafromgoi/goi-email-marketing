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

/* @bundles/EmailBundle/Model/SendEmailToUser.php */
class __TwigTemplate_eb36905ecedf11398fad2b2ecf6282cf extends Template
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

namespace Mautic\\EmailBundle\\Model;

use Doctrine\\ORM\\ORMException;
use Mautic\\CoreBundle\\Event\\TokenReplacementEvent;
use Mautic\\CoreBundle\\Exception\\InvalidValueException;
use Mautic\\CoreBundle\\Exception\\RecordException;
use Mautic\\CoreBundle\\Helper\\ArrayHelper;
use Mautic\\EmailBundle\\EmailEvents;
use Mautic\\EmailBundle\\Exception\\EmailCouldNotBeSentException;
use Mautic\\EmailBundle\\Exception\\InvalidEmailException;
use Mautic\\EmailBundle\\Helper\\EmailValidator;
use Mautic\\EmailBundle\\OptionsAccessor\\EmailToUserAccessor;
use Mautic\\LeadBundle\\DataObject\\ContactFieldToken;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Exception\\InvalidContactFieldTokenException;
use Mautic\\LeadBundle\\Validator\\CustomFieldValidator;
use Mautic\\UserBundle\\Hash\\UserHash;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

class SendEmailToUser
{
    public function __construct(
        private EmailModel \$emailModel,
        private EventDispatcherInterface \$dispatcher,
        private CustomFieldValidator \$customFieldValidator,
        private EmailValidator \$emailValidator,
    ) {
    }

    /**
     * @throws EmailCouldNotBeSentException
     * @throws ORMException
     */
    public function sendEmailToUsers(array \$config, Lead \$lead): void
    {
        \$emailToUserAccessor = new EmailToUserAccessor(\$config);

        \$email = \$this->emailModel->getEntity(\$emailToUserAccessor->getEmailID());

        if (!\$email || !\$email->isPublished()) {
            throw new EmailCouldNotBeSentException(\x27Email not found or published\x27);
        }

        \$leadCredentials = \$lead->getProfileFields();

        \$to  = ArrayHelper::removeEmptyValues(\$this->replaceTokens(\$emailToUserAccessor->getToFormatted(), \$lead));
        \$cc  = ArrayHelper::removeEmptyValues(\$this->replaceTokens(\$emailToUserAccessor->getCcFormatted(), \$lead));
        \$bcc = ArrayHelper::removeEmptyValues(\$this->replaceTokens(\$emailToUserAccessor->getBccFormatted(), \$lead));

        \$users  = \$emailToUserAccessor->getUserIdsToSend(\$lead->getOwner());
        \$idHash = UserHash::getFakeUserHash();
        \$tokens = \$this->emailModel->dispatchEmailSendEvent(\$email, \$leadCredentials, \$idHash)->getTokens();
        \$errors = \$this->emailModel->sendEmailToUser(\$email, \$users, \$leadCredentials, \$tokens, [], false, \$to, \$cc, \$bcc);

        if (\$errors) {
            throw new EmailCouldNotBeSentException(implode(\x27, \x27, \$errors));
        }
    }

    /**
     * @param string[] \$emailAddressesOrTokens
     *
     * @return string[]
     */
    private function replaceTokens(array \$emailAddressesOrTokens, Lead \$lead): array
    {
        return array_map(\$this->makeTokenReplacerCallback(\$lead), \$emailAddressesOrTokens);
    }

    private function makeTokenReplacerCallback(Lead \$lead): callable
    {
        return function (string \$emailAddressOrToken) use (\$lead): string {
            try {
                \$contactFieldToken = new ContactFieldToken(\$emailAddressOrToken);
            } catch (InvalidContactFieldTokenException) {
                try {
                    \$this->emailValidator->validate(\$emailAddressOrToken);

                    return \$emailAddressOrToken;
                } catch (InvalidEmailException) {
                    return \x27\x27;
                }
            }

            // The values are validated on form save.
            // But ensure the custom field is still valid on email send before asking for the replacement value.
            try {
                // Validate that the contact field exists and is type of email.
                \$this->customFieldValidator->validateFieldType(\$contactFieldToken->getFieldAlias(), \x27email\x27);

                return \$this->replaceToken(\$contactFieldToken->getFullToken(), \$lead);
            } catch (InvalidValueException|RecordException) {
                // If the field does not exist or is not type of email then use the default value.
                return (string) \$contactFieldToken->getDefaultValue();
            }
        };
    }

    private function replaceToken(string \$token, Lead \$lead): string
    {
        \$tokenEvent = new TokenReplacementEvent(\$token, \$lead);
        \$this->dispatcher->dispatch(\$tokenEvent, EmailEvents::ON_EMAIL_ADDRESS_TOKEN_REPLACEMENT);

        return \$tokenEvent->getContent();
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
        return "@bundles/EmailBundle/Model/SendEmailToUser.php";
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
        return new Source("", "@bundles/EmailBundle/Model/SendEmailToUser.php", "/var/www/html/mautic/app/bundles/EmailBundle/Model/SendEmailToUser.php");
    }
}
