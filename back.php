<?php
class CreateTabels{
    private int $number ; 
    public function __construct(int $number){
        $this->number = $number; 
        $this->index(); 
    }
    public function index(){
        try{
            for($i=1; $i<=20; $i++){
                echo $this->number ." * " . $i . " = " . 
                                $this->number*$i . "<br>"; 
            }
        }catch(Exception $error){
            echo $error->getMessage(); 
        }
    }
}
if($_SERVER['REQUEST_METHOD']  === 'POST'){
    $number = $_POST['number']; 

    $tales = new CreateTabels($number); 

}else{
    echo "Request Metod is Not Valid "; 
}
?>