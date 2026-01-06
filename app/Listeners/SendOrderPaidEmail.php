<?php

<<<<<<< HEAD
// app/Listeners/SendOrderPaidEmail.php

=======
>>>>>>> eac482878ffddedec82aab54512b0a2a4ff5ce2b
namespace App\Listeners;

use App\Events\OrderPaidEvent;
use App\Mail\OrderPaid;
use Illuminate\Contracts\Queue\ShouldQueue; // <--- PENTING
use Illuminate\Support\Facades\Mail;

class SendOrderPaidEmail implements ShouldQueue // <--- PENTING
{
    // Retry jika gagal
    public $tries = 3;

    public function handle(OrderPaidEvent $event): void
    {
        // Kirim email ke user
        Mail::to($event->order->user->email)
            ->send(new OrderPaid($event->order));

        // Opsional: Kirim notif ke Admin juga
    }
<<<<<<< HEAD
}
=======
}
>>>>>>> eac482878ffddedec82aab54512b0a2a4ff5ce2b
