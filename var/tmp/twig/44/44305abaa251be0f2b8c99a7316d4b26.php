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

/* @bundles/UserBundle/EventListener/ConfigSubscriber.php */
class __TwigTemplate_bf301b9d261689940ead4680b74da07d extends Template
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

namespace Mautic\\UserBundle\\EventListener;

use Mautic\\ConfigBundle\\ConfigEvents;
use Mautic\\ConfigBundle\\Event\\ConfigBuilderEvent;
use Mautic\\ConfigBundle\\Event\\ConfigEvent;
use Mautic\\UserBundle\\Form\\Type\\ConfigType;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\HttpFoundation\\File\\UploadedFile;

class ConfigSubscriber implements EventSubscriberInterface
{
    /**
     * @var string[]
     */
    private array \$fileFields = [
        \x27saml_idp_metadata\x27,
        \x27saml_idp_own_certificate\x27,
        \x27saml_idp_own_private_key\x27,
    ];

    public static function getSubscribedEvents(): array
    {
        return [
            ConfigEvents::CONFIG_ON_GENERATE => [\x27onConfigGenerate\x27, 0],
            ConfigEvents::CONFIG_PRE_SAVE    => [\x27onConfigSave\x27, 0],
        ];
    }

    public function onConfigGenerate(ConfigBuilderEvent \$event): void
    {
        \$event->addFileFields(\$this->fileFields)
            ->addForm(
                [
                    \x27bundle\x27     => \x27UserBundle\x27,
                    \x27formAlias\x27  => \x27userconfig\x27,
                    \x27formType\x27   => ConfigType::class,
                    \x27formTheme\x27  => \x27@MauticUser/FormTheme/Config/_config_userconfig_widget.html.twig\x27,
                    \x27parameters\x27 => \$event->getParametersFromConfig(\x27MauticUserBundle\x27),
                ]
            );
    }

    public function onConfigSave(ConfigEvent \$event): void
    {
        // Preserve existing value
        \$event->unsetIfEmpty(\x27saml_idp_own_password\x27);

        \$data = \$event->getConfig(\x27userconfig\x27);

        foreach (\$this->fileFields as \$field) {
            if (!isset(\$data[\$field]) || !\$data[\$field] instanceof UploadedFile) {
                continue;
            }

            \$data[\$field] = \$event->getFileContent(\$data[\$field]);

            switch (\$field) {
                case \x27saml_idp_metadata\x27:
                    if (!\$this->validateXml(\$data[\$field])) {
                        \$event->setError(\x27mautic.user.saml.metadata.invalid\x27, [], \x27userconfig\x27, \$field);
                    }
                    break;
                case \x27saml_idp_own_certificate\x27:
                    if (!str_starts_with(\$data[\$field], \x27-----BEGIN CERTIFICATE-----\x27)) {
                        \$event->setError(\x27mautic.user.saml.certificate.invalid\x27, [], \x27userconfig\x27, \$field);
                    }
                    break;
                case \x27saml_idp_own_private_key\x27:
                    \$encryptedKey = str_starts_with(\$data[\$field], \x27-----BEGIN ENCRYPTED PRIVATE KEY-----\x27);
                    \$decryptedKey = str_starts_with(\$data[\$field], \x27-----BEGIN RSA PRIVATE KEY-----\x27);

                    if (!\$encryptedKey && !\$decryptedKey) {
                        \$event->setError(\x27mautic.user.saml.private_key.invalid\x27, [], \x27userconfig\x27, \$field);
                    }

                    if (\$encryptedKey && empty(\$data[\x27saml_idp_own_password\x27])) {
                        \$event->setError(\x27mautic.user.saml.private_key.password_needed\x27, [], \x27userconfig\x27, \x27saml_idp_own_password\x27);
                    }

                    if (\$encryptedKey && !empty(\$data[\x27saml_idp_own_password\x27]) && !openssl_get_privatekey(\$data[\$field], \$data[\x27saml_idp_own_password\x27])) {
                        \$event->setError(\x27mautic.user.saml.private_key.password_invalid\x27, [], \x27userconfig\x27, \x27saml_idp_own_password\x27);
                    }

                    break;
            }

            \$data[\$field] = \$event->encodeFileContents(\$data[\$field]);
        }

        \$event->setConfig(\$data, \x27userconfig\x27);
    }

    private function validateXml(\$content): bool
    {
        \$valid = true;

        libxml_use_internal_errors(true);
        \$doc = simplexml_load_string(\$content);
        if (false === \$doc) {
            \$valid = false;
            libxml_clear_errors();
        }

        return \$valid;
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
        return "@bundles/UserBundle/EventListener/ConfigSubscriber.php";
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
        return new Source("", "@bundles/UserBundle/EventListener/ConfigSubscriber.php", "/var/www/html/mautic/app/bundles/UserBundle/EventListener/ConfigSubscriber.php");
    }
}
