<?php

namespace App\Services;

use App\Models\OrganizationApplication;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrganizationApplicationMailer
{
    public function submitted(OrganizationApplication $application): void
    {
        $this->send(
            $application,
            'Application Received - AmanahFund',
            'Your Application Has Been Received',
            'Thank you for registering with AmanahFund. Your organisation application has been received successfully and is awaiting Admin review.',
            'Please allow approximately 1–7 working days for the review process. The actual timeframe may vary depending on document completeness and verification requirements.'
        );
    }

    public function resubmitted(OrganizationApplication $application): void
    {
        $this->send(
            $application,
            'Revised Application Received - AmanahFund',
            'Your Revised Application Has Been Received',
            'Your revised organisation application has been successfully submitted. It is now awaiting another Admin review.',
            'Please allow approximately 1–7 working days for the review process.'
        );
    }

    public function approved(OrganizationApplication $application): void
    {
        $this->send(
            $application,
            'Organisation Application Approved - AmanahFund',
            'Congratulations! Your Application Is Approved',
            'Your organisation application has been approved and your AmanahFund organisation account has been created. You can now sign in to the AmanahFund mobile application using your registered email address and the password you created during registration.',
            'Your organisation account is now ready to use.'
        );
    }

    public function rejected(OrganizationApplication $application): void
    {
        $this->send(
            $application,
            'Organisation Application Update - AmanahFund',
            'Your Application Requires Revision',
            'After reviewing your organisation application, the Admin team was unable to approve it at this stage. Please review the reason below and submit a revised application through the registration page.',
            'You may use the same registered email address when submitting your revised application.',
            $application->rejection_reason
        );
    }

    private function send(
        OrganizationApplication $application,
        string $subject,
        string $heading,
        string $message,
        string $note,
        ?string $rejectionReason = null
    ): void {
        try {
            $html = '
                <div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;color:#172b22;line-height:1.7">
                    <h2 style="color:#16794b">AmanahFund.</h2>
                    <h3>' . e($heading) . '</h3>
                    <p>Dear ' . e($application->applicant_name) . ',</p>
                    <p>' . e($message) . '</p>
                    <p style="background:#f3f7f4;padding:15px;border-radius:8px">
                        <strong>Application Reference: #' .
                            e((string) $application->application_id) .
                        '</strong>
                    </p>';

            if ($rejectionReason) {
                $html .= '
                    <div style="background:#fff1f1;padding:15px;border-radius:8px">
                        <strong>Admin Rejection Reason:</strong>
                        <p>' . nl2br(e($rejectionReason)) . '</p>
                    </div>';
            }

            $html .= '
                    <p style="background:#f3f7f4;padding:15px;border-radius:8px">'
                        . e($note) .
                    '</p>';

            if ($application->status === 'Rejected') {
                $html .= '
                    <p>
                        <a href="' . e(route('organization.register')) . '"
                           style="display:inline-block;background:#16794b;color:white;padding:12px 20px;border-radius:8px;text-decoration:none">
                            Submit Revised Application
                        </a>
                    </p>';
            }

            $html .= '
                    <p>Thank you for choosing AmanahFund.</p>
                    <p style="color:#718078;font-size:12px">
                        This is an automated message from AmanahFund. Please do not reply directly to this email.
                    </p>
                </div>';

            Mail::html($html, function ($mail) use ($application, $subject) {
                $mail->to($application->email)->subject($subject);
            });
        } catch (\Throwable $exception) {
            Log::error('AmanahFund application email failed.', [
                'application_id' => $application->application_id,
                'recipient' => $application->email,
                'subject' => $subject,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
