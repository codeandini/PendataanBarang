<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BarangCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

       public $barang;

    public function __construct($barang)
    {
        $this->barang = $barang;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Barang baru ditambahkan')
        ->view('emails.barang-created')
        ->with([
            'barang' => $this->barang
        ]);
    }
}
