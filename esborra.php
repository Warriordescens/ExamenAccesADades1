<?php

$pos=$_POST['posicio'];

//Li passo el nombre per saber quants grups he de llegir
$nombre=$_POST['nombre'];

$fp = fopen("order.txt",'r');

$pos=$pos+1;

//Inicialitzo les dues variables
$con="";
$kk="";

//Inicialitzo la volta que estic donant
$volta=1;
            
            if(!$fp){
                        echo '<p>No he pogut. Torna a introduir-la</p>'; 
                    }
            else {
                        //En cas que hagi pogut obrir bloquejo
                        flock($fp,LOCK_EX);

                        //Vaig extraient-los de 7 en 7 
                        while(!feof($fp) && $nombre>=$volta){
                            if($volta != $pos){
                                $con=$con.fgets($fp,1024);
                                $con=$con.fgets($fp,1024);
                                $con=$con.fgets($fp,1024);
                                $con=$con.fgets($fp,1024);
                                //Al tanto que aquí em cal la fgetc!!!!!!!!!!
                                $con=$con.fgetc($fp);
                                //Per la data faig dos fgets ja que amb el primer el que aconsegueixo es arribar fins a final de línia
                                $con=$con.fgets($fp,1024);
                                $con=$con.fgets($fp,1024);
                                $con=$con.fgets($fp,1024);

                            }
                            if($volta == $pos){
                                $kk=$kk.fgets($fp,1024);
                                $kk=$kk.fgets($fp,1024);
                                $kk=$kk.fgets($fp,1024);
                                $kk=$kk.fgets($fp,1024);
                                //Al tanto que aquí em cal la fgetc!!!!!!!!!!
                                $kk=$kk.fgetc($fp);
                                //Per la data faig dos fgets ja que amb el primer el que aconsegueixo es arribar fins a final de línia
                                $kk=$kk.fgets($fp,1024);
                                $kk=$kk.fgets($fp,1024);
                                $kk=$kk.fgets($fp,1024);
                            }
                            $volta=$volta+1;
                        }

              flock($fp,LOCK_UN);
              fclose($fp);
              }
              
              //Un cop reconstruit ho torno a ficar en el mateix arxiu
              
            $fq = fopen("order.txt",'w+');
            
            if(!$fq){
                        echo '<p>No he pogut emmagatzemar el contingut de la comanda. Torna a introduir-la</p>'; 
                    }
            else {
                        //En cas que hagi pogut obrir bloquejo
                        flock($fq,LOCK_EX);

                        fwrite($fq, $con);

                        flock($fq,LOCK_UN);
                        fclose($fq);
                 }
              
              echo 'OK';
?>

