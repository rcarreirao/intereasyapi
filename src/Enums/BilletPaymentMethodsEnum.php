<?php

namespace Rcarreirao\Intereasyapi\Enums;

class BilletPaymentMethodsEnum
{
    public const PAYMENT_METHOD_BILLET      = 'BOLETO';
    public const PAYMENT_METHOD_PIX         = 'PIX';
    
    /**
     * Returns enummerable attributes as string
     * 
     * @return string
     */
    public static function toString(): string
    {
        $string = self::PAYMENT_METHOD_BILLET . ' ';
        $string .= self::PAYMENT_METHOD_PIX. ' ';

        return trim($string);
    }
}