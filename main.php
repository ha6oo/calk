<?php
        if ($_SERVER["REQUEST_METHOD"] == "POST" ){
            $first = $_POST ["firstNumber"];
            $second = $_POST ["secondNumber"];
            $operator = $_POST ["operator"];

            if( $operator == "+"){
                $res = $first + $second;
            }
            
            if( $operator == "-"){
                $res = $first - $second;
            }
            
            if( $operator == "*"){
                $res = $first * $second;
            }
            
            if( $operator == "/" ){
                if($second ==0){
                    echo "math error ";
                }else{
                    $res = $first / $second;
                };
                
            }

            if (isset($res)){
               echo " <input type='' name='result' placeholder='".$res."'> ";
            }
        };
    