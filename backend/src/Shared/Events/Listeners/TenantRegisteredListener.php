<?php
/**
* @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com><https://github.com/vinicius-g-cordeiro>
 * @version 1.0
 * @date 2026/08/29
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Shared\Events\Listeners;

use App\Shared\Http\Mailer;
use App\Modules\Tenant\Events\TenantRegistered;
use App\Shared\Events\Interfaces\EventInterface;

class TenantRegisteredListener extends EventListener
{
    protected ?string $event = TenantRegistered::class;

    private readonly Mailer $mailer;

    public function __construct(?Mailer $mailer = null)
    {
        $this->mailer = $mailer ?? Mailer::fromEnv();
    }

    public function handle(EventInterface $event): void
    {
        if (!$event instanceof TenantRegistered) {
            return; // defensive, shouldn't happen given listensTo()
        }

        $this->mailer->send(
            toEmail: $event->email,
            toName: $event->name,
            subject: 'New Tenant with this email account!',
            htmlBody: $this->buildEmailHtml($event->name, $event->organizationName),
        );
    }

    /**
     * Email clients (Gmail, Outlook, etc.) strip <style> blocks and don't
     * load external stylesheets, so Tailwind/Bootstrap classes never
     * actually apply. Instead this uses inline styles chosen to match
     * Tailwind's default design tokens (spacing scale, gray/indigo
     * palette, font stack) so it reads as "Tailwind-styled" while working
     * in real inboxes. Tables are used for layout since flexbox/grid
     * support is inconsistent across email clients.
     */
    private function buildEmailHtml(string $name, ?string $organizationName = ''): string
    {
        $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');

        return <<<HTML
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>New Tenant</title>
        </head>
        <body style="margin:0; padding:0; background-color:#f3f4f6; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f3f4f6; padding:32px 16px;">
                <tr>
                    <td align="center">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:480px; background-color:#ffffff; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1), 0 1px 2px rgba(0,0,0,0.06); overflow:hidden;">
                            <tr>
                                <td style="background-color:#4f46e5; padding:32px 40px; text-align:center;">
                                    <p style="margin:0; font-size:20px; font-weight:700; color:#ffffff; letter-spacing:-0.025em;">
                                        A new tenant ($organizationName) was registered using this email.
                                    </p>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:40px;">
                                    <p style="margin:0 0 16px 0; font-size:16px; line-height:24px; color:#111827;">
                                        Hi {$safeName} - {$organizationName},
                                    </p>
                                    <p style="margin:0 0 24px 0; font-size:16px; line-height:24px; color:#4b5563;">
                                        A new tenant was registered on VCNexus with this email account linked to it.
                                    </p>
                                    <table role="presentation" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td style="border-radius:6px; background-color:#4f46e5;">
                                                <a href="#" style="display:inline-block; padding:12px 24px; font-size:14px; font-weight:600; color:#ffffff; text-decoration:none; border-radius:6px;">
                                                    Get started with {$organizationName} tenant!
                                                </a>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:24px 40px; background-color:#f9fafb; border-top:1px solid #e5e7eb;">
                                    <p style="margin:0; font-size:12px; line-height:18px; color:#9ca3af; text-align:center;">
                                        You're receiving this email because a new tenant was created using this email account.
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </body>
        </html>
        HTML;
    }

}
