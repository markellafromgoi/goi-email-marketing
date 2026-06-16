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

/* @bundles/LeadBundle/Tests/DataFixtures/ORM/LoadClickData.php */
class __TwigTemplate_80c250951eeef98be529a363fafdd03d extends Template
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

namespace Mautic\\LeadBundle\\Tests\\DataFixtures\\ORM;

use Doctrine\\Common\\DataFixtures\\AbstractFixture;
use Doctrine\\Common\\DataFixtures\\OrderedFixtureInterface;
use Doctrine\\Persistence\\ObjectManager;
use Mautic\\EmailBundle\\Entity\\Email;
use Mautic\\PageBundle\\Entity\\Hit;
use Mautic\\PageBundle\\Entity\\Redirect;
use Mautic\\SmsBundle\\Entity\\Sms;

class LoadClickData extends AbstractFixture implements OrderedFixtureInterface
{
    public function load(ObjectManager \$manager): void
    {
        // Create an email for clicks
        \$email = new Email();
        \$email->setSubject(\x27Email Test\x27);
        \$email->setCustomHtml(\x27some content\x27);
        \$email->setName(\x27Email Test\x27);
        \$manager->persist(\$email);
        \$manager->flush();

        // Create a SMS for clicks
        \$sms = new Sms();
        \$sms->setName(\x27SMS Test\x27);
        \$sms->setMessage(\x27hello\x27);
        \$manager->persist(\$sms);
        \$manager->flush();

        // Create redirect URL
        \$redirect = new Redirect();
        \$redirect->setUrl(\x27https://mautic.org\x27);
        \$redirect->setRedirectId();
        \$manager->persist(\$redirect);
        \$manager->flush();

        \$hits = [
            [
                \x27redirect\x27   => \$redirect,
                \x27alias\x27      => \x27click-email-1\x27,
                \x27source\x27     => \x27email\x27,
                \x27source_id\x27  => \$email->getId(),
                \x27email\x27      => \$email,
                \x27date_hit\x27   => new \\DateTime(),
                \x27lead_id\x27    => 1,
            ],
            [
                \x27redirect\x27   => \$redirect,
                \x27alias\x27      => \x27click-email-2\x27,
                \x27source\x27     => \x27email\x27,
                \x27source_id\x27  => \$email->getId(),
                \x27email\x27      => \$email,
                \x27date_hit\x27   => new \\DateTime(\x27-1 day\x27),
                \x27lead_id\x27    => 2,
            ],
            [
                \x27redirect\x27   => \$redirect,
                \x27alias\x27      => \x27click-email-3\x27,
                \x27source\x27     => \x27email\x27,
                \x27source_id\x27  => \$email->getId(),
                \x27email\x27      => \$email,
                \x27date_hit\x27   => new \\DateTime(\x27+1 day\x27),
                \x27lead_id\x27    => 2,
            ],
            [
                \x27redirect\x27   => \$redirect,
                \x27alias\x27      => \x27click-sms-1\x27,
                \x27source\x27     => \x27sms\x27,
                \x27source_id\x27  => \$sms->getId(),
                \x27email\x27      => null,
                \x27date_hit\x27   => new \\DateTime(),
                \x27lead_id\x27    => 2,
            ],
            [
                \x27redirect\x27   => \$redirect,
                \x27alias\x27      => \x27click-sms-2\x27,
                \x27source\x27     => \x27sms\x27,
                \x27source_id\x27  => \$sms->getId(),
                \x27email\x27      => null,
                \x27date_hit\x27   => new \\DateTime(\x27-1 day\x27),
                \x27lead_id\x27    => 1,
            ],
            [
                \x27redirect\x27   => \$redirect,
                \x27alias\x27      => \x27click-sms-3\x27,
                \x27source\x27     => \x27sms\x27,
                \x27source_id\x27  => \$sms->getId(),
                \x27email\x27      => null,
                \x27date_hit\x27   => new \\DateTime(\x27+1 day\x27),
                \x27lead_id\x27    => 3,
            ],
        ];

        foreach (\$hits as \$hitConfig) {
            \$this->createHit(\$hitConfig, \$manager);
        }
    }

    /**
     * @param array<string,mixed> \$hitConfig
     */
    protected function createHit(array \$hitConfig, ObjectManager \$manager): void
    {
        \$hit = new Hit();

        \$hit->setIpAddress(\$this->getReference(\x27ipAddress-1\x27));
        \$hit->setUrl(\x27https://mautic.org\x27);
        \$hit->setReferer(\x27https://google.com\x27);
        \$hit->setUrlTitle(\x27Test Title\x27);
        \$hit->setLead(\$this->getReference(\x27lead-\x27.\$hitConfig[\x27lead_id\x27]));
        \$hit->setDateHit(\$hitConfig[\x27date_hit\x27]);
        \$hit->setCode(200);
        \$hit->setTrackingId(\x27abc\x27);
        if (\$hitConfig[\x27email\x27]) {
            \$hit->setEmail(\$hitConfig[\x27email\x27]);
        }
        \$hit->setRedirect(\$hitConfig[\x27redirect\x27]);
        \$hit->setSource(\$hitConfig[\x27source\x27]);
        \$hit->setSourceId(\$hitConfig[\x27source_id\x27]);
        \$this->setReference(\$hitConfig[\x27alias\x27], \$hit);
        \$manager->persist(\$hit);
        \$manager->flush();
    }

    /**
     * @return int
     */
    public function getOrder()
    {
        return 6;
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
        return "@bundles/LeadBundle/Tests/DataFixtures/ORM/LoadClickData.php";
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
        return new Source("", "@bundles/LeadBundle/Tests/DataFixtures/ORM/LoadClickData.php", "/var/www/html/mautic/app/bundles/LeadBundle/Tests/DataFixtures/ORM/LoadClickData.php");
    }
}
