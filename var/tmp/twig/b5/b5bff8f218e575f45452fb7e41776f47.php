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

/* @bundles/EmailBundle/Helper/PointEventHelper.php */
class __TwigTemplate_aa286d214cda8794a39489945e05aabe extends Template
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

use Mautic\\EmailBundle\\Model\\EmailModel;
use Mautic\\LeadBundle\\Entity\\Lead;

class PointEventHelper
{
    public function __construct(private EmailModel \$emailModel)
    {
    }

    public static function validateEmail(\$eventDetails, \$action): bool
    {
        if (null === \$eventDetails) {
            return false;
        }

        \$emailId = \$eventDetails->getId();

        if (isset(\$action[\x27properties\x27][\x27emails\x27])) {
            \$limitToEmails = \$action[\x27properties\x27][\x27emails\x27];
        }

        if (!empty(\$limitToEmails) && !in_array(\$emailId, \$limitToEmails)) {
            // no points change
            return false;
        }

        return true;
    }

    public function sendEmail(\$event, Lead \$lead): bool
    {
        \$properties = \$event[\x27properties\x27];
        \$emailId    = (int) \$properties[\x27email\x27];

        \$email = \$this->emailModel->getEntity(\$emailId);

        // make sure the email still exists and is published
        if (null != \$email && \$email->isPublished()) {
            \$leadFields = \$lead->getFields();
            if (isset(\$leadFields[\x27core\x27][\x27email\x27][\x27value\x27]) && \$leadFields[\x27core\x27][\x27email\x27][\x27value\x27]) {
                \$leadCredentials       = \$lead->getProfileFields();
                \$leadCredentials[\x27id\x27] = \$lead->getId();

                \$options   = [\x27source\x27 => [\x27trigger\x27, \$event[\x27id\x27]]];
                \$emailSent = \$this->emailModel->sendEmail(\$email, \$leadCredentials, \$options);

                return is_array(\$emailSent) ? false : true;
            }
        }

        return false;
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
        return "@bundles/EmailBundle/Helper/PointEventHelper.php";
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
        return new Source("", "@bundles/EmailBundle/Helper/PointEventHelper.php", "/var/www/html/mautic/app/bundles/EmailBundle/Helper/PointEventHelper.php");
    }
}
