<?php

namespace App\Application\UseCases;

use App\Application\DTOs\Input\SendOrderConfirmationEmailInputDTO;
use App\Application\Ports\EmailSenderInterface;

class SendOrderConfirmationEmailUseCase
{
    public function __construct(
        private readonly EmailSenderInterface $emailSender
    ) {}

    public function execute(SendOrderConfirmationEmailInputDTO $input): void
    {
        $this->emailSender->sendOrderConfirmation($input->customerEmail, $input->order);
    }
}
