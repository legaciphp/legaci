<?php

return [

    // Webhooks to loopback and private addresses, such as 127.0.0.1 or
    // 10.0.0.0/8, are refused, since customers usually supply the URLs.
    // Turn this on to send to a receiver on your own machine in development.
    'allow_private_networks' => env('WEBHOOKS_ALLOW_PRIVATE_NETWORKS', false),

];
