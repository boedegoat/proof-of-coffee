import './bootstrap';
import { XellarSDK } from '@xellar/sdk';
 
const xellar = new XellarSDK({
   appId: '4c286b60-51b4-48c4-8380-60409b6d9410', 
   env: 'sandbox',
});

window.xellar = xellar
console.log(xellar)


