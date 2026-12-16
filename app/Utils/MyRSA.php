<?php
namespace App\Utils;

use phpseclib3\Crypt\RSA;

use phpseclib3\Crypt\Common\AsymmetricKey;

class MyRSA extends AsymmetricKey
{
    public function __construct(RSA $rsa)
    {
        $this->rsa = $rsa;
    }

    public function toString($type, array $options = []): string
    {
        return $this->rsa->toString($type, $options);
    }
}
?>