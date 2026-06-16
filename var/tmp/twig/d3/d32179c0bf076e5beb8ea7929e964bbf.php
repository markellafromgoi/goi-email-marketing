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

/* @bundles/UserBundle/Security/SAML/Store/CredentialsStore.php */
class __TwigTemplate_ce93dc09f354e96da0f0928a70a2ad96 extends Template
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

namespace Mautic\\UserBundle\\Security\\SAML\\Store;

use LightSaml\\Credential\\KeyHelper;
use LightSaml\\Credential\\X509Certificate;
use LightSaml\\Credential\\X509Credential;
use LightSaml\\Store\\Credential\\CredentialStoreInterface;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use RobRichards\\XMLSecLibs\\XMLSecurityKey;

class CredentialsStore implements CredentialStoreInterface
{
    private ?X509Credential \$credentials = null;

    public function __construct(
        private CoreParametersHelper \$coreParametersHelper,
        private string \$entityId,
    ) {
    }

    public function getByEntityId(\$entityId): array
    {
        // EntityIds do not match
        if (\$entityId !== \$this->entityId) {
            return [];
        }

        if (!\$this->credentials) {
            \$this->delegateAndCreateCredentials();
        }

        return [\$this->credentials];
    }

    private function delegateAndCreateCredentials(): void
    {
        // Credentials are required or SP will cause a never ending login loop as it throws an exception
        \$samlEnabled = (bool) \$this->coreParametersHelper->get(\x27saml_idp_metadata\x27);

        if (!\$samlEnabled || !\$certificateContent = \$this->coreParametersHelper->get(\x27saml_idp_own_certificate\x27)) {
            \$this->credentials = \$this->createDefaultCredentials();

            return;
        }

        \$this->credentials = \$this->createOwnCredentials();
    }

    private function createOwnCredentials(): X509Credential
    {
        \$certificateContent = base64_decode(\$this->coreParametersHelper->get(\x27saml_idp_own_certificate\x27));
        \$privateKeyContent  = base64_decode(\$this->coreParametersHelper->get(\x27saml_idp_own_private_key\x27));
        \$keyPassword        = (string) \$this->coreParametersHelper->get(\x27saml_idp_own_password\x27);

        return \$this->createCredentials(\$certificateContent, \$privateKeyContent, \$keyPassword);
    }

    private function createDefaultCredentials(): X509Credential
    {
        \$cache_dir   = \$this->coreParametersHelper->get(\x27cache_path\x27);
        \$keyPassword = \x27\x27;

        if (!file_exists(\$cache_dir.\x27/saml_default.key\x27) || !file_exists(\$cache_dir.\x27/saml_default.crt\x27)) {
            \$dn = [\x27commonName\x27 => \x27Mautic dummy cert\x27];

            // Generate a new private (and public) key pair
            \$privkey = openssl_pkey_new([
                \x27private_key_bits\x27 => 2048,
                \x27private_key_type\x27 => OPENSSL_KEYTYPE_RSA,
            ]);

            // Generate a certificate signing request
            \$csr = openssl_csr_new(\$dn, \$privkey, [\x27digest_alg\x27 => \x27sha256\x27]);

            // Generate a self-signed cert, valid for 365 days
            \$x509 = openssl_csr_sign(\$csr, null, \$privkey, \$days=365, [\x27digest_alg\x27 => \x27sha256\x27]);

            openssl_x509_export_to_file(\$x509, \$cache_dir.\x27/saml_default.crt\x27);
            openssl_pkey_export_to_file(\$privkey, \$cache_dir.\x27/saml_default.key\x27, \$keyPassword);
        }

        \$cert       = file_get_contents(\$cache_dir.\x27/saml_default.crt\x27);
        \$privateKey = file_get_contents(\$cache_dir.\x27/saml_default.key\x27);

        return \$this->createCredentials(\$cert, \$privateKey, \$keyPassword);
    }

    private function createCertificate(string \$certificateContent): X509Certificate
    {
        \$certificate = new X509Certificate();
        \$certificate->loadPem(\$certificateContent);

        return \$certificate;
    }

    private function createPrivateKey(string \$privateKeyContent, string \$keyPassword, X509Certificate \$certificate): XMLSecurityKey
    {
        return KeyHelper::createPrivateKey(\$privateKeyContent, \$keyPassword, false, \$certificate->getSignatureAlgorithm());
    }

    private function createCredentials(string \$certificateContent, string \$privateKeyContent, string \$keyPassword): X509Credential
    {
        \$certificate = \$this->createCertificate(\$certificateContent);
        \$privateKey  = \$this->createPrivateKey(\$privateKeyContent, \$keyPassword, \$certificate);

        \$credentials = new X509Credential(\$certificate, \$privateKey);
        \$credentials->setEntityId(\$this->entityId);

        return \$credentials;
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
        return "@bundles/UserBundle/Security/SAML/Store/CredentialsStore.php";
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
        return new Source("", "@bundles/UserBundle/Security/SAML/Store/CredentialsStore.php", "/var/www/html/mautic/app/bundles/UserBundle/Security/SAML/Store/CredentialsStore.php");
    }
}
