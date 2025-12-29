<?php

namespace Rcarreirao\Intereasyapi\Resources\Payload;

use Rcarreirao\Intereasyapi\Enums\BilletPenaltyEnum;
use Rcarreirao\Intereasyapi\Exceptions\ValidationException;

class PayloadBilletPenalty 
{

    protected string $penaltyCode;
    protected float $tax = 0;
   
    /**
     * Get the value of penaltyCode
     */ 
    public function getPenaltyCode()
    {
        return $this->penaltyCode;
    }

    /**
     * Set the value of penaltyCode
     *
     * @return  self
     */ 
    public function setPenaltyCode($penaltyCode)
    {
        $this->penaltyCode = $penaltyCode;

        return $this;
    }

    /**
     * Get the value of tax
     */ 
    public function getTax()
    {
        return $this->tax;
    }

    /**
     * Set the value of tax
     *
     * @return  self
     */ 
    public function setTax($tax)
    {
        $this->tax = $tax;

        return $this;
    }

    public function validate(): bool{
        if($this->getPenaltyCode() == ""){ throw app(ValidationException::class)->fieldRequired("penalty.penaltyCode");}
        if(!in_array($this->getPenaltyCode(), BilletPenaltyEnum::toArray())){throw app(ValidationException::class)->invalidFieldValue("discount.discountCode");}
        if($this->getTax() == ""){ throw app(ValidationException::class)->fieldRequired("penalty.tax");}
        return true;
    }

    public function toArray(): array{
        return [
            "codigo"        => $this->getPenaltyCode(),
            "taxa"          => number_format($this->getTax(), 2),
        ];
    }

    
}
