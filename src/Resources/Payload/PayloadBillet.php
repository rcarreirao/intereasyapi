<?php

namespace Rcarreirao\Intereasyapi\Resources\Payload;

use Rcarreirao\Intereasyapi\Exceptions\ValidationException;

class PayloadBillet 
{
    protected $yourNumber;
    protected float $nominalValue   = 0;
    protected string $dueDate       = '';
    protected string $issuanceDate       = '';
    protected int $numDaysToCancel  = 0;
    protected array $paymentMethods  = [\Rcarreirao\Intereasyapi\Enums\BilletPaymentMethodsEnum::PAYMENT_METHOD_BILLET,\Rcarreirao\Intereasyapi\Enums\BilletPaymentMethodsEnum::PAYMENT_METHOD_PIX];
    protected ?PayloadBilletPayer $billetPayer      = null;
    protected ?PayloadBilletMessage $billetMessage  = null;
    protected ?PayloadBilletDiscount $billetDiscount= null;
    protected ?PayloadBilletPenalty $billetPenalty  = null;
    protected ?PayloadBilletArrear $billetArrear    = null;
    protected ?PayloadBilletPayee $billetPayee      = null;
    

    /**
     * [generateBilletPayload description]
     *
     * @return  [type]                 [return description]
     */
    public function toArray(): array
    {
        $_payload = [
            'seuNumero'         => $this->yourNumber,
            'valorNominal'      => $this->nominalValue,
            'dataVencimento'    => $this->dueDate,
            // 'dataEmissao'       => $this->issuanceDate,
            'numDiasAgenda'     => $this->numDaysToCancel,
            'formasRecebimento' => $this->paymentMethods
        ];
        if($this->getBilletPayer() != null){
            $_payload['pagador']    = $this->getBilletPayer()->toArray();
        }
        if($this->getBilletMessage() != null){
            $_payload['mensagem']    = $this->getBilletMessage()->toArray();
        }
        if($this->getBilletDiscount() != null){
            $_payload['desconto']    = $this->getBilletDiscount()->toArray();
        }
        if($this->getBilletPenalty() != null){
            $_payload['multa']      = $this->getBilletPenalty()->toArray();
        }
        if($this->getBilletArrear() != null){
            $_payload['mora']       = $this->getBilletArrear()->toArray();
        }
        if($this->getBilletPayee() != null){
            $_payload['beneficiarioFinal']       = $this->getBilletPayee()->toArray();
        }
        return $_payload;
    }

    /**
     * Get the value of billetPayer
     */ 
    public function getBilletPayer()
    {
        return $this->billetPayer;
    }

    /**
     * Set the value of billetPayer
     *
     * @return  self
     */ 
    public function setBilletPayer(PayloadBilletPayer $billetPayer)
    {
        $this->billetPayer = $billetPayer;

        return $this;
    }

    /**
     * Get the value of billetMessage
     */ 
    public function getBilletMessage()
    {
        return $this->billetMessage;
    }

    /**
     * Set the value of billetMessage
     *
     * @return  self
     */ 
    public function setBilletMessage($billetMessage)
    {
        $this->billetMessage = $billetMessage;

        return $this;
    }

    /**
     * Get the value of billetDiscount
     */ 
    public function getBilletDiscount()
    {
        return $this->billetDiscount;
    }

    /**
     * Set the value of billetDiscount
     *
     * @return  self
     */ 
    public function setBilletDiscount($billetDiscount)
    {
        $this->billetDiscount = $billetDiscount;

        return $this;
    }

    /**
     * Get the value of billetPenalty
     */ 
    public function getBilletPenalty()
    {
        return $this->billetPenalty;
    }

    /**
     * Set the value of billetPenalty
     *
     * @return  self
     */ 
    public function setBilletPenalty($billetPenalty)
    {
        $this->billetPenalty = $billetPenalty;

        return $this;
    }

    /**
     * Get the value of billetArrear
     */ 
    public function getBilletArrear()
    {
        return $this->billetArrear;
    }

    /**
     * Set the value of billetArrear
     *
     * @return  self
     */ 
    public function setBilletArrear($billetArrear)
    {
        $this->billetArrear = $billetArrear;

        return $this;
    }

    /**
     * Get the value of billetPayee
     */ 
    public function getBilletPayee()
    {
        return $this->billetPayee;
    }

    /**
     * Get the value of yourNumber
     */ 
    public function getYourNumber()
    {
        return $this->yourNumber;
    }

    /**
     * Set the value of yourNumber
     *
     * @return  self
     */ 
    public function setYourNumber($yourNumber)
    {
        $this->yourNumber = $yourNumber;

        return $this;
    }

    /**
     * Get the value of nominalValue
     */ 
    public function getNominalValue()
    {
        return $this->nominalValue;
    }

    /**
     * Set the value of nominalValue
     *
     * @return  self
     */ 
    public function setNominalValue($nominalValue)
    {
        $this->nominalValue = $nominalValue;

        return $this;
    }

    /**
     * Get the value of dueDate
     */ 
    public function getDueDate()
    {
        return $this->dueDate;
    }

    /**
     * Set the value of dueDate
     *
     * @return  self
     */ 
    public function setDueDate($dueDate)
    {
        $this->dueDate = $dueDate;

        return $this;
    }

    /**
     * Get the value of numDaysToCancel
     */ 
    public function getNumDaysToCancel()
    {
        return $this->numDaysToCancel;
    }

    /**
     * Set the value of numDaysToCancel
     *
     * @return  self
     */ 
    public function setNumDaysToCancel($numDaysToCancel)
    {
        $this->numDaysToCancel = $numDaysToCancel;

        return $this;
    }

    /**
     * Set the value of billetPayee
     *
     * @return  self
     */ 
    public function setBilletPayee(PayloadBilletPayee $billetPayee)
    {
        $this->billetPayee = $billetPayee;

        return $this;
    }

    public function validate(): bool{
        if($this->getYourNumber() == ""){ throw ValidationException::fieldRequired("payload.billet.yourNumber");}
        if($this->getNominalValue() == 0){ throw ValidationException::fieldRequired("payload.billet.nominalValue");}
        if($this->getDueDate() == ""){ throw ValidationException::fieldRequired("payload.billet.dueDate");}

        if($this->getBilletPayer() == null || !$this->getBilletPayer()->validate()){ throw ValidationException::fieldRequired("payload.billet.billetPayer");}
        return true;
    }

    /**
     * Get the value of issuanceDate
     */ 
    public function getIssuanceDate()
    {
        return $this->issuanceDate;
    }

    /**
     * Set the value of issuanceDate
     *
     * @return  self
     */ 
    public function setIssuanceDate($issuanceDate)
    {
        $this->issuanceDate = $issuanceDate;

        return $this;
    }
}
