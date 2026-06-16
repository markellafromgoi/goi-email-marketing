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

/* @bundles/EmailBundle/Helper/FromEmailHelper.php */
class __TwigTemplate_8dd7bc04b7314ba538a687c673a32c58 extends Template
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

declare(strict_types=1);

namespace Mautic\\EmailBundle\\Helper;

use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\EmailBundle\\Helper\\DTO\\AddressDTO;
use Mautic\\EmailBundle\\Helper\\Exception\\OwnerNotFoundException;
use Mautic\\EmailBundle\\Helper\\Exception\\TokenNotFoundOrEmptyException;
use Mautic\\LeadBundle\\Entity\\LeadRepository;

class FromEmailHelper
{
    /**
     * @var array<int,mixed[]>
     */
    private array \$owners = [];

    private ?AddressDTO \$defaultFrom = null;

    /**
     * @var mixed[]|null
     */
    private ?array \$lastOwner = null;

    public function __construct(private CoreParametersHelper \$coreParametersHelper, private LeadRepository \$leadRepository)
    {
    }

    public function setDefaultFrom(AddressDTO \$from): void
    {
        \$this->defaultFrom = \$from;
    }

    /**
     * @param mixed[] \$contact
     */
    public function getFromAddressConsideringOwner(AddressDTO \$address, ?array \$contact = null, ?Email \$email = null): AddressDTO
    {
        // Reset last owner
        \$this->lastOwner = null;

        // Check for token
        if (\$address->isEmailTokenized() || \$address->isNameTokenized()) {
            return \$this->getEmailFromToken(\$address, \$contact, true, \$email);
        }

        if (!\$contact) {
            return \$address;
        }

        try {
            return \$this->getFromEmailAsOwner(\$contact, \$email);
        } catch (OwnerNotFoundException) {
            return \$this->getFrom(\$email);
        }
    }

    /**
     * @param mixed[] \$contact
     */
    public function getFromAddressDto(AddressDTO \$address, ?array \$contact = null, ?Email \$email = null): AddressDTO
    {
        // Reset last owner
        \$this->lastOwner = null;

        // Check for token
        if (\$address->isEmailTokenized() || \$address->isNameTokenized()) {
            return \$this->getEmailFromToken(\$address, \$contact, false, \$email);
        }

        return \$address;
    }

    /**
     * @return mixed[]
     *
     * @throws OwnerNotFoundException
     */
    public function getContactOwner(int \$userId, ?Email \$email = null): array
    {
        // Reset last owner
        \$this->lastOwner = null;

        if (\$email) {
            if (!\$email->getUseOwnerAsMailer()) {
                throw new OwnerNotFoundException(\"mailer_is_owner is not enabled for this email ({\$email->getId()})\");
            }
        } elseif (!\$this->coreParametersHelper->get(\x27mailer_is_owner\x27)) {
            throw new OwnerNotFoundException(\x27mailer_is_owner is not enabled in global configuration\x27);
        }

        if (isset(\$this->owners[\$userId])) {
            return \$this->lastOwner = \$this->owners[\$userId];
        }

        if (\$owner = \$this->leadRepository->getLeadOwner(\$userId)) {
            \$this->owners[\$userId] = \$this->lastOwner = \$owner;

            return \$owner;
        }

        throw new OwnerNotFoundException();
    }

    public function getSignature(): string
    {
        if (!\$this->lastOwner) {
            return \x27\x27;
        }

        return \$this->replaceSignatureTokens(\$this->lastOwner);
    }

    /**
     * @param mixed[] \$owner
     */
    private function replaceSignatureTokens(array \$owner): string
    {
        \$signature = nl2br(\$owner[\x27signature\x27] ?? \x27\x27);
        \$signature = str_replace(\x27|FROM_NAME|\x27, \$owner[\x27first_name\x27].\x27 \x27.\$owner[\x27last_name\x27], \$signature);

        foreach (\$owner as \$key => \$value) {
            \$token     = sprintf(\x27|USER_%s|\x27, strtoupper(\$key));
            \$signature = str_replace(\$token, (string) \$value, (string) \$signature);
        }

        return \$signature;
    }

    public function getFrom(?Email \$email): AddressDTO
    {
        if (\$email && \$email->getFromAddress()) {
            return new AddressDTO(\$email->getFromAddress(), \$email->getFromName());
        }

        return \$this->getDefaultFrom();
    }

    private function getDefaultFrom(): AddressDTO
    {
        if (\$this->defaultFrom) {
            return \$this->defaultFrom;
        }

        return \$this->getSystemDefaultFrom();
    }

    private function getSystemDefaultFrom(): AddressDTO
    {
        \$email = \$this->coreParametersHelper->get(\x27mailer_from_email\x27);
        \$name  = \$this->coreParametersHelper->get(\x27mailer_from_name\x27) ?: null;

        return new AddressDTO(\$email, \$name);
    }

    /**
     * @param mixed[] \$contact
     */
    private function getEmailFromToken(AddressDTO \$address, ?array \$contact = null, bool \$asOwner = true, ?Email \$email = null): AddressDTO
    {
        try {
            if (!\$contact) {
                throw new TokenNotFoundOrEmptyException();
            }

            \$name = \$address->isNameTokenized() ? \$address->getNameTokenValue(\$contact) : \$address->getName();
        } catch (TokenNotFoundOrEmptyException) {
            \$name = \$this->defaultFrom ? \$this->defaultFrom->getName() : \$this->getSystemDefaultFrom()->getName();
        }

        try {
            if (!\$contact) {
                throw new TokenNotFoundOrEmptyException();
            }

            \$emailAddress = \$address->isEmailTokenized() ? \$address->getEmailTokenValue(\$contact) : \$address->getEmail();

            return new AddressDTO(\$emailAddress, \$name);
        } catch (TokenNotFoundOrEmptyException) {
            if (\$contact && \$asOwner) {
                try {
                    return \$this->getFromEmailAsOwner(\$contact, \$email);
                } catch (OwnerNotFoundException) {
                }
            }

            return \$this->getDefaultFrom();
        }
    }

    /**
     * @param mixed[] \$contact
     *
     * @throws OwnerNotFoundException
     */
    private function getFromEmailAsOwner(array \$contact, ?Email \$email = null): AddressDTO
    {
        if (empty(\$contact[\x27owner_id\x27])) {
            throw new OwnerNotFoundException();
        }

        \$owner      = \$this->getContactOwner((int) \$contact[\x27owner_id\x27], \$email);
        \$ownerEmail = \$owner[\x27email\x27];
        \$ownerName  = sprintf(\x27%s %s\x27, \$owner[\x27first_name\x27], \$owner[\x27last_name\x27]);

        // Decode apostrophes and other special characters
        \$ownerName = trim(html_entity_decode(\$ownerName, ENT_QUOTES));

        return new AddressDTO(\$ownerEmail, \$ownerName);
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
        return "@bundles/EmailBundle/Helper/FromEmailHelper.php";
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
        return new Source("", "@bundles/EmailBundle/Helper/FromEmailHelper.php", "/var/www/html/mautic/app/bundles/EmailBundle/Helper/FromEmailHelper.php");
    }
}
