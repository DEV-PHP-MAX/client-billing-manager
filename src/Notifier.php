<?php
/**
 * Notifier.php
 * -------------
 * Simulates sending a billing notification over WhatsApp.
 *
 * In a real system this would call the WhatsApp Business API (or a payment
 * gateway webhook). Here we simply build the message and append it to a log
 * file, so the feature is demonstrable without external credentials.
 *
 * This mirrors the WhatsApp + payment integrations I built professionally.
 */

class Notifier
{
    /**
     * "Sends" a billing reminder to a client and logs the message.
     *
     * @return string The message that would be delivered.
     */
    public static function sendBillingReminder(array $client, array $invoice): string
    {
        $message = sprintf(
            "Hi %s! This is a reminder about your invoice \"%s\" of %s, due on %s. "
            . "Reply to this message to pay via our secure payment link.",
            $client['name'],
            $invoice['description'],
            money((float) $invoice['amount']),
            formatDate($invoice['due_date'])
        );

        $logLine = sprintf(
            "[%s] WhatsApp -> %s (%s): %s\n",
            date('Y-m-d H:i:s'),
            $client['name'],
            $client['phone'] ?? 'no phone',
            $message
        );

        file_put_contents(
            __DIR__ . '/../database/notifications.log',
            $logLine,
            FILE_APPEND
        );

        return $message;
    }
}
