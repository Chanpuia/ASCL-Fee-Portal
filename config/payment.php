<?php

return [

    /*
    |--------------------------------------------------------------------------
    | UPI Payment Details
    |--------------------------------------------------------------------------
    |
    | Set these values in your .env file.
    | Place your QR code image at: public/images/upi-qr.png
    |
    */

    'upi_id'   => env('UPI_ID', 'ascl@upi'),
    'qr_image' => env('UPI_QR_IMAGE', 'images/upi-qr.png'),

];