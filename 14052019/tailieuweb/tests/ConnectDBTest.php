<?php

namespace Tests;


use PHPUnit\Framework\TestCase;
use PHPUnit\DbUnit\TestCaseTrait;
// use PHPUnit_Extensions_Database_TestCase_Trait;
// use TestCaseTrait;

class ConnectDBTest extends TestCase
{

  public function testProcessPaymentReturnsTrueOnSuccessfulPayment()
  {
          $_DIR_ = dirname(dirname(__FILE__));
          include_once $_DIR_."\public\db\pdo.php";
          $pdo = new \pdo_db();

          $moto_input = array(
            'moto_id' => '12331asdasd',
            'moto_name' => 'asdasdasd',
            'moto_weight' => '12123',
            'moto_color' => 'asdasdasd',
            'moto_size' => '123123',
        );

          $moto = $pdo->insertMoto($moto_input);
          $this->assertTrue($moto);


        $moto = $pdo->updateMoto(array(
            'moto_id' => '12331asdasd',
            'moto_name' => '111111112',
            'moto_weight' => '12123',
            'moto_color' => 'asdasdasd',
            'moto_size' => '123123',
        ));
        $this->assertTrue($moto);

        $moto = $pdo->deleteMoto($moto_input['moto_id']);

        $this->assertTrue($moto);


        $_DIR_ = dirname(dirname(__FILE__));
        include_once $_DIR_."\public\db\mysqli.php";
        $mysqli = new \mysqli_db();

        $moto = $mysqli->insertMoto($moto_input);
        $this->assertTrue($moto);

        $moto = $mysqli->updateMoto(array(
            'moto_id' => '12331asdasd',
            'moto_name' => '111111112',
            'moto_weight' => '12123',
            'moto_color' => 'asdasdasd',
            'moto_size' => '123123',
        ));
        $this->assertTrue($moto);
        
        $moto = $mysqli->deleteMoto($moto_input['moto_id']);
        $this->assertTrue($moto);
  }

}

