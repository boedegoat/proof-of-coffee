<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Support\Eip712;

$typedJson = Eip712::buildPermitTypedDataJson(
    '42161',                             // chainId
    '0xDA8A774c276E4B6249264D442A536277bcf5d994',          // verifyingContract
    '0x128bb84811eFb450d7034e779ba923a23Cfb52a6',                  // owner
    '0x3C44CdDdB6a900fa2b585dd299e03d12FA4293BC',                // spender
    '100000',                      // value (decimal or 0x-hex)
    '0',                           // nonce (decimal or 0x-hex)
    '0xffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffff',                   // deadline (decimal ts or 0x-hex)
    'Proof of Coffee',               // domain.name
    '1'                            // domain.version
);

echo $typedJson;
