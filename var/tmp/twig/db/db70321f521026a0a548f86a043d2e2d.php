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

/* @bundles/MessengerBundle/MessageHandler/RemoveReportAttachmentHandler.php */
class __TwigTemplate_c1fb7919f9a3a8587a308a87c40559a7 extends Template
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

namespace Mautic\\MessengerBundle\\MessageHandler;

use Mautic\\CoreBundle\\Helper\\FilePathResolver;
use Mautic\\ReportBundle\\Model\\ExportHandler;
use Symfony\\Component\\Mailer\\Messenger\\SendEmailMessage;
use Symfony\\Component\\Messenger\\Attribute\\AsMessageHandler;
use Symfony\\Component\\Mime\\Email;

#[AsMessageHandler(priority: -1000)]
class RemoveReportAttachmentHandler
{
    public function __construct(private ExportHandler \$exportHandler, private FilePathResolver \$filePathResolver)
    {
    }

    public function __invoke(SendEmailMessage \$message): void
    {
        \$email = \$message->getMessage();

        if (!\$email instanceof Email) {
            return;
        }

        \$attachments = \$email->getAttachments();

        foreach (\$attachments as \$attachment) {
            \$headers = \$attachment->getPreparedHeaders();
            if (!\$headers->has(\x27Content-Disposition\x27)) {
                continue;
            }

            \$filename = \$headers->getHeaderParameter(\x27Content-Disposition\x27, \x27filename\x27);
            if (null === \$filename) {
                continue;
            }

            \$attachmentPath = \$this->exportHandler->getPath(pathinfo(\$filename, \\PATHINFO_FILENAME));

            \$this->filePathResolver->delete(\$attachmentPath);
            // str_replace as in \\Mautic\\ReportBundle\\Scheduler\\Model\\FileHandler::zipIt
            \$this->filePathResolver->delete(str_replace(\x27.csv\x27, \x27.zip\x27, \$attachmentPath));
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
        return "@bundles/MessengerBundle/MessageHandler/RemoveReportAttachmentHandler.php";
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
        return new Source("", "@bundles/MessengerBundle/MessageHandler/RemoveReportAttachmentHandler.php", "/var/www/html/mautic/app/bundles/MessengerBundle/MessageHandler/RemoveReportAttachmentHandler.php");
    }
}
