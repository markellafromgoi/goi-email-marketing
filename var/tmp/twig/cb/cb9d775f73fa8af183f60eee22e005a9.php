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

/* @bundles/WebhookBundle/Helper/CampaignHelper.php */
class __TwigTemplate_096bbffb2e6a1822d93b964dd437b506 extends Template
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

namespace Mautic\\WebhookBundle\\Helper;

use Doctrine\\Common\\Collections\\Collection;
use GuzzleHttp\\Client;
use Mautic\\CoreBundle\\Helper\\AbstractFormFieldHelper;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Helper\\TokenHelper;
use Mautic\\LeadBundle\\Model\\CompanyModel;
use Mautic\\WebhookBundle\\Event\\WebhookRequestEvent;
use Mautic\\WebhookBundle\\WebhookEvents;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

class CampaignHelper
{
    /**
     * Cached contact values in format [contact_id => [key1 => val1, key2 => val1]].
     */
    private array \$contactsValues = [];

    public function __construct(
        protected Client \$client,
        protected CompanyModel \$companyModel,
        private EventDispatcherInterface \$dispatcher,
    ) {
    }

    /**
     * Prepares the neccessary data transformations and then makes the HTTP request.
     */
    public function fireWebhook(array \$config, Lead \$contact): void
    {
        \$payload = \$this->getPayload(\$config, \$contact);
        \$headers = \$this->getHeaders(\$config, \$contact);
        \$url     = rawurldecode(TokenHelper::findLeadTokens(\$config[\x27url\x27], \$this->getContactValues(\$contact), true));

        \$webhookRequestEvent = new WebhookRequestEvent(\$contact, \$url, \$headers, \$payload);
        \$this->dispatcher->dispatch(\$webhookRequestEvent, WebhookEvents::WEBHOOK_ON_REQUEST);

        \$this->makeRequest(
            \$webhookRequestEvent->getUrl(),
            \$config[\x27method\x27],
            \$config[\x27timeout\x27],
            \$webhookRequestEvent->getHeaders(),
            \$webhookRequestEvent->getPayload()
        );
    }

    /**
     * Gets the payload fields from the config and if there are tokens it translates them to contact values.
     */
    private function getPayload(array \$config, Lead \$contact): array
    {
        \$payload = !empty(\$config[\x27additional_data\x27][\x27list\x27]) ? \$config[\x27additional_data\x27][\x27list\x27] : \x27\x27;
        \$payload = array_flip(AbstractFormFieldHelper::parseList(\$payload));

        return \$this->getTokenValues(\$payload, \$contact);
    }

    /**
     * Gets the payload fields from the config and if there are tokens it translates them to contact values.
     */
    private function getHeaders(array \$config, Lead \$contact): array
    {
        \$headers = !empty(\$config[\x27headers\x27][\x27list\x27]) ? \$config[\x27headers\x27][\x27list\x27] : \x27\x27;
        \$headers = array_flip(AbstractFormFieldHelper::parseList(\$headers));

        return \$this->getTokenValues(\$headers, \$contact);
    }

    /**
     * @param string \$url
     * @param string \$method
     * @param int    \$timeout
     *
     * @throws \\InvalidArgumentException
     * @throws \\OutOfRangeException
     */
    private function makeRequest(\$url, \$method, \$timeout, array \$headers, array \$payload): void
    {
        switch (\$method) {
            case \x27get\x27:
                \$payload  = \$url.(parse_url(\$url, PHP_URL_QUERY) ? \x27&\x27 : \x27?\x27).http_build_query(\$payload);
                \$response = \$this->client->get(\$payload, [
                    \\GuzzleHttp\\RequestOptions::HEADERS => \$headers,
                    \\GuzzleHttp\\RequestOptions::TIMEOUT => \$timeout,
                ]);
                break;
            case \x27post\x27:
            case \x27put\x27:
            case \x27patch\x27:
                \$headers  = array_change_key_case(\$headers);
                \$options  = [
                    \\GuzzleHttp\\RequestOptions::HEADERS     => \$headers,
                    \\GuzzleHttp\\RequestOptions::TIMEOUT     => \$timeout,
                ];
                if (array_key_exists(\x27content-type\x27, \$headers) && \x27application/json\x27 == strtolower(\$headers[\x27content-type\x27])) {
                    \$options[\\GuzzleHttp\\RequestOptions::BODY] = json_encode(\$payload);
                } else {
                    \$options[\\GuzzleHttp\\RequestOptions::FORM_PARAMS] = \$payload;
                }
                \$response = \$this->client->request(\$method, \$url, \$options);
                break;
            case \x27delete\x27:
                \$response = \$this->client->delete(\$url, [
                    \\GuzzleHttp\\RequestOptions::HEADERS => \$headers,
                    \\GuzzleHttp\\RequestOptions::TIMEOUT => \$timeout,
                ]);
                break;
            default:
                throw new \\InvalidArgumentException(\x27HTTP method \"\x27.\$method.\x27 is not supported.\"\x27);
        }

        if (!in_array(\$response->getStatusCode(), [200, 201])) {
            throw new \\OutOfRangeException(\x27Campaign webhook response returned error code: \x27.\$response->getStatusCode());
        }
    }

    /**
     * Translates tokens to values.
     */
    private function getTokenValues(array \$rawTokens, Lead \$contact): array
    {
        \$values        = [];
        \$contactValues = \$this->getContactValues(\$contact);

        foreach (\$rawTokens as \$key => \$value) {
            \$values[\$key] = rawurldecode(TokenHelper::findLeadTokens(\$value, \$contactValues, true));
        }

        return \$values;
    }

    /**
     * Gets array of contact values.
     *
     * @return array
     */
    private function getContactValues(Lead \$contact)
    {
        if (empty(\$this->contactsValues[\$contact->getId()])) {
            \$this->contactsValues[\$contact->getId()]              = \$contact->getProfileFields();
            \$this->contactsValues[\$contact->getId()][\x27ipAddress\x27] = \$this->ipAddressesToCsv(\$contact->getIpAddresses());
            \$this->contactsValues[\$contact->getId()][\x27companies\x27] = \$this->companyModel->getRepository()->getCompaniesByLeadId(\$contact->getId());
        }

        return \$this->contactsValues[\$contact->getId()];
    }

    private function ipAddressesToCsv(Collection \$ipAddresses): string
    {
        \$addresses = [];
        foreach (\$ipAddresses as \$ipAddress) {
            \$addresses[] = \$ipAddress->getIpAddress();
        }

        return implode(\x27,\x27, \$addresses);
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
        return "@bundles/WebhookBundle/Helper/CampaignHelper.php";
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
        return new Source("", "@bundles/WebhookBundle/Helper/CampaignHelper.php", "/var/www/html/mautic/app/bundles/WebhookBundle/Helper/CampaignHelper.php");
    }
}
