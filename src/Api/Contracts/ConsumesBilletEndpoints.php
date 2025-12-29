<?php

namespace Rcarreirao\Intereasyapi\Api\Contracts;

use Rcarreirao\Intereasyapi\Resources\Payload\PayloadBillet;

interface ConsumesBilletEndpoints extends ConsumesApi
{

    public function all(array $_params);

    public function create(PayloadBillet $payloadBillet);

}
