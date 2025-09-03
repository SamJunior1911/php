<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderSuccessMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $orderDetail;
    public $product;

    public function __construct($order, $orderDetail, $product)
    {
        $this->order = $order;
        $this->orderDetail = $orderDetail;
        $this->product = $product;
    }

    public function build()
    {
        return $this->subject('Xác nhận đơn hàng thành công')
            ->view('emails.order_success');
    }
}
