<?php


function checkIssetAndEmpty($value){
    if(!isset($_POST[$value])){
        echo  $value." Not Setted<br>";
        exit();
    }

    if(empty($_POST[$value])){
        echo $value." can\'t be empty<br>";
        exit();
    }

    if($value == 'age'){
        if($_POST['age'] < 18){
            echo "Age can't be 18 or less<br>";
            exit();
        }
    }
}