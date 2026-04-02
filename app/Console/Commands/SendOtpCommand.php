<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserLoginOtpMail;
use Illuminate\Support\Facades\Log;
class SendOtpCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'otp:send {email} {otp}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send Login OTP Email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $otp = $this->argument('otp');

        Log::info("OTP Command Started for {$email}");

        try {
            Mail::to($email)->send(new UserLoginOtpMail($otp));
            $this->info('OTP sent to ' . $email);
            Log::info("OTP Command Sent to {$email}");
        } catch (\Exception $e) {
            $this->error('Failed to send OTP: ' . $e->getMessage());
            Log::error("OTP Command Failed: " . $e->getMessage());
        }
    }
}
