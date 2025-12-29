<?php

namespace Rcarreirao\Intereasyapi\Resources\Payload;

use Rcarreirao\Intereasyapi\Enums\BilletDiscountEnum;
use Rcarreirao\Intereasyapi\Exceptions\ValidationException;

class PayloadBilletDiscount 
{

    protected string $discountCode;
    protected string $tax;
    protected int $daysToDue;
   
    /**
     * Get the value of discountCode
     */ 
    public function getDiscountCode()
    {
        return $this->discountCode;
    }

    /**
     * Set the value of discountCode
     *
     * @return  self
     */ 
    public function setDiscountCode($discountCode)
    {
        $this->discountCode = $discountCode;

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

     /**
     * Get the value of daysToDue
     */ 
    public function getDaysToDue()
    {
        return $this->daysToDue;
    }

    /**
     * Set the value of daysToDue
     *
     * @return  self
     */ 
    public function setDaysToDue($daysToDue)
    {
        $this->daysToDue = $daysToDue;

        return $this;
    }

    public function validate(): bool{
        if($this->getDiscountCode() == ""){ throw ValidationException::fieldRequired("discount.discountCode");}
        if(!in_array($this->getDiscountCode(), BilletDiscountEnum::toArray())){throw ValidationException::invalidFieldValue("discount.discountCode");}
        if($this->getTax() == ""){ throw ValidationException::fieldRequired("discount.tax");}
        if($this->getDaysToDue() == ""){ throw ValidationException::fieldRequired("discount.daysToDue");}
        return true;
    }

    public function toArray(): array{
        return [
            "taxa"          => $this->getTax(),
            "codigo"        => $this->getDiscountCode(),
            "quantidadeDias"=> $this->getDaysToDue()
        ];
    }

   
}
