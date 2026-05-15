<?php


 require 'api/facebook.php';

 $config['App_ID'] = '813513025791793';
 $config['App_Secret'] = '898aa8886c7bf9246c9acaa6b01698d9';


 $facebook = new Facebook(array(
  'appId'  => $config['App_ID'],
  'secret' => $config['App_Secret']
 ));


?>